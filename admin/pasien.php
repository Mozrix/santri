<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'pasien';
$pageTitle  = 'Database <em>Pasien</em>';
$staff = require_staff();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['_action'] ?? '';
    require_admin();
    if ($action === 'delete') {
        try {
            User::delete((int)$_POST['id']);
            flash_set('warn', 'Pasien dihapus', '');
        } catch (Throwable $e) {
            flash_set('alert', 'Tidak bisa menghapus', $e->getMessage());
        }
    }
    redirect(ADMIN_URL . '/pasien.php');
}

$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$perPage = 25;
$users = User::listAll($search, $perPage, ($page - 1) * $perPage);
$total = User::count($search);
$pages = max(1, (int)ceil($total / $perPage));
$pageSub = "Total $total pasien terdaftar";

require __DIR__ . '/../includes/header_admin.php';
?>

<form method="GET" class="filterbar">
  <div class="search">
    <?= icon('Search', 14) ?>
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama, email, atau NIK…">
  </div>
  <button class="btn btn-outline btn-sm" type="submit">Cari</button>
  <?php if ($search): ?>
    <a class="btn btn-ghost btn-sm" href="?">Reset</a>
  <?php endif; ?>
</form>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>NIK</th>
        <th>Email</th>
        <th>HP</th>
        <th>Asuransi</th>
        <th>Tgl Daftar</th>
        <?php if (current_staff()['role'] === 'admin'): ?><th class="text-right">Aksi</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php if (!$users): ?>
        <tr><td colspan="7" class="text-center muted" style="padding: 48px;">Tidak ada pasien yang cocok.</td></tr>
      <?php else: foreach ($users as $u): ?>
        <tr>
          <td>
            <div style="display: flex; gap: 10px; align-items: center;">
              <div class="doctor-avatar" style="width: 30px; height: 30px; font-size: 11px;"><?= e(initials($u['name'])) ?></div>
              <div>
                <div class="strong"><?= e($u['name']) ?></div>
                <div class="muted" style="font-size: 11.5px;"><?= e($u['gender'] ?? '—') ?> · <?= e($u['blood_type'] ?? '—') ?></div>
              </div>
            </div>
          </td>
          <td class="mono"><?= e($u['nik']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['phone'] ?? '—') ?></td>
          <td>
            <span class="chip chip-neutral"><?= e($u['insurance_type']) ?></span>
            <?php if ($u['insurance_no']): ?><div class="muted mono" style="font-size: 11px; margin-top: 2px;"><?= e($u['insurance_no']) ?></div><?php endif; ?>
          </td>
          <td class="muted"><?= e(format_date_id($u['created_at'])) ?></td>
          <?php if (current_staff()['role'] === 'admin'): ?>
            <td class="text-right">
              <form method="POST" style="display: inline;" data-confirm="Hapus pasien ini? Riwayat antrean akan tetap tersimpan.">
                <?= csrf_field() ?>
                <input type="hidden" name="_action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button class="act-btn danger" type="submit"><?= icon('Trash', 11) ?> Hapus</button>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php if ($pages > 1): ?>
  <div style="display: flex; justify-content: center; gap: 6px; margin-top: 18px;">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a class="btn <?= $i === $page ? 'btn-dark' : 'btn-outline' ?> btn-sm" href="?q=<?= e($search) ?>&p=<?= $i ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
