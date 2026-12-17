<?php
$s = row("SELECT s.*, m.name_bn AS m_bn, m.name_en AS m_en FROM shops s LEFT JOIN markets m ON m.id = s.market_id WHERE s.id = ? AND s.status = 'approved'", [(int)input('id')]);
if (!$s) { http_response_code(404); render_header('404'); echo empty_box('দোকান পাওয়া যায়নি', 'Shop not found'); render_footer(); exit; }
$products = rows("SELECT p.*, ? AS shop_name FROM products p WHERE p.shop_id = ? AND p.status = 'approved' ORDER BY p.sort, p.id DESC", [$s['name'], $s['id']]);
render_header($s['name']);
?>
<div>
  <p><a class="link-button" href="<?= e(url('marketplace')) ?>"><?= e(tb('← মার্কেটপ্লেস', '← Marketplace')) ?></a></p>
  <?php if ($s['photo']): ?><img src="<?= e(asset($s['photo'])) ?>" alt="" style="width:100%;max-height:220px;object-fit:cover;border-radius:14px"><?php endif; ?>
  <h1><?= e($s['name']) ?></h1>
  <p class="muted">📍 <?= e(tb($s['m_bn'] ?? '', $s['m_en'] ?? '')) ?><?= $s['address'] ? ' · ' . e($s['address']) : '' ?></p>
  <?php if ($s['description']): ?><p><?= nl2br(e($s['description'])) ?></p><?php endif; ?>
  <p><a href="<?= e(url('chat', ['t' => 'shop-' . $s['id']])) ?>"><button type="button">💬 <?= e(tb('দোকানের সাথে চ্যাট', 'Chat with the shop')) ?></button></a></p>
  <?php if ($products): ?><div class="prod-grid"><?php foreach ($products as $p) echo pcard($p); ?></div>
  <?php else: echo empty_box('এই দোকানে এখনো পণ্য নেই', 'No products in this shop yet'); endif; ?>
</div>
<?php render_footer();
