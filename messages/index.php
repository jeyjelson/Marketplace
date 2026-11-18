<?php
$user = current_user();
render('messages/index', ['title' => 'Messages', 'threads' => threads_for_user((int)$user['id']), 'me' => $user]);
