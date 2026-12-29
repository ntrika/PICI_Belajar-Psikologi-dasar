<?php
/* berkas: api/user.php | isi: semua urusan pengguna: daftar, masuk, keluar, simpan profil, catat progres.
   dipanggil dari js/app.js lewat ambil('api/user.php', {aksi: '...'}).
   jawabannya selalu berupa "keadaan" pengguna: sudah login atau belum, profilnya, dan materi yang sudah selesai. */
require __DIR__ . '/db.php';

// keadaan pengguna yang sedang login (dibaca dari sesi)
function keadaan($db) {
  $q = $db->prepare('SELECT nama, usia, hp_ortu FROM users WHERE id = ?');
  $q->execute([$_SESSION['user_id'] ?? 0]);
  $u = $q->fetch();
  if (!$u) return ['login' => false];

  $q = $db->prepare('SELECT materi_id FROM progres WHERE user_id = ?');
  $q->execute([$_SESSION['user_id']]);
  $done = [];
  foreach ($q->fetchAll(PDO::FETCH_COLUMN) as $id) $done[$id] = true;   // bentuk {1: true, 3: true}
  return ['login' => true, 'profil' => $u, 'done' => $done];
}

$aksi  = $_POST['aksi'] ?? 'saya'; //"??" = "kalau tidak ada, pakai ini"
$nama  = trim($_POST['nama'] ?? '');
$usia  = (int)($_POST['usia'] ?? 0);
$hp    = trim($_POST['hp_ortu'] ?? '');
$pw    = $_POST['password'] ?? '';
$id    = $_SESSION['user_id'] ?? 0;
$error = '';

try {
  if ($aksi === 'daftar') {
    if ($nama === '' || strlen($pw) < 4) {
      $error = 'isi nama dan password dulu ya (password minimal 4 karakter)';
    } else {
      $db->prepare('INSERT INTO users (nama, usia, hp_ortu, password) VALUES (?, ?, ?, ?)') //Tanda ? = "kursi kosong" (placeholder) yg nntinya akan diisi nilainy 
         ->execute([$nama, $usia, $hp, password_hash($pw, PASSWORD_DEFAULT)]);   // password disimpan dalam bentuk hash/kode acak
      session_regenerate_id(true);
      $_SESSION['user_id'] = (int)$db->lastInsertId();
    }
  } elseif ($aksi === 'masuk') {
    $q = $db->prepare('SELECT id, password FROM users WHERE nama = ?');
    $q->execute([$nama]);
    $u = $q->fetch();
    if ($u && password_verify($pw, $u['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = (int)$u['id'];
    } else {
      $error = 'nama atau password salah';
    }
  } elseif ($aksi === 'keluar') {
    unset($_SESSION['user_id']);
  } elseif ($aksi === 'simpan' && $id) {                 // ubah data profil
    $db->prepare('UPDATE users SET nama = ?, usia = ?, hp_ortu = ? WHERE id = ?')->execute([$nama, $usia, $hp, $id]);
  } elseif ($aksi === 'progres' && $id) {                // catat materi selesai (INSERT IGNORE = kalau sudah ada, abaikan)
    $db->prepare('INSERT IGNORE INTO progres (user_id, materi_id) VALUES (?, ?)')->execute([$id, (int)($_POST['materi'] ?? 0)]);
  }
} catch (PDOException $e) {
  $error = 'gagal menyimpan, mungkin nama itu sudah dipakai orang lain';
}

$jawab = keadaan($db);
if ($error) $jawab['error'] = $error;
json_out($jawab);
