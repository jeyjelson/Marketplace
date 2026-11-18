<h1>Messages</h1>
<?php if (!$threads): ?>
  <div class="empty"><div class="big-emoji">💬</div><p>No conversations yet. Open a listing and tap “Message seller”.</p></div>
<?php else: ?>
<div class="panel thread-list">
  <?php foreach ($threads as $t): $other = (int)$t['buyer_id'] === (int)$me['id'] ? $t['seller_name'] : $t['buyer_name']; ?>
  <a class="thread-row" href="/messages/thread?id=<?= (int)$t['id'] ?>">
    <?php partial('avatar', ['u' => ['name' => $other, 'avatar' => null], 'size' => 44]); ?>
    <div class="grow">
      <div class="strong"><?= e($other) ?> <?php if ($t['unread']): ?><span class="pill"><?= (int)$t['unread'] ?></span><?php endif; ?></div>
      <div class="muted small">Re: <?= e($t['listing_title'] ?? '(listing removed)') ?></div>
      <div class="snippet"><?= e(mb_strimwidth((string)$t['last_body'], 0, 90, '…')) ?></div>
    </div>
    <div class="muted small"><?= $t['last_at'] ? nice_date($t['last_at']) : '' ?></div>
  </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>
