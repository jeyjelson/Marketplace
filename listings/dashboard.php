<?php
$user = current_user();
$uid = (int)$user['id'];
render('listings/dashboard', [
    'title'    => 'Seller dashboard',
    'stats'    => seller_stats($uid),
    'listings' => listings_by_seller($uid),
    'sales'    => sales_for_seller($uid),
]);
