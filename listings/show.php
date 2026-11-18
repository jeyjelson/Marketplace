<?php
$listing = listing_find((int)($_GET['id'] ?? 0));
if (!$listing) not_found();
$me = current_user();
$id = (int)$listing['id'];
render('listings/show', [
    'title'   => $listing['title'],
    'listing' => $listing,
    'images'  => listing_images($id),
    'reviews' => reviews_for_listing($id),
    'me'      => $me,
    'canManage' => $me && ($me['role'] === 'admin' || (int)$me['id'] === (int)$listing['seller_id']),
    'isFav'   => $me && $me['role'] === 'buyer' && is_favourited((int)$me['id'], $id),
]);
