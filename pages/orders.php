<?php
/** My orders + single order detail (timeline, payment, complaint, chat). */
require_once ROOT . '/includes/orders_lib.php';

if (is_post() && user()) {
    csrf_check();
    $o = row('SELECT * FROM orders WHERE code = ? AND user_id = ?', [(string)input('code'), uid()]);
    if ($o) {
        $act = input('act');
        if ($act === 'trx') { q('UPDATE orders SET trx_id = ? WHERE id = ?', [mb_substr((string)input('trx'), 0, 60), $o['id']]); add_order_event((int)$o['id'], $o['status'], tb('লেনদেন নম্বর জমা হয়েছে', 'Transaction number submitted')); flash(tb('লেনদেন নম্বর জমা হয়েছে।', 'Transaction number submitted.')); }
        if ($act === 'cancel' && $o['status'] === 'placed') { add_order_event((int)$o['id'], 'cancelled', tb('গ্রাহক বাতিল করেছেন', 'Cancelled by customer')); flash(tb('অর্ডার বাতিল হয়েছে।', 'Order cancelled.')); }
        if ($act === 'problem') { q('INSERT INTO tickets (user_id, category, order_code, message) VALUES (?,?,?,?)', [uid(), 'order', $o['code'], (string)input('message')]); flash(tb('অভিযোগ পাঠানো হয়েছে — অ্যাডমিন ২ দিনের মধ্যে জবাব দেবে।', 'Complaint sent — the admin will reply within 2 days.')); }
    }
    redirect(url('orders', ['code' => input('code')]));
}

render_header(tb('আমার অর্ডার', 'My Orders'));
$code = (string)input('code');
?>
<div>
  <h1><?= e(tb('আমার অর্ডার', 'My Orders')) ?></h1>
  <?php if (!user()): ?><p class="notice"><?= e(tb('অর্ডার দেখতে লগইন করুন —', 'Sign in to see orders —')) ?> <a href="<?= e(url('auth', ['next' => url('orders')])) ?>"><?= e(tb('লগইন', 'Sign in')) ?></a>.</p>
  <?php else:
    if ($code !== '' && ($o = row('SELECT * FROM orders WHERE code = ? AND user_id = ?', [$code, uid()]))) { echo '<p><a class="link-button" href="' . e(url('orders')) . '">' . e(tb('← সব অর্ডার', '← All orders')) . '</a></p>'; render_order_detail($o); }
    else {
      $list = rows('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 100', [uid()]);
      if (!$list) echo empty_box('এখনো কোনো অর্ডার নেই।', 'No orders yet.', 'হোম পেজ থেকে কেনাকাটা শুরু করুন।', 'Start shopping from the home page.');
      foreach ($list as $o): ?>
        <a class="order-row" href="<?= e(url('orders', ['code' => $o['code']])) ?>" style="display:block;text-decoration:none;color:inherit">
          <div class="orh"><strong><?= e($o['code']) ?></strong><span class="status-pill <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></div>
          <span class="muted"><?= e(kind_label($o['kind'])) ?> · <?= e(bn_digits(date('d M Y', strtotime($o['created_at'])))) ?><?= (float)$o['total'] ? ' · ' . money($o['total']) : '' ?></span>
        </a>
      <?php endforeach;
    }
  endif; ?>
  <?php $tiers = rows('SELECT * FROM delivery_tiers WHERE active=1 ORDER BY min_spend'); if ($tiers): ?>
  <section class="card"><h2>🚚 <?= e(tb('ডেলিভারি ভাউচার', 'Delivery vouchers')) ?></h2><p class="muted"><?= e(tb('পণ্যের মোট দাম অনুযায়ী সেরা ভাউচার নিজে থেকেই বসবে।', 'The best voucher for your product total is applied by itself.')) ?></p>
    <ul><?php foreach ($tiers as $t): ?><li><?= e(tb(money($t['min_spend']) . '+ → ' . money($t['discount']) . ' ছাড়', money($t['min_spend']) . '+ → ' . money($t['discount']) . ' off')) ?></li><?php endforeach; ?></ul></section>
  <?php endif; ?>
</div>
<?php render_footer();
