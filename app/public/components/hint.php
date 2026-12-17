<?php
/**
 * hint.php — small "?" button placed next to a field label. A tap opens the
 * shared hint dialog (components/hint-dialog.php) with a short explanation.
 *
 * The button only carries the texts in data-* attributes: js/hint.js copies them
 * into the ONE dialog of the page. So a page with five hints still has a single
 * <dialog>, and the button can sit inside a <legend> or a <p> (where a <dialog>
 * is not allowed).
 *
 * A page that renders a hint must also render the dialog and load the script:
 *   render('hint-dialog');
 *   <script src="js/hint.js"></script>
 *
 * $data keys (all required):
 *   - title (string) Dialog heading, usually the field label ("Harmonie").
 *   - text  (string) The explanation shown in the dialog.
 *
 * Example: render('hint', ['title' => $t['harmony'], 'text' => $t['hint_harmony']]);
 *
 * CSS: .dv-hint-button in css/components.css.
 */
global $t;
?>
<button type="button" class="dv-hint-button"
    aria-haspopup="dialog" aria-controls="hint-dialog"
    data-hint-title="<?= htmlspecialchars($title) ?>"
    data-hint-text="<?= htmlspecialchars($text) ?>">
    <?= renderIcon('hint', ['aria-label' => sprintf($t['hint_open'], $title)]) ?>
</button>
