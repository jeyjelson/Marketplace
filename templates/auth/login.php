<div class="auth-wrap">
  <div class="panel">
    <h1>Welcome back</h1>
    <p class="muted">Log in to buy, sell and chat.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form"><?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <label>Email<input type="email" name="email" value="<?= e($email) ?>" required autofocus></label>
      <label>Password<input type="password" name="password" required></label>
      <button class="btn btn-primary btn-block">Log in</button>
    </form>
    <p class="muted center">New here? <a href="/register">Create an account</a></p>
  </div>
</div>
