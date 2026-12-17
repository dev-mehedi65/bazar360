<?php
if (is_post()) {
    csrf_check(); require_login();
    if (input('act') === 'sold') { q("UPDATE secondhand SET status = 'sold' WHERE id = ? AND user_id = ?", [(int)input('id'), uid()]); redirect(url('secondhand')); }
    $title = trim((string)input('title'));
    if ($title === '') { flash(tb('জিনিসের নাম দিন।', 'Enter the item name.'), 'err'); redirect(url('secondhand')); }
    $photos = save_uploads('photos', 'uploads/secondhand');
    $st = setting('secondhand_moderation', '0') === '1' ? 'pending' : 'live';
    q('INSERT INTO secondhand (user_id, title, details, price, market_id, photos_json, status) VALUES (?,?,?,?,?,?,?)',
      [uid(), mb_substr($title, 0, 190), (string)input('details'), input('price') !== '' ? (float)input('price') : null, (int)input('market_id') ?: null, json_encode($photos), $st]);
    flash($st === 'live' ? tb('বিজ্ঞাপন প্রকাশিত হয়েছে।', 'Ad published.') : tb('বিজ্ঞাপন জমা হয়েছে — যাচাইয়ের পর প্রকাশ হবে।', 'Ad submitted — it will be published after review.'));
    redirect(url('secondhand'));
}
$one = (int)input('id');
render_header(tb('পুরনো জিনিস', 'Second-hand'));
$ads = rows("SELECT s.*, m.name_bn AS m_bn, m.name_en AS m_en FROM secondhand s LEFT JOIN markets m ON m.id = s.market_id WHERE s.status = 'live' ORDER BY s.is_demo, s.id DESC");
$real = array_values(array_filter($ads, fn($a) => !$a['is_demo']));
$demo = array_values(array_filter($ads, fn($a) => $a['is_demo']));
$title = fn($a) => LANG === 'en' && $a['title_en'] ? $a['title_en'] : $a['title'];
?>
<div>
  <h1><?= e(tb('পুরনো জিনিস — কেনা ও বেচা', 'Second-hand — Buy & Sell')) ?></h1>
  <p class="muted"><?= e(tb('ব্যবহৃত জিনিস কিনুন ও বেচুন। জায়গা বাজারের নাম দিয়ে দেওয়া হয় — ঠিকানা বা লোকেশন কখনো আন্দাজ করা হয় না।', 'Buy and sell used items. Location is given by market name — addresses or coordinates are never guessed.')) ?></p>
  <p class="muted"><?= e(tb('কেনা হয় চ্যাটে — বিজ্ঞাপনে চাপ দিয়ে বিক্রেতার সাথে কথা বলুন; এখানে ফোন নম্বর দেখানো হয় না। দাম ঠিক হলে দেখা করে জিনিস নিন।', 'Buying happens over chat — tap an ad and talk to the seller; no phone number is shown here. Agree on a price, then meet and collect the item.')) ?></p>
  <?php if ($one && ($a = row("SELECT s.*, m.name_bn AS m_bn, m.name_en AS m_en FROM secondhand s LEFT JOIN markets m ON m.id = s.market_id WHERE s.id = ? AND s.status IN ('live','sold')", [$one]))): $ph = json_decode($a['photos_json'] ?: '[]', true) ?: []; ?>
  <section class="card">
    <?php foreach ($ph as $p): ?><img src="<?= e(asset($p)) ?>" alt="" style="width:100%;max-height:300px;object-fit:cover;border-radius:12px;margin-bottom:8px"><?php endforeach; ?>
    <h2><?= e($title($a)) ?> <?php if ($a['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?><?php if ($a['status'] === 'sold'): ?> <span class="status-pill cancelled"><?= e(tb('বিক্রি হয়ে গেছে', 'Sold')) ?></span><?php endif; ?></h2>
    <p class="food-price" style="font-size:1.3rem"><?= $a['price'] !== null ? money($a['price']) : e(tb('দরদাম সাপেক্ষে', 'Negotiable')) ?></p>
    <?php if ($a['details']): ?><p><?= nl2br(e($a['details'])) ?></p><?php endif; ?>
    <?php if ($a['m_bn']): ?><p class="muted">📍 <?= e(tb($a['m_bn'], $a['m_en'])) ?></p><?php endif; ?>
    <?php if (!$a['is_demo'] && $a['user_id'] && (int)$a['user_id'] !== uid()): ?><a href="<?= e(url('chat', ['t' => 'sh-' . $a['id']])) ?>"><button type="button">💬 <?= e(tb('বিক্রেতার সাথে চ্যাট', 'Chat with the seller')) ?></button></a><?php endif; ?>
    <?php if ((int)$a['user_id'] === uid() && $a['status'] === 'live'): ?><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="sold"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button type="submit"><?= e(tb('বিক্রি হয়ে গেছে চিহ্নিত করুন', 'Mark as sold')) ?></button></form><?php endif; ?>
    <p><a href="<?= e(url('secondhand')) ?>"><?= e(tb('← সব বিজ্ঞাপন', '← All ads')) ?></a></p>
  </section>
  <?php endif; ?>
  <section class="card" id="post"><h2>♻️ <?= e(tb('বিক্রি করুন — বিজ্ঞাপন দিন', 'Sell — post an ad')) ?></h2>
    <?php if (!user()) echo sign_in_notice('বিজ্ঞাপন দিতে লগইন করুন —', 'Sign in to post an ad —'); ?>
    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
      <label><?= e(tb('জিনিসের নাম', 'Item name')) ?><input name="title" required type="text"></label>
      <label><?= e(tb('বিস্তারিত', 'Details')) ?><input name="details" placeholder="<?= e(tb('অবস্থা, কত দিনের পুরনো, কোনো সমস্যা থাকলে লিখুন', 'Write the condition, age, and any problems')) ?>" type="text"></label>
      <label><?= e(tb('দাম (৳, দরদাম হলে খালি রাখুন)', 'Price (৳, leave blank if negotiable)')) ?><input name="price" min="0" step="any" type="number"></label>
      <label><?= e(tb('কোন বাজারের কাছে (জায়গার নাম)', 'Near which market (place name)')) ?><select name="market_id"><option value=""><?= e(tb('বাজার বেছে নিন', 'Choose a market')) ?></option><?php foreach (markets() as $m): ?><option value="<?= (int)$m['id'] ?>"><?= e(L($m, 'name')) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('ছবি (একাধিক দিতে পারেন)', 'Photos (you can add more than one)')) ?><input name="photos[]" accept="image/*" multiple type="file" data-preview="sh-prev"></label><div id="sh-prev"></div>
      <button type="submit"<?= user() ? '' : ' disabled' ?>><?= e(tb('বিজ্ঞাপন প্রকাশ করুন', 'Publish ad')) ?></button>
    </form></section>
  <h2>🛒 <?= e(tb('কিনুন — চলমান বিজ্ঞাপন', 'Buy — live ads')) ?></h2>
  <?php if ($real): ?>
  <div class="food-grid"><?php foreach ($real as $a): $ph = json_decode($a['photos_json'] ?: '[]', true) ?: []; ?>
    <article class="food-card"><img class="sh-demo-photo" alt="" loading="lazy" src="<?= e(asset($ph[0] ?? 'images/cat-essentials.jpg')) ?>"><span class="food-name"><?= e($title($a)) ?></span><span class="muted"><?= e(tb($a['m_bn'] ?? '', $a['m_en'] ?? '')) ?></span><span class="food-price"><?= $a['price'] !== null ? money($a['price']) : e(tb('দরদাম সাপেক্ষে', 'Negotiable')) ?></span><a class="mcard-cta" href="<?= e(url('secondhand', ['id' => $a['id']])) ?>"><?= e(tb('দেখুন', 'View')) ?></a></article>
  <?php endforeach; ?></div>
  <?php else: echo empty_box('এখনো কোনো বিজ্ঞাপন নেই।', 'No ads yet.', 'প্রথম বিজ্ঞাপনটি আপনিই দিন।', 'Post the first ad yourself.'); endif; ?>
  <?php if ($demo): ?><p class="demo-notice"><?= e(tb('ডেমো উদাহরণ:', 'Demo examples:')) ?></p><div class="food-grid hrail"><?php foreach ($demo as $a): $ph = json_decode($a['photos_json'] ?: '[]', true) ?: []; ?>
    <article class="food-card"><span class="demo-badge">DEMO</span><img class="sh-demo-photo" alt="" loading="lazy" src="<?= e(asset($ph[0] ?? '')) ?>"><span class="food-name"><?= e($title($a)) ?></span><span class="food-price"><?= money($a['price']) ?></span><a class="mcard-cta" href="<?= e(url('secondhand', ['id' => $a['id']])) ?>"><?= e(tb('দেখুন', 'View')) ?></a></article><?php endforeach; ?></div><?php endif; ?>
</div>
<?php render_footer();
