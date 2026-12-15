<?php
/**
 * Garment tile — one clothing photo (Figma "garment-tile", node 14:776).
 *
 * One partial for every tile of the design:
 * - wardrobe tile (05 Garde-robe): photo + read-only hearts, links to the item;
 * - example tile (01 Bienvenue): photo only, same 212px card;
 * - outfit tile (08 Votre tenue): photo frame used by outfit-preview.php.
 *
 * Usage:
 *   render('garment-tile', [
 *       'imgUrl' => $item->getImgUrl(),
 *       'alt'    => $t['categories'][$item->getCategory()],
 *       'href'   => 'editItem.php?id=' . (int) $item->getId(),
 *       'rate'   => $item->getRate(),
 *   ]);
 *
 * $data keys:
 * - 'imgUrl'   (string)   Image path relative to app/public/ (for example
 *                         "img/uploads/abc.png"). Required.
 * - 'alt'      (string)   Text alternative of the photo. Default: $t['garment_tile_alt'].
 * - 'href'     (?string)  Optional link: the whole tile becomes one large <a>.
 *                         Used as given (relative to the current page). Default: null.
 * - 'rate'     (?int)     Optional 0..5 score: shows the compact hearts below the
 *                         photo. Default: null (no hearts).
 * - 'variant'  (string)   'card' (212px tile, default) or 'outfit' (photo frame
 *                         whose size comes from outfit-preview.php; no hearts).
 * - 'basePath' (string)   Path from the current page to app/public/. Default: './'
 *                         (pages in demo/ pass '../').
 */
global $t;

$basePath = $basePath ?? './';
$alt = $alt ?? $t['garment_tile_alt'];
$href = $href ?? null;
$rate = $rate ?? null;
$variant = $variant ?? 'card';

// The outfit collage never shows hearts (Figma: display-only photo frames).
if ($variant === 'outfit') {
    $rate = null;
}

// Root classes: "dv-garment-tile" + the structural variant.
$tileClass = 'dv-garment-tile';
if ($variant === 'outfit') {
    $tileClass .= ' outfit';
}

// A tile with a link is an <a>, otherwise a simple <div>.
$tag = $href !== null ? 'a' : 'div';
?>
<<?= $tag ?> class="<?= $tileClass ?>"<?php if ($href !== null) { ?> href="<?= htmlspecialchars($href) ?>"<?php } ?>>
    <img class="media" src="<?= htmlspecialchars($basePath . $imgUrl) ?>" alt="<?= htmlspecialchars($alt) ?>" loading="lazy">
    <?php if ($rate !== null) { ?>
        <?php
        // Compact read-only rating: 5 small hearts, the first $rate are filled.
        // The score is read by screen readers through aria-label only (Figma: no visible text).
        $rate = (int) $rate;
        if ($rate > 0) {
            $rateLabel = sprintf($t['rating_value'], $rate);
        } else {
            $rateLabel = $t['rating_unrated'];
        }
        ?>
        <span class="dv-item-rating-compact" role="img" aria-label="<?= htmlspecialchars($rateLabel) ?>">
            <?php for ($i = 1; $i <= 5; $i++) { ?>
                <?php if ($i <= $rate) { ?>
                    <?= renderIcon('heart', ['class' => 'selected']) ?>
                <?php } else { ?>
                    <?= renderIcon('heart') ?>
                <?php } ?>
            <?php } ?>
        </span>
    <?php } ?>
</<?= $tag ?>>
