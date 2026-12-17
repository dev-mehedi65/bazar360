<?php
/** Admin-editable static pages: protection, delivery-rules, privacy, business-model. */
$pg = row('SELECT * FROM pages WHERE slug = ?', [$GLOBALS['ROUTE']]);
if (!$pg) { http_response_code(404); render_header('404'); echo empty_box('পেজ পাওয়া যায়নি', 'Page not found'); render_footer(); exit; }
render_header(L($pg, 'title'));
$body = L($pg, 'body');
// links inside CMS bodies are written as route names (e.g. href="orders") — make them work in sub-folders too
$body = preg_replace_callback('~href="([a-z0-9\-]+)"~', fn($m) => 'href="' . e(url($m[1])) . '"', $body);
?>
<div>
  <h1><?= e(L($pg, 'title')) ?></h1>
  <?php if (L($pg, 'sub')): ?><p class="muted"><?= e(L($pg, 'sub')) ?></p><?php endif; ?>
  <?= $body /* trusted HTML written by admins */ ?>
  <?php if ($GLOBALS['ROUTE'] === 'business-model' && is_admin()): ?><p><a href="<?= e(base()) ?>/admin/"><?= e(tb('অ্যাডমিন ড্যাশবোর্ডে লাইভ সংখ্যা দেখুন →', 'See the live numbers in the admin dashboard →')) ?></a></p><?php endif; ?>
</div>
<?php render_footer();
