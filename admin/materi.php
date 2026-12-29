<?php
/* berkas: admin/materi.php | isi: daftar materi + form tambah/edit materi (banner, video, modul, kesimpulan, kuis; jumlah modul dan soal bebas).
   alur: tombol ditekan (POST) -> simpan ke database -> kembali ke daftar. kalau tidak ada tombol ditekan -> tampilkan halaman. */
require __DIR__ . '/_inti.php';
wajib_admin();

// ================= 1. SIMPAN / HAPUS =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['hapus'])) {                                       // tombol Hapus
    $db->prepare('DELETE FROM materi WHERE id = ?')->execute([(int) $_POST['hapus']]);
    header('Location: materi.php');
    exit;
  }

  // modul: yang judulnya kosong dilewati. satu baris di kotak "langkah" = satu langkah
  $moduls = [];
  foreach ($_POST['mj'] ?? [] as $i => $judul) {
    if (trim($judul) === '')
      continue;
    $langkah = array_values(array_filter(array_map('trim', explode("\n", $_POST['ml'][$i]))));
    $moduls[] = ['judul' => trim($judul), 'intro' => trim($_POST['mi'][$i]), 'langkah' => $langkah];
  }
  // kuis: soal kosong dan pilihan kosong dilewati. 'a' = nomor jawaban benar (mulai dari 0, dihitung ulang setelah pilihan kosong dibuang)
  $quiz = [];
  foreach ($_POST['qs'] ?? [] as $i => $soal) {
    if (trim($soal) === '')
      continue;
    $benar = (int) ($_POST['qa'][$i] ?? 0);
    $opsi = [];
    $a = 0;
    foreach ($_POST['qo'][$i] ?? [] as $j => $teks) {
      if (trim($teks) === '')
        continue;
      if ($j === $benar)
        $a = count($opsi);
      $opsi[] = trim($teks);
    }
    $quiz[] = ['q' => trim($soal), 'o' => $opsi, 'a' => $a];
  }

  $isi = [
    trim($_POST['judul']),
    trim($_POST['deskripsi']),
    trim($_POST['kesimpulan']),
    json_encode($moduls, JSON_UNESCAPED_UNICODE),
    json_encode($quiz, JSON_UNESCAPED_UNICODE)
  ];
  $id = (int) $_POST['id'];

  //EDIT MATERIIIIIIIIIIII
  if ($id) {                                                          // edit materi lama
    $db->prepare('UPDATE materi SET judul=?, deskripsi=?, kesimpulan=?, moduls=?, quiz=? WHERE id=?')->execute(array_merge($isi, [$id]));
  } else {                                                            // materi baru
    $db->prepare("INSERT INTO materi (judul, deskripsi, kesimpulan, moduls, quiz, cover) VALUES (?, ?, ?, ?, ?, '')")->execute($isi);
    $id = (int) $db->lastInsertId();
  }

  //ADMIN EDIT VIDEO YG DITMBH DAN BENNER YG DIINPUT
  // banner: disimpan ke images/gambarmateri{id}.png (atau jpg/webp)
  $f = $_FILES['cover'] ?? null;
  if ($f && $f['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
      move_uploaded_file($f['tmp_name'], __DIR__ . "/../images/gambarmateri$id.$ext");
      $db->prepare('UPDATE materi SET cover = ? WHERE id = ?')->execute(["gambarmateri$id.$ext", $id]);
    }
  }
  // video: harus .mp4, disimpan ke video/video{id}.mp4 (nama ini yang dicari halaman materi)
  $v = $_FILES['video'] ?? null;
  if ($v && $v['error'] === UPLOAD_ERR_OK && strtolower(pathinfo($v['name'], PATHINFO_EXTENSION)) === 'mp4') {
    move_uploaded_file($v['tmp_name'], __DIR__ . "/../video/video$id.mp4");
  }
  header('Location: materi.php?pesan=' . urlencode('materi tersimpan'));
  exit;
}

// ================= 2. TAMPILKAN FORM (materi.php?id=3 atau ?baru=1) =================
$id = (int) ($_GET['id'] ?? 0);
if ($id || isset($_GET['baru'])) {
  $q = $db->prepare('SELECT * FROM materi WHERE id = ?');
  $q->execute([$id]);
  $m = $q->fetch() ?: ['id' => 0, 'judul' => '', 'deskripsi' => '', 'kesimpulan' => '', 'cover' => '', 'moduls' => '[]', 'quiz' => '[]'];
  $moduls = json_decode($m['moduls'], true) ?: [];
  $quiz = json_decode($m['quiz'], true) ?: [];
  kepala($id ? 'Edit materi' : 'Materi baru');
  ?>
  <p><a class="back" href="materi.php">← Kembali ke daftar materi</a></p>
  <form method="post" enctype="multipart/form-data" id="formMateri">
    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">

    <div class="card">
      <h3>Info materi</h3>
      <label class="field">Judul</label><input class="input" name="judul" value="<?= h($m['judul']) ?>" required>
      <label class="field">Deskripsi singkat</label><textarea class="input"
        name="deskripsi"><?= h($m['deskripsi']) ?></textarea>
      <label class="field">Banner / gambar materi
        <?= $m['cover'] ? '(gmbr skrng: ' . h($m['cover']) . ')' : '' ?></label><input type="file" name="cover"
        accept="image/*">
      <label class="field">Video kesimpulan (.mp4, blh dikosongin kok)</label><input type="file" name="video"
        accept="video/mp4">
    </div>

    <div id="daftarModul"></div>
    <p style="margin-bottom:22px"><button type="button" class="btn btn-out" id="tambahModul">+ Modul</button></p>

    <div class="card">
      <h3>Kesimpulan</h3>
      <textarea class="input" name="kesimpulan"><?= h($m['kesimpulan']) ?></textarea>
    </div>

    <!-- id=tambahsoal buat identitas untuk fungsii bawah/baris 180 --> 
    <div class="card">
      <h3>Kuis <small>(pilih bulatan di sbelah jawaban yg bnr)</small></h3>
      <div id="daftarSoal"></div> <!-- ini tata letak knp opsi soal dlu baru dsbwhnya btn +soal  -->  
      <button type="button" class="btn btn-out" id="tambahSoal" style="margin-top:18px">+ Soal</button> 
    </div>

    <button class="btn">Simpan</button>
  </form>

  <script>
    // data yang sudah tersimpan; modul dan soal dibuat dari sini, jadi tidak ada form kosong yang ikut muncul
    const DATA = <?= json_encode(['moduls' => $moduls, 'quiz' => $quiz], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    // ubah tulisan HTML jadi elemen
    const el = html => { const t = document.createElement('template'); t.innerHTML = html.trim(); return t.content.firstChild; };
    const bar = 'display:flex;justify-content:space-between;align-items:center;gap:12px';   // baris judul + tombol hapus

    // ---------- MODUL ----------
    function tambahModul(m = {}) {
      const k = el(`<div class="card modul">
      <h3 style="${bar}"><span class="no"></span><button type="button" class="btn btn-out kecil">Hapus modul</button></h3>
      <label class="field">Judul modul</label><input class="input" name="mj[]">
      <label class="field">Pengantar</label><input class="input" name="mi[]">
      <label class="field">Langkah-langkah (satu baris = satu langkah)</label><textarea class="input" name="ml[]"></textarea>
    </div>`);
      k.querySelector('[name="mj[]"]').value = m.judul || '';
      k.querySelector('[name="mi[]"]').value = m.intro || '';
      k.querySelector('textarea').value = (m.langkah || []).join('\n');
      k.querySelector('.kecil').onclick = () => { k.remove(); nomoriModul(); };
      document.getElementById('daftarModul').append(k);
      nomoriModul();
    }
    const nomoriModul = () => document.querySelectorAll('.modul .no').forEach((s, i) => s.textContent = 'Modul ' + (i + 1));

    // ---------- KUIS ----------
    //SEMUA BERKERJA SESUAI URUTAN YAK, TATA LETAKPUN BGITU, PERHATIKAN BTN +PILIHAN DSB
    let urutSoal = 0;   // nomor unik tiap soal, supaya bulatan jawaban benar tidak tertukar antar soal
    function tambahSoal(s = {}) { //FUNGSI BT TMBH SOAAAAAAAAAL yg id=tambahsoal
      const n = urutSoal++;
      const k = el(`<div class="soal" style="margin-top:22px">
      <div style="${bar}"><label class="field no-soal" style="margin:0"></label><button type="button" class="btn btn-out kecil hapus">Hapus soal</button></div>
      <input class="input" name="qs[${n}]" style="margin-top:6px">
      <div class="opsi"></div>
      <button type="button" class="btn btn-out kecil tambah" style="margin-top:10px">+ Pilihan</button> 
    </div>`);
      k.querySelector('[name^="qs"]').value = s.q || '';

      const tambahOpsi = (teks = '', benar = false) => {
        const p = el(`<div class="pil"><input type="radio" name="qa[${n}]"><input class="input" name="qo[${n}][]" placeholder="Pilihan"><button type="button" class="btn btn-out kecil">✕</button></div>`);
        p.children[0].checked = benar;
        p.children[1].value = teks;
        p.querySelector('.kecil').onclick = () => p.remove();
        k.querySelector('.opsi').append(p);
      };
      (s.o && s.o.length ? s.o : ['', '', '']).forEach((t, j) => tambahOpsi(t, j === (s.a || 0)));

      k.querySelector('.tambah').onclick = () => tambahOpsi();
      k.querySelector('.hapus').onclick = () => { k.remove(); nomoriSoal(); };
      document.getElementById('daftarSoal').append(k);
      nomoriSoal();
    }
    const nomoriSoal = () => document.querySelectorAll('.soal .no-soal').forEach((s, i) => s.textContent = 'Soal ' + (i + 1));

    // ---------- PASANG ----------
    DATA.moduls.forEach(tambahModul);
    DATA.quiz.forEach(tambahSoal);
    document.getElementById('tambahModul').onclick = () => tambahModul();
    document.getElementById('tambahSoal').onclick = () => tambahSoal(); //Cari tombol di HTML yang punya id="tambahSoal. kl diklik jlankan tambahSoal 
    //id nya di baris atas/111

    // sebelum dikirim: nomor jawaban benar disamakan dengan urutan pilihan di layar (karena pilihan bisa dihapus/ditambah)
    document.getElementById('formMateri').addEventListener('submit', () => {
      document.querySelectorAll('.soal').forEach(s => s.querySelectorAll('.pil input[type=radio]').forEach((r, j) => r.value = j));
    });
  </script>
  <?php
  kaki();
  exit;
}

// ================= 3. DAFTAR MATERI =================
kepala('Kelola materi');
if (isset($_GET['pesan']))
  echo '<p class="feedback">' . h($_GET['pesan']) . '</p>';
?>
<p style="margin-bottom:16px"><a class="btn" href="?baru=1">+ Materi baru</a></p>
<div class="card">
  <table class="tabel">
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Modul</th>
      <th>Soal</th>
      <th></th>
    </tr>
    <?php foreach ($db->query('SELECT id, judul, moduls, quiz FROM materi ORDER BY id') as $m): ?>
      <tr>
        <td><?= (int) $m['id'] ?></td>
        <td><?= h($m['judul']) ?></td>
        <td><?= count(json_decode($m['moduls'], true) ?: []) ?></td>
        <td><?= count(json_decode($m['quiz'], true) ?: []) ?></td>
        <td>
          <a class="btn" href="?id=<?= (int) $m['id'] ?>">Edit</a>
          <form method="post" style="display:inline" onsubmit="return confirm('Hapus materi ini?')"><button
              class="btn btn-out" name="hapus" value="<?= (int) $m['id'] ?>">Hapus</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php kaki();
