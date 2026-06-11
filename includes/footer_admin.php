    </div>
  </main>
</div>
<div class="toast-wrap" id="toast-wrap"></div>
<script src="<?= e(ASSET_URL) ?>/js/app.js"></script>
<script src="<?= e(ASSET_URL) ?>/js/admin.js"></script>
<?php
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
