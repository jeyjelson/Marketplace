<?php
require __DIR__ . '/_form.php';
$user = current_user();
$errors = [];
$data = ['title' => '', 'description' => '', 'category_id' => 0, 'price' => '', 'quantity' => 1,
         'item_condition' => 'good', 'location' => ''];

if (is_post()) {
    [$data, $errors] = listing_form_input();
    if (!$errors) {
        $id = listing_create((int)$user['id'], $data);
        save_listing_photos($id);
        flash('success', 'Listing published.');
        redirect('/listing?id=' . $id);
    }
}
render('listings/form', [
    'title' => 'New listing', 'heading' => 'Create a listing', 'listing' => $data,
    'images' => [], 'errors' => $errors, 'categories' => categories_all(),
]);
