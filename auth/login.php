<?php
if (current_user()) {
    redirect('/');
}
$error = null;
$email = '';
$next = $_GET['next'] ?? $_POST['next'] ?? '/';
if (!str_starts_with($next, '/') || str_starts_with($next, '//')) {
    $next = '/';
}

if (is_post()) {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $user = user_by_email($email);
    if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        $error = 'Incorrect email or password.';
        audit('login_failed', 'bad email or password', $user ? (int)$user['id'] : null, $email);
    } elseif (!$user['is_active']) {
        $error = 'This account has been disabled.';
        audit('login_blocked', 'account disabled', (int)$user['id'], $email);
    } else {
        login_user((int)$user['id']);
        audit('login_success', '', (int)$user['id'], $user['email']);
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        if ($next === '/') {
            $next = match ($user['role']) {'admin' => '/admin', 'seller' => '/seller/dashboard', default => '/'};
        }
        redirect($next);
    }
}
render('auth/login', ['title' => 'Log in', 'error' => $error, 'email' => $email, 'next' => $next]);
