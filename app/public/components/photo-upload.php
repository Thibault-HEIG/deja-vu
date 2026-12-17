<?php
/**
 * photo-upload.php — "Photo du vêtement" card (Figma 14:370, screen 06).
 *
 * A native <input type="file"> (visually hidden) opened by two labels: the big
 * dropzone (camera icon + "Appareil photo ou galerie") and the secondary button.
 * js/addItem.js relies on these exact ids: #photo, #tmp_file, #photo-status
 * (data-state + data-loading / data-done / data-error) and #photo-preview.
 *
 * States (styled in css/components.css, no extra JS needed):
 *   - empty  : #photo-preview is [hidden] → dropzone shows the camera icon.
 *   - filled : #photo-preview is visible → the photo replaces the icon and the
 *              button reads "Changer la photo".
 *   - #photo-status[data-state="idle|loading|done|error"] + aria-busy on the card.
 *
 * $data keys (all optional):
 *   - tmpFile  (string) Path of the photo already uploaded (after a failed POST or in editItem.php). Default: ''.
 *   - required (bool)   Adds `required` to the file input when no tmpFile exists. Default: true.
 *   - label    (string) Card title. Default: $t['photo_title'].
 *
 * Example:
 *   render('photo-upload', ['tmpFile' => $tmpFile]);                       // addItem.php
 *   render('photo-upload', ['tmpFile' => $tmpFile, 'required' => false]);  // editItem.php
 *
 * CSS: .dv-photo-upload in css/components.css (uses .dv-button for the button).
 */
global $t;

$tmpFile  = $tmpFile ?? '';
$required = $required ?? true;
$label    = $label ?? $t['photo_title'];

$hasPhoto = !empty($tmpFile);
?>
<fieldset class="dv-photo-upload">
    <legend class="title"><?= htmlspecialchars($label) ?></legend>

    <div class="dropzone">
        <!-- The real file input: hidden visually but still focusable. Both labels below open it. -->
        <input type="file" id="photo" name="photo" accept="image/*"
            aria-describedby="photo-hint photo-status"
            <?= ($required && !$hasPhoto) ? 'required' : '' ?>>

        <!-- Filled by addItem.js once the API returns the processed PNG path -->
        <input type="hidden" id="tmp_file" name="tmp_file" value="<?= htmlspecialchars($tmpFile) ?>">

        <label for="photo" class="placeholder">
            <?= renderIcon('camera', ['class' => 'icon']) ?>
            <span><?= htmlspecialchars($t['photo_dropzone']) ?></span>
        </label>

        <img id="photo-preview" class="preview" src="<?= htmlspecialchars($tmpFile) ?>" alt="<?= htmlspecialchars($t['preview']) ?>" <?= $hasPhoto ? '' : 'hidden' ?>>
    </div>

    <label for="photo" class="dv-button secondary md">
        <?= renderIcon('camera', ['class' => 'dv-icon']) ?>
        <span class="when-empty"><?= htmlspecialchars($t['photo_choose']) ?></span>
        <span class="when-filled"><?= htmlspecialchars($t['photo_change']) ?></span>
    </label>

    <!-- Status of the background removal, updated by addItem.js -->
    <p id="photo-status" class="status" role="status"
        data-state="<?= $hasPhoto ? 'done' : 'idle' ?>"
        data-error="<?= htmlspecialchars($t['remove_background_error']) ?>"
        data-done="<?= htmlspecialchars($t['bg_removed']) ?>"
        data-loading="<?= htmlspecialchars($t['removing_background']) ?>"><?= $hasPhoto ? htmlspecialchars($t['bg_removed']) : '' ?></p>

    <p id="photo-hint" class="hint"><?= htmlspecialchars($t['photo_hint']) ?></p>
</fieldset>
