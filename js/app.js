/* berkas: js/app.js
   isi: fungsi bantu yang dipakai banyak halaman: ambil elemen, baca ?m=, bicara dengan server (PHP),
        profil dan progres pengguna, kotak gambar, dan pindah halaman yang halus.
   kalau diubah:
   - ambil()   -> satu-satunya jalan halaman bicara ke server. tulis ambil('api/..php') untuk membaca, tambah data untuk mengirim
   - saya      -> keadaan pengguna dari server (login atau belum, profil, materi selesai)
   - gambar()  -> cara gambar tampil
   - pindah()  -> lama memudar saat pindah halaman (angka 180, satuannya milidetik) */

const $ = s => document.querySelector(s);                          // ambil satu elemen dari halaman
const param = k => new URLSearchParams(location.search).get(k);   // baca isi alamat, misalnya ?m=2

/* ---------- bicara dengan server ----------
   false pada x.open berarti "tunggu jawaban dulu baru lanjut". dengan begitu kode halaman lama
   (yang menganggap data langsung ada) tidak perlu diubah. kalau diberi data, dikirim sebagai POST.
   peramban mungkin menampilkan peringatan kuning di Console soal ini, itu normal dan tidak merusak apa-apa. */
function ambil(url, data) {
  const x = new XMLHttpRequest();
  x.open(data ? 'POST' : 'GET', url, false);
  if (data) x.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  x.send(data ? new URLSearchParams(data) : null);
  try { return JSON.parse(x.responseText); } catch { return {}; }
}

/* ---------- pengguna ---------- */
let saya = ambil('api/user.php');                                  // siapa yang sedang login
const getProfil = () => saya.profil || {};                         // {nama, usia, hp_ortu}
const getDone = () => saya.done || {};                             // materi yang sudah selesai, contoh {1: true, 2: true}
function markDone(id) { saya = ambil('api/user.php', { aksi: 'progres', materi: id }); }   // catat materi selesai ke database

// belum login? semua halaman (kecuali layar pembuka dan halaman masuk) mengarahkan ke masuk.html
const halaman = location.pathname.split('/').pop();
if (!saya.login && !['', 'index.html', 'masuk.html'].includes(halaman)) location.replace('masuk.html');

/* ---------- kotak gambar ----------
   gambar diambil dari folder images. kalau berkasnya belum ada, kotaknya dibiarkan kosong. */
function gambar(file, kelas = '') {
  return `<div class="img ${kelas}"><img src="images/${file}" alt="" onerror="this.remove()"></div>`;
}

/* ---------- pindah halaman yang halus ----------
   isi halaman dipudarkan dulu sebentar, baru pindah. dipakai oleh semua tautan dan tombol pindah. */
function pindah(alamat) {
  $('.app').classList.add('keluar');
  setTimeout(() => { location.href = alamat; }, 180);
}

// semua tautan biasa (<a href>) otomatis ikut pindah halus, kecuali tautan keluar situs atau yang dibuka di tab baru
document.addEventListener('click', e => {
  const a = e.target.closest('a[href]');
  if (!a || e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank') return;
  const tujuan = a.getAttribute('href');
  if (tujuan.startsWith('#') || /^(https?:|mailto:)/.test(tujuan)) return;
  e.preventDefault();
  pindah(tujuan);
});

// kalau pengguna menekan tombol kembali di peramban, halaman yang tadi memudar harus tampil normal lagi
window.addEventListener('pageshow', () => $('.app').classList.remove('keluar'));
