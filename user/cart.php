<?php
    session_start();
    include '../koneksi.php';

    $user_id = $_SESSION['user_id'];

    if(!isset($user_id)){
    header('location:loginuser.php');
    }

// Periksa apakah keranjang sudah ada dalam sesi, jika belum buat array kosong
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Hapus item  
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reset indeks array
}

// Bersihkan keranjang
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
}

// Ambil data keranjang
$cart = $_SESSION['cart'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Ggoogle Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="../css/style.css">
    <style>

        .title{
            width: 100%;
            text-align: center;
            margin: 30px 0;
            font-size: 30px;
            box-sizing: border-box;
        }
        .keterangan{
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
        .navbar #menu-btn{
            color: #ffae00;
        }
       .halaman {
            /* min-height: calt(100vh-80px); */
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center; 
        }

        .cart-container {
            padding: 50px;
            width: 80vw;
            /* max-width: 800px; */
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ffae00;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            border: none;   
            font-size: 16px;
        }
        .btnbawah{
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn:hover {
            background-color: #d48800;
        }
    </style>
</head>
<body>

<!-- Header -->
<?php include 'header.php'; ?>

<div class="halaman">

<div class="cart-container">
    <h1 class="title">Keranjang Belanja</h1>
    <?php if (empty($cart)): ?>
        <p class="keterangan">Keranjang Anda kosong.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $index => $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $index; ?>" class="btn">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Button Pesan Sekarang -->
        <div class="btnbawah">
        <a href="cart.php?clear=true" class="btn">Bersihkan Keranjang</a>
        <form method="POST">
            <button class="btn">Pesan Sekarang</button>
        </form>
        </div>
    <?php endif; ?>
</div>

</div>


</body>
<?php include 'footer.php'; ?>
</html>
