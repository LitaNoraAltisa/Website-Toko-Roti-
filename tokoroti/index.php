<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="keywords" content="Bakrryshop, Roti Kita aja, Angkringan, Roti, murah">
    <meta name="description" content="Website Bakrryshop Roti Kita Aja">

    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <link rel="shorcut icon" href="assets/logo.png.png" type="image/x-icon">
    <link rel="stylesheet" href="styles/styles.css">
    <title>Lita's CoffeShop</title>
</head>
<body>
<nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light py-3">
    <a class="navbar-brand" href="#">
        <img src="assets/logo.png.png" width="30" height="30" class="d-inline-block align-top" alt="">
        Lita's CoffeShop
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
            <a class="nav-link" href="#banner">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#menu">Menu</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#contact">Kontak</a>
        </li>
        </ul>
    </div>
    </nav>

<div id="banner" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#banner" data-slide-to="0" class="active"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/cafe.jpeg.jpg" class="d-block w-100" alt="Roti Kita Banner">
            <div class="carousel-caption d-none d-md-block">
                <h5>Lita's CoffeShop</h5>
                <p>Harga murah, tapi jangan ragukan kualitas</p>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<div id="q-menu" class="p-100" style="margin-top: 72px;">
    <div class="row">
        <div class="col-lg-4">
            <!-- link juga berbentuk card -->
            <a href="#menu" class="card" style="width: 100%";>
                <img src="assets/coffe.jpg" class="card-img-top" alt="Menu">
                <a href="#menu" class="placeholder">Menu</a>
            </a>
        </div>
        <div class="col-lg-4">
            <a href="#profile" class="card" style="width: 100%";>
                <img src="assets/bartender.jpeg.jpeg" class="card-img-top" alt="Menu">
                <a href="#profile" class="placeholder">Profile</a>
            </a>
        </div>
        <div class="col-lg-4">
            <a href="#contact" class="card" style="width: 100%;">
                <img src="assets/cafe.jpeg.jpg" class="card-img-top" alt="Menu">
                <a href="#contact" class="placeholder">Contact</a>
            </a>
        </div>
    </div>
</div>
    <!-- Bungkus dalam row untuk membagi bagian utama dan sidebar di kanan -->
<div class="row">

    <!-- Kolom pertama untuk bagian Menu dan Profile -->
    <div class="col-lg-8">

    <h2 id="menu" class="font-weight-normal p-5 text-center" style="padding-top: 100px;">Menu <b>Kami</b></h2>
    <div class="row p-5" id="menu-section">

    <div class="col">
        <h3 class="font-weight-normal mb-3 text-center">Minuman</h3>
        <div id="drink" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
            <li data-target="#drink" data-slide-to="0" class="active"></li>
            <li data-target="#drink" data-slide-to="1"></li>
            <li data-target="#drink" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/coffe.jpg" class="d-block w-100" alt="Drink">
            </div>
            <div class="carousel-item">
                <img src="assets/coffe.jpg" class="d-block w-100" alt="Drink">
            </div>
            <div class="carousel-item">
                <img src="assets/coffe.jpg" class="d-block w-100" alt="Drink">
            </div>
            </div>

            <button class="carousel-control-prev" type="button" data-target="#drink" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
            </button>

            <button class="carousel-control-next" type="button" data-target="#drink" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
            </button>
        </div>
        </div>

        <div class="col">
        <h3 class="font-weight-normal mb-3 text-center">Makanan</h3>
        <div id="food" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
            <li data-target="#food" data-slide-to="0" class="active"></li>
            <li data-target="#food" data-slide-to="1"></li>
            <li data-target="#food" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/cafe.jpeg.jpg" class="d-block w-100" alt="Drink">
            </div>
            <div class="carousel-item">
                <img src="assets/cafe.jpeg.jpg" class="d-block w-100" alt="Drink">
            </div>
            <div class="carousel-item">
                <img src="assets/cafe.jpeg.jpg" class="d-block w-100" alt="Drink">
            </div>
            </div>

            <button class="carousel-control-prev" type="button" data-target="#food" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
            </button>

            <button class="carousel-control-next" type="button" data-target="#food" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
            </button>
        </div>
        </div>
    </div>

    <!-- Kenapa menggunakan padding atas bukan margin atas berkaitan dengan kerapian ketika dikunjungi menggunakan navigasi -->
    <!-- Bagian cara terbaik kami tercerap -->
<!-- Bagian Profil Kami -->
<section id="profile" class="p-5" style="margin-top:100px;">
    <div class="container">
    <h2 class="text-center mb-4">Profil <b>Kami</b></h2>
    <p class="text-center mb-5">
        <b>Lita's CoffeShop</b> hadir sebagai tempat nongkrong nyaman dengan suasana hangat 
        dan harga terjangkau. Kami berkomitmen menyajikan kopi berkualitas terbaik, 
        dibuat dari biji pilihan, serta aneka makanan ringan yang pas menemani waktu santai Anda.
    </p>

<iframe width="100%" height="500"
    src="https://www.youtube.com/embed/JE3m56zq4DI"
    title="YouTube video player" frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
    allowfullscreen>
</iframe>


    </div>
    </div>

    <!-- Kolom kedua untuk sidebar yang berisi ulasan pelanggan -->
    <div class="col-lg-4 bg-light p-5" id="review" style="padding-top: 100px;">
    <h2 class="font-weight-normal mb-3 text-center">Ulasan <b>Pelanggan</b></h2>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
        <h5 class="card-title mb-3 text-muted">Pelanggan Kopi Kita A</h5>
        <h6 class="card-subtitle mb-2 text-muted">Seorang barner coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan
            yang konsisten luar biasa.</h6>
        <p class="card-text">Benar-benar coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan yang konsisten luar
            biasa.</p>
        <a href="#" class="card-link">Pelayanan Baik</a>
        <a href="#" class="card-link">Rasa Otentik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
        <h5 class="card-title mb-3 text-muted">Naifa Icha</h5>
        <h6 class="card-subtitle mb-2 text-muted">Seorang barner coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan
            yang konsisten luar biasa.</h6>
        <p class="card-text">Benar-benar coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan yang konsisten luar
            biasa.</p>
        <a href="#" class="card-link">Pelayanan Baik</a>
        <a href="#" class="card-link">Rasa Otentik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
        <h5 class="card-title mb-3 text-muted">Nur Lita</h5>
        <h6 class="card-subtitle mb-2 text-muted">Seorang barner coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan
            yang konsisten luar biasa.</h6>
        <p class="card-text">Benar-benar coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan yang konsisten luar
            biasa.</p>
        <a href="#" class="card-link">Pelayanan Baik</a>
        <a href="#" class="card-link">Rasa Otentik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
        <h5 class="card-title mb-3 text-muted">Nufa</h5>
        <h6 class="card-subtitle mb-2 text-muted">Seorang barner coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan
            yang konsisten luar biasa.</h6>
        <p class="card-text">Benar-benar coffeshop yang menakjubkan, dengan rasa otentik dan pelayanan yang konsisten luar
            biasa.</p>
        <a href="#" class="card-link">Pelayanan Baik</a>
        <a href="#" class="card-link">Rasa Otentik</a>
        </div>
    </div>
    </div>
    <div id="contact" class="p-100" style="margin-top: 100px;">
    <h2 class="text-center font-weight-normal">Kontak <b>Kami</b></h2>
    <div class="row mt-5">
        <div class="col-lg-5">
        <div class="mb-3 border-solid border-bottom">
            <h3 class="font-weight-normal">Lita's CoffeShop</h3>
            <p>
            Toko roti yang menjual roti dengan kulit kuning keemasan yang menggoda
            </p>
        </div>

        <div class="mb-4 border-solid border-bottom">
            <div class="row mb-1">
            <div class="col-sm-4">
                <div class="row">
                <div class="col-xs-3 col-sm-3">
                    <img src="assets/instagram.png.png" width="30" height="30" alt="Instagram" draggable="false">
                </div>
                <div class="col-xs-9 col-sm">
                    <p>@Lita's_CoffeShop</p>
                </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="row">
                <div class="col-xs-3 col-sm-3">
                    <img src="assets/instagram.png.png" width="30" height="30" alt="Instagram" draggable="false">
                </div>
                <div class="col-xs-9 col-sm">
                    <p>@Lita's_CoffeShop</p>
                </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="row">
                <div class="col-xs-3 col-sm-3">
                    <img src="assets/instagram.png.png" width="30" height="30" alt="Instagram" draggable="false">
                </div>
                <div class="col-xs-9 col-sm">
                    <p>@Lita's_CoffeShopp</p>
                </div>
                </div>
            </div>
            </div>
        </div>

        <div class="mb-3">
            <h3 class="font-weight-normal mb-3">Berlangganan Sekarang</h3>
            <button class="btn btn-danger mb-5">Subscribe</button>
        </div>
        </div>

        <div class="col-lg-7">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11879.256355589938!2d111.9001688785765!3d-7.181017845895755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77810651b96081%3A0xf1720c99ff09edce!2sSMK%20Negeri%204%20Bojonegoro!5e1!3m2!1sid!2sid!4v1758074642789!5m2!1sid!2sid" 
            width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <!-- Footer -->
    <footer class="text-dark mt-5 w-100" style="background-color: pink;">
    <div class="container-fluid py-5">
        <div class="row">

        <div class="col-md-4 mb-4">
            <h5 class="mb-3">Lita's CoffeShop</h5>
            <p>
            Tempat nongkrong nyaman dengan kopi terbaik dan makanan ringan 
            yang pas untuk menemani hari Anda.
            </p>
        </div>

        <div class="col-md-4 mb-4">
            <h5 class="mb-3">Navigasi Cepat</h5>
            <ul class="list-unstyled">
            <li><a href="#banner" class="text-dark text-decoration-none">Home</a></li>
            <li><a href="#menu" class="text-dark text-decoration-none">Menu</a></li>
            <li><a href="#profile" class="text-dark text-decoration-none">Profil</a></li>
            <li><a href="#contact" class="text-dark text-decoration-none">Kontak</a></li>
            </ul>
        </div>

        <div class="col-md-4 mb-4">
            <h5 class="mb-3">Kontak Kami</h5>
            <p class="mb-1">📧 @litacoffeshop.com</p>
            <p class="mb-1">📞 0855-1234-5678</p>
            <p class="mb-0">📷 @Litas_CoffeShop</p>
        </div>
        </div>

        <div class="text-center border-top pt-3">
        <small>&copy; 2025 Lita's CoffeShop | All Rights Reserved</small>
        </div>
    </div>
    </footer>

</div>
</body>
</html>