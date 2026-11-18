<?php $size = $size ?? 40; ?>
<?php if (!empty($u['avatar'])): ?>
  <img class="avatar" style="width:<?= (int)$size ?>px;height:<?= (int)$size ?>px" src="<?= e(image_url($u['avatar'])) ?>" alt="">
<?php else: ?>
  <span class="avatar avatar-ph" style="width:<?= (int)$size ?>px;height:<?= (int)$size ?>px;font-size:<?= (int)($size * .42) ?>px"><?= e(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span>
<?php endif; ?>
