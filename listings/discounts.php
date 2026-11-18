<?php
$user = current_user();
render('listings/discounts', ['title' => 'Discount codes', 'discounts' => discounts_for_seller((int)$user['id'])]);
