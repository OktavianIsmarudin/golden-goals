GOLDEN GOALS — NETAFARM-STYLE TEMPLATE
Template Laravel 12 mandiri dengan layout visual yang mengikuti Netafarm.id
dan konten Golden Goals.

JALANKAN
cd "C:\Pongs\web 3d\golden-goals"
php artisan serve --port=8004
Buka http://127.0.0.1:8004/
Tidak perlu npm, Vite, MySQL atau menjalankan proyek lain.

STRUKTUR
resources/views/netafarm.blade.php : landing page Golden Goals.
resources/views/products.blade.php  : halaman katalog produk lengkap dan detail modal.
public/css/netafarm.css            : layout Netafarm-style, carousel, responsive.
public/css/product-modal.css       : tampilan detail produk dan galeri modal.
public/images/golden-goals-logo.png : logo Golden Goals dari pengguna.
routes/web.php                     : halaman Netafarm di / dan /netafarm, About di /tentang-kami, Produk di /produk.

PRODUK
Beranda menampilkan tiga produk unggulan. Menu PRODUK dan tombol Selengkapnya
membuka halaman /produk yang memuat katalog lengkap, detail, spesifikasi,
dan galeri placeholder yang siap diganti dengan foto produk Golden Goals.

VIDEO
Hero memakai file video lokal yang diberikan pengguna:
public/videos/golden-goals-hero.mp4
Video diputar otomatis tanpa suara, loop, dan tanpa kontrol seperti hero
pada screenshot.
bila ingin memakai video alam atau kota dari New Zealand/Australia lain.

KONTEN YANG MUDAH DIGANTI
Kutipan dan nama pada bagian testimoni masih placeholder.
Teks program, artikel, kontak, dan tautan dapat diubah langsung di Blade.
Layout meniru struktur tampilan Netafarm: latar hijau, kontainer tengah,
banner carousel, statistik, testimoni, popup komunitas, dan footer.
Tidak ada foto produk atau foto Netafarm yang dipakai; kartu visual
menggunakan logo Golden Goals dan video YouTube yang diberikan pengguna.
Folder web3d tidak dipakai sebagai referensi implementasi.

DATABASE PENGEMBANGAN
Aplikasi pengembangan menggunakan MySQL database golden_goals agar data akun,
course, materi, request mentor, dan pengumpulan tugas tersimpan permanen.
Pastikan MySQL/MariaDB dan phpMyAdmin berjalan, lalu sesuaikan DB_USERNAME dan
DB_PASSWORD di file .env jika konfigurasi lokal Anda berbeda.
Jalankan php artisan migrate --seed satu kali setelah database dibuat atau saat
ada migration baru. Setelah tabel tersedia, penambahan akun dan pengumpulan
tugas tersimpan otomatis melalui aplikasi; tidak perlu menjalankan migrate
setiap kali data berubah.

PINDAH KOMPUTER
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8004

CEK
php artisan test
php artisan view:cache

E-LEARNING
Login tersedia di /login dengan satu halaman untuk role super admin, mentor,
dan student. Role disimpan pada tabel users, bukan ditentukan dari tampilan.
Atur GOLDEN_GOALS_ADMIN_EMAIL dan GOLDEN_GOALS_ADMIN_PASSWORD di file .env,
lalu jalankan php artisan migrate --seed untuk membuat akun super admin awal.
Jangan menaruh password produksi ke source code atau commit.
Tahap fondasi saat ini mencakup login, logout, pembatasan role, dashboard dasar,
dan pembuatan akun mentor/student oleh super admin. Dashboard mentor kini dapat
membuat slot periode 10/25, menyetujui request student, mengubah status aktif/alumni,
mengunggah materi gambar/video, serta membuat assignment dengan toleransi keterlambatan.
Student dapat memilih mentor/periode dan mengirim jawaban tugas berupa teks, file, atau link.

PORTAL ALUMNI
Portal informasi alumni memakai login terpisah di /alumni/login; semua kolom
pendaftaran wajib diisi. Email diperiksa format dan DNS domain-nya tanpa mengirim
email verifikasi; pemeriksaan DNS tidak membuktikan inbox tertentu aktif atau
dimiliki pendaftar. Pengiriman email tetap diperlukan untuk reset password.
Admin pertama dapat mendaftar, lalu operator menjalankan
php artisan alumni:make-admin email@contoh.com. Admin dapat mengunggah PDF di
/alumni/admin/documents; file disimpan privat dan hanya dapat diunduh oleh akun
alumni yang sudah login.
Super admin memiliki halaman terpisah di /elearning/admin untuk membuat akun,
memantau mentor, student, course, serta tugas yang dibuat mentor dan jumlah
pengumpulannya. Setelah login, super admin otomatis diarahkan ke halaman ini,
sedangkan mentor dan student diarahkan ke /elearning/courses.
Course E-LEARNING
Mentor dapat membuat jumlah course sendiri untuk periode 10 atau 25. Setiap course
memiliki section dan aktivitas video, file, materi teks, pengumpulan tugas, atau
jadwal. Student yang sudah disetujui pada periode dan mentor tersebut otomatis
melihat course yang dibuat. Halaman course memakai workspace dengan sidebar menu,
progres aktivitas, serta status pengumpulan tepat waktu/terlambat dan selisih
waktu terhadap deadline.
Mentor dapat memberi nama custom pada setiap section, misalnya Career Goal
Setting. Satu section dapat berisi beberapa konten opsional sekaligus, seperti
materi teks, URL/video YouTube, file, jadwal, dan pengumpulan tugas.
Setelah login, student dan mentor langsung diarahkan ke /elearning/courses.
Halaman dashboard lama hanya mengalihkan ke halaman My Courses agar tautan lama
tetap aman. Student dapat membuka Pengambilan Mentor dari atas kolom pencarian;
slot yang muncul hanya slot mentor aktif dengan kuota tersisa pada periode 10/25.

HOSTING
Gunakan hosting PHP 8.2+ dengan ekstensi Laravel dan document root public/.
APP_ENV=production; APP_DEBUG=false; APP_URL sesuai domain.
Jangan publikasikan .env sebagai file publik.
