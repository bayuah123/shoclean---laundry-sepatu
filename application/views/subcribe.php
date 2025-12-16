<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Portfolio Details - FlexStart Bootstrap Template</title>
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

  <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="SB-Mid-client-YIeoV_QmZDpZ1Mki"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="portfolio-details-page">

<?php include 'navbar.php'; ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Subscribe Details</h1>
              <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Page Title -->

    <!-- Portfolio Details Section -->
    <section id="portfolio-details" class="portfolio-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-8">
            <div class="portfolio-details-slider swiper">

              <script type="application/json" class="swiper-config">
                {
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": "auto",
                  "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                  }
                }
              </script>

              <div class="swiper-wrapper align-items-center">

                <div class="swiper-slide">
                  <img src="assets\img\3087228_133.jpg" alt="">
                </div>

                <div class="swiper-slide">
                  <img src="assets/img/portfolio/product-1.jpg" alt="">
                </div>

                <div class="swiper-slide">
                  <img src="assets/img/portfolio/branding-1.jpg" alt="">
                </div>

                <div class="swiper-slide">
                  <img src="assets/img/portfolio/books-1.jpg" alt="">
                </div>

              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="portfolio-info" data-aos="fade-up" data-aos-delay="200">
              <h3>Subscribe information</h3>
              <ul>
                <li><strong>Category</strong>: Premium</li>
                <li><strong>Harga</strong>: Rp 95.0000</li>
                <li><strong>waktu</strong>: 6 Bulan</li>
              </ul>
            </div>
            <div class="portfolio-description" data-aos="fade-up" data-aos-delay="300">
              <h2>Exercitationem repudiandae officiis neque suscipit</h2>
              <form id="payment-form" method="post" action="<?=site_url()?>/snap/finish">
                    <div class="form-group">
                    <!-- <input type="text" name="customer_id" value="<?= $this->session->userdata('user_id'); ?>" hidden> -->

                        <label for="customer-name">Nama:</label>
                        <input type="text" id="customer-name" name="customer_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="customer-email">Email:</label>
                        <input type="email" id="customer-email" name="customer_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="customer-phone">Nomor Telepon:</label>
                        <input type="tel" id="customer-phone" name="customer_phone" class="form-control" required>
                    </div>
                    <input type="hidden" name="result_type" id="result-type" value="">
                    <input type="hidden" name="result_data" id="result-data" value="">
                    <button id="pay-button" class="button">Pay!</button>
                    <style>
                      #pay-button {
                          background-color: #007BFF;
                          color: white;
                          border: none; 
                          padding: 15px 32px; 
                          text-align: center; 
                          text-decoration: none; 
                          display: inline-block; 
                          font-size: 16px; 
                          margin: 4px 2px; 
                          cursor: pointer; 
                          border-radius: 8px; 
                          transition: background-color 0.3s; 
                      }

                      #pay-button:hover {
                          background-color: #0056b3; 
                      }
                    </style>
              </form>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Portfolio Details Section -->

    <script type="text/javascript">
        var user_id = <?php echo json_encode($user_id); ?>;
    </script>

    <script type="text/javascript">
   $(document).ready(function() {
    $('#pay-button').click(function(event) {
        event.preventDefault();
        $(this).attr("enable", "enable");

        $.ajax({
            url: '<?=site_url()?>/snap/token',
            cache: false,
            data: {
                // customer_id: $('#customer_name').val(),
                name: $('#customer-name').val(),
                email: $('#customer-email').val(),
                phone: $('#customer-phone').val()
            },
            success: function(data) {
                snap.pay(data, {
                    onSuccess: function(result) {
                        console.log("USER ID:", user_id)
                        $.ajax({
                            url: '<?=site_url()?>/snap/updateUserRole',
                            method: 'POST',
                            data: {
                                user_id: user_id, // ID pengguna yang ingin diupdate
                            },
                            success: function(response) {
                                console.log("PINDAHH BANGSATT"); // Tampilkan pesan respons dari server (opsional)
                                var responseData = JSON.parse(response);
                                var redirectUrl = responseData.redirect_url;
                                
                                // Arahkan pengguna ke halaman lain
                                window.location.href = redirectUrl;
                            },
                            error: function(xhr, status, error) {
                                console.error(error); // Tampilkan pesan error jika terjadi kesalahan
                                showNotification("Gagal memperbarui data pengguna.", false);
                            }
                        });
                        showNotification("Pembayaran berhasil!", true);
                    },
                    onPending: function(result) {
                        showNotification("Pembayaran sedang diproses. Harap tunggu.", true);
                    },
                    onError: function(result) {
                        showNotification("Pembayaran gagal. Silakan coba lagi.", false);
                    }
                });
            }
        });
    });

    function showNotification(message, isSuccess) {
        var notificationMessage = document.getElementById('notification-message');
        notificationMessage.innerText = message;
        var modal = document.getElementById('payment-notification');
        modal.style.display = "block";

        if (isSuccess) {
            setTimeout(function() {
                window.location.href = "<?= site_url('home'); ?>";
            }, 3000); // Mengarahkan ke halaman home setelah 3 detik
        }
    }

    // Untuk menutup modal
    var span = document.getElementsByClassName("close")[0];
    span.onclick = function() {
        var modal = document.getElementById('payment-notification');
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        var modal = document.getElementById('payment-notification');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
});

    </script>

  </main>

  <?php include 'bawah.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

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
  <script src="assets/js/main.js"></script>

</body>

</html>
