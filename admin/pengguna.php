<?php
/* berkas: admin/pengguna.php | isi: daftar pengguna (nama, usia, no HP orang tua, progres) dan tombol hapus. */
require __DIR__ . '/_inti.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {   // tombol Hapus ditekan
  $db->prepare('DELETE FROM users WHERE id = ?')->execute([(int)$_POST['hapus']]);
  header('Location: pengguna.php'); exit;
}

$totalMateri = (int)$db->query('SELECT COUNT(*) FROM materi')->fetchColumn();
$daftar = $db->query('SELECT u.*, (SELECT COUNT(*) FROM progres p WHERE p.user_id = u.id) AS selesai
  FROM users u ORDER BY u.id DESC')->fetchAll();

kepala('Kelola pengguna');
?>
<div class="card">
  <table class="tabel">
    <tr><th>Nama</th><th>Usia</th><th>No. HP orang tua</th><th>Progres</th><th>Daftar</th><th></th></tr>
    <?php foreach ($daftar as $u): ?>
    <tr>
      <td><?= h($u['nama']) ?></td>
      <td><?= (int)$u['usia'] ?></td>
      <td><?= h($u['hp_ortu']) ?></td>
      <td><?= $totalMateri ? round($u['selesai'] / $totalMateri * 100) : 0 ?>%</td>
      <td><?= h($u['dibuat']) ?></td>
      <td><form method="post" onsubmit="return confirm('Hapus pengguna ini?')"><button class="btn btn-out" name="hapus" value="<?= (int)$u['id'] ?>">Hapus</button></form></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php if (!$daftar): ?><p>Belum ada pengguna.</p><?php endif; ?>
</div>
<?php kaki();
