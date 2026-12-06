<?php global $t; ?>
<?php if (isset($_SESSION['user_id'])) { ?>
        <p><a href="logout.php"><?= $t['logout'] ?></a></p>
<?php } ?>
<footer>
        <p class="us">© <a href="https://www.linkedin.com/in/loana-babey/" class="student-name">Loana Babey</a> & <a href="https://www.linkedin.com/in/thibault-moret-marketing-communication-ai/" class="student-name">Thibault Moret</a></p>
        <p class="them"><?= htmlspecialchars($t['footer_project']) ?> <a href="https://www.linkedin.com/school/heig-vd/" class="company-name">HEIG-VD</a></p>
</footer>
