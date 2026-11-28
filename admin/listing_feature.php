<?php
if (!is_post()) redirect('/admin/listings');
$listing = listing_find((int)($_POST['id'] ?? 0));
if ($listing) {
    listing_set_featured((int)$listing['id'], !$listing['featured']);
    audit($listing['featured'] ? 'admin_listing_unfeature' : 'admin_listing_feature', "listing #{$listing['id']}");
    flash('success', $listing['featured'] ? 'Listing unfeatured.' : 'Listing featured.');
}
redirect('/admin/listings');
