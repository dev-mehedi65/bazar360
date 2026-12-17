<?php
$fm = (int)input('m');
$shops = rows("SELECT s.*, m.name_bn AS m_bn, m.name_en AS m_en FROM shops s LEFT JOIN markets m ON m.id = s.market_id WHERE s.status = 'approved'" . ($fm ? ' AND s.market_id = ' . $fm : '') . ' ORDER BY s.name');
render_header(tb('ক্রেতা–বিক্রেতা তালিকা', 'Buyer–Seller Directory'));
?>
<div>
  <h1><?= e(tb('ক্রেতা–বিক্রেতা তালিকা', 'Buyer–Seller Directory')) ?></h1>
  <p class="muted"><?= e(tb('নিবন্ধিত দোকানের তালিকা — "দোকান" মানে আসল দোকান। ক্রেতাদের ব্যক্তিগত তথ্য এখানে দেখানো হয় না।', 'List of registered shops — "Shop" means a real shop. Buyers\' personal information is not shown here.')) ?></p>
  <form method="get" action="<?= e(url('directory')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="directory"><?php endif; ?><label><?= e(tb('বাজার অনুযায়ী দেখুন', 'Filter by market')) ?><select name="m" onchange="this.form.submit()"><option value=""><?= e(tb('সব বাজার', 'All markets')) ?></option><?php foreach (markets() as $m): ?><option value="<?= (int)$m['id'] ?>"<?= $fm === (int)$m['id'] ? ' selected' : '' ?>><?= e(L($m, 'name')) ?></option><?php endforeach; ?></select></label></form>
  <?php if (!$shops) echo empty_box('এখনো কোনো দোকান তালিকাভুক্ত হয়নি।', 'No shops listed yet.', 'দোকান নিবন্ধন করলে এখানে দেখাবে।', 'Shops will appear here once shops register.'); ?>
  <?php foreach ($shops as $s): ?><a class="order-row" href="<?= e(url('shop', ['id' => $s['id']])) ?>" style="display:block;text-decoration:none;color:inherit"><div class="orh"><strong>🏪 <?= e($s['name']) ?></strong><span class="muted"><?= e(tb($s['m_bn'] ?? '', $s['m_en'] ?? '')) ?></span></div><?php if ($s['address']): ?><span class="muted"><?= e($s['address']) ?></span><?php endif; ?></a><?php endforeach; ?>
</div>
<?php render_footer();
