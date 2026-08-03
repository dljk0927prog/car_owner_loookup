<?php
/**
 * Simple i18n helper — English default, Chinese optional.
 * Usage: __('key') or __('key', ['name' => $value])
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

$allowedLangs = ['en', 'zh'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$currentLang = $_SESSION['lang'];
$langFile = __DIR__ . '/../lang/' . $currentLang . '.php';

if (!file_exists($langFile)) {
    $langFile = __DIR__ . '/../lang/en.php';
    $currentLang = 'en';
}

$GLOBALS['translations'] = require $langFile;
$GLOBALS['current_lang'] = $currentLang;

/**
 * Translate a key. Supports {placeholder} replacement.
 */
function __(string $key, array $replace = []): string {
    $text = $GLOBALS['translations'][$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace('{' . $k . '}', (string)$v, $text);
    }
    return $text;
}

function current_lang(): string {
    return $GLOBALS['current_lang'] ?? 'en';
}

function html_lang(): string {
    return current_lang() === 'zh' ? 'zh-CN' : 'en';
}

/**
 * Build a URL that switches language while keeping other query params.
 */
function lang_switch_url(string $lang): string {
    $params = $_GET;
    $params['lang'] = $lang;
    $page = $params['page'] ?? 'login';
    unset($params['page']);
    $query = http_build_query($params);
    return 'index.php?page=' . urlencode($page) . ($query ? '&' . $query : '');
}

/**
 * Compact language switcher HTML (EN | 中文).
 */
function lang_switcher_html(string $extraClass = ''): string {
    $enActive = current_lang() === 'en' ? ' active' : '';
    $zhActive = current_lang() === 'zh' ? ' active' : '';
    $class = trim('lang-switcher ' . $extraClass);
    return '<div class="' . htmlspecialchars($class) . '">'
        . '<a href="' . htmlspecialchars(lang_switch_url('en')) . '" class="lang-btn' . $enActive . '">EN</a>'
        . '<span class="lang-sep">|</span>'
        . '<a href="' . htmlspecialchars(lang_switch_url('zh')) . '" class="lang-btn' . $zhActive . '">中文</a>'
        . '</div>';
}

/**
 * Export selected keys as a JS object for frontend scripts.
 */
function js_translations(array $keys): string {
    $out = [];
    foreach ($keys as $key) {
        $out[$key] = __($key);
    }
    return json_encode($out, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
}
