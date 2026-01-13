<?php
// admin/dashboard.php
include 'header.php';
include '../koneksi.php';

// Hitung Statistik
$total_menu = $koneksi->query("SELECT COUNT(*) AS total FROM menu")->fetch_assoc()['total'] ?? 0;
$total_ulasan = $koneksi->query("SELECT COUNT(*) AS total FROM ulasan")->fetch_assoc()['total'] ?? 0;
?>

<style>
    body {
        background: linear-gradient(135deg, #f8eee2, #f1e0c6);
        font-family: 'Poppins', sans-serif;
        color: #4b3d2a;
    }

    h1, h5 {
        font-weight: 600;
    }

    .welcome-box {
        background: linear-gradient(135deg, #8b5e3c, #d2b48c);
        color: white;
        padding: 35px;
        border-radius: 25px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        margin-bottom: 40px;
    }

    .card {
        border: none;
        border-radius: 25px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.2);
    }

    .card-coffee {
        background: linear-gradient(145deg, #7b4f2f, #d2a679);
        color: #fff;
    }

    .card-cream {
        background: linear-gradient(145deg, #fff2df, #f1e0c6);
        color: #4b3d2a;
    }

    .card-title {
        font-size: 1.2rem;
    }

    .btn-coffee {
        background-color: #6f4e37;
        color: #fff;
        border: none;
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-coffee:hover {
        background-color: #4b3d2a;
    }

    footer {
        color: #6f4e37;
        font-size: 0.9rem;
        margin-top: 50px;
    }

    footer hr {
        border-top: 2px solid #d2a679;
        width: 60%;
        margin: 20px auto;
    }
</style>

<div class="container mt-5">
    <div class="welcome-box text-center">
        <h1>☕ Selamat Datang di <b>Lita’s Coffeeshop</b></h1>
        <p>Halo, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>!  
        Nikmati harimu ditemani aroma kopi hangat dan roti lembut khas Lita’s ☕🍞</p>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card card-coffee text-center">
                <div class="card-body">
                    <h5 class="card-title">☕ Total Menu</h5>
                    <p class="display-4 fw-bold"><?php echo $total_menu; ?></p>
                    <a href="menu.php" class="btn btn-light btn-sm rounded-pill">Lihat Detail &raquo;</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card card-cream text-center">
                <div class="card-body">
                    <h5 class="card-title">💬 Total Ulasan Pelanggan</h5>
                    <p class="display-4 fw-bold"><?php echo $total_ulasan; ?></p>
                    <a href="ulasan.php" class="btn btn-coffee btn-sm rounded-pill">Lihat Detail &raquo;</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <hr>
        <p>© 2025 <b>Lita’s Coffeeshop</b>” ☕🤎</p>
    </footer>
</div>

<?php include 'footer.php'; ?>
