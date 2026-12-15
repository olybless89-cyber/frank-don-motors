<?php
$carOpts = fn($sel = null) => '<option value="">Not linked to a car</option>' . implode('', array_map(fn($c) => '<option value="' . (int)$c['id'] . '"' . ((int)$sel === (int)$c['id'] ? ' selected' : '') . '>' . e($c['title']) . '</option>', $cars));
$toBytes = function (string $v): int { $n = (float)$v; $u = strtolower(substr(trim($v), -1)); return (int)($n * (['g' => 1073741824, 'm' => 1048576, 'k' => 1024][$u] ?? 1)); };
$maxUpload = min($toBytes((string)ini_get('upload_max_filesize')), $toBytes((string)ini_get('post_max_size'))) ?: 200 * 1048576;
?>
<div class="a-head">
  <h1>Gallery</h1>
  <div class="nowrap"><a href="/gallery" target="_blank" class="btn btn-outline">View gallery page</a> <a href="/admin/storage-check" class="btn btn-outline">Storage check</a></div>
</div>


<div class="a-cols">
  <div class="panel">
    <h2>Upload photos and videos</h2>
    <p class="muted">Select several files at once. Photos: JPG, PNG or WebP up to 15 MB. Videos: MP4, MOV or WebM up to <?= e(round(min($maxUpload, GALLERY_MAX_VIDEO) / 1048576)) ?> MB. For iPhone videos, set Camera › Formats to "Most Compatible" so they play in every browser.</p>
    <form class="form" id="upload-form" onsubmit="return false">
      <?= csrf_field() ?>
      <label class="dropzone" id="dropzone">
        <input type="file" id="files" multiple accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm,video/x-m4v">
        <span><?= icon('camera', 28) ?><b>Choose photos or videos</b><small>or drag and drop them here</small></span>
      </label>
      <div class="two">
        <label>Title (optional)<input id="u-title" maxlength="160" placeholder="e.g. Range Rover walkaround"></label>
        <label>Link to a car (optional)<select id="u-car"><?= $carOpts() ?></select></label>
      </div>
      <label>Caption (optional)<textarea id="u-caption" rows="2" maxlength="600"></textarea></label>
      <label class="check"><input type="checkbox" id="u-featured" value="1"> Feature on the homepage</label>
      <button class="btn btn-gold" id="u-start" type="button">Upload</button>
      <ul class="upload-list" id="upload-list"></ul>
    </form>
  </div>
  <div class="panel">
    <h2>Add a video link</h2>
    <p class="muted">YouTube, TikTok, Instagram or Facebook. It plays inside your gallery without using storage.</p>
    <form method="post" action="/admin/gallery/link" class="form">
      <?= csrf_field() ?>
      <label>Video link<input name="link" type="url" required placeholder="https://www.youtube.com/watch?v=…"></label>
      <label>Title (optional)<input name="title" maxlength="160"></label>
      <label>Link to a car (optional)<select name="car_id"><?= $carOpts() ?></select></label>
      <label class="check"><input type="checkbox" name="featured" value="1"> Feature on the homepage</label>
      <button class="btn btn-gold">Add video link</button>
    </form>
    <p class="muted" style="margin-top:1.2rem">Uploaded media: <b><?= fmt_bytes($used) ?></b> of 5 GB free storage.</p>
  </div>
</div>

<div class="panel">
  <h2>In the gallery (<?= count($items) ?>)</h2>
  <?php if (!$items): ?><p class="muted">Nothing yet. Upload your first photos or videos above.</p><?php endif; ?>
  <div class="g-admin">
    <?php foreach ($items as $g): ?>
      <form method="post" action="/admin/gallery/<?= (int)$g['id'] ?>/update" class="g-admin-item form" id="g<?= (int)$g['id'] ?>">
        <?= csrf_field() ?>
        <div class="g-admin-media">
          <?php if ($g['kind'] === 'video'): ?>
            <video src="<?= e($g['url']) ?>" <?= $g['poster_url'] ? 'poster="' . e($g['poster_url']) . '"' : '' ?> preload="none" controls playsinline></video>
          <?php elseif ($g['kind'] === 'embed'): ?>
            <?php if ($g['poster_url']): ?><img src="<?= e($g['poster_url']) ?>" alt="" loading="lazy"><?php else: ?><div class="g-embed-ph"><?= e(ucfirst((string)$g['provider'])) ?> video</div><?php endif; ?>
          <?php else: ?>
            <img src="<?= e($g['url']) ?>" alt="" loading="lazy">
          <?php endif; ?>
          <span class="tag tag-sm"><?= $g['kind'] === 'image' ? 'Photo' : ($g['kind'] === 'video' ? 'Video ' . fmt_duration($g['duration'] ? (int)$g['duration'] : null) : ucfirst((string)$g['provider'])) ?></span>
        </div>
        <label>Title<input name="title" value="<?= e($g['title']) ?>" maxlength="160"></label>
        <label>Caption<textarea name="caption" rows="2" maxlength="600"><?= e($g['caption']) ?></textarea></label>
        <label>Car<select name="car_id"><?= $carOpts($g['car_id']) ?></select></label>
        <label class="check"><input type="checkbox" name="featured" value="1" <?= $g['featured'] ? 'checked' : '' ?>> Featured</label>
        <div class="g-admin-actions">
          <button class="btn btn-gold btn-sm">Save</button>
          <button class="btn btn-outline btn-sm" formaction="/admin/gallery/<?= (int)$g['id'] ?>/top">Move to top</button>
          <button class="btn btn-danger btn-sm" formaction="/admin/gallery/<?= (int)$g['id'] ?>/delete" onclick="return confirm('Delete this from the gallery? This can\'t be undone.')">Delete</button>
        </div>
      </form>
    <?php endforeach; ?>
  </div>
</div>

<script>
(() => {
  const input = document.getElementById('files'), list = document.getElementById('upload-list'), start = document.getElementById('u-start');
  const dz = document.getElementById('dropzone');
  const csrf = document.querySelector('#upload-form input[name=_csrf]').value;
  const MAX = <?= (int)min($maxUpload, GALLERY_MAX_VIDEO) ?>;
  let queue = [];
  // Grab a still frame and the length of a video in the browser, so the server doesn't need ffmpeg.
  const probe = file => new Promise(res => {
    const v = document.createElement('video'), url = URL.createObjectURL(file);
    let done = false; const fin = r => { if (done) return; done = true; URL.revokeObjectURL(url); res(r); };
    v.muted = true; v.playsInline = true; v.preload = 'auto'; v.src = url;
    v.addEventListener('loadedmetadata', () => { v.currentTime = Math.min(1.5, (v.duration || 1) / 3); });
    v.addEventListener('seeked', () => {
      const w = v.videoWidth, h = v.videoHeight, meta = { duration: v.duration, width: w, height: h };
      if (!w) return fin(meta);
      const c = document.createElement('canvas'), s = Math.min(1, 1280 / w);
      c.width = Math.round(w * s); c.height = Math.round(h * s);
      c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
      c.toBlob(b => fin({ ...meta, poster: b }), 'image/jpeg', 0.82);
    });
    v.addEventListener('error', () => fin({}));
    setTimeout(() => fin({}), 15000);
  });
  const fmt = b => b > 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.round(b / 1024) + ' KB';
  const render = () => {
    list.innerHTML = '';
    queue.forEach(q => {
      const li = document.createElement('li');
      li.innerHTML = `<span class="u-name"></span><span class="u-size">${fmt(q.file.size)}</span><span class="u-bar"><i style="width:${q.pct || 0}%"></i></span><span class="u-status"></span>`;
      li.querySelector('.u-name').textContent = q.file.name;
      li.querySelector('.u-status').textContent = q.status || 'Ready';
      li.className = q.state || '';
      list.appendChild(li);
    });
    start.disabled = !queue.some(q => !q.state);
  };
  const add = files => { [...files].forEach(f => queue.push({ file: f })); render(); };
  input.addEventListener('change', () => add(input.files));
  ['dragover', 'dragenter'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('over'); }));
  ['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('over'); }));
  dz.addEventListener('drop', e => add(e.dataTransfer.files));
  const send = q => new Promise(async res => {
    if (q.file.size > MAX) { q.state = 'fail'; q.status = 'Too large for this server (max ' + fmt(MAX) + ').'; render(); return res(); }
    const fd = new FormData();
    fd.append('_csrf', csrf); fd.append('file', q.file);
    if (q.file.type.startsWith('video/')) {
      q.status = 'Preparing…'; render();
      const m = await probe(q.file);
      if (m.poster) fd.append('poster', m.poster, 'poster.jpg');
      if (m.duration) fd.append('duration', m.duration);
      if (m.width) { fd.append('width', m.width); fd.append('height', m.height); }
    }
    fd.append('title', document.getElementById('u-title').value);
    fd.append('caption', document.getElementById('u-caption').value);
    fd.append('car_id', document.getElementById('u-car').value);
    if (document.getElementById('u-featured').checked) fd.append('featured', '1');
    const x = new XMLHttpRequest();
    x.open('POST', '/admin/gallery/upload');
    x.upload.onprogress = e => { if (e.lengthComputable) { q.pct = Math.round(e.loaded / e.total * 100); q.status = q.pct < 100 ? q.pct + '%' : 'Processing…'; render(); } };
    x.onload = () => {
      let r = {}; try { r = JSON.parse(x.responseText); } catch (e) {}
      if (x.status === 200 && r.ok) { q.state = 'done'; q.status = 'Uploaded'; q.pct = 100; }
      else { q.state = 'fail'; q.status = r.error || (x.status === 413 ? 'File too large' : 'Upload failed'); }
      render(); res();
    };
    x.onerror = () => { q.state = 'fail'; q.status = 'Network error. Check your connection and try again.'; render(); res(); };
    x.send(fd);
  });
  start.addEventListener('click', async () => {
    start.disabled = true; input.disabled = true;
    for (const q of queue) if (!q.state) { q.state = 'busy'; q.status = 'Starting…'; render(); await send(q); }
    input.disabled = false;
    if (queue.every(q => q.state === 'done')) setTimeout(() => location.reload(), 900);
  });
  render();
})();
</script>
