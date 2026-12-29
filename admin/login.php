<?php
/* berkas: admin/login.php | isi: halaman login admin (username + password). */
require __DIR__ . '/_inti.php';

if (isset($_GET['keluar'])) unset($_SESSION['admin']);   // tombol "Keluar"

// akun admin pertama dibuat otomatis kalau tabel admin masih kosong: username "admin", password "admin123"
if (!$db->query('SELECT COUNT(*) FROM admin')->fetchColumn()) {
  $db->prepare('INSERT INTO admin (username, password) VALUES (?, ?)')->execute(['ucup', password_hash('ucup123', PASSWORD_DEFAULT)]); //pw akan kliatan hashh/acak
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $q = $db->prepare('SELECT id, password FROM admin WHERE username = ?');
  $q->execute([$_POST['username'] ?? '']);
  $a = $q->fetch();
  if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin'] = $a['id'];
    header('Location: index.php'); exit;
  }
  $error = 'username atau password salah';
}

kepala('Login admin');
?>
<style> 
  .page { /* posisi biar ditengah ver dan hor. */
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding-top: 0;
  }
  h1, h2 { text-align: center; }
  form.card { width: 100%; margin: 0; }
</style>
<form method="post" class="card" style="max-width:420px">
<form method="post" class="card" style="max-width:420px;margin:0 auto 22px">
  <label class="field" for="username">Username</label><input class="input" id="username" name="username" autocomplete="username">
  <label class="field" for="password">Password</label><input class="input" id="password" name="password" type="password" autocomplete="current-password">
  <button class="btn" style="width:100%;margin-top:20px">Masuk</button>
  <p class="feedback"><?= h($error) ?></p>
</form>
<?php kaki();
