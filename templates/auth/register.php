<div class="auth-wrap">
  <div class="panel">
    <h1>Create your account</h1>
    <p class="muted">Join to buy or sell locally.</p>
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" class="form"><?= csrf_field() ?>
      <label>Full name<input name="name" value="<?= e($old['name']) ?>" required></label>
      <label>Email<input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
      <label>Password<input type="password" name="password" minlength="8" required></label>
      <div class="label">I want to…</div>
      <div class="role-pick">
        <label class="role-opt"><input type="radio" name="role" value="buyer" <?= $old['role'] === 'buyer' ? 'checked' : '' ?>><span>🛒 <b>Buy</b> things</span></label>
        <label class="role-opt"><input type="radio" name="role" value="seller" <?= $old['role'] === 'seller' ? 'checked' : '' ?>><span>🏷️ <b>Sell</b> things</span></label>
      </div>
      <button class="btn btn-primary btn-block">Create account</button>
    </form>
    <p class="muted center">Already registered? <a href="/login">Log in</a></p>
  </div>
</div>
