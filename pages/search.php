<?php
$qs = trim((string)input('q'));
$like = '%' . $qs . '%';
$items = $products = $shops = [];
if ($qs !== '') {
    $items = rows("SELECT i.*, (SELECT pr.price_min FROM price_reports pr WHERE pr.item_id=i.id AND pr.status='verified' ORDER BY pr.reported_on DESC, pr.id DESC LIMIT 1) AS obs FROM items i WHERE i.active=1 AND (i.name_bn LIKE ? OR i.name_en LIKE ?) ORDER BY i.sort LIMIT 30", [$like, $like]);
    $products = rows("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id = p.shop_id WHERE p.status='approved' AND (p.name_bn LIKE ? OR p.name_en LIKE ? OR p.description LIKE ?) ORDER BY p.is_demo, p.id DESC LIMIT 40", [$like, $like, $like]);
    $shops = rows("SELECT * FROM shops WHERE status='approved' AND name LIKE ? LIMIT 20", [$like]);
}
render_header(tb('খুঁজুন', 'Search'));
?>
<div>
  <form class="search-box" method="get" action="<?= e(url('search')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="search"><?php endif; ?>
    <input name="q" value="<?= e($qs) ?>" placeholder="<?= e(tb('পণ্য বা দোকান খুঁজুন…', 'Search products or shops…')) ?>" autofocus>
    <button type="button" class="search-icon-btn" data-voice>🎙️</button><button type="submit" class="search-go">🔍 <span class="search-go-text"><?= e(tb('খুঁজুন', 'Search')) ?></span></button></form>
  <?php if ($qs !== ''): ?>
    <h1><?= e(tb('"' . $qs . '" এর ফলাফল', 'Results for "' . $qs . '"')) ?></h1>
    <?php if ($items): ?><h2><?= e(tb('বাজারদর', 'Bazar prices')) ?></h2><div class="price-cards"><?php foreach ($items as $i): ?>
      <article class="price-card"><img src="<?= e(asset($i['photo'])) ?>" alt=""><strong><?= e(L($i, 'name')) ?></strong><div class="pc-price"><?= $i['obs'] !== null ? money($i['obs']) : ($i['gov_min'] !== null ? money($i['gov_min']) : '—') ?> <span class="muted" style="font-size:14px">/ <?= e($i['unit']) ?></span></div>
      <form method="post" action="<?= e(url('cart')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="item"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input type="hidden" name="market" value="<?= current_market_id() ?>"><button type="submit"><?= e(tb('কিনুন', 'Buy')) ?></button></form></article><?php endforeach; ?></div><?php endif; ?>
    <?php if ($shops): ?><h2><?= e(tb('দোকান', 'Shops')) ?></h2><ul><?php foreach ($shops as $s): ?><li><a href="<?= e(url('shop', ['id' => $s['id']])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($products): ?><h2><?= e(tb('পণ্য', 'Products')) ?></h2><div class="prod-grid"><?php foreach ($products as $p) echo pcard($p); ?></div><?php endif; ?>
    <?php if (!$items && !$shops && !$products): ?>
      <?= empty_box('কিছু পাওয়া যায়নি', 'Nothing found', 'অন্য নামে খুঁজুন, অথবা "কিনে দিন" দিয়ে যেকোনো পণ্য আনিয়ে নিন।', 'Try another name, or get any product with Buy For Me.') ?>
      <p><a href="<?= e(url('buy')) ?>"><button type="button">🛍️ <?= e(tb('কিনে দিন', 'Buy For Me')) ?></button></a></p>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php render_footer();
