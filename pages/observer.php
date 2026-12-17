<?php
render_header(tb('অবজারভার', 'Observer'));
$u = user();
$tasks = rows("SELECT t.*, m.name_bn AS m_bn, m.name_en AS m_en FROM observer_tasks t LEFT JOIN markets m ON m.id = t.market_id WHERE t.status IN ('open','taken') ORDER BY t.id DESC");
?>
<div>
  <h1><?= e(tb('অবজারভার', 'Observer')) ?></h1>
  <p class="muted"><?= e(tb('দাম যাচাইয়ের কাজ — অ্যাডমিন কাজ দেয়, অবজারভার নিয়ে শেষ করে। আসল যাচাই হয় দাম জানানোর পেজ থেকে।', 'Price-checking work — the admin gives tasks, an Observer takes and finishes them. The real checking happens from the report-a-price page.')) ?></p>
  <section class="card"><h2><?= e(tb('আমার পয়েন্ট', 'My Points')) ?></h2>
  <?php if (!$u): ?><p class="muted"><?= e(tb('পয়েন্ট দেখতে লগইন করুন।', 'Sign in to see points.')) ?> <a href="<?= e(url('auth', ['next' => url('observer')])) ?>"><?= e(tb('লগইন', 'Sign in')) ?></a></p>
  <?php else: ?>
    <div class="kpi-row"><div class="kpi"><b>🪙 <?= n($u['points']) ?></b><span><?= e(tb('মোট পয়েন্ট', 'Total points')) ?></span></div><div class="kpi"><b><?= n(val("SELECT COUNT(*) FROM price_reports WHERE user_id=? AND status='verified'", [uid()])) ?></b><span><?= e(tb('যাচাইকৃত রিপোর্ট', 'Verified reports')) ?></span></div><div class="kpi"><b><?= n(val("SELECT COUNT(*) FROM price_reports WHERE user_id=? AND status='pending'", [uid()])) ?></b><span><?= e(tb('যাচাই চলছে', 'Pending')) ?></span></div></div>
    <p class="muted"><?= e(tb('পয়েন্টের এখনো টাকার মূল্য নেই।', 'Points have no cash value yet.')) ?></p>
    <?php $led = rows('SELECT * FROM points_ledger WHERE user_id = ? ORDER BY id DESC LIMIT 20', [uid()]); if ($led): ?><table class="simple"><?php foreach ($led as $l): ?><tr><td><?= e(bn_digits(date('d M', strtotime($l['created_at'])))) ?></td><td><?= e($l['reason']) ?></td><td>+<?= n($l['points']) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
  <?php endif; ?></section>
  <h2><?= e(tb('কাজের তালিকা', 'Task list')) ?></h2>
  <?php if (!$tasks) echo empty_box('এখনো কোনো কাজ নেই।', 'No tasks yet.', 'অ্যাডমিন কাজ দিলে এখানে দেখাবে।', 'Tasks will appear here once the admin gives them.'); ?>
  <?php foreach ($tasks as $tk): ?>
    <section class="card"><h3 style="margin-top:0"><?= e($tk['title']) ?></h3><p class="muted">📍 <?= e(tb($tk['m_bn'] ?? '', $tk['m_en'] ?? '')) ?> · 🪙 +<?= n($tk['points']) ?><?= $tk['due_date'] ? ' · ' . e(short_date($tk['due_date'])) : '' ?></p><?php if ($tk['details']): ?><p><?= nl2br(e($tk['details'])) ?></p><?php endif; ?>
      <?php if ($tk['status'] === 'open'): ?><form method="post" action="<?= e(url('api')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="task_take"><input type="hidden" name="id" value="<?= (int)$tk['id'] ?>"><button type="submit"><?= e(tb('কাজটি নিন', 'Take this task')) ?></button></form>
      <?php elseif ((int)$tk['assigned_to'] === uid()): ?><a href="<?= e(url('report')) ?>"><button type="button">📸 <?= e(tb('দাম জানিয়ে শেষ করুন', 'Finish by reporting prices')) ?></button></a><?php else: ?><span class="status-pill"><?= e(tb('অন্য কেউ নিয়েছেন', 'Taken by someone')) ?></span><?php endif; ?></section>
  <?php endforeach; ?>
</div>
<?php render_footer();
