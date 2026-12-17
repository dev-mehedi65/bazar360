<?php
$mid = current_market_id();
if (is_post()) {
    csrf_check();
    require_login();
    $name = trim((string)input('item_name'));
    $price = (float)en_digits((string)input('price'));
    $priceMax = input('price_max') !== '' ? (float)en_digits((string)input('price_max')) : null;
    $market = (int)input('market_id') ?: $mid;
    $photo = save_upload('photo', 'uploads/reports');
    $video = save_upload('video', 'uploads/reports', true);
    if ($name === '' || $price <= 0) flash(tb('পণ্যের নাম আর দাম দিন।', 'Enter the product name and price.'), 'err');
    elseif (!$photo) flash(tb('ছবি দিতে হবে — ছবিই দামের প্রমাণ।', 'A photo is required — the photo is the proof of the price.'), 'err');
    else {
        $item = row('SELECT id FROM items WHERE name_bn = ? OR name_en = ? LIMIT 1', [$name, $name]);
        $auto = setting('auto_verify_reports', '0') === '1';
        q('INSERT INTO price_reports (item_id, item_name, market_id, user_id, price_min, price_max, photo, video, status, reported_on) VALUES (?,?,?,?,?,?,?,?,?,CURDATE())',
          [$item['id'] ?? null, $name, $market, uid(), $price, $priceMax, $photo, $video, $auto && $item ? 'verified' : 'pending']);
        if ($auto && $item) add_points(uid(), (int)setting('report_points', '5'), 'Price report #' . db()->lastInsertId());
        flash($auto && $item ? tb('দাম প্রকাশিত হয়েছে — পয়েন্ট যোগ হয়েছে!', 'Price published — points added!') : tb('ধন্যবাদ! যাচাইয়ের পর প্রকাশ হবে আর পয়েন্ট যোগ হবে।', 'Thank you! It will be published and points added after verification.'));
        redirect(url('prices', ['tab' => 'mine']));
    }
    redirect(url('report'));
}
render_header(tb('দাম জানান', 'Report price'));
$items = rows('SELECT name_bn, name_en, unit FROM items WHERE active = 1 ORDER BY sort');
$m = market($mid);
?>
<div>
  <p><a class="link-button" href="<?= e(url()) ?>"><?= e(tb('← ফিরুন', '← Back')) ?></a></p>
  <h1>📸 <?= e(tb('স্মার্ট দাম জানান', 'Smart Report a Price')) ?></h1>
  <p class="muted"><?= e(tb('সব এক স্ক্রিনে — ছবি তুলুন, পণ্যের নাম আর দাম লিখুন; যেকোনো জায়গা থেকে ফিরে যেতে পারবেন।', 'Everything on one screen — take a photo, write the product name and price; you can go back from anywhere.')) ?></p>
  <?php if (!user()) echo sign_in_notice('দাম জানাতে লগইন করুন —', 'Sign in to report a price —'); ?>
  <section class="card">
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
      <div style="margin-bottom:12px">
        <span style="display:block;margin-bottom:4px">📷 <?= e(tb('বাজারের ছবি তুলুন', 'Take a photo of the market')) ?></span>
        <p class="muted" style="margin:0 0 8px"><?= e(tb('ছবিই দামের প্রমাণ — পণ্য আর দামের ট্যাগ যেন দেখা যায়।', 'The photo is the proof of the price — make sure the product and price tag can be seen.')) ?></p>
        <div style="display:flex;gap:8px">
          <button type="button" style="flex:1 1 0%;padding:14px 8px;font-size:16px" data-photo-btn="rp-cam">📸 <?= e(tb('ছবি তুলুন', 'Take a photo')) ?></button>
          <button type="button" style="flex:1 1 0%;padding:14px 8px;font-size:16px" data-photo-btn="rp-gal">🖼️ <?= e(tb('গ্যালারি থেকে নিন', 'Choose from gallery')) ?></button>
        </div>
        <input id="rp-cam" name="photo" accept="image/*" capture="environment" type="file" style="display:none" data-preview="rp-prev">
        <input id="rp-gal" accept="image/*" type="file" style="display:none" data-preview="rp-prev" onchange="var c=document.getElementById('rp-cam');var dt=new DataTransfer();if(this.files[0])dt.items.add(this.files[0]);c.files=dt.files;">
        <div id="rp-prev"></div>
      </div>
      <label><?= e(tb('পণ্যের নাম', 'Product name')) ?><input name="item_name" list="rp-items" placeholder="<?= e(tb('যেমন: নতুন আলু', 'e.g. New potatoes')) ?>" required type="text"><datalist id="rp-items"><?php foreach ($items as $i): ?><option value="<?= e($i['name_bn']) ?>"><?= e(($i['name_en'] ?: $i['name_bn']) . ' (' . $i['unit'] . ')') ?></option><?php endforeach; ?></datalist></label>
      <div style="display:flex;gap:8px">
        <label style="flex:1"><?= e(tb('দাম (৳ / কেজি)', 'Price (৳ / kg)')) ?><input name="price" inputmode="decimal" min="0" step="0.01" placeholder="<?= e(tb('যেমন: ৬৫', 'e.g. 65')) ?>" required type="number"></label>
        <label style="flex:1"><?= e(tb('সর্বোচ্চ দাম (ঐচ্ছিক)', 'Highest price (optional)')) ?><input name="price_max" inputmode="decimal" min="0" step="0.01" type="number"></label>
      </div>
      <label><?= e(tb('কোন বাজার', 'Which market')) ?><select name="market_id"><?php foreach (markets() as $mk): ?><option value="<?= (int)$mk['id'] ?>"<?= (int)$mk['id'] === $mid ? ' selected' : '' ?>><?= e(L($mk, 'name')) ?></option><?php endforeach; ?></select></label>
      <p><button type="button" data-gps>📍 <?= e(tb('GPS দিয়ে খুঁজুন', 'Locate by GPS')) ?></button></p>
      <label><?= e(tb('ভিডিও (ঐচ্ছিক প্রমাণ — আপলোড)', 'Video (optional proof — upload)')) ?><input name="video" accept="video/*" type="file"></label>
      <p class="muted"><?= e(setting('auto_verify_reports', '0') === '1'
        ? tb('জমা দিলেই দাম আজকের দামে প্রকাশ হবে আর ' . n(setting('report_points', '5')) . ' পয়েন্ট যোগ হবে।', 'Once submitted the price is published to today\'s prices at once and ' . n(setting('report_points', '5')) . ' points are added.')
        : tb('যাচাই: জমা দেওয়ার পর অ্যাডমিন/মডারেটর ছবি আর দাম দেখে নেবেন; ঠিক থাকলে আজকের দামে প্রকাশ হবে আর আপনার অ্যাকাউন্টে ' . n(setting('report_points', '5')) . ' পয়েন্ট যোগ হবে।', "Verification: after you submit, an admin/moderator checks the photo and price; if correct it is published to today's prices and " . n(setting('report_points', '5')) . ' points are added to your account.')) ?></p>
      <p style="display:flex;gap:8px"><a href="<?= e(url()) ?>"><button type="button">← <?= e(tb('ফিরুন', 'Back')) ?></button></a><button type="submit" style="flex:1 1 0%"<?= user() ? '' : ' disabled' ?>><?= e(tb('দাম জমা দিন · +' . n(setting('report_points', '5')) . ' পয়েন্ট', 'Submit price · +' . n(setting('report_points', '5')) . ' points')) ?></button></p>
    </form>
  </section>
  <?php if ($m): ?><p class="muted">📍 <?= e(tb('বর্তমান বাজার', 'Current market')) ?>: <strong><?= e(L($m, 'name')) ?></strong></p><?php endif; ?>
</div>
<?php render_footer();
