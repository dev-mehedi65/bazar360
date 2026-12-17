<?php
/** Small POST endpoints used by buttons across the site. JSON for fetch() calls, redirect for normal forms. */
$ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
$done = function ($msg, bool $ok = true, string $to = '') use ($ajax) {
    if ($ajax) json_out(['ok' => $ok, 'msg' => $msg]);
    flash($msg, $ok ? 'ok' : 'err');
    redirect($to ?: ($_SERVER['HTTP_REFERER'] ?? url()));
};
if (!is_post()) redirect(url());
csrf_check();
if (!user()) {
    if ($ajax) json_out(['ok' => false, 'login' => url('auth', ['next' => parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: ''])]);
    require_login();
}
$act = (string)input('act');

switch ($act) {
    case 'wish': {
        $pid = (int)input('id');
        $p = row('SELECT * FROM products WHERE id = ?', [$pid]);
        if (!$p) $done(tb('পণ্য পাওয়া যায়নি', 'Product not found'), false);
        $wl = row("SELECT * FROM lists WHERE user_id = ? AND kind = 'wishlist' LIMIT 1", [uid()]);
        $its = $wl ? (json_decode($wl['items_json'] ?: '[]', true) ?: []) : [];
        if (!in_array($pid, array_column($its, 'pid'), true)) $its[] = ['pid' => $pid, 'name' => L($p, 'name'), 'qty' => 1, 'unit' => $p['unit'], 'done' => false];
        if ($wl) q('UPDATE lists SET items_json = ? WHERE id = ?', [json_encode($its, JSON_UNESCAPED_UNICODE), $wl['id']]);
        else q("INSERT INTO lists (user_id, kind, name, items_json) VALUES (?, 'wishlist', ?, ?)", [uid(), tb('পছন্দের তালিকা', 'Wishlist'), json_encode($its, JSON_UNESCAPED_UNICODE)]);
        $done(tb('পছন্দের তালিকায় যোগ হয়েছে', 'Added to your wishlist'));
    }
    case 'alert_add': {
        $l = row("SELECT * FROM lists WHERE user_id = ? AND kind = 'list' AND name = '__alerts'", [uid()]);
        $al = $l ? (json_decode($l['items_json'] ?: '[]', true) ?: []) : [];
        $al[] = ['item' => (int)input('item'), 'limit' => (float)input('limit')];
        if ($l) q('UPDATE lists SET items_json = ? WHERE id = ?', [json_encode($al), $l['id']]);
        else q("INSERT INTO lists (user_id, kind, name, items_json) VALUES (?, 'list', '__alerts', ?)", [uid(), json_encode($al)]);
        $done(tb('সতর্কতা সেভ হয়েছে', 'Alert saved'));
    }
    case 'list_save': {
        $id = (int)input('id');
        $names = (array)($_POST['item_name'] ?? []); $qtys = (array)($_POST['item_qty'] ?? []); $dones = (array)($_POST['item_done'] ?? []);
        $its = [];
        foreach ($names as $k => $nm) { $nm = trim((string)$nm); if ($nm === '') continue; $its[] = ['name' => mb_substr($nm, 0, 80), 'qty' => (string)($qtys[$k] ?? ''), 'done' => in_array((string)$k, array_map('strval', $dones), true)]; }
        $budget = input('budget') !== '' ? (float)input('budget') : null;
        $name = mb_substr((string)input('name') ?: tb('বাজারের তালিকা', 'Bazar list'), 0, 150);
        if ($id && row('SELECT id FROM lists WHERE id = ? AND user_id = ?', [$id, uid()])) q('UPDATE lists SET name = ?, items_json = ?, budget = ? WHERE id = ?', [$name, json_encode($its, JSON_UNESCAPED_UNICODE), $budget, $id]);
        else q("INSERT INTO lists (user_id, kind, name, items_json, budget) VALUES (?, 'list', ?, ?, ?)", [uid(), $name, json_encode($its, JSON_UNESCAPED_UNICODE), $budget]);
        $done(tb('তালিকা সেভ হয়েছে', 'List saved'), true, url('lists'));
    }
    case 'list_delete': {
        q('DELETE FROM lists WHERE id = ? AND user_id = ?', [(int)input('id'), uid()]);
        $done(tb('মুছে ফেলা হয়েছে', 'Deleted'));
    }
    case 'wish_remove': {
        $wl = row("SELECT * FROM lists WHERE user_id = ? AND kind = 'wishlist' LIMIT 1", [uid()]);
        if ($wl) { $its = array_values(array_filter(json_decode($wl['items_json'] ?: '[]', true) ?: [], fn($x) => (int)($x['pid'] ?? 0) !== (int)input('id'))); q('UPDATE lists SET items_json = ? WHERE id = ?', [json_encode($its, JSON_UNESCAPED_UNICODE), $wl['id']]); }
        $done(tb('সরানো হয়েছে', 'Removed'));
    }
    case 'recurring_order': {
        $l = row("SELECT * FROM lists WHERE id = ? AND user_id = ? AND kind = 'recurring'", [(int)input('id'), uid()]);
        if (!$l) $done('—', false);
        $its = json_decode($l['items_json'] ?: '[]', true) ?: [];
        $sub = 0; foreach ($its as $it) $sub += (float)($it['price'] ?? 0) * (float)($it['qty'] ?? 1);
        $fee = (float)setting('bfm_fee_express', '50');
        $code = order_code('BFM');
        $u = user();
        q('INSERT INTO orders (code, user_id, kind, status, items_json, subtotal, delivery_fee, total, payment_method, name, phone, address, note, otp) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
          [$code, uid(), 'buyforme', 'placed', $l['items_json'], $sub, $fee, $sub + $fee, 'bkash', $u['name'], $u['phone'], $u['address'], tb('নিয়মিত অর্ডার: ', 'Recurring order: ') . $l['name'], (string)random_int(1000, 9999)]);
        add_order_event((int)db()->lastInsertId(), 'placed');
        $next = date('Y-m-d', strtotime(['daily' => '+1 day', 'weekly' => '+1 week', 'monthly' => '+1 month'][$l['schedule']] ?? '+1 week'));
        q('UPDATE lists SET next_date = ? WHERE id = ?', [$next, $l['id']]);
        $done(tb('অর্ডার হয়েছে: ', 'Order placed: ') . $code, true, url('orders', ['code' => $code]));
    }
    case 'notif_read': {
        q('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [uid()]);
        $_SESSION['notif_seen'] = date('Y-m-d H:i:s');
        $done('✓');
    }
    case 'job_apply': {
        $job = row("SELECT * FROM jobs WHERE id = ? AND status = 'live'", [(int)input('id')]);
        if (!$job || $job['is_demo']) $done(tb('এটি ডেমো পোস্ট — আবেদন করা যায় না।', 'This is a demo post — you cannot apply.'), false);
        q('INSERT INTO job_applications (job_id, user_id, name, experience, phone) VALUES (?,?,?,?,?)', [$job['id'], uid(), (string)input('name'), (string)input('experience'), (string)input('phone')]);
        if ($job['user_id']) notify((int)$job['user_id'], tb('নতুন চাকরির আবেদন', 'New job application'), L($job, 'title'), 'jobs');
        $done(tb('আবেদন পাঠানো হয়েছে।', 'Application sent.'));
    }
    case 'task_take': {
        if (!role_is('observer', 'admin', 'moderator')) q("UPDATE users SET role = 'observer' WHERE id = ? AND role = 'customer'", [uid()]);
        q("UPDATE observer_tasks SET assigned_to = ?, status = 'taken' WHERE id = ? AND status = 'open'", [uid(), (int)input('id')]);
        $done(tb('কাজটি আপনার — দাম জানান পেজ থেকে সম্পন্ন করুন।', 'The task is yours — finish it from the report-a-price page.'), true, url('report'));
    }
}
$done(tb('অজানা কাজ', 'Unknown action'), false);
