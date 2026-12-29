-- berkas: database/picii.sql | isi: membuat database "picii", semua tabel, dan 5 materi awal.
-- cara pakai: phpMyAdmin > Import > pilih berkas ini. (aman diulang: tabel lama dihapus dulu)
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS picii CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE picii;

DROP TABLE IF EXISTS progres;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS materi;
DROP TABLE IF EXISTS admin;

-- akun admin (kosong; akun pertama dibuat otomatis saat pertama kali membuka admin/login.php)
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL            -- disimpan dalam bentuk hash, bukan teks biasa
);

-- pengguna (anak yang belajar)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE,         -- nama dipakai untuk masuk, jadi tidak boleh kembar
  usia INT NOT NULL DEFAULT 0,
  hp_ortu VARCHAR(25) NOT NULL DEFAULT '',
  password VARCHAR(255) NOT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- materi. moduls = daftar modul (JSON), quiz = daftar soal (JSON). bentuknya sama dengan data.js yang lama
CREATE TABLE materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(120) NOT NULL,
  deskripsi TEXT,
  cover VARCHAR(100) NOT NULL DEFAULT '',   -- nama berkas di folder images
  kesimpulan TEXT,
  moduls LONGTEXT,
  quiz LONGTEXT
);

-- progres: materi mana yang sudah selesai dipelajari tiap pengguna
CREATE TABLE progres (
  user_id INT NOT NULL,
  materi_id INT NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, materi_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,       -- hapus pengguna = progresnya ikut terhapus
  FOREIGN KEY (materi_id) REFERENCES materi(id) ON DELETE CASCADE
);

-- 5 materi awal (diambil dari data.js lama)
INSERT INTO materi (id, judul, deskripsi, cover, kesimpulan, moduls, quiz) VALUES (1, 'Pengertian Psikologi', 'Memahami arti kata psikologi dan cara para ahli memandangnya.', 'gambarmateri1.png', 'Psikologi adalah ilmu yang mempelajari perilaku individu dan proses mental di dalam dirinya, yang tidak lepas dari lingkungan. Definisinya beragam karena para ahli memulai dari sudut pandang yang berbeda.', '[{"judul":"Arti kata psikologi","intro":"Mulai dari asal katanya.","langkah":["Psikologi berasal dari bahasa Yunani: psyche berarti jiwa dan logos berarti ilmu.","Secara harfiah, psikologi adalah ilmu jiwa. Dalam bahasa Indonesia, kata jiwa mencakup soul, mind, dan spirit.","Jiwa bersifat abstrak, jadi tidak bisa dipelajari secara langsung."]},{"judul":"Mengenal jiwa lewat perilaku","intro":"Karena jiwa tidak terlihat, kita mengamati tanda-tandanya.","langkah":["Jiwa tidak bisa dilihat oleh indera, tetapi keberadaannya tidak dapat disangkal.","Yang bisa diamati adalah gejalanya: mengamati, menanggapi, mengingat, dan berpikir.","Contoh: anak yang menangis lalu tenang saat dipeluk menunjukkan perasaannya lewat perilaku."]},{"judul":"Pendapat para ahli","intro":"Titik berangkat para ahli berbeda, jadi definisinya beragam.","langkah":["Wilhelm Wundt: ilmu yang mempelajari pengalaman dalam diri manusia, seperti perasaan, pikiran, dan kehendak.","J. B. Watson: ilmu tentang perilaku yang tampak, dipelajari lewat pengamatan objektif.","Woodworth dan Marquis: aktivitas individu sejak dalam kandungan sampai meninggal dalam hubungannya dengan lingkungan."]}]', '[{"q":"Logos berarti ...","o":["Jiwa","Ilmu","Perilaku"],"a":1},{"q":"Tokoh yang menekankan perilaku yang tampak adalah ...","o":["Watson","Wundt","Freud"],"a":0},{"q":"Jiwa seseorang dikenali lewat ...","o":["Gejala perilakunya","Bentuk wajahnya","Nilai ujiannya"],"a":0}]');
INSERT INTO materi (id, judul, deskripsi, cover, kesimpulan, moduls, quiz) VALUES (2, 'Sejarah dan Aliran', 'Dari filsafat Yunani sampai aliran-aliran psikologi modern.', 'gambarmateri2.png', 'Psikologi berkembang dari filsafat dan ilmu faal, berdiri sendiri pada 1879, lalu bercabang menjadi aliran karena pandangan ahli berbeda. Di Indonesia, psikologi diperkenalkan tahun 1952 oleh Slamet Imam Santoso.', '[{"judul":"Sebelum menjadi ilmu","intro":"Sebelum 1879, psikologi masih bagian dari ilmu lain.","langkah":["Filsuf Yunani seperti Plato dan Aristoteles membahas jiwa dengan logika.","Ahli ilmu faal meneliti saraf dan otak, misalnya Pavlov dengan teori refleksnya.","Ada juga pendekatan ilmiah semu seperti frenologi dan astrologi."]},{"judul":"Lahirnya psikologi modern","intro":"Tahun 1879 adalah titik balik.","langkah":["Wilhelm Wundt mendirikan laboratorium psikologi pertama di Leipzig, Jerman.","Sejak itu psikologi berdiri sendiri, terpisah dari filsafat dan ilmu faal.","Wundt memakai metode introspeksi dan dikenal sebagai tokoh strukturalisme."]},{"judul":"Aliran besar psikologi","intro":"Selain tiga aliran ini, ada fungsionalisme, Gestalt, dan psikologi kognitif.","langkah":["Behaviorisme (Watson): hanya perilaku nyata yang diteliti.","Psikoanalisis (Freud): alam ketidaksadaran memengaruhi perilaku dan kepribadian.","Humanistik (Maslow, Rogers): manusia dipandang utuh, sebagai pribadi yang mengalami dan menghayati hidup."]}]', '[{"q":"Laboratorium psikologi pertama berdiri tahun ...","o":["1879","1952","1900"],"a":0},{"q":"Aliran yang hanya meneliti perilaku nyata adalah ...","o":["Psikoanalisis","Behaviorisme","Humanistik"],"a":1},{"q":"Tokoh psikoanalisis adalah ...","o":["Freud","Maslow","Watson"],"a":0}]');
INSERT INTO materi (id, judul, deskripsi, cover, kesimpulan, moduls, quiz) VALUES (3, 'Perkembangan Anak', 'Mengenal cara anak tumbuh dan belajar dari bayi sampai remaja.', 'gambarmateri3.png', 'Anak berkembang secara bertahap dan dipengaruhi lingkungannya. Memahami tahap perkembangan membantu kita mendampingi dan mengajar anak dengan cara yang sesuai.', '[{"judul":"Psikologi perkembangan","intro":"Salah satu cabang psikologi khusus.","langkah":["Psikologi perkembangan membahas perkembangan jiwa manusia dari bayi sampai tua.","Cakupannya: psikologi anak (termasuk bayi), remaja, dewasa, dan orang tua.","Psikologi anak membantu orang tua dan guru memahami perilaku anak."]},{"judul":"Tahap berpikir anak","intro":"Menurut Jean Piaget, cara berpikir anak berkembang bertahap.","langkah":["Sensorimotor (0-2 tahun): belajar lewat indera dan gerakan.","Praoperasional (2-7 tahun): mulai memakai bahasa dan bermain pura-pura.","Operasional konkret (7-11 tahun) lalu operasional formal (11 tahun ke atas): berpikir logis dari benda nyata sampai hal abstrak."]},{"judul":"Peran lingkungan","intro":"Perilaku anak tidak lepas dari lingkungannya.","langkah":["Keluarga adalah lingkungan pertama; hubungan yang sehat mendukung kesehatan mental.","Sekolah dan guru, termasuk guru BK, membantu anak yang mengalami kesulitan.","Teman bermain melatih keterampilan bergaul."]}]', '[{"q":"Anak usia 4 tahun menurut Piaget berada pada tahap ...","o":["Sensorimotor","Praoperasional","Operasional konkret"],"a":1},{"q":"Lingkungan pertama anak adalah ...","o":["Keluarga","Sekolah","Tempat kerja"],"a":0},{"q":"Psikologi perkembangan membahas manusia dari ...","o":["Bayi sampai tua","Dewasa saja","Hewan saja"],"a":0}]');
INSERT INTO materi (id, judul, deskripsi, cover, kesimpulan, moduls, quiz) VALUES (4, 'Kesehatan Mental', 'Arti sehat mental, faktor yang memengaruhi, dan prinsip dasarnya.', 'gambarmateri4.png', 'Kesehatan mental mencakup kemampuan mengelola emosi, berpikir rasional, dan beradaptasi. Keluarga, lingkungan, dan dukungan sosial berperan penting, termasuk bagi anak.', '[{"judul":"Apa itu kesehatan mental?","intro":"Sehat bukan hanya soal tubuh.","langkah":["Menurut WHO, sehat mental berarti mampu menyadari potensi diri, menghadapi tekanan hidup normal, bekerja produktif, dan berkontribusi pada komunitas.","Sehat mental bukan sekadar tidak adanya gangguan.","Sehat yang utuh meliputi fisik, mental, dan sosial."]},{"judul":"Faktor yang memengaruhi","intro":"Ada faktor dari dalam dan dari luar diri.","langkah":["Faktor internal: biologis (otak, hormon, genetika, indera) dan psikologis.","Faktor eksternal: sosial budaya.","Fisik dan mental saling memengaruhi: sakit fisik bisa memicu tekanan mental, dan sebaliknya."]},{"judul":"Prinsip dasar","intro":"Hal-hal yang menopang kesejahteraan mental.","langkah":["Setiap orang punya kebutuhan fisik, mental, dan sosial yang menuntut dipenuhi.","Setiap orang mencari kepuasan serta posisi di lingkungan sosialnya.","Dukungan sosial dan kemampuan mengelola stres membuat seseorang lebih tahan menghadapi tantangan."]}]', '[{"q":"Menurut WHO, kesehatan mental berarti ...","o":["Hanya tidak sakit","Mampu menghadapi tekanan dan berkontribusi","Selalu bahagia"],"a":1},{"q":"Sosial budaya termasuk faktor ...","o":["Internal","Eksternal","Genetik"],"a":1},{"q":"Contoh faktor biologis adalah ...","o":["Otak","Teman","Budaya"],"a":0}]');
INSERT INTO materi (id, judul, deskripsi, cover, kesimpulan, moduls, quiz) VALUES (5, 'Mental Hygiene', 'Upaya menjaga kesehatan jiwa beserta fungsi dan manfaatnya.', 'gambarmateri5.png', 'Mental hygiene menjaga mental tetap sehat lewat pencegahan, perbaikan, dan pengembangan. Edukasi kesehatan mental juga mengurangi stigma dan mendorong orang mencari bantuan.', '[{"judul":"Pengertian","intro":"Mental hygiene artinya kebersihan mental.","langkah":["Mental hygiene adalah kebiasaan preventif untuk menjaga kesehatan mental.","Konsep ini dipopulerkan oleh Clifford Beers pada awal abad ke-20.","Contohnya pola pikir positif, tidur teratur, dan merawat diri secara emosional."]},{"judul":"Tiga fungsi","intro":"Menurut Schneiders, mental hygiene punya tiga fungsi.","langkah":["Preventif: mencegah gangguan mental dan kesulitan menyesuaikan diri.","Amelioratif: memperbaiki kepribadian dan kemampuan menyesuaikan diri.","Suportif: mengembangkan mental yang sehat, misalnya konsep diri positif dan rasa percaya diri."]},{"judul":"Tujuan dan manfaat","intro":"Menurut Siti Sundari, tujuannya mencakup:","langkah":["Menjaga dan mengembangkan mental yang sehat.","Mencegah timbul dan berkembangnya gangguan mental.","Mengurangi atau menyembuhkan gangguan; butuh kerja sama ahli dan masyarakat."]}]', '[{"q":"Fungsi yang bertujuan mencegah gangguan disebut ...","o":["Preventif","Amelioratif","Suportif"],"a":0},{"q":"Memperbaiki kepribadian termasuk fungsi ...","o":["Preventif","Amelioratif","Suportif"],"a":1},{"q":"Mengembangkan konsep diri positif termasuk fungsi ...","o":["Preventif","Amelioratif","Suportif"],"a":2}]');
