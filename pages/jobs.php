<?php
if (is_post() && input('act') === 'post') {
    csrf_check(); require_login();
    $t = trim((string)input('title'));
    if ($t === '') redirect(url('jobs'));
    $st = setting('jobs_moderation', '1') === '1' && !is_staff() ? 'pending' : 'live';
    q('INSERT INTO jobs (user_id, title_bn, title_en, meta_bn, meta_en, description, salary, positions, phone, status) VALUES (?,?,?,?,?,?,?,?,?,?)',
      [uid(), $t, $t, (string)input('meta'), (string)input('meta'), (string)input('description'), (string)input('salary'), max(1, (int)input('positions', 1)), (string)input('phone'), $st]);
    flash($st === 'live' ? tb('পোস্ট প্রকাশিত হয়েছে।', 'Post published.') : tb('পোস্ট জমা হয়েছে — যাচাইয়ের পর প্রকাশ হবে।', 'Post submitted — it will be published after review.'));
    redirect(url('jobs'));
}
$jobs = rows("SELECT * FROM jobs WHERE status = 'live' ORDER BY is_demo, id DESC");
$real = array_values(array_filter($jobs, fn($j) => !$j['is_demo']));
$view = (int)input('id');
render_header(tb('চাকরি', 'Jobs'));
?>
<div>
  <h1>💼 <?= e(tb('চাকরি', 'Jobs')) ?></h1>
  <p class="muted"><?= e(tb('যেসব দোকানে লোক লাগবে — পোস্ট দেখুন, আবেদন করুন।', 'Shops hiring staff — view posts, apply.')) ?></p>
  <?php if (!$real): ?><p class="muted"><?= e(tb('এখনো আসল চাকরির পোস্ট নেই — নিচের কার্ডে ডেমো উদাহরণ দেখুন; আসল পোস্ট এলে এখানে দেখাবে।', 'No real open jobs yet — see the demo examples from the cards below; real posts will show here when they arrive.')) ?></p><?php endif; ?>
  <div class="rates-tools">
    <div class="tool-row"><span aria-hidden="true">📋</span><div><strong><?= e(tb('১. পোস্ট দেখুন', '1. View posts')) ?></strong><p class="muted"><?= e(tb('বেতন, এলাকা আর কাজের ধরন দেখে নিন।', 'Check the salary, area and type of work.')) ?></p></div></div>
    <div class="tool-row"><span aria-hidden="true">📨</span><div><strong><?= e(tb('২. আবেদন করুন', '2. Apply')) ?></strong><p class="muted"><?= e(tb('পোস্টের ভেতর থেকেই আবেদন — শুধু নাম আর অভিজ্ঞতা লিখুন।', 'Apply from inside the post — just write your name and experience.')) ?></p></div></div>
    <div class="tool-row"><span aria-hidden="true">🤝</span><div><strong><?= e(tb('৩. দোকান জানাবে', '3. The shop will let you know')) ?></strong><p class="muted"><?= e(tb('গ্রহণ হলে কাজ শেষে রেটিং দেওয়া যাবে।', 'Once accepted, the work can be rated when it is done.')) ?></p></div></div>
  </div>
  <div class="job-cards">
    <a class="job-card" href="#list"><img alt="" loading="lazy" src="<?= e(asset('images/cat-essentials.jpg')) ?>"><span><?= e(tb('সেলসম্যান দরকার', 'Salesman needed')) ?></span></a>
    <a class="job-card" href="#list"><img alt="" loading="lazy" src="<?= e(asset('images/hero.jpg')) ?>"><span><?= e(tb('সেলসম্যান হিসেবে আবেদন', 'Apply as a salesman')) ?></span></a>
    <a class="job-card" href="#post"><img alt="" loading="lazy" src="<?= e(asset('images/cat-vegetables.jpg')) ?>"><span><?= e(tb('চাকরির পোস্ট দিন', 'Post a job')) ?></span></a>
  </div>
  <h2 id="list"><?= e(tb('চলমান পোস্ট', 'Open posts')) ?></h2>
  <?php foreach ($jobs as $j): ?>
    <section class="card"><h3 style="margin-top:0"><?= e(L($j, 'title')) ?> <?php if ($j['is_demo']): ?><span class="demo-badge">DEMO</span><?php endif; ?></h3>
      <p class="muted"><?= e(L($j, 'meta')) ?><?= $j['salary'] ? ' · ' . e(tb('বেতন', 'Salary')) . ': ' . e($j['salary']) : '' ?><?= $j['positions'] > 1 ? ' · ' . e(tb(n($j['positions']) . ' জন', n($j['positions']) . ' persons')) : '' ?></p>
      <?php if ($j['description']): ?><p><?= nl2br(e($j['description'])) ?></p><?php endif; ?>
      <?php if (!$j['is_demo']): ?><button type="button" data-toggle-next><?= e(tb('আবেদন করুন', 'Apply')) ?></button>
      <form method="post" action="<?= e(url('api')) ?>" hidden><?= csrf_field() ?><input type="hidden" name="act" value="job_apply"><input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
        <label><?= e(tb('আপনার নাম', 'Your name')) ?><input name="name" required value="<?= e(user()['name'] ?? '') ?>"></label>
        <label><?= e(tb('অভিজ্ঞতা', 'Experience')) ?><textarea name="experience" rows="2"></textarea></label>
        <label><?= e(tb('মোবাইল', 'Mobile')) ?><input name="phone" type="tel" value="<?= e(user()['phone'] ?? '') ?>"></label>
        <button type="submit"><?= e(tb('আবেদন পাঠান', 'Send application')) ?></button></form><?php endif; ?>
    </section>
  <?php endforeach; ?>
  <section class="card" id="post"><h2><?= e(tb('চাকরির পোস্ট দিন', 'Post a job')) ?></h2>
    <?php if (!user()): echo sign_in_notice('পোস্ট দিতে লগইন করুন —', 'Sign in to post —'); else: ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="post">
      <label><?= e(tb('পদ', 'Position')) ?><input name="title" required placeholder="<?= e(tb('যেমন: সেলসম্যান দরকার', 'e.g. Salesman wanted')) ?>"></label>
      <label><?= e(tb('দোকান · জায়গা · কতজন', 'Shop · place · how many')) ?><input name="meta" placeholder="<?= e(tb('মুদি দোকান · ভেড়ামারা বাজার · ১ জন', 'Grocery shop · Bheramara Bazar · 1 person')) ?>"></label>
      <label><?= e(tb('বেতন', 'Salary')) ?><input name="salary"></label>
      <label><?= e(tb('কতজন', 'Positions')) ?><input name="positions" type="number" min="1" value="1"></label>
      <label><?= e(tb('বিস্তারিত', 'Details')) ?><textarea name="description" rows="3"></textarea></label>
      <label><?= e(tb('যোগাযোগ মোবাইল (শুধু অ্যাডমিন দেখবে)', 'Contact mobile (only admin sees it)')) ?><input name="phone" type="tel"></label>
      <button type="submit"><?= e(tb('পোস্ট করুন', 'Post')) ?></button></form>
    <?php endif; ?></section>
</div>
<?php render_footer();
