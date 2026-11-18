<?php
$user = current_user();
if (!is_post()) redirect('/settings');
address_delete((int)($_POST['id'] ?? 0), (int)$user['id']);
flash('success', 'Address removed.');
redirect('/settings');
