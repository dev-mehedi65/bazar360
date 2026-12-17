<?php
/** BAZAR360 — front controller. Every public page is served from pages/<route>.php */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$r = $_GET['r'] ?? '';
if ($r === '' && cfg('pretty_urls', true)) {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $b = base();
    if ($b !== '' && str_starts_with($path, $b)) $path = substr($path, strlen($b));
    $r = trim($path, '/');
    if ($r === 'index.php') $r = '';
}
$r = strtolower(preg_replace('~[^a-z0-9\-]~i', '', (string)$r));
$GLOBALS['ROUTE'] = $r;

$routes = [
    '' => 'home', 'markets' => 'markets', 'market-set' => 'market_set', 'prices' => 'prices', 'report' => 'report',
    'lists' => 'lists', 'orders' => 'orders', 'track' => 'track', 'buy' => 'buy', 'marketplace' => 'marketplace',
    'product' => 'product', 'category' => 'category', 'cart' => 'cart', 'search' => 'search', 'shop' => 'shop',
    'secondhand' => 'secondhand', 'coupons' => 'coupons', 'medicine' => 'medicine', 'food' => 'food', 'parcel' => 'parcel',
    'jobs' => 'jobs', 'community' => 'community', 'festival' => 'festival', 'directory' => 'directory',
    'protection' => 'cms', 'delivery-rules' => 'cms', 'privacy' => 'cms', 'business-model' => 'cms', 'learn' => 'learn',
    'support' => 'support', 'auth' => 'auth', 'logout' => 'logout', 'notifications' => 'notifications',
    'merchant' => 'merchant', 'khata' => 'khata', 'chat' => 'chat', 'observer' => 'observer', 'api' => 'api',
];

if (!isset($routes[$r])) {
    http_response_code(404);
    render_header('404');
    echo '<div><h1>404</h1><p class="muted">' . e(tb('পেজটি পাওয়া যায়নি।', 'Page not found.')) . '</p><p><a href="' . e(url()) . '">' . e(tb('← হোমে ফিরুন', '← Back to home')) . '</a></p></div>';
    render_footer();
    exit;
}

try {
    require __DIR__ . '/pages/' . $routes[$r] . '.php';
} catch (Throwable $ex) {
    if (cfg('debug')) throw $ex;
    error_log('[bazar360] ' . $ex->getMessage() . ' @ ' . $ex->getFile() . ':' . $ex->getLine());
    if (!headers_sent()) http_response_code(500);
    echo '<p style="padding:2rem;font-family:sans-serif">' . e(tb('দুঃখিত, কিছু একটা ভুল হয়েছে। একটু পরে আবার চেষ্টা করুন।', 'Sorry, something went wrong. Please try again shortly.')) . '</p>';
}
