<?php
$u = user();
$list = $u ? rows('SELECT * FROM notifications WHERE (user_id = ? OR (user_id IS NULL AND created_at >= ?)) ORDER BY id DESC LIMIT 100', [$u['id'], date('Y-m-d H:i:s', strtotime($u['created_at']) - 30 * 86400)]) : rows('SELECT * FROM notifications WHERE user_id IS NULL ORDER BY id DESC LIMIT 30');
if ($u) q('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$u['id']]);
render_header(tb('নোটিফিকেশন', 'Notifications'));
?>
<div>
  <div style="display:flex;align-items:center;gap:.6rem;margin:.5rem 0 .25rem"><a href="javascript:history.back()"><button type="button" aria-label="<?= e(tb('ফিরুন', 'Back')) ?>">←</button></a><div><h1 style="margin:0"><?= e(tb('নোটিফিকেশন', 'Notifications')) ?></h1><p class="muted" style="margin:.1rem 0 0"><?= e(tb('অর্ডার · পেমেন্ট · দামের খবর · অফার · সাপোর্ট', 'Orders · Payments · Price news · Offers · Support')) ?></p></div></div>
  <?php if (!$list): ?><div class="notif-empty"><div class="empty-ring" aria-hidden="true">🔕</div><h3 style="margin:0 0 .4rem"><?= e(tb('এখনো কোনো নোটিফিকেশন নেই', 'No notifications yet')) ?></h3><p class="muted" style="margin:0"><?= e(tb('অর্ডার, পেমেন্ট, দামের খবর, নতুন অফার বা সাপোর্টের জবাব এলে এখানে দেখাবে।', 'Orders, payments, price news, new offers or support replies will show up here when they arrive.')) ?></p></div>
  <?php else: foreach ($list as $nt): ?>
    <a class="order-row" href="<?= e($nt['link'] ? route_link($nt['link']) : '#') ?>" style="display:block;text-decoration:none;color:inherit<?= !$nt['is_read'] && $nt['user_id'] ? ';border-color:var(--accent)' : '' ?>"><div class="orh"><strong><?= e($nt['title']) ?></strong><span class="muted"><?= e(bn_digits(date('d M, g:i A', strtotime($nt['created_at'])))) ?></span></div><?php if ($nt['body']): ?><span class="muted"><?= e($nt['body']) ?></span><?php endif; ?></a>
  <?php endforeach; endif; ?>
</div>
<?php render_footer();
