<?php
$user = current_user();
render('auth/settings', [
    'title'     => 'Settings',
    'user'      => $user,
    'addresses' => addresses_for_user((int)$user['id']),
]);
