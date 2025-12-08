<?php
// index.php - single file, all sections stacked vertically (modern startup UI)
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BelajarSeru — Modern UI</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- Link ke file CSS terpisah -->
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>
<body>

  <!-- NAVBAR -->
  <header class="topbar">
    <div class="wrap">
      <div class="brand">
        <div class="logo-dot"></div>
        <span class="brand-name">BelajarSeru</span>
      </div>

      <nav class="nav">
  <nav class="nav">
    <a href="#home" class="nav-link">Beranda</a>
    <a href="#kategori.php" class="nav-link">Kategori</a>
    <a href="#tips dan trik.php" class="nav-link">Tips</a>
    <a href="#contact.php" class="nav-link">Kontak</a>

    <!-- tombol login -->
    <a href="halaman masuk.php" class="btn btn-cta">Masuk / Daftar</a>
</nav>

</nav>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section id="home" class="hero">
    <div class="wrap hero-inner">
      <div class="hero-left">
        <h1>Belajar lebih seru. Lebih terarah. Lebih kreatif.</h1>
        <p class="lead">Mulai kursus favoritmu, bangun portofolio, dan raih masa depan yang cerah — semuanya dengan metode belajar yang menyenangkan untuk remaja.</p>
        <div class="hero-actions">
          <a href="#kategori" class="btn btn-primary">Mulai Kursus</a>
          <a href="#tips" class="btn btn-ghost">Tips Belajar</a>
        </div>

        <div class="stats">
          <div class="stat">
            <div class="num">1.2k+</div>
            <div class="lbl">Pelajar Terdaftar</div>
          </div>
          <div class="stat">
            <div class="num">320+</div>
            <div class="lbl">Kursus</div>
          </div>
        </div>
      </div>

      <div class="hero-right">
        <!-- hero image: gunakan file upload lokal -->
        <img src="gambar home.jpg" alt="Hero" class="hero-img">
      </div>
    </div>
  </section>

  <!-- KATEGORI (Ringkasan) -->
  <section id="kategori" class="section">
    <div class="wrap">
      <h2 class="section-title">Semua Kategori</h2>
      <p class="section-sub">Pilihan kategori populer untuk mulai belajar sekarang.</p>

      <div class="cats-grid">
        <article class="cat-card">
          <div class="cat-thumb"><i class="fa-solid fa-calculator"></i></div>
          <h3>Matematika</h3>
          <p>Konsep dasar hingga Olimpiade, dilengkapi latihan dan proyek.</p>
        </article>

        <article class="cat-card">
          <div class="cat-thumb">
 
Icon Family

Classic
Select an Icon Style
<i class="fa-solid fa-computer"></i></div>
          <h3>TIK & Coding</h3>
          <p>Web, Python, dan project fun yang langsung bisa dipraktikkan.</p>
        </article>

        <article class="cat-card">
          <div class="cat-thumb">🎨</div>
          <h3>Seni & Kreatif</h3>
          <p>Desain, ilustrasi, dan portofolio untuk mengasah kreativitas.</p>
        </article>
      </div>

      <div class="center">
        <a href="kategori.php" class="btn btn-outline">Lihat Selengkapnya</a>
      </div>
    </div>
  </section>

  <!-- TIPS & TRIK (Ringkasan) -->
  <section id="tips" class="section section-soft">
    <div class="wrap">
      <h2 class="section-title">Tips & Trik</h2>
      <p class="section-sub">Strategi belajar singkat untuk hasil maksimal.</p>

      <div class="tips-grid">
        <div class="tip-card">
          <h4>Pomodoro</h4>
          <p>Fokus 25 menit, istirahat 5 menit — efektif dan sederhana.</p>
        </div>

        <div class="tip-card">
          <h4>Mindmap</h4>
          <p>Hubungkan ide secara visual supaya lebih mudah diingat.</p>
        </div>

        <div class="tip-card">
          <h4>Aktif Mengajar</h4>
          <p>Ajarkan kembali materi ke teman untuk memperkuat ingatan.</p>
        </div>
      </div>

      <div class="center">
        <a href="tips dan trik.php" class="btn btn-outline">Lihat Semua Tips</a>
        <a href="index.php" class="btn-back">← Kembali</a>
      </div>
    </div>
  </section>

  <!-- CONTACT (Ringkasan) -->
  <section id="contact" class="section">
    <div class="wrap contact-wrap">
      <div class="contact-left">
        <h2 class="section-title">Hubungi Kami</h2>
        <p class="section-sub">Kami siap membantu — kirim pertanyaan atau gabung komunitas.</p>

        <div class="contact-mini">
          <p><strong>Email:</strong> info@belajarseru.id</p>
          <p><strong>IG:</strong> @belajarseru</p>
          <p><strong>WA:</strong> 0812-xxxx-xxxx</p>
        </div>

        <div class="mt-20">
          <a href="contact.php" class="btn btn-primary">Detail Kontak</a>
        </div>
      </div>

      <div class="contact-right">
        <div class="contact-card">
          <form action="#" method="post" class="form-compact">
            <input type="text" name="name" placeholder="Nama lengkap" />
            <input type="email" name="email" placeholder="Email" />
            <textarea name="message" placeholder="Pesan singkat" rows="4"></textarea>
            <button class="btn btn-primary" type="submit">Kirim Pesan</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="wrap footer-inner">
      <div>© <?= date('Y'); ?> BelajarSeru</div>
      <div class="foot-links">
        <a href="#">Privacy</a> · <a href="#">Terms</a>
      </div>
    </div>
  </footer>

  <!-- Simple small script for nav active and smooth scroll -->
  <script>
    // smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
      a.addEventListener('click', e=>{
        e.preventDefault();
        const el = document.querySelector(a.getAttribute('href'));
        if(el) el.scrollIntoView({behavior:'smooth', block:'start'});
      });
    });
  </script>
</body>
</html>
