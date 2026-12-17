<?php
render_header(tb('তালিকা ও বাজেট', 'Lists & Budget'));
$tab = (string)input('tab', 'lists');
$u = user();
?>
<div>
  <h1><?= e(tb('তালিকা ও বাজেট', 'Lists & Budget')) ?></h1>
  <?php if (!$u): ?><p><?= e(tb('তালিকা, বাজেট আর সাবস্ক্রিপশন ব্যবহার করতে,', 'To use lists, budgets and subscriptions,')) ?> <a href="<?= e(url('auth', ['next' => url('lists')])) ?>"><?= e(tb('লগইন করুন', 'Sign in')) ?></a>.</p>
  <?php else:
    $lists = rows("SELECT * FROM lists WHERE user_id = ? AND kind = 'list' AND name <> '__alerts' ORDER BY id DESC", [uid()]);
    $wish = row("SELECT * FROM lists WHERE user_id = ? AND kind = 'wishlist' LIMIT 1", [uid()]);
    $wItems = $wish ? (json_decode($wish['items_json'] ?: '[]', true) ?: []) : [];
    $edit = (int)input('edit');
    $el = $edit ? row("SELECT * FROM lists WHERE id = ? AND user_id = ?", [$edit, uid()]) : null; ?>
  <div class="tabs-row"><a href="<?= e(url('lists')) ?>" class="<?= $tab === 'lists' ? 'on' : '' ?>">📝 <?= e(tb('আমার তালিকা', 'My lists')) ?></a><a href="<?= e(url('lists', ['tab' => 'wishlist'])) ?>" class="<?= $tab === 'wishlist' ? 'on' : '' ?>">❤️ <?= e(tb('পছন্দের তালিকা', 'Wishlist')) ?> (<?= n(count($wItems)) ?>)</a><a href="<?= e(url('buy')) ?>#recurring">🔁 <?= e(tb('নিয়মিত অর্ডার', 'Recurring orders')) ?></a></div>
  <?php if ($tab === 'wishlist'): ?>
    <?php if (!$wItems) echo empty_box('পছন্দের তালিকা খালি', 'Your wishlist is empty', 'পণ্যের কার্ডের ＋ চাপলে এখানে যোগ হবে।', 'Tap ＋ on any product card to add it here.'); ?>
    <?php foreach ($wItems as $w): $p = row('SELECT * FROM products WHERE id = ?', [(int)$w['pid']]); if (!$p) continue; ?>
      <div class="cart-line"><img src="<?= e(asset($p['photo'] ?: 'images/cat-essentials.jpg')) ?>" alt=""><div class="grow"><a href="<?= e(url('product', ['id' => $p['id']])) ?>"><strong><?= e(L($p, 'name')) ?></strong></a><br><span class="muted"><?= money($p['price']) ?> / <?= e($p['unit']) ?></span></div>
        <form method="post" action="<?= e(url('cart')) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="add"><input type="hidden" name="type" value="product"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit"><?= e(tb('কিনুন', 'Buy')) ?></button></form>
        <form method="post" action="<?= e(url('api')) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="wish_remove"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit" class="link-button">✕</button></form></div>
    <?php endforeach; ?>
  <?php else: ?>
    <section class="card"><h2><?= e($el ? tb('তালিকা বদলান', 'Edit list') : tb('নতুন বাজারের তালিকা', 'New bazar list')) ?></h2>
      <form method="post" action="<?= e(url('api')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="list_save"><input type="hidden" name="id" value="<?= (int)($el['id'] ?? 0) ?>">
        <label><?= e(tb('তালিকার নাম', 'List name')) ?><input name="name" value="<?= e($el['name'] ?? '') ?>" placeholder="<?= e(tb('এই সপ্তাহের বাজার', "This week's bazar")) ?>"></label>
        <label><?= e(tb('বাজেট (৳, ঐচ্ছিক)', 'Budget (৳, optional)')) ?><input name="budget" type="number" min="0" step="any" value="<?= e($el['budget'] ?? '') ?>"></label>
        <?php $its = $el ? (json_decode($el['items_json'] ?: '[]', true) ?: []) : []; for ($k = 0; $k < max(6, count($its) + 3); $k++): $it = $its[$k] ?? ['name' => '', 'qty' => '', 'done' => false]; ?>
          <div style="display:flex;gap:6px;align-items:center;margin-bottom:6px"><input type="checkbox" name="item_done[]" value="<?= $k ?>"<?= !empty($it['done']) ? ' checked' : '' ?> style="width:auto"><input name="item_name[]" value="<?= e($it['name']) ?>" placeholder="<?= e(tb('পণ্য', 'Item')) ?>" style="flex:2"><input name="item_qty[]" value="<?= e($it['qty']) ?>" placeholder="<?= e(tb('পরিমাণ', 'Qty')) ?>" style="flex:1"></div>
        <?php endfor; ?>
        <button type="submit"><?= e(tb('সেভ করুন', 'Save')) ?></button></form></section>
    <?php if (!$lists) echo empty_box('এখনো কোনো তালিকা নেই', 'No lists yet'); ?>
    <?php foreach ($lists as $l): $its = json_decode($l['items_json'] ?: '[]', true) ?: []; $doneN = count(array_filter($its, fn($x) => !empty($x['done']))); ?>
      <div class="order-row"><div class="orh"><strong><?= e($l['name']) ?></strong><span class="muted"><?= e(tb(n($doneN) . ' / ' . n(count($its)) . ' কেনা হয়েছে', n($doneN) . ' / ' . n(count($its)) . ' bought')) ?><?= $l['budget'] ? ' · ' . e(tb('বাজেট', 'Budget')) . ' ' . money($l['budget']) : '' ?></span></div>
        <p class="muted"><?= e(implode(', ', array_map(fn($x) => (!empty($x['done']) ? '✓ ' : '') . $x['name'] . ($x['qty'] ? ' ' . $x['qty'] : ''), $its))) ?></p>
        <a href="<?= e(url('lists', ['edit' => $l['id']])) ?>"><button type="button"><?= e(tb('খুলুন', 'Open')) ?></button></a>
        <form method="post" action="<?= e(url('api')) ?>" class="inline-form" data-confirm="<?= e(tb('মুছে ফেলবেন?', 'Delete this list?')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="list_delete"><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button type="submit" class="link-button"><?= e(tb('মুছুন', 'Delete')) ?></button></form></div>
    <?php endforeach; ?>
  <?php endif; endif; ?>
</div>
<?php render_footer();
