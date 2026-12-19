<?php
require_once __DIR__ . '/../utilsFunctions.php';
require_once __DIR__ . '/../constants.php';

/**
 * OutfitGenerator — picks one item per category to build a coherent outfit.
 *
 * Algorithm overview:
 * 1. If a seed item is provided, it's locked into its category slot.
 * 2. For each remaining empty slot, score every candidate item against the
 *    items already chosen (the "context") using a weighted sum:
 *      totalScore = colorScore × colorWeight + seasonScore × seasonWeight + rateBonus
 * 3. Candidates are sorted by score, then one is picked using a temperature-
 *    weighted random selection (low temp → almost always the best, high → more random).
 * 4. For optional categories (jacket, accessory), a fake "no item" candidate
 *    competes: if it wins, the slot stays empty.
 */

class OutfitGenerator {
    private float $colorHarmonyWeight;
    private float $seasonHarmonyWeight;
    private ?Item $seedItem;
    private ?int $seasonWish; // temperature
    private ?int $seasonWishId; // id
    private array $seasonsIds;
    private float $modelTemperature;
    private int $userId;
    private ColorModel $colorModel;

    private int $maxTemperatureDifference; // constant (information for the alogrithm)

    public function __construct(
        int $userId,
        float $colorHarmonyWeight = 0.5,
        float $seasonHarmonyWeight = 0.5,
        ?Item $seedItem = null,
        ?int $seasonWishId = null,
        float $modelTemperature = ALGORITHM_TEMPERATURE
    ) {
        if ($colorHarmonyWeight < 0 || $colorHarmonyWeight > 1) {
            throw new InvalidArgumentException("Color harmony weight must be between 0 and 1.");
        }
        if ($seasonHarmonyWeight < 0 || $seasonHarmonyWeight > 1) {
            throw new InvalidArgumentException("Season harmony weight must be between 0 and 1.");
        }
        if ($modelTemperature < 0 || $modelTemperature > 1) {
            throw new InvalidArgumentException("Model temperature must be between 0 and 1.");
        }
        if (abs(1 - ($colorHarmonyWeight + $seasonHarmonyWeight)) > 0.001) {
            throw new InvalidArgumentException("The sum of color and season harmony importance must be 1.");
        }
        if ($seasonWishId !== null && ($seasonWishId < 0 || $seasonWishId > 4)) {
            throw new InvalidArgumentException("Season is not valid.");
        }

        $seasonRepo = new SeasonRepository();
        $this->userId = $userId;
        $this->colorHarmonyWeight = $colorHarmonyWeight;
        $this->seasonHarmonyWeight = $seasonHarmonyWeight;
        $this->seedItem = $seedItem;
        $this->seasonWishId = $seasonWishId;
        $this->seasonWish = isset($this->seasonWishId) ? $seasonRepo->getById($seasonWishId)->getAvgTemperature() : null;
        $this->seasonsIds = $seasonRepo->getSeasonsIds();
        $this->modelTemperature = $modelTemperature;
        $this->maxTemperatureDifference = $seasonRepo->getMaxTemperatureDifference();
        $this->colorModel = new ColorModel(__DIR__ . '/model.json');
    }

    public function generateOutfit(): Outfit {
        $slots = [
            'top'       => null,
            'bottom'    => null,
            'shoes'     => null,
            'accessory' => null,
            'jacket'    => null,
        ];

        // Lock the seed item into its slot
        if ($this->seedItem !== null) {
            $category = $this->seedItem->getCategory();
            $slots[$category] = $this->seedItem;
        }

        // Fill each empty slot
        foreach ($slots as $category => $currentItem) {
            if ($currentItem !== null) {
                continue; // already filled by seed
            }

            // Summer: most outfits skip the jacket
            $wantsSummer = $this->seasonWishId === $this->seasonsIds['summer'];
            if ($category === 'jacket' && $wantsSummer) {
                $randomNumber = mt_rand() / mt_getrandmax(); // between 0 and 1
                if ($randomNumber > SUMMER_JACKET_PROBABILITY) {
                    continue; // Skip chosing an item for 'jacket' slot
                }
            }

            // Context = every item already chosen in the outfit so far
            $context = [];
            foreach ($slots as $slotItem) {
                if ($slotItem !== null) {
                    $context[] = $slotItem;
                }
            }

            // Fetch all items of this category owned by the user
            $itemRepo = new ItemRepository();
            $categoryItems = $itemRepo->getAllByUserIdAndCategory($this->userId, $category);

            // No bottom or jacket of the opposite season
            if (in_array($category, ['bottom', 'jacket'])) {
                $allowedItems = $this->removeOppositeSeason($categoryItems);
                // An outfit needs a bottom: if all of them are banned, keep them anyway
                if ($category !== 'bottom' || !empty($allowedItems)) {
                    $categoryItems = $allowedItems;
                }
            }

            // Score each candidate
            $candidates = [];
            foreach ($categoryItems as $item) {
                $colorScore  = $this->computeColorScoreVsContext($item, $context);
                if (isset($this->seasonWish)) {
                    $seasonScore = $this->computeSeasonScoreAbsolute($item->getSeason()->getAvgTemperature());
                } else {
                    $seasonScore = $this->computeSeasonScoreVsContext($item, $context);
                }

                $candidates[] = [
                    'item'   => $item,
                    'color'  => $colorScore,
                    'season' => $seasonScore,
                    'rate'   => $item->getRate() / 5, // normalize to 0-1
                ];
            }

            // For optional categories, add a "no item" candidate with mediocre scores.
            // In winter the jacket is not optional, unless there is none to pick.
            $isJacketRequired = $category === 'jacket' && $this->seasonWishId === $this->seasonsIds['winter'] && !empty($candidates);
            if (in_array($category, ['accessory', 'jacket']) && !$isJacketRequired) {
                $candidates[] = [
                    'item'   => null,
                    'color'  => NULL_CANDIDATE,
                    'season' => NULL_CANDIDATE,
                    'rate'   => 3 / 5,
                ];
            }

            // Compute total weighted score for each candidate
            for ($i = 0; $i < count($candidates); $i++) {
                $candidates[$i]['total'] = $candidates[$i]['color']  * $this->colorHarmonyWeight
                    + $candidates[$i]['season'] * $this->seasonHarmonyWeight
                    + $candidates[$i]['rate']   * RATE_IMPORTANCE;
            }

            // Sort descending by total score (best first).
            // usort needs an integer: <=> returns -1, 0 or 1, whereas subtracting two
            // scores would give a decimal that PHP truncates to 0 ("equal").
            usort($candidates, function ($a, $b) {
                return $b['total'] <=> $a['total'];
            });

            // Pick one item using temperature-weighted random selection
            $slots[$category] = $this->pickByTemperature($candidates);
        }

        if ($slots['top'] === null || $slots['bottom'] === null || $slots['shoes'] === null) {
            global $t;
            throw new RuntimeException($t['err_missing_pieces_in_outfit']);
        }

        return new Outfit(
            $slots['top'],
            $slots['bottom'],
            $slots['shoes'],
            $slots['accessory'],
            $slots['jacket'],
            $this->seasonHarmonyWeight ?? null,
            isset($this->seedItem) ? $this->seedItem->getId() : null,
            $this->seasonWishId
        );
    }

    /**
     * Removes winter items if the user wishes for summer, and summer items for winter.
     * Any other wish (or none) keeps every item.
     */
    private function removeOppositeSeason(array $items): array {
        $oppositeSeasonId = null;
        if ($this->seasonWishId === $this->seasonsIds['summer']) {
            $oppositeSeasonId = $this->seasonsIds['winter'];
        } elseif ($this->seasonWishId === $this->seasonsIds['winter']) {
            $oppositeSeasonId = $this->seasonsIds['summer'];
        }

        $allowedItems = [];
        foreach ($items as $item) {
            if ($item->getSeason()->getId() !== $oppositeSeasonId) {
                $allowedItems[] = $item;
            }
        }
        return $allowedItems;
    }

    /**
     * Pick a candidate from the sorted list.
     *
     * Each candidate's score is raised to a power that depends on temperature:
     *   power = temperature / (1 - temperature)
     *
     * - temp 0   → power ∞ → best score dominates → always the best.
     * - temp 0.5 → power 1 → probability proportional to raw score.
     * - temp 1   → power 0 → all scores become 1 → fully random.
     */
    private function pickByTemperature(array $candidates): ?Item {
        if (empty($candidates)) {
            return null;
        }

        // temp ≈ 0 → always the best (and avoids division by zero)
        if ($this->modelTemperature <= 0.01) {
            return $candidates[0]['item'];
        }

        // Higher power = bigger gap between good and bad scores
        $power = (1 - $this->modelTemperature) / $this->modelTemperature;

        // Build a weight for each candidate: score raised to that power
        $weights = [];
        $totalWeight = 0.0;
        for ($i = 0; $i < count($candidates); $i++) {
            $w = pow($candidates[$i]['total'], $power);
            $weights[] = $w;
            $totalWeight += $w;
        }

        // Weighted random draw: pick a random point on a number line
        // of length totalWeight, then walk through segments until we land
        $roll = (mt_rand() / mt_getrandmax()) * $totalWeight;
        $cumulative = 0.0;
        for ($i = 0; $i < count($candidates); $i++) {
            $cumulative += $weights[$i];
            if ($roll <= $cumulative) {
                return $candidates[$i]['item'];
            }
        }

        return $candidates[0]['item'];
    }

    /**
     * Average color harmony score of $item against every item in the context.
     * Returns a neutral 0.5 when context is empty (first item, no seed).
     */
    private function computeColorScoreVsContext(Item $item, array $context): float {
        if (empty($context)) {
            return 0.5;
        }

        $sum = 0.0;
        foreach ($context as $contextItem) {
            $sum += $this->computeColorScore($item->getColor(), $contextItem->getColor());
        }
        return $sum / count($context);
    }

    /**
     * Average season harmony score of $item against every item in the context.
     * Returns a neutral 0.5 when context is empty.
     */
    private function computeSeasonScoreVsContext(Item $item, array $context): float {
        if (empty($context)) {
            return 0.5;
        }

        $sum = 0.0;
        foreach ($context as $contextItem) {
            $sum += $this->computeSeasonScoreRelative(
                $item->getSeason()->getAvgTemperature(),
                $contextItem->getSeason()->getAvgTemperature()
            );
        }
        return $sum / count($context);
    }

    /**
     * How well does this item's season match the user's wished temperature?
     * Higher = better match.
     */
    private function computeSeasonScoreAbsolute(int $seasonTemp): float {
        $tempDifference = abs($seasonTemp - $this->seasonWish);
        return 1.0 - ($tempDifference / $this->maxTemperatureDifference);
    }

    /**
     * How well do two items' seasons match each other?
     * Higher = better match.
     */
    private function computeSeasonScoreRelative(int $seasonTemp1, int $seasonTemp2): float {
        $tempDifference = abs($seasonTemp1 - $seasonTemp2);
        return 1.0 - ($tempDifference / $this->maxTemperatureDifference);
    }

    /**
     * How well do two colors harmonize (complementary, analogous, etc.)?
     * Higher = better match.
     */
    private function computeColorScore(Color $color1, Color $color2): float {
        return $this->colorModel->predict($color1, $color2);
    }
}
