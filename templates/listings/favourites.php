<h1>Your favourites</h1>
<?php if (!$listings): ?>
  <div class="empty"><div class="big-emoji">♡</div><p>You haven't favourited anything yet.</p><a class="btn btn-primary" href="/">Browse listings</a></div>
<?php else: ?>
  <div class="grid"><?php foreach ($listings as $l) partial('card', ['l' => $l]); ?></div>
<?php endif; ?>
