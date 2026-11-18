<?php
$user = current_user();
render('orders/index', ['title' => 'Your orders', 'orders' => orders_for_buyer((int)$user['id'])]);
