<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Tentang Golden Goals, visi, misi, profil, dan program layanan.">
  <title>Tentang Kami — Golden Goals</title>
  <link rel="stylesheet" href="{{ asset('css/netafarm.css') }}">
</head>
<body>
  <header class="site-header scrolled">
    <a class="header-logo" href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <button class="menu-button" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Navigasi">
      <a href="{{ route('home') }}">BERANDA</a><i>|</i><a class="active" href="{{ route('about') }}">TENTANG KAMI</a><i>|</i><a href="{{ route('products') }}">PRODUK</a><i>|</i><a href="{{ route('home') }}#edukasi">VIDEO EDUKASI</a><i>|</i><a href="{{ route('home') }}#berita">INFO WHV</a>@include('partials.alumni-nav-link')
    </nav>
  </header>
  <main>
    <section class="about-page">
      <div class="about-heading"><h1>GOLDEN GOALS</h1><div class="about-logo"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Logo Golden Goals"></div></div>
      <p class="about-intro">Golden Goals adalah ruang belajar yang membantu kamu mempersiapkan PTE, meningkatkan kemampuan bahasa Inggris, dan membangun kepercayaan diri untuk mengambil langkah menuju tujuan global. Kami percaya setiap mimpi besar dimulai dari tujuan yang jelas, proses yang konsisten, dan lingkungan yang mendukung.</p>
      <div class="vision-mission"><article><h2>VISI</h2><p>Menjadi ruang belajar yang membantu setiap orang berkembang, meraih target bahasa Inggris, dan membuka peluang baru di tingkat global.</p></article><article><h2>MISI</h2><ol><li>Menyediakan persiapan PTE yang terarah dan mudah dipahami.</li><li>Mendampingi peserta melalui pembelajaran online maupun offline.</li><li>Membangun komunitas belajar yang suportif dan berkelanjutan.</li><li>Mendorong keberanian untuk mewujudkan mimpi emas setiap peserta.</li></ol></article></div>
      <div class="profile-block"><h2>PROFILE GOLDEN GOALS</h2><span class="rule"></span><div class="profile-card"><div class="logo-panel"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></div><div><h3>Simak kilas balik Golden Goals</h3><p>Golden Goals berfokus pada pendidikan bahasa Inggris dan persiapan PTE untuk peserta yang ingin melanjutkan studi, bekerja, atau membuka kesempatan baru di luar negeri. Program dan pendampingan kami dirancang agar proses belajar terasa jelas, manusiawi, dan relevan dengan tujuan setiap peserta.</p></div></div></div>
      <div class="services-block"><h2>PROGRAM DAN LAYANAN</h2><span class="rule"></span><div class="service-grid"><article><div>✦</div><p>PTE Preparation, PTE Terupdate, dan materi bahasa Inggris praktis.</p></article><article><div>⌂</div><p>Konsultasi target, perencanaan belajar, dan pendampingan program.</p></article><article><div>◎</div><p>Komunitas belajar dan ruang bertumbuh bersama alumni.</p></article><article><div>↗</div><p>Edukasi dan insight untuk mendukung langkah globalmu.</p></article></div></div>
    </section>
  </main>
  <footer><strong>GOLDEN GOALS</strong><span>© Golden Goals · Pare, Kediri</span><a href="https://www.instagram.com/kursuspte_whv/" target="_blank" rel="noopener noreferrer">Instagram</a></footer>
  <script>
    const menuButton=document.querySelector('.menu-button'),nav=document.querySelector('.main-nav');
    menuButton.addEventListener('click',()=>{const open=nav.classList.toggle('open');menuButton.setAttribute('aria-expanded',String(open));});
  </script>
</body>
</html>
