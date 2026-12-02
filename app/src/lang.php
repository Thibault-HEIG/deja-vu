<?php
require_once __DIR__ . '/translations.php';

const DEFAULT_LANGUAGE = 'fr';
$language = DEFAULT_LANGUAGE;

if (isset($_GET['lang']) && array_key_exists($_GET['lang'], TRANSLATIONS)) {
    $language = $_GET['lang'];
    setcookie('language', $language, time() + 31536000, '/');
} elseif (isset($_COOKIE['language']) && array_key_exists($_COOKIE['language'], TRANSLATIONS)) {
    $language = $_COOKIE['language'];
}
