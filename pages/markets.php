<?php
render_header(tb('বাজার', 'Markets'));
$list = markets();
$lat = (float)input('lat'); $lng = (float)input('lng');
if ($lat && $lng) {
    usort($list, function ($a, $b) use ($lat, $lng) {
        $d = fn($m) => $m['lat'] !== null ? (($m['lat'] - $lat) ** 2 + ($m['lng'] - $lng) ** 2) : 999;
        return $d($a) <=> $d($b);
    });
}
$cur = current_market_id();
?>
<div>
  <h1><?= e(S('markets_title', 'Bheramara markets')) ?></h1>
  <p class="muted"><?= e(str_replace('{n}', n(count($list)), S('markets_sub', 'Upazila: Bheramara, District: Kushtia — {n} markets in the pilot area.'))) ?></p>
  <section class="card"><div class="section-head"><h2><?= e(tb('এলাকা বেছে নিন', 'Choose an area')) ?></h2><button type="button" class="link-button" data-area-open><?= e(tb('এলাকা বদলান', 'Change area')) ?></button></div></section>
  <section class="card"><button type="button" data-gps>📍 <?= e(tb('কাছের বাজার আগে দেখান', 'Show nearest markets first')) ?></button></section>
  <?php foreach ($list as $m): ?>
  <section class="card"<?= (int)$m['id'] === $cur ? ' style="outline:2px solid var(--accent)"' : '' ?>>
    <?php if ($m['photo']): ?><img alt="" loading="lazy" src="<?= e(asset($m['photo'])) ?>" style="width:100%;height:160px;object-fit:cover;border-radius:12px;display:block;margin-bottom:12px"><?php endif; ?>
    <h2><?= e(L($m, 'name')) ?></h2>
    <?php if ($m['union_name']): ?><p><strong><?= e(tb('ইউনিয়ন', 'Union')) ?>:</strong> <?= e($m['union_name']) ?></p><?php endif; ?>
    <?php if ($m['market_type']): ?><p><strong><?= e(tb('বাজারের ধরন', 'Market type')) ?>:</strong> <?= e($m['market_type']) ?></p><?php endif; ?>
    <?php if ($m['note']): ?><p class="muted"><?= e($m['note']) ?></p><?php endif; ?>
    <a class="btn-like" href="<?= e(url('market-set', ['id' => $m['id'], 'back' => url('prices')])) ?>"><button type="button"><?= e((int)$m['id'] === $cur ? tb('✓ এই বাজার বাছাই করা আছে', '✓ This market is selected') : tb('এই বাজার বেছে নিন', 'Choose this market')) ?></button></a>
  </section>
  <?php endforeach; ?>
</div>
<?php render_footer();
