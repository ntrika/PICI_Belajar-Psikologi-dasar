/* berkas: js/data.js
   isi: mengambil semua materi dari database lewat api/materi.php.
   dulu berkas ini berisi materi yang ditulis langsung; sekarang materi diubah lewat halaman admin.
   bentuk MATERI sama seperti dulu: [{id, title, cover, desc, moduls[], kesimpulan, quiz[]}], jadi halaman lain tidak berubah. */
const hasilMateri = ambil('api/materi.php');
const MATERI = Array.isArray(hasilMateri) ? hasilMateri : [];
