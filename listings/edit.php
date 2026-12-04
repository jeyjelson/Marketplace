<?php
require __DIR__ . '/_form.php';
$user = current_user();
$listing = listing_find((int)($_GET['id'] ?? 0));
if (!$listing) not_found();
if ($user['role'] !== 'admin' && (int)$listing['seller_id'] !== (int)$user['id']) {
    http_response_code(403);
    render('403', ['title' => 'Forbidden']);
    exit;
}
$errors = [];
if (is_post()) {
    [$data, $errors] = listing_form_input();
    if (!$errors) {
        listing_update((int)$listing['id'], $data);
        audit($user['role'] === 'admin' ? 'admin_listing_edit' : 'listing_edit', "listing #{$listing['id']} (seller #{$listing['seller_id']})");
        listing_remove_images((int)$listing['id'], $_POST['delete_images'] ?? []);
        save_listing_photos((int)$listing['id']);
        flash('success', 'Listing updated.');
        redirect('/listing?id=' . $listing['id']);
    }
    $listing = array_merge($listing, $data);
}
render('listings/form', [
    'title' => 'Edit listing', 'heading' => 'Edit listing', 'listing' => $listing,
    'images' => listing_images((int)$listing['id']), 'errors' => $errors, 'categories' => categories_all(),
]);
