<?php
/**
 * Footer partial, shown at the bottom of every page (styled in theme.css).
 * When the page has a bottom navigation, theme.css adds space under the footer
 * so the fixed bar does not cover it.
 *
 * Usage: render('footer');
 * No $data keys (every link is absolute).
 */
global $t;
?>
<footer class="dv-footer">
    <p>© <a href="https://www.linkedin.com/in/loana-babey/" class="student-name">Loana Babey</a> &amp; <a href="https://www.linkedin.com/in/thibault-moret-marketing-communication-ai/" class="student-name">Thibault Moret</a></p>
    <p><?= htmlspecialchars($t['footer_project']) ?> <a href="https://www.linkedin.com/school/heig-vd/" class="company-name">HEIG-VD</a></p>
</footer>
