<?php
$user = current_user();
if (!is_post()) not_found();
cart_set((int)$user['id'], (int)($_POST['listing_id'] ?? 0), (int)($_POST['quantity'] ?? 1));
redirect('/cart');
