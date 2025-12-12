<?php
    include '../koneksi.php';

    session_start();

    $user_id = $_SESSION['user_id'];

    if(!isset($user_id)){
    header('location:loginuser.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Ggoogle Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/home.css">

    <style>
        .home{
            color: #ffae00 !important;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<!-- mengambil header -->

<?php include 'header.php'; ?>


<div class="hero">
    <h1>Selamat Datang di Toko Furniture Kami!</h1>
    <p>Kami menyediakan berbagai jenis furniture berkualitas untuk rumah Anda.</p>
</div>


<h2 class="home">Produk Unggulan</h2>

<div class="featured-products">
    <div class="product">
        <img src="../imageassets/kursi kayu.jpg" alt="Kursi Kayu">
        <h4>Kursi Kayu</h4>
        <p>Deskripsi: Kursi kayu berkualitas tinggi.</p>

    </div>

    <div class="product">
        <img src="../imageassets/meja makan.jpg" alt="Meja Makan">
        <h4>Meja Makan</h4>
        <p>Deskripsi: Meja makan modern dan elegan.</p>

    </div>

    <div class="product">
        <img src="../imageassets/rak buku.jpg" alt="Rak Buku">
        <h4>Rak Buku</h4>
        <p>Deskripsi: Rak buku yang stylish untuk ruang tamu Anda.</p>

    </div>
</div>

<?php include 'footer.php'; ?>


</body>

</html>