<?php
/* berkas: admin/index.php | isi: dashboard admin: ringkasan angka + aktivitas terbaru. */
require __DIR__ . '/_inti.php';
wajib_admin();

$pengguna = (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$jumMateri = 0; $jumKuis = 0;
foreach ($db->query('SELECT quiz FROM materi') as $m) {
  $jumMateri++;
  $jumKuis += count(json_decode($m['quiz'], true) ?: []);   // hitung soal di tiap materi
}
$selesai = (int)$db->query('SELECT COUNT(*) FROM progres')->fetchColumn();
// progres rata-rata = materi selesai (semua pengguna) dibagi (jumlah pengguna x jumlah materi)
$rata = ($pengguna && $jumMateri) ? round($selesai / ($pengguna * $jumMateri) * 100) : 0;

$aktivitas = $db->query('SELECT u.nama, m.judul, p.waktu FROM progres p
  JOIN users u ON u.id = p.user_id JOIN materi m ON m.id = p.materi_id ORDER BY p.waktu DESC LIMIT 5')->fetchAll();

kepala('Dashboard');
?>
<div class="stats">
  <div class="fitur-card f0"><small>Total pengguna</small><h3><?= $pengguna ?></h3></div>
  <div class="fitur-card f1"><small>Total materi</small><h3><?= $jumMateri ?></h3></div>
  <div class="fitur-card f2"><small>Total soal kuis</small><h3><?= $jumKuis ?></h3></div>
  <div class="fitur-card c3"><small>Progres rata-rata</small><h3><?= $rata ?>%</h3></div>
</div>
<div class="card">
  <h3>Aktivitas terbaru</h3>
  <?php if (!$aktivitas): ?><p>Belum ada aktivitas.</p><?php endif; ?>
  <?php foreach ($aktivitas as $a): ?>
    <p><b><?= h($a['nama']) ?></b> menyelesaikan materi <?= h($a['judul']) ?> <small>(<?= h($a['waktu']) ?>)</small></p>
  <?php endforeach; ?>
</div>
<?php kaki();
