<?php
/** Cart + checkout for shop products and observer-priced bazar items. */
function cart_lines(): array {
    $out = [];
    foreach (cart() as $key => $qty) {
        $parts = explode(':', $key);
        if ($parts[0] === 'p') {
            $p = row("SELECT p.*, s.name AS shop_name FROM products p LEFT JOIN shops s ON s.id = p.shop_id WHERE p.id = ? AND p.status = 'approved'", [(int)$parts[1]]);
            if (!$p) continue;
            $out[$key] = ['key' => $key, 'name' => L($p, 'name'), 'unit' => $p['unit'], 'price' => (float)$p['price'], 'qty' => $qty, 'photo' => $p['photo'], 'shop_id' => $p['shop_id'], 'demo' => (int)$p['is_demo'], 'note' => $p['shop_name'] ?: $p['demo_shop'], 'cat' => $p['category_id']];
        } else {
            $i = row('SELECT * FROM items WHERE id = ?', [(int)$parts[1]]);
            if (!$i) continue;
            $mid = (int)($parts[2] ?? 0);
            $r = row("SELECT * FROM price_reports WHERE item_id = ? AND status='verified' ORDER BY (market_id = ?) DESC, reported_on DESC, id DESC LIMIT 1", [$i['id'], $mid]);
            $base = $r ? (float)$r['price_min'] : (float)($i['probable_price'] ?: $i['gov_min']);
            $out[$key] = ['key' => $key, 'name' => L($i, 'name'), 'unit' => $i['unit'], 'price' => $r ? offer_price($base) : $base, 'qty' => $qty, 'photo' => $i['photo'], 'shop_id' => null, 'demo' => 0, 'note' => L(market($mid), 'name'), 'market' => $mid, 'cat' => $i['category_id'], 'estimate' => !$r];
        }
    }
    return $out;
}
function cart_totals(array $lines, string $code = ''): array {
    $sub = 0; foreach ($lines as $l) $sub += $l['price'] * $l['qty'];
    $fee = (float)setting('delivery_fee', '60');
    $tier = row('SELECT * FROM delivery_tiers WHERE active = 1 AND min_spend <= ? ORDER BY min_spend DESC LIMIT 1', [$sub]);
    $tierOff = $tier ? min($fee, (float)$tier['discount']) : 0;
    $coupon = null; $cOff = 0;
    if ($code !== '') {
        $coupon = row('SELECT * FROM coupons WHERE code = ? AND active = 1 AND coming_soon = 0 AND (valid_until IS NULL OR valid_until >= CURDATE()) AND min_spend <= ?', [strtoupper($code), $sub]);
        if ($coupon) $cOff = min($sub, (float)$coupon['value']);
    }
    return ['sub' => $sub, 'fee' => $fee, 'tierOff' => $tierOff, 'coupon' => $coupon, 'cOff' => $cOff, 'total' => max(0, $sub + $fee - $tierOff - $cOff)];
}

if (is_post()) {
    csrf_check();
    $act = input('act');
    $cart = cart();
    if ($act === 'add') {
        $key = input('type') === 'item' ? 'i:' . (int)input('id') . ':' . (int)input('market') : 'p:' . (int)input('id');
        $cart[$key] = ($cart[$key] ?? 0) + max(1, (float)input('qty', 1));
        $_SESSION['cart'] = $cart;
        flash(tb('কার্টে যোগ হয়েছে।', 'Added to cart.'));
        redirect(input('stay') ? ($_SERVER['HTTP_REFERER'] ?? url('cart')) : url('cart'));
    }
    if ($act === 'qty') {
        $k = (string)input('key'); $v = (float)input('qty');
        if ($v <= 0) unset($cart[$k]); elseif (isset($cart[$k])) $cart[$k] = min(999, $v);
        $_SESSION['cart'] = $cart; redirect(url('cart'));
    }
    if ($act === 'clear') { $_SESSION['cart'] = []; redirect(url('cart')); }
    if ($act === 'checkout') {
        require_login();
        $lines = cart_lines();
        if (!$lines) redirect(url('cart'));
        $t = cart_totals($lines, (string)input('coupon'));
        $pay = in_array(input('pay'), ['cod', 'bkash', 'rocket', 'upay'], true) ? input('pay') : 'cod';
        $addr = trim((string)input('address')); $phone = trim((string)input('phone'));
        if ($addr === '' || $phone === '') { flash(tb('ঠিকানা আর মোবাইল দিন।', 'Enter the address and mobile.'), 'err'); redirect(url('cart')); }
        $shopIds = array_unique(array_filter(array_column($lines, 'shop_id')));
        $code = order_code('B360');
        q('INSERT INTO orders (code, user_id, kind, status, shop_id, market_id, items_json, subtotal, delivery_fee, discount, total, coupon_code, payment_method, trx_id, name, phone, address, note, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
          [$code, uid(), 'shop', 'placed', count($shopIds) === 1 ? reset($shopIds) : null, current_market_id(), json_encode(array_values($lines), JSON_UNESCAPED_UNICODE),
           $t['sub'], $t['fee'], $t['tierOff'] + $t['cOff'], $t['total'], $t['coupon']['code'] ?? '', $pay, (string)input('trx'), user()['name'], $phone, $addr, (string)input('note'), (string)random_int(1000, 9999)]);
        $oid = (int)db()->lastInsertId();
        add_order_event($oid, 'placed');
        q('UPDATE users SET phone = IF(phone="", ?, phone), address = IF(address="", ?, address) WHERE id = ?', [$phone, $addr, uid()]);
        foreach ($shopIds as $sid) { $owner = val('SELECT owner_id FROM shops WHERE id = ?', [$sid]); if ($owner) notify((int)$owner, tb('নতুন অর্ডার ' . $code, 'New order ' . $code), '', 'merchant'); }
        notify(uid(), tb('অর্ডার হয়েছে: ' . $code, 'Order placed: ' . $code), tb('অবস্থা অর্ডার পেজে দেখুন।', 'See the status on the Orders page.'), 'orders');
        $_SESSION['cart'] = [];
        flash(tb('অর্ডার হয়েছে! অর্ডার আইডি: ', 'Order placed! Order ID: ') . $code);
        redirect(url('orders', ['code' => $code]));
    }
}

render_header(tb('কার্ট', 'Cart'));
$lines = cart_lines();
$t = cart_totals($lines, (string)input('coupon'));
$u = user();
?>
<div>
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← কেনাকাটা চালিয়ে যান', '← Continue shopping')) ?></a></p>
  <h1>🛒 <?= e(tb('আপনার কার্ট', 'Your cart')) ?></h1>
  <?php if (!$lines): echo empty_box('কার্ট খালি', 'Your cart is empty', 'হোম পেজ বা দামের পাতা থেকে পণ্য যোগ করুন।', 'Add products from the home page or the prices page.'); else: ?>
  <section class="card">
    <?php foreach ($lines as $l): ?>
    <div class="cart-line">
      <img src="<?= e(asset($l['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt="" loading="lazy">
      <div class="grow"><strong><?= e($l['name']) ?></strong><?php if ($l['demo']): ?> <span class="demo-badge">DEMO</span><?php endif; ?><br><span class="muted"><?= money($l['price']) ?> / <?= e($l['unit']) ?><?= !empty($l['estimate']) ? ' · ' . e(tb('আনুমানিক', 'estimate')) : '' ?> · <?= e($l['note']) ?></span></div>
      <form method="post" class="qty-form"><?= csrf_field() ?><input type="hidden" name="act" value="qty"><input type="hidden" name="key" value="<?= e($l['key']) ?>"><input type="number" name="qty" value="<?= e($l['qty']) ?>" min="0" step="0.5" onchange="this.form.submit()"><button type="submit" title="Update">↻</button></form>
      <strong><?= money($l['price'] * $l['qty']) ?></strong>
    </div>
    <?php endforeach; ?>
    <form method="post" style="margin-top:8px"><?= csrf_field() ?><input type="hidden" name="act" value="clear"><button type="submit" class="link-button"><?= e(tb('কার্ট খালি করুন', 'Empty the cart')) ?></button></form>
  </section>
  <?php if (array_sum(array_column($lines, 'demo'))): ?><p class="notice"><?= e(tb('ডেমো পণ্য উদাহরণ মাত্র — অর্ডার দিলে পার্টনার আসল দাম জানাবেন।', 'Demo products are examples only — if you order, a partner will tell you the real price.')) ?></p><?php endif; ?>
  <section class="card">
    <h2><?= e(tb('বিল', 'Bill')) ?></h2>
    <form method="get" style="display:flex;gap:8px;align-items:flex-end"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="cart"><?php endif; ?><label style="flex:1"><?= e(tb('কুপন কোড', 'Coupon code')) ?><input name="coupon" value="<?= e(input('coupon')) ?>" placeholder="COUPON-1"></label><button type="submit"><?= e(tb('প্রয়োগ', 'Apply')) ?></button></form>
    <?php if (input('coupon') !== '' && !$t['coupon']): ?><p class="error"><?= e(tb('কুপনটি সক্রিয় নয়।', 'This coupon is not active.')) ?></p><?php endif; ?>
    <table class="simple">
      <tr><td><?= e(tb('পণ্যের দাম', 'Item price')) ?></td><td><?= money($t['sub']) ?></td></tr>
      <tr><td><?= e(tb('ডেলিভারি চার্জ', 'Delivery charge')) ?></td><td><?= money($t['fee']) ?></td></tr>
      <?php if ($t['tierOff']): ?><tr><td><?= e(tb('ডেলিভারি ভাউচার', 'Delivery voucher')) ?></td><td>−<?= money($t['tierOff']) ?></td></tr><?php endif; ?>
      <?php if ($t['cOff']): ?><tr><td><?= e(tb('কুপন', 'Coupon')) ?> (<?= e($t['coupon']['code']) ?>)</td><td>−<?= money($t['cOff']) ?></td></tr><?php endif; ?>
      <tr><td><?= e(tb('গেটওয়ে চার্জ', 'Gateway charge')) ?></td><td class="muted"><?= e(tb('শিগগিরই', 'coming soon')) ?></td></tr>
      <tr><th><?= e(tb('মোট', 'Total')) ?></th><th><?= money($t['total']) ?></th></tr>
    </table>
  </section>
  <section class="card">
    <h2><?= e(tb('ডেলিভারি ও পেমেন্ট', 'Delivery & payment')) ?></h2>
    <?php if (!$u): echo sign_in_notice('অর্ডার দিতে লগইন করুন —', 'Sign in to order —'); else: ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="checkout"><input type="hidden" name="coupon" value="<?= e(input('coupon')) ?>">
      <label><?= e(tb('ডেলিভারির ঠিকানা', 'Delivery address')) ?><input name="address" required value="<?= e($u['address']) ?>"></label>
      <label><?= e(tb('মোবাইল', 'Mobile')) ?><input name="phone" type="tel" required placeholder="01XXXXXXXXX" value="<?= e($u['phone']) ?>"></label>
      <label><?= e(tb('নোট (ঐচ্ছিক)', 'Note (optional)')) ?><input name="note"></label>
      <fieldset><legend><?= e(tb('পেমেন্ট পদ্ধতি', 'Payment method')) ?></legend>
        <label class="radio"><input type="radio" name="pay" value="cod" checked><?= e(tb('ক্যাশ অন ডেলিভারি (COD)', 'Cash on Delivery (COD)')) ?></label>
        <?php foreach (['bkash' => 'bKash', 'rocket' => 'Rocket', 'upay' => 'Upay'] as $k => $lab): ?><label class="radio"><input type="radio" name="pay" value="<?= $k ?>"><?= e($lab) ?><?= setting($k . '_number') ? ' — ' . e(setting($k . '_number')) : '' ?></label><?php endforeach; ?>
      </fieldset>
      <label><?= e(tb('লেনদেন নম্বর (bKash/Rocket/Upay হলে)', 'Transaction number (for bKash/Rocket/Upay)')) ?><input name="trx"></label>
      <button type="submit"><?= e(tb('অর্ডার দিন →', 'Place order →')) ?></button>
    </form>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</div>
<?php render_footer();
