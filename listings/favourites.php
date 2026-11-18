<?php
$user = current_user();
render('listings/favourites', ['title' => 'Your favourites', 'listings' => favourites_for_user((int)$user['id'])]);
