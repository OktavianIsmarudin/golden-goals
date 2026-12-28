<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk Golden Goals</title>
    <link rel="stylesheet" href="{{ asset('css/netafarm.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product-modal.css') }}">
</head>

<body>
    <header class="site-header scrolled">
        <a class="header-logo" href="{{ route('home') }}"><img src="{{ asset('images/golden-goals-logo.png') }}"
                alt="Golden Goals"></a>
        <button class="menu-button" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Navigasi">
            <a href="{{ route('home') }}">BERANDA</a><i>|</i><a href="{{ route('about') }}">TENTANG KAMI</a><i>|</i><a
                class="active" href="{{ route('products') }}">PRODUK</a><i>|</i><a
                href="{{ route('home') }}#edukasi">VIDEO EDUKASI</a><i>|</i><a
                href="{{ route('home') }}#berita">INFO WHV</a>@include('partials.alumni-nav-link')
        </nav>
    </header>
    <main class="about-page">
        <div class="about-heading">
            <h1>PRODUK GOLDEN GOALS</h1><span class="rule"></span>
            <p class="about-intro">Pilih program yang sesuai dengan target belajar dan perjalanan globalmu.</p>
        </div>
        <div class="product-carousel product-catalog">
            <article class="product-item" data-product="PTE PRO STUDY, SPONSOR 482, PR"
                data-description="PTE STUDY, SPONSOR & PR Program private yang dirancang untuk membantu kamu mencapai target skor PTE sebagai syarat kuliah (Study), Visa Sponsor, maupun Permanent Residence (PR) Australia. Pembelajaran dilakukan secara personal sesuai level kemampuan dan target skor yang dibutuhkan."
                data-specs="Online |PTE Academic"><button class="product-open" type="button">
                    <div class="visual-card">PTE<br>PRO</div>
                    <h3>PTE PRO STUDY, SPONSOR 482, PR</h3>
                    <p>PTE STUDY, SPONSOR & PR Program private yang dirancang untuk membantu kamu mencapai target skor
                        PTE sebagai syarat kuliah (Study), Visa Sponsor, maupun Permanent Residence (PR) Australia.</p>
                </button></article>
            <article class="product-item" data-product="PTE WHV [ONLINE]"
                data-description="Program intensif sampai kamu siap tes PTE yang dirancang untuk membantu kamu tembus skor PTE untuk Working Holiday Visa (WHV) Australia."
                data-specs="Online|PTE WHV"><button class="product-open" type="button">
                    <div class="visual-card">PTE WHV<br>ONLINE</div>
                    <h3>PTE WHV SIAP TEST [ONLINE]</h3>
                    <p>Program intensif sampai kamu siap tes PTE yang dirancang untuk membantu kamu tembus skor PTE
                        untuk Working Holiday Visa (WHV) Australia.</p>
                </button></article>
            <article class="product-item" data-product="PTE WHV PRIVATE"
                data-description="Program 1 Tutor : 1 Siswa yang dirancang khusus untuk membantu kamu tembus skor PTE sebagai syarat Working Holiday Visa (WHV) Australia. Materi disesuaikan dengan level kemampuan, mulai dari basic hingga siap Real Test."
                data-specs="Online & Offline|PTE WHV"><button class="product-open" type="button">
                    <div class="visual-card">PTE WHV<br>PRIVATE</div>
                    <h3>PTE WHV PRIVATE</h3>
                    <p>Program 1 Tutor : 1 Siswa yang dirancang khusus untuk membantu kamu tembus skor PTE sebagai
                        syarat Working Holiday Visa (WHV) Australia. Materi disesuaikan dengan level kemampuan, mulai
                        dari basic hingga siap Real Test.</p>
                </button></article>
            <article class="product-item" data-product="PTE WHV SIAP TEST [OFFLINE]"
                data-description="Program intensif sampai kamu siap tes PTE yang dirancang untuk membantu kamu tembus skor PTE untuk Working Holiday Visa (WHV) Australia."
                data-specs="Offline|PTE WHV"><button class="product-open"
                    type="button">
                    <div class="visual-card">PTE WHV<br>OFFLINE</div>
                    <h3>PTE WHV SIAP TEST [OFFLINE]</h3>
                    <p>Program intensif sampai kamu siap tes PTE yang dirancang untuk membantu kamu tembus skor PTE untuk Working Holiday Visa (WHV) Australia.</p>
                </button></article>
        </div>
    </main>
    <footer><strong>GOLDEN GOALS</strong><span>© Golden Goals · Pare, Kediri</span><a
            href="https://www.instagram.com/kursuspte_whv/" target="_blank" rel="noopener noreferrer">Instagram</a>
    </footer>
    <div class="product-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
        <div class="product-modal-inner"><button class="modal-close" type="button" aria-label="Tutup detail">×</button>
            <div class="modal-gallery">
                <div class="modal-main-image"><img src="{{ asset('images/golden-goals-logo.png') }}"
                        alt="Foto produk Golden Goals"></div>
                <div class="modal-thumbnails"><button type="button" class="selected"><img
                            src="{{ asset('images/golden-goals-logo.png') }}" alt="Foto 1"></button><button
                        type="button"><img src="{{ asset('images/golden-goals-logo.png') }}"
                            alt="Foto 2"></button><button type="button"><img
                            src="{{ asset('images/golden-goals-logo.png') }}" alt="Foto 3"></button></div>
            </div>
            <div class="modal-content"><small>DETAIL PRODUK</small>
                <h2 id="modal-title"></h2>
                <p id="modal-description"></p>
                <div id="modal-specs" class="modal-specs"></div><button class="green-button modal-back"
                    type="button">Kembali</button>
            </div>
        </div>
    </div>
    <script>
        const menuButton = document.querySelector('.menu-button'),
            nav = document.querySelector('.main-nav');
        menuButton.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            menuButton.setAttribute('aria-expanded', String(open));
        });
        const modal = document.querySelector('.product-modal'),
            closeModal = () => {
                modal.hidden = true;
                document.body.classList.remove('modal-open');
            };
        document.querySelectorAll('.product-item').forEach(item => item.querySelector('.product-open').addEventListener(
            'click', () => {
                document.querySelector('#modal-title').textContent = item.dataset.product;
                document.querySelector('#modal-description').textContent = item.dataset.description;
                document.querySelector('#modal-specs').innerHTML = item.dataset.specs.split('|').map(spec =>
                    `<span>${spec}</span>`).join('');
                modal.hidden = false;
                document.body.classList.add('modal-open');
            }));
        document.querySelector('.modal-close').addEventListener('click', closeModal);
        document.querySelector('.modal-back').addEventListener('click', closeModal);
        modal.addEventListener('click', event => {
            if (event.target === modal) closeModal();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !modal.hidden) closeModal();
        });
    </script>
</body>

</html>
