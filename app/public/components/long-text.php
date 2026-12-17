<?php
/**
 * long-text.php — long text page content (Figma "page-texte-long" 110:3827),
 * used by terms.php and privacy.php.
 *
 * $data keys:
 *   - title    (string) Required. Page heading (h1).
 *   - intro    (string) Required. Muted introduction under the heading.
 *   - sections (array)  Required. List of ['title' => string, 'text' => string].
 *
 * Example:
 *   render('long-text', ['title' => $t['terms_title'], 'intro' => $t['terms_intro'], 'sections' => $t['terms_sections']]);
 *
 * CSS: .dv-long-text in css/components.css.
 */
?>
<article class="dv-long-text">
    <header>
        <h1><?= htmlspecialchars($title) ?></h1>
        <p><?= htmlspecialchars($intro) ?></p>
    </header>

    <?php foreach ($sections as $section) { ?>
        <section>
            <h2><?= htmlspecialchars($section['title']) ?></h2>
            <p><?= htmlspecialchars($section['text']) ?></p>
        </section>
    <?php } ?>
</article>
