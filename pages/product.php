<?php
$p = row("SELECT p.*, s.name AS shop_name, s.id AS sid, c.name_bn AS c_bn, c.name_en AS c_en FROM products p LEFT JOIN shops s ON s.id = p.shop_id LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.status = 'approved'", [(int)input('id')]);
if (!$p) { http_response_code(404); render_header('404'); echo empty_box('পণ্য পাওয়া যায়নি', 'Product not found'); render_footer(); exit; }
$related = rows("SELECT * FROM products WHERE category_id = ? AND id <> ? AND status='approved' ORDER BY is_demo, RAND() LIMIT 8", [$p['category_id'], $p['id']]);
render_header(L($p, 'name'));
?>
<div>
  <p><a class="link-button" href="javascript:history.back()"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <section class="card">
    <div style="position:relative"><?php if ($p['is_demo']): ?><span class="demo-badge" style="position:absolute;top:8px;left:8px">DEMO</span><?php endif; ?>
      <img src="<?= e(asset($p['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt="<?= e(L($p, 'name')) ?>" style="width:100%;max-height:340px;object-fit:contain;border-radius:12px;background:var(--bg)"></div>
    <h1><?= e(L($p, 'name')) ?></h1>
    <p class="pcard-price" style="font-size:1.5rem"><span class="price-main"><?= money($p['price']) ?><span class="muted"> / <?= e($p['unit']) ?></span></span><?php if ($p['old_price'] && $p['old_price'] > $p['price']): ?> <s class="pcard-was"><?= money($p['old_price']) ?></s><?php endif; ?></p>
    <p class="muted">🏪 <?php if ($p['sid']): ?><a href="<?= e(url('shop', ['id' => $p['sid']])) ?>"><?= e($p['shop_name']) ?></a><?php else: ?><?= e($p['demo_shop']) ?><?php endif; ?> · <?= e(tb($p['c_bn'] ?? '', $p['c_en'] ?? '')) ?></p>
    <?php if ($p['stock'] !== null): ?><p><?= (int)$p['stock'] > 0 ? e(tb('স্টকে আছে: ' . n($p['stock']), 'In stock: ' . n($p['stock']))) : '<strong style="color:var(--danger)">' . e(tb('স্টক নেই', 'Out of stock')) . '</strong>' ?></p><?php endif; ?>
    <?php if ($p['description']): ?><p><?= nl2br(e($p['description'])) ?></p><?php endif; ?>
    <?php if ($p['is_demo']): ?><p class="notice"><?= e(tb('ডেমো নমুনা — আসল পণ্য নয়, দাম শুধু উদাহরণ।', 'Demo sample — not a real product, the price is an example only.')) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('cart')) ?>" style="display:flex;gap:8px;align-items:flex-end"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="product"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
      <label style="width:110px"><?= e(tb('পরিমাণ', 'Quantity')) ?><input type="number" name="qty" value="1" min="1" step="1"></label>
      <button type="submit" style="flex:1"<?= ($p['stock'] !== null && (int)$p['stock'] <= 0) ? ' disabled' : '' ?>>🛒 <?= e(tb('কার্টে যোগ করুন', 'Add to cart')) ?></button>
      <button type="button" class="pcard-list" data-wish="<?= (int)$p['id'] ?>" title="<?= e(tb('তালিকায় যোগ করুন', 'Add to list')) ?>">＋</button>
    </form>
  </section>
  <?php if ($related): ?><section><div class="section-head"><h2 class="section-title"><?= e(tb('আরও দেখুন', 'More like this')) ?></h2></div><div class="prod-grid hrail"><?php foreach ($related as $r) echo pcard($r); ?></div></section><?php endif; ?>
</div>
<?php render_footer();
