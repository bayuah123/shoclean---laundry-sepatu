<!DOCTYPE html>
<html lang="en">

<?php if($this->session->flashdata('notification')): ?>
    <div class="alert <?= $this->session->flashdata('status') ?>">
        <?= $this->session->flashdata('notification') ?>
    </div>
<?php endif; ?>


<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SHOCLEAN - LAUNDRY SEPATU</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons --> 
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets\css\main.css" rel="stylesheet">


</head>


<body class="index-page">
  

<?php include 'navbar.php'; ?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h1 data-aos="fade-up">Manajemen Laundry Sepatu yang Efisien dengan ShoClean</h1>
            <p data-aos="fade-up" data-aos-delay="100">Kelola bisnis laundry sepatu Anda dengan mudah dan efisien bersama ShoClean. Pantau penjualan, atur pesanan, dan berikan layanan terbaik dari mana saja. ShoClean, mitra terbaik untuk kesuksesan bisnis Anda!</p>
            <div class="d-flex flex-column flex-md-row" data-aos="fade-up" data-aos-delay="200">
              <a  href="<?= site_url('form_login') ?>" class="btn-get-started">Mulai <i class="bi bi-arrow-right"></i></a>
              <a href="https://www.youtube.com/watch?v=ZuL_u9EYyDY" class="glightbox btn-watch-video d-flex align-items-center justify-content-center ms-0 ms-md-4 mt-4 mt-md-0"><i class="bi bi-play-circle"></i><span>Tonton Video</span></a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out">
            <img  src="assets\img\chewing.png" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up">
        <div class="row gx-0">

        <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets\img\vector-illustration.png" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <div class="content">
              <h3>ShoClean</h3>
              <h2>Tentang ShoClean</h2>
              <p>
              ShoClean adalah solusi manajemen bisnis laundry sepatu yang inovatif dan terdepan. Kami memahami bahwa menjalankan bisnis laundry sepatu memerlukan sistem yang efisien dan efektif untuk mengelola pesanan, memantau penjualan, dan memberikan layanan terbaik kepada pelanggan. Oleh karena itu, kami hadir untuk memberikan kemudahan dan keunggulan melalui teknologi yang canggih dan ramah pengguna.
              </p>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /About Section -->


    <!-- Values Section -->
    <section id="values" class="values section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nilai-Nilai Kami</h2>
        <p>Apa yang Kami Hargai ?<br></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
              <img src="assets/img/values-1.png" class="img-fluid" alt="">
              <h3>Keunggulan dalam Pelayanan</h3>
              <p>Kami berkomitmen untuk memberikan pelayanan terbaik kepada pelanggan kami dengan teknologi yang mutakhir dan layanan yang responsif.</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <img src="assets/img/values-2.png" class="img-fluid" alt="">
              <h3>Inovasi Berkelanjutan</h3>
              <p>Kami terus berinovasi untuk menyediakan fitur-fitur terbaru yang dapat membantu bisnis laundry sepatu Anda tumbuh dan berkembang.</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card">
              <img src="assets/img/values-3.png" class="img-fluid" alt="">
              <h3>Kepercayaan dan Transparans</h3>
              <p>Kepercayaan pelanggan adalah prioritas utama kami. Kami memastikan semua proses dan layanan kami transparan dan dapat dipercaya.</p>
            </div>
          </div><!-- End Card Item -->

        </div>

      </div>
    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan</h2>
        <p>Periksa Layanan Kami<br></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item item-cyan position-relative">
              <i class="bi bi-activity icon"></i>
              <h3>Kemudahan Penggunaan</h3>
              <p>Dengan antarmuka yang intuitif dan mudah digunakan, Shoclean dirancang untuk mempermudah proses manajemen laundry sepatu Anda.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item item-orange position-relative">
              <i class="bi bi-broadcast icon"></i>
              <h3>Manajemen Keuangan</h3>
              <p>Memudahkan pemilik usaha dengan tampilan yang simple dan responsif baik saat anda gunakan pada mobile atau Dekstop</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item item-teal position-relative">
              <i class="bi bi-easel icon"></i>
              <h3>Laporan Penjualan</h3>
              <p>Tidak perlu repot melakukan pembukuan transaksi secara manual, karena semua rangkuman laba, omset, dan pengeluaran telah tercatat dan tersimpan secara online</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item item-red position-relative">
              <i class="bi bi-bounding-box-circles icon" ></i>
              <h3>Dukungan Pelanggan 24/7</h3>
              <p>Non et temporibus minus omnis sed dolor esse consequatur. Cupiditate sed error ea fuga sit provident adipisci neque.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item item-indigo position-relative">
              <i class="bi bi-calendar4-week icon"></i>
              <h3>Integrasi Mudah</h3>
              <p>ShoClean dapat dengan mudah diintegrasikan dengan berbagai sistem yang sudah ada di tempat usaha Anda. Proses instalasi yang cepat dan dukungan teknis yang handal.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item item-pink position-relative">
              <i class="bi bi-chat-square-text icon"></i>
              <h3>Keamanan Data Terjamin</h3>
              <p>ShoClean menjamin keamanan data transaksi dan informasi pelanggan Anda dengan sistem enkripsi terbaru. Data Anda akan tersimpan dengan aman dan terlindungi dari ancaman.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Langganan</h2>
        <p>Periksa Harga Terjangkau Kami<br></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

            
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
              <div class="pricing-tem">
                <h3 style="color: #20c997;">Paket Gratis</h3>
                <div class="price"><sup>Rp</sup>0<span> / Bulan</span></div>
                <div class="icon">
                  <i class="bi bi-box" style="color: #20c997;"></i>
                </div>
                <ul>
                  <li>Akses terbatas</li>
                  <li>Input harian maksimal 50 transaksi</li>
                  <li>NMasa aktif selama 1 bulan</li>
                  <!-- <li class="na">Pharetra massa</li>
                  <li class="na">Massa ultricies mi</li> -->
                </ul>
                <a href="#" class="btn-buy">Buy Now</a>
              </div>
            </div><!-- End Pricing Item -->
          <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-tem">
              <span class="featured">PRO</span>
              <h3 style="color: #0dcaf0;">Paket Starter</h3>
              <div class="price"><sup>Rp</sup>200.000<span> /6 Bulan </span></div>
              <div class="icon">
                <i class="bi bi-send" style="color: #0dcaf0;"></i>
              </div>
              <ul>
                <li>Akses penuh ke semua fitur</li>
                <li>Tidak ada batasan input harian</li>
                <li>Masa aktif selama 6 bulan</li>
                <li>Pharetra massa</li>
                <!-- <li class="na">Massa ultricies mi</li> -->
              </ul>
              <a   href="<?= site_url('Subcribe') ?>" class="btn-buy"><i class='bx bx-heart'></i>Buy Now</a>
            </div>
          </div><!-- End Pricing Item -->

        </div><!-- End pricing row -->

      </div>

    </section><!-- /Pricing Section -->

          <!-- Faq Section --><!-- Faq Section -->
    <section id="faq" class="faq section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>F.A.Q</h2>
        <p>Frequently Asked Questions</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">

            <div class="faq-container">

              <div class="faq-item faq-active">
                <h3>Bagaimana cara memulai menggunakan ShoClean?</h3>
                <div class="faq-content">
                  <p>Untuk memulai menggunakan ShoClean, Anda dapat mendaftar akun melalui website kami dan memilih paket layanan yang sesuai dengan kebutuhan bisnis Anda. Setelah itu, Anda dapat langsung mengakses semua fitur dan mulai mengelola bisnis laundry sepatu Anda dengan ShoClean.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right">></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Bagaimana dengan masa aktif layanan ShoClean?</h3>
                <div class="faq-content">
                  <p>Paket premium ShoClean memiliki masa aktif layanan selama 6 bulan. Setelah itu, Anda dapat memperpanjang langganan Anda sesuai kebutuhan.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right">></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Apakah ShoClean aman digunakan?</h3>
                <div class="faq-content">
                  <p>Ya, ShoClean menggunakan sistem enkripsi terbaru untuk melindungi keamanan data transaksi dan informasi pelanggan Anda. Kami juga memiliki tim teknis yang siap membantu Anda jika mengalami masalah keamanan atau teknis lainnya.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right">></i>
              </div><!-- End Faq item-->

            </div>

          </div><!-- End Faq Column-->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">

            <div class="faq-container">

              <div class="faq-item">
                <h3>Bagaimana cara membatalkan langganan ShoClean?</h3>
                <div class="faq-content">
                  <p>Untuk membatalkan langganan ShoClean, Anda dapat menghubungi tim dukungan pelanggan kami untuk proses pembatalan langganan yang mudah dan efisien.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right">></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Apakah ShoClean dapat diakses dari perangkat mobile?</h3>
                <div class="faq-content">
                  <p>Ya, ShoClean dapat diakses dari perangkat mobile seperti smartphone atau tablet dengan antarmuka responsif yang memudahkan penggunaan di berbagai jenis perangkat.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-down">></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Bagaimana cara memperbarui informasi atau fitur pada ShoClean?</h3>
                <div class="faq-content">
                  <p>Untuk memperbarui informasi atau fitur pada ShoClean, Anda dapat menghubungi tim dukungan pelanggan kami untuk mendapatkan bantuan dan petunjuk lebih lanjut.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-down">></i>
              </div><!-- End Faq item-->

            </div>

          </div><!-- End Faq Column-->

        </div>

      </div>

      </section><!-- /Faq Section -->
      <script>
      // Select semua elemen dengan class 'faq-toggle'
      const faqToggles = document.querySelectorAll('.faq-toggle');

      // Loop melalui setiap elemen dan tambahkan event listener untuk click
      faqToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
          // Toggle class 'faq-active' pada parent elemen
          toggle.parentNode.classList.toggle('faq-active');

          // Toggle ikon panah ke atas atau ke bawah sesuai dengan status 'faq-active'
          toggle.classList.toggle('bi-chevron-down');
          toggle.classList.toggle('bi-chevron-right');
        });
      });
    </script>


  </main>

  <?php include 'bawah.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">^<i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets\js\main.js"></script>

</body>

</html>