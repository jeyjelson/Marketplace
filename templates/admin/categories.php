<h1>Manage categories</h1>
<?php partial('admin_nav'); ?>

<div class="panel">
  <h2 class="no-mt">New category</h2>
  <form method="post" class="form"><?= csrf_field() ?>
    <input type="hidden" name="action" value="create">
    <div class="row">
      <label>Name<input name="name" required></label>
      <label>Icon <span class="muted small">(an emoji)</span><input name="icon" placeholder="📦" maxlength="8"></label>
    </div>
    <div class="row-end"><button class="btn btn-primary">Create category</button></div>
  </form>
</div>

<div class="panel">
  <h2 class="no-mt">Existing categories</h2>
  <?php foreach ($categories as $c): ?>
    <form method="post" class="address-row"><?= csrf_field() ?>
      <input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
      <div class="cat-fields">
        <input name="icon" value="<?= e($c['icon']) ?>" class="cat-icon" maxlength="8">
        <input name="name" value="<?= e($c['name']) ?>" class="grow" required>
        <span class="muted small"><?= (int)$c['listing_count'] ?> listing<?= $c['listing_count'] == 1 ? '' : 's' ?></span>
      </div>
      <div class="actions">
        <button class="btn btn-sm">Save</button>
      </div>
    </form>
    <?php if ((int)$c['listing_count'] === 0): ?>
      <form method="post" class="inline" style="margin:-10px 0 14px" onsubmit="return confirm('Delete this category?')"><?= csrf_field() ?>
        <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <button class="btn btn-sm btn-danger">Delete</button>
      </form>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
