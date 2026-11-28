<p class="crumbs"><a href="/messages">← All messages</a></p>
<div class="panel chat">
  <div class="chat-head">
    <?php partial('avatar', ['u' => ['name' => $other, 'avatar' => null], 'size' => 40]); ?>
    <div><div class="strong"><?= e($other) ?></div>
    <div class="muted small">Re: <?php if ($thread['listing_id']): ?><a href="/listing?id=<?= (int)$thread['listing_id'] ?>"><?= e($thread['listing_title']) ?></a><?php else: ?>(listing removed)<?php endif; ?></div></div>
  </div>
  <div class="chat-body">
    <?php if (!$messages): ?><p class="muted center">Say hello 👋</p><?php endif; ?>
    <?php foreach ($messages as $m): $mine = (int)$m['sender_id'] === (int)$me['id']; ?>
      <div class="bubble-row <?= $mine ? 'mine' : '' ?>">
        <div class="bubble"><?= nl2br(e($m['body'])) ?><div class="bubble-time"><?= date('M j, H:i', strtotime($m['created_at'])) ?></div></div>
      </div>
    <?php endforeach; ?>
    <div id="end"></div>
  </div>
  <form method="post" class="chat-form"><?= csrf_field() ?>
    <textarea name="body" rows="2" placeholder="Write a message…" required></textarea>
    <button class="btn btn-primary">Send</button>
  </form>
</div>
