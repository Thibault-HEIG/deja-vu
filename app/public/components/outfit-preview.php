<?php
/**
 * Outfit preview — display-only collage of one outfit (Figma "outfit-preview",
 * node 14:908, used on 08 Votre tenue).
 *
 * Layout (Figma): top + jacket / bottom + accessory / shoes.
 * Jacket and accessory are optional: when one is missing, the other piece of
 * its row takes the full width (like the shoes, always alone on their row).
 * When there is no outfit (no top, bottom or shoes), one overall empty message
 * is shown instead (Figma state=empty).
 *
 * Usage:
 *   render('outfit-preview', [
 *       'top'       => $outfit->getTop(),
 *       'jacket'    => $outfit->getJacket(),
 *       'bottom'    => $outfit->getBottom(),
 *       'accessory' => $outfit->getAccessory(),
 *       'shoes'     => $outfit->getShoes(),
 *   ]);
 *
 * $data keys (all optional):
 * - 'top', 'jacket', 'bottom', 'accessory', 'shoes' (?Item) The pieces. Default: null.
 * - 'basePath' (string) Path from the current page to app/public/. Default: './'.
 */
global $t;

$basePath = $basePath ?? './';
$top = $top ?? null;
$jacket = $jacket ?? null;
$bottom = $bottom ?? null;
$accessory = $accessory ?? null;
$shoes = $shoes ?? null;

// The 3 rows of the collage, in Figma order. Missing optional pieces are skipped.
$rows = [
    [$top, $jacket],
    [$bottom, $accessory],
    [$shoes],
];

$isEmpty = $top === null && $bottom === null && $shoes === null;
?>
<?php if ($isEmpty) { ?>
    <div class="dv-outfit-preview empty">
        <?= renderIcon('outfits') ?>
        <p><?= htmlspecialchars($t['outfit_preview_empty']) ?></p>
    </div>
<?php } else { ?>
    <div class="dv-outfit-preview" role="group" aria-label="<?= htmlspecialchars($t['outfit_preview_label']) ?>">
        <?php foreach ($rows as $row) { ?>
            <div class="row">
                <?php foreach ($row as $item) { ?>
                    <?php if ($item !== null) { ?>
                        <?php render('garment-tile', [
                            'imgUrl' => $item->getImgUrl(),
                            'alt' => $t['categories'][$item->getCategory()] ?? $t['garment_tile_alt'],
                            'variant' => 'outfit',
                            'basePath' => $basePath,
                        ]); ?>
                    <?php } ?>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>
