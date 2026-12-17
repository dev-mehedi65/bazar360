<?php
/**
 * BAZAR360 — core bootstrap: config, database, session, language, auth, helpers.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

if (!is_file(ROOT . '/config.php')) {
    header('Location: install.php');
    exit;
}
$GLOBALS['CFG'] = require ROOT . '/config.php';
function cfg(string $k, $d = null) { return $GLOBALS['CFG'][$k] ?? $d; }

if (cfg('debug')) { ini_set('display_errors', '1'); error_reporting(E_ALL); }
else { ini_set('display_errors', '0'); }
date_default_timezone_set('Asia/Dhaka');

// ---------- session ----------
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('b360s');
    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24 * 30,
        'path' => (cfg('base') ?: '') . '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

// ---------- database ----------
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = 'mysql:host=' . cfg('db_host') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4';
    $pdo = new PDO($dsn, cfg('db_user'), cfg('db_pass'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+06:00'");
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function row(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function val(string $sql, array $p = []) { $r = q($sql, $p)->fetchColumn(); return $r === false ? null : $r; }

// ---------- settings ----------
function setting(string $k, $d = '') {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try { foreach (rows('SELECT k, v FROM settings') as $r) $cache[$r['k']] = $r['v']; } catch (Throwable $e) {}
    }
    return array_key_exists($k, $cache) && $cache[$k] !== null ? $cache[$k] : $d;
}
function set_setting(string $k, string $v): void {
    q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
}

// ---------- language ----------
if (isset($_GET['lang']) && in_array($_GET['lang'], ['bn', 'en'], true)) {
    setcookie('lang', $_GET['lang'], time() + 31536000, (cfg('base') ?: '') . '/');
    $_COOKIE['lang'] = $_GET['lang'];
}
define('LANG', in_array($_COOKIE['lang'] ?? '', ['bn', 'en'], true) ? $_COOKIE['lang'] : (setting('default_lang', 'en') === 'bn' ? 'bn' : 'en'));

function dict(): array {
    static $d = null;
    if ($d === null) {
        $d = json_decode((string)@file_get_contents(ROOT . '/includes/lang/bn.json'), true) ?: [];
        $extra = ROOT . '/includes/lang/bn_extra.php';
        if (is_file($extra)) $d = array_merge($d, require $extra);
    }
    return $d;
}
/** Translate an English UI string (site default language is English, like the original). */
function t(string $en, array $vars = []): string {
    $s = $en;
    if (LANG === 'bn') { $d = dict(); if (isset($d[$en])) $s = $d[$en]; }
    foreach ($vars as $k => $v) $s = str_replace('{' . $k . '}', (string)$v, $s);
    return LANG === 'bn' ? bn_digits($s) : $s;
}
/** Pick between a Bangla and an English string. */
function tb(string $bn, string $en): string { return LANG === 'bn' ? $bn : $en; }
/** Localised field from a DB row: name_bn / name_en (falls back to the other). */
function L(?array $r, string $f): string {
    if (!$r) return '';
    $a = (string)($r[$f . '_' . LANG] ?? '');
    if ($a !== '') return $a;
    return (string)($r[$f . '_' . (LANG === 'bn' ? 'en' : 'bn')] ?? ($r[$f] ?? ''));
}
/** Bilingual setting: setting('x_bn') / setting('x_en'). */
function S(string $k, string $d = ''): string {
    $v = setting($k . '_' . LANG, '');
    return $v !== '' ? $v : setting($k . '_' . (LANG === 'bn' ? 'en' : 'bn'), $d);
}
function bn_digits(string $s): string { return LANG === 'bn' ? strtr($s, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']) : $s; }
function en_digits(string $s): string { return strtr($s, ['০'=>'0','১'=>'1','২'=>'2','৩'=>'3','৪'=>'4','৫'=>'5','৬'=>'6','৭'=>'7','৮'=>'8','৯'=>'9']); }
function n($x): string {
    if ($x === null || $x === '') return '';
    $f = (float)$x;
    $s = (floor($f) == $f) ? number_format($f, 0) : rtrim(rtrim(number_format($f, 2), '0'), '.');
    return bn_digits($s);
}
function money($x): string { return '৳' . n($x); }
function money_range($a, $b = null): string { return ($b !== null && (float)$b != (float)$a) ? money($a) . '–' . money($b) : money($a); }
function unit_of(array $r): string { return LANG === 'en' ? (string)($r['unit'] ?? '') : (string)($r['unit'] ?? ''); } // original shows Bangla units in both languages
function short_date(?string $d): string {
    if (!$d) return '';
    $ts = strtotime($d);
    if (LANG === 'en') return date('j M', $ts);
    $m = ['জানু','ফেব','মার্চ','এপ্রি','মে','জুন','জুলাই','আগ','সেপ','অক্টো','নভে','ডিসে'];
    return bn_digits(date('j', $ts)) . ' ' . $m[(int)date('n', $ts) - 1];
}

// ---------- html / url helpers ----------
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function base(): string { return rtrim((string)cfg('base', ''), '/'); }
function url(string $route = '', array $params = []): string {
    $route = ltrim($route, '/');
    if (cfg('pretty_urls', true)) {
        $u = base() . '/' . $route;
        return $params ? $u . '?' . http_build_query($params) : $u;
    }
    $p = $route !== '' ? ['r' => $route] + $params : $params;
    return base() . '/index.php' . ($p ? '?' . http_build_query($p) : '');
}
function asset(string $path): string {
    if ($path === '') return '';
    if (preg_match('~^(https?:)?//|^data:~', $path)) return $path;
    $v = is_file(ROOT . '/' . $path) ? '?v=' . filemtime(ROOT . '/' . $path) : '';
    return base() . '/' . ltrim($path, '/') . (str_starts_with($path, 'assets/') ? $v : '');
}
function redirect(string $to): never { header('Location: ' . $to); exit; }
function back(string $fallback = ''): never { redirect($_SERVER['HTTP_REFERER'] ?? ($fallback ?: url())); }
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'][] = [$type, $msg]; return null; }
    $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f;
}
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }
function input(string $k, $d = '') { $v = $_POST[$k] ?? $_GET[$k] ?? $d; return is_string($v) ? trim($v) : $v; }

// ---------- CSRF ----------
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? ''))) {
        http_response_code(419); exit('Session expired — please go back and try again.');
    }
}

// ---------- auth ----------
function user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $u = row('SELECT * FROM users WHERE id = ? AND status = "active"', [$_SESSION['uid']]);
            if (!$u) unset($_SESSION['uid']);
        }
    }
    return $u;
}
function uid(): ?int { $u = user(); return $u ? (int)$u['id'] : null; }
function role_is(string ...$roles): bool { $u = user(); return $u && in_array($u['role'], $roles, true); }
function is_admin(): bool { return role_is('admin'); }
function is_staff(): bool { return role_is('admin', 'moderator'); }
function is_merchant(): bool { $u = user(); return $u && ($u['role'] === 'merchant' || (int)$u['is_merchant'] === 1 || $u['role'] === 'admin'); }
function login_user(int $id): void { session_regenerate_id(true); $_SESSION['uid'] = $id; }
function logout_user(): void { unset($_SESSION['uid']); session_regenerate_id(true); }
function require_login(): void { if (!user()) { flash(t('Sign in first.'), 'err'); redirect(url('auth', ['next' => $_SERVER['REQUEST_URI'] ?? ''])); } }

function add_points(int $userId, int $pts, string $reason): void {
    q('INSERT INTO points_ledger (user_id, points, reason) VALUES (?,?,?)', [$userId, $pts, $reason]);
    q('UPDATE users SET points = points + ? WHERE id = ?', [$pts, $userId]);
}
function notify(?int $userId, string $title, string $body = '', string $link = ''): void {
    q('INSERT INTO notifications (user_id, title, body, link) VALUES (?,?,?,?)', [$userId, $title, $body, $link]);
}

// ---------- uploads ----------
/** Save an uploaded image (or video when $video) — returns relative path or '' */
function save_upload(string $field, string $dir = 'uploads', bool $video = false, ?int $index = null): string {
    $f = $_FILES[$field] ?? null;
    if (!$f) return '';
    $name = $index === null ? $f['name'] : ($f['name'][$index] ?? '');
    $tmp = $index === null ? $f['tmp_name'] : ($f['tmp_name'][$index] ?? '');
    $err = $index === null ? $f['error'] : ($f['error'][$index] ?? 4);
    $size = $index === null ? $f['size'] : ($f['size'][$index] ?? 0);
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) return '';
    if ($size > (int)cfg('max_upload_mb', 8) * 1024 * 1024 * ($video ? 6 : 1)) return '';
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ok = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if ($video) $ok += ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov', 'video/3gpp' => '3gp'];
    if (!isset($ok[$mime])) return '';
    $sub = $dir . '/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $sub)) mkdir(ROOT . '/' . $sub, 0755, true);
    $file = $sub . '/' . bin2hex(random_bytes(8)) . '.' . $ok[$mime];
    if (!move_uploaded_file($tmp, ROOT . '/' . $file)) return '';
    @chmod(ROOT . '/' . $file, 0644);
    return $file;
}
function save_uploads(string $field, string $dir = 'uploads'): array {
    $out = [];
    if (empty($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) { $one = save_upload($field, $dir); return $one ? [$one] : []; }
    foreach (array_keys($_FILES[$field]['name']) as $i) { $p = save_upload($field, $dir, false, (int)$i); if ($p) $out[] = $p; }
    return $out;
}

// ---------- site data helpers ----------
function notices(string $placement): array {
    return rows('SELECT * FROM notices WHERE placement = ? AND active = 1
                 AND (starts_at IS NULL OR starts_at <= CURDATE()) AND (ends_at IS NULL OR ends_at >= CURDATE())
                 ORDER BY sort, id', [$placement]);
}
function markets(): array {
    static $m = null;
    if ($m === null) $m = rows('SELECT * FROM markets WHERE active = 1 ORDER BY sort, id');
    return $m;
}
function market(?int $id): ?array { foreach (markets() as $m) if ((int)$m['id'] === $id) return $m; return null; }
function current_market_id(): int {
    $id = (int)($_COOKIE['market'] ?? 0);
    if ($id && market($id)) return $id;
    return (int)setting('default_market', '1');
}
function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { $c = 0; foreach (cart() as $l) $c += 1; return $c; }
function order_code(string $prefix = 'B360'): string { return $prefix . '-' . date('ymd') . '-' . str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT); }
function add_order_event(int $orderId, string $status, string $note = ''): void {
    q('INSERT INTO order_events (order_id, status, note, by_user) VALUES (?,?,?,?)', [$orderId, $status, $note, uid()]);
    q('UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?', [$status, $orderId]);
}
function order_statuses(): array {
    return [
        'placed' => ['অর্ডার হয়েছে', 'Order placed'],
        'confirmed' => ['পার্টনার নিশ্চিত করেছেন', 'Partner confirmed'],
        'priced' => ['দাম জানানো হয়েছে', 'Price quoted'],
        'awaiting_payment' => ['পেমেন্টের অপেক্ষায়', 'Awaiting payment'],
        'paid' => ['পেমেন্ট হয়েছে', 'Paid'],
        'buying' => ['কেনা হচ্ছে', 'Buying'],
        'picked_up' => ['পার্টনার পিকআপ করেছেন', 'Partner picked up'],
        'on_the_way' => ['ডেলিভারি চলছে', 'On the way'],
        'delivered' => ['ডেলিভারি হয়েছে', 'Delivered'],
        'cancelled' => ['বাতিল হয়েছে', 'Cancelled'],
        'returned' => ['ফেরত গেছে', 'Returned'],
    ];
}
function status_label(string $s): string { $m = order_statuses(); return isset($m[$s]) ? tb($m[$s][0], $m[$s][1]) : $s; }
function kind_label(string $k): string {
    return ['shop' => tb('দোকানের পণ্য', 'Shop order'), 'buyforme' => tb('কিনে দিন', 'Buy For Me'), 'parcel' => tb('পার্সেল', 'Parcel'),
            'medicine' => tb('ওষুধ', 'Medicine'), 'food' => tb('খাবার', 'Food')][$k] ?? $k;
}
function observer_discount(): float { return (float)setting('observer_discount_pct', '5'); }
function offer_price($p): float { return round((float)$p * (1 - observer_discount() / 100)); }
function json_out($data, int $code = 200): never { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function log_admin(string $action, string $target): void { try { q('INSERT INTO admin_log (user_id, action, target) VALUES (?,?,?)', [uid(), $action, $target]); } catch (Throwable $e) {} }
