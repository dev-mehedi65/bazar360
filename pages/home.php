<?php
render_header();
$curMarket = current_market_id();
$offerMarketId = (int)setting('offer_market', (string)$curMarket) ?: $curMarket;
$offerMarket = market($offerMarketId);

$trust = notices('trust');
$features = rows('SELECT * FROM features WHERE active = 1 ORDER BY sort, id');
$jobs = rows("SELECT * FROM jobs WHERE status = 'live' ORDER BY is_demo, id DESC LIMIT 1");
$food = rows('SELECT * FROM food_items WHERE active = 1 ORDER BY is_demo, sort, id LIMIT 6');
$realCount = (int)val("SELECT COUNT(*) FROM products WHERE is_demo = 0 AND status = 'approved'");
$products = $realCount
    ? rows("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id = p.shop_id WHERE p.is_demo = 0 AND p.status = 'approved' ORDER BY p.featured DESC, p.id DESC LIMIT 60")
    : rows("SELECT * FROM products WHERE is_demo = 1 AND status = 'approved' ORDER BY sort, id");
$forYou = array_values(array_filter($products, fn($p) => (int)$p['featured'] === 1));
if (count($forYou) < 4) $forYou = $products;
$forYou = array_slice($forYou, 0, 10);
$block1 = array_slice($products, 0, 4);
$block2 = array_slice($products, 4, 5);
$block3 = array_slice($products, 9);

// latest verified observer price per item at the offer market
$offers = rows("SELECT pr.*, i.name_bn, i.name_en, i.unit, i.photo AS item_photo, i.gov_min, i.gov_max, i.gov_varieties, i.gov_date
    FROM price_reports pr JOIN items i ON i.id = pr.item_id
    WHERE pr.status = 'verified' AND pr.market_id = ?
      AND pr.id = (SELECT MAX(p2.id) FROM price_reports p2 WHERE p2.item_id = pr.item_id AND p2.market_id = pr.market_id AND p2.status = 'verified')
    ORDER BY i.sort LIMIT 10", [$offerMarketId]);
foreach ($offers as &$o) { $o['photo'] = $o['item_photo'] ?: $o['photo']; } unset($o);
$lastReport = val("SELECT MAX(reported_on) FROM price_reports WHERE status='verified' AND market_id = ?", [$offerMarketId]);
$lastGov = val('SELECT MAX(gov_date) FROM items');
$best = array_values(array_filter($offers, fn($o) => $o['gov_min'] !== null && (float)$o['price_min'] < (float)$o['gov_min']));
$second = rows("SELECT * FROM secondhand WHERE status = 'live' ORDER BY is_demo, id DESC LIMIT 8");
$secondDemo = $second && (int)$second[0]['is_demo'] === 1;
$ads = notices('home_ad');
$foodDemo = $food && (int)$food[0]['is_demo'] === 1;
$tiers = rows('SELECT * FROM delivery_tiers WHERE active = 1 ORDER BY min_spend');
$maxCoupon = (float)val("SELECT MAX(value) FROM coupons WHERE active = 1 AND coming_soon = 0");
$maxTier = $tiers ? max(array_map(fn($t) => (float)$t['discount'], $tiers)) : 0;
$sections = array_map('trim', explode(',', setting('home_sections', 'search,features,voucher,markets,jobs,food,products,foryou,offers,bestdeals,secondhand,ad')));
$on = fn($s) => in_array($s, $sections, true);
?>
<div>
<?php if ($trust): ?>
<div class="trust-top trust-rotating" role="note" aria-label="<?= e(tb('বিশ্বাসযোগ্যতা', 'Trust info')) ?>" data-rotate>
  <?php foreach ($trust as $i => $tr): ?><span class="trust-item"<?= $i ? ' hidden' : '' ?>><span class="t-ic" aria-hidden="true"><?= e($tr['bg']) ?></span><?= e(L($tr, 'title')) ?></span><?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($on('search')): ?>
<section class="daraz-search" aria-label="<?= e(tb('খুঁজুন', 'Search')) ?>">
  <form class="search-box" action="<?= e(url('search')) ?>" method="get">
    <?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="search"><?php endif; ?>
    <input name="q" placeholder="<?= e(tb('পণ্য বা দোকান খুঁজুন…', 'Search products or shops…')) ?>" aria-label="<?= e(tb('পণ্য খুঁজুন', 'Search products')) ?>" type="text" value="">
    <a href="<?= e(url('report')) ?>" class="search-icon-btn" aria-label="<?= e(tb('ছবি দিয়ে খুঁজুন', 'Search by photo')) ?>" title="<?= e(tb('ছবি দিয়ে খুঁজুন', 'Search by photo')) ?>">📷</a>
    <button type="button" class="search-icon-btn" aria-label="<?= e(tb('ভয়েস দিয়ে খুঁজুন', 'Search by voice')) ?>" title="<?= e(tb('ভয়েস দিয়ে খুঁজুন', 'Search by voice')) ?>" data-voice>🎙️</button>
    <button type="submit" class="search-go" aria-label="<?= e(tb('খুঁজুন', 'Search')) ?>"><span aria-hidden="true">🔍</span> <span class="search-go-text"><?= e(tb('খুঁজুন', 'Search')) ?></span></button>
  </form>
  <div class="qa3-row" role="group" aria-label="<?= e(tb('দ্রুত কাজ', 'Quick actions')) ?>">
    <a class="qa3-btn" href="<?= e(url('parcel')) ?>"><span aria-hidden="true">📦</span><span class="qa3-label"><?= e(tb('পার্সেল পাঠান', 'Send a parcel')) ?></span></a>
    <a class="qa3-btn" href="<?= e(url('buy')) ?>"><span aria-hidden="true">🛍️</span><span class="qa3-label"><?= e(tb('কিনে দিন', 'Buy For Me')) ?></span></a>
    <a class="qa3-btn qa3-primary" href="<?= e(url('report')) ?>"><span aria-hidden="true">👁️</span><span class="qa3-label"><?= e(tb('দাম জানান', 'Report price')) ?></span></a>
  </div>
</section>
<?php endif; ?>

<?php if ($on('features') && $features): ?>
<section aria-label="<?= e(tb('বিশেষ সুবিধা', 'Special Features')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('বিশেষ সুবিধা', 'Special Features')) ?></h2></div>
  <div class="feat-rail">
  <?php foreach ($features as $f): ?>
    <a class="fcard" href="<?= e($f['link'] ? route_link($f['link']) : '#') ?>" aria-label="<?= e(L($f, 'name')) ?>"><span class="feat-ic <?= e($f['tint']) ?>" aria-hidden="true"><?php if ($f['image']): ?><img src="<?= e(asset($f['image'])) ?>" alt="" style="width:28px;height:28px;object-fit:cover;border-radius:8px"><?php else: ?><?= e($f['icon']) ?><?php endif; ?></span><span class="feat-name"><?= e(L($f, 'name')) ?></span></a>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($on('voucher')): ?>
<section class="voucher-welcome" aria-label="<?= e(tb('কুপন ও ভাউচার', 'Coupons & vouchers')) ?>">
  <div class="voucher-welcome-head"><strong><?= e(S('welcome_coupon', 'Welcome: up to ৳3 off + delivery voucher')) ?></strong><a href="<?= e(url('coupons')) ?>"><?= e(tb('আরও ভাউচার ›', 'More vouchers ›')) ?></a></div>
  <div class="voucher-welcome-boxes">
    <div class="voucher-box voucher-box-pink"><span class="voucher-box-big"><?= e(tb(money($maxCoupon) . ' পর্যন্ত', money($maxCoupon) . ' up to')) ?></span><span><?= e(tb('কুপন ছাড়', 'Coupon discount')) ?></span></div>
    <div class="voucher-box voucher-box-teal"><span class="voucher-box-big"><?= e(tb(money($maxTier) . ' পর্যন্ত', money($maxTier) . ' up to')) ?></span><span><?= e(tb('ডেলিভারি চার্জে ছাড়', 'Off the delivery charge')) ?></span></div>
  </div>
  <form method="post" action="<?= e(url('coupons')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="collect_all"><button type="submit" class="voucher-collect-all"><?= e(tb('সব সংগ্রহ করুন', 'Collect all')) ?></button></form>
</section>
<?php endif; ?>

<?php if ($on('markets')): ?>
<section aria-label="<?= e(tb('বাজার বেছে নিন', 'Choose bazar')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('📍 স্থানীয় বাজার', '📍 Local markets')) ?></h2><a class="strip-all-btn" href="<?= e(url('markets')) ?>"><?= e(tb('সব বাজার ›', 'All markets ›')) ?></a></div>
  <div class="strip-wrap">
    <button type="button" class="strip-arrow" aria-label="<?= e(tb('আগের বাজার', 'Previous markets')) ?>" data-strip="-1">‹</button>
    <div class="market-chips" aria-label="<?= e(tb('বাজার', 'Markets')) ?>">
    <?php foreach (markets() as $m): ?>
      <a class="market-chip <?= (int)$m['id'] === $curMarket ? 'active' : '' ?>" aria-label="<?= e(L($m, 'name')) ?>" href="<?= e(url('market-set', ['id' => $m['id'], 'back' => url('prices')])) ?>"><?php if ($m['photo']): ?><img class="market-chip-photo" alt="" loading="lazy" src="<?= e(asset($m['photo'])) ?>"><?php endif; ?><span class="market-chip-name"><?= e(L($m, 'name')) ?></span></a>
    <?php endforeach; ?>
    </div>
    <button type="button" class="strip-arrow" aria-label="<?= e(tb('পরের বাজার', 'Next markets')) ?>" data-strip="1">›</button>
  </div>
  <?php if (S('market_photo_note')): ?><p class="muted"><?= e(S('market_photo_note')) ?></p><?php endif; ?>
</section>
<?php endif; ?>

<?php if ($on('jobs') && $jobs): $j = $jobs[0]; ?>
<div class="jobs-pill-wrap"><a class="jobs-pill jobs-pill-slim" href="<?= e(url('jobs')) ?>"><span class="job-label">💼 <?= e(tb('চাকরি', 'Jobs')) ?></span><span class="job-title"><?= e(L($j, 'title')) ?></span><span class="job-meta"><?= e(L($j, 'meta')) ?></span><?php if ($j['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?><span class="job-chev" aria-hidden="true">›</span></a></div>
<?php endif; ?>

<?php if ($on('food') && $food): ?>
<section aria-label="<?= e(tb('রেস্টুরেন্ট ও খাবার', 'Restaurants & food')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('রেস্টুরেন্ট ও খাবার', 'Restaurants & food')) ?></h2><a class="strip-all-btn" href="<?= e(url('food')) ?>"><?= e(tb('সব দেখুন ›', 'See all ›')) ?></a></div>
  <?php if ($foodDemo): ?><p class="demo-notice"><?= e(tb('ডেমো উদাহরণ — আসল রেস্টুরেন্ট যুক্ত হলে এখানে দেখাবে।', 'Demo examples — real restaurants will show here when they join.')) ?></p><?php endif; ?>
  <div class="food-grid hrail food-grid-sm">
  <?php foreach ($food as $f): ?>
    <a class="food-card" href="<?= e(url('food')) ?>"><?php if ($f['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?><img class="sh-demo-photo" alt="<?= e(L($f, 'name')) ?>" loading="lazy" src="<?= e(asset($f['photo'])) ?>"><span class="food-name"><?= e(L($f, 'name')) ?></span><span class="muted"><?= e(L($f, 'restaurant')) ?></span><span class="food-price"><?= money($f['price']) ?> / <?= e(LANG === 'bn' ? $f['unit'] : $f['unit_en']) ?></span></a>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($on('products')): ?>
<p class="muted"><?= e($realCount ? tb('মোট ' . n($realCount) . 'টি পণ্য', 'Total ' . n($realCount) . ' products') : tb('মোট ০টি আসল পণ্য · নিচে ডেমো নমুনা দেখানো হলো', 'Total 0 real products · demo samples shown below')) ?></p>
<div class="prod-grid"><?php foreach ($block1 as $p) echo pcard($p); ?></div>
<?php endif; ?>

<?php if ($on('foryou') && $forYou): ?>
<section aria-label="<?= e(tb('আপনার জন্য', 'For you')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('💚 আপনার জন্য', '💚 For you')) ?></h2></div>
  <div class="prod-grid hrail"><?php foreach ($forYou as $p) echo pcard($p); ?></div>
</section>
<?php endif; ?>

<?php if ($on('products') && $block2): ?><div class="prod-grid"><?php foreach ($block2 as $p) echo pcard($p); ?></div><?php endif; ?>

<?php if ($on('offers') && $offers): ?>
<section class="offer-flat" aria-label="<?= e(tb('আজকের অফার', "Today's offers")) ?>">
  <div class="section-head"><h2 class="section-title">⚡ <?= e(tb('আজকের অফার', "Today's offers")) ?> — <?= e(L($offerMarket, 'name')) ?></h2><a class="strip-all-btn" href="<?= e(url('prices')) ?>"><?= e(tb('সব দাম ›', 'All prices ›')) ?></a></div>
  <p class="muted">👁️ <?= e(tb('অবজারভার রেটে ' . n(setting('offer_badge_pct', '1')) . '% ছাড় · সকালের দাম ' . short_date($lastReport) . ' — আজ দুপুরে মেয়াদ শেষ · DAM · ' . short_date($lastGov),
        n(setting('offer_badge_pct', '1')) . '% off at the observer rate · Morning prices ' . short_date($lastReport) . ' — expire today at noon · DAM · ' . short_date($lastGov))) ?></p>
  <div class="prod-grid hrail hrail-half"><?php foreach ($offers as $o) echo offer_card($o); ?></div>
</section>
<?php endif; ?>

<?php if ($on('bestdeals')): ?>
<section aria-label="<?= e(tb('সেরা ডিল', 'Best deals')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('⭐ সেরা ডিল', '⭐ Best deals')) ?></h2><a class="strip-all-btn" href="<?= e(url('prices')) ?>"><?= e(tb('সব দেখুন →', 'See all →')) ?></a></div>
  <?php if ($best): ?><div class="prod-grid hrail hrail-half"><?php foreach ($best as $o) echo offer_card($o); ?></div>
  <?php else: echo empty_box('এখনো যাচাই করা দাম নেই', 'No verified prices yet', 'অবজারভাররা দাম জানালে সেরা ডিল এখানে দেখাবে।', 'Best deals will show here once observers report prices.'); endif; ?>
</section>
<?php endif; ?>

<?php if ($on('secondhand')): ?>
<section aria-label="<?= e(tb('পুরনো জিনিস', 'Second-hand')) ?>">
  <div class="section-head"><h2 class="section-title"><?= e(tb('পুরনো জিনিস', 'Second-hand')) ?></h2><span class="section-head-links"><a class="strip-all-btn" href="<?= e(url('secondhand')) ?>#post"><?= e(tb('+ পোস্ট ›', '+ Post ›')) ?></a><a class="strip-all-btn" href="<?= e(url('secondhand')) ?>"><?= e(tb('সব দেখুন →', 'See all →')) ?></a></span></div>
  <?php if ($secondDemo): ?><p class="demo-notice"><?= e(tb('ডেমো উদাহরণ — আসল পুরনো জিনিস এলে এখানে দেখাবে।', 'Demo examples — real second-hand items will show here when they arrive.')) ?></p><?php endif; ?>
  <?php if ($second): ?>
  <div class="food-grid hrail">
  <?php foreach ($second as $s): $ph = json_decode($s['photos_json'] ?: '[]', true); ?>
    <article class="food-card"><?php if ($s['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?><img class="sh-demo-photo" alt="<?= e(LANG === 'en' && $s['title_en'] ? $s['title_en'] : $s['title']) ?>" loading="lazy" src="<?= e(asset($ph[0] ?? 'images/cat-essentials.jpg')) ?>"><span class="food-name"><?= e(LANG === 'en' && $s['title_en'] ? $s['title_en'] : $s['title']) ?></span><span class="food-price"><?= $s['price'] !== null ? money($s['price']) : e(tb('দরদাম সাপেক্ষে', 'Negotiable')) ?></span><a class="mcard-cta" href="<?= e(url('secondhand', ['id' => $s['id']])) ?>"><?= e(tb('দেখুন', 'View')) ?></a></article>
  <?php endforeach; ?>
  </div>
  <?php else: echo empty_box('এখনো কোনো বিজ্ঞাপন নেই।', 'No ads yet.'); endif; ?>
</section>
<?php endif; ?>

<?php if ($on('products')): ?>
<?php if ($block3): ?><div class="prod-grid"><?php foreach ($block3 as $p) echo pcard($p); ?></div><?php endif; ?>
<p class="muted"><?= e(tb('সব পণ্য দেখানো হয়েছে — আর নেই', "That's all the products — no more left")) ?></p>
<?php endif; ?>

<?php if ($on('ad') && $ads): ?>
<section aria-label="<?= e(tb('বিজ্ঞাপন', 'Advertisements')) ?>"><div class="home-ad-banner">
  <div class="ad-carousel" data-rotate><span class="ad-badge"><?= e(tb('বিজ্ঞাপন', 'Ad')) ?></span>
  <?php foreach ($ads as $i => $a): ?><a href="<?= e($a['link'] ? route_link($a['link']) : '#') ?>"<?= $i ? ' hidden' : '' ?>><?php if ($a['image']): ?><img src="<?= e(asset($a['image'])) ?>" alt="" class="ad-img"><?php endif; ?><strong><?= e(L($a, 'title')) ?></strong><span class="muted"><?= e(L($a, 'body')) ?></span></a><?php endforeach; ?>
  </div></div></section>
<?php endif; ?>
<div class="home-end-space" aria-hidden="true"></div>
</div>
<?php render_footer();
