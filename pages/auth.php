<?php
$mode = (string)input('mode', '');
$as = input('as') === 'merchant' ? 'merchant' : 'customer';
$next = (string)input('next', '');
$safeNext = ($next !== '' && str_starts_with($next, '/') && !str_starts_with($next, '//')) ? $next : '';
$err = '';

if (is_post()) {
    csrf_check();
    $act = input('act');
    if ($act === 'signup' || $act === 'login') {
        $email = strtolower((string)input('email'));
        $pass = (string)input('password');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = tb('সঠিক ইমেইল দিন।', 'Enter a valid email.');
        elseif (strlen($pass) < 6) $err = tb('পাসওয়ার্ড কমপক্ষে ৬ অক্ষর।', 'Password must be at least 6 characters.');
        elseif ($act === 'signup') {
            if ($pass !== (string)input('password2')) $err = tb('দুটি পাসওয়ার্ড মেলেনি।', 'The two passwords do not match.');
            elseif (val('SELECT id FROM users WHERE email = ?', [$email])) $err = tb('এই ইমেইলে আগেই অ্যাকাউন্ট আছে — লগইন করুন।', 'An account already exists for this email — log in.');
            else {
                q('INSERT INTO users (email, password_hash, role, is_merchant) VALUES (?,?,?,?)', [$email, password_hash($pass, PASSWORD_DEFAULT), $as === 'merchant' ? 'merchant' : 'customer', $as === 'merchant' ? 1 : 0]);
                $id = (int)db()->lastInsertId();
                login_user($id);
                notify($id, tb('BAZAR360-এ স্বাগতম!', 'Welcome to BAZAR360!'), tb('আপনার অ্যাকাউন্ট তৈরি হয়েছে।', 'Your account has been created.'), 'coupons');
                flash(tb('অ্যাকাউন্ট তৈরি হয়েছে।', 'Account created.'));
                redirect($safeNext ?: ($as === 'merchant' ? url('merchant') : url('auth')));
            }
        } else {
            $u = row('SELECT * FROM users WHERE email = ?', [$email]);
            $key = 'login_fail_' . md5($email);
            if (($_SESSION[$key] ?? 0) >= 8) $err = tb('অনেকবার ভুল হয়েছে — কিছুক্ষণ পরে চেষ্টা করুন।', 'Too many attempts — try again a little later.');
            elseif (!$u || !password_verify($pass, $u['password_hash'])) { $_SESSION[$key] = ($_SESSION[$key] ?? 0) + 1; $err = tb('ইমেইল বা পাসওয়ার্ড ভুল।', 'Wrong email or password.'); }
            elseif ($u['status'] !== 'active') $err = tb('এই অ্যাকাউন্ট বন্ধ আছে।', 'This account is blocked.');
            else {
                unset($_SESSION[$key]);
                login_user((int)$u['id']);
                if ($as === 'merchant' && !$u['is_merchant'] && $u['role'] === 'customer') q('UPDATE users SET is_merchant = 1 WHERE id = ?', [$u['id']]);
                redirect($safeNext ?: ($as === 'merchant' ? url('merchant') : url()));
            }
        }
        $mode = $act === 'signup' ? 'signup' : 'login';
    } elseif ($act === 'profile' && user()) {
        q('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?', [mb_substr((string)input('name'), 0, 120), mb_substr((string)input('phone'), 0, 30), mb_substr((string)input('address'), 0, 255), uid()]);
        flash(tb('প্রোফাইল সেভ হয়েছে।', 'Profile saved.')); redirect(url('auth'));
    } elseif ($act === 'password' && user()) {
        $u = user();
        if (!password_verify((string)input('old'), $u['password_hash'])) flash(tb('পুরনো পাসওয়ার্ড ভুল।', 'Old password is wrong.'), 'err');
        elseif (strlen((string)input('new')) < 6) flash(tb('নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষর।', 'New password must be at least 6 characters.'), 'err');
        else { q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash((string)input('new'), PASSWORD_DEFAULT), uid()]); flash(tb('পাসওয়ার্ড বদলেছে।', 'Password changed.')); }
        redirect(url('auth'));
    } elseif ($act === 'merchant_on' && user()) {
        q('UPDATE users SET is_merchant = 1 WHERE id = ?', [uid()]);
        redirect(url('merchant'));
    }
}

render_header(tb('অ্যাকাউন্ট', 'Account'));
$u = user();
$svg = fn($d) => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
$ic = [
  'orders' => $svg('<path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/>'),
  'addr' => $svg('<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>'),
  'coupon' => $svg('<path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 0 0-6V6H3z"/><path d="M13 6v12" stroke-dasharray="2 2"/>'),
  'track' => $svg('<path d="M1 6h13v10H1z"/><path d="M14 9h4l3 3v4h-7"/><circle cx="5" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>'),
  'support' => $svg('<path d="M4 14v-3a8 8 0 0 1 16 0v3"/><rect x="2" y="14" width="4" height="6" rx="1"/><rect x="18" y="14" width="4" height="6" rx="1"/>'),
  'faq' => $svg('<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.7"/><path d="M12 17h.01"/>'),
  'ok' => $svg('<path d="M20 6L9 17l-5-5"/>'),
];
$qa = [[url('orders'), 'orders', 'আমার অর্ডার', 'My orders', '#/orders'], [url('auth') . '#profile', 'addr', 'ঠিকানা', 'Address', tb('সেভ করা ঠিকানা', 'Saved address')], [url('coupons'), 'coupon', 'কুপন', 'Coupons', '#/coupons'], [url('track'), 'track', 'অর্ডার ট্র্যাক', 'Track order', '#/track'], [url('support'), 'support', 'সাপোর্ট', 'Support', '#/support'], [url('support') . '#faq', 'faq', 'প্রশ্নোত্তর', 'FAQs', '#/support']];
?>
<?php if ($u && $mode === ''): ?>
<div class="ghorer-page">
  <section class="card ghorer-guest" id="profile">
    <div class="ghorer-avatar" aria-hidden="true"><?= $svg('<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>') ?></div>
    <h2><?= e($u['name'] ?: $u['email']) ?></h2>
    <p class="muted"><?= e($u['email']) ?> · <?= e(['customer' => tb('গ্রাহক', 'Customer'), 'merchant' => tb('মার্চেন্ট', 'Merchant'), 'observer' => tb('অবজারভার', 'Observer'), 'moderator' => tb('মডারেটর', 'Moderator'), 'admin' => tb('অ্যাডমিন', 'Admin')][$u['role']]) ?> · 🪙 <?= n($u['points']) ?></p>
    <div class="ghorer-guest-tabs">
      <?php if (is_staff()): ?><a href="<?= e(base()) ?>/admin/" class="ghorer-guest-tab">🛠️ <?= e(tb('অ্যাডমিন প্যানেল', 'Admin panel')) ?></a><?php endif; ?>
      <?php if (is_merchant()): ?><a href="<?= e(url('merchant')) ?>" class="ghorer-guest-tab">🏪 <?= e(tb('মার্চেন্ট প্যানেল', 'Merchant panel')) ?></a>
      <?php else: ?><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="merchant_on"><button type="submit" class="ghorer-guest-tab">🏪 <?= e(tb('মার্চেন্ট অ্যাকাউন্ট যোগ করুন', 'Add a merchant account')) ?></button></form><?php endif; ?>
      <a href="<?= e(url('logout')) ?>" class="ghorer-guest-tab">🚪 <?= e(tb('লগআউট', 'Log out')) ?></a>
    </div>
  </section>
  <div class="ghorer-qa"><h3><?= e(tb('দ্রুত কাজ', 'Quick Actions')) ?></h3><div class="ghorer-qa-grid">
    <?php foreach ($qa as [$href, $k, $bn, $en, $dest]): ?><a href="<?= e($href) ?>" class="ghorer-qa-btn"><span class="ghorer-qa-ic"><?= $ic[$k] ?></span><?= e(tb($bn, $en)) ?><span class="ghorer-qa-dest"><?= e($dest) ?></span></a><?php endforeach; ?>
  </div></div>
  <section class="card ghorer-panel"><h2><?= e(tb('প্রোফাইল ও ঠিকানা', 'Profile & address')) ?></h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="profile">
      <label><?= e(tb('নাম', 'Name')) ?><input name="name" value="<?= e($u['name']) ?>"></label>
      <label><?= e(tb('মোবাইল', 'Mobile')) ?><input name="phone" type="tel" placeholder="01XXXXXXXXX" value="<?= e($u['phone']) ?>"></label>
      <label><?= e(tb('ডেলিভারির ঠিকানা', 'Delivery address')) ?><input name="address" value="<?= e($u['address']) ?>"></label>
      <button type="submit"><?= e(tb('সেভ করুন', 'Save')) ?></button></form>
  </section>
  <section class="card ghorer-panel"><h2><?= e(tb('পাসওয়ার্ড বদলান', 'Change password')) ?></h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="password">
      <label><?= e(tb('পুরনো পাসওয়ার্ড', 'Old password')) ?><input name="old" type="password" required autocomplete="current-password"></label>
      <label><?= e(tb('নতুন পাসওয়ার্ড', 'New password')) ?><input name="new" type="password" required minlength="6" autocomplete="new-password"></label>
      <button type="submit"><?= e(tb('বদলান', 'Change')) ?></button></form>
  </section>
</div>

<?php elseif ($mode === ''): ?>
<div class="ghorer-page">
  <section class="card ghorer-guest">
    <div class="ghorer-avatar" aria-hidden="true"><?= $svg('<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>') ?></div>
    <h2><?= e(tb('আপনি অতিথি হিসেবে দেখছেন', 'You are browsing as a guest')) ?></h2>
    <p class="muted"><?= e(tb('লগইন করলে আপনার অর্ডার, কুপন আর ঠিকানা সব এক জায়গায় থাকবে।', 'Sign in and your orders, coupons and address will all be in one place.')) ?></p>
    <a href="<?= e(url('auth', ['mode' => 'login', 'next' => $safeNext])) ?>"><button type="button" class="ghorer-primary"><?= e(tb('লগইন / সাইন আপ', 'Log in / Sign up')) ?></button></a>
    <div class="ghorer-guest-tabs"><a href="<?= e(url()) ?>" class="ghorer-guest-tab"><?= e(tb('অতিথি হিসেবে চালিয়ে যান →', 'Continue as a guest →')) ?></a><a href="<?= e(url('auth', ['mode' => 'login', 'as' => 'merchant'])) ?>" class="ghorer-guest-tab">🏪 <?= e(tb('মার্চেন্ট লগইন', 'Merchant login')) ?></a></div>
  </section>
  <div class="ghorer-trust">
    <div class="t"><?= $ic['ok'] ?><span><?= e(tb('ক্যাশ অন ডেলিভারি', 'Cash on delivery')) ?></span></div>
    <div class="t"><?= $ic['ok'] ?><span><?= e(tb('একই উপজেলায় একই দিনে ডেলিভারি', 'Same-day delivery in the same upazila')) ?></span></div>
    <div class="t"><?= $ic['ok'] ?><span><?= e(tb('সহজ ফেরত (৭ দিন)', 'Easy return (7 days)')) ?></span></div>
    <div class="t"><?= $ic['ok'] ?><span><?= e(tb('সেবা এলাকা: ' . S('area', 'Bheramara'), 'Service area: ' . S('area', 'Bheramara'))) ?></span></div>
  </div>
  <div class="ghorer-qa"><h3><?= e(tb('দ্রুত কাজ', 'Quick Actions')) ?></h3><div class="ghorer-qa-grid">
    <?php foreach ($qa as [$href, $k, $bn, $en, $dest]): ?><a href="<?= e($href) ?>" class="ghorer-qa-btn"><span class="ghorer-qa-ic"><?= $ic[$k] ?></span><?= e(tb($bn, $en)) ?><span class="ghorer-qa-dest"><?= e($dest) ?></span></a><?php endforeach; ?>
  </div></div>
</div>

<?php else: $isSignup = $mode === 'signup'; ?>
<div class="ghorer-page auth-lamp-scene">
  <p><a class="link-button" href="<?= e(url('auth')) ?>"><?= e(tb('← প্রোফাইলে ফিরুন', '← Back to profile')) ?></a></p>
  <div class="auth-lamp" aria-hidden="true"><span class="auth-lamp-shade"></span><span class="auth-lamp-glow"></span><span class="auth-lamp-pole"></span><span class="auth-lamp-base"></span><span class="auth-lamp-cone"></span></div>
  <div class="ghorer-tabs" role="tablist" aria-label="<?= e(tb('অ্যাকাউন্টের ধরন', 'Account type')) ?>">
    <a href="<?= e(url('auth', ['mode' => $mode, 'as' => 'customer', 'next' => $safeNext])) ?>" class="<?= $as === 'customer' ? 'on' : '' ?>" role="tab">🛒 <?= e(tb('গ্রাহক', 'Customer')) ?></a>
    <a href="<?= e(url('auth', ['mode' => $mode, 'as' => 'merchant', 'next' => $safeNext])) ?>" class="<?= $as === 'merchant' ? 'on' : '' ?>" role="tab">🏪 <?= e(tb('মার্চেন্ট', 'Merchant')) ?></a>
  </div>
  <section class="card ghorer-panel">
    <h2><?= e($isSignup ? tb('নতুন অ্যাকাউন্ট খুলুন', 'Open a new account') : tb('লগইন করুন', 'Log in')) ?></h2>
    <p class="sub muted"><?= e(tb('শুধু ইমেইল + পাসওয়ার্ড — নাম, মোবাইল বা PIN লাগবে না।', 'Just email + password — no name, mobile or PIN needed.')) ?></p>
    <div class="ghorer-tabs" role="tablist" aria-label="<?= e(tb('লগইনের ধরন', 'Login method')) ?>">
      <a href="<?= e(url('auth', ['mode' => 'signup', 'as' => $as, 'next' => $safeNext])) ?>" class="<?= $isSignup ? 'on' : '' ?>" role="tab"><?= e(tb('সাইন আপ', 'Sign up')) ?></a>
      <a href="<?= e(url('auth', ['mode' => 'login', 'as' => $as, 'next' => $safeNext])) ?>" class="<?= $isSignup ? '' : 'on' ?>" role="tab"><?= e(tb('লগইন', 'Log in')) ?></a>
    </div>
    <?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="<?= $isSignup ? 'signup' : 'login' ?>"><input type="hidden" name="as" value="<?= e($as) ?>"><input type="hidden" name="next" value="<?= e($safeNext) ?>">
      <label><?= e(tb('ইমেইল', 'Email')) ?><input name="email" placeholder="you@example.com" autocomplete="email" required type="email" value="<?= e(input('email')) ?>"></label>
      <label><?= e(tb('পাসওয়ার্ড', 'Password')) ?><input name="password" placeholder="<?= e(tb('কমপক্ষে ৬ অক্ষর', 'At least 6 characters')) ?>" autocomplete="<?= $isSignup ? 'new-password' : 'current-password' ?>" required minlength="6" type="password"></label>
      <?php if ($isSignup): ?><label><?= e(tb('পাসওয়ার্ড আবার লিখুন', 'Enter the password again')) ?><input name="password2" placeholder="••••••••" autocomplete="new-password" required type="password"></label><?php endif; ?>
      <button type="submit"><?= e($isSignup ? tb('সাইন আপ', 'Sign up') : tb('লগইন', 'Log in')) ?></button>
    </form>
    <div class="auth-divider" aria-hidden="true"><span><?= e(tb('অথবা', 'or')) ?></span></div>
    <button type="button" class="social-btn" disabled>G <?= e(tb('Google দিয়ে চালিয়ে যান', 'Continue with Google')) ?></button>
    <button type="button" class="social-btn" disabled>f <?= e(tb('Facebook দিয়ে চালিয়ে যান', 'Continue with Facebook')) ?></button>
    <p class="muted"><?= e(tb('Google / Facebook লগইন শিগগিরই আসছে — চালু হলে এক চাপেই লগইন।', "Google / Facebook login is coming soon — once it's on, one tap signs you in.")) ?></p>
    <p class="muted"><?= e(tb('পাসওয়ার্ড ভুলে গেলে সাপোর্টে জানান — অ্যাডমিন নতুন পাসওয়ার্ড দেবে।', 'Forgot your password? Tell support — the admin will set a new one.')) ?> <a href="<?= e(url('support')) ?>"><?= e(tb('সাপোর্ট', 'Support')) ?></a></p>
  </section>
  <p class="center"><a class="link-button" href="<?= e(url('auth', ['mode' => 'login', 'as' => 'customer'])) ?>">🛒 <?= e(tb('গ্রাহক লগইন', 'Customer login')) ?></a> · <a class="link-button" href="<?= e(url('auth', ['mode' => 'login', 'as' => 'merchant'])) ?>">🏪 <?= e(tb('মার্চেন্ট লগইন', 'Merchant login')) ?></a></p>
</div>
<?php endif; ?>
<?php render_footer();
