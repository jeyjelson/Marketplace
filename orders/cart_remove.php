<?php
$user = current_user();
if (!is_post()) not_found();
cart_remove((int)$user['id'], (int)($_POST['listing_id'] ?? 0));
flash('success', 'Item removed.');
redirect('/cart');
