<?php
$user = current_user();
$listing = listing_find((int)($_POST['listing_id'] ?? 0));
if (!is_post() || !$listing) not_found();
$rating = (int)($_POST['rating'] ?? 0);
$body = trim($_POST['body'] ?? '');
if ((int)$listing['seller_id'] === (int)$user['id']) {
    flash('error', 'You cannot review your own listing.');
} elseif ($rating < 1 || $rating > 5 || $body === '') {
    flash('error', 'Please choose a rating and write a comment.');
} else {
    review_add((int)$listing['id'], (int)$user['id'], $rating, $body);
    flash('success', 'Thanks for your review!');
}
redirect('/listing?id=' . $listing['id'] . '#reviews');
