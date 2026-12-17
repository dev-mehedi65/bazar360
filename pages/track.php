<?php
require_once ROOT . '/includes/orders_lib.php';
$code = strtoupper(trim((string)input('code')));
render_header(tb('ডেলিভারি ট্র্যাক', 'Track Delivery'));
?>
<div>
  <p><a class="link-button" href="javascript:history.back()"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <h1><?= e(tb('ডেলিভারি ট্র্যাক', 'Track Delivery')) ?></h1>
  <?php if (!user()): ?><p class="notice"><?= e(tb('ট্র্যাক করতে লগইন করুন —', 'Sign in to track —')) ?> <a href="<?= e(url('auth', ['next' => url('track')])) ?>"><?= e(tb('লগইন', 'Sign in')) ?></a>.</p>
  <?php else: ?>
  <section class="card"><form method="get" action="<?= e(url('track')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="track"><?php endif; ?>
    <label><?= e(tb('অর্ডার আইডি', 'Order ID')) ?><input name="code" value="<?= e($code) ?>" placeholder="B360-251125-0000" required></label><button type="submit"><?= e(tb('খুঁজুন', 'Search')) ?></button></form></section>
  <?php
    if ($code !== '') {
        $o = is_staff() ? row('SELECT * FROM orders WHERE code = ?', [$code]) : row('SELECT * FROM orders WHERE code = ? AND user_id = ?', [$code, uid()]);
        if ($o) render_order_detail($o, false); else echo empty_box('এই আইডিতে কোনো অর্ডার পাওয়া যায়নি', 'No order found with this ID');
    } else {
        $active = rows("SELECT * FROM orders WHERE user_id = ? AND status NOT IN ('delivered','cancelled','returned') ORDER BY id DESC LIMIT 10", [uid()]);
        if ($active) { echo '<h2>' . e(tb('চলমান অর্ডার', 'Active orders')) . '</h2>'; foreach ($active as $o) render_order_detail($o, false); }
    }
  endif; ?>
</div>
<?php render_footer();
