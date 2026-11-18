<?php
$user = current_user();
if (!is_post()) redirect('/settings');

$d = [
    'label'      => trim($_POST['label'] ?? '') ?: 'Home',
    'line1'      => trim($_POST['line1'] ?? ''),
    'line2'      => trim($_POST['line2'] ?? ''),
    'city'       => trim($_POST['city'] ?? ''),
    'postcode'   => trim($_POST['postcode'] ?? ''),
    'country'    => trim($_POST['country'] ?? ''),
    'is_default' => !empty($_POST['is_default']),
];
if ($d['line1'] === '' || $d['city'] === '' || $d['postcode'] === '' || $d['country'] === '') {
    flash('error', 'Please fill in address line 1, city, postcode and country.');
} else {
    address_create((int)$user['id'], $d);
    flash('success', 'Address saved.');
}
redirect('/settings');
