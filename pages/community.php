<?php
if (is_post()) {
    csrf_check(); require_login();
    $t = trim((string)input('title')); $b = trim((string)input('body'));
    if ($t !== '' || $b !== '') q('INSERT INTO posts (user_id, title, body) VALUES (?,?,?)', [uid(), mb_substr($t, 0, 190), $b]);
    redirect(url('community'));
}
$posts = rows("SELECT p.*, u.name, u.email FROM posts p LEFT JOIN users u ON u.id = p.user_id WHERE p.status = 'live' ORDER BY p.id DESC LIMIT 100");
render_header(tb('কমিউনিটি', 'Community'));
?>
<div>
  <h1><?= e(tb('কমিউনিটি', 'Community')) ?></h1>
  <p class="muted"><?= e(tb('পাড়ার আলাপ — দামের খবর, দোকানের অভিজ্ঞতা, প্রশ্ন। সবাই পড়তে পারে; লিখতে লগইন করুন।', 'Neighbourhood talk — price news, shop experiences, questions. Everyone can read; sign in to write.')) ?></p>
  <section class="card"><h2><?= e(tb('নতুন পোস্ট', 'New post')) ?></h2>
    <form method="post"><?= csrf_field() ?>
      <label><?= e(tb('শিরোনাম', 'Title')) ?><input name="title" placeholder="<?= e(tb('যেমন: আজ মধ্যবাজারে চালের দাম কত?', 'e.g. What is the price of rice at Madhyabazar today?')) ?>" type="text"></label>
      <label><?= e(tb('লেখা', 'Text')) ?><textarea name="body" rows="3"></textarea></label>
      <button type="submit"<?= user() ? '' : ' disabled' ?>><?= e(tb('পোস্ট করুন', 'Post')) ?></button>
      <?php if (!user()) echo sign_in_notice('লিখতে', 'To write,'); ?>
    </form></section>
  <?php if (!$posts) echo empty_box('এখনো কোনো পোস্ট নেই।', 'No posts yet.', 'প্রথম পোস্টটি দিন — দামের খবর বা প্রশ্ন দিয়ে শুরু করুন।', 'Be the first to post — start with price news or a question.'); ?>
  <?php foreach ($posts as $p): ?>
    <section class="card"><h3 style="margin-top:0"><?= e($p['title']) ?></h3><?php if ($p['body']): ?><p><?= nl2br(e($p['body'])) ?></p><?php endif; ?><p class="muted">👤 <?= e($p['name'] ?: explode('@', (string)$p['email'])[0]) ?> · <?= e(bn_digits(date('d M, g:i A', strtotime($p['created_at'])))) ?></p></section>
  <?php endforeach; ?>
</div>
<?php render_footer();
