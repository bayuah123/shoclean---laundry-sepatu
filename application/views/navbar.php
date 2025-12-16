<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOCLEAN</title>
    <link rel="stylesheet" href="path/to/your/css/file.css">
    <!-- Pastikan untuk mengganti 'path/to/your/css/file.css' dengan path yang benar ke file CSS Anda -->
</head>
<body>
<?php $current_page = basename($_SERVER['PHP_SELF'], ".php"); ?>

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
        <a href="#home" class="logo d-flex align-items-center">
            <h4 class="sitename">SHOCLEAN</h4> <span>.</span>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="#hero" class="<?= $current_page == 'home' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="#about" class="<?= $current_page == 'about' ? 'active' : '' ?>">Tentang</a></li>
                <li><a href="#services" class="<?= $current_page == 'services' ? 'active' : '' ?>">Layanan</a></li>
                <li><a href="#pricing" class="<?= $current_page == 'pricing' ? 'active' : '' ?>">Berlangganan</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted flex-md-shrink-0" href="<?= site_url('form_login') ?>">Mulai</a>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = document.querySelector(this.getAttribute('href'));
            
            if (target) {
                window.scrollTo({
                    top: target.offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Toggle for mobile nav
    document.querySelector('.mobile-nav-toggle').addEventListener('click', function() {
        document.getElementById('navmenu').classList.toggle('open');
    });

    // Change header color on scroll
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
});
</script>
</body>
</html>
    