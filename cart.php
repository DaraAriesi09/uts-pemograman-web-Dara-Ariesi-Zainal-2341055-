<?php 
session_start(); 
// Memulai session agar bisa menyimpan keranjang belanja

// Jika session 'cart' belum ada, buatkan array kosong
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Jika ada data produk dikirim lewat URL (GET) dari menu.php
if (isset($_GET['nama'])) {
    // Tambahkan produk ke dalam keranjang
    $_SESSION['cart'][] = [
        "nama"  => $_GET['nama'],     // Nama sushi
        "harga" => $_GET['harga']     // Harga sushi
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>

    <!-- Memanggil file CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1 class="judul">🛒 Keranjang Sushi</h1>

<!-- TABEL KERANJANG -->
<table class="tabel">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Harga</th>
    </tr>

    <?php 
    $no = 1;        // Nomor urut
    $total = 0;     // Variabel untuk menghitung total harga

    // Menampilkan semua produk yang ada dalam keranjang
    foreach($_SESSION['cart'] as $c){
        $total += $c['harga']; // Menjumlahkan total harga
    ?>
    <tr>
        <!-- Menampilkan nomor urut -->
        <td><?= $no++ ?></td>

        <!-- Menampilkan nama sushi -->
        <td><?= $c['nama'] ?></td>

        <!-- Menampilkan harga sushi -->
        <td>Rp <?= $c['harga'] ?></td>
    </tr>
    <?php } ?>
</table>

<!-- TOTAL HARGA -->
<h2>Total: Rp <?= $total ?></h2>

<!-- Tombol ke halaman checkout -->
<a class="btn" href="checkout.php">Checkout</a>

<br><br>

<!-- Kembali ke halaman menu -->
<a class="link" href="menu.php">← Kembali ke Menu Sushi</a>

</div>

</body>
</html>
