<?php
require_once __DIR__ . '/../utilsFunctions.php';

/**
 * Predicts color harmony score between two colors
 * with a linear model trained in Python (pipeline.ipynb): a weighted sum of
 * 8 features describing the pair.
 */
class ColorModel {
    private const CHROMA_EPSILON = 1e-4; // same value as in pipeline.ipynb

    private string $modelPath;
    private bool $isLoaded = false;
    private float $intercept;
    private array $scalerMean = [];
    private array $scalerScale = [];
    private array $weights = [];

    public function __construct(string $modelPath = __DIR__ . '/model.json') {
        if (!file_exists($modelPath)) {
            throw new InvalidArgumentException("Model path is not valid.");
        }
        $this->modelPath = $modelPath;
        $this->loadModel();
    }

    /**
     * Predicts the harmony score between two colors.
     * Score is strictly symmetric: predict(A, B) === predict(B, A).
     */
    public function predict(Color $color1, Color $color2): float {
        if (!$this->isLoaded) {
            throw new Exception("Model is not loaded.");
        }

        $features = $this->extractFeatures($color1, $color2);
        return $this->predictFromFeatures($features);
    }

    /**
     * Describes a pair of colors with 8 numbers that don't depend on their order.
     * Same formulas and same order as pair_features() in pipeline.ipynb.
     */
    public function extractFeatures(Color $color1, Color $color2): array {
        $lab1 = $color1->toOklab();
        $lab2 = $color2->toOklab();

        // Chroma = colorfulness: distance from the grey axis (0 for black, white and grey)
        $chroma1 = hypot($lab1['a'], $lab1['b']);
        $chroma2 = hypot($lab2['a'], $lab2['b']);

        // Visible hue difference: the distance between the colors on the a/b plane,
        // without the part caused by one being more colorful than the other.
        // max() is needed because rounding can give a tiny negative number.
        $hueDiffSquared = pow($lab1['a'] - $lab2['a'], 2)
            + pow($lab1['b'] - $lab2['b'], 2)
            - pow($chroma1 - $chroma2, 2);
        $hueDiff = sqrt(max(0.0, $hueDiffSquared));

        // Positive when both hues point the same way, negative when they are opposite.
        // CHROMA_EPSILON avoids a division by zero when a color is grey.
        $hueAlignment = ($lab1['a'] * $lab2['a'] + $lab1['b'] * $lab2['b'])
            / sqrt($chroma1 * $chroma2 + self::CHROMA_EPSILON);

        return [
            ($lab1['L'] + $lab2['L']) / 2.0, // lightness_mean
            abs($lab1['L'] - $lab2['L']),    // lightness_diff
            min($chroma1, $chroma2),         // chroma_min
            max($chroma1, $chroma2),         // chroma_max
            $hueDiff,                        // hue_diff
            $lab1['a'] + $lab2['a'],         // a_sum
            $lab1['b'] + $lab2['b'],         // b_sum
            $hueAlignment,                   // hue_alignment
        ];
    }

    /**
     * Turns the 8 features into a harmony score between 0.0 and 1.0.
     *
     * $features, $scalerMean, $scalerScale and $weights all have the same
     * length and the same order.
     */
    private function predictFromFeatures(array $features): float {
        $sum = $this->intercept;
        for ($i = 0; $i < count($features); $i++) {
            $sum += $this->weights[$i] * ($features[$i] - $this->scalerMean[$i]) / $this->scalerScale[$i];
        }
        return max(0.0, min(1.0, $sum));
    }

    /**
     * Loads the model weights from the JSON file.
     */
    private function loadModel(): void {
        if (!file_exists($this->modelPath)) {
            $this->isLoaded = false;
            return;
        }

        $json = file_get_contents($this->modelPath);
        if ($json === false) {
            $this->isLoaded = false;
            return;
        }

        $data = json_decode($json, true);
        if (
            !is_array($data) ||
            !isset($data['intercept'], $data['scaler_mean'], $data['scaler_scale'], $data['weights'])
        ) {
            $this->isLoaded = false;
            return;
        }

        $this->intercept = (float)$data['intercept'];
        $this->scalerMean = $data['scaler_mean'];
        $this->scalerScale = $data['scaler_scale'];
        $this->weights = $data['weights'];
        $this->isLoaded = true;
    }

    public function isLoaded(): bool {
        return $this->isLoaded;
    }
}
