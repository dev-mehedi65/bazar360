<?php
$live = rows("SELECT * FROM coupons WHERE active = 1 AND coming_soon = 0 AND (valid_until IS NULL OR valid_until >= CURDATE()) ORDER BY sort, id");
$soon = rows("SELECT * FROM coupons WHERE active = 1 AND coming_soon = 1 ORDER BY sort, id");
$tiers = rows('SELECT * FROM delivery_tiers WHERE active = 1 ORDER BY min_spend');
if (is_post()) {
    csrf_check(); require_login();
    $keys = input('act') === 'collect_all' ? array_merge(array_column($live, 'code'), array_map(fn($t) => 'tier-' . (int)$t['min_spend'], $tiers)) : [(string)input('key')];
    foreach ($keys as $k) if ($k !== '') q('INSERT IGNORE INTO user_coupons (user_id, coupon_key) VALUES (?, ?)', [uid(), $k]);
    flash(tb('সংগ্রহ হয়েছে ✓', 'Collected ✓'));
    back(url('coupons'));
}
$mine = user() ? array_column(rows('SELECT coupon_key FROM user_coupons WHERE user_id = ?', [uid()]), 'coupon_key') : [];
$endDate = $live ? max(array_map(fn($c) => $c['valid_until'] ?? date('Y-m-d'), $live)) : date('Y-m-d', strtotime('+7 days'));
$jfy = rows("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id=p.shop_id WHERE p.status='approved' ORDER BY p.is_demo, p.featured DESC, p.sort LIMIT 6");
$offers = rows("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id=p.shop_id WHERE p.status='approved' AND p.is_offer = 1 ORDER BY p.id DESC LIMIT 12");
render_header(tb('কুপন ও ভাউচার', 'Coupons & Vouchers'));
$collectBtn = function (string $key) use ($mine) {
    $has = in_array($key, $mine, true);
    return '<form method="post" class="inline-form">' . csrf_field() . '<input type="hidden" name="act" value="collect"><input type="hidden" name="key" value="' . e($key) . '"><button type="submit" class="coupon-claim"' . ($has ? ' disabled' : '') . '>' . e($has ? tb('✓ সংগৃহীত', '✓ Collected') : tb('সংগ্রহ করুন', 'Collect')) . '</button></form>';
};
?>
<div>
  <div class="voucher-page-head"><strong><?= e(tb('কুপন ও ভাউচার', 'Coupons & Vouchers')) ?></strong><span class="voucher-trust"><?= e(tb('কম দাম  •  ডেলিভারি ভাউচার  •  নিরাপদ পেমেন্ট', 'Low prices  •  Delivery vouchers  •  Safe payment')) ?></span><span class="voucher-countdown" data-countdown="<?= e($endDate) ?>T23:59:59+06:00" data-tpl="<?= e(tb('শেষ হতে বাকি {t}', 'Ends in {t}')) ?>"></span></div>
  <div class="section-head"><h2 class="section-title"><?= e(tb('🎟️ কুপন — এখন চালু', '🎟️ Coupons — live now')) ?></h2><span class="strip-badge offer"><?= e(tb(n(count($live)) . 'টি কুপন চালু', n(count($live)) . ' live coupons')) ?></span></div>
  <div class="voucher-list">
  <?php foreach ($live as $c): ?>
    <article class="voucher-card"><div class="voucher-value"><span class="voucher-value-big"><?= e(tb(money($c['value']) . ' ছাড়', money($c['value']) . ' off')) ?></span><span class="voucher-value-name"><?= e(L($c, 'name')) ?></span></div>
      <div class="voucher-info"><span class="voucher-terms"><?= e(L($c, 'terms')) ?></span><span class="muted"><?= e((float)$c['min_spend'] ? tb('ন্যূনতম ' . money($c['min_spend']), 'Minimum spend ' . money($c['min_spend'])) : tb('ন্যূনতম কেনাকাটা নেই', 'No minimum spend')) ?></span><span class="muted"><?= e($c['valid_until'] ? tb('মেয়াদ ' . bn_digits($c['valid_until']) . ' পর্যন্ত', 'Valid until ' . $c['valid_until']) : '') ?></span><span class="muted"><?= e(tb('কোড', 'Code')) ?>: <strong><?= e($c['code']) ?></strong></span></div>
      <a class="voucher-use-now" href="<?= e(url('cart', ['coupon' => $c['code']])) ?>" style="text-decoration:none"><?= e(tb('এখনই ব্যবহার করুন', 'Use now')) ?></a></article>
  <?php endforeach; ?>
  </div>
  <?php if (!$live) echo empty_box('এখন কোনো কুপন চালু নেই', 'No coupons are live right now'); ?>
  <div class="voucher-combo"><div class="voucher-combo-text"><strong><?= e(tb('কুপন + ডেলিভারি ভাউচার = আরও সাশ্রয়', 'Coupons + delivery vouchers = more savings')) ?></strong><span><?= e(tb('দুটো একসাথে ব্যবহার করুন — অর্ডারের মোট দামে আর ডেলিভারি চার্জে দুই জায়গাতেই সাশ্রয়।', 'Use both together — save on the order total and on the delivery charge.')) ?></span></div><a class="voucher-combo-btn" href="#voucher-tiers" style="text-decoration:none"><?= e(tb('ভাউচার দেখুন', 'See vouchers')) ?></a></div>
  <section aria-label="<?= e(tb('কুপন', 'Coupons')) ?>">
    <div class="section-head"><h2 class="section-title"><?= e(tb('কুপন', 'Coupons')) ?></h2><span class="strip-badge offer"><?= e(tb(n(count($tiers)) . 'টি ভাউচার চালু', n(count($tiers)) . ' active vouchers')) ?></span></div>
    <h3 id="voucher-tiers"><?= e(tb('🚚 ডেলিভারি ভাউচার — এখন চালু', '🚚 Delivery vouchers — live now')) ?></h3>
    <p class="muted"><?= e(tb('পণ্যের মোট দাম নিচের পরিমাণে পৌঁছালে ডেলিভারি চার্জে ছাড় পাবেন।', 'When the product total reaches the amount below, you get a discount off the delivery charge.')) ?></p>
    <details class="coupon-rules"><summary><?= e(tb('নিয়ম দেখুন', 'See the rules')) ?></summary><p class="muted"><?= e(tb('কিছু সংগ্রহ করতে হবে না — অর্ডারে নিজে থেকেই সেরা ধাপটি বসবে। ছাড় কখনো ডেলিভারি চার্জের বেশি হবে না।', 'Nothing to collect — the best tier is applied on your order by default. The discount never exceeds the delivery charge.')) ?></p></details>
    <div class="coupon-grid">
    <?php foreach ($tiers as $k => $t): ?>
      <article class="coupon-card tier-<?= $k % 4 ?>"><div class="coupon-top"><strong><?= e(tb('ডেলিভারি ভাউচার', 'Delivery voucher')) ?></strong><span class="strip-badge offer"><?= e(tb('চালু আছে', 'Live now')) ?></span></div><span class="coupon-amount"><?= e(tb(money($t['discount']) . ' ছাড়', money($t['discount']) . ' off')) ?></span><span class="coupon-cond"><?= e(tb('পণ্যের মোট দাম ' . money($t['min_spend']) . ' বা তার বেশি হলে', 'When the product total is ' . money($t['min_spend']) . ' or more')) ?></span><a class="coupon-claim coupon-claim-link link-button" href="<?= e(url('cart')) ?>"><?= e(tb('অর্ডারে ব্যবহার করুন ›', 'Use on an order ›')) ?></a><?= $collectBtn('tier-' . (int)$t['min_spend']) ?></article>
    <?php endforeach; ?>
    </div>
    <?php if ($soon): ?>
    <h3><?= e(tb('আসছে এমন কুপন', 'Coupons coming soon')) ?></h3><p class="muted"><?= e(tb('এটি ডেমো নকশা — চালু হলেই দেওয়া হবে।', 'This is a demo design — it will be given once it is live.')) ?></p>
    <div class="coupon-grid"><?php foreach ($soon as $c): ?>
      <article class="coupon-card"><div class="coupon-top"><strong><?= e(L($c, 'name')) ?></strong><span><span class="demo-badge">DEMO</span> <span class="soon-badge"><?= e(tb('শিগগিরই', 'Coming soon')) ?></span></span></div><span class="coupon-amount"><?= (float)$c['value'] ? e(tb(money($c['value']) . ' ছাড়', money($c['value']) . ' off')) : e(tb('ডেলিভারি ফ্রি', 'Free delivery')) ?></span><span class="coupon-cond"><?= e(L($c, 'terms')) ?></span><div class="coupon-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"><span style="width:0%"></span></div><button type="button" class="coupon-claim" disabled><?= e(tb('সংগ্রহ করুন', 'Collect')) ?></button></article>
    <?php endforeach; ?></div>
    <?php endif; ?>
  </section>
  <div class="section-head"><h2 class="section-title"><?= e(tb('শুধু আপনার জন্য', 'Just for you')) ?></h2></div>
  <?php if ($jfy && (int)$jfy[0]['is_demo'] === 1): ?><p class="muted"><?= e(tb('ডেমো নমুনা — আসল পণ্য নয়, দাম শুধু উদাহরণ।', 'Demo samples — not real products, prices are examples only.')) ?></p><?php endif; ?>
  <div class="voucher-jfy-grid">
  <?php foreach ($jfy as $p): ?>
    <article class="voucher-jfy-card"><div class="voucher-jfy-photo"><img class="sh-demo-photo" alt="<?= e(L($p, 'name')) ?>" loading="lazy" src="<?= e(asset($p['photo'] ?: 'images/cat-essentials.jpg')) ?>"><?php if ($p['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?></div><strong class="voucher-jfy-name"><?= e(L($p, 'name')) ?></strong><span class="voucher-jfy-price"><?= money($p['price']) ?> / <?= e(LANG === 'bn' ? $p['unit'] : $p['unit_en']) ?></span><a class="voucher-jfy-buy" href="<?= e(url('product', ['id' => $p['id']])) ?>" style="text-decoration:none;text-align:center"><?= e(tb('কিনুন', 'Buy')) ?></a></article>
  <?php endforeach; ?>
  </div>
  <section id="flash-sale" aria-label="<?= e(tb('অফার ও ছাড়', 'Offers & Discounts')) ?>"><div class="section-head"><h2 class="section-title"><?= e(tb('অফার ও ছাড়', 'Offers & Discounts')) ?></h2></div>
    <?php if ($offers): ?><div class="prod-grid"><?php foreach ($offers as $p) echo pcard($p); ?></div><?php else: ?><p class="muted"><?= e(tb('এখনো কোনো অফার নেই — দোকান অফার যোগ করলে এখানে দেখাবে।', 'No offers yet — when a shop adds an offer, it will appear here.')) ?></p><?php endif; ?>
  </section>
</div>
<?php render_footer();
