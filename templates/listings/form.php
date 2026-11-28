<div class="narrow">
  <h1><?= e($heading) ?></h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" class="panel form"><?= csrf_field() ?>
    <label>Title<input name="title" value="<?= e($listing['title']) ?>" required></label>
    <div class="row">
      <label>Category
        <select name="category_id" required>
          <option value="">Select…</option>
          <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$listing['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['icon'] . ' ' . $c['name']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Condition
        <select name="item_condition">
          <?php foreach (['new', 'like new', 'good', 'fair'] as $c): ?><option value="<?= $c ?>" <?= $listing['item_condition'] === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option><?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="row">
      <label>Price ($)<input type="number" name="price" step="0.01" min="0" value="<?= e($listing['price']) ?>" required></label>
      <label>Quantity<input type="number" name="quantity" min="0" value="<?= (int)$listing['quantity'] ?>" required></label>
      <label>Location<input name="location" value="<?= e($listing['location']) ?>" placeholder="e.g. Dublin 2"></label>
    </div>
    <label>Description<textarea name="description" rows="6" required><?= e($listing['description']) ?></textarea></label>

    <?php if ($images): ?>
      <div class="label">Current photos <span class="muted">(tick to remove)</span></div>
      <div class="thumb-row">
        <?php foreach ($images as $img): ?>
          <label class="thumb-pick"><img src="<?= e(image_url($img['filename'])) ?>" alt=""><input type="checkbox" name="delete_images[]" value="<?= (int)$img['id'] ?>"> Remove</label>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <label>Add photos<input type="file" name="photos[]" accept="image/*" multiple></label>
    <div class="row-end"><a class="btn" href="javascript:history.back()">Cancel</a><button class="btn btn-primary">Save listing</button></div>
  </form>
</div>
