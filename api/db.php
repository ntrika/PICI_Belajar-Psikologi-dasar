<?php
/* berkas: api/db.php | isi: sambungan ke database + fungsi bantu. dipakai semua file PHP lain.
   bawaan XAMPP: user "root" dan password kosong. kalau MySQL-mu pakai password, isi di bagian '' kedua. */
if (session_status() === PHP_SESSION_NONE) session_start();   // sesi = cara server "mengingat" siapa yang sedang login

$db = new PDO('mysql:host=localhost;dbname=picii;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// kirim jawaban dalam bentuk JSON (bahasa yang dimengerti JavaScript) lalu berhenti
function json_out($data) {
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}
