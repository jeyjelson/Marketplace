<?php
if (!is_post()) redirect('/admin/listings');
$listing = listing_find((int)($_POST['id'] ?? 0));
if ($listing) {
    listing_set_featured((int)$listing['id'], !$listing['featured']);
    flash('success', $listing['featured'] ? 'Listing unfeatured.' : 'Listing featured.');
}
redirect('/admin/listings');
