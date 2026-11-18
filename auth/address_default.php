<?php
$user = current_user();
if (!is_post()) redirect('/settings');
address_set_default((int)($_POST['id'] ?? 0), (int)$user['id']);
redirect('/settings');
