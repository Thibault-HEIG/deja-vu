<?php
/**
 * photo-upload.php — "Photo du vêtement" card (Figma 14:370, screen 06).
 *
 * A native <input type="file"> (visually hidden) opened by two labels: the big
 * dropzone (camera icon + "Appareil photo ou galerie") while empty, and the
 * "Changer la photo" button once a photo is there.
 * js/addItem.js relies on these exact ids: #photo, #photo-status
 * (data-state + data-loading / data-done / data-error) and #photo-preview.
 *
 * States (styled in css/components.css, no extra JS needed):
 *   - empty  : #photo-preview is [hidden] → title, dropzone, hint.
 *   - filled : #photo-preview is visible → title, "Changer la photo" button,
 *              photo. The dropzone and the hint are hidden.
 *   - #photo-status[data-state="idle|loading|done|error"] + aria-busy on the card.
 *     Shown between the button and the photo while loading or on error only.
 *
 * $data keys (all optional):
 *   - photoUrl (string) Current photo of the item (editItem.php). Without it, the file input is required. Default: ''.
 *   - label    (string) Card title. Default: $t['photo_title'].
 *
 * Example:
 *   render('photo-upload');                                      // addItem.php
 *   render('photo-upload', ['photoUrl' => $item->getImgUrl()]);  // editItem.php
 *
 * CSS: .dv-photo-upload in css/components.css (uses .dv-button for the button).
 */
global $t;

$photoUrl = $photoUrl ?? '';
$label    = $label ?? $t['photo_title'];

$hasPhoto = $photoUrl !== '';
?>
<fieldset class="dv-photo-upload">
    <legend class="title"><?= htmlspecialchars($label) ?></legend>

    <!-- The real file input: hidden visually but still focusable. Both labels below open it.
         Outside the dropzone, so it stays usable when the dropzone is hidden. -->
    <input type="file" id="photo" name="photo" accept="image/*"
        aria-describedby="photo-hint photo-status"
        <?= $hasPhoto ? '' : 'required' ?>>

    <label for="photo" class="dropzone">
        <?= renderIcon('camera', ['class' => 'icon']) ?>
        <span><?= htmlspecialchars($t['photo_dropzone']) ?></span>
    </label>

    <label for="photo" class="dv-button secondary md">
        <?= renderIcon('camera', ['class' => 'dv-icon']) ?>
        <span><?= htmlspecialchars($t['photo_change']) ?></span>
    </label>

    <!-- Status of the background removal, updated by addItem.js -->
    <p id="photo-status" class="status" role="status"
        data-state="<?= $hasPhoto ? 'done' : 'idle' ?>"
        data-error="<?= htmlspecialchars($t['err_remove_background']) ?>"
        data-done="<?= htmlspecialchars($t['bg_removed']) ?>"
        data-loading="<?= htmlspecialchars($t['removing_background']) ?>"><?= $hasPhoto ? htmlspecialchars($t['bg_removed']) : '' ?></p>

    <p id="photo-hint" class="hint"><?= htmlspecialchars($t['photo_hint']) ?></p>

    <img id="photo-preview" class="preview" src="<?= htmlspecialchars($photoUrl) ?>" alt="<?= htmlspecialchars($t['preview']) ?>" <?= $hasPhoto ? '' : 'hidden' ?>>
</fieldset>
