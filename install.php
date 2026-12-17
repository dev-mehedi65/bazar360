<?php
/**
 * BAZAR360 — one-time web installer for cPanel.
 * 1) Create a MySQL database + user in cPanel  2) open https://your-site/install.php  3) fill the form.
 * The installer writes config.php, creates the tables, loads the starting data and makes the admin account.
 * After it finishes, it locks itself (install.lock). Delete install.php afterwards for extra safety.
 */
declare(strict_types=1);
$root = __DIR__;
if (is_file($root . '/install.lock')) { http_response_code(403); exit('BAZAR360 is already installed. (Delete install.lock to run the installer again — this will NOT delete data unless you tick "fresh install".)'); }
$err = ''; $done = false;
$guessBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $c = ['db_host' => trim($_POST['db_host'] ?? 'localhost'), 'db_name' => trim($_POST['db_name'] ?? ''), 'db_user' => trim($_POST['db_user'] ?? ''), 'db_pass' => (string)($_POST['db_pass'] ?? ''),
          'base' => rtrim(trim($_POST['base'] ?? ''), '/'), 'pretty_urls' => !empty($_POST['pretty']), 'debug' => false, 'max_upload_mb' => 8];
    $email = strtolower(trim($_POST['admin_email'] ?? '')); $pass = (string)($_POST['admin_pass'] ?? '');
    try {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) throw new Exception('Admin email must be valid and the password at least 8 characters.');
        $pdo = new PDO('mysql:host=' . $c['db_host'] . ';dbname=' . $c['db_name'] . ';charset=utf8mb4', $c['db_user'], $c['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $fresh = !empty($_POST['fresh']);
        $hasTables = (bool)$pdo->query("SHOW TABLES LIKE 'settings'")->fetch();
        if ($fresh || !$hasTables) {
            if ($fresh) foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $tb) $pdo->exec("DROP TABLE IF EXISTS `$tb`");
            foreach (['schema.sql', 'seed.sql'] as $f) {
                $sql = preg_replace('~^\s*--.*$~m', '', (string)file_get_contents($root . '/sql/' . $f));
                foreach (preg_split('/;\s*\n/', $sql) as $stmt) { $stmt = trim($stmt); if ($stmt !== '') $pdo->exec($stmt); }
            }
        }
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?'); $st->execute([$email]);
        if ($id = $st->fetchColumn()) $pdo->prepare("UPDATE users SET password_hash = ?, role = 'admin', status = 'active' WHERE id = ?")->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
        else $pdo->prepare("INSERT INTO users (email, password_hash, name, role, is_merchant) VALUES (?,?,?,'admin',1)")->execute([$email, password_hash($pass, PASSWORD_DEFAULT), 'Admin']);
        $php = "<?php\nreturn " . var_export($c, true) . ";\n";
        if (!file_put_contents($root . '/config.php', $php)) throw new Exception('Could not write config.php — make the folder writable (755) and try again.');
        @mkdir($root . '/uploads', 0755, true);
        file_put_contents($root . '/install.lock', date('c'));
        $done = true;
    } catch (Throwable $e) { $err = $e->getMessage(); }
}
?><!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BAZAR360 — Install</title><link rel="stylesheet" href="assets/css/admin.css"></head><body>
<main class="a-main a-main-full" style="max-width:560px">
<div class="a-card" style="text-align:center"><img src="images/logo.jpg" alt="" style="width:72px;border-radius:16px"><h1>BAZAR360 — ইনস্টল / Install</h1></div>
<?php if ($done): ?>
  <div class="a-ok"><h2>✅ ইনস্টল সম্পন্ন! / Installed!</h2><p>Admin: <b><?= htmlspecialchars($email) ?></b></p></div>
  <div class="a-card"><p>👉 <a class="a-btn a-btn-green" href="<?= htmlspecialchars($c['base']) ?>/admin/">Admin panel</a> <a class="a-btn" href="<?= htmlspecialchars($c['base']) ?>/">Site</a></p>
  <p class="a-help">🔒 নিরাপত্তার জন্য এখন cPanel File Manager থেকে <b>install.php</b> ফাইলটি মুছে দিন। / For safety, now delete <b>install.php</b> in cPanel File Manager.</p></div>
<?php else: ?>
  <?php if ($err): ?><p class="a-err">⚠️ <?= htmlspecialchars($err) ?></p><?php endif; ?>
  <form method="post" class="a-card a-form">
    <h2>১. ডেটাবেস (cPanel → MySQL Databases)</h2>
    <div class="a-field"><label>DB host</label><input name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>"></div>
    <div class="a-field"><label>DB name</label><input name="db_name" required value="<?= htmlspecialchars($_POST['db_name'] ?? '') ?>" placeholder="cpuser_bazar360"></div>
    <div class="a-field"><label>DB user</label><input name="db_user" required value="<?= htmlspecialchars($_POST['db_user'] ?? '') ?>" placeholder="cpuser_b360"></div>
    <div class="a-field"><label>DB password</label><input name="db_pass" type="password"></div>
    <h2>২. সাইট</h2>
    <div class="a-field"><label>Site folder (খালি = ডোমেইনের মূল ফোল্ডার)</label><input name="base" value="<?= htmlspecialchars($_POST['base'] ?? ($guessBase === '/' ? '' : $guessBase)) ?>" placeholder="/bazar360"></div>
    <div class="a-field"><label class="a-cb"><input type="checkbox" name="pretty" value="1" checked> সুন্দর লিংক (/markets) — .htaccess লাগবে</label></div>
    <h2>৩. অ্যাডমিন অ্যাকাউন্ট</h2>
    <div class="a-field"><label>Admin email</label><input name="admin_email" type="email" required value="<?= htmlspecialchars($_POST['admin_email'] ?? '') ?>"></div>
    <div class="a-field"><label>Admin password (কমপক্ষে ৮ অক্ষর)</label><input name="admin_pass" type="password" required minlength="8"></div>
    <div class="a-field"><label class="a-cb"><input type="checkbox" name="fresh" value="1"> নতুন করে ইনস্টল (পুরনো সব ডেটা মুছে যাবে) / Fresh install — deletes old data</label></div>
    <button class="a-btn a-btn-green a-btn-big" type="submit">🚀 Install</button>
  </form>
<?php endif; ?>
</main></body></html>
