<?php
require_once __DIR__ . '/../utilsFunctions.php';
require_once __DIR__ . '/../constants.php';

/*Season : représente une saison (hiver, printemps, été, automne, toutes saisons).*/
class Season {
    private int $id;
    private ?string $name;
    private ?int $avgTemperature;
    private ?string $iconName;

    public function __construct(int $id, ?string $name = null, ?int $avgTemperature = null, ?string $iconName = null) {
        if (!in_array($id, ALL_SEASON_IDS)) {
            throw new InvalidArgumentException("Season ID is not valid.");
        }
        if ($avgTemperature !== null && ($avgTemperature < -20 || $avgTemperature > 50)) {
            throw new InvalidArgumentException("Average temperature mustn't exeed -20 and 50.");
        }
        $this->id = $id;
        $this->name = $name;
        $this->avgTemperature = $avgTemperature;
        $this->iconName = $iconName;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getAvgTemperature(): int {
        return $this->avgTemperature;
    }

    public function getIconName(): ?string {
        return $this->iconName;
    }
}
