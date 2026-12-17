<?php
/** Credit ledger (বাকির খাতা) — customer dues, supplier bills and stock for a shop owner. */
$kinds = ['customer_due' => ['গ্রাহকের বাকি', 'Customer due', 1], 'due_paid' => ['বাকি আদায়', 'Due collected', -1], 'supplier_bill' => ['সাপ্লায়ারের বিল', 'Supplier bill', 1], 'supplier_paid' => ['সাপ্লায়ারকে পরিশোধ', 'Paid to supplier', -1], 'stock_in' => ['স্টক এলো', 'Stock in', 1], 'stock_out' => ['স্টক গেল', 'Stock out', -1]];
if (is_post() && user()) {
    csrf_check();
    if (input('act') === 'del') q('DELETE FROM khata_entries WHERE id = ? AND user_id = ?', [(int)input('id'), uid()]);
    elseif (isset($kinds[input('kind')]) && trim((string)input('party')) !== '') {
        q('INSERT INTO khata_entries (user_id, kind, party, amount, qty, note, entry_date) VALUES (?,?,?,?,?,?,?)',
          [uid(), input('kind'), mb_substr(trim((string)input('party')), 0, 150), (float)input('amount'), input('qty') !== '' ? (float)input('qty') : null, (string)input('note'), input('date') ?: date('Y-m-d')]);
    }
    redirect(url('khata', ['view' => input('view', 'customers')]));
}
render_header(tb('বাকির খাতা', 'Credit Ledger'));
$view = (string)input('view', 'customers');
?>
<div>
  <h1><?= e(tb('বাকির খাতা', 'Credit Ledger')) ?></h1>
  <p class="tagline"><?= e(tb('গ্রাহকের বাকি, সাপ্লায়ারের বিল আর স্টক — দোকানের সব হিসাব', "Customer dues, supplier bills and stock — all the shop's accounts")) ?></p>
  <?php if (!user()): ?><p class="notice"><?= e(tb('খাতা দেখতে লগইন করুন —', 'Sign in to see the ledger —')) ?> <a href="<?= e(url('auth', ['next' => url('khata')])) ?>"><?= e(tb('লগইন', 'Sign in')) ?></a>.</p>
  <?php else:
    $groups = ['customers' => ['customer_due', 'due_paid', '👥', 'গ্রাহক', 'Customers'], 'suppliers' => ['supplier_bill', 'supplier_paid', '🚚', 'সাপ্লায়ার', 'Suppliers'], 'stock' => ['stock_in', 'stock_out', '📦', 'স্টক', 'Stock']];
    $g = $groups[$view] ?? $groups['customers'];
    $bal = rows('SELECT party, SUM(CASE WHEN kind = ? THEN amount ELSE 0 END) - SUM(CASE WHEN kind = ? THEN amount ELSE 0 END) AS bal, SUM(CASE WHEN kind = ? THEN COALESCE(qty,0) ELSE 0 END) - SUM(CASE WHEN kind = ? THEN COALESCE(qty,0) ELSE 0 END) AS q, MAX(entry_date) AS last FROM khata_entries WHERE user_id = ? AND kind IN (?, ?) GROUP BY party ORDER BY bal DESC', [$g[0], $g[1], $g[0], $g[1], uid(), $g[0], $g[1]]);
    $total = array_sum(array_column($bal, 'bal')); ?>
    <div class="tabs-row"><?php foreach ($groups as $k => $gg): ?><a href="<?= e(url('khata', ['view' => $k])) ?>" class="<?= $view === $k ? 'on' : '' ?>"><?= $gg[2] ?> <?= e(tb($gg[3], $gg[4])) ?></a><?php endforeach; ?></div>
    <div class="kpi-row"><div class="kpi"><b><?= $view === 'stock' ? n(array_sum(array_column($bal, 'q'))) : money($total) ?></b><span><?= e($view === 'customers' ? tb('মোট পাওনা', 'Total receivable') : ($view === 'suppliers' ? tb('মোট দেনা', 'Total payable') : tb('মোট স্টক', 'Total stock'))) ?></span></div><div class="kpi"><b><?= n(count($bal)) ?></b><span><?= e(tb('নাম', 'Names')) ?></span></div></div>
    <section class="card"><h2>＋ <?= e(tb('নতুন হিসাব', 'New entry')) ?></h2>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="view" value="<?= e($view) ?>">
        <label><?= e(tb('ধরন', 'Type')) ?><select name="kind"><?php foreach ([$g[0], $g[1]] as $k): ?><option value="<?= $k ?>"><?= e(tb($kinds[$k][0], $kinds[$k][1])) ?></option><?php endforeach; ?></select></label>
        <label><?= e($view === 'stock' ? tb('পণ্যের নাম', 'Product name') : tb('নাম', 'Name')) ?><input name="party" required list="kh-parties"><datalist id="kh-parties"><?php foreach ($bal as $b): ?><option value="<?= e($b['party']) ?>"></option><?php endforeach; ?></datalist></label>
        <div style="display:flex;gap:8px"><label style="flex:1"><?= e(tb('টাকা (৳)', 'Amount (৳)')) ?><input name="amount" type="number" step="any" min="0" value="0"></label><?php if ($view === 'stock'): ?><label style="flex:1"><?= e(tb('পরিমাণ', 'Quantity')) ?><input name="qty" type="number" step="any" min="0"></label><?php endif; ?><label style="flex:1"><?= e(tb('তারিখ', 'Date')) ?><input name="date" type="date" value="<?= date('Y-m-d') ?>"></label></div>
        <label><?= e(tb('নোট', 'Note')) ?><input name="note"></label>
        <button type="submit"><?= e(tb('যোগ করুন', 'Add')) ?></button></form></section>
    <?php if (!$bal): echo empty_box('এখনো কোনো হিসাব নেই', 'No entries yet'); else: ?>
    <div class="tbl-wrap"><table class="simple"><thead><tr><th><?= e(tb('নাম', 'Name')) ?></th><th><?= e($view === 'stock' ? tb('পরিমাণ', 'Qty') : tb('ব্যালান্স', 'Balance')) ?></th><th><?= e(tb('শেষ লেনদেন', 'Last entry')) ?></th></tr></thead><tbody>
      <?php foreach ($bal as $b): ?><tr><td><?= e($b['party']) ?></td><td><?= $view === 'stock' ? n($b['q']) : money($b['bal']) ?></td><td><?= e(short_date($b['last'])) ?></td></tr><?php endforeach; ?></tbody></table></div>
    <h2><?= e(tb('সাম্প্রতিক লেনদেন', 'Recent entries')) ?></h2>
    <div class="tbl-wrap"><table class="simple"><?php foreach (rows('SELECT * FROM khata_entries WHERE user_id = ? AND kind IN (?, ?) ORDER BY entry_date DESC, id DESC LIMIT 50', [uid(), $g[0], $g[1]]) as $en): ?>
      <tr><td><?= e(short_date($en['entry_date'])) ?></td><td><?= e($en['party']) ?></td><td><?= e(tb($kinds[$en['kind']][0], $kinds[$en['kind']][1])) ?></td><td><?= money($en['amount']) ?><?= $en['qty'] !== null ? ' · ' . n($en['qty']) : '' ?></td><td class="muted"><?= e($en['note']) ?></td><td><form method="post" class="inline-form" data-confirm="<?= e(tb('মুছবেন?', 'Delete?')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="del"><input type="hidden" name="view" value="<?= e($view) ?>"><input type="hidden" name="id" value="<?= (int)$en['id'] ?>"><button type="submit" class="link-button">✕</button></form></td></tr>
    <?php endforeach; ?></table></div>
    <?php endif; endif; ?>
</div>
<?php render_footer();
