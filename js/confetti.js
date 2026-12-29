/* berkas: js/confetti.js  (setara fireworks.js milik dosen)
   isi: animasi hujan kertas warna-warni di kanvas #confetti pada halaman hasil.
   kalau diubah:
   - angka jumlah (dalam kurung)  -> banyaknya kepingan
   - daftar warna                 -> warna kepingan
   - angka 3500                   -> lama animasi (milidetik) */

function showConfetti(jumlah = 120) {
  const c = document.getElementById('confetti'), g = c.getContext('2d');
  c.width = innerWidth; c.height = innerHeight;   // kanvas dibuat seukuran layar
  const warna = ['#6C8EAD', '#F7E3A6', '#F4C9D2', '#6B4B3A', '#ffffff'];

  // tiap kepingan dibuat acak: posisi awal di atas layar, arah geser, kecepatan jatuh, ukuran, dan warna
  const p = Array.from({ length: jumlah }, (_, i) => ({
    x: Math.random() * c.width, y: -Math.random() * c.height,
    vx: (Math.random() - .5) * 2, vy: 1.5 + Math.random() * 3,
    s: 4 + Math.random() * 4, col: warna[i % warna.length]
  }));

  // tiap kali layar digambar ulang, semua kepingan digeser sedikit. berhenti setelah 3,5 detik
  const mulai = performance.now();
  (function frame(now) {
    g.clearRect(0, 0, c.width, c.height);
    p.forEach(o => { o.x += o.vx; o.y += o.vy; g.fillStyle = o.col; g.fillRect(o.x, o.y, o.s, o.s); });
    now - mulai < 5500 ? requestAnimationFrame(frame) : g.clearRect(0, 0, c.width, c.height);
  })(mulai);
}
