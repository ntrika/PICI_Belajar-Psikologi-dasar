<?php
/* berkas: admin/_inti.php | isi: hal yang dipakai semua halaman admin: sambungan database, pengaman login, dan kepala/kaki halaman. */
require __DIR__ . '/../api/db.php';

// htmlspecialchars: mengubah karakter berbahaya jadi aman saat ditampilkan di halaman
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// kalau belum login sebagai admin, lempar ke halaman login
function wajib_admin() {
  if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
}

function kepala($judul) {
  echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">'
     . '<title>' . h($judul) . ' - Admin Picii</title>'
     . '<link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css">'
     . '</head><body><main class="app"><div class="page">';
  if (!empty($_SESSION['admin'])) {
    echo '<nav class="anav"><b>Admin Picii</b><a href="index.php">Dashboard</a><a href="pengguna.php">Pengguna</a><a href="materi.php">Materi</a><a href="login.php?keluar=1">Keluar</a></nav>';
  }
  echo '<h2>' . h($judul) . '</h2>';
}

function kaki() { echo '</div></main></body></html>'; }
