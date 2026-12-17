<?php
/** Shared order helpers (timeline + detail card). */
function order_flow(string $kind): array {
    return $kind === 'parcel' ? ['placed', 'confirmed', 'picked_up', 'on_the_way', 'delivered']
        : ($kind === 'shop' ? ['placed', 'confirmed', 'paid', 'picked_up', 'on_the_way', 'delivered']
        : ['placed', 'confirmed', 'priced', 'awaiting_payment', 'paid', 'buying', 'on_the_way', 'delivered']);
}
function render_order_detail(array $o, bool $full = true): void {
    $events = rows('SELECT * FROM order_events WHERE order_id = ? ORDER BY id', [$o['id']]);
    $done = array_column($events, 'created_at', 'status');
    $items = json_decode($o['items_json'] ?: '[]', true) ?: [];
    $meta = json_decode($o['meta_json'] ?: '{}', true) ?: [];
    ?>
    <section class="card">
      <div class="orh" style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap"><h2 style="margin:0"><?= e($o['code']) ?></h2><span class="status-pill <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></div>
      <p class="muted"><?= e(kind_label($o['kind'])) ?> · <?= e(bn_digits(date('d M Y, g:i A', strtotime($o['created_at'])))) ?></p>
      <?php if ($items): ?><table class="simple"><?php foreach ($items as $it): ?><tr><td><?= e($it['name'] ?? $it['label'] ?? '') ?></td><td><?= e(n($it['qty'] ?? 1) . ' ' . ($it['unit'] ?? '')) ?></td><td><?= isset($it['price']) && $it['price'] ? money((float)$it['price'] * (float)($it['qty'] ?? 1)) : '' ?></td></tr><?php endforeach; ?></table><?php endif; ?>
      <?php foreach ($meta as $k => $v): if ($v === '' || is_array($v)) continue; ?><p class="muted" style="margin:.2rem 0"><strong><?= e($k) ?>:</strong> <?= e($v) ?></p><?php endforeach; ?>
      <?php if ($o['photo']): ?><p><img src="<?= e(asset($o['photo'])) ?>" alt="" style="max-width:160px;border-radius:10px"></p><?php endif; ?>
      <table class="simple">
        <?php if ((float)$o['subtotal']): ?><tr><td><?= e(tb('পণ্যের দাম', 'Item price')) ?></td><td><?= money($o['subtotal']) ?></td></tr><?php endif; ?>
        <tr><td><?= e(tb('ডেলিভারি চার্জ', 'Delivery charge')) ?></td><td><?= (float)$o['delivery_fee'] ? money($o['delivery_fee']) : e(tb('পার্টনার জানাবেন', 'Partner will tell')) ?></td></tr>
        <?php if ((float)$o['discount']): ?><tr><td><?= e(tb('ছাড়', 'Discount')) ?></td><td>−<?= money($o['discount']) ?></td></tr><?php endif; ?>
        <tr><th><?= e(tb('মোট', 'Total')) ?></th><th><?= (float)$o['total'] ? money($o['total']) : e(tb('দাম জানানোর পর', 'After the price is quoted')) ?></th></tr>
        <tr><td><?= e(tb('পেমেন্ট', 'Payment')) ?></td><td><?= e(strtoupper($o['payment_method'])) ?><?= $o['trx_id'] ? ' · TrxID ' . e($o['trx_id']) : '' ?></td></tr>
      </table>
      <h3><?= e(tb('অবস্থার ধাপ', 'Status steps')) ?></h3>
      <ul class="timeline">
      <?php foreach (order_flow($o['kind']) as $st): ?><li class="<?= isset($done[$st]) ? '' : 'todo' ?>"><?= e(status_label($st)) ?><?php if (isset($done[$st])): ?> <small class="muted">· <?= e(bn_digits(date('d M, g:i A', strtotime($done[$st])))) ?></small><?php endif; ?></li><?php endforeach; ?>
      <?php foreach ($events as $ev): if (in_array($ev['status'], order_flow($o['kind']), true)) continue; ?><li><?= e(status_label($ev['status'])) ?><?= $ev['note'] ? ' — ' . e($ev['note']) : '' ?> <small class="muted">· <?= e(bn_digits(date('d M, g:i A', strtotime($ev['created_at'])))) ?></small></li><?php endforeach; ?>
      </ul>
      <?php if ($full && $o['otp'] && !in_array($o['status'], ['delivered', 'cancelled'], true)): ?><p class="notice">🔐 <?= e(tb('ডেলিভারি OTP', 'Delivery OTP')) ?>: <strong><?= e(bn_digits($o['otp'])) ?></strong> — <?= e(tb('পণ্য হাতে পেলেই পার্টনারকে বলুন।', 'Tell the partner only when you have the items.')) ?></p><?php endif; ?>
      <?php if ($full): ?>
        <?php if ($o['payment_method'] !== 'cod' && !$o['trx_id'] && !in_array($o['status'], ['cancelled', 'delivered'], true)): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="trx"><input type="hidden" name="code" value="<?= e($o['code']) ?>">
          <label><?= e(tb('লেনদেন নম্বর জমা দিন', 'Submit the transaction number')) ?><input name="trx" required placeholder="TrxID"></label><button type="submit"><?= e(tb('জমা দিন', 'Submit')) ?></button></form>
        <?php endif; ?>
        <p style="display:flex;gap:8px;flex-wrap:wrap">
          <a href="<?= e(url('chat', ['t' => 'order-' . $o['code']])) ?>"><button type="button">💬 <?= e(tb('চ্যাট', 'Chat')) ?></button></a>
          <?php if ($o['status'] === 'placed'): ?><form method="post" class="inline-form" data-confirm="<?= e(tb('অর্ডার বাতিল করবেন?', 'Cancel this order?')) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="cancel"><input type="hidden" name="code" value="<?= e($o['code']) ?>"><button type="submit"><?= e(tb('বাতিল করুন', 'Cancel')) ?></button></form><?php endif; ?>
          <button type="button" data-toggle-next>⚠️ <?= e(tb('সমস্যা আছে', 'There is a problem')) ?></button>
          <form method="post" hidden style="width:100%"><?= csrf_field() ?><input type="hidden" name="act" value="problem"><input type="hidden" name="code" value="<?= e($o['code']) ?>"><label><?= e(tb('কী হয়েছে লিখুন', 'Write what happened')) ?><textarea name="message" rows="3" required></textarea></label><button type="submit"><?= e(tb('অভিযোগ পাঠান', 'Send complaint')) ?></button></form>
        </p>
      <?php endif; ?>
    </section>
    <?php
}

