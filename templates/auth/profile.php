<div class="narrow">
  <h1>Your profile</h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" class="panel form"><?= csrf_field() ?>
    <div class="profile-head">
      <?php partial('avatar', ['u' => $user, 'size' => 88]); ?>
      <div>
        <div class="strong"><?= e($user['email']) ?></div>
        <span class="badge badge-role"><?= e($user['role']) ?></span>
        <div class="muted small">Member since <?= nice_date($user['created_at']) ?></div>
        <a class="small" href="/user?id=<?= (int)$user['id'] ?>">View public profile →</a>
      </div>
    </div>
    <label>Avatar image<input type="file" name="avatar" accept="image/*"></label>
    <label>Name<input name="name" value="<?= e($user['name']) ?>" required></label>
    <label>Bio<textarea name="bio" rows="4" placeholder="Tell people a little about yourself"><?= e($user['bio']) ?></textarea></label>
    <label>New password <span class="muted">(leave blank to keep current)</span><input type="password" name="new_password" minlength="8"></label>
    <button class="btn btn-primary">Save changes</button>
  </form>
</div>
