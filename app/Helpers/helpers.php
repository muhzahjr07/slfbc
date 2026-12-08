<?php

declare(strict_types=1);

/**
 * Global Template Helper Functions
 * Sri Lanka–France Business Council
 */

if (!function_exists('e')) {
    function e(mixed $value): string {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string {
        $baseUrl = rtrim($GLOBALS['config']['app']['url'] ?? '', '/');
        $cleanPath = '/' . ltrim($path, '/');
        return $cleanPath === '/' ? ($baseUrl ?: '') . '/' : ($baseUrl ?: '') . $cleanPath;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        $baseUrl = rtrim($GLOBALS['config']['app']['url'] ?? '', '/');
        return ($baseUrl ?: '') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        return \App\Core\CSRF::getToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return \App\Core\CSRF::field();
    }
}

if (!function_exists('old')) {
    function old(string $field, mixed $default = ''): mixed {
        $flashOld = \App\Core\Session::getFlash('old', []);
        return $flashOld[$field] ?? $default;
    }
}

if (!function_exists('flash')) {
    function flash(string $key): mixed {
        return \App\Core\Session::getFlash($key);
    }
}

if (!function_exists('auth')) {
    function auth(): ?array {
        return \App\Core\Auth::user();
    }
}

if (!function_exists('isRouteActive')) {
    function isRouteActive(string $pattern): bool {
        $current = '/' . trim($GLOBALS['current_request_path'] ?? '/', '/');
        $cleanPattern = '/' . trim($pattern, '/');

        if ($cleanPattern === '/') {
            return $current === '/';
        }

        return $current === $cleanPattern || str_starts_with($current, $cleanPattern . '/');
    }
}

if (!function_exists('youtube_video_id')) {
    function youtube_video_id(?string $url): ?string {
        if (empty($url)) {
            return null;
        }
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|live\/|shorts\/))([A-Za-z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}

if (!function_exists('render_article_content')) {
    function render_article_content(?string $content): string {
        $text = (string)($content ?? '');
        if ($text === '') {
            return '';
        }

        // Plain-text fallback when content does not contain structural HTML tags
        if (!preg_match('/<(?:p|h[2-4]|ul|ol|li|blockquote)\b/i', $text)) {
            return nl2br(e($text));
        }

        // Allow safe editorial HTML while stripping scripts, iframes, styles, and event handlers
        $clean = preg_replace('/<(script|style|iframe|object|embed)\b[^>]*>.*?<\/\1>/is', '', $text) ?? $text;
        $clean = strip_tags($clean, '<p><br><strong><em><b><i><ul><ol><li><h3><h4><blockquote><a>');
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $clean) ?? $clean;
        return $clean;
    }
}
