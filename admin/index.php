<?php
/** BAZAR360 Admin & Moderator panel — edit everything on the site without touching code. */
require dirname(__DIR__) . '/includes/bootstrap.php';
$GLOBALS['ROUTE'] = 'admin';
$self = base() . '/admin/';
function aurl(array $p = []): string { return base() . '/admin/' . ($p ? '?' . http_build_query($p) : ''); }

// ---------- login ----------
if (input('m') === 'logout') { logout_user(); redirect(aurl()); }
$loginErr = '';
if (!is_staff()) {
    if (is_post() && input('act') === 'login') {
        csrf_check();
        $u = row('SELECT * FROM users WHERE email = ?', [strtolower((string)input('email'))]);
        $key = 'adm_fail_' . md5((string)input('email'));
        if (($_SESSION[$key] ?? 0) >= 6) $loginErr = tb('অনেকবার ভুল — কিছুক্ষণ পরে চেষ্টা করুন।', 'Too many attempts — try again later.');
        elseif ($u && password_verify((string)input('password'), $u['password_hash']) && in_array($u['role'], ['admin', 'moderator'], true) && $u['status'] === 'active') { unset($_SESSION[$key]); login_user((int)$u['id']); log_admin('login', $u['email']); redirect(aurl()); }
        else { $_SESSION[$key] = ($_SESSION[$key] ?? 0) + 1; $loginErr = tb('ইমেইল/পাসওয়ার্ড ভুল, অথবা এটি অ্যাডমিন/মডারেটর অ্যাকাউন্ট নয়।', 'Wrong email/password, or this is not an admin/moderator account.'); }
    }
    admin_head(tb('অ্যাডমিন লগইন', 'Admin login'), false); ?>
    <div class="a-login"><form method="post" class="a-card"><?= csrf_field() ?><input type="hidden" name="act" value="login">
      <div style="text-align:center"><img src="<?= e(asset(setting('logo', 'images/logo.jpg'))) ?>" alt="" style="width:64px;height:64px;border-radius:14px"><h1><?= e(setting('site_name', 'BAZAR360')) ?> — <?= e(tb('অ্যাডমিন', 'Admin')) ?></h1></div>
      <?php if ($loginErr): ?><p class="a-err"><?= e($loginErr) ?></p><?php endif; ?>
      <label><?= e(tb('ইমেইল', 'Email')) ?><input type="email" name="email" required autocomplete="username"></label>
      <label><?= e(tb('পাসওয়ার্ড', 'Password')) ?><input type="password" name="password" required autocomplete="current-password"></label>
      <button class="a-btn a-btn-green" type="submit"><?= e(tb('লগইন', 'Log in')) ?></button>
      <p class="a-muted"><a href="<?= e(url()) ?>">← <?= e(tb('সাইটে ফিরুন', 'Back to the site')) ?></a> · <a href="?lang=<?= LANG === 'bn' ? 'en' : 'bn' ?>"><?= LANG === 'bn' ? 'English' : 'বাংলা' ?></a></p>
    </form></div>
    <?php admin_foot(); exit;
}

$MODULES = require __DIR__ . '/modules.php';
$role = user()['role'];
$MODULES = array_filter($MODULES, fn($m) => in_array($role, $m['roles'], true));
$m = (string)input('m', 'dashboard');
$a = (string)input('a', 'list');
if ($m !== 'dashboard' && !isset($MODULES[$m])) { http_response_code(403); $m = 'dashboard'; }
$mod = $MODULES[$m] ?? null;

function opts($o) { return is_callable($o) ? $o() : (array)$o; }
function pk(array $mod): string { return $mod['pk'] ?? 'id'; }
function field_value(string $type, string $name, array $f) {
    switch ($type) {
        case 'checkbox': return isset($_POST[$name]) ? 1 : 0;
        case 'number': $v = trim((string)($_POST[$name] ?? '')); return $v === '' ? null : (float)en_digits($v);
        case 'date': $v = trim((string)($_POST[$name] ?? '')); return $v === '' ? null : $v;
        case 'select': $v = (string)($_POST[$name] ?? ''); return $v === '' ? null : $v;
        case 'image':
            $up = save_upload('file_' . $name, 'uploads/cms');
            if ($up) return $up;
            if (!empty($_POST['clear_' . $name])) return '';
            return trim((string)($_POST[$name] ?? ''));
        default: return (string)($_POST[$name] ?? '');
    }
}

// ---------- POST actions ----------
if (is_post()) {
    csrf_check();
    $act = (string)input('act');
    if ($mod && !empty($mod['table']) && empty($mod['readonly'])) {
        $t = $mod['table']; $pk = pk($mod); $id = (string)input('id');
        if ($act === 'save') {
            $cols = []; $vals = [];
            foreach ($mod['fields'] ?? [] as $name => $f) {
                if ($f[0] === 'readonly') continue;
                if ($f[0] === 'password') { $pw = (string)($_POST[$name] ?? ''); if ($pw !== '') { $cols[] = $name; $vals[] = password_hash($pw, PASSWORD_DEFAULT); } continue; }
                $cols[] = $name; $vals[] = field_value($f[0], $name, $f);
            }
            if ($m === 'users' && $id !== '' && (int)$id === uid() && ($_POST['role'] ?? 'admin') !== 'admin') { flash(tb('নিজের অ্যাডমিন ভূমিকা সরানো যাবে না।', 'You cannot remove your own admin role.'), 'err'); redirect(aurl(['m' => $m, 'a' => 'edit', 'id' => $id])); }
            if ($t === 'pages') { $cols[] = 'updated_at'; $vals[] = date('Y-m-d H:i:s'); }
            if ($id !== '') {
                q("UPDATE `$t` SET " . implode(', ', array_map(fn($c) => "`$c` = ?", $cols)) . " WHERE `$pk` = ?", array_merge($vals, [$id]));
            } else {
                if ($m === 'users' && !in_array('password_hash', $cols, true)) { $cols[] = 'password_hash'; $vals[] = password_hash(bin2hex(random_bytes(6)), PASSWORD_DEFAULT); }
                q("INSERT INTO `$t` (" . implode(',', array_map(fn($c) => "`$c`", $cols)) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', $vals);
                $id = $pk === 'id' ? (string)db()->lastInsertId() : (string)input($pk);
            }
            if ($m === 'tickets' && trim((string)input('reply')) !== '') { $tk = row('SELECT user_id FROM tickets WHERE id = ?', [$id]); if ($tk && $tk['user_id']) notify((int)$tk['user_id'], tb('অভিযোগের জবাব এসেছে', 'Your complaint has a reply'), mb_substr((string)input('reply'), 0, 120), 'support'); }
            log_admin('save', "$t#$id");
            flash(tb('সেভ হয়েছে ✓ — সাইটে এখনই বদলে গেছে।', 'Saved ✓ — the site has changed already.'));
            redirect(aurl(['m' => $m] + (input('stay') ? ['a' => 'edit', 'id' => $id] : [])));
        }
        if ($act === 'delete' && $id !== '') {
            if ($m === 'users' && (int)$id === uid()) { flash(tb('নিজেকে মোছা যাবে না।', 'You cannot delete yourself.'), 'err'); redirect(aurl(['m' => $m])); }
            q("DELETE FROM `$t` WHERE `$pk` = ?", [$id]); log_admin('delete', "$t#$id");
            flash(tb('মুছে ফেলা হয়েছে।', 'Deleted.')); redirect(aurl(['m' => $m]));
        }
        if ($act === 'row_action' && $id !== '') {
            $do = (string)input('do');
            $map = ['approve' => ['status', 'approved'], 'block' => ['status', 'blocked'], 'hide' => ['status', 'hidden'], 'live' => ['status', 'live'], 'close' => ['status', 'closed']];
            if ($m === 'price_reports' && in_array($do, ['verify', 'reject'], true)) {
                $r = row('SELECT * FROM price_reports WHERE id = ?', [$id]);
                if ($r) {
                    $new = $do === 'verify' ? 'verified' : 'rejected';
                    if ($do === 'verify' && !$r['item_id']) {
                        $iid = val('SELECT id FROM items WHERE name_bn = ? OR name_en = ?', [$r['item_name'], $r['item_name']]);
                        if (!$iid) { q('INSERT INTO items (name_bn, unit, photo) VALUES (?,?,?)', [$r['item_name'], 'কেজি', $r['photo']]); $iid = db()->lastInsertId(); }
                        q('UPDATE price_reports SET item_id = ? WHERE id = ?', [$iid, $id]);
                    }
                    q('UPDATE price_reports SET status = ? WHERE id = ?', [$new, $id]);
                    if ($do === 'verify' && $r['status'] !== 'verified' && $r['user_id']) { add_points((int)$r['user_id'], (int)setting('report_points', '5'), 'Price report #' . $id); notify((int)$r['user_id'], tb('আপনার দাম যাচাই হয়েছে — +' . setting('report_points', '5') . ' পয়েন্ট', 'Your price was verified — +' . setting('report_points', '5') . ' points'), $r['item_name'], 'observer'); }
                    if ($do === 'reject' && $r['user_id']) notify((int)$r['user_id'], tb('একটি দামের রিপোর্ট বাতিল হয়েছে', 'A price report was rejected'), $r['item_name'], 'prices?tab=mine');
                }
            } elseif (isset($map[$do])) {
                q("UPDATE `$t` SET `{$map[$do][0]}` = ? WHERE `$pk` = ?", [$map[$do][1], $id]);
                if ($m === 'shops' && $do === 'approve') { $own = val('SELECT owner_id FROM shops WHERE id = ?', [$id]); if ($own) notify((int)$own, tb('আপনার দোকান অনুমোদিত হয়েছে 🎉', 'Your shop has been approved 🎉'), '', 'merchant'); }
            }
            log_admin($do, "$t#$id");
            back(aurl(['m' => $m]));
        }
    }
    if ($m === 'orders' && $act === 'order_update') {
        $o = row('SELECT * FROM orders WHERE id = ?', [(int)input('id')]);
        if ($o) {
            $sub = input('subtotal') !== '' ? (float)input('subtotal') : (float)$o['subtotal'];
            $fee = input('delivery_fee') !== '' ? (float)input('delivery_fee') : (float)$o['delivery_fee'];
            $disc = (float)$o['discount'];
            q('UPDATE orders SET subtotal = ?, delivery_fee = ?, total = ?, trx_id = ? WHERE id = ?', [$sub, $fee, max(0, $sub + $fee - $disc), (string)input('trx_id'), $o['id']]);
            $ns = (string)input('status');
            if ($ns !== $o['status'] || trim((string)input('note')) !== '') {
                add_order_event((int)$o['id'], $ns, (string)input('note'));
                if ($o['user_id']) notify((int)$o['user_id'], $o['code'] . ': ' . status_label($ns), (string)input('note'), 'orders?code=' . $o['code']);
                if ($ns === 'delivered' && $o['status'] !== 'delivered' && $o['user_id']) add_points((int)$o['user_id'], (int)setting('delivery_points', '10'), 'Delivered ' . $o['code']);
            }
            log_admin('order', $o['code']);
            flash(tb('অর্ডার আপডেট হয়েছে।', 'Order updated.'));
        }
        redirect(aurl(['m' => 'orders', 'a' => 'edit', 'id' => (int)input('id')]));
    }
    if ($m === 'settings' && $act === 'settings_save' && is_admin()) {
        foreach ((array)($_POST['s'] ?? []) as $k => $v) if (preg_match('~^[a-z0-9_]+$~', (string)$k)) set_setting((string)$k, is_array($v) ? implode(',', $v) : trim((string)$v));
        foreach (['logo'] as $img) { $up = save_upload('file_' . $img, 'uploads/cms'); if ($up) set_setting($img, $up); }
        foreach (['show_welcome_popup', 'auto_verify_reports', 'shop_auto_approve', 'product_moderation', 'secondhand_moderation', 'jobs_moderation'] as $cb) set_setting($cb, isset($_POST['cb'][$cb]) ? '1' : '0');
        log_admin('settings', '');
        flash(tb('সেটিংস সেভ হয়েছে ✓', 'Settings saved ✓')); redirect(aurl(['m' => 'settings']));
    }
    if ($m === 'chats' && $act === 'chat_reply') {
        $th = preg_replace('~[^a-zA-Z0-9\-]~', '', (string)input('t'));
        if ($th !== '' && trim((string)input('body')) !== '') {
            q('INSERT INTO chat_messages (thread, sender_id, is_staff, body) VALUES (?,?,1,?)', [$th, uid(), (string)input('body')]);
            foreach (rows('SELECT DISTINCT sender_id FROM chat_messages WHERE thread = ? AND is_staff = 0 AND sender_id IS NOT NULL', [$th]) as $s) notify((int)$s['sender_id'], tb('সাপোর্ট থেকে মেসেজ', 'Message from support'), mb_substr((string)input('body'), 0, 80), 'chat?t=' . $th);
        }
        redirect(aurl(['m' => 'chats', 't' => $th]));
    }
    redirect(aurl(['m' => $m]));
}

// ---------- layout ----------
function admin_head(string $title, bool $nav = true): void {
    global $MODULES, $m; ?><!doctype html><html lang="<?= LANG ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title><?= e($title) ?> — <?= e(setting('site_name', 'BAZAR360')) ?> Admin</title><link rel="icon" href="<?= e(asset(setting('logo', 'images/logo.jpg'))) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>"></head><body data-csrf="<?= e(csrf_token()) ?>">
<?php if ($nav): $groups = ['content' => tb('কনটেন্ট', 'Content'), 'bazar' => tb('বাজার ও দাম', 'Bazar & prices'), 'shop' => tb('দোকান ও পোস্ট', 'Shops & posts'), 'offers' => tb('অফার ও ডেলিভারি', 'Offers & delivery'), 'ops' => tb('অর্ডার ও সাপোর্ট', 'Orders & support'), 'admin' => tb('অ্যাডমিন', 'Admin')]; ?>
<header class="a-top"><button type="button" class="a-burger" onclick="document.body.classList.toggle('nav-open')">☰</button><a class="a-brand" href="<?= e(aurl()) ?>"><img src="<?= e(asset(setting('logo', 'images/logo.jpg'))) ?>" alt=""><?= e(setting('site_name', 'BAZAR360')) ?> <small><?= e(is_admin() ? tb('অ্যাডমিন', 'Admin') : tb('মডারেটর', 'Moderator')) ?></small></a>
  <span class="a-sp"></span><a href="?<?= e(http_build_query(array_merge($_GET, ['lang' => LANG === 'bn' ? 'en' : 'bn']))) ?>" class="a-chip"><?= LANG === 'bn' ? 'EN' : 'বাংলা' ?></a><a href="<?= e(url()) ?>" target="_blank" class="a-chip">🌐 <?= e(tb('সাইট', 'Site')) ?></a><a href="<?= e(aurl(['m' => 'logout'])) ?>" class="a-chip">🚪</a></header>
<nav class="a-nav"><a href="<?= e(aurl()) ?>" class="<?= $m === 'dashboard' ? 'on' : '' ?>">📊 <?= e(tb('ড্যাশবোর্ড', 'Dashboard')) ?></a>
  <?php foreach ($groups as $g => $gt): $items = array_filter($MODULES, fn($x) => $x['group'] === $g); if (!$items) continue; ?><h4><?= e($gt) ?></h4><?php foreach ($items as $k => $x): ?><a href="<?= e(aurl(['m' => $k])) ?>" class="<?= $m === $k ? 'on' : '' ?>"><?= $x['icon'] ?> <?= e($x['title']) ?><?php $pc = pending_count($k); if ($pc): ?><b class="a-badge"><?= n($pc) ?></b><?php endif; ?></a><?php endforeach; endforeach; ?>
</nav><main class="a-main">
<?php foreach (flash() as [$type, $msg]): ?><p class="<?= $type === 'err' ? 'a-err' : 'a-ok' ?>"><?= e($msg) ?></p><?php endforeach; ?>
<?php else: ?><main class="a-main a-main-full"><?php endif;
}
function admin_foot(): void { ?></main><script src="<?= e(asset('assets/js/admin.js')) ?>"></script></body></html><?php }
function pending_count(string $k): int {
    static $c = null;
    if ($c === null) $c = [
        'price_reports' => (int)val("SELECT COUNT(*) FROM price_reports WHERE status='pending'"), 'shops' => (int)val("SELECT COUNT(*) FROM shops WHERE status='pending'"),
        'products' => (int)val("SELECT COUNT(*) FROM products WHERE status='pending'"), 'orders' => (int)val("SELECT COUNT(*) FROM orders WHERE status='placed'"),
        'tickets' => (int)val("SELECT COUNT(*) FROM tickets WHERE status='open'"), 'secondhand' => (int)val("SELECT COUNT(*) FROM secondhand WHERE status='pending'"),
        'jobs' => (int)val("SELECT COUNT(*) FROM jobs WHERE status='pending'")];
    return $c[$k] ?? 0;
}
function show_cell(string $col, $v, array $mod): string {
    if ($v === null || $v === '') return '<span class="a-muted">—</span>';
    $f = $mod['fields'][$col] ?? null;
    if (in_array($col, ['photo', 'image'], true) || ($f && $f[0] === 'image')) return '<img class="a-thumb" src="' . e(asset((string)$v)) . '" alt="">';
    if ($f && $f[0] === 'checkbox' || in_array($col, ['active', 'is_demo', 'featured', 'coming_soon', 'is_merchant'], true)) return (int)$v ? '✅' : '▫️';
    if ($f && $f[0] === 'select') { $o = opts($f[2]); if (isset($o[$v])) return e($o[$v]); }
    if ($col === 'status') return '<span class="a-st a-st-' . e($v) . '">' . e($v) . '</span>';
    if ($col === 'market_id') return e(L(market((int)$v), 'name'));
    if ($col === 'user_id' || $col === 'owner_id' || $col === 'assigned_to') return '<a href="' . e(aurl(['m' => 'users', 'a' => 'edit', 'id' => $v])) . '">#' . (int)$v . '</a>';
    $s = (string)$v; return e(mb_strlen($s) > 70 ? mb_substr($s, 0, 70) . '…' : $s);
}

// ---------- pages ----------
admin_head($mod['title'] ?? tb('ড্যাশবোর্ড', 'Dashboard'));

if ($m === 'dashboard') {
    $k = [
        [tb('আজকের অর্ডার', "Today's orders"), val('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()'), 'orders'],
        [tb('নতুন অর্ডার (অপেক্ষায়)', 'New orders (waiting)'), pending_count('orders'), 'orders'],
        [tb('যাচাই বাকি দাম', 'Prices to verify'), pending_count('price_reports'), 'price_reports'],
        [tb('খোলা অভিযোগ', 'Open complaints'), pending_count('tickets'), 'tickets'],
        [tb('অনুমোদন বাকি দোকান', 'Shops to approve'), pending_count('shops'), 'shops'],
        [tb('মোট ইউজার', 'Total users'), val('SELECT COUNT(*) FROM users'), 'users'],
        [tb('পণ্য (আসল)', 'Products (real)'), val("SELECT COUNT(*) FROM products WHERE is_demo = 0"), 'products'],
        [tb('ডেলিভারি হওয়া মোট', 'Delivered total'), money(val("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='delivered'")), 'orders'],
    ]; ?>
    <h1>📊 <?= e(tb('ড্যাশবোর্ড', 'Dashboard')) ?></h1>
    <p class="a-muted"><?= e(tb('স্বাগতম, ', 'Welcome, ')) . e(user()['name'] ?: user()['email']) ?>. <?= e(tb('বাঁ পাশের মেনু থেকে সাইটের যেকোনো লেখা, ছবি, নোটিশ বা দাম বদলান — কোড লাগবে না।', 'Change any text, picture, notice or price on the site from the menu — no code needed.')) ?></p>
    <div class="a-kpis"><?php foreach ($k as [$l, $v, $go]): if (!isset($MODULES[$go])) continue; ?><a class="a-kpi" href="<?= e(aurl(['m' => $go])) ?>"><b><?= is_numeric($v) ? n($v) : $v ?></b><span><?= e($l) ?></span></a><?php endforeach; ?></div>
    <div class="a-card"><h2><?= e(tb('দ্রুত কাজ', 'Quick jobs')) ?></h2><div class="a-quick">
      <a class="a-btn" href="<?= e(aurl(['m' => 'notices', 'a' => 'edit'])) ?>">📢 <?= e(tb('নতুন নোটিশ/ব্যানার', 'New notice/banner')) ?></a>
      <a class="a-btn" href="<?= e(aurl(['m' => 'price_reports', 'status' => 'pending'])) ?>">👁️ <?= e(tb('দাম যাচাই', 'Verify prices')) ?></a>
      <a class="a-btn" href="<?= e(aurl(['m' => 'items'])) ?>">🏛️ <?= e(tb('সরকারি রেট আপডেট', 'Update government rates')) ?></a>
      <a class="a-btn" href="<?= e(aurl(['m' => 'products', 'a' => 'edit'])) ?>">📦 <?= e(tb('নতুন পণ্য', 'New product')) ?></a>
      <a class="a-btn" href="<?= e(aurl(['m' => 'notifications', 'a' => 'edit'])) ?>">🔔 <?= e(tb('সবাইকে নোটিফিকেশন', 'Notify everyone')) ?></a>
      <?php if (is_admin()): ?><a class="a-btn" href="<?= e(aurl(['m' => 'settings'])) ?>">⚙️ <?= e(tb('লোগো ও সেটিংস', 'Logo & settings')) ?></a><?php endif; ?>
    </div></div>
    <div class="a-card"><h2><?= e(tb('সাম্প্রতিক অর্ডার', 'Recent orders')) ?></h2><div class="a-tblw"><table class="a-tbl"><tr><th><?= e(tb('কোড', 'Code')) ?></th><th><?= e(tb('ধরন', 'Kind')) ?></th><th><?= e(tb('অবস্থা', 'Status')) ?></th><th><?= e(tb('মোট', 'Total')) ?></th><th></th></tr>
      <?php foreach (rows('SELECT * FROM orders ORDER BY id DESC LIMIT 8') as $o): ?><tr><td><?= e($o['code']) ?></td><td><?= e(kind_label($o['kind'])) ?></td><td><span class="a-st a-st-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td><td><?= money($o['total']) ?></td><td><a href="<?= e(aurl(['m' => 'orders', 'a' => 'edit', 'id' => $o['id']])) ?>"><?= e(tb('খুলুন', 'Open')) ?></a></td></tr><?php endforeach; ?></table></div></div>
<?php
} elseif (!empty($mod['custom']) && $mod['custom'] === 'settings') {
    $S = fn($k, $d = '') => setting($k, $d);
    $text = function ($k, $label, $hint = '') use ($S) { echo '<label>' . e($label) . '<input name="s[' . e($k) . ']" value="' . e($S($k)) . '">' . ($hint ? '<small class="a-muted">' . e($hint) . '</small>' : '') . '</label>'; };
    $pair = function ($k, $label) use ($text) { echo '<div class="a-g2">'; $text($k . '_bn', $label . ' (বাংলা)'); $text($k . '_en', $label . ' (English)'); echo '</div>'; };
    $cb = function ($k, $label) use ($S) { echo '<label class="a-cb"><input type="checkbox" name="cb[' . e($k) . ']" value="1"' . ($S($k) === '1' ? ' checked' : '') . '> ' . e($label) . '</label>'; }; ?>
    <h1>⚙️ <?= e(tb('সাইটের সেটিংস', 'Site settings')) ?></h1>
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="act" value="settings_save">
    <div class="a-card"><h2><?= e(tb('ব্র্যান্ড', 'Brand')) ?></h2>
      <?php $text('site_name', tb('সাইটের নাম', 'Site name')); $pair('tagline', tb('ট্যাগলাইন', 'Tagline')); $pair('slogan', tb('স্প্ল্যাশ স্লোগান', 'Splash slogan')); ?>
      <label><?= e(tb('লোগো', 'Logo')) ?><input type="file" name="file_logo" accept="image/*" data-preview="logo-prev"></label><div id="logo-prev"><img class="a-thumb a-thumb-lg" src="<?= e(asset($S('logo', 'images/logo.jpg'))) ?>" alt=""></div>
      <?php $text('theme_color', tb('থিমের রং (মোবাইল ব্রাউজার বার)', 'Theme colour (mobile browser bar)')); $text('meta_title', tb('ব্রাউজার ট্যাবের শিরোনাম', 'Browser tab title')); $text('meta_description', tb('গুগলের জন্য বিবরণ', 'Description for Google')); ?></div>
    <div class="a-card"><h2><?= e(tb('এলাকা ও বাজার', 'Area & markets')) ?></h2>
      <?php $pair('area', tb('হেডারে এলাকার নাম', 'Area name in the header')); $pair('pilot', tb('মেনুর উপরে লেখা', 'Text at the top of the menu')); $pair('drawer_foot', tb('মেনুর নিচে লেখা', 'Text at the bottom of the menu')); $pair('markets_title', tb('বাজার পেজের শিরোনাম', 'Markets page title')); $pair('markets_sub', tb('বাজার পেজের বিবরণ ({n} = বাজারের সংখ্যা)', 'Markets page intro ({n} = number of markets)')); $pair('market_photo_note', tb('বাজারের ছবির নোট', 'Market photo note')); ?>
      <div class="a-g2"><label><?= e(tb('শুরুর বাজার', 'Default market')) ?><select name="s[default_market]"><?php foreach (markets() as $mk): ?><option value="<?= (int)$mk['id'] ?>"<?= $S('default_market') == $mk['id'] ? ' selected' : '' ?>><?= e(L($mk, 'name')) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('"আজকের অফার" কোন বাজারের', '"Today\'s offers" market')) ?><select name="s[offer_market]"><?php foreach (markets() as $mk): ?><option value="<?= (int)$mk['id'] ?>"<?= $S('offer_market') == $mk['id'] ? ' selected' : '' ?>><?= e(L($mk, 'name')) ?></option><?php endforeach; ?></select></label></div></div>
    <div class="a-card"><h2><?= e(tb('দাম, ফি ও পয়েন্ট', 'Prices, fees & points')) ?></h2><div class="a-g3">
      <?php $text('observer_discount_pct', tb('অবজারভার রেটে ছাড় %', 'Discount on observer rate %')); $text('offer_badge_pct', tb('অফার ব্যাজে লেখা %', '% shown on the offer badge')); $text('delivery_fee', tb('দোকানের অর্ডারে ডেলিভারি চার্জ ৳', 'Delivery charge for shop orders ৳'));
            $text('bfm_fee_instant', tb('কিনে দিন: ইনস্ট্যান্ট চার্জ ৳', 'Buy For Me: instant fee ৳')); $text('bfm_fee_express', tb('কিনে দিন: এক্সপ্রেস চার্জ ৳', 'Buy For Me: express fee ৳')); $text('medicine_fee', tb('ওষুধ ডেলিভারি চার্জ ৳', 'Medicine delivery fee ৳'));
            $text('report_points', tb('দাম জানালে পয়েন্ট', 'Points per price report')); $text('delivery_points', tb('ডেলিভারিতে পয়েন্ট', 'Points per delivery')); ?></div>
      <?php $pair('welcome_coupon', tb('হোমের কুপন বক্সের শিরোনাম', 'Home coupon box heading')); $pair('buy_coupon_strip', tb('কিনে দিন পেজের কুপন স্ট্রিপ', 'Buy For Me coupon strip')); ?></div>
    <div class="a-card"><h2><?= e(tb('যোগাযোগ ও পেমেন্ট নম্বর', 'Contact & payment numbers')) ?></h2><div class="a-g3">
      <?php $text('support_phone', tb('সাপোর্ট ফোন', 'Support phone')); $text('support_email', tb('সাপোর্ট ইমেইল', 'Support email')); $text('facebook_url', 'Facebook URL'); $text('bkash_number', tb('bKash নম্বর', 'bKash number')); $text('rocket_number', tb('Rocket নম্বর', 'Rocket number')); $text('upay_number', tb('Upay নম্বর', 'Upay number')); ?></div></div>
    <div class="a-card"><h2><?= e(tb('হোম পেজের সেকশন', 'Home page sections')) ?></h2>
      <?php $all = ['search' => tb('সার্চ ও দ্রুত বাটন', 'Search & quick buttons'), 'features' => tb('বিশেষ সুবিধা', 'Special features'), 'voucher' => tb('কুপন বক্স', 'Coupon box'), 'markets' => tb('স্থানীয় বাজার', 'Local markets'), 'jobs' => tb('চাকরি', 'Jobs'), 'food' => tb('রেস্টুরেন্ট', 'Restaurants'), 'products' => tb('পণ্য', 'Products'), 'foryou' => tb('আপনার জন্য', 'For you'), 'offers' => tb('আজকের অফার', "Today's offers"), 'bestdeals' => tb('সেরা ডিল', 'Best deals'), 'secondhand' => tb('পুরনো জিনিস', 'Second-hand'), 'ad' => tb('বিজ্ঞাপন', 'Ad')];
        $on = explode(',', $S('home_sections')); ?><input type="hidden" name="s[home_sections]" value="">
      <div class="a-g3"><?php foreach ($all as $k => $l): ?><label class="a-cb"><input type="checkbox" name="s[home_sections][]" value="<?= $k ?>"<?= in_array($k, $on, true) ? ' checked' : '' ?>> <?= e($l) ?></label><?php endforeach; ?></div></div>
    <div class="a-card"><h2><?= e(tb('নিয়ম ও অনুমোদন', 'Rules & approvals')) ?></h2>
      <?php $cb('show_welcome_popup', tb('প্রথমবার এলে স্বাগতম পপআপ দেখান', 'Show the welcome popup on first visit')); $cb('auto_verify_reports', tb('দামের রিপোর্ট সাথে সাথে প্রকাশ (যাচাই ছাড়া)', 'Publish price reports at once (no verification)')); $cb('shop_auto_approve', tb('নতুন দোকান নিজে থেকে অনুমোদন', 'Approve new shops automatically'));
            $cb('product_moderation', tb('নতুন পণ্য অনুমোদনের পর প্রকাশ', 'New products need approval')); $cb('secondhand_moderation', tb('পুরনো জিনিসের বিজ্ঞাপন অনুমোদনের পর প্রকাশ', 'Second-hand ads need approval')); $cb('jobs_moderation', tb('চাকরির পোস্ট অনুমোদনের পর প্রকাশ', 'Job posts need approval')); ?>
      <label><?= e(tb('ডিফল্ট ভাষা', 'Default language')) ?><select name="s[default_lang]"><option value="en"<?= $S('default_lang') === 'en' ? ' selected' : '' ?>>English</option><option value="bn"<?= $S('default_lang') === 'bn' ? ' selected' : '' ?>>বাংলা</option></select></label></div>
    <button class="a-btn a-btn-green a-btn-big" type="submit">💾 <?= e(tb('সব সেভ করুন', 'Save everything')) ?></button></form>
<?php
} elseif (!empty($mod['custom']) && $mod['custom'] === 'chats') {
    $th = preg_replace('~[^a-zA-Z0-9\-]~', '', (string)input('t')); ?>
    <h1>💬 <?= e($mod['title']) ?></h1>
    <div class="a-split"><div class="a-card a-threads"><?php foreach (rows('SELECT thread, MAX(id) AS last, COUNT(*) AS c, MAX(created_at) AS at FROM chat_messages GROUP BY thread ORDER BY last DESC LIMIT 100') as $t): ?><a href="<?= e(aurl(['m' => 'chats', 't' => $t['thread']])) ?>" class="<?= $th === $t['thread'] ? 'on' : '' ?>">💬 <?= e($t['thread']) ?> <small class="a-muted">(<?= n($t['c']) ?>) <?= e(date('d M H:i', strtotime($t['at']))) ?></small></a><?php endforeach; ?></div>
    <div class="a-card"><?php if ($th): ?><div class="a-chat"><?php foreach (rows('SELECT c.*, u.email FROM chat_messages c LEFT JOIN users u ON u.id = c.sender_id WHERE thread = ? ORDER BY id', [$th]) as $c): ?><div class="a-msg<?= $c['is_staff'] ? ' staff' : '' ?>"><small><?= e($c['is_staff'] ? tb('সাপোর্ট', 'Support') : $c['email']) ?> · <?= e(date('d M H:i', strtotime($c['created_at']))) ?></small><?= nl2br(e($c['body'])) ?></div><?php endforeach; ?></div>
      <form method="post" class="a-row"><?= csrf_field() ?><input type="hidden" name="act" value="chat_reply"><input type="hidden" name="t" value="<?= e($th) ?>"><input name="body" required placeholder="<?= e(tb('জবাব লিখুন…', 'Write a reply…')) ?>"><button class="a-btn a-btn-green"><?= e(tb('পাঠান', 'Send')) ?></button></form>
    <?php else: ?><p class="a-muted"><?= e(tb('বাঁ পাশ থেকে একটি চ্যাট বেছে নিন।', 'Pick a chat on the left.')) ?></p><?php endif; ?></div></div>
<?php
} elseif ($m === 'orders' && $a === 'edit') {
    require_once ROOT . '/includes/orders_lib.php';
    $o = row('SELECT o.*, u.email FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = ?', [(int)input('id')]);
    if (!$o) { echo '<p class="a-err">Not found</p>'; } else { ?>
    <p><a href="<?= e(aurl(['m' => 'orders'])) ?>">← <?= e(tb('সব অর্ডার', 'All orders')) ?></a></p>
    <h1>🧾 <?= e($o['code']) ?></h1>
    <div class="a-split"><div><?php echo '<link rel="stylesheet" href="' . e(asset('assets/css/extra.css')) . '">'; render_order_detail($o, false); ?>
      <div class="a-card"><p><b><?= e(tb('গ্রাহক', 'Customer')) ?>:</b> <?= e($o['name']) ?> · <?= e($o['email']) ?> · <a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a><br><b><?= e(tb('ঠিকানা', 'Address')) ?>:</b> <?= e($o['address']) ?><?= $o['note'] ? '<br><b>' . e(tb('নোট', 'Note')) . ':</b> ' . e($o['note']) : '' ?><br><b>OTP:</b> <?= e($o['otp']) ?></p><a class="a-btn" href="<?= e(aurl(['m' => 'chats', 't' => 'order-' . $o['code']])) ?>">💬 <?= e(tb('চ্যাট', 'Chat')) ?></a></div></div>
    <form method="post" class="a-card"><?= csrf_field() ?><input type="hidden" name="act" value="order_update"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><h2><?= e(tb('অর্ডার আপডেট', 'Update order')) ?></h2>
      <label><?= e(tb('অবস্থা', 'Status')) ?><select name="status"><?php foreach (order_statuses() as $k => [$bn, $en]): ?><option value="<?= $k ?>"<?= $o['status'] === $k ? ' selected' : '' ?>><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('নোট (গ্রাহক দেখবে)', 'Note (the customer sees it)')) ?><input name="note" placeholder="<?= e(tb('যেমন: পার্টনার রহিম রওনা হয়েছেন', 'e.g. Partner Rahim is on the way')) ?>"></label>
      <div class="a-g2"><label><?= e(tb('পণ্যের দাম (আসল দাম জানাতে)', 'Item price (to quote the real price)')) ?><input name="subtotal" type="number" step="any" value="<?= e($o['subtotal']) ?>"></label><label><?= e(tb('ডেলিভারি চার্জ', 'Delivery charge')) ?><input name="delivery_fee" type="number" step="any" value="<?= e($o['delivery_fee']) ?>"></label></div>
      <label><?= e(tb('লেনদেন নম্বর', 'Transaction number')) ?><input name="trx_id" value="<?= e($o['trx_id']) ?>"></label>
      <button class="a-btn a-btn-green" type="submit">💾 <?= e(tb('সেভ ও গ্রাহককে জানান', 'Save & notify customer')) ?></button></form></div>
<?php }
} elseif ($mod && $a === 'edit') {
    $pk = pk($mod); $id = (string)input('id');
    $r = $id !== '' ? row("SELECT * FROM `{$mod['table']}` WHERE `$pk` = ?", [$id]) : [];
    if (!$r && $id === '' && $m === 'notices' && input('placement')) $r = ['placement' => input('placement')];
    $r = $r ?: []; ?>
    <p><a href="<?= e(aurl(['m' => $m])) ?>">← <?= e($mod['title']) ?></a></p>
    <h1><?= $mod['icon'] ?> <?= e($id !== '' ? tb('বদলান', 'Edit') : tb('নতুন যোগ করুন', 'Add new')) ?></h1>
    <?php if (!empty($mod['help'])): ?><p class="a-help">💡 <?= e($mod['help']) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="a-card a-form"><?= csrf_field() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= e($id) ?>">
    <?php foreach ($mod['fields'] as $name => $f): $type = $f[0]; $label = $f[1]; $v = $r[$name] ?? ($type === 'checkbox' ? 1 : ''); if ($id === '' && $name === 'sort') $v = 0; ?>
      <div class="a-field a-f-<?= e($type) ?>">
      <?php if ($type === 'checkbox'): ?><label class="a-cb"><input type="checkbox" name="<?= e($name) ?>" value="1"<?= (int)$v ? ' checked' : '' ?>> <?= e($label) ?></label>
      <?php elseif ($type === 'readonly'): ?><label><?= e($label) ?></label><div class="a-ro"><?= nl2br(e($v)) ?></div>
      <?php else: ?><label for="f_<?= e($name) ?>"><?= e($label) ?></label>
        <?php if ($type === 'textarea'): ?><textarea id="f_<?= e($name) ?>" name="<?= e($name) ?>" rows="4"><?= e($v) ?></textarea>
        <?php elseif ($type === 'html'): ?><div class="a-rte" data-rte="f_<?= e($name) ?>"><div class="a-rte-bar"><button type="button" data-cmd="formatBlock" data-val="h2">H2</button><button type="button" data-cmd="formatBlock" data-val="h3">H3</button><button type="button" data-cmd="formatBlock" data-val="p">¶</button><button type="button" data-cmd="bold"><b>B</b></button><button type="button" data-cmd="italic"><i>I</i></button><button type="button" data-cmd="insertUnorderedList">• List</button><button type="button" data-cmd="insertOrderedList">1. List</button><button type="button" data-cmd="createLink">🔗</button><button type="button" data-cmd="card">▭ <?= e(tb('কার্ড', 'Card')) ?></button><button type="button" data-cmd="source">&lt;/&gt;</button></div><div class="a-rte-area container" contenteditable="true"></div><textarea id="f_<?= e($name) ?>" name="<?= e($name) ?>" rows="10" hidden><?= e($v) ?></textarea></div>
        <?php elseif ($type === 'select'): $o = opts($f[2]); ?><select id="f_<?= e($name) ?>" name="<?= e($name) ?>"><?php if (!isset($o[''])): ?><option value="">—</option><?php endif; foreach ($o as $ok => $ov): ?><option value="<?= e($ok) ?>"<?= (string)$v === (string)$ok ? ' selected' : '' ?>><?= e($ov) ?></option><?php endforeach; ?></select>
        <?php elseif ($type === 'image'): ?><div class="a-img"><div id="prev_<?= e($name) ?>"><?php if ($v): ?><img class="a-thumb a-thumb-lg" src="<?= e(asset((string)$v)) ?>" alt=""><?php endif; ?></div>
          <input type="file" name="file_<?= e($name) ?>" accept="image/*" data-preview="prev_<?= e($name) ?>"><input id="f_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($v) ?>" placeholder="<?= e(tb('অথবা ছবির লিংক/পাথ', 'or an image link / path')) ?>"><?php if ($v): ?><label class="a-cb"><input type="checkbox" name="clear_<?= e($name) ?>" value="1"> <?= e(tb('ছবি সরান', 'Remove picture')) ?></label><?php endif; ?></div>
        <?php elseif ($type === 'password'): ?><input id="f_<?= e($name) ?>" type="password" name="<?= e($name) ?>" autocomplete="new-password">
        <?php elseif ($type === 'number'): ?><input id="f_<?= e($name) ?>" type="number" step="any" name="<?= e($name) ?>" value="<?= e($v) ?>">
        <?php elseif ($type === 'date'): ?><input id="f_<?= e($name) ?>" type="date" name="<?= e($name) ?>" value="<?= e($v) ?>">
        <?php else: ?><input id="f_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($v) ?>"<?= $type === 'emoji' ? ' style="font-size:1.4rem;max-width:120px"' : '' ?>><?php endif; ?>
        <?php if (!empty($f['hint'])): ?><small class="a-muted"><?= e($f['hint']) ?></small><?php endif; ?>
      <?php endif; ?></div>
    <?php endforeach; ?>
      <div class="a-actions"><button class="a-btn a-btn-green" type="submit">💾 <?= e(tb('সেভ করুন', 'Save')) ?></button><button class="a-btn" type="submit" name="stay" value="1"><?= e(tb('সেভ করে এখানেই থাকুন', 'Save & stay here')) ?></button></div>
    </form>
    <?php if ($id !== '' && empty($mod['nodelete'])): ?><form method="post" data-confirm="<?= e(tb('সত্যিই মুছবেন? এটা ফেরানো যাবে না।', 'Really delete? This cannot be undone.')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= e($id) ?>"><button class="a-btn a-btn-bad" type="submit">🗑️ <?= e(tb('মুছে ফেলুন', 'Delete')) ?></button></form><?php endif; ?>
<?php
} elseif ($mod) {
    $pk = pk($mod); $t = $mod['table'];
    $where = [$mod['where'] ?? '1=1']; $p = [];
    foreach ($mod['filter'] ?? [] as $col => $_) if (input($col) !== '') { $where[] = "`$col` = ?"; $p[] = input($col); }
    $s = trim((string)input('s'));
    if ($s !== '' && !empty($mod['search'])) { $where[] = '(' . implode(' OR ', array_map(fn($c) => "`$c` LIKE ?", $mod['search'])) . ')'; foreach ($mod['search'] as $_) $p[] = "%$s%"; }
    $w = implode(' AND ', $where);
    $total = (int)val("SELECT COUNT(*) FROM `$t` WHERE $w", $p);
    $per = 50; $page = max(1, (int)input('page', 1));
    $list = rows("SELECT * FROM `$t` WHERE $w ORDER BY {$mod['order']} LIMIT $per OFFSET " . (($page - 1) * $per), $p); ?>
    <div class="a-head"><h1><?= $mod['icon'] ?> <?= e($mod['title']) ?> <small class="a-muted">(<?= n($total) ?>)</small></h1><?php if (empty($mod['nocreate']) && empty($mod['readonly'])): ?><a class="a-btn a-btn-green" href="<?= e(aurl(['m' => $m, 'a' => 'edit'] + ($m === 'notices' && input('placement') ? ['placement' => input('placement')] : []))) ?>">＋ <?= e(tb('নতুন যোগ করুন', 'Add new')) ?></a><?php endif; ?></div>
    <?php if (!empty($mod['help'])): ?><p class="a-help">💡 <?= e($mod['help']) ?></p><?php endif; ?>
    <form class="a-filters" method="get"><input type="hidden" name="m" value="<?= e($m) ?>">
      <?php foreach ($mod['filter'] ?? [] as $col => $o): ?><select name="<?= e($col) ?>" onchange="this.form.submit()"><option value=""><?= e(tb('সব', 'All')) ?> — <?= e($col) ?></option><?php foreach (opts($o) as $k => $l): ?><option value="<?= e($k) ?>"<?= (string)input($col) === (string)$k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select><?php endforeach; ?>
      <?php if (!empty($mod['search'])): ?><input name="s" value="<?= e($s) ?>" placeholder="🔍 <?= e(tb('খুঁজুন', 'Search')) ?>"><button class="a-btn">🔍</button><?php endif; ?></form>
    <div class="a-tblw"><table class="a-tbl"><thead><tr><?php foreach ($mod['list'] as $c): ?><th><?= e(isset($mod['fields'][$c]) ? $mod['fields'][$c][1] : $c) ?></th><?php endforeach; ?><th></th></tr></thead><tbody>
    <?php foreach ($list as $r): ?><tr><?php foreach ($mod['list'] as $c): ?><td data-l="<?= e(isset($mod['fields'][$c]) ? $mod['fields'][$c][1] : $c) ?>"><?= show_cell($c, $r[$c] ?? null, $mod) ?></td><?php endforeach; ?>
      <td class="a-rowact"><?php foreach ($mod['actions'] ?? [] as $do): ?><form method="post" class="a-inline"><?= csrf_field() ?><input type="hidden" name="act" value="row_action"><input type="hidden" name="do" value="<?= e($do) ?>"><input type="hidden" name="id" value="<?= e($r[$pk]) ?>"><button class="a-btn a-btn-sm <?= in_array($do, ['reject', 'block', 'hide', 'close'], true) ? 'a-btn-bad' : 'a-btn-green' ?>"><?= e(['verify' => tb('✓ যাচাই', '✓ Verify'), 'reject' => tb('✕ বাতিল', '✕ Reject'), 'approve' => tb('✓ অনুমোদন', '✓ Approve'), 'block' => tb('বন্ধ', 'Block'), 'hide' => tb('লুকান', 'Hide'), 'live' => tb('প্রকাশ', 'Publish'), 'close' => tb('বন্ধ', 'Close')][$do] ?? $do) ?></button></form><?php endforeach; ?>
        <?php if (empty($mod['readonly'])): ?><a class="a-btn a-btn-sm" href="<?= e(aurl(['m' => $m, 'a' => 'edit', 'id' => $r[$pk]])) ?>">✏️ <?= e(tb('বদলান', 'Edit')) ?></a><?php endif; ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php if (!$list): ?><p class="a-muted"><?= e(tb('কিছু নেই।', 'Nothing here.')) ?></p><?php endif; ?>
    <?php if ($total > $per): ?><div class="a-pages"><?php for ($i = 1; $i <= ceil($total / $per); $i++): ?><a class="<?= $i === $page ? 'on' : '' ?>" href="?<?= e(http_build_query(array_merge($_GET, ['page' => $i]))) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
<?php }
admin_foot();
