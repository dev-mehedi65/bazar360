<?php
$id = (int)input('id');
if (market($id)) setcookie('market', (string)$id, time() + 31536000, (base() ?: '') . '/');
$back = (string)input('back');
if ($back === '' || !str_starts_with($back, '/') || str_starts_with($back, '//')) $back = url('prices');
redirect($back);
