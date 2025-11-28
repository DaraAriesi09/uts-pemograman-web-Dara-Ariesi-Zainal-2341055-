<?php 
// Memulai session untuk menyimpan data keranjang
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Sushi</title>

    <!-- Menghubungkan CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1 class="judul">🍣 Menu Sushi 🍣</h1>

<!-- TABEL MENU SUSHI -->
<table class="tabel">
    <tr>
        <!-- Judul kolom tabel -->
        <th>Gambar</th>
        <th>Nama Sushi</th>
        <th>Harga</th>
        <th>Tambah</th>
    </tr>

    <?php 
    // Daftar menu sushi (array)
    // Setiap sushi punya nama, harga, dan gambar
    $menu = [
        ["nama"=>"Salmon Volcano Roll", "harga"=>30000, "img"=>"salmon.jpeg"],
        ["nama"=>"Sushi Tuna Mayo", "harga"=>25000, "img"=>"tuna.jpeg"],
        ["nama"=>"Ebi Tempura Roll", "harga"=>22000, "img"=>"unagi.png"],
    ];

    // Menampilkan tiap item sushi ke dalam tabel
    foreach ($menu as $m) {
    ?>
        <tr>
            <!-- Menampilkan gambar sushi -->
            <td><img class="foto-menu" src="<?= $m['img'] ?>"></td>

            <!-- Menampilkan nama sushi -->
            <td><?= $m['nama'] ?></td>

            <!-- Menampilkan harga sushi -->
            <td>Rp <?= $m['harga'] ?></td>

            <!-- Tombol "Tambah" untuk memasukkan ke keranjang -->
            <td>
                <!-- Mengirim nama dan harga ke cart.php melalui URL -->
                <a class="btn" 
                   href="cart.php?nama=<?= $m['nama'] ?>&harga=<?= $m['harga'] ?>">
                   Tambah
                </a>
            </td>
        </tr>

    <?php } ?>
</table>

<!-- Link menuju halaman keranjang -->
<a class="link" href="cart.php">Lihat Keranjang >></a>

</div>

</body>
</html>
