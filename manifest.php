<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/manifest+json; charset=utf-8');
echo json_encode([
  'name' => setting('site_name', 'BAZAR360'), 'short_name' => setting('site_name', 'BAZAR360'),
  'start_url' => base() . '/', 'display' => 'standalone', 'background_color' => '#0b6b3a', 'theme_color' => setting('theme_color', '#0b6b3a'),
  'icons' => [['src' => asset(setting('logo', 'images/logo.jpg')), 'sizes' => '1024x1024', 'type' => 'image/jpeg']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
