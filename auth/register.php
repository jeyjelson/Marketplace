<?php
if (current_user()) {
    redirect('/');
}
$errors = [];
$old = ['name' => '', 'email' => '', 'role' => 'buyer'];

if (is_post()) {
    $old = [
        'name'  => trim($_POST['name'] ?? ''),
        'email' => strtolower(trim($_POST['email'] ?? '')),
        'role'  => $_POST['role'] ?? 'buyer',
    ];
    $password = $_POST['password'] ?? '';

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!in_array($old['role'], ['buyer', 'seller'], true)) $errors[] = 'Choose buyer or seller.';
    if (!$errors && user_by_email($old['email'])) $errors[] = 'That email is already registered.';

    if (!$errors) {
        $id = user_create($old['name'], $old['email'], $password, $old['role']);
        login_user($id);
        audit('register', 'role=' . $old['role'], $id, $old['email']);
        flash('success', 'Welcome to Marketplace, ' . $old['name'] . '!');
        redirect($old['role'] === 'seller' ? '/seller/dashboard' : '/');
    }
}
render('auth/register', ['title' => 'Create account', 'errors' => $errors, 'old' => $old]);
