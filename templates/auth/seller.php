<div class="panel profile-head big">
  <?php partial('avatar', ['u' => $profile, 'size' => 96]); ?>
  <div>
    <h1><?= e($profile['name']) ?></h1>
    <span class="badge badge-role">seller</span>
    <span class="muted small"> · Joined <?= nice_date($profile['created_at']) ?></span>
    <?php if ($rating['avg_rating'] !== null): ?>
      <div class="rating"><?= stars($rating['avg_rating']) ?> <?= e($rating['avg_rating']) ?> <span class="muted">(<?= (int)$rating['review_count'] ?> reviews across all listings)</span></div>
    <?php else: ?><p class="muted small">No reviews yet.</p><?php endif; ?>
    <p><?= $profile['bio'] ? nl2br(e($profile['bio'])) : '<span class="muted">No bio yet.</span>' ?></p>
  </div>
</div>
<h2>Listings by <?= e($profile['name']) ?></h2>
<?php if ($listings): ?>
  <div class="grid"><?php foreach ($listings as $l) partial('card', ['l' => $l]); ?></div>
<?php else: ?><p class="muted">No active listings.</p><?php endif; ?>
