<?php
$lists = rows('SELECT * FROM festival_lists WHERE active = 1 ORDER BY sort, id');
render_header(tb('উৎসব গাইড', 'Festival Guides'));
?>
<div>
  <h1><?= e(tb('উৎসব গাইড', 'Festival Guides')) ?></h1>
  <p class="muted"><?= e(tb('রমজান আর ঈদের কেনার তালিকা — দাম এখানে নেই, দাম দেখুন হোম পেজের দামের বোর্ডে। টিক দেওয়া শুধু আপনার ফোনেই থাকবে।', "Shopping lists for Ramadan and Eid — no prices here; see prices on the home page's price board. Your ticks stay only on your phone.")) ?></p>
  <?php foreach ($lists as $l): $its = array_values(array_filter(array_map('trim', explode("\n", (string)$l['items_text'])))); ?>
  <section class="card" data-checklist="<?= (int)$l['id'] ?>"><h2><?= e(L($l, 'title')) ?></h2><p class="muted"><?= e(L($l, 'desc')) ?></p>
    <p class="muted" data-count data-tpl="<?= e(tb('{n} / {t} কেনা হয়েছে', '{n} / {t} bought')) ?>"></p>
    <ul class="product-list"><?php foreach ($its as $it): ?><li class="product-row"><label><input type="checkbox"> <?= e($it) ?></label></li><?php endforeach; ?></ul>
  </section>
  <?php endforeach; ?>
</div>
<?php render_footer();
