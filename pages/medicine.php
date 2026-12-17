<?php
if (is_post()) {
    csrf_check(); require_login();
    $med = trim((string)input('medicine'));
    $rx = save_upload('prescription', 'uploads/prescriptions');
    if ($med === '' && !$rx) { flash(tb('ওষুধের নাম বা প্রেসক্রিপশনের ছবি দিন।', 'Give a medicine name or a prescription photo.'), 'err'); redirect(url('medicine')); }
    $code = order_code('MED');
    $pay = in_array(input('pay'), ['cod', 'bkash', 'rocket', 'upay'], true) ? input('pay') : 'cod';
    q('INSERT INTO orders (code, user_id, kind, status, items_json, delivery_fee, payment_method, name, phone, address, note, photo, meta_json, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$code, uid(), 'medicine', 'placed', json_encode([['name' => $med ?: tb('প্রেসক্রিপশন অনুযায়ী', 'As per prescription'), 'qty' => max(1, (int)input('strips', 1)), 'unit' => tb('পাতা', 'strip')]], JSON_UNESCAPED_UNICODE),
       (float)setting('medicine_fee', '60'), $pay, user()['name'], (string)input('phone'), (string)input('address'), (string)input('note'), $rx, json_encode([tb('প্রেসক্রিপশন', 'Prescription') => $rx ? tb('আছে', 'Yes') : tb('নেই', 'No')], JSON_UNESCAPED_UNICODE), (string)random_int(1000, 9999)]);
    add_order_event((int)db()->lastInsertId(), 'placed');
    flash(tb('ওষুধের অর্ডার হয়েছে! অর্ডার আইডি: ', 'Medicine order placed! Order ID: ') . $code);
    redirect(url('orders', ['code' => $code]));
}
$meds = rows('SELECT * FROM medicines WHERE active = 1 ORDER BY sort');
render_header(tb('ওষুধ অর্ডার', 'Order Medicine'));
$u = user();
?>
<div>
  <?= banner_slider(notices('medicine_banner'), '180px') ?>
  <h1><?= e(tb('ওষুধ অর্ডার করুন', 'Order Medicine')) ?></h1>
  <p class="muted"><?= e(tb('যে ওষুধ লাগবে অর্ডার করুন — ২৪–৩০ ঘণ্টার মধ্যে পৌঁছে দেব। দাম জানার পর পেমেন্ট করলে কেনা হবে।', 'Order any medicine you need — we will deliver it within 24–30 hours. Once you know the price and pay, it will be bought.')) ?></p>
  <p class="muted"><?= e(tb('পরিমাণ এখন পাতায় — কমপক্ষে ১ পাতা। প্রেসক্রিপশন থাকলে ১ মাসের কোর্স বা পুরো প্যাকেজে পরিমাণের বাধ্যবাধকতা নেই। প্রতিটি অর্ডারে একটি অর্ডার আইডি পাবেন — ট্র্যাকিং সেই আইডি দিয়ে।', 'Quantity is now in strips — minimum 1 strip. With a prescription, a 1-month course or full package has no quantity compulsion. Every order gets an order ID — tracking follows that ID.')) ?></p>
  <?php if (!$u) echo sign_in_notice('অর্ডার দিতে লগইন করুন —', 'Sign in to order —'); ?>
  <section class="card">
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
      <label><?= e(tb('ওষুধের নাম', 'Medicine name')) ?><input name="medicine" list="common-medicines" placeholder="<?= e(tb('যেমন: প্যারাসিটামল (Napa)', 'e.g. Paracetamol (Napa)')) ?>" type="text" id="med-name"><datalist id="common-medicines"><?php foreach ($meds as $m): ?><option value="<?= e(L($m, 'name')) ?>"></option><?php endforeach; ?></datalist></label>
      <div style="margin-bottom:12px"><span style="display:block;margin-bottom:4px"><?= e(tb('সাধারণ ওষুধ', 'Common medicines')) ?></span>
        <div style="display:flex;gap:8px;overflow-x:auto;padding:2px 2px 6px"><?php foreach ($meds as $m): ?><button type="button" style="white-space:nowrap" onclick="document.getElementById('med-name').value=this.textContent"><?= e(L($m, 'name')) ?></button><?php endforeach; ?></div></div>
      <label><?= e(tb('পরিমাণ (পাতা)', 'Quantity (strips)')) ?><input name="strips" type="number" min="1" value="1"></label>
      <div style="margin-bottom:12px"><span style="display:block;margin-bottom:4px"><?= e(tb('প্রেসক্রিপশনের ছবি (থাকলে)', 'Prescription photo (if any)')) ?></span>
        <label style="display:inline-flex;align-items:center;gap:6px;padding:10px 14px;border:1px dashed var(--border);border-radius:10px;cursor:pointer">📷 <?= e(tb('ছবি তুলুন / গ্যালারি থেকে নিন', 'Take a photo / choose from gallery')) ?><input name="prescription" accept="image/*" type="file" style="display:none" data-preview="rx-prev"></label><div id="rx-prev"></div></div>
      <label><?= e(tb('অর্ডার নোট (কিছু বলতে চাইলে)', 'Order note (if you want to say something)')) ?><input name="note" placeholder="<?= e(tb('যেমন: ১ মাসের কোর্সের বিবরণ, বা বিশেষ নির্দেশনা', 'e.g. 1-month course details, or any special instruction')) ?>"></label>
      <label><?= e(tb('ডেলিভারির ঠিকানা', 'Delivery address')) ?><input name="address" required placeholder="<?= e(tb('ঠিকানা', 'Address')) ?>" value="<?= e($u['address'] ?? '') ?>"></label>
      <div style="margin-bottom:12px"><span style="display:block;margin-bottom:4px"><?= e(tb('ডেলিভারি', 'Delivery')) ?></span><p class="muted" style="margin:0"><?= e(tb('২৪–৩০ ঘণ্টার মধ্যে ডেলিভারি। ডেলিভারি চার্জ আপনার ঠিকানা দেখে ঠিক হবে।', 'Delivered within 24–30 hours. The delivery charge will be determined from your address.')) ?></p></div>
      <label><?= e(tb('পেমেন্ট পদ্ধতি', 'Payment method')) ?><select name="pay"><option value="cod"><?= e(tb('ক্যাশ অন ডেলিভারি (COD)', 'Cash on Delivery (COD)')) ?></option><option value="bkash">bKash</option><option value="rocket">Rocket</option><option value="upay">Upay</option></select></label>
      <label><?= e(tb('মোবাইল (ঐচ্ছিক)', 'Mobile (optional)')) ?><input name="phone" placeholder="01XXXXXXXXX" type="tel" value="<?= e($u['phone'] ?? '') ?>"></label>
      <button type="submit"<?= $u ? '' : ' disabled' ?>><?= e(tb('ওষুধের অর্ডার পাঠান', 'Send Medicine Order')) ?></button>
    </form>
  </section>
  <section class="card"><h2><?= e(tb('অর্ডার ট্র্যাকিং', 'Order tracking')) ?></h2>
    <p class="muted"><?= e(tb('অর্ডার আইডি দিয়ে খুঁজুন — অর্ডার করার সময় যে আইডি পেয়েছেন সেটি লিখুন।', 'Search by order ID — type the ID you got when ordering.')) ?></p>
    <form method="get" action="<?= e(url('track')) ?>"><?php if (!cfg('pretty_urls', true)): ?><input type="hidden" name="r" value="track"><?php endif; ?><label><?= e(tb('অর্ডার আইডি', 'Order ID')) ?><input name="code" placeholder="MED-251125-0000" required></label><button type="submit"><?= e(tb('খুঁজুন', 'Search')) ?></button></form></section>
  <p><a href="<?= e(url('orders')) ?>"><?= e(tb('আমার অর্ডার দেখুন', 'See my orders')) ?></a></p>
</div>
<?php render_footer();
