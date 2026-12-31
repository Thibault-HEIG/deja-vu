<?php
require_once __DIR__ . '/../autoLoader.php';

class Color {
    private int $hue;
    private int $saturation;
    private int $brightness;

    public function __construct(int $hue, int $saturation, int $brightness) {
        if ($hue < 0 || $hue > 360) {
            throw new InvalidArgumentException("Hue must be between 0 and 360.");
        }
        if ($saturation < 0 || $saturation > 100) {
            throw new InvalidArgumentException("Saturation must be between 0 and 100.");
        }
        if ($brightness < 0 || $brightness > 100) {
            throw new InvalidArgumentException("Brightness must be between 0 and 100.");
        }
        $this->hue = $hue;
        $this->saturation = $saturation;
        $this->brightness = $brightness;
    }
    public function getHue(): int {
        return $this->hue;
    }

    public function getSaturation(): int {
        return $this->saturation;
    }

    public function getBrightness(): int {
        return $this->brightness;
    }

    /**
     * Converts this color to OKLab, a color space where the distance between
     * two colors matches the difference we actually see. In HSV, a near-black
     * red and a near-black green are far apart although they look identical.
     *
     * The constants must stay identical to hsv_to_oklab() in pipeline.ipynb:
     * the model's weights were trained on those exact values.
     *
     * @return array{L: float, a: float, b: float}
     *         L: lightness (0 = black, 1 = white), a: green to red, b: blue to yellow.
     */
    public function toOklab(): array {
        $saturation = $this->saturation / 100.0;
        $brightness = $this->brightness / 100.0;

        // 1. HSV -> RGB. The color wheel has 6 sectors of 60 degrees, and the
        //    offsets place red, green and blue around it.
        $offsets = ['red' => 5, 'green' => 3, 'blue' => 1];
        $linear = [];
        foreach ($offsets as $channel => $offset) {
            $position = fmod($offset + $this->hue / 60.0, 6.0);
            $distance = max(0.0, min($position, 4.0 - $position, 1.0));
            $value = $brightness * (1.0 - $saturation * $distance);

            // 2. Undo the gamma curve that screens apply, to get real light intensities
            if ($value <= 0.04045) {
                $linear[$channel] = $value / 12.92;
            } else {
                $linear[$channel] = pow(($value + 0.055) / 1.055, 2.4);
            }
        }

        /*
        * 3. Response of the eye's three types of cones (long, medium, short
        *    wavelengths). The cube root imitates our sensitivity to dark shades.
        */
        // Published OKLab matrices (Björn Ottosson, 2020)
        $long   = pow(0.4122214708 * $linear['red'] + 0.5363325363 * $linear['green'] + 0.0514459929 * $linear['blue'], 1 / 3);
        $medium = pow(0.2119034982 * $linear['red'] + 0.6806995451 * $linear['green'] + 0.1073969566 * $linear['blue'], 1 / 3);
        $short  = pow(0.0883024619 * $linear['red'] + 0.2817188376 * $linear['green'] + 0.6299787005 * $linear['blue'], 1 / 3);

        // 4. Combine them into one lightness axis and two color axes
        return [
            'L' => 0.2104542553 * $long + 0.7936177850 * $medium - 0.0040720468 * $short,
            'a' => 1.9779984951 * $long - 2.4285922050 * $medium + 0.4505937099 * $short,
            'b' => 0.0259040371 * $long + 0.7827717662 * $medium - 0.8086757660 * $short,
        ];
    }
}
