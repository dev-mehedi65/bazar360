<?php
/** Buy For Me (কিনে দিন) — customer gives a list, a partner buys it from the chosen market. */
$speeds = [
    'instant' => ['ইনস্ট্যান্ট', 'Instant', '৩০–৬০ মিনিটের মধ্যে পৌঁছে যাবে', 'Arrives within 30–60 minutes', (float)setting('bfm_fee_instant', '80')],
    'express' => ['এক্সপ্রেস', 'Express', '২–৩ ঘণ্টার মধ্যে পৌঁছে যাবে', 'Arrives within 2–3 hours', (float)setting('bfm_fee_express', '50')],
];
$catalogRows = rows('SELECT * FROM items WHERE active = 1 ORDER BY sort');
$catalog = [];
foreach ($catalogRows as $i) $catalog[$i['name_bn']] = ['l' => L($i, 'name'), 'u' => $i['unit'], 'p' => (float)($i['probable_price'] ?: ($i['gov_max'] ?: $i['gov_min']))];

if (is_post()) {
    csrf_check();
    require_login();
    $act = input('act');
    $items = json_decode((string)input('items_json'), true) ?: [];
    $items = array_values(array_filter(array_map(fn($x) => [
        'name' => mb_substr((string)($x['name'] ?? ''), 0, 80), 'label' => mb_substr((string)($x['label'] ?? $x['name'] ?? ''), 0, 80),
        'qty' => max(0.01, (float)($x['qty'] ?? 1)), 'unit' => mb_substr((string)($x['unit'] ?? ''), 0, 20),
        'price' => $catalog[$x['name'] ?? '']['p'] ?? 0], $items), fn($x) => $x['name'] !== ''));
    if (!$items) { flash(tb('অন্তত একটি পণ্য যোগ করুন।', 'Add at least one product.'), 'err'); redirect(url('buy')); }
    if ($act === 'recurring') {
        $sch = in_array(input('schedule'), ['daily', 'weekly', 'monthly'], true) ? input('schedule') : 'weekly';
        $next = date('Y-m-d', strtotime(['daily' => '+1 day', 'weekly' => '+1 week', 'monthly' => '+1 month'][$sch]));
        q('INSERT INTO lists (user_id, kind, name, items_json, schedule, next_date) VALUES (?,?,?,?,?,?)', [uid(), 'recurring', (string)input('list_name') ?: tb('নিয়মিত বাজার', 'Regular bazar'), json_encode($items, JSON_UNESCAPED_UNICODE), $sch, $next]);
        flash(tb('নিয়মিত অর্ডার সেভ হয়েছে — সময় এলে মনে করিয়ে দেওয়া হবে।', 'Recurring order saved — you will be reminded when it is time.'));
        redirect(url('buy') . '#recurring');
    }
    $speed = isset($speeds[input('speed')]) ? input('speed') : 'express';
    $fee = $speeds[$speed][4];
    $sub = 0; foreach ($items as $it) $sub += $it['price'] * $it['qty'];
    $coupon = input('coupon') !== '' ? row('SELECT * FROM coupons WHERE code = ? AND active=1 AND coming_soon=0 AND (valid_until IS NULL OR valid_until >= CURDATE())', [strtoupper((string)input('coupon'))]) : null;
    $disc = $coupon ? min($sub, (float)$coupon['value']) : 0;
    $pay = in_array(input('pay'), ['bkash', 'rocket', 'upay'], true) ? input('pay') : 'bkash';
    $market = (int)input('market_id');
    $code = order_code('BFM');
    q('INSERT INTO orders (code, user_id, kind, status, market_id, items_json, subtotal, delivery_fee, discount, total, coupon_code, payment_method, trx_id, name, phone, address, note, meta_json, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$code, uid(), 'buyforme', 'placed', $market ?: null, json_encode($items, JSON_UNESCAPED_UNICODE), round($sub, 2), $fee, $disc, round($sub + $fee - $disc, 2), $coupon['code'] ?? '', $pay, (string)input('trx'),
       user()['name'], (string)input('phone'), (string)input('address'), (string)input('note'),
       json_encode([tb('গতি', 'Speed') => tb($speeds[$speed][0], $speeds[$speed][1]), tb('বাজার', 'Market') => L(market($market), 'name') ?: tb('পার্টনার বেছে নেবেন', 'Partner will choose'), tb('দোকান', 'Shop') => (string)input('shop_name')], JSON_UNESCAPED_UNICODE),
       (string)random_int(1000, 9999)]);
    add_order_event((int)db()->lastInsertId(), 'placed');
    q('UPDATE users SET phone = IF(phone="", ?, phone), address = IF(address="", ?, address) WHERE id = ?', [(string)input('phone'), (string)input('address'), uid()]);
    notify(uid(), tb('কিনে দিন অর্ডার: ' . $code, 'Buy For Me order: ' . $code), tb('পার্টনার নিশ্চিত করলে দাম জানানো হবে।', 'You will be told the price once a partner confirms.'), 'orders');
    flash(tb('অর্ডার হয়েছে! অর্ডার আইডি: ', 'Order placed! Order ID: ') . $code);
    redirect(url('orders', ['code' => $code]));
}

render_header(tb('কিনে দিন', 'Buy For Me'));
$u = user();
$quick = ['আলু', 'পটল', 'চাল', 'ডাল (মসুর)', 'পেঁয়াজ', 'ডিম', 'তেল (সয়াবিন)', 'টমেটো'];
$units = ['কেজি' => 'kg', 'গ্রাম' => 'g', 'লিটার' => 'L', 'মিলি' => 'ml', 'হালি' => '4 pcs', 'ডজন' => 'dozen', 'পিস' => 'pc', 'প্যাকেট' => 'packet'];
$recurring = $u ? rows("SELECT * FROM lists WHERE user_id = ? AND kind = 'recurring' ORDER BY next_date", [uid()]) : [];
$jsCat = [];
foreach ($catalog as $k => $c) $jsCat[$k] = $c;
$govTxt = function ($i) { if ($i['gov_min'] === null) return ''; return ' · ' . tb('সরকারি', 'Govt') . ': ' . money($i['gov_min']) . (($i['gov_max'] !== null && $i['gov_max'] != $i['gov_min']) ? '–' . n($i['gov_max']) : '') . ($i['gov_varieties'] ? ' · ' . tb(n($i['gov_varieties']) . 'টি জাত', n($i['gov_varieties']) . ' varieties') : ''); };
?>
<div style="padding-bottom:110px" data-bfm data-catalog="<?= e(json_encode($jsCat, JSON_UNESCAPED_UNICODE)) ?>" data-empty="<?= e(tb('এখনো কোনো পণ্য যোগ হয়নি।', 'No products added yet.')) ?>">
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <a href="<?= e(url('coupons')) ?>" aria-label="<?= e(tb('আজকের কুপন', "Today's coupon vouchers")) ?>" style="display:block;padding:10px 14px;border-radius:12px;background:linear-gradient(90deg,#f2b705,#f59e0b);color:#3a2a00;text-decoration:none;margin-bottom:10px"><strong><?= e(S('buy_coupon_strip', '🎟️ New coupons coming')) ?></strong><span style="opacity:.9"> — <?= e(tb('সব কুপন দেখুন', 'See all coupons')) ?></span><span style="float:right;opacity:.8">›</span></a>
  <h1><?= e(tb('কিনে দিন', 'Buy For Me')) ?></h1>
  <p class="muted"><?= e(tb('তালিকা দিন — বাজার ঘরে আসবে। যা লাগবে লিখুন, পার্টনার আপনার বাছাই করা বাজার থেকে কিনে এনে দেবেন।', 'Give us the list — the bazar comes home. Write what you need and a partner will buy it from your chosen market and bring it to you.')) ?></p>
  <?= banner_slider(notices('buy_banner'), '120px') ?>
  <section class="card"><p class="muted"><?= e(tb('পণ্যের তালিকা দিন — পার্টনার সেই বাজার/দোকান থেকে কিনে ডেলিভারি দেবেন। টাকা আগে কোম্পানির অ্যাকাউন্টে দেবেন — কোম্পানির কাছে নিরাপদ থাকে।', 'Give the product list — the partner buys from that market/shop and delivers it. You pay the money in advance to the company account — it stays safe with the company.')) ?></p></section>
  <?php if (!$u) echo sign_in_notice('অর্ডার দিতে লগইন করুন —', 'Sign in to order —'); ?>

  <form method="post" id="kine-order-form"><?= csrf_field() ?><input type="hidden" name="items_json" data-bfm-json value="[]">
  <section class="card"><h2>১ · <?= e(tb('তালিকা লিখুন — সরাসরি অর্ডার', 'Write the list — direct order')) ?></h2>
    <p class="muted"><?= e(tb('প্রতি লাইনে একটি পণ্য আর পরিমাণ লিখুন। সিস্টেম বুঝে অর্ডারে বসিয়ে দেবে।', 'Write one product and quantity per line. The system understands it and puts it in your order.')) ?></p>
    <label><?= e(tb('আপনার বাজারের তালিকা', 'Your bazar list')) ?><textarea rows="4" data-bfm-text placeholder="আলু ১ কেজি&#10;পটল ৫ কেজি&#10;চাল ২ কেজি"></textarea></label>
    <button type="button" disabled data-bfm-parse><?= e(tb('তালিকা থেকে অর্ডারে যোগ করুন →', 'Add from list to order →')) ?></button>
  </section>
  <section class="card"><h2>২ · <?= e(tb('পণ্য যোগ করুন', 'Add products')) ?></h2>
    <p class="muted"><?= e(tb('একটার পর একটা পণ্য, কোনটা কতটুকু — সব একই অর্ডারে। যেমন আলু ১ কেজি, তারপর পটল ৫ কেজি।', 'One product after another, how much of each — all in the same order. E.g. potato 1 kg, then potol 5 kg.')) ?></p>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px"><?php foreach ($quick as $qn): if (!isset($catalog[$qn])) continue; ?><button type="button" data-bfm-quick="<?= e($qn) ?>">＋ <?= e($catalog[$qn]['l']) ?></button><?php endforeach; ?></div>
    <label><?= e(tb('পণ্যের নাম', 'Product name')) ?><input list="kine-products" placeholder="<?= e(tb('যেমন: আলু', 'e.g. Potato')) ?>" type="text" data-bfm-name><datalist id="kine-products"><?php foreach ($catalogRows as $i): ?><option value="<?= e($i['name_bn']) ?>"><?= e(L($i, 'name') . ' (' . $i['unit'] . ')') ?></option><?php endforeach; ?></datalist></label>
    <div style="display:flex;gap:8px"><label style="flex:1 1 0%"><?= e(tb('পরিমাণ', 'Quantity')) ?><input inputmode="decimal" min="0" step="0.01" type="number" value="1" data-bfm-qty></label>
      <label style="flex:1 1 0%"><?= e(tb('একক', 'Unit')) ?><select data-bfm-unit><?php foreach ($units as $bn => $en): ?><option value="<?= e($bn) ?>"><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select></label></div>
    <button type="button" disabled data-bfm-add>＋ <?= e(tb('এই পণ্যটি অর্ডারে যোগ করুন', 'Add this product to the order')) ?></button>
    <h3><?= e(tb('আপনার অর্ডারের পণ্য', 'Products in your order')) ?></h3>
    <p class="muted"><?= e(tb('প্রতিটি পণ্যের পাশে সম্ভাব্য দাম দেখায়। আসল দাম বেশি বা কম যা-ই হোক, বিলের সময় জানানো হবে।', 'Every product shows a probable rate beside it. Whatever the real rate turns out to be, higher or lower, you will be told at billing time.')) ?></p>
    <div data-bfm-lines></div>
  </section>
  <section class="card"><h2>৩ · <?= e(tb('কোন বাজার / দোকান থেকে কিনব?', 'Which market / shop should we buy from?')) ?></h2>
    <p class="muted"><?= e(tb('ঐচ্ছিক — না দিলে পার্টনার কাছের ভালো বাজার থেকে কিনবেন।', 'Optional — if you skip it, the partner buys from a good nearby market.')) ?></p>
    <label><?= e(tb('বাজার বেছে নিন', 'Choose a market')) ?><select name="market_id"><option value=""><?= e(tb('— পার্টনার বেছে নেবেন —', '— partner chooses —')) ?></option><?php foreach (markets() as $m): ?><option value="<?= (int)$m['id'] ?>"<?= (int)$m['id'] === current_market_id() ? ' selected' : '' ?>><?= e(L($m, 'name')) ?></option><?php endforeach; ?></select></label>
    <label><?= e(tb('নির্দিষ্ট দোকান (ঐচ্ছিক)', 'A specific shop (optional)')) ?><input name="shop_name" placeholder="<?= e(tb('যেমন: রহিম স্টোর', 'e.g. Rahim Store')) ?>"></label>
  </section>
  <section class="card"><h2>৪ · <?= e(tb('ডেলিভারির ঠিকানা ও পদ্ধতি', 'Delivery address & method')) ?></h2>
    <label><?= e(tb('ডেলিভারির ঠিকানা', 'Delivery address')) ?><input name="address" required value="<?= e($u['address'] ?? '') ?>"></label>
    <label><?= e(tb('আপনার মোবাইল নম্বর', 'Your mobile number')) ?><input name="phone" type="tel" required placeholder="01XXXXXXXXX" value="<?= e($u['phone'] ?? '') ?>"></label>
    <fieldset><legend><?= e(tb('ডেলিভারি পদ্ধতি', 'Delivery method')) ?></legend>
    <?php foreach ($speeds as $k => $sp): ?><label class="radio"><input type="radio" name="speed" value="<?= $k ?>"<?= $k === 'express' ? ' checked' : '' ?>><?= e(tb($sp[0] . ' — ' . $sp[2] . ' — ' . money($sp[4]), $sp[1] . ' — ' . $sp[3] . ' — ' . money($sp[4]))) ?></label><?php endforeach; ?></fieldset>
    <label><?= e(tb('অর্ডার নোট (কিছু বলতে চাইলে)', 'Order note (if you want to say something)')) ?><input name="note"></label>
  </section>
  <section class="card"><h2>৫ · <?= e(tb('বিল ও পেমেন্ট', 'Bill & payment')) ?></h2>
    <p class="muted"><?= e(tb('বিল সম্ভাব্য দাম অনুযায়ী — পুরো টাকা আগে কোম্পানির অ্যাকাউন্টে দিতে হবে, পার্টনারকে নয়। কেনার পর আসল দামে হিসাব মিলিয়ে বাড়তি টাকা ফেরত দেওয়া হবে।', 'This bill follows the probable rates — the full amount must be paid in advance to the company account, not to the partner. After shopping, the bill is matched to the real prices and any extra is refunded.')) ?></p>
    <p><strong><?= e(tb('আনুমানিক পণ্যের দাম', 'Estimated item price')) ?>:</strong> <span data-bfm-total>—</span></p>
    <label><?= e(tb('কুপন প্রয়োগ করুন', 'Apply a coupon')) ?><input name="coupon" placeholder="COUPON-1"></label>
    <fieldset><legend><?= e(tb('পেমেন্ট পদ্ধতি — কোম্পানির অ্যাকাউন্টে অগ্রিম', 'Payment method — advance to the company account')) ?></legend>
    <?php foreach (['bkash' => 'bKash', 'rocket' => 'Rocket', 'upay' => 'Upay'] as $k => $lab): ?><label class="radio"><input type="radio" name="pay" value="<?= $k ?>"<?= $k === 'bkash' ? ' checked' : '' ?>><?= e($lab) ?><?= setting($k . '_number') ? ' — ' . e(setting($k . '_number')) : '' ?></label><?php endforeach; ?></fieldset>
    <label><?= e(tb('লেনদেন নম্বর (আগেই পেমেন্ট করে থাকলে)', 'Transaction number (if you have already paid)')) ?><input name="trx"></label>
    <button type="submit" data-bfm-submit disabled<?= $u ? '' : ' hidden' ?>><?= e(tb('অর্ডার নিশ্চিত করুন ✓', 'Confirm order ✓')) ?></button>
  </section>
  <div class="bfm-bar"><span class="muted" data-bfm-total-bar><?= e(tb('পণ্য যোগ করুন — নিচের তালিকা থেকেও যোগ করা যায়', 'Add products — you can also add from the list below')) ?></span><button type="submit" data-bfm-submit disabled style="white-space:nowrap"><?= e(tb('অর্ডার দিন →', 'Place order →')) ?></button></div>
  </form>

  <div id="recurring"><h2><?= e(tb('নিয়মিত অর্ডার — একই জিনিস বারবার', 'Recurring orders — the same thing, again and again')) ?></h2>
    <p class="muted"><?= e(tb('প্রতি সপ্তাহে বা মাসে একই জিনিস লাগলে সময়সূচি দিন। তারিখ এলে এখানে মনে করিয়ে দেওয়া হবে — "এখনই অর্ডার" চাপলেই অর্ডার হবে; নিজে থেকে কখনো অর্ডার হয় না।', 'If you need the same thing every week or month, set a schedule. When the date comes you will be reminded here — the order is placed only when you tap “Order now”; it is never ordered on its own.')) ?></p>
    <?php if (!$u): ?><p><?= e(tb('নিয়মিত অর্ডার রাখতে', 'To set a recurring order')) ?> <a href="<?= e(url('auth')) ?>"><?= e(tb('লগইন করুন', 'Log in')) ?></a>।</p>
    <?php else: ?>
      <form method="post" class="card" onsubmit="this.items_json.value=document.querySelector('[data-bfm-json]').value"><?= csrf_field() ?><input type="hidden" name="act" value="recurring"><input type="hidden" name="items_json" value="[]">
        <p class="muted"><?= e(tb('উপরে পণ্য যোগ করে এখানে সময়সূচি সেভ করুন।', 'Add products above, then save a schedule here.')) ?></p>
        <label><?= e(tb('তালিকার নাম', 'List name')) ?><input name="list_name" placeholder="<?= e(tb('সাপ্তাহিক বাজার', 'Weekly bazar')) ?>"></label>
        <label><?= e(tb('কতদিন পরপর', 'How often')) ?><select name="schedule"><option value="daily"><?= e(tb('প্রতিদিন', 'Every day')) ?></option><option value="weekly" selected><?= e(tb('প্রতি সপ্তাহে', 'Every week')) ?></option><option value="monthly"><?= e(tb('প্রতি মাসে', 'Every month')) ?></option></select></label>
        <button type="submit" data-bfm-submit disabled><?= e(tb('সময়সূচি সেভ করুন', 'Save schedule')) ?></button></form>
      <?php if (!$recurring) echo empty_box('এখনো কোনো নিয়মিত অর্ডার নেই।', 'No recurring orders yet.', 'উপরের ফর্ম পূরণ করলে প্রতিদিন, সপ্তাহে বা মাসে একই অর্ডারের কথা মনে করিয়ে দেওয়া হবে।', 'Fill in the form above and you will be reminded of the same order every day, week or month.');
      foreach ($recurring as $rl): $its = json_decode($rl['items_json'], true) ?: []; ?>
        <div class="order-row"><div class="orh"><strong><?= e($rl['name']) ?></strong><span class="status-pill"><?= e(['daily' => tb('প্রতিদিন', 'Daily'), 'weekly' => tb('সাপ্তাহিক', 'Weekly'), 'monthly' => tb('মাসিক', 'Monthly')][$rl['schedule']] ?? '') ?></span></div>
          <p class="muted"><?= e(implode(', ', array_map(fn($x) => $x['label'] . ' ' . n($x['qty']) . ' ' . $x['unit'], $its))) ?></p>
          <p class="muted"><?= e(tb('পরের তারিখ', 'Next date')) ?>: <?= e(short_date($rl['next_date'])) ?><?= $rl['next_date'] <= date('Y-m-d') ? ' · <strong>' . e(tb('সময় হয়েছে!', 'It is time!')) . '</strong>' : '' ?></p>
          <form method="post" action="<?= e(url('api')) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="recurring_order"><input type="hidden" name="id" value="<?= (int)$rl['id'] ?>"><button type="submit"><?= e(tb('এখনই অর্ডার', 'Order now')) ?></button></form>
          <form method="post" action="<?= e(url('api')) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="list_delete"><input type="hidden" name="id" value="<?= (int)$rl['id'] ?>"><button type="submit" class="link-button"><?= e(tb('মুছুন', 'Delete')) ?></button></form></div>
      <?php endforeach; endif; ?>
  </div>

  <section class="card"><h2>৯ · <?= e(tb('আমাদের পণ্য', 'Our products')) ?></h2>
    <p class="muted"><?= e(tb('স্ক্রল করে দেখুন — পছন্দের পণ্য সরাসরি এই অর্ডারে যোগ করুন। প্রতিটি কার্ডে অবজারভার রেটের পাশে সরকারি রেট আছে।', 'Scroll and look — add a favourite product straight into this order. Each card shows the government rate beside the observer rate.')) ?></p>
    <h3>✨ <?= e(tb('আপনার জন্য', 'For you')) ?></h3>
    <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:6px">
    <?php foreach (array_slice(array_filter($catalogRows, fn($i) => $i['probable_price'] !== null), 0, 8) as $i): ?><article style="flex:0 0 150px;border:1px solid var(--border,#ccc);border-radius:10px;padding:10px"><strong><?= e(L($i, 'name')) ?></strong><br><span class="muted"><?= e(tb('সম্ভাব্য', 'Probable')) ?> <?= money($i['probable_price']) ?> / <?= e($i['unit']) ?><?= e($govTxt($i)) ?></span><br><button type="button" data-bfm-quick="<?= e($i['name_bn']) ?>">＋ <?= e(tb('অর্ডারে যোগ করুন', 'Add to order')) ?></button></article><?php endforeach; ?>
    </div>
    <h3><?= e(tb('সব পণ্য', 'All products')) ?></h3>
    <div style="display:flex;flex-direction:column;gap:8px">
    <?php foreach ($catalogRows as $i): ?><div style="display:flex;gap:8px;align-items:center;border-bottom:1px solid var(--border);padding:6px 0"><span style="flex:1 1 0%"><strong><?= e(L($i, 'name')) ?></strong><br><span class="muted"><?= $i['probable_price'] !== null ? e(tb('সম্ভাব্য', 'Probable')) . ' ' . money($i['probable_price']) . ' / ' . e($i['unit']) : e($i['unit']) ?><?= e($govTxt($i)) ?></span></span><button type="button" data-bfm-quick="<?= e($i['name_bn']) ?>">＋ <?= e(tb('যোগ', 'Add')) ?></button></div><?php endforeach; ?>
    </div>
  </section>
  <section class="card"><h2><?= e(tb('কিনে দিন — আরও তথ্য', 'Buy For Me — more info')) ?></h2>
    <?php foreach ([['↩️ ফেরত ও রিফান্ড', '↩️ Return & Refund', 'protection'], ['📜 শর্তাবলি', '📜 Terms & Conditions', 'delivery-rules'], ['🛟 সাপোর্ট', '🛟 Support', 'support']] as [$bn, $en, $r]): ?>
      <div style="border-top:1px solid var(--border,#ccc)"><a href="<?= e(url($r)) ?>" style="display:block;padding:10px 0;text-decoration:none;color:inherit"><?= e(tb($bn, $en)) ?> ›</a></div>
    <?php endforeach; ?>
  </section>
</div>
<?php render_footer();
