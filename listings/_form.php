<?php
/** Shared validation for create/edit. Returns [data, errors]. */
function listing_form_input(): array
{
    $d = [
        'title'          => trim($_POST['title'] ?? ''),
        'description'    => trim($_POST['description'] ?? ''),
        'category_id'    => (int)($_POST['category_id'] ?? 0),
        'price'          => $_POST['price'] ?? '',
        'quantity'       => (int)($_POST['quantity'] ?? 1),
        'item_condition' => $_POST['item_condition'] ?? 'good',
        'location'       => trim($_POST['location'] ?? ''),
    ];
    $errors = [];
    if ($d['title'] === '') $errors[] = 'Title is required.';
    if ($d['description'] === '') $errors[] = 'Description is required.';
    if (!is_numeric($d['price']) || $d['price'] < 0) $errors[] = 'Enter a valid price.';
    if ($d['quantity'] < 0) $errors[] = 'Quantity cannot be negative.';
    if (!in_array($d['item_condition'], ['new', 'like new', 'good', 'fair'], true)) $errors[] = 'Invalid condition.';
    if ($d['category_id'] < 1) $errors[] = 'Choose a category.';
    return [$d, $errors];
}

function save_listing_photos(int $listingId): int
{
    $n = 0;
    foreach (collect_files('photos') as $f) {
        if ($name = save_image($f)) {
            listing_add_image($listingId, $name);
            $n++;
        }
    }
    return $n;
}
