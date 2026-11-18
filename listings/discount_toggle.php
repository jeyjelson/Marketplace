<?php
$user = current_user();
if (!is_post()) redirect('/seller/discounts');
discount_toggle((int)($_POST['id'] ?? 0), (int)$user['id']);
redirect('/seller/discounts');
