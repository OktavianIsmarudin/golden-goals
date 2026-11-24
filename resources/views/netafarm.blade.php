<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Golden Goals — persiapan PTE, edukasi, dan komunitas untuk langkah globalmu.">
  <title>Golden Goals — Belajar, Bertumbuh, Mendunia</title>
  <link rel="stylesheet" href="{{ asset('css/netafarm.css') }}">
</head>
<body>
  <header class="site-header">
    <a class="header-logo" href="#beranda"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <button class="menu-button" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Navigasi">
      <a class="active" href="#beranda">BERANDA</a><i>|</i><a href="{{ route('about') }}">TENTANG KAMI</a><i>|</i><a href="{{ route('products') }}">PRODUK</a><i>|</i><a href="#edukasi">VIDEO EDUKASI</a><i>|</i><a href="#berita">BERITA</a>
    </nav>
  </header>
  <main>
    <section class="hero" id="beranda">
      <video autoplay muted loop playsinline poster="{{ asset('images/golden-goals-logo.png') }}"><source src="{{ asset('videos/golden-goals-hero.mp4') }}" type="video/mp4"></video>
      <div class="hero-overlay"><h1>GOLDEN GOALS</h1><p>WUJUDKAN MIMPI EMASMU</p></div>
    </section>
    <section class="product-section" id="produk">
      <h2>TEMUKAN PROGRAMMU DI SINI</h2><span class="rule"></span>
      <div class="product-carousel">
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">PTE PRO<br>STUDY, SPONSOR 482, PR</div><h3>PTE PROSTUDY, SPONSOR 482, PR</h3><p>Program private yang dirancang untuk membantu kamu mencapai target skor PTE sebagai syarat kuliah (Study), Visa Sponsor, maupun Permanent Residence (PR) Australia. Pembelajaran dilakukan secara personal sesuai level kemampuan dan target skor yang dibutuhkan.</p></a></article>
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">PTE WHV<br>SIAP TEST [ONLINE]</div><h3>PTE WHV SIAP TEST [ONLINE]</h3><p>Program intensif sampai kamu siap tes PTE yang dirancang untuk membantu kamu tembus skor PTE untuk Working Holiday Visa (WHV) Australia.</p></a></article>
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">ENGLISH<br>EDUCATION</div><h3>English Education</h3><p>Materi praktis untuk perjalanan globalmu.</p></a></article>
      </div>
      <div class="dots"><b></b><b></b><b></b></div><a class="green-button" href="{{ route('products') }}">Selengkapnya</a>
    </section>
    <section class="updates" id="edukasi"><h2>PTE TERUPDATE</h2><p>Berbagai materi, strategi, dan tips belajar untuk mendukung persiapanmu.</p><div class="update-grid"><article><div class="icon-box">↗</div><h3>Strategi Belajar</h3></article><article><div class="icon-box">✦</div><h3>Komunitas Belajar</h3></article><article><div class="icon-box">◎</div><h3>Target Global</h3></article></div></section>
    <section class="news" id="berita"><h2>BERITA</h2><span class="rule"></span><div class="news-grid"><article><div class="news-visual">GOLDEN<br>GOALS</div><h3>Tips belajar PTE yang konsisten</h3><p>Mulai dari kebiasaan kecil dan terus jaga progres belajarmu.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">BACA SELENGKAPNYA »</a></article><article><div class="news-visual">PTE<br>UPDATE</div><h3>Persiapan yang lebih siap</h3><p>Kenali strategi yang dapat membuatmu lebih percaya diri.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">BACA SELENGKAPNYA »</a></article><article><div class="news-visual">YOUR<br>GOAL</div><h3>Melangkah menuju dunia</h3><p>Cerita dan inspirasi dari ruang belajar Golden Goals.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">BACA SELENGKAPNYA »</a></article></div></section>
    <section class="community"><div><h2>JOIN KOMUNITAS</h2><p>Yuk ikut komunitas Golden Goals untuk menambah relasi, saling belajar, dan tumbuh bersama.</p><a class="green-button" href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">Gabung komunitas</a></div><div class="logo-panel"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></div></section>
    <section class="education" id="video-edukasi"><h2>EDUKASI</h2><span class="rule"></span><div class="education-grid"><article><div class="video-placeholder">PTE PREPARATION</div><h3>Persiapan PTE bersama Golden Goals</h3></article><article><div class="video-placeholder">LEARN ENGLISH</div><h3>Belajar bahasa Inggris lebih percaya diri</h3></article><article><div class="video-placeholder">GO GLOBAL</div><h3>Langkah menuju peluang global</h3></article></div></section>
    <section class="partnership"><div class="logo-panel"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></div><div><h2>BANGUN KERJA SAMA DENGAN KAMI</h2><p>Jadilah bagian dari perjalanan belajar dan pengembangan kemampuan bahasa Inggris bersama Golden Goals.</p><a class="green-button" href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">Pelajari lebih lanjut</a></div></section>
    <section class="testimonials" id="testimoni"><h2>TESTIMONI ALUMNI</h2><span class="rule"></span><div class="testimonial-card"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"><div><h3>Testimoni Alumni</h3><p>Golden Goals membantu saya punya arah belajar yang lebih jelas dan percaya diri mengejar target.</p><b>Nama Alumni</b><small>PTE Preparation · Placeholder</small></div></div><div class="testimonial-dots">●　●</div></section>
  </main>
  <a class="floating-whatsapp" href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp +62 851-6865-5945">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3A13 13 0 0 0 5.1 22.7L3 29l6.5-1.9A13 13 0 1 0 16 3Zm0 23.8a10.7 10.7 0 0 1-5.5-1.5l-.4-.2-3.8 1.1 1.1-3.7-.3-.4A10.8 10.8 0 1 1 16 26.8Zm5.9-8.1c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.8.2l-1 1.2c-.2.2-.4.3-.7.1a8.8 8.8 0 0 1-2.6-1.6 9.8 9.8 0 0 1-1.8-2.3c-.2-.3 0-.5.1-.7l.6-.7.3-.6c.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.8-.5h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.4 3.7 5.8 5.2a19.4 19.4 0 0 0 1.9.7c.8.3 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.3.2-1.5-.1-.1-.3-.2-.6-.4Z"/></svg>
  </a>
  <footer><strong>GOLDEN GOALS</strong><span>© Golden Goals · Pare, Kediri</span><a href="https://www.instagram.com/kursuspte_whv/" target="_blank" rel="noopener noreferrer">Instagram</a></footer>
  <script>
    const menuButton=document.querySelector('.menu-button'),nav=document.querySelector('.main-nav');
    menuButton.addEventListener('click',()=>{const open=nav.classList.toggle('open');menuButton.setAttribute('aria-expanded',String(open));});
    const header=document.querySelector('.site-header');
    const updateHeader=()=>header.classList.toggle('scrolled',window.scrollY>24);
    updateHeader();
    window.addEventListener('scroll',updateHeader,{passive:true});
  </script>
</body>
</html>
