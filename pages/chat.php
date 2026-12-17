<?php
/** In-app chat threads: order-CODE, shop-ID, sh-ID (second-hand), support-UID. Staff can read every thread. */
$t = preg_replace('~[^a-zA-Z0-9\-]~', '', (string)input('t'));
function chat_allowed(string $t): bool {
    $u = user(); if (!$u || $t === '') return false;
    if (is_staff()) return true;
    if (preg_match('~^order-(.+)$~', $t, $m)) { $o = row('SELECT user_id, shop_id FROM orders WHERE code = ?', [$m[1]]); if (!$o) return false; if ((int)$o['user_id'] === (int)$u['id']) return true; return $o['shop_id'] && (int)val('SELECT owner_id FROM shops WHERE id = ?', [$o['shop_id']]) === (int)$u['id']; }
    if (preg_match('~^support-(\d+)$~', $t, $m)) return (int)$m[1] === (int)$u['id'];
    if (preg_match('~^(shop|sh)-(\d+)(?:-(\d+))?$~', $t, $m)) return true; // buyer ↔ seller threads are open to the two sides
    return false;
}
// buyer ↔ seller threads are per buyer: shop-12 becomes shop-12-<buyer id>
if (user() && preg_match('~^(shop|sh)-(\d+)$~', $t, $m)) {
    $owner = $m[1] === 'shop' ? (int)val('SELECT owner_id FROM shops WHERE id = ?', [$m[2]]) : (int)val('SELECT user_id FROM secondhand WHERE id = ?', [$m[2]]);
    if ($owner !== uid()) redirect(url('chat', ['t' => $t . '-' . uid()]));
}
if (user() && preg_match('~^(shop|sh)-(\d+)-(\d+)$~', $t, $m) && !is_staff()) {
    $owner = $m[1] === 'shop' ? (int)val('SELECT owner_id FROM shops WHERE id = ?', [$m[2]]) : (int)val('SELECT user_id FROM secondhand WHERE id = ?', [$m[2]]);
    if (uid() !== (int)$m[3] && uid() !== $owner) $t = '';
}
if (is_post() && chat_allowed($t)) {
    csrf_check();
    $b = trim((string)input('body'));
    if ($b !== '') {
        q('INSERT INTO chat_messages (thread, sender_id, is_staff, body) VALUES (?,?,?,?)', [$t, uid(), is_staff() ? 1 : 0, mb_substr($b, 0, 2000)]);
        $others = array_diff(array_map('intval', array_column(rows('SELECT DISTINCT sender_id FROM chat_messages WHERE thread = ? AND sender_id IS NOT NULL', [$t]), 'sender_id')), [uid()]);
        if (preg_match('~^(shop|sh)-(\d+)-(\d+)$~', $t, $mm)) { $others[] = $mm[1] === 'shop' ? (int)val('SELECT owner_id FROM shops WHERE id = ?', [$mm[2]]) : (int)val('SELECT user_id FROM secondhand WHERE id = ?', [$mm[2]]); $others[] = (int)$mm[3]; }
        if (preg_match('~^order-(.+)$~', $t, $mm) && ($oo = row('SELECT user_id, shop_id FROM orders WHERE code = ?', [$mm[1]]))) { $others[] = (int)$oo['user_id']; if ($oo['shop_id']) $others[] = (int)val('SELECT owner_id FROM shops WHERE id = ?', [$oo['shop_id']]); }
        if (preg_match('~^support-(\d+)$~', $t, $mm)) $others[] = (int)$mm[1];
        $others = array_unique(array_filter(array_diff($others, [uid()])));
        foreach ($others as $o) notify($o, tb('নতুন মেসেজ', 'New message'), mb_substr($b, 0, 80), 'chat?t=' . $t);
    }
    redirect(url('chat', ['t' => $t]));
}
render_header(tb('চ্যাট', 'Chat'));
$mine = user() ? rows('SELECT thread, MAX(id) AS last FROM chat_messages WHERE thread IN (SELECT DISTINCT thread FROM chat_messages WHERE sender_id = ?) GROUP BY thread ORDER BY last DESC LIMIT 30', [uid()]) : [];
?>
<div>
  <h1><?= e(tb('চ্যাট', 'Chat')) ?></h1>
  <?php if (!user()): echo sign_in_notice('চ্যাট করতে লগইন করুন —', 'Sign in to chat —');
  elseif (!chat_allowed($t)): ?>
    <?= empty_box('কোনো চ্যাট খোলা নেই।', 'No chat is open.', 'অর্ডার পেজ বা পুরনো জিনিসের পেজ থেকে "চ্যাট" চাপলে এখানে চ্যাট খুলবে।', "Tap 'Chat' from the order page or the second-hand page to open a chat here.") ?>
    <?php if ($mine): ?><h2><?= e(tb('আমার চ্যাট', 'My chats')) ?></h2><?php foreach ($mine as $m): ?><a class="order-row" style="display:block;text-decoration:none;color:inherit" href="<?= e(url('chat', ['t' => $m['thread']])) ?>">💬 <?= e($m['thread']) ?></a><?php endforeach; endif; ?>
  <?php else: $msgs = rows('SELECT c.*, u.name, u.email FROM chat_messages c LEFT JOIN users u ON u.id = c.sender_id WHERE c.thread = ? ORDER BY c.id DESC LIMIT 200', [$t]); $msgs = array_reverse($msgs); ?>
    <p class="muted">💬 <?= e($t) ?> · <?= e(tb('চ্যাট স্বয়ংক্রিয়ভাবে মনিটর করা হয়।', 'Chats are monitored automatically.')) ?> <a href="<?= e(url('privacy')) ?>"><?= e(tb('গোপনীয়তা নীতি', 'Privacy')) ?></a></p>
    <div class="chat-box" data-chat-thread data-chat-list>
      <?php if (!$msgs): ?><p class="muted"><?= e(tb('প্রথম মেসেজটি লিখুন।', 'Write the first message.')) ?></p><?php endif; ?>
      <?php foreach ($msgs as $m): ?><div class="chat-msg<?= (int)$m['sender_id'] === uid() ? ' me' : '' ?>"><small><?= e($m['is_staff'] ? tb('সাপোর্ট', 'Support') : ($m['name'] ?: explode('@', (string)$m['email'])[0])) ?> · <?= e(bn_digits(date('d M g:i A', strtotime($m['created_at'])))) ?></small><?= nl2br(e($m['body'])) ?></div><?php endforeach; ?>
    </div>
    <form method="post" style="display:flex;gap:8px;margin-top:10px"><?= csrf_field() ?><input name="body" required placeholder="<?= e(tb('মেসেজ লিখুন…', 'Write a message…')) ?>" style="flex:1" autocomplete="off"><button type="submit"><?= e(tb('পাঠান', 'Send')) ?></button></form>
  <?php endif; ?>
</div>
<?php render_footer();
