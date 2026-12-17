<?php
$which = input('g') === 'partner' ? 'learn-partner' : 'learn';
$pg = row('SELECT * FROM pages WHERE slug = ?', [$which]);
$intro = row("SELECT * FROM pages WHERE slug = 'learn'", []);
render_header(tb('শিখুন', 'Learn'));
$body = preg_replace_callback('~href="([a-z0-9\-]+)"~', fn($m) => 'href="' . e(url($m[1])) . '"', L($pg, 'body'));
?>
<div>
  <h1><?= e(L($intro, 'title') ?: tb('শিখুন', 'Learn')) ?></h1>
  <p class="muted"><?= e(L($intro, 'sub')) ?></p>
  <p><a href="<?= e(url('learn')) ?>"><button type="button"<?= $which === 'learn' ? ' disabled' : '' ?>><?= e(tb('বিক্রেতার গাইড', "Seller's Guide")) ?></button></a> <a href="<?= e(url('learn', ['g' => 'partner'])) ?>"><button type="button"<?= $which === 'learn-partner' ? ' disabled' : '' ?>><?= e(tb('পার্টনারের গাইড', "Partner's Guide")) ?></button></a> <a href="<?= e(url('support')) ?>"><button type="button">🤖 <?= e(tb('সাহায্য', 'Help')) ?></button></a></p>
  <?= $body ?>
</div>
<?php render_footer();
