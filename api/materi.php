<?php
/* berkas: api/materi.php. isi: mengirim semua materi ke halaman (pengganti isi js/data.js yang lama).
   bentuk jawabannya sama persis dengan MATERI di data.js, jadi halaman lain tidak perlu diubah. */
require __DIR__ . '/db.php';

$hasil = [];
foreach ($db->query('SELECT * FROM materi ORDER BY id') as $m) {
  $hasil[] = [
    'id'         => (int)$m['id'],
    'title'      => $m['judul'],
    'cover'      => $m['cover'],
    'desc'       => $m['deskripsi'],
    'moduls'     => json_decode($m['moduls'], true) ?: [],   // teks JSON diubah balik jadi daftar
    'kesimpulan' => $m['kesimpulan'],
    'quiz'       => json_decode($m['quiz'], true) ?: [],
  ];
}
json_out($hasil);
