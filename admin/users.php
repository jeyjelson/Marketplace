<?php
$me = current_user();
if (is_post()) {
    $id = (int)($_POST['user_id'] ?? 0);
    $target = user_find($id);
    if ($target && $id === (int)$me['id']) {
        flash('error', "You can't modify your own account here.");
    } elseif ($target) {
        switch ($_POST['action'] ?? '') {
            case 'role':
                if (in_array($_POST['role'] ?? '', ['buyer', 'seller', 'admin'], true)) {
                    user_set_role($id, $_POST['role']);
                    audit('admin_user_role', "user #$id {$target['email']}: {$target['role']} -> {$_POST['role']}");
                    flash('success', "{$target['name']} is now a {$_POST['role']}.");
                }
                break;
            case 'toggle':
                user_set_active($id, !$target['is_active']);
                audit($target['is_active'] ? 'admin_user_disable' : 'admin_user_enable', "user #$id {$target['email']}");
                flash('success', $target['is_active'] ? "{$target['name']} disabled." : "{$target['name']} enabled.");
                break;
            case 'delete':
                audit('admin_user_delete', "user #$id {$target['email']}");
                user_delete($id);
                flash('success', "{$target['name']} deleted.");
                break;
        }
    }
    redirect('/admin/users');
}
render('admin/users', ['title' => 'Manage users', 'users' => users_all(), 'me' => $me]);
