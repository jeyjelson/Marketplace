<?php
// Lets a user download everything the app stores about them as a single JSON file.
$user = current_user();
$uid = (int)$user['id'];

$data = [
    'exported_at' => date('c'),
    'profile'     => [
        'id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role'],
        'bio' => $user['bio'], 'avatar' => image_url($user['avatar']), 'balance' => (float)$user['balance'],
        'created_at' => $user['created_at'],
    ],
    'addresses' => addresses_for_user($uid),
    'listings'  => $user['role'] === 'seller' ? listings_by_seller($uid) : [],
    'orders'    => $user['role'] === 'buyer'
        ? array_map(fn($o) => $o + ['items' => order_items((int)$o['id'])], orders_for_buyer($uid))
        : [],
    'messages'  => array_map(fn($t) => $t + ['messages' => messages_in_thread((int)$t['id'])], threads_for_user($uid)),
];

header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="marketplace-data-' . $uid . '.json"');
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
