<?php
$user = current_user();
if (!is_post()) redirect('/settings');

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';

if (!password_verify($current, $user['password_hash'])) {
    flash('error', 'Current password is incorrect.');
    audit('password_change_failed', 'wrong current password');
} elseif (strlen($new) < 8) {
    flash('error', 'New password must be at least 8 characters.');
} else {
    user_set_password((int)$user['id'], $new);
    audit('password_change', 'password changed');
    flash('success', 'Password changed.');
}
redirect('/settings');
