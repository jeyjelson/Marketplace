<?php
$user = current_user();
if (!is_post()) redirect('/seller/discounts');

$code = strtoupper(trim($_POST['code'] ?? ''));
$percent = (int)($_POST['percent_off'] ?? 0);
$maxUses = trim($_POST['max_uses'] ?? '') !== '' ? (int)$_POST['max_uses'] : null;

if (!preg_match('/^[A-Z0-9]{3,20}$/', $code)) {
    flash('error', 'Codes must be 3-20 letters/numbers.');
} elseif ($percent < 1 || $percent > 90) {
    flash('error', 'Percent off must be between 1 and 90.');
} elseif (!discount_create((int)$user['id'], $code, $percent, $maxUses)) {
    flash('error', "You already have a code called \"$code\".");
} else {
    flash('success', "Discount code $code created.");
}
redirect('/seller/discounts');
