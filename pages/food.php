<?php
if (is_post()) {
    csrf_check(); require_login();
    $f = row('SELECT * FROM food_items WHERE id = ? AND active = 1', [(int)input('id')]);
    if (!$f) redirect(url('food'));
    $qty = max(1, (int)input('qty', 1));
    $fee = (float)setting('bfm_fee_express', '50');
    $code = order_code('FOOD');
    $u = user();
    q('INSERT INTO orders (code, user_id, kind, status, items_json, subtotal, delivery_fee, total, payment_method, name, phone, address, note, meta_json, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$code, uid(), 'food', 'placed', json_encode([['name' => L($f, 'name'), 'qty' => $qty, 'unit' => tb($f['unit'], $f['unit_en']), 'price' => (float)$f['price']]], JSON_UNESCAPED_UNICODE),
       $f['price'] * $qty, $fee, $f['price'] * $qty + $fee, 'cod', $u['name'], (string)input('phone') ?: $u['phone'], (string)input('address') ?: $u['address'], '', json_encode([tb('রেস্টুরেন্ট', 'Restaurant') => L($f, 'restaurant')], JSON_UNESCAPED_UNICODE), (string)random_int(1000, 9999)]);
    add_order_event((int)db()->lastInsertId(), 'placed');
    flash(tb('অর্ডার হয়েছে! অর্ডার আইডি: ', 'Order placed! Order ID: ') . $code);
    redirect(url('orders', ['code' => $code]));
}
$area = (string)input('area', '');
$all = rows('SELECT * FROM food_items WHERE active = 1 ORDER BY is_demo, sort, id');
$areas = array_values(array_unique(array_filter(array_column($all, 'area'))));
$list = $area ? array_values(array_filter($all, fn($f) => $f['area'] === $area)) : $all;
$groups = [];
foreach ($list as $f) $groups[L($f, 'restaurant')][] = $f;
$demo = $all && (int)$all[0]['is_demo'] === 1;
render_header(tb('ফুড ও রেস্টুরেন্ট', 'Food & Restaurants'));
$slides = array_map(fn($f) => ['image' => $f['photo'], 'bg' => '', 'link' => '', 'title_bn' => $f['name_bn'], 'title_en' => $f['name_en'], 'body_bn' => '৳' . bn_digits((string)(int)$f['price']) . ' / ' . $f['unit'] . ' · ' . $f['restaurant_bn'], 'body_en' => '৳' . (int)$f['price'] . ' / ' . $f['unit_en'] . ' · ' . $f['restaurant_en']], array_slice($all, 0, 6));
?>
<div>
  <div class="food-photo-slider"><?= banner_slider($slides, '180px') ?></div>
  <p style="margin:0 0 10px"><a href="<?= e(url()) ?>"><button type="button" aria-label="<?= e(tb('হোমে ফিরুন', 'Back to home')) ?>">← <?= e(tb('হোম', 'Home')) ?></button></a></p>
  <div class="food-hero"><span class="hi" aria-hidden="true">🍔</span><h2><?= e(tb('ফুড ও রেস্টুরেন্ট', 'Food & Restaurants')) ?></h2><p><?= e(tb('রেস্টুরেন্টের খাবার অর্ডার করুন — ঘরে পৌঁছে যাবে', 'Order restaurant food — delivered to your home')) ?></p></div>
  <div class="tabs-row" role="group" aria-label="<?= e(tb('এলাকা বেছে নিন', 'Choose area')) ?>"><a href="<?= e(url('food')) ?>" class="<?= $area ? '' : 'on' ?>"><?= e(tb('সব এলাকা', 'All areas')) ?></a><?php foreach ($areas as $a): ?><a href="<?= e(url('food', ['area' => $a])) ?>" class="<?= $area === $a ? 'on' : '' ?>"><?= e($a === 'Bheramara' ? S('area', 'Bheramara') : $a) ?></a><?php endforeach; ?></div>
  <div class="tabs-row" role="tablist" aria-label="<?= e(tb('রেস্টুরেন্ট', 'Restaurants')) ?>"><?php $k = 0; foreach ($groups as $rn => $_): ?><a href="#food-rest-<?= $k++ ?>">🍽️ <?= e($rn) ?></a><?php endforeach; ?></div>
  <?php if ($demo): ?><p class="muted"><?= e(tb('ডেমো উদাহরণ — এখনো কোনো আসল রেস্টুরেন্ট যুক্ত হয়নি।', 'Demo examples — no real restaurant has joined yet.')) ?></p><?php endif; ?>
  <?php $k = 0; foreach ($groups as $rn => $foods): ?>
  <section id="food-rest-<?= $k++ ?>" aria-label="<?= e($rn) ?>">
    <div class="food-rest-head"><h3>🍽️ <?= e($rn) ?></h3><?php if ($foods[0]['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?></div>
    <?php if ($foods[0]['restaurant_line']): ?><p class="food-rest-line"><?= e(t($foods[0]['restaurant_line'])) ?></p><?php endif; ?>
    <div class="food-grid hrail">
    <?php foreach ($foods as $f): ?>
      <article class="food-card"><?php if ($f['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?><img class="sh-demo-photo" alt="<?= e(L($f, 'name')) ?>" loading="lazy" src="<?= e(asset($f['photo'])) ?>"><span class="food-name"><?= e(L($f, 'name')) ?></span><span class="muted"><?= e(L($f, 'restaurant')) ?></span><span class="food-price"><?= money($f['price']) ?> / <?= e(LANG === 'bn' ? $f['unit'] : $f['unit_en']) ?></span>
        <?php if ($f['is_demo']): ?><a class="mcard-cta" href="<?= e(url('buy')) ?>"><?= e(tb('কিনে দিন', 'Buy for me')) ?></a>
        <?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button type="submit" class="mcard-cta"><?= e(tb('অর্ডার করুন', 'Order')) ?></button></form><?php endif; ?></article>
    <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>
  <p class="food-endmark"><?= e($demo ? tb('ডেমো খাবার এখানেই শেষ — আর নেই', "That's all the demo dishes — no more left") : tb('সব খাবার দেখানো হয়েছে', "That's all the dishes")) ?></p>
  <?php if ($demo): ?><p class="muted"><?= e(tb('"কিনে দিন" চাপলে আসল কিনে দিন ফর্ম খুলবে — পার্টনার আসল দাম দেখে কিনবেন; উদাহরণের দামে কিছু কেনা হয় না। আসল রেস্টুরেন্ট যুক্ত হলে এখান থেকেই সরাসরি অর্ডার হবে।', 'Tapping “Buy for me” opens the real BuyForMe form — the partner checks the real price before buying; nothing is bought at the example price. When real restaurants join, orders will work directly from here.')) ?></p><?php endif; ?>
  <p><a href="<?= e(url()) ?>"><?= e(tb('← হোমে ফিরুন', '← Back to home')) ?></a></p>
</div>
<?php render_footer();
