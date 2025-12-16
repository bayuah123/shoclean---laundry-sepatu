<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--========== BOX ICONS ==========-->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!--========== CSS ==========-->
    <link rel="stylesheet" href="assets/css/styles3.css">

    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="SB-Mid-client-YIeoV_QmZDpZ1Mki"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>

    <title>Laundry Sepatu</title>
</head>
<body>
    <?php $user_id = $this->session->userdata('user_id'); ?>
    <!--========== SCROLL TOP ==========-->
    <a href="#" class="scrolltop" id="scroll-top">
        <i class='bx bx-up-arrow-alt scrolltop__icon'></i>
    </a>
    
    <!--========== HEADER ==========-->
    <header class="l-header" id="header">
        <nav class="nav bd-container">
            <a href="#" class="nav__logo">SHOELEAN</a>
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li class="nav__item"><a href="<?= site_url('./') ?>" class="nav__link">Back -></a></li>
                </ul>
            </div>

            <div class="nav__toggle" id="nav-toggle">
                <i class='bx bx-grid-alt'></i>
            </div>
        </nav>
    </header>
    
    <!--========== HOME ==========-->
    <section class="home" id="home">
        <div class="home__container bd-container bd-grid">
            <div class="home__img">
                <img src="assets/img/debit-card.png" alt="" class="about__img">
            </div>

            <div class="home__data">
                <h1 class="home__title">Memasuki Tahap Pembayaran!</h1>
                <p class="home__description">Anda tinggal satu langkah lagi untuk menyelesaikan pembelian Anda. Lakukan pembayaran sekarang ya ...
                Terima kasih :3</p>
                
                <!-- Form tambahan untuk data pelanggan -->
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
                </form>

            </div>   
        </div>
    </section>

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

    <a href="#" class="scrollup" id="scroll-up">
        <i class='bx bx-up-arrow-alt scrollup__icon'></i>
    </a>

    <!--=============== SCROLL REVEAL ===============-->
    <script src="assets/js/scrollreveal.min.js"></script>

    <!--=============== SWIPER JS ===============-->
    <script src="assets/js/swiper-bundle.min.js"></script>

    <!--=============== MAIN JS ===============-->
    <script src="assets/js/main.js"></script>
</body>
</html>
