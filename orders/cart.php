<?php
$user = current_user();
$items = cart_items((int)$user['id']);
$total = array_sum(array_map(fn($i) => $i['price'] * $i['cart_qty'], $items));
render('orders/cart', ['title' => 'Your cart', 'items' => $items, 'total' => $total]);
