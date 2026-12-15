<?php /** @var array $g @var int $i */ $thumb = $g['kind'] === 'image' ? $g['url'] : $g['poster_url']; ?>
<button class="g-item g-<?= e($g['kind']) ?>" data-open="<?= $i ?>" aria-label="Open <?= e($g['title'] ?: ($g['kind'] === 'image' ? 'photo' : 'video')) ?>">
  <?php if ($thumb): ?>
    <img src="<?= e($thumb) ?>" alt="<?= e($g['title'] ?: ($g['car_title'] ?? 'FDGLM gallery')) ?>" loading="<?= $i < 6 ? 'eager' : 'lazy' ?>" decoding="async">
  <?php elseif ($g['kind'] === 'video'): ?>
    <video src="<?= e($g['url']) ?>#t=1" preload="metadata" muted playsinline></video>
  <?php else: ?>
    <span class="g-ph"><?= icon('camera', 34) ?><?= e(ucfirst((string)$g['provider'])) ?></span>
  <?php endif; ?>
  <?php if ($g['kind'] !== 'image'): ?>
    <span class="g-play"><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span>
    <?php if ($g['duration']): ?><span class="g-dur"><?= fmt_duration((int)$g['duration']) ?></span><?php endif; ?>
  <?php endif; ?>
  <?php if ($g['title'] || $g['car_title']): ?>
    <span class="g-cap"><b><?= e($g['title'] ?: $g['car_title']) ?></b><?php if ($g['car_title'] && $g['car_status'] !== 'sold'): ?><small><?= naira($g['car_price']) ?></small><?php elseif ($g['car_status'] === 'sold'): ?><small>Sold</small><?php endif; ?></span>
  <?php endif; ?>
</button>
