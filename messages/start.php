<?php
$user = current_user();
$listing = listing_find((int)($_POST['listing_id'] ?? 0));
if (!is_post() || !$listing) not_found();
if ((int)$listing['seller_id'] === (int)$user['id']) {
    flash('error', 'This is your own listing.');
    redirect('/listing?id=' . $listing['id']);
}
$tid = thread_get_or_create((int)$listing['id'], (int)$user['id'], (int)$listing['seller_id']);
redirect('/messages/thread?id=' . $tid);
