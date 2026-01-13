<?php
//koneksi.php
$host ='localhost';
$user ='root';//Ganti dengan username database kamu
$pass = '';//Ganti dengan password username kamu
$db_name ='toko_roti';

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error) {
    die("koneksi gagal: " . $koneksi->connect_error);
}

//Data ADMIN sederhana (untuk keperluan tutorial)
//Data LINGKUNGAN PRODUKSI, GUNAKAN TABEL USER DAN HASHING PASSWORD!
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', '051008');// Ganti dengan password yang lebih kuat!
?>