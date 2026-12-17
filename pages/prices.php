<?php
$tab = (string)input('tab', '');
$cat = (int)input('c', 0);
$itemId = (int)input('item', 0);
$mid = current_market_id();

// latest verified report for every item (any market; current market preferred)
$all = rows("SELECT i.*, c.name_bn AS cat_bn, c.name_en AS cat_en,
   (SELECT pr.id FROM price_reports pr WHERE pr.item_id = i.id AND pr.status='verified' ORDER BY (pr.market_id = ?) DESC, pr.reported_on DESC, pr.id DESC LIMIT 1) AS rid
   FROM items i LEFT JOIN categories c ON c.id = i.category_id WHERE i.active = 1 ORDER BY i.sort, i.id", [$mid]);
$reports = [];
$rids = array_filter(array_column($all, 'rid'));
if ($rids) foreach (rows('SELECT pr.*, m.name_bn AS m_bn, m.name_en AS m_en FROM price_reports pr LEFT JOIN markets m ON m.id = pr.market_id WHERE pr.id IN (' . implode(',', array_map('intval', $rids)) . ')') as $r) $reports[$r['id']] = $r;
$priced = array_values(array_filter($all, fn($i) => $i['rid'] || $i['gov_min'] !== null));
$cats = rows("SELECT * FROM categories WHERE kind='bazar' AND active=1 ORDER BY sort");
$shown = $cat ? array_values(array_filter($priced, fn($i) => (int)$i['category_id'] === $cat)) : $priced;

// AI trend: biggest observer-vs-government gap
$trend = null;
foreach ($priced as $i) {
    if (!$i['rid'] || $i['gov_min'] === null) continue;
    $r = $reports[$i['rid']]; $gap = (float)$r['price_min'] - (float)$i['gov_min'];
    if ($trend === null || abs($gap) > abs($trend[1])) $trend = [$i, $gap];
}
$lastGov = val('SELECT MAX(gov_date) FROM items');
$govRice = (int)val("SELECT COUNT(*) FROM items i JOIN categories c ON c.id=i.category_id WHERE c.name_en='Rice' AND i.gov_min IS NOT NULL");

render_header(tb('আজকের দাম', "Today's prices"));
$tabs = ['history' => tb('📈 দামের ইতিহাস', '📈 Price history'), 'trends' => tb('🤖 AI ট্রেন্ড', '🤖 AI trends'), 'alerts' => tb('🔔 দামের সতর্কতা', '🔔 Price alerts'), 'mine' => tb('📝 আমার রিপোর্ট', '📝 My reports')];
?>
<div>
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <h1>📊 <?= e(tb('আজকের দাম', "Today's prices")) ?></h1>
  <p class="tagline"><?= e(tb('পণ্যের কার্ডে দাম — অবজারভার রেট ও সরকারি (DAM) রেট', 'Prices on the product cards — observer rates and government (DAM) rates')) ?></p>
  <div class="tabs-row" role="tablist" aria-label="<?= e(tb('দামের পাতা', 'Price pages')) ?>">
    <a href="<?= e(url('prices')) ?>" class="<?= $tab === '' ? 'on' : '' ?>"><?= e(tb('🧺 আজকের রেট', "🧺 Today's rates")) ?></a>
    <?php foreach ($tabs as $k => $label): ?><a href="<?= e(url('prices', ['tab' => $k])) ?>" class="<?= $tab === $k ? 'on' : '' ?>"><?= e($label) ?></a><?php endforeach; ?>
  </div>
  <?php if ($trend): $ti = $trend[0]; $g = $trend[1]; ?>
  <div aria-label="AI trend" class="notice" style="display:flex;gap:8px;align-items:center"><span aria-hidden="true">🤖</span><span><strong><?= e(tb('AI ট্রেন্ড:', 'AI trend:')) ?></strong> <?= e(L($ti, 'name')) ?> <?= e($g >= 0 ? tb('বাজারদর সরকারি রেটের চেয়ে ' . money(abs($g)) . ' বেশি', 'market rate is ' . money(abs($g)) . ' above the government rate') : tb('বাজারদর সরকারি রেটের চেয়ে ' . money(abs($g)) . ' কম', 'market rate is ' . money(abs($g)) . ' below the government rate')) ?></span></div>
  <?php endif; ?>
  <p><a href="<?= e(url('report')) ?>" class="report-cta" style="display:flex;justify-content:space-between;align-items:center;gap:8px;padding:12px 14px;border-radius:12px;background:var(--accent);color:#fff;text-decoration:none;font-weight:700"><span><?= e(tb('📸 দাম জানান ও পয়েন্ট পান', '📸 Report a price & earn points')) ?></span><span style="font-weight:400;opacity:.9"><?= e(tb('ছবিসহ যাচাইয়ের পর +' . n(setting('report_points', '5')) . ' পয়েন্ট', '+' . n(setting('report_points', '5')) . ' points after verification with a photo')) ?></span><span aria-hidden="true">›</span></a></p>

<?php if ($tab === ''): ?>
  <p class="muted"><?= e(tb('উৎস: যাচাই করা ব্যবহারকারী রিপোর্ট থেকে অবজারভার দাম। সরকারি (DAM) রেট: market.dam.gov.bd — কৃষি বিপণন অধিদপ্তর, তারিখ: ' . short_date($lastGov) . '।', "Source: observer prices from users' verified reports. Government (DAM) rates: market.dam.gov.bd — Department of Agricultural Marketing, date: " . short_date($lastGov) . '.')) ?></p>
  <div class="market-chips" role="group" aria-label="<?= e(tb('ক্যাটাগরি অনুযায়ী', 'Filter by category')) ?>">
    <a class="market-chip<?= $cat ? '' : ' active' ?>" href="<?= e(url('prices')) ?>"><?= e(tb('সব পণ্য (' . n(count($priced)) . ')', 'All products (' . n(count($priced)) . ')')) ?></a>
    <?php foreach ($cats as $c): ?><a class="market-chip<?= $cat === (int)$c['id'] ? ' active' : '' ?>" href="<?= e(url('prices', ['c' => $c['id']])) ?>"><?= e($c['icon'] . ' ' . L($c, 'name')) ?></a><?php endforeach; ?>
  </div>
  <section class="card compact">
    <h2>🧺 <?= e(tb('আজকের রেট', "Today's rates")) ?></h2>
    <p class="muted"><?= e(tb('সব পণ্য একসাথে নিচে — ইতিহাস দেখতে কার্ডে চাপুন। মোট ' . n(count($shown)) . 'টি পণ্য', 'All products together below — tap a card for its history. Total ' . n(count($shown)) . ' products')) ?></p>
    <?php if ($govRice): ?><p class="muted"><?= e(tb('DAM তালিকা প্রকাশিত — ' . n($govRice) . 'টি চালের জাতের সরকারি রেট।', 'The DAM list is published — government rates for ' . n($govRice) . ' rice varieties.')) ?></p><?php endif; ?>
    <?php if (!$shown) echo empty_box('এই ক্যাটাগরিতে এখনো দাম নেই', 'No prices in this category yet'); ?>
    <div class="price-cards">
    <?php foreach ($shown as $i): $r = $i['rid'] ? $reports[$i['rid']] : null; ?>
      <article class="price-card" data-href="<?= e(url('prices', ['tab' => 'history', 'item' => $i['id']])) ?>" style="cursor:pointer">
        <img alt="" loading="lazy" src="<?= e(asset($i['photo'] ?: 'images/cat-essentials.jpg')) ?>">
        <strong style="font-size:17px"><?= e(L($i, 'name')) ?></strong>
        <div class="pc-price"><?= $r ? money_range($r['price_min'], $r['price_max']) : money_range($i['gov_min'], $i['gov_max']) ?> <span class="muted" style="font-size:14px;font-weight:400"> / <?= e($i['unit']) ?></span></div>
        <div class="muted"><?php if ($i['gov_min'] !== null): ?><span>🏛️ <?= e(tb('সরকারি রেট', 'Government rate')) ?>: <?= money($i['gov_min']) ?><?= ($i['gov_max'] !== null && $i['gov_max'] != $i['gov_min']) ? '–' . n($i['gov_max']) : '' ?><?= $i['gov_varieties'] ? ' · ' . e(tb(n($i['gov_varieties']) . 'টি জাত', n($i['gov_varieties']) . ' varieties')) : '' ?> · </span><?php endif; ?><?= e(short_date($r['reported_on'] ?? $i['gov_date'])) ?></div>
        <div class="muted"><?= $r ? e(tb('অফার দাম: ' . money(offer_price($r['price_min'])) . ' · ' . n(observer_discount()) . '% ছাড়', 'Offer price: ' . money(offer_price($r['price_min'])) . ' · ' . n(observer_discount()) . '% off')) : e(tb('এখনো অবজারভার রেট নেই', 'No observer rate yet')) ?></div>
        <form method="post" action="<?= e(url('cart')) ?>" style="margin:8px 0 0"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="item"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input type="hidden" name="market" value="<?= (int)($r['market_id'] ?? $mid) ?>"><button type="submit"><?= e(tb('কিনুন', 'Buy')) ?></button></form>
      </article>
    <?php endforeach; ?>
    </div>
  </section>
  <section class="card compact"><h2>🏪 <?= e(tb('দোকানের দাম', 'Shop prices')) ?></h2>
  <?php $sp = rows("SELECT p.*, s.name AS shop_name FROM products p JOIN shops s ON s.id = p.shop_id WHERE p.is_demo = 0 AND p.status='approved' AND s.status='approved' ORDER BY p.id DESC LIMIT 12");
  if ($sp): ?><div class="prod-grid"><?php foreach ($sp as $p) echo pcard($p); ?></div>
  <?php else: echo empty_box('এখনো দোকানের দাম নেই', 'No shop prices yet', 'দোকান পণ্য যোগ করলে দোকানের দাম এখানে দেখাবে।', 'Shop prices will show here once shops add products.'); endif; ?>
  </section>

<?php elseif ($tab === 'history'): ?>
  <section class="card">
    <form method="get" action="<?= e(url('prices')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="prices"><?php endif; ?><input type="hidden" name="tab" value="history">
      <label><?= e(tb('পণ্য বেছে নিন', 'Choose a product')) ?><select name="item" onchange="this.form.submit()"><option value=""><?= e(tb('— পণ্য —', '— product —')) ?></option><?php foreach ($all as $i): ?><option value="<?= (int)$i['id'] ?>"<?= $itemId === (int)$i['id'] ? ' selected' : '' ?>><?= e(L($i, 'name')) ?></option><?php endforeach; ?></select></label>
    </form>
    <?php if ($itemId): $hist = rows("SELECT pr.*, m.name_bn AS m_bn, m.name_en AS m_en FROM price_reports pr LEFT JOIN markets m ON m.id = pr.market_id WHERE pr.item_id = ? AND pr.status='verified' ORDER BY pr.reported_on DESC, pr.id DESC LIMIT 60", [$itemId]);
      if ($hist): $max = max(array_map(fn($h) => (float)($h['price_max'] ?? $h['price_min']), $hist)); ?>
      <div class="tbl-wrap"><table class="simple"><thead><tr><th><?= e(tb('তারিখ', 'Date')) ?></th><th><?= e(tb('বাজার', 'Market')) ?></th><th><?= e(tb('দাম', 'Price')) ?></th><th></th></tr></thead><tbody>
      <?php foreach ($hist as $h): $w = $max ? round((float)$h['price_min'] / $max * 100) : 0; ?>
        <tr><td><?= e(short_date($h['reported_on'])) ?></td><td><?= e(tb($h['m_bn'] ?? '', $h['m_en'] ?? '')) ?></td><td><?= money_range($h['price_min'], $h['price_max']) ?></td><td style="width:40%"><div style="height:8px;border-radius:4px;background:var(--accent);width:<?= $w ?>%"></div></td></tr>
      <?php endforeach; ?></tbody></table></div>
    <?php else: echo empty_box('এই পণ্যের এখনো ইতিহাস নেই', 'No history for this product yet'); endif; endif; ?>
  </section>

<?php elseif ($tab === 'trends'): ?>
  <section class="card"><h2>🤖 <?= e(tb('AI ট্রেন্ড', 'AI trends')) ?></h2>
    <p class="muted"><?= e(tb('অবজারভার দাম আর সরকারি রেটের তুলনা — ব্যাকএন্ড নিজে হিসাব করে।', 'Observer prices compared with government rates — worked out by the backend.')) ?></p>
    <ul>
    <?php $any = false; foreach ($priced as $i): if (!$i['rid'] || $i['gov_min'] === null) continue; $any = true; $r = $reports[$i['rid']]; $g = (float)$r['price_min'] - (float)$i['gov_min']; ?>
      <li><strong><?= e(L($i, 'name')) ?></strong> — <?= e($g >= 0 ? tb('সরকারি রেটের চেয়ে ' . money(abs($g)) . ' বেশি', money(abs($g)) . ' above the government rate') : tb('সরকারি রেটের চেয়ে ' . money(abs($g)) . ' কম', money(abs($g)) . ' below the government rate')) ?></li>
    <?php endforeach; ?></ul>
    <?php if (!$any) echo empty_box('এখনো তুলনা করার মতো তথ্য নেই', 'Not enough data to compare yet'); ?>
  </section>

<?php elseif ($tab === 'alerts'): ?>
  <section class="card"><h2>🔔 <?= e(tb('দামের সতর্কতা', 'Price alerts')) ?></h2>
  <?php if (!user()): echo sign_in_notice('সতর্কতা রাখতে', 'To keep alerts,'); else:
    $alertList = row("SELECT * FROM lists WHERE user_id = ? AND kind = 'list' AND name = '__alerts'", [uid()]);
    $al = $alertList ? (json_decode($alertList['items_json'] ?: '[]', true) ?: []) : []; ?>
    <p class="muted"><?= e(tb('পণ্যের দাম ঠিক করা সীমার নিচে নামলে নোটিফিকেশনে জানানো হবে।', 'When a product drops below your limit you will be told in notifications.')) ?></p>
    <form method="post" action="<?= e(url('api')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="alert_add">
      <label><?= e(tb('পণ্য', 'Product')) ?><select name="item"><?php foreach ($all as $i): ?><option value="<?= (int)$i['id'] ?>"><?= e(L($i, 'name')) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('দাম এর নিচে নামলে (৳)', 'When the price is below (৳)')) ?><input type="number" name="limit" min="1" step="any" required></label>
      <button type="submit"><?= e(tb('সতর্কতা রাখুন', 'Save alert')) ?></button></form>
    <ul><?php foreach ($al as $k => $a): $it = row('SELECT * FROM items WHERE id=?', [$a['item']]); if (!$it) continue; ?><li><?= e(L($it, 'name')) ?> &lt; <?= money($a['limit']) ?></li><?php endforeach; ?></ul>
  <?php endif; ?></section>

<?php elseif ($tab === 'mine'): ?>
  <section class="card"><h2>📝 <?= e(tb('আমার রিপোর্ট', 'My reports')) ?></h2>
  <?php if (!user()): echo sign_in_notice('রিপোর্ট দেখতে', 'To see your reports,'); else:
    $mine = rows('SELECT pr.*, i.name_bn, i.name_en, m.name_bn AS m_bn, m.name_en AS m_en FROM price_reports pr LEFT JOIN items i ON i.id = pr.item_id LEFT JOIN markets m ON m.id = pr.market_id WHERE pr.user_id = ? ORDER BY pr.id DESC LIMIT 100', [uid()]);
    if ($mine): ?><div class="tbl-wrap"><table class="simple"><thead><tr><th><?= e(tb('পণ্য', 'Product')) ?></th><th><?= e(tb('বাজার', 'Market')) ?></th><th><?= e(tb('দাম', 'Price')) ?></th><th><?= e(tb('অবস্থা', 'Status')) ?></th></tr></thead><tbody>
    <?php foreach ($mine as $m): ?><tr><td><?= e(L($m, 'name') ?: $m['item_name']) ?></td><td><?= e(tb($m['m_bn'] ?? '', $m['m_en'] ?? '')) ?></td><td><?= money_range($m['price_min'], $m['price_max']) ?></td><td><span class="status-pill <?= e($m['status']) ?>"><?= e(['pending' => tb('যাচাই চলছে', 'Pending'), 'verified' => tb('যাচাইকৃত', 'Verified'), 'rejected' => tb('বাতিল', 'Rejected')][$m['status']]) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div><?php else: echo empty_box('এখনো কোনো রিপোর্ট নেই', 'No reports yet'); endif; endif; ?>
  </section>
<?php endif; ?>

  <?php $pads = notices('prices_ad'); if ($pads): ?>
  <div class="ad-carousel" aria-label="<?= e(tb('বিজ্ঞাপন', 'Advertisements')) ?>" data-rotate><span class="ad-badge"><?= e(tb('বিজ্ঞাপন', 'Ad')) ?></span>
    <?php foreach ($pads as $k => $a): ?><a href="<?= e($a['link'] ? route_link($a['link']) : '#') ?>"<?= $k ? ' hidden' : '' ?>><?php if ($a['image']): ?><img class="ad-img" src="<?= e(asset($a['image'])) ?>" alt=""><?php endif; ?><strong><?= e(L($a, 'title')) ?></strong><span class="muted"><?= e(L($a, 'body')) ?></span></a><?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php render_footer();
