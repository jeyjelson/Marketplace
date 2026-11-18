<?php
$user = current_user();
if (!is_post()) not_found();
$type = $_POST['target_type'] ?? '';
$targetId = (int)($_POST['target_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');
$back = '/';
if ($type === 'listing' && ($l = listing_find($targetId))) {
    $back = '/listing?id=' . $l['id'];
} elseif ($type === 'review' && ($r = review_find($targetId))) {
    $back = '/listing?id=' . $r['listing_id'] . '#reviews';
} else {
    not_found();
}
if ($reason === '') {
    flash('error', 'Please tell us why you are reporting this.');
} else {
    report_create((int)$user['id'], $type, $targetId, mb_substr($reason, 0, 500));
    flash('success', 'Report sent. An admin will take a look.');
}
redirect($back);
