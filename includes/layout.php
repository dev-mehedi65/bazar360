<?php
/** Shared page chrome — header, drawer menu, footer, welcome sheet. Markup mirrors the original BAZAR360 app. */

function nav_groups(): array {
    $g = [
        [['বাজার', 'Bazar'], [
            ['markets', '🏬', 'বাজার', 'Markets'],
            ['report', '📸', 'দাম জানান', 'Report price'],
            ['lists', '📝', 'তালিকা', 'Lists'],
        ]],
        [['কেনাকাটা', 'Shopping'], [
            ['orders', '📦', 'অর্ডার', 'Orders'],
            ['track', '🚚', 'অর্ডার ট্র্যাক', 'Track order'],
            ['buy', '🛍️', 'কিনে দিন', 'Buy For Me'],
            ['marketplace', '🏬', 'সব দোকান', 'All Stores'],
            ['lists?tab=wishlist', '❤️', 'পছন্দের তালিকা', 'Wishlist'],
            ['secondhand', '♻️', 'পুরনো জিনিস', 'Second-hand'],
            ['coupons', '🎟️', 'কুপন', 'Coupons'],
            ['medicine', '💊', 'ওষুধ', 'Medicine'],
            ['food', '🍔', 'ফুড ও রেস্টুরেন্ট', 'Food & Restaurants'],
            ['parcel', '🚚', 'পার্সেল পাঠান', 'Send a parcel'],
        ]],
        [['কাজ ও আয়', 'Work & Income'], [
            ['jobs', '💼', 'চাকরি', 'Jobs'],
            ['observer', '👁️', 'অবজারভার', 'Observer'],
        ]],
        [['কমিউনিটি', 'Community'], [
            ['community', '👥', 'কমিউনিটি', 'Community'],
            ['festival', '🎉', 'উৎসব', 'Festival'],
            ['directory', '📖', 'দোকানের তালিকা', 'Shop Directory'],
        ]],
        [['নিরাপত্তা ও নিয়ম', 'Safety & Rules'], [
            ['protection', '🛡️', 'ক্রেতা সুরক্ষা', 'Buyer protection'],
            ['delivery-rules', '🚚', 'ডেলিভারি নিয়ম', 'Delivery rules'],
        ]],
        [['শিখুন', 'Learn'], [
            ['learn', '🎓', 'শিখুন', 'Learn'],
            ['support', '❓', 'প্রশ্নোত্তর / সাহায্য', 'FAQ / Help'],
        ]],
    ];
    $acc = [];
    if (user()) {
        $acc[] = ['auth', '👤', 'প্রোফাইল', 'Profile'];
        $acc[] = ['notifications', '🔔', 'নোটিফিকেশন', 'Notifications'];
        if (is_merchant()) { $acc[] = ['merchant', '🏪', 'মার্চেন্ট প্যানেল', 'Merchant panel']; $acc[] = ['khata', '📒', 'বাকির খাতা', 'Credit Ledger']; }
        if (is_staff()) $acc[] = ['admin/', '🛠️', 'অ্যাডমিন প্যানেল', 'Admin panel'];
        $acc[] = ['support', '🎧', 'সাপোর্ট', 'Support'];
        $acc[] = ['logout', '🚪', 'লগআউট', 'Log out'];
    } else {
        $acc[] = ['auth', '🔐', 'লগইন', 'Login'];
        $acc[] = ['auth?mode=signup', '✍️', 'সাইন আপ', 'Sign up'];
        $acc[] = ['support', '🎧', 'সাপোর্ট', 'Support'];
        $acc[] = ['support', '🎧', 'গ্রাহক সাপোর্ট', 'Customer Support'];
        $acc[] = ['auth', '👤', 'প্রোফাইল', 'Profile'];
    }
    $g[] = [['অ্যাকাউন্ট', 'Account'], $acc];
    return $g;
}

function route_link(string $r): string {
    if (str_starts_with($r, 'admin/')) return base() . '/admin/';
    [$path, $qs] = array_pad(explode('?', $r, 2), 2, '');
    parse_str($qs, $p);
    return url($path, $p);
}

function render_header(string $title = '', array $o = []): void {
    $u = user();
    $logo = asset(setting('logo', 'images/logo.jpg'));
    $site = setting('site_name', 'BAZAR360');
    $pageTitle = $title ? $title . ' — ' . $site : setting('meta_title', $site);
    $route = $GLOBALS['ROUTE'] ?? '';
    $unread = $u ? (int)val('SELECT COUNT(*) FROM notifications WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0 AND created_at > ?', [$u['id'], $u['created_at']]) : 0;
    $cur = market(current_market_id());
    $toggle = function (string $cls = '') {
        $on = 'background:none;border:0;padding:0;margin:0;min-height:0;color:#fff;font-size:.85rem;font-weight:700;opacity:1;cursor:pointer;text-decoration:none';
        $off = 'background:none;border:0;padding:0;margin:0;min-height:0;color:#fff;font-size:.85rem;font-weight:400;opacity:.65;cursor:pointer;text-decoration:none';
        $q = $_GET; unset($q['r']);
        $en = url($GLOBALS['ROUTE'] ?? '', ['lang' => 'en'] + $q); $bn = url($GLOBALS['ROUTE'] ?? '', ['lang' => 'bn'] + $q);
        echo '<div class="lang-toggle ' . $cls . '" role="group" aria-label="Language" style="display:inline-flex;align-items:center;gap:.35rem">';
        echo '<a href="' . e($en) . '" aria-pressed="' . (LANG === 'en' ? 'true' : 'false') . '" style="' . (LANG === 'en' ? $on : $off) . '">EN</a><span aria-hidden="true" style="opacity:.6">|</span>';
        echo '<a href="' . e($bn) . '" aria-pressed="' . (LANG === 'bn' ? 'true' : 'false') . '" style="' . (LANG === 'bn' ? $on : $off) . '">BN</a></div>';
    };
    ?><!doctype html>
<html lang="<?= LANG ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e(setting('meta_description')) ?>">
<meta name="theme-color" content="<?= e(setting('theme_color', '#0b6b3a')) ?>">
<meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="<?= e($site) ?>">
<meta property="og:type" content="website"><meta property="og:site_name" content="<?= e($site) ?>">
<meta property="og:title" content="<?= e(setting('meta_title', $site)) ?>"><meta property="og:image" content="<?= e($logo) ?>">
<link rel="icon" type="image/jpeg" href="<?= e($logo) ?>"><link rel="apple-touch-icon" href="<?= e($logo) ?>">
<link rel="manifest" href="<?= e(base()) ?>/manifest.php">
<link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
<?php foreach ($o['css'] ?? [] as $c): ?><link rel="stylesheet" href="<?= e(asset('assets/css/' . $c)) ?>"><?php endforeach; ?>
<link rel="stylesheet" href="<?= e(asset('assets/css/extra.css')) ?>">
<script>try{var t=localStorage.getItem('bazar360_theme');if(t==='dark')document.documentElement.dataset.theme='dark';}catch(e){}</script>
</head>
<body data-base="<?= e(base()) ?>" data-api="<?= e(url('api')) ?>" data-csrf="<?= e(csrf_token()) ?>" data-lang="<?= LANG ?>">
<?php if (empty($_COOKIE['splash_seen']) && $route === ''): ?>
<div class="bazar-splash" id="splash" role="status" aria-label="<?= e(tb('BAZAR360 লোড হচ্ছে', 'BAZAR360 is loading')) ?>">
  <div class="splash-reveal">
    <div class="splash-icon-wrap" aria-hidden="true"><img src="<?= e($logo) ?>" alt="" class="splash-icon-wipe"><span class="splash-pen"></span></div>
    <svg class="splash-word" viewBox="0 0 260 56" aria-hidden="true"><text x="130" y="42" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="40" font-weight="800" letter-spacing="1" fill="none" stroke="#e8b84a" stroke-width="1.4"><?php foreach (str_split(strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $site))) as $i => $ch): ?><tspan class="splash-word-letter" style="animation-delay:<?= number_format(0.95 + $i * 0.11, 2) ?>s"><?= e($ch) ?></tspan><?php endforeach; ?></text></svg>
    <div class="splash-line" aria-hidden="true"></div>
    <p class="splash-slogan"><?= e(S('slogan', "Your own area's bazar, now from home")) ?></p>
  </div>
</div>
<?php endif; ?>
<header class="topbar">
  <button type="button" class="hamburger" aria-label="<?= e(tb('সব মেনু খুলুন', 'Open all menus')) ?>" aria-expanded="false" data-drawer-open><span aria-hidden="true">☰</span></button>
  <a href="<?= e(url()) ?>" class="brand" style="display:inline-flex;align-items:center;gap:8px"><img alt="<?= e($site) ?> logo" src="<?= e($logo) ?>" style="width:36px;height:36px;border-radius:9px"><span style="display:flex;flex-direction:column;line-height:1.15"><span><?= e($site) ?></span><span class="brand-tagline" style="font-size:10px;font-weight:400;opacity:.75"><?= e(S('tagline', 'Your complete shopping solution')) ?></span></span></a>
  <a href="<?= e(url('notifications')) ?>" class="header-icon-btn notif-bell" aria-label="<?= e(tb('নোটিফিকেশন', 'Notifications')) ?>" title="<?= e(tb('নোটিফিকেশন', 'Notifications')) ?>"><span aria-hidden="true">🔔</span><?php if ($unread): ?><span class="notif-dot"><?= n($unread) ?></span><?php endif; ?></a>
  <button type="button" class="header-chip" aria-label="<?= e(tb('এলাকা', 'Area')) ?>" data-area-open>📍 <?= e(S('area', 'Bheramara')) ?> ▾</button>
  <?php $toggle(); ?>
  <a href="<?= e(url('observer')) ?>" class="header-chip coin-chip" aria-label="<?= e(tb('আমার পয়েন্ট', 'My points')) ?>">🪙 <?= n($u['points'] ?? 0) ?></a>
  <?php if (cart_count()): ?><a href="<?= e(url('cart')) ?>" class="header-chip cart-chip" aria-label="<?= e(tb('কার্ট', 'Cart')) ?>">🛒 <?= n(cart_count()) ?></a><?php endif; ?>
  <button type="button" class="header-icon-btn" aria-pressed="false" aria-label="<?= e(tb('থিম বদলান', 'Change theme')) ?>" title="<?= e(tb('থিম বদলান', 'Change theme')) ?>" data-theme-toggle><span aria-hidden="true" data-theme-icon>🌙</span></button>
</header>
<div class="drawer-overlay" aria-hidden="true" data-drawer-close></div>
<aside class="drawer" aria-hidden="true" aria-label="<?= e(tb('সব মেনু', 'All menus')) ?>">
  <div class="drawer-head"><span class="drawer-brand" style="display:inline-flex;align-items:center;gap:8px"><img alt="" src="<?= e($logo) ?>" style="width:28px;height:28px;border-radius:7px"><?= e($site) ?></span><button type="button" class="drawer-close" aria-label="<?= e(tb('মেনু বন্ধ করুন', 'Close menu')) ?>" data-drawer-close>✕</button></div>
  <p class="drawer-sub muted"><?= e(S('pilot', 'Bheramara, Kushtia — pilot area')) ?></p>
  <?php if ($u): ?><p class="drawer-sub muted">👤 <?= e($u['name'] ?: $u['email']) ?></p><?php endif; ?>
  <button type="button" class="drawer-cat-btn" aria-pressed="false" data-theme-toggle><span><span aria-hidden="true" data-theme-icon>🌙</span> <span data-theme-label data-dark="<?= e(tb('ডার্ক থিম', 'Dark theme')) ?>" data-light="<?= e(tb('লাইট থিম', 'Light theme')) ?>"><?= e(tb('ডার্ক থিম', 'Dark theme')) ?></span></span></button>
  <nav class="drawer-nav">
    <button type="button" class="drawer-cat-btn" data-cat-toggle><span aria-hidden="true">🗂️</span> <?= e(tb('ক্যাটাগরি', 'Categories')) ?><span class="drawer-chevron" aria-hidden="true">›</span></button>
    <section class="cat-panel" data-cat-panel hidden>
      <div class="cat-panel-head"><h2><?= e(tb('🗂️ ক্যাটাগরি', '🗂️ Categories')) ?></h2><button type="button" class="link-button" data-cat-toggle><?= e(tb('‹ ফিরুন', '‹ Back')) ?></button></div>
      <?php foreach (rows('SELECT * FROM categories WHERE active = 1 ORDER BY kind, sort') as $c): ?>
        <a class="drawer-item" href="<?= e(url('category', ['c' => $c['id']])) ?>"><span><span aria-hidden="true"><?= e($c['icon']) ?> </span><?= e(L($c, 'name')) ?></span><span class="drawer-chevron" aria-hidden="true">›</span></a>
      <?php endforeach; ?>
    </section>
    <?php foreach (nav_groups() as [$gt, $items]): ?>
    <section class="drawer-group"><h2 class="drawer-group-title"><?= e(tb($gt[0], $gt[1])) ?></h2>
      <?php foreach ($items as [$r, $ic, $bn, $en]): ?>
        <a href="<?= e(route_link($r)) ?>" class="drawer-item<?= $r === $route ? ' active' : '' ?>"><span><span aria-hidden="true"><?= $ic ?> </span><?= e(tb($bn, $en)) ?></span><span class="drawer-chevron" aria-hidden="true">›</span></a>
      <?php endforeach; ?>
    </section>
    <?php endforeach; ?>
  </nav>
  <div class="drawer-lang"><span aria-hidden="true">🌐</span> <?= e(tb('ভাষা', 'Language')) ?> <a href="<?= e(url($route, ['lang' => 'bn'])) ?>" aria-pressed="<?= LANG === 'bn' ? 'true' : 'false' ?>">BN</a> | <a href="<?= e(url($route, ['lang' => 'en'])) ?>" aria-pressed="<?= LANG === 'en' ? 'true' : 'false' ?>">EN</a></div>
  <p class="drawer-points muted">🪙 <?= e(tb('অবজারভার পয়েন্ট', 'Observer points')) ?>: <?= n($u['points'] ?? 0) ?></p>
  <p class="drawer-foot muted"><?= e(S('drawer_foot', 'Pilot: Bheramara, Kushtia — being built for all of Bangladesh.')) ?></p>
</aside>
<?php foreach (notices('top_alert') as $na): ?>
  <div class="top-alert"<?= $na['bg'] ? ' style="background:' . e($na['bg']) . '"' : '' ?>><?php if ($na['link']): ?><a href="<?= e(route_link($na['link'])) ?>"><?php endif; ?><strong><?= e(L($na, 'title')) ?></strong> <?= e(L($na, 'body')) ?><?php if ($na['link']): ?></a><?php endif; ?></div>
<?php endforeach; ?>
<main class="container">
<?php foreach (flash() as [$type, $msg]): ?><p class="<?= $type === 'err' ? 'error' : 'notice' ?> flash-msg"><?= e($msg) ?></p><?php endforeach; ?>
<?php
}

function render_footer(array $o = []): void {
    $logo = asset(setting('logo', 'images/logo.jpg'));
    $route = $GLOBALS['ROUTE'] ?? '';
    ?>
</main>
<?php if ($route !== 'support'): ?><a href="<?= e(url('support')) ?>" class="support-fab" aria-label="<?= e(tb('সাপোর্ট', 'Support')) ?>">🎧</a><?php endif; ?>
<div class="sheet-overlay" data-area-sheet hidden role="dialog" aria-modal="true" aria-label="<?= e(tb('এলাকা বেছে নিন', 'Choose an area')) ?>">
  <div class="sheet"><div class="sheet-head"><strong><?= e(tb('📍 বাজার বেছে নিন', '📍 Choose a market')) ?></strong><button type="button" class="sheet-close" aria-label="<?= e(tb('বন্ধ', 'Close')) ?>" data-sheet-close>✕</button></div>
    <div class="sheet-body"><p class="muted"><?= e(S('pilot', 'Bheramara, Kushtia — pilot area')) ?></p>
      <div class="market-chips" style="flex-wrap:wrap">
      <?php foreach (markets() as $m): ?><a class="market-chip<?= (int)$m['id'] === current_market_id() ? ' active' : '' ?>" href="<?= e(url('market-set', ['id' => $m['id'], 'back' => $_SERVER['REQUEST_URI'] ?? ''])) ?>"><?= e(L($m, 'name')) ?></a><?php endforeach; ?>
      </div></div></div>
</div>
<?php if (!user() && setting('show_welcome_popup', '1') === '1' && $route === ''): ?>
<div class="sheet-overlay" data-welcome hidden role="dialog" aria-modal="true" aria-label="<?= e(setting('site_name', 'BAZAR360')) ?>">
  <div class="sheet"><div class="sheet-head"><strong><?= e(setting('site_name', 'BAZAR360')) ?></strong>
    <div class="lang-toggle" role="group" aria-label="Language" style="display:inline-flex;align-items:center;gap:.35rem"><a href="<?= e(url('', ['lang' => 'en'])) ?>" class="lt-pill<?= LANG === 'en' ? ' on' : '' ?>">English</a><span aria-hidden="true" style="opacity:.6">|</span><a href="<?= e(url('', ['lang' => 'bn'])) ?>" class="lt-pill<?= LANG === 'bn' ? ' on' : '' ?>">বাংলা</a></div>
    <button type="button" class="sheet-close" aria-label="<?= e(tb('বন্ধ', 'Close')) ?>" data-sheet-close>✕</button></div>
    <div class="sheet-body"><p><?= e(tb('BAZAR360-এ স্বাগতম! কীভাবে ব্যবহার করতে চান?', 'Welcome to BAZAR360! How would you like to use it?')) ?></p>
      <div class="choice-row">
        <a class="choice-card" href="<?= e(url('auth', ['mode' => 'signup'])) ?>"><span class="choice-ic" aria-hidden="true">🛒</span><strong><?= e(tb('গ্রাহক অ্যাকাউন্ট', 'Customer account')) ?></strong><span><?= e(tb('বাজার দেখুন, কিনুন, দাম জানান', 'Browse the bazar, buy, report prices')) ?></span></a>
        <a class="choice-card" href="<?= e(url('auth', ['mode' => 'signup', 'as' => 'merchant'])) ?>"><span class="choice-ic" aria-hidden="true">🏪</span><strong><?= e(tb('মার্চেন্ট অ্যাকাউন্ট', 'Merchant account')) ?></strong><span><?= e(tb('দোকান খুলুন, পণ্য বিক্রি করুন', 'Open a shop, sell products')) ?></span><span class="choice-note"><?= e(tb('নিয়ম প্রযোজ্য', 'Rules apply')) ?></span></a>
      </div>
      <p><a class="link-button" href="<?= e(url('auth', ['mode' => 'signup'])) ?>"><?= e(tb('ইমেইল দিয়ে নিবন্ধন করুন — আগে ঘুরে দেখুন', 'Register with your email — look around first')) ?></a></p>
      <p><button type="button" class="link-button" data-sheet-close><?= e(tb('নিবন্ধন ছাড়াই অতিথি হিসেবে দেখুন', 'Browse as a guest without registering')) ?></button></p>
      <p class="muted"><?= e(tb('অন্য ধরনের অ্যাকাউন্ট পরে অ্যাকাউন্ট পেজ থেকে যোগ করতে পারবেন।', 'You can add the other account type later from your account page.')) ?></p>
    </div></div>
</div>
<?php endif; ?>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
<?php
}

/** A product card exactly like the original `.pcard`. */
function pcard(array $p, array $opt = []): string {
    $name = L($p, 'name');
    $photo = asset($p['photo'] ?: 'images/cat-essentials.jpg');
    $unit = $p['unit'] ?? '';
    ob_start(); ?>
<article class="pcard" style="cursor:pointer" data-href="<?= e(url('product', ['id' => $p['id']])) ?>"><div class="pcard-media"><?php if (!empty($p['is_demo'])): ?><span class="demo-badge">DEMO</span><?php endif; ?><img class="pcard-photo" alt="" loading="lazy" src="<?= e($photo) ?>"><span class="strip-badge gov"><?= e(tb('দোকানের দাম', 'Shop price')) ?></span></div><span class="pcard-name"><?= e($name) ?></span><span class="pcard-price"><span class="price-main"><?= money($p['price']) ?><span class="muted"> / <?= e($unit) ?></span></span><?php if (!empty($p['old_price']) && $p['old_price'] > $p['price']): ?><s class="pcard-was"><?= money($p['old_price']) ?></s><?php endif; ?></span><div class="rate-lines"><p>🏪 <?= e($p['shop_name'] ?? $p['demo_shop'] ?? '') ?></p></div><div class="pcard-actions"><form method="post" action="<?= e(url('cart')) ?>" style="display:contents"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="product"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit" class="pcard-buy"><?= e(tb('কিনুন', 'Buy')) ?></button></form><button type="button" class="pcard-list" aria-label="<?= e(tb('তালিকায় যোগ করুন', 'Add to list')) ?>" title="<?= e(tb('তালিকায় যোগ করুন', 'Add to list')) ?>" data-wish="<?= (int)$p['id'] ?>">＋</button></div></article>
<?php return ob_get_clean();
}

/** Observer-rate card (today's offers). */
function offer_card(array $r): string {
    $min = (float)$r['price_min']; $max = $r['price_max'] !== null ? (float)$r['price_max'] : null;
    $omin = offer_price($min); $omax = $max ? offer_price($max) : null;
    $hasGov = $r['gov_min'] !== null;
    $photo = asset($r['photo'] ?: 'images/cat-vegetables.jpg');
    $gov = '';
    if ($hasGov) $gov = money($r['gov_min']) . (($r['gov_max'] !== null && $r['gov_max'] != $r['gov_min']) ? '–' . n($r['gov_max']) : '') . ($r['gov_varieties'] ? ' · ' . tb(n($r['gov_varieties']) . 'টি জাত', n($r['gov_varieties']) . ' varieties') : '');
    ob_start(); ?>
<article class="pcard"><div class="pcard-media"><img class="pcard-photo" alt="" loading="lazy" src="<?= e($photo) ?>"><span class="strip-badge offer"><?= e(tb(n(setting('offer_badge_pct', '1')) . '% ছাড়', n(setting('offer_badge_pct', '1')) . '% off')) ?></span><?php if ($hasGov): ?><span class="dual-badge strip-badge"><span class="db-a">👁️ <?= e(tb('অবজারভার রেট', 'Observer rate')) ?></span><span class="db-b">🏛️ <?= e(tb('সরকারি রেট', 'Government rate')) ?></span></span><?php else: ?><span class="strip-badge field">👁️ <?= e(tb('অবজারভার রেট', 'Observer rate')) ?></span><?php endif; ?></div><span class="pcard-name"><?= e(L($r, 'name')) ?></span><span class="pcard-price"><span class="price-main"><?= money_range($omin, $omax) ?><span class="muted"> / <?= e($r['unit']) ?></span></span><s class="pcard-was"><?= money_range($min, $max) ?></s><span class="pcard-off">−<?= n(observer_discount()) ?>%</span></span><div class="rate-lines"><p>👁️ <?= money_range($min, $max) ?> / <?= e($r['unit']) ?></p><?php if ($hasGov): ?><p>🏛️ <?= $gov ?></p><?php endif; ?></div><div class="pcard-actions"><form method="post" action="<?= e(url('cart')) ?>" style="display:contents"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="item"><input type="hidden" name="id" value="<?= (int)$r['item_id'] ?>"><input type="hidden" name="market" value="<?= (int)$r['market_id'] ?>"><button type="submit" class="pcard-buy"><?= e(tb('কিনুন', 'Buy')) ?></button></form></div></article>
<?php return ob_get_clean();
}

function sign_in_notice(string $bnLead, string $enLead): string {
    return '<p class="notice">' . e(tb($bnLead, $enLead)) . ' <a href="' . e(url('auth', ['next' => $_SERVER['REQUEST_URI'] ?? ''])) . '">' . e(tb('লগইন করুন', 'Sign in')) . '</a>.</p>';
}

function empty_box(string $titleBn, string $titleEn, string $bn = '', string $en = ''): string {
    return '<div class="empty"><p class="empty-title">' . e(tb($titleBn, $titleEn)) . '</p>' . ($bn || $en ? '<p>' . e(tb($bn, $en)) . '</p>' : '') . '</div>';
}

function banner_slider(array $banners, string $height = '160px'): string {
    if (!$banners) return '';
    ob_start(); ?>
<div class="b-slider" data-slider>
  <div class="b-track">
  <?php foreach ($banners as $b): ?>
    <div class="b-slide" style="height:<?= e($height) ?>;<?= $b['bg'] && !$b['image'] ? 'background:' . e($b['bg']) : '' ?>">
      <?php if ($b['image']): ?><img src="<?= e(asset($b['image'])) ?>" alt=""><?php endif; ?>
      <div class="b-cap<?= $b['image'] ? ' on-photo' : '' ?>"><strong><?= e(L($b, 'title')) ?></strong><?php if (L($b, 'body')): ?><span><?= e(L($b, 'body')) ?></span><?php endif; ?></div>
      <?php if ($b['link']): ?><a class="b-link" href="<?= e(route_link($b['link'])) ?>" aria-label="<?= e(L($b, 'title')) ?>"></a><?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
  <?php if (count($banners) > 1): ?><div class="b-dots"><?php foreach ($banners as $i => $b): ?><button type="button" aria-label="Banner <?= $i + 1 ?>" class="<?= $i ? '' : 'active' ?>"></button><?php endforeach; ?></div><?php endif; ?>
</div>
<?php return ob_get_clean();
}
