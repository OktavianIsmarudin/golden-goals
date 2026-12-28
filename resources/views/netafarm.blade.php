<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Golden Goals — persiapan PTE, edukasi, dan komunitas untuk langkah globalmu.">
  <title>Golden Goals — Belajar, Bertumbuh, Mendunia</title>
  <link rel="stylesheet" href="{{ asset('css/netafarm.css') }}?v={{ filemtime(public_path('css/netafarm.css')) }}">
</head>
<body>
  <header class="site-header">
    <a class="header-logo" href="#beranda"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></a>
    <button class="menu-button" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Navigasi">
      <a class="active" href="#beranda">BERANDA</a><i>|</i><a href="{{ route('about') }}">TENTANG KAMI</a><i>|</i><a href="{{ route('products') }}">PRODUK</a><i>|</i><a href="#edukasi">VIDEO EDUKASI</a><i>|</i><a href="#berita">INFO WHV</a>@include('partials.alumni-nav-link')
    </nav>
  </header>
  <main>
    <section class="hero" id="beranda">
      <video autoplay muted loop playsinline poster="{{ asset('images/golden-goals-logo.png') }}"><source src="{{ asset('videos/golden-goals-hero.mp4') }}" type="video/mp4"></video>
      <div class="hero-overlay"><h1>GOLDEN GOALS</h1><p>WUJUDKAN MIMPI EMASMU</p></div>
    </section>
    @php
      $alumniTestimonials = [
          ['name' => 'Contoh Alumni 1', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: belajar dengan target yang jelas membuat saya lebih siap menghadapi rencana WHV. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-1.svg'],
          ['name' => 'Contoh Alumni 2', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: latihan yang konsisten membantu saya lebih percaya diri menggunakan bahasa Inggris. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-2.svg'],
          ['name' => 'Contoh Alumni 3', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: bimbingan belajar membantu saya memahami bagian yang perlu ditingkatkan sebelum tes. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-3.svg'],
          ['name' => 'Contoh Alumni 4', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: jadwal belajar yang terarah memudahkan saya menjaga progres persiapan. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-4.svg'],
          ['name' => 'Contoh Alumni 5', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: masukan tutor membuat saya tahu cara berlatih dengan lebih efektif. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-5.svg'],
          ['name' => 'Contoh Alumni 6', 'program' => 'PTE WHV · Contoh', 'quote' => 'Contoh testimoni: komunitas belajar memberi semangat untuk terus maju mencapai target. Ganti dengan cerita asli alumni.', 'photo' => 'images/alumni-placeholder-6.svg'],
      ];
    @endphp
    <section class="testimonials" id="testimoni">
      <h2>TESTIMONI ALUMNI</h2><span class="rule"></span>
      <div class="testimonial-layout">
        <article class="testimonial-detail" aria-live="polite">
          <img class="testimonial-detail-photo" src="{{ asset($alumniTestimonials[0]['photo']) }}" alt="Foto contoh {{ $alumniTestimonials[0]['name'] }}">
          <div class="testimonial-detail-copy">
            <p class="testimonial-label">CERITA ALUMNI · CONTOH</p>
            <blockquote>{{ $alumniTestimonials[0]['quote'] }}</blockquote>
            <h3>{{ $alumniTestimonials[0]['name'] }}</h3>
            <small>{{ $alumniTestimonials[0]['program'] }}</small>
          </div>
        </article>
        <div class="testimonial-list" aria-label="Pilih testimoni alumni">
          @foreach ($alumniTestimonials as $index => $testimonial)
            <article class="testimonial-option {{ $index === 0 ? 'selected' : '' }}">
              <img src="{{ asset($testimonial['photo']) }}" alt="" loading="lazy">
              <div class="testimonial-option-copy">
                <h3>{{ $testimonial['name'] }}</h3>
                <small>{{ $testimonial['program'] }}</small>
                <span>Testimoni contoh</span>
              </div>
              <button type="button" class="testimonial-select" data-name="{{ $testimonial['name'] }}" data-program="{{ $testimonial['program'] }}" data-quote="{{ $testimonial['quote'] }}" data-photo="{{ asset($testimonial['photo']) }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">Lihat lebih detail</button>
            </article>
          @endforeach
        </div>
      </div>
    </section>
    <section class="community" id="komunitas-whv"><div><h2>KOMUNITAS WHV</h2><p>Bergabung dengan komunitas Working Holiday Visa untuk saling berbagi informasi dan belajar bersama.</p><a class="green-button" href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">Gabung komunitas WHV</a></div><div class="logo-panel"><img src="{{ asset('images/golden-goals-logo.png') }}" alt="Golden Goals"></div></section>
    <section class="news" id="berita"><h2>INFO WHV</h2><span class="rule"></span><div class="news-grid"><article><div class="news-visual">WORKING<br>HOLIDAY VISA</div><h3>Mengenal Working Holiday Visa</h3><p>Kenali gambaran umum program WHV dan cari tahu informasi yang sesuai dengan tujuanmu.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">TANYAKAN SELENGKAPNYA »</a></article><article><div class="news-visual">PERSIAPAN<br>WHV</div><h3>Persiapan sebelum mengajukan WHV</h3><p>Susun rencana persiapan dan periksa persyaratan terbaru dari sumber resmi.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">TANYAKAN SELENGKAPNYA »</a></article><article><div class="news-visual">INFO<br>TERBARU</div><h3>Butuh panduan lebih lanjut?</h3><p>Hubungi tim Golden Goals untuk informasi tentang persiapan bahasa Inggris dan program PTE.</p><a href="https://wa.me/6285168655945" target="_blank" rel="noopener noreferrer">HUBUNGI KAMI »</a></article></div></section>
    <section class="product-section" id="program-whv">
      <h2>PROGRAM WHV</h2><span class="rule"></span>
      <div class="product-carousel">
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">PTE WHV<br>ONLINE</div><h3>PTE WHV SIAP TEST [ONLINE]</h3><p>Program intensif online untuk membantu kamu mempersiapkan tes PTE sebagai bagian dari rencana WHV.</p></a></article>
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">PTE WHV<br>PRIVATE</div><h3>PTE WHV PRIVATE</h3><p>Pembelajaran privat yang disesuaikan dengan kemampuan dan target persiapan PTE untuk WHV.</p></a></article>
        <article><a class="product-open" href="{{ route('products') }}"><div class="visual-card">PTE WHV<br>OFFLINE</div><h3>PTE WHV SIAP TEST [OFFLINE]</h3><p>Program intensif offline untuk membantu kamu mempersiapkan tes PTE sebagai bagian dari rencana WHV.</p></a></article>
      </div>
      <div class="dots"><b></b><b></b><b></b></div><a class="green-button" href="{{ route('products') }}">Selengkapnya</a>
    </section>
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
    const testimonialDetail=document.querySelector('.testimonial-detail');
    document.querySelectorAll('.testimonial-select').forEach(button=>button.addEventListener('click',()=>{
      const photo=testimonialDetail.querySelector('.testimonial-detail-photo');
      photo.src=button.dataset.photo;
      photo.alt=`Foto contoh ${button.dataset.name}`;
      testimonialDetail.querySelector('blockquote').textContent=button.dataset.quote;
      testimonialDetail.querySelector('h3').textContent=button.dataset.name;
      testimonialDetail.querySelector('small').textContent=button.dataset.program;
      document.querySelectorAll('.testimonial-select').forEach(option=>{
        option.setAttribute('aria-pressed',String(option===button));
        option.closest('.testimonial-option').classList.toggle('selected',option===button);
      });
    }));
  </script>
</body>
</html>
