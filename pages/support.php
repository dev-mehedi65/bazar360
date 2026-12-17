<?php
if (is_post()) {
    csrf_check(); require_login();
    $msg = trim((string)input('message'));
    if ($msg !== '') q('INSERT INTO tickets (user_id, category, order_code, message) VALUES (?,?,?,?)', [uid(), in_array(input('category'), ['order', 'delivery', 'payment', 'pin', 'other'], true) ? input('category') : 'other', (string)input('order_code'), $msg]);
    flash(tb('অভিযোগ পাঠানো হয়েছে।', 'Complaint sent.'));
    redirect(url('support') . '#my');
}
$cat = (string)input('c');
$faqs = rows('SELECT * FROM faqs WHERE active = 1' . ($cat ? ' AND category = ?' : '') . ' ORDER BY sort, id', $cat ? [$cat] : []);
$cats = ['order' => ['📦', 'অর্ডার', 'Orders'], 'delivery' => ['🚚', 'ডেলিভারি', 'Delivery'], 'payment' => ['💰', 'টাকা', 'Money'], 'pin' => ['🔑', 'PIN / লগইন', 'PIN / Login'], 'other' => ['💬', 'অন্য কিছু', 'Something else']];
$st = ['open' => tb('পেয়েছি', 'Received'), 'in_progress' => tb('দেখা হচ্ছে', 'Being checked'), 'resolved' => tb('সমাধান হয়েছে', 'Resolved')];
render_header(tb('সাহায্য কেন্দ্র', 'Help Centre'));
?>
<div class="ghorer-page">
  <h1><?= e(tb('সাহায্য কেন্দ্র', 'Help Centre')) ?></h1>
  <p class="muted"><?= e(tb('জবাব খুঁজুন, অথবা অভিযোগ জানান — আপনার অভিযোগের অবস্থা নিচে সবসময় দেখা যাবে।', 'Find an answer, or make a complaint — the status of your complaint can always be seen below.')) ?></p>
  <section class="card ghorer-chat"><div class="ghorer-chat-head"><div class="ghorer-chat-av">B360</div><div><b><?= e(setting('site_name', 'BAZAR360')) ?> <?= e(tb('সাপোর্ট', 'Support')) ?></b><span class="ghorer-online">● <?= e(tb('অনলাইন', 'Online')) ?></span></div><a href="<?= e(url('chat', ['t' => 'support-' . (uid() ?? 0)])) ?>"><button type="button">💬 <?= e(tb('চ্যাট করুন', 'Chat')) ?></button></a></div>
    <p><?= e(tb('অর্ডার, ডেলিভারি বা দাম নিয়ে যেকোনো প্রশ্ন করুন — চ্যাটে লিখলেই সাপোর্ট দেখবে।', 'Ask any question about orders, delivery or prices — support sees it as soon as you write in the chat.')) ?></p>
    <?php if (setting('support_phone')): ?><p>📞 <a href="tel:<?= e(setting('support_phone')) ?>"><?= e(setting('support_phone')) ?></a></p><?php else: ?><p class="muted"><?= e(tb('ফোন নম্বর এখনো ঠিক হয়নি — চ্যাট আর নিচের অভিযোগ ফরমই যোগাযোগের পথ।', 'The phone number is not set yet — chat and the complaint form below are the ways to contact us.')) ?></p><?php endif; ?>
    <?php if (setting('support_email')): ?><p>✉️ <a href="mailto:<?= e(setting('support_email')) ?>"><?= e(setting('support_email')) ?></a></p><?php endif; ?>
  </section>
  <p class="muted"><a href="<?= e(url('privacy')) ?>"><?= e(tb('গোপনীয়তা নীতি', 'Privacy Policy')) ?></a></p>
  <section class="card"><label><?= e(tb('সমস্যা লিখে খুঁজুন', 'Search by writing the problem')) ?><input class="help-search" placeholder="<?= e(tb('যেমন: ফেরত, টাকা, PIN…', 'e.g. return, money, PIN…')) ?>" data-filter-input=".faq-item"></label></section>
  <section class="card"><h2><?= e(tb('বিভাগ অনুযায়ী দেখুন', 'Browse by category')) ?></h2><div class="help-tiles">
    <?php foreach ($cats as $k => [$ic, $bn, $en]): ?><a class="help-tile<?= $cat === $k ? ' on' : '' ?>" href="<?= e(url('support', $cat === $k ? [] : ['c' => $k])) ?>#faq" style="text-decoration:none;color:inherit"><span class="help-tile-icon"><?= $ic ?></span><span><?= e(tb($bn, $en)) ?></span></a><?php endforeach; ?>
  </div></section>
  <section class="card" id="faq"><h2><?= e(tb('সাধারণ প্রশ্ন', 'Common questions')) ?></h2>
    <?php foreach ($faqs as $f): ?><div class="faq-item"><button type="button" class="faq-q"><span><?= e(L($f, 'q')) ?></span><span>▸</span></button><div class="faq-a" hidden><p><?= nl2br(e(L($f, 'a'))) ?></p></div></div><?php endforeach; ?>
    <?php if (!$faqs) echo empty_box('এই বিভাগে প্রশ্ন নেই', 'No questions in this category'); ?>
  </section>
  <section class="card" id="my"><h2><?= e(tb('অভিযোগ জানান', 'Make a complaint')) ?></h2>
  <?php if (!user()): ?><p><?= e(tb('অভিযোগ জানাতে লগইন করুন —', 'Log in to make a complaint —')) ?> <a href="<?= e(url('auth', ['next' => url('support')])) ?>"><?= e(tb('লগইন / অ্যাকাউন্ট', 'Login / Account')) ?></a></p>
  <?php else: ?>
    <form method="post"><?= csrf_field() ?>
      <label><?= e(tb('বিভাগ', 'Category')) ?><select name="category"><?php foreach ($cats as $k => [$ic, $bn, $en]): ?><option value="<?= $k ?>"><?= e($ic . ' ' . tb($bn, $en)) ?></option><?php endforeach; ?></select></label>
      <label><?= e(tb('অর্ডার আইডি (থাকলে)', 'Order ID (if any)')) ?><input name="order_code"></label>
      <label><?= e(tb('কী হয়েছে', 'What happened')) ?><textarea name="message" rows="3" required></textarea></label>
      <button type="submit"><?= e(tb('পাঠান', 'Send')) ?></button></form>
    <?php foreach (rows('SELECT * FROM tickets WHERE user_id = ? ORDER BY id DESC LIMIT 30', [uid()]) as $tk): ?>
      <div class="order-row"><div class="orh"><strong>#<?= n($tk['id']) ?> <?= e(tb($cats[$tk['category']][1] ?? '', $cats[$tk['category']][2] ?? '')) ?></strong><span class="status-pill"><?= e($st[$tk['status']]) ?></span></div><p><?= nl2br(e($tk['message'])) ?></p><?php if ($tk['reply']): ?><p class="notice">💬 <?= nl2br(e($tk['reply'])) ?></p><?php endif; ?></div>
    <?php endforeach; ?>
  <?php endif; ?></section>
</div>
<?php render_footer();
