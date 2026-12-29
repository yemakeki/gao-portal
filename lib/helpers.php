<?php
// Small shared helpers. No libraries needed.

// Load one PHP array file from data/ (for example: load_data('services')).
function load_data(string $name): array
{
    $file = dirname(__DIR__) . '/data/' . $name . '.php';
    return is_file($file) ? require $file : [];
}

// Always use this before printing data or form input in HTML.
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Only allow http/https links in href attributes.
function safe_url(?string $url): string
{
    $url = trim((string) $url);
    return preg_match('#^https?://#i', $url) ? e($url) : '';
}

// Build a mailto: link for the church email.
function mailto_link(string $email, string $subject = ''): string
{
    $link = 'mailto:' . rawurlencode($email);
    return $subject !== '' ? $link . '?subject=' . rawurlencode($subject) : $link;
}

// Validate a local image path under public/ (spaces are allowed).
function safe_asset_path(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/') || preg_match('#^[a-z]+://#i', $path)) {
        return '';
    }
    $parts = array_filter(explode('/', $path), 'strlen');
    foreach ($parts as $part) {
        if ($part === '.' || !preg_match('/^[A-Za-z0-9 ._-]+$/u', $part)) {
            return '';
        }
    }
    return $parts === [] ? '' : implode('/', array_map('rawurlencode', $parts));
}
