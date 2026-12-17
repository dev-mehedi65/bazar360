<?php
$fm = (int)input('m', 0);
$kind = (string)input('kind', '');
$qtext = trim((string)input('q', ''));
$offerMid = (int)setting('offer_market', '2');
$om = market($offerMid);
$obs = rows("SELECT pr.*, i.name_bn, i.name_en, i.unit, i.photo AS iphoto FROM price_reports pr JOIN items i ON i.id = pr.item_id
   WHERE pr.status='verified' AND pr.market_id = ? AND pr.id = (SELECT MAX(p2.id) FROM price_reports p2 WHERE p2.item_id = pr.item_id AND p2.market_id = pr.market_id AND p2.status='verified')
   ORDER BY i.sort", [$offerMid]);
$where = "s.status = 'approved'"; $p = [];
if ($fm) { $where .= ' AND s.market_id = ?'; $p[] = $fm; }
if (in_array($kind, ['shop', 'farmer', 'restaurant', 'pharmacy'], true)) { $where .= ' AND s.kind = ?'; $p[] = $kind; }
if ($qtext !== '') { $where .= ' AND (s.name LIKE ? OR EXISTS (SELECT 1 FROM products pp WHERE pp.shop_id = s.id AND (pp.name_bn LIKE ? OR pp.name_en LIKE ?)))'; $like = '%' . $qtext . '%'; array_push($p, $like, $like, $like); }
$shops = rows("SELECT s.*, m.name_bn AS m_bn, m.name_en AS m_en, (SELECT COUNT(*) FROM products pp WHERE pp.shop_id = s.id AND pp.status='approved') AS pc FROM shops s LEFT JOIN markets m ON m.id = s.market_id WHERE $where ORDER BY s.id DESC", $p);
$counts = ['' => (int)val("SELECT COUNT(*) FROM shops WHERE status='approved'")];
foreach (['farmer', 'shop', 'restaurant', 'pharmacy'] as $k) $counts[$k] = (int)val("SELECT COUNT(*) FROM shops WHERE status='approved' AND kind = ?", [$k]);
$klabels = ['' => ['সব দোকান', 'All shops'], 'farmer' => ['🌾 কৃষকের সরাসরি', '🌾 Farmer direct'], 'shop' => ['🏪 দোকান', '🏪 Shops'], 'restaurant' => ['🍽️ রেস্টুরেন্ট', '🍽️ Restaurants'], 'pharmacy' => ['💊 ফার্মেসি', '💊 Pharmacies']];
render_header(tb('মার্কেটপ্লেস', 'Marketplace'));
?>
<div>
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <h1><?= e(tb('মার্কেটপ্লেস', 'Marketplace')) ?></h1>
  <p class="muted"><?= e(tb('দোকানের নিজের দাম — এগুলো যাচাই করা বাজারদর নয়। যাচাই করা দাম হোম পেজে দেখুন।', "The shop's own prices — these are not verified market prices. See verified prices on the home page.")) ?></p>
  <?php if ($obs && $om): ?>
  <h2><?= e(tb('মাঠের দামে কিনুন — ' . L($om, 'name') . ', ' . S('area', 'Bheramara'), 'Buy at field price — ' . L($om, 'name') . ', ' . S('area', 'Bheramara'))) ?></h2>
  <p class="muted"><?= e(tb('অবজারভারের দাম, ' . short_date($obs[0]['reported_on']) . ' · দোকান নেই — অর্ডার দিন, পার্টনার বাজার থেকে কিনে দেবেন।', 'Observer prices, ' . short_date($obs[0]['reported_on']) . ' · No shop — order and a partner buys it from the bazar for you.')) ?></p>
  <div class="obs-grid">
  <?php foreach ($obs as $o): ?>
    <article class="obs-card"><img class="obs-img" alt="<?= e(L($o, 'name')) ?>" loading="lazy" src="<?= e(asset($o['photo'] ?: $o['iphoto'])) ?>"><div class="obs-body"><span class="obs-name"><?= e(L($o, 'name')) ?></span><span class="obs-meta"><?= e(L($om, 'name')) ?> · <?= e(short_date($o['reported_on'])) ?></span><span class="obs-offer"><?= money(offer_price($o['price_min'])) ?><span class="muted"> / <?= e($o['unit']) ?></span></span><span class="obs-tag"><?= e(tb(n(observer_discount()) . '% ছাড়', n(observer_discount()) . '% off')) ?></span>
      <form method="post" action="<?= e(url('cart')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="item"><input type="hidden" name="id" value="<?= (int)$o['item_id'] ?>"><input type="hidden" name="market" value="<?= $offerMid ?>"><button type="submit" class="obs-buy"><?= e(tb('কিনুন', 'Buy')) ?></button></form></div></article>
  <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <form class="search-box mp-search" role="search" method="get" action="<?= e(url('marketplace')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="marketplace"><?php endif; ?>
    <input name="q" value="<?= e($qtext) ?>" placeholder="<?= e(tb('দোকান বা পণ্যের নাম খুঁজুন — যেমন রহিম স্টোর, চাল, আলু…', 'Search shop or product name — e.g. Rahim Store, rice, potato…')) ?>" aria-label="<?= e(tb('দোকান বা পণ্যের নাম খুঁজুন', 'Search shop or product name')) ?>" type="text">
    <span class="mp-voice"><button type="button" class="search-icon-btn" aria-label="<?= e(tb('ভয়েস দিয়ে খুঁজুন', 'Search by voice')) ?>" data-voice>🎙️</button></span>
    <a href="<?= e(url('report')) ?>" class="search-icon-btn" aria-label="<?= e(tb('ছবি দিয়ে খুঁজুন', 'Search by photo')) ?>">📷</a>
  </form>
  <div class="market-chips" role="group" aria-label="<?= e(tb('বাজার অনুযায়ী', 'Filter by market')) ?>">
    <a class="market-chip<?= $fm ? '' : ' active' ?>" href="<?= e(url('marketplace', array_filter(['kind' => $kind, 'q' => $qtext]))) ?>"><?= e(tb('সব বাজার', 'All markets')) ?></a>
    <?php foreach (markets() as $m): ?><a class="market-chip<?= $fm === (int)$m['id'] ? ' active' : '' ?>" href="<?= e(url('marketplace', array_filter(['m' => $m['id'], 'kind' => $kind, 'q' => $qtext]))) ?>"><?= e(L($m, 'name')) ?></a><?php endforeach; ?>
  </div>
  <div class="market-chips" role="group" aria-label="<?= e(tb('দোকানের ধরন', 'Filter by shop type')) ?>">
    <?php foreach ($klabels as $k => $lab): ?><a class="market-chip<?= $kind === $k ? ' active' : '' ?>" href="<?= e(url('marketplace', array_filter(['m' => $fm, 'kind' => $k, 'q' => $qtext]))) ?>"><?= e(tb($lab[0], $lab[1]) . ' (' . n($counts[$k]) . ')') ?></a><?php endforeach; ?>
  </div>
  <div class="card mp-group-card"><button type="button" class="mp-group-head" aria-expanded="false" data-toggle-next><span>👥 <strong><?= e(tb('দলে কেনা', 'Group buy')) ?></strong> <span class="muted">— <?= e(tb('একসাথে বেশি কিনুন', 'Buy more together')) ?></span></span><span aria-hidden="true">▾</span></button>
    <div hidden><p class="muted"><?= e(tb('প্রতিবেশীরা মিলে একসাথে অর্ডার দিলে পাইকারি দামে পাওয়া যায় — "কিনে দিন" পেজে তালিকা দিয়ে নোটে "দলে কেনা" লিখুন।', 'Neighbours ordering together can get wholesale prices — give the list on the Buy For Me page and write "group buy" in the note.')) ?></p><a href="<?= e(url('buy')) ?>"><?= e(tb('কিনে দিন →', 'Buy For Me →')) ?></a></div></div>
  <?php if (!$shops): echo empty_box('এখনো কোনো দোকান যুক্ত হয়নি।', 'No shop listed yet.', 'দোকান আর পণ্য যুক্ত হলে এখানে দেখাবে।', 'Shops will appear here once they list their shops and products.'); else: ?>
  <div class="shop-list">
  <?php foreach ($shops as $s): ?>
    <a class="card shop-card" href="<?= e(url('shop', ['id' => $s['id']])) ?>" style="display:flex;gap:12px;align-items:center;text-decoration:none;color:inherit">
      <img src="<?= e(asset($s['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt="" style="width:64px;height:64px;border-radius:12px;object-fit:cover">
      <span style="flex:1"><strong><?= e($s['name']) ?></strong><br><span class="muted"><?= e($klabels[$s['kind']][LANG === 'bn' ? 0 : 1] ?? '') ?> · <?= e(tb($s['m_bn'] ?? '', $s['m_en'] ?? '')) ?> · <?= e(tb(n($s['pc']) . 'টি পণ্য', n($s['pc']) . ' products')) ?></span></span><span aria-hidden="true">›</span>
    </a>
  <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php render_footer();
