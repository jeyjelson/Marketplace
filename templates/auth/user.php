<div class="panel profile-head big">
  <?php partial('avatar', ['u' => $profile, 'size' => 96]); ?>
  <div>
    <h1><?= e($profile['name']) ?></h1>
    <span class="badge badge-role"><?= e($profile['role']) ?></span>
    <span class="muted small"> · Joined <?= nice_date($profile['created_at']) ?></span>
    <p><?= $profile['bio'] ? nl2br(e($profile['bio'])) : '<span class="muted">No bio yet.</span>' ?></p>
  </div>
</div>
<?php if ($profile['role'] === 'seller'): ?>
  <h2>Listings by <?= e($profile['name']) ?></h2>
  <?php if ($listings): ?>
    <div class="grid"><?php foreach ($listings as $l) partial('card', ['l' => $l]); ?></div>
  <?php else: ?><p class="muted">No active listings.</p><?php endif; ?>
<?php endif; ?>
