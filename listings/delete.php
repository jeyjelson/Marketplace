<?php
$user = current_user();
$listing = listing_find((int)($_POST['id'] ?? 0));
if (!is_post() || !$listing) not_found();
if ($user['role'] !== 'admin' && (int)$listing['seller_id'] !== (int)$user['id']) {
    http_response_code(403);
    render('403', ['title' => 'Forbidden']);
    exit;
}
listing_delete((int)$listing['id']);
flash('success', 'Listing deleted.');
redirect($user['role'] === 'admin' ? '/admin/listings' : '/seller/dashboard');
