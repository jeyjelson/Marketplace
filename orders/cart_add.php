<?php
$user = current_user();
$listing = listing_find((int)($_POST['listing_id'] ?? 0));
if (!is_post() || !$listing) not_found();
$qty = max(1, (int)($_POST['quantity'] ?? 1));
if ((int)$listing['seller_id'] === (int)$user['id']) {
    flash('error', 'You cannot buy your own listing.');
    redirect('/listing?id=' . $listing['id']);
}
if ($listing['status'] !== 'active' || $qty > $listing['quantity']) {
    flash('error', 'Not enough stock available.');
    redirect('/listing?id=' . $listing['id']);
}
cart_add((int)$user['id'], (int)$listing['id'], $qty);
flash('success', '"' . $listing['title'] . '" added to your cart.');
redirect('/cart');
