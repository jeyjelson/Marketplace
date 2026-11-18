<?php
$user = current_user();
if (!is_post()) not_found();
$listingId = (int)($_POST['listing_id'] ?? 0);
if (!listing_find($listingId)) not_found();
$now = favourite_toggle((int)$user['id'], $listingId);
flash('success', $now ? 'Added to your favourites.' : 'Removed from your favourites.');
redirect($_POST['back'] ?? '/listing?id=' . $listingId);
