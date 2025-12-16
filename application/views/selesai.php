<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!--========== BOX ICONS ==========-->
        <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

        <!--========== CSS ==========-->
        <link rel="stylesheet" href="assets/css/styles3.css">

    <title>Laundry Sepatu</title>
    </head>
    <body>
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
                        <h1 class="home__title">Memasuki Tahap Akhir</h1>
                        <p class="home__description">yyyyeeyyy premium</p>
                        <a href="<?php echo site_url('controller/change_role'); ?>" class="btn btn-primary">sukses</a>
                    </div>   
                </div>  
            </section>

            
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