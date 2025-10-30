<?php
// Common helpers
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function slugify(string $text): string {
    $text = preg_replace('~[\p{Pd}\s]+~u', '-', $text); // spaces/dashes to hyphen
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('~[^\w-]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text ?: 'post');
}

function redirect(string $path){
    header('Location: ' . $path);
    exit;
}

function asset(string $path): string {
    return '/assets/' . ltrim($path, '/');
}
