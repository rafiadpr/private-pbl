<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laboratorium Teknologi Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(#e3f2fd, #0b4f8a);
      min-height: 100vh;
      color: #fff;
    }
    .hero {
      background: url('hero.jpg') center/cover no-repeat;
      height: 350px;
      position: relative;
    }
    .hero-overlay {
      background: rgba(0,0,0,0.4);
      position: absolute;
      inset: 0;
    }
    .section-card {
      background: rgba(255,255,255,0.7);
      border-radius: 12px;
      padding: 20px;
      color: #000;
    }
    .gallery-img {
      width: 100%; height: 110px; object-fit: cover; border-radius: 6px;
    }
  </style>
</head>
<body>
  <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

  <!-- HERO -->
  <div class="hero d-flex align-items-center justify-content-center text-center text-white">
    <div class="hero-overlay"></div>
    <div class="position-relative">
      <h1 class="fw-bold">Laboratorium Teknologi Data</h1>
      <p>Unggul dalam riset & pengembangan</p>
    </div>
  </div>

  <!-- PROFIL LAB -->
  <div class="container py-5">
    <h3 class="text-center text-white mb-4">Profil Lab</h3>
    <div class="section-card mx-auto" style="max-width: 650px;">
      <p>Unit penunjang akademik di Jurusan Teknologi Informasi yang berfokus pada kegiatan pembelajaran, penelitian, serta pengembangan keilmuan di bidang teknologi berbasis data. Laboratorium ini menyediakan fasilitas praktikum dan riset yang mendukung penguasaan pengetahuan serta keterampilan mahasiswa dalam pengolahan data, analisis big data, kecerdasan buatan, dan machine learning. Selain sebagai sarana praktikum, Laboratorium Teknologi Data juga berperan sebagai pusat penelitian dan pengembangan bagi dosen maupun mahasiswa.</p>
    </div>
  </div>

  <!-- GALLERY -->
  <div class="container pb-5 text-center">
    <h4 class="mb-3 text-white">Gallery</h4>
    <div class="row g-3 justify-content-center">
      <div class="col-4 col-md-2"><img src="g1.jpg" class="gallery-img"></div>
      <div class="col-4 col-md-2"><img src="g2.jpg" class="gallery-img"></div>
      <div class="col-4 col-md-2"><img src="g3.jpg" class="gallery-img"></div>
      <div class="col-4 col-md-2"><img src="g4.jpg" class="gallery-img"></div>
      <div class="col-4 col-md-2"><img src="g5.jpg" class="gallery-img"></div>
      <div class="col-4 col-md-2"><img src="g6.jpg" class="gallery-img"></div>
    </div>
  </div>

  <!-- VISI MISI -->
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="section-card">
          <h4 class="text-center">Visi</h4>
          <p>Menjadi organisasi riset terkemuka dalam penelitian maupun pengembangan untuk mendorong inovasi teknologi serta keilmuan di bidang penyimpanan, pengolahan, dan rekayasa sistem data yang berkelanjutan.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="section-card">
          <h4 class="text-center">Misi</h4>
          <p>Mendukung visi dan misi Jurusan Teknologi Informasi Polinema Melalui penelitian dan pengembangan di bidang penyimpanan, pengolahan, serta rekayasa sistem data.
Melakukan penelitian berkualitas tinggi yang berkontribusi pada kemajuan ilmu pengetahuan dan teknologi di bidang data, selaras dengan agenda riset JTI Polinema.
Mengembangkan inovasi teknologi data yang dapat diterapkan dalam dunia industri, pendidikan, dan pemerintahan guna meningkatkan daya saing lulusan JTI Polinema.
Membangun infrastruktur dan sistem data yang skalabel dan efisien untuk mendukung kebutuhan analitik, kecerdasan buatan, dan Big Data, serta memperkuat keunggulan akademik JTI Polinema.
Menjalin kolaborasi dengan akademisi, industri, dan pemerintah dalam pengembangan solusi teknologi data yang inovatif, sejalan dengan misi JTI Polinema dalam memperkuat sinergi dengan dunia kerja.
Meningkatkan kapasitas dan kompetensi sumber daya manusia di lingkungan JTI Polinema melalui pelatihan, penelitian, seminar, dan publikasi ilmiah di bidang teknologi data.
Menyediakan layanan dan rekomendasi berbasis riset bagi JTI Polinema serta mitra industri dan akademik untuk mengoptimalkan pengelolaan dan pemanfaatan data.
Menjaga etika dan keamanan data dalam setiap penelitian dan pengembangan teknologi, mendukung prinsip tata kelola data yang baik dalam lingkungan akademik dan industri.
Mengembangkan praktik riset dan infrastruktur teknologi data yang berkelanjutan melalui penerapan prinsip efisiensi energi, optimalisasi sumber daya, serta pengelolaan siklus hidup data yang ramah lingkungan.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- FOKUS RISET -->
  <div class="container text-center py-5">
    <h4 class="text-white">Fokus Riset</h4>
    <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
      <button class="btn btn-light">AI</button>
      <button class="btn btn-light">Data Mining</button>
      <button class="btn btn-light">IoT</button>
      <button class="btn btn-light">Web Tech</button>
    </div>
  </div>

  <!-- SOROTAN PUBLIKASI -->
  <div class="container py-5">
    <h4 class="text-center text-white mb-4">Sorotan Publikasi</h4>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3">
        <div class="section-card text-center">
          <h6>Judul Publikasi 1</h6>
          <p>Sistem Prediksi Penjualan Frozen Food dengan Metode Monte Carlo (Studi Kasus: Supermama Frozen Food)</p>
          <a href="#" class="btn btn-primary btn-sm">Detail</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="section-card text-center">
          <h6>Judul Publikasi 2</h6>
          <p>Sistem Prediksi Penjualan Frozen Food dengan Metode Monte Carlo (Studi Kasus: Supermama Frozen Food)</p>
          <a href="#" class="btn btn-primary btn-sm">Detail</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="section-card text-center">
          <h6>Judul Publikasi 3</h6>
          <p>Sistem Prediksi Penjualan Frozen Food dengan Metode Monte Carlo (Studi Kasus: Supermama Frozen Food)</p>
          <a href="#" class="btn btn-primary btn-sm">Detail</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>