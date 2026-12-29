/* berkas: js/navbar.js | isi: navbar atas (kaca) yang dibagi tiga bagian:
   kiri = logo + "Picii", tengah = Home dan Materi, kanan = Profil + nama pengguna.
   dipanggil di akhir tiap halaman: renderTopbar('home'), renderTopbar('materi'), atau renderTopbar('profil').
   kalau diubah: tulisan/menu ada di bagian bar.innerHTML. nama pengguna diambil dari halaman profil (getProfil di app.js). */

const IKON_HOME  = '<svg viewBox="0 0 24 24"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>';
const IKON_MATERI = '<svg viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5"/></svg>';
const IKON_USER  = '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>';

function renderTopbar(aktif) { //nama fungsi disini bebas yah, render=gambarkan 
  let bar = document.getElementById('topbar');
  if (!bar) {                                   // buat sekali saja
    bar = document.createElement('header'); //buat tag baru namanya headaer
    bar.id = 'topbar';
    bar.className = 'topbar';
    document.body.appendChild(bar); //tempelkan ke halaman
  }
  bar.dataset.aktif = aktif;

  //isi tag dbwh ini dengan HTML
  bar.innerHTML = ` 
    <a class="brand" href="home.html"><img src="images/gmbriconic.png" alt=""><span>Picii</span></a>
    <nav class="menu">
      <a href="home.html" class="${aktif === 'home' ? 'on' : ''}">${IKON_HOME}Home</a> 
      <a href="daftar.html" class="${aktif === 'materi' ? 'on' : ''}">${IKON_MATERI}Materi</a>
    </nav>
    <a class="user ${aktif === 'profil' ? 'on' : ''}" href="profil.html"><span class="user-name"></span><span class="user-ava">${IKON_USER}</span></a>`;

  // nama user yg ditulis di kanan atas lewat textContent supaya aman dari karakter aneh
  const p = getProfil();
  bar.querySelector('.user-name').textContent = p.panggilan || p.nama || 'Tamu';
}

// dipanggil setelah profil disimpan, supaya nama di kanan atas langsung berganti
function perbaruiTopbar() {
  const bar = document.getElementById('topbar');
  if (bar) renderTopbar(bar.dataset.aktif);
}
