<?php // Footer untuk halaman landing publik ?>
<footer style="padding: 28px 48px; border-top: 1px solid var(--line); background: var(--surface-2);">
  <div style="max-width: 1280px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 10px;">
      <span class="logo-mark" style="width: 28px; height: 28px; font-size: 16px; border-radius: 7px;">+</span>
      <div class="muted" style="font-size: 12.5px;">© <?= date('Y') ?> <?= e(HOSPITAL_NAME) ?> · <?= e(HOSPITAL_ADDRESS) ?></div>
    </div>
    <div class="muted" style="font-size: 12.5px; display: flex; gap: 20px;">
      <span style="display: inline-flex; gap: 6px; align-items: center;"><?= icon('Phone', 13) ?> <?= e(HOSPITAL_PHONE) ?></span>
      <span style="display: inline-flex; gap: 6px; align-items: center;"><?= icon('Mail', 13) ?> <?= e(HOSPITAL_EMAIL) ?></span>
    </div>
  </div>
</footer>
</div></div>
<div class="toast-wrap" id="toast-wrap"></div>
<script src="<?= e(ASSET_URL) ?>/js/app.js"></script>
<?php
// Render flash messages sebagai toast
$flashes = flash_take();
if ($flashes):
?>
<script>
<?php foreach ($flashes as $f): ?>
window.toast(<?= json_encode($f, JSON_UNESCAPED_UNICODE) ?>);
<?php endforeach; ?>
</script>
<?php endif; ?>
</body>
</html>
