<?php
$rates = rows('SELECT * FROM parcel_rates WHERE active = 1 ORDER BY sort, id');
$types = [['সাধারণ পণ্য', 'General item'], ['খাবার', 'Food'], ['পোশাক', 'Clothing'], ['নথি', 'Documents'], ['ইলেকট্রনিক্স', 'Electronics'], ['ওষুধ', 'Medicine'], ['বই', 'Books'], ['ভঙ্গুর', 'Fragile'], ['অন্যান্য', 'Other']];
$times = ['Instant' => [['২ ঘণ্টার মধ্যে', 'Within 2 hours'], ['৪ ঘণ্টার মধ্যে', 'Within 4 hours'], ['আজকের মধ্যে (রাত ৯টার আগে)', 'Today (before 9 PM)']], 'Express' => [['আজকের মধ্যে', 'Today'], ['আগামীকাল সকালের মধ্যে', 'By tomorrow morning']], 'Batch' => [['২–৩ দিনের মধ্যে', 'Within 2–3 days'], ['এই সপ্তাহের মধ্যে', 'Within this week']]];
$feeFor = function (string $dest, string $type) use ($rates) {
    $d = mb_strtolower(trim($dest));
    if ($d === '') return null;
    foreach ($rates as $r) foreach ([$r['dest_bn'], $r['dest_en']] as $nm) {
        $nm = mb_strtolower($nm);
        if ($nm !== '' && (str_contains($d, $nm) || str_contains($nm, $d))) { $f = $r[strtolower($type) . '_fee']; return $f !== null ? [(float)$f, $r] : null; }
    }
    return null;
};
if (is_post()) {
    csrf_check(); require_login();
    $photo = save_upload('photo', 'uploads/parcels');
    $type = in_array(input('dtype'), ['Instant', 'Express', 'Batch'], true) ? input('dtype') : 'Instant';
    if (!$photo) { flash(tb('প্যাক করা পার্সেলের ছবি দিতে হবে।', 'A photo of the packed parcel is required.'), 'err'); redirect(url('parcel')); }
    $fee = $feeFor((string)input('to_place'), $type);
    $pay = in_array(input('pay'), ['bkash', 'rocket', 'upay'], true) ? input('pay') : 'bkash';
    $code = order_code('PCL');
    $meta = [tb('পণ্যের ধরন', 'Product type') => (string)input('ptype'), tb('কোথা থেকে', 'From') => (string)input('from_place'), tb('পিকআপ পয়েন্ট', 'Pickup point') => (string)input('pickup'),
             tb('কোথায়', 'To') => (string)input('to_place'), tb('প্রাপকের নাম', 'Receiver name') => (string)input('rname'), tb('প্রাপকের মোবাইল', 'Receiver mobile') => (string)input('rphone'),
             tb('ডেলিভারির ধরন', 'Delivery type') => $type, tb('সময়', 'Time') => (string)input('time')];
    q('INSERT INTO orders (code, user_id, kind, status, items_json, delivery_fee, total, payment_method, name, phone, address, note, photo, meta_json, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$code, uid(), 'parcel', 'placed', json_encode([['name' => (string)input('details'), 'qty' => 1, 'unit' => '']], JSON_UNESCAPED_UNICODE), $fee[0] ?? 0, $fee[0] ?? 0, $pay, user()['name'], (string)input('phone') ?: user()['phone'], (string)input('to_place'), '', $photo, json_encode($meta, JSON_UNESCAPED_UNICODE), (string)random_int(1000, 9999)]);
    add_order_event((int)db()->lastInsertId(), 'placed');
    flash(tb('বুকিং হয়েছে! অর্ডার আইডি: ', 'Booked! Order ID: ') . $code);
    redirect(url('orders', ['code' => $code]));
}
$jsRates = [];
foreach ($rates as $r) { $row = ['name' => tb($r['dest_bn'], $r['dest_en']), 'Batch' => $r['batch_fee'], 'Express' => $r['express_fee'], 'Instant' => $r['instant_fee']]; $jsRates[$r['dest_bn']] = $row; $jsRates[$r['dest_en']] = $row; }
render_header(tb('পার্সেল পাঠান', 'Send a parcel'));
$reviews = notices('parcel_review');
?>
<div>
  <h1><?= e(tb('হোম টু হোম — পার্সেল পাঠান', 'Home to Home — Send a Parcel')) ?></h1>
  <p class="tagline"><?= e(tb('360Van Express — বাড়ি থেকে বাড়ি ডেলিভারি', '360Van Express — home-to-home delivery')) ?></p>
  <?php if ($reviews): ?><div class="notice" style="padding:.6rem .75rem" data-rotate>
    <?php foreach ($reviews as $k => $rv): ?><a<?= $k ? ' hidden' : '' ?> style="display:flex;gap:.75rem;align-items:center;text-decoration:none;color:inherit"><?php if ($rv['image']): ?><img alt="" src="<?= e(asset($rv['image'])) ?>" style="width:72px;height:72px;object-fit:cover;border-radius:8px;flex-shrink:0"><?php endif; ?><span><span class="demo-badge"><?= e(tb('উদাহরণ', 'Example')) ?></span><span style="display:block;margin:.25rem 0 0"><?= e(L($rv, 'title')) ?></span></span></a><?php endforeach; ?>
  </div><?php endif; ?>
  <p class="notice"><?= e(tb('প্রেরকের বাড়ি থেকে পার্সেল নিয়ে প্রাপকের বাড়িতে পৌঁছে দেওয়া হয় — পিকআপের সময় পার্টনার পার্সেলের ছবি তোলেন আর ওজন দেখেন। পেমেন্ট শুধু অনলাইনে (bKash / Rocket / Upay) — অর্ডার পেজে লেনদেন নম্বর দিন।', "The parcel is picked up from the sender's home and delivered to the receiver's home — at pickup the partner takes a parcel photo and checks the weight. Payment online only (bKash / Rocket / Upay) — submit the transaction number on the Orders page.")) ?></p>
  <p class="notice"><?= e(tb('এই ফর্ম থেকে বুকিং দিলে আসল অর্ডার তৈরি হয় — পার্টনার গ্রহণ করলে যাত্রার আপডেট এখানে দেখবেন। বুকিংয়ের জন্য লগইন লাগবে।', 'Booking from this form creates a real order — once a partner accepts it you will see the journey updates here. Sign-in is needed to book.')) ?></p>
  <section class="card">
    <form method="post" enctype="multipart/form-data" data-parcel data-rates="<?= e(json_encode($jsRates, JSON_UNESCAPED_UNICODE)) ?>"><?= csrf_field() ?>
      <div><p><strong>📦 <?= e(tb('প্যাক করা পার্সেলের পুরো ছবি (আবশ্যক)', 'Full photo of the packed parcel (required)')) ?></strong></p>
        <p class="muted"><?= e(tb('ছবি ছাড়া বুকিং হবে না। পিকআপের সময় পার্টনার আলাদা ছবি তোলেন।', 'A photo is required — no booking without it. The partner takes a separate photo at pickup.')) ?></p>
        <input id="pc-photo" name="photo" accept="image/*" type="file" style="display:none" data-preview="pc-prev"><button type="button" data-photo-btn="pc-photo"><?= e(tb('ছবি দিন', 'Add a photo')) ?></button><div id="pc-prev"></div></div>
      <label><?= e(tb('পণ্যের বিবরণ', 'Product details')) ?><input name="details" required placeholder="<?= e(tb('যেমন: ঘরে বানানো আচার, ২ কেজি', 'e.g. Homemade pickle, 2 kg')) ?>" type="text"></label>
      <label><?= e(tb('পণ্যের ধরন', 'Product type')) ?><select name="ptype"><?php foreach ($types as [$bn, $en]): ?><option value="<?= e($bn) ?>"><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('প্রাপকের নাম', 'Receiver name')) ?><input name="rname" required></label>
      <label><?= e(tb('প্রাপকের মোবাইল', 'Receiver mobile')) ?><input name="rphone" type="tel" required placeholder="01XXXXXXXXX"></label>
      <label><?= e(tb('আপনার মোবাইল', 'Your mobile')) ?><input name="phone" type="tel" value="<?= e(user()['phone'] ?? '') ?>"></label>
      <label><?= e(tb('কোথা থেকে', 'From where')) ?><input name="from_place" value="<?= e(S('area', 'Bheramara')) ?>"></label>
      <label><?= e(tb('পিকআপ পয়েন্ট (যেমন: বাড়ির সামনে, দোকান)', 'Pickup point (e.g. in front of the house, shop)')) ?><input name="pickup" type="text"></label>
      <label><?= e(tb('কোথায়', 'To where')) ?><input name="to_place" required placeholder="<?= e(tb('যেমন: ঈশ্বরদী', 'e.g. Ishwardi')) ?>" type="text" value="<?= e(tb('ঈশ্বরদী', 'Ishwardi')) ?>" list="pc-dests"><datalist id="pc-dests"><?php foreach ($rates as $r): ?><option value="<?= e(tb($r['dest_bn'], $r['dest_en'])) ?>"></option><?php endforeach; ?></datalist></label>
      <fieldset><legend><?= e(tb('ডেলিভারির ধরন', 'Delivery type')) ?></legend><?php foreach (['Express' => ['এক্সপ্রেস', 'Express'], 'Instant' => ['ইনস্ট্যান্ট (দ্রুত)', 'Instant (fast)'], 'Batch' => ['ব্যাচ (সাশ্রয়ী)', 'Batch (cheaper)']] as $k => [$bn, $en]): ?><label class="radio"><input type="radio" value="<?= $k ?>" name="dtype"<?= $k === 'Instant' ? ' checked' : '' ?>><?= e(tb($bn, $en)) ?></label><?php endforeach; ?></fieldset>
      <label><?= e(tb('কত সময়ের মধ্যে', 'Within what time')) ?>
        <?php foreach ($times as $k => $opts): ?><select name="time" data-times="<?= $k ?>"<?= $k === 'Instant' ? '' : ' hidden disabled' ?>><?php foreach ($opts as [$bn, $en]): ?><option value="<?= e($bn) ?>"><?= e(tb($bn, $en)) ?></option><?php endforeach; ?></select><?php endforeach; ?></label>
      <p><strong><?= e(tb('ডেলিভারি চার্জ: ', 'Delivery charge: ')) ?></strong><span data-parcel-fee data-tpl="<?= e(tb('{fee} — আসল রেট টেবিল থেকে ({type} · 360Van): ', '{fee} — from the real rate table ({type} · 360Van): ') . S('area', 'Bheramara') . ' → {dest}') ?>" data-none="<?= e(tb('এই রুট তালিকায় নেই — পার্টনার জানাবেন', 'This route is not in the list — the partner will tell you')) ?>"></span></p>
      <fieldset><legend><?= e(tb('পেমেন্ট পদ্ধতি', 'Payment method')) ?></legend><?php foreach (['bkash' => 'bKash', 'rocket' => 'Rocket', 'upay' => 'Upay'] as $k => $lab): ?><label class="radio"><input type="radio" value="<?= $k ?>"<?= $k === 'bkash' ? ' checked' : '' ?> name="pay"><?= e(tb('অনলাইন পেমেন্ট (' . $lab . ')', 'Online payment (' . $lab . ')')) ?></label><?php endforeach; ?></fieldset>
      <button type="submit"<?= user() ? '' : ' disabled' ?>><?= e(tb('বুক করুন', 'Book')) ?></button>
      <?php if (!user()) echo sign_in_notice('বুক করতে লগইন করুন —', 'Sign in to book —'); ?>
    </form>
  </section>
  <section class="card"><h2><?= e(tb('ডেলিভারি চার্জের তালিকা', 'Delivery charge list')) ?></h2>
    <div class="tbl-wrap"><table><thead><tr><th><?= e(tb('গন্তব্য', 'Destination')) ?></th><th><?= e(tb('ব্যাচ', 'Batch')) ?></th><th><?= e(tb('এক্সপ্রেস', 'Express')) ?></th><th><?= e(tb('ইনস্ট্যান্ট', 'Instant')) ?></th></tr></thead><tbody>
    <?php foreach ($rates as $r): ?><tr><td><?= e(tb($r['dest_bn'], $r['dest_en'])) ?></td><td><?= e(tb($r['batch_bn'], $r['batch_en'])) ?></td><td><?= e(tb($r['express_bn'], $r['express_en'])) ?></td><td><?= e(tb($r['instant_bn'], $r['instant_en'])) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <p class="muted"><?= e(tb('চার্জ আসল রেট টেবিল (360Van v8) অনুযায়ী। তালিকায় না থাকা রুটে চার্জ দেখানো হয় না।', 'Charges follow the real rate table (360Van v8). Routes not in the list show no charge.')) ?></p>
  </section>
</div>
<?php render_footer();
