<?php
/** Merchant (seller) panel — shop profile, products with photos, orders, accounts. */
$u = user();
$tab = (string)input('tab', 'home');
$shops = $u ? rows('SELECT * FROM shops WHERE owner_id = ? ORDER BY id', [$u['id']]) : [];
$sid = (int)input('shop', $shops[0]['id'] ?? 0);
$shop = null; foreach ($shops as $s) if ((int)$s['id'] === $sid) $shop = $s;

if (is_post() && $u) {
    csrf_check();
    $act = input('act');
    if ($act === 'shop_save') {
        $photo = save_upload('photo', 'uploads/shops');
        $data = [mb_substr((string)input('name'), 0, 150), (int)input('market_id') ?: null, in_array(input('kind'), ['shop', 'farmer', 'restaurant', 'pharmacy'], true) ? input('kind') : 'shop', (string)input('phone'), (string)input('address'), (string)input('description')];
        if ($shop) {
            q('UPDATE shops SET name=?, market_id=?, kind=?, phone=?, address=?, description=?' . ($photo ? ', photo=' . db()->quote($photo) : '') . ' WHERE id = ? AND owner_id = ?', array_merge($data, [$shop['id'], uid()]));
        } else {
            $st = setting('shop_auto_approve', '0') === '1' ? 'approved' : 'pending';
            q('INSERT INTO shops (name, market_id, kind, phone, address, description, photo, owner_id, status) VALUES (?,?,?,?,?,?,?,?,?)', array_merge($data, [$photo, uid(), $st]));
            $sid = (int)db()->lastInsertId();
            if (!$u['is_merchant']) q('UPDATE users SET is_merchant = 1 WHERE id = ?', [uid()]);
        }
        flash(tb('দোকানের তথ্য সেভ হয়েছে।', 'Shop details saved.'));
        redirect(url('merchant', ['tab' => 'shop', 'shop' => $sid]));
    }
    if ($shop && $act === 'product_save') {
        $pid = (int)input('id');
        $photo = save_upload('photo', 'uploads/products');
        $vals = [(int)input('category_id') ?: null, mb_substr((string)input('name_bn'), 0, 190), mb_substr((string)input('name_en'), 0, 190), (string)input('description'), (string)input('unit') ?: 'টি', (string)input('unit_en') ?: 'pc',
                 (float)input('price'), input('old_price') !== '' ? (float)input('old_price') : null, input('stock') !== '' ? (int)input('stock') : null, input('is_offer') ? 1 : 0];
        if ($pid && row('SELECT id FROM products WHERE id = ? AND shop_id = ?', [$pid, $shop['id']])) {
            q('UPDATE products SET category_id=?, name_bn=?, name_en=?, description=?, unit=?, unit_en=?, price=?, old_price=?, stock=?, is_offer=?' . ($photo ? ', photo=' . db()->quote($photo) : '') . ' WHERE id = ?', array_merge($vals, [$pid]));
        } else {
            $st = setting('product_moderation', '0') === '1' ? 'pending' : 'approved';
            q('INSERT INTO products (category_id, name_bn, name_en, description, unit, unit_en, price, old_price, stock, is_offer, photo, shop_id, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)', array_merge($vals, [$photo, $shop['id'], $st]));
        }
        flash(tb('পণ্য সেভ হয়েছে।', 'Product saved.'));
        redirect(url('merchant', ['tab' => 'products', 'shop' => $shop['id']]));
    }
    if ($shop && $act === 'product_del') { q("UPDATE products SET status = 'hidden' WHERE id = ? AND shop_id = ?", [(int)input('id'), $shop['id']]); redirect(url('merchant', ['tab' => 'products', 'shop' => $shop['id']])); }
    if ($shop && $act === 'order_status') {
        $o = row('SELECT * FROM orders WHERE id = ? AND shop_id = ?', [(int)input('id'), $shop['id']]);
        $ns = (string)input('status');
        if ($o && isset(order_statuses()[$ns])) { add_order_event((int)$o['id'], $ns, tb('দোকান থেকে', 'From the shop')); if ($o['user_id']) notify((int)$o['user_id'], $o['code'] . ': ' . status_label($ns), '', 'orders?code=' . $o['code']); }
        redirect(url('merchant', ['tab' => 'orders', 'shop' => $shop['id']]));
    }
}
$cats = rows("SELECT * FROM categories WHERE active = 1 ORDER BY kind DESC, sort");
render_header(tb('মার্চেন্ট প্যানেল', 'Merchant panel'), ['css' => ['merchant.css']]);
$tabs = ['home' => ['📊', 'ড্যাশবোর্ড', 'Dashboard'], 'shop' => ['🏪', 'দোকান', 'Shop'], 'products' => ['📦', 'পণ্য', 'Products'], 'orders' => ['🧾', 'অর্ডার', 'Orders'], 'accounts' => ['💰', 'হিসাব', 'Accounts']];
?>
<div class="mp">
  <header class="mp-top"><div class="mp-top-in"><div class="mp-logo">BAZAR<b>360</b><small><?= e(tb('মার্চেন্ট প্যানেল · বিক্রেতার ড্যাশবোর্ড', 'Merchant panel · Seller dashboard')) ?></small></div>
    <a href="<?= e(url('merchant', ['lang' => LANG === 'bn' ? 'en' : 'bn'] + ($_GET['tab'] ?? null ? ['tab' => $tab] : []))) ?>" class="lang-toggle" style="color:#fff;text-decoration:none"><?= LANG === 'bn' ? 'English' : 'বাংলা' ?></a></div></header>
  <?php if ($u): ?>
  <nav class="mp-tabs"><div class="mp-tabs-in"><?php foreach ($tabs as $k => [$ic, $bn, $en]): ?><a class="mp-tab<?= $tab === $k ? ' on' : '' ?>" href="<?= e(url('merchant', ['tab' => $k, 'shop' => $sid])) ?>" style="text-decoration:none<?= $tab === $k ? ';background:var(--mp-green);color:#fff;border-color:var(--mp-green)' : '' ?>"><?= $ic ?> <?= e(tb($bn, $en)) ?></a><?php endforeach; ?><a class="mp-tab" href="<?= e(url('khata')) ?>" style="text-decoration:none">📒 <?= e(tb('বাকির খাতা', 'Ledger')) ?></a></div></nav>
  <?php endif; ?>
  <main class="mp-wrap">
  <?php if (!$u): ?><p class="mp-notice"><?= e(tb('মার্চেন্ট প্যানেল দেখতে লগইন করতে হবে —', 'You need to log in to see the merchant panel —')) ?> <a href="<?= e(url('auth', ['mode' => 'login', 'as' => 'merchant', 'next' => url('merchant')])) ?>"><?= e(tb('লগইন', 'Log in')) ?></a>।</p>
  <?php else: ?>
    <?php if (count($shops) > 1): ?><div class="mp-shop-picker"><?php foreach ($shops as $s): ?><a class="mp-shop-chip" href="<?= e(url('merchant', ['tab' => $tab, 'shop' => $s['id']])) ?>"<?= (int)$s['id'] === $sid ? ' style="font-weight:700"' : '' ?>><?= e($s['name']) ?></a> <?php endforeach; ?></div><?php endif; ?>
    <?php if ($shop && $shop['status'] === 'pending'): ?><p class="mp-notice">⏳ <?= e(tb('আপনার দোকান অ্যাডমিনের অনুমোদনের অপেক্ষায় — অনুমোদনের পর মার্কেটপ্লেসে দেখাবে।', 'Your shop is waiting for admin approval — it will show in the marketplace after approval.')) ?></p><?php endif; ?>
    <?php if (!$shop && $tab !== 'shop'): ?><div class="mp-card"><h3><?= e(tb('প্রথমে দোকান নিবন্ধন করুন', 'Register your shop first')) ?></h3><p class="mp-muted"><?= e(tb('নিবন্ধন ফ্রি — পাইলটে কোনো ফি নেই।', 'Registration is free — there is no fee in the pilot.')) ?></p><a class="mp-btn mp-btn-green" href="<?= e(url('merchant', ['tab' => 'shop'])) ?>"><?= e(tb('দোকান নিবন্ধন', 'Register shop')) ?></a></div>
    <?php elseif ($tab === 'home'):
      $oc = (int)val('SELECT COUNT(*) FROM orders WHERE shop_id = ?', [$sid]);
      $rev = (float)val("SELECT COALESCE(SUM(subtotal),0) FROM orders WHERE shop_id = ? AND status = 'delivered'", [$sid]);
      $pend = (int)val("SELECT COUNT(*) FROM orders WHERE shop_id = ? AND status NOT IN ('delivered','cancelled','returned')", [$sid]);
      $pc = (int)val("SELECT COUNT(*) FROM products WHERE shop_id = ? AND status <> 'hidden'", [$sid]); ?>
      <h2 class="mp-sec"><?= e($shop['name']) ?></h2>
      <div class="mp-stats"><div class="mp-stat"><div class="mp-k"><?= e(tb('মোট অর্ডার', 'Total orders')) ?></div><div class="mp-v"><?= n($oc) ?></div></div><div class="mp-stat"><div class="mp-k"><?= e(tb('চলমান অর্ডার', 'Active orders')) ?></div><div class="mp-v"><?= n($pend) ?></div></div><div class="mp-stat"><div class="mp-k"><?= e(tb('মোট বিক্রি', 'Total sales')) ?></div><div class="mp-v"><?= money($rev) ?></div></div><div class="mp-stat"><div class="mp-k"><?= e(tb('পণ্য', 'Products')) ?></div><div class="mp-v"><?= n($pc) ?></div></div></div>
      <div class="mp-card"><h3><?= e(tb('দ্রুত কাজ', 'Quick actions')) ?></h3><a class="mp-btn mp-btn-green" href="<?= e(url('merchant', ['tab' => 'products', 'shop' => $sid, 'new' => 1])) ?>">＋ <?= e(tb('নতুন পণ্য', 'New product')) ?></a> <a class="mp-btn mp-btn-gold" href="<?= e(url('merchant', ['tab' => 'orders', 'shop' => $sid])) ?>"><?= e(tb('অর্ডার দেখুন', 'See orders')) ?></a> <a class="mp-btn mp-btn-line" href="<?= e(url('learn')) ?>"><?= e(tb('বিক্রেতার গাইড', "Seller's guide")) ?></a></div>
    <?php elseif ($tab === 'shop'): $s = $shop ?? []; ?>
      <div class="mp-card"><h3><?= e($shop ? tb('দোকানের তথ্য', 'Shop details') : tb('দোকান নিবন্ধন করুন', 'Register your shop')) ?></h3>
      <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="act" value="shop_save"><input type="hidden" name="shop" value="<?= (int)$sid ?>">
        <label class="mp-f"><?= e(tb('দোকানের নাম', 'Shop name')) ?><input type="text" name="name" required value="<?= e($s['name'] ?? '') ?>"></label>
        <label class="mp-f"><?= e(tb('বাজার', 'Market')) ?><select name="market_id"><?php foreach (markets() as $m): ?><option value="<?= (int)$m['id'] ?>"<?= (int)($s['market_id'] ?? 0) === (int)$m['id'] ? ' selected' : '' ?>><?= e(L($m, 'name')) ?></option><?php endforeach; ?></select></label>
        <label class="mp-f"><?= e(tb('ধরন', 'Type')) ?><select name="kind"><?php foreach (['shop' => ['দোকান', 'Shop'], 'farmer' => ['কৃষক', 'Farmer'], 'restaurant' => ['রেস্টুরেন্ট', 'Restaurant'], 'pharmacy' => ['ফার্মেসি', 'Pharmacy']] as $k => [$bn, $en]): ?><option value="<?= $k ?>"<?= ($s['kind'] ?? '') === $k ? ' selected' : '' ?>><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select></label>
        <label class="mp-f"><?= e(tb('মোবাইল', 'Mobile')) ?><input type="tel" name="phone" value="<?= e($s['phone'] ?? '') ?>"></label>
        <label class="mp-f"><?= e(tb('ঠিকানা', 'Address')) ?><input type="text" name="address" value="<?= e($s['address'] ?? '') ?>"></label>
        <label class="mp-f"><?= e(tb('বিবরণ', 'Description')) ?><textarea name="description" rows="3" style="width:100%"><?= e($s['description'] ?? '') ?></textarea></label>
        <label class="mp-f"><?= e(tb('দোকানের ছবি', 'Shop photo')) ?><input type="file" name="photo" accept="image/*" data-preview="shop-prev"></label><div id="shop-prev"><?php if (!empty($s['photo'])): ?><img class="up-preview" src="<?= e(asset($s['photo'])) ?>" alt=""><?php endif; ?></div>
        <button class="mp-btn mp-btn-green" type="submit"><?= e(tb('সেভ করুন', 'Save')) ?></button></form></div>
    <?php elseif ($tab === 'products'):
      $edit = (int)input('edit'); $ep = $edit ? row('SELECT * FROM products WHERE id = ? AND shop_id = ?', [$edit, $sid]) : null;
      $plist = rows("SELECT * FROM products WHERE shop_id = ? AND status <> 'hidden' ORDER BY id DESC", [$sid]); ?>
      <div class="mp-card"><h3><?= e($ep ? tb('পণ্য বদলান', 'Edit product') : tb('নতুন পণ্য যোগ করুন', 'Add a new product')) ?></h3>
      <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="act" value="product_save"><input type="hidden" name="shop" value="<?= (int)$sid ?>"><input type="hidden" name="id" value="<?= (int)($ep['id'] ?? 0) ?>">
        <div class="mp-g2"><label class="mp-f"><?= e(tb('নাম (বাংলা)', 'Name (Bangla)')) ?><input type="text" name="name_bn" required value="<?= e($ep['name_bn'] ?? '') ?>"></label><label class="mp-f"><?= e(tb('নাম (ইংরেজি)', 'Name (English)')) ?><input type="text" name="name_en" value="<?= e($ep['name_en'] ?? '') ?>"></label></div>
        <label class="mp-f"><?= e(tb('ক্যাটাগরি', 'Category')) ?><select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>"<?= (int)($ep['category_id'] ?? 0) === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['icon'] . ' ' . L($c, 'name')) ?></option><?php endforeach; ?></select></label>
        <div class="mp-g3"><label class="mp-f"><?= e(tb('দাম (৳)', 'Price (৳)')) ?><input type="number" step="any" min="0" name="price" required value="<?= e($ep['price'] ?? '') ?>"></label><label class="mp-f"><?= e(tb('আগের দাম (ছাড় দেখাতে)', 'Old price (to show a discount)')) ?><input type="number" step="any" min="0" name="old_price" value="<?= e($ep['old_price'] ?? '') ?>"></label><label class="mp-f"><?= e(tb('স্টক', 'Stock')) ?><input type="number" min="0" name="stock" value="<?= e($ep['stock'] ?? '') ?>"></label></div>
        <div class="mp-g2"><label class="mp-f"><?= e(tb('একক (বাংলা)', 'Unit (Bangla)')) ?><input type="text" name="unit" value="<?= e($ep['unit'] ?? 'টি') ?>"></label><label class="mp-f"><?= e(tb('একক (ইংরেজি)', 'Unit (English)')) ?><input type="text" name="unit_en" value="<?= e($ep['unit_en'] ?? 'pc') ?>"></label></div>
        <label class="mp-f"><?= e(tb('বিবরণ', 'Description')) ?><textarea name="description" rows="2" style="width:100%"><?= e($ep['description'] ?? '') ?></textarea></label>
        <label class="mp-f"><input type="checkbox" name="is_offer" value="1"<?= !empty($ep['is_offer']) ? ' checked' : '' ?>> <?= e(tb('অফার/ছাড় হিসেবে দেখান', 'Show as an offer / discount')) ?></label>
        <label class="mp-f"><?= e(tb('ছবি (পরিষ্কার আলোতে তুলুন)', 'Photo (take it in clear light)')) ?><input type="file" name="photo" accept="image/*" data-preview="p-prev"></label><div id="p-prev"><?php if (!empty($ep['photo'])): ?><img class="up-preview" src="<?= e(asset($ep['photo'])) ?>" alt=""><?php endif; ?></div>
        <button class="mp-btn mp-btn-green" type="submit"><?= e(tb('সেভ করুন', 'Save')) ?></button></form></div>
      <?php foreach ($plist as $p): ?><div class="mp-order"><img src="<?= e(asset($p['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt="" style="width:56px;height:56px;border-radius:10px;object-fit:cover"><div class="mp-info"><strong><?= e(L($p, 'name')) ?></strong> <?php if ($p['status'] === 'pending'): ?><span class="mp-chip">⏳ <?= e(tb('অনুমোদনের অপেক্ষায়', 'Awaiting approval')) ?></span><?php endif; ?><div class="mp-meta"><?= money($p['price']) ?> / <?= e($p['unit']) ?><?= $p['stock'] !== null ? ' · ' . e(tb('স্টক', 'Stock')) . ' ' . n($p['stock']) : '' ?></div></div>
        <a class="mp-btn mp-btn-sm mp-btn-line" href="<?= e(url('merchant', ['tab' => 'products', 'shop' => $sid, 'edit' => $p['id']])) ?>"><?= e(tb('বদলান', 'Edit')) ?></a>
        <form method="post" data-confirm="<?= e(tb('পণ্যটি সরাবেন?', 'Remove this product?')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="product_del"><input type="hidden" name="shop" value="<?= (int)$sid ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="mp-btn mp-btn-sm mp-btn-bad" type="submit">✕</button></form></div><?php endforeach; ?>
    <?php elseif ($tab === 'orders'):
      $ol = rows('SELECT * FROM orders WHERE shop_id = ? ORDER BY id DESC LIMIT 100', [$sid]);
      if (!$ol) echo '<p class="mp-notice">' . e(tb('এখনো কোনো অর্ডার আসেনি।', 'No orders yet.')) . '</p>';
      foreach ($ol as $o): $its = json_decode($o['items_json'] ?: '[]', true) ?: []; ?>
      <div class="mp-order"><div class="mp-info"><strong><?= e($o['code']) ?></strong> <span class="status-pill <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span><div class="mp-meta"><?= e(implode(', ', array_map(fn($x) => ($x['name'] ?? '') . ' × ' . n($x['qty'] ?? 1), $its))) ?></div><div class="mp-meta"><?= money($o['subtotal']) ?> · <?= e(strtoupper($o['payment_method'])) ?><?= $o['trx_id'] ? ' · ' . e($o['trx_id']) : '' ?> · <?= e($o['address']) ?></div></div>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="order_status"><input type="hidden" name="shop" value="<?= (int)$sid ?>"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><select name="status"><?php foreach (order_statuses() as $k => [$bn, $en]): ?><option value="<?= $k ?>"<?= $o['status'] === $k ? ' selected' : '' ?>><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select><button class="mp-btn mp-btn-sm mp-btn-green" type="submit">✓</button></form>
        <a class="mp-btn mp-btn-sm mp-btn-line" href="<?= e(url('chat', ['t' => 'order-' . $o['code']])) ?>">💬</a></div>
      <?php endforeach; ?>
    <?php elseif ($tab === 'accounts'):
      $tot = (float)val("SELECT COALESCE(SUM(subtotal),0) FROM orders WHERE shop_id = ? AND status = 'delivered'", [$sid]);
      $cod = (float)val("SELECT COALESCE(SUM(subtotal),0) FROM orders WHERE shop_id = ? AND status <> 'delivered' AND status NOT IN ('cancelled','returned') AND payment_method = 'cod'", [$sid]);
      $paid = (float)val("SELECT COALESCE(SUM(subtotal),0) FROM orders WHERE shop_id = ? AND payment_method <> 'cod' AND trx_id <> ''", [$sid]); ?>
      <div class="mp-stats"><div class="mp-stat"><div class="mp-k"><?= e(tb('মোট আয় (ডেলিভারি হয়েছে)', 'Total income (delivered)')) ?></div><div class="mp-v"><?= money($tot) ?></div></div><div class="mp-stat"><div class="mp-k"><?= e(tb('COD বাকি', 'COD pending')) ?></div><div class="mp-v"><?= money($cod) ?></div></div><div class="mp-stat"><div class="mp-k"><?= e(tb('অনলাইনে এসেছে', 'Received online')) ?></div><div class="mp-v"><?= money($paid) ?></div></div></div>
      <p class="mp-muted"><?= e(tb('হিসাব শুধু আপনার অর্ডার থেকেই বানানো — অন্য কারো তথ্য নেই।', 'The accounts are built only from your orders — nobody else\'s data is in them.')) ?></p>
    <?php endif; ?>
  <?php endif; ?>
  <footer class="mp-footer">BAZAR<b>360</b> <?= e(tb('মার্চেন্ট প্যানেল · ভেড়ামারা উপজেলা পাইলটের জন্য তৈরি', 'Merchant panel · Made for the Bheramara Upazila pilot')) ?></footer>
  </main>
</div>
<?php render_footer();
