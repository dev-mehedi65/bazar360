<?php
$c = row('SELECT * FROM categories WHERE id = ? AND active = 1', [(int)input('c')]);
if (!$c) redirect(url());
render_header(L($c, 'name'));
?>
<div>
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <h1><?= e($c['icon'] . ' ' . L($c, 'name')) ?></h1>
<?php if ($c['kind'] === 'bazar'):
  $items = rows("SELECT i.*, (SELECT pr.price_min FROM price_reports pr WHERE pr.item_id=i.id AND pr.status='verified' ORDER BY pr.reported_on DESC, pr.id DESC LIMIT 1) AS obs FROM items i WHERE i.category_id = ? AND i.active = 1 ORDER BY i.sort", [$c['id']]); ?>
  <div class="price-cards">
  <?php foreach ($items as $i): ?>
    <article class="price-card"><img src="<?= e(asset($i['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt="" loading="lazy"><strong><?= e(L($i, 'name')) ?></strong>
      <div class="pc-price"><?= $i['obs'] !== null ? money($i['obs']) : ($i['gov_min'] !== null ? money($i['gov_min']) : '—') ?> <span class="muted" style="font-size:14px;font-weight:400">/ <?= e($i['unit']) ?></span></div>
      <form method="post" action="<?= e(url('cart')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="item"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input type="hidden" name="market" value="<?= current_market_id() ?>"><button type="submit"><?= e(tb('কিনুন', 'Buy')) ?></button></form></article>
  <?php endforeach; ?></div>
  <?php if (!$items) echo empty_box('এই ক্যাটাগরিতে এখনো পণ্য নেই', 'No products in this category yet'); ?>
<?php else:
  $prods = rows("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id = p.shop_id WHERE p.category_id = ? AND p.status = 'approved' ORDER BY p.is_demo, p.sort, p.id", [$c['id']]);
  if ($prods && (int)$prods[0]['is_demo'] === 1): ?><p class="demo-notice"><?= e(tb('ডেমো নমুনা — আসল পণ্য নয়, দাম শুধু উদাহরণ।', 'Demo samples — not real products, prices are examples only.')) ?></p><?php endif; ?>
  <div class="prod-grid"><?php foreach ($prods as $p) echo pcard($p); ?></div>
  <?php if (!$prods) echo empty_box('এই ক্যাটাগরিতে এখনো পণ্য নেই', 'No products in this category yet'); ?>
<?php endif; ?>
</div>
<?php render_footer();
