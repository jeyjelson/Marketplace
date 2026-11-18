<?php
$user = current_user();
$uid = (int)$user['id'];
$thread = thread_find((int)($_GET['id'] ?? 0));
if (!$thread || ((int)$thread['buyer_id'] !== $uid && (int)$thread['seller_id'] !== $uid)) not_found();

if (is_post()) {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        message_add((int)$thread['id'], $uid, $body);
    }
    redirect('/messages/thread?id=' . $thread['id'] . '#end');
}
thread_mark_read((int)$thread['id'], $uid);
$other = (int)$thread['buyer_id'] === $uid ? $thread['seller_name'] : $thread['buyer_name'];
render('messages/thread', [
    'title' => 'Chat with ' . $other, 'thread' => $thread, 'other' => $other,
    'messages' => messages_in_thread((int)$thread['id']), 'me' => $user,
]);
