<?php

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        $basePath = defined('APP_BASE_PATH') ? APP_BASE_PATH : '/homeplate';
        $basePath = trim($basePath);
        if ($basePath === '') {
            return '';
        }
        $normalized = '/' . trim($basePath, '/');
        return $normalized === '/' ? '' : $normalized;
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = app_base_path();
        $suffix = ltrim($path, '/');
        if ($suffix === '') {
            return $base === '' ? '/' : $base;
        }
        if ($base === '') {
            return '/' . $suffix;
        }
        return $base . '/' . $suffix;
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $base = defined('APP_BASE_URL') ? rtrim(APP_BASE_URL, '/') : ('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . app_base_path());
        $suffix = ltrim($path, '/');
        if ($suffix === '') {
            return $base;
        }
        return $base . '/' . $suffix;
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return base_path('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('app_js_config')) {
    function app_js_config(): string
    {
        return json_encode(
            [
                'basePath' => app_base_path(),
                'baseUrl' => defined('APP_BASE_URL') ? APP_BASE_URL : base_url(),
            ],
            JSON_UNESCAPED_SLASHES
        ) ?: '{"basePath":"/homeplate","baseUrl":"http://localhost/homeplate"}';
    }
}

?>
