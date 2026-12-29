/* berkas: js/audio.js  (setara app.js milik dosen)
   isi: efek suara lewat kemampuan suara bawaan peramban (tanpa berkas mp3) dan tombol suara menyala atau mati.
   kalau diubah:
   - angka 800 pada baris klik     -> nada bunyi tiap klik (satuan hz, makin besar makin tinggi)
   - angka 0.08 pada baris klik    -> lama bunyi dalam detik
   - daftar [523, 659, 784, 1046]  -> empat nada naik yang berbunyi saat nilai sempurna */

let ctx, soundOn = localStorage.getItem('piciiSound') !== 'false';   // suara menyala kecuali pernah dimatikan

// membunyikan satu nada: tinggi nada, lama bunyi, bentuk gelombang, dan jeda sebelum mulai
function tone(freq = 600, dur = 0.09, type = 'sine', delay = 0) {
  if (!soundOn) return;
  try {
    ctx ||= new (window.AudioContext || window.webkitAudioContext)();
    if (ctx.state === 'suspended') ctx.resume();   // peramban baru mengizinkan suara setelah ada klik
    const t = ctx.currentTime + delay, osc = ctx.createOscillator(), g = ctx.createGain();
    osc.type = type; osc.frequency.setValueAtTime(freq, t);
    g.gain.setValueAtTime(0.0001, t);
    g.gain.exponentialRampToValueAtTime(0.11, t + 0.012);   // 0.11 = besar volume
    g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
    osc.connect(g); g.connect(ctx.destination);
    osc.start(t); osc.stop(t + dur + 0.02);
  } catch (e) { console.warn('suara tidak tersedia:', e); }
}

// empat nada naik berurutan, dibunyikan saat nilai kuis 100
function celebrateSound() { [523, 659, 784, 1046].forEach((f, i) => tone(f, 0.2, 'sine', i * 0.12)); }

// satu pendengar untuk semua klik (berlaku juga untuk tombol yang dibuat lewat script)
document.addEventListener('click', e => { if (e.target.closest('a,button,input[type=radio]')) tone(800, 0.08); }); //cb ubh 800 ke 250 nnti deep

// tombol suara menyala atau mati di pojok kanan atas
const toggle = document.createElement('button');
toggle.className = 'sound-toggle';
const label = () => toggle.textContent = soundOn ? 'suara: ON' : 'suara: OFF';
toggle.onclick = () => { soundOn = !soundOn; localStorage.setItem('piciiSound', soundOn); label(); tone(750, 0.1); };
label(); document.querySelector('.app').append(toggle);
toggle.style.cssText = 'position:fixed;top:12px;right:12px';

