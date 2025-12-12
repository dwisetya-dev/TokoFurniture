<?php
    session_start();
    include '../koneksi.php';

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
    <title>Shop</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Ggoogle Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .shop{
            color: #ffae00 !important;
            border-radius: 5px;
        }
        #title{
            width: 100%;
            text-align: center;
            margin: 30px 0;
            font-size: 30px;
        }
        .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px;
            padding: 20px;
            background-color: #f9f9f9; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }

        .box {
            background-color: #fff; 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            padding: 20px;
            text-align: center; 
            transition: transform 0.3s, box-shadow 0.3s; 
        }

        .box:hover {
            transform: translateY(-10px); 
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); 
        }

        .box img {
            max-width: 100%; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 8px; 
            margin-bottom: 10px; 
        }

        .box .name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333; 
            margin-bottom: 8px;
        }
        .box .stok {
            font-size: 0.8rem;
            font-weight: 500;
            color: #ff6600; 
            margin-bottom: 10px;
        }

        .box .price {
            font-size: 1rem;
            font-weight: 500;
            color: #ff6600; 
            margin-bottom: 12px;
        }

        .box .detail {
            font-size: 0.8rem;
            font-weight: 500;
            color: black; 
            margin-bottom: 12px;
        }

        .box .qty {
            width: 60px; 
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 12px;
        }

        .box .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ffae00;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-transform: capitalize;
            transition: background-color 0.3s;
        }

        .box .btn:hover {
            background-color: #d48800;
        }

    </style>
</head>

<body>
<!-- Header -->
<?php include 'header.php'; ?>

<section class="products">

   <h1 id="title">Produk Terbaru Kami</h1>

   <div class="box-container">
      <?php  
         $select_products = mysqli_query($con, "SELECT * FROM `produk`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>

        <form action="" method="post" class="box">
            <img class="image" src="../image/<?php echo $fetch_products['foto']; ?>" alt="">
            <div class="name"><?php echo $fetch_products['nama']; ?></div>
            <div class="stok"><?php echo $fetch_products['stok']; ?></div>
            <div class="price">Rp <?php echo $fetch_products['harga']; ?></div>
            <div class="detail">Deskripsi : <br>
            <?php echo $fetch_products['detail']; ?></div>
            <input type="hidden" name="product_name" value="<?php echo $fetch_products['nama']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['harga']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['foto']; ?>">
            <input type="submit" value="Tambah ke Kranjang" name="add_to_cart" class="btn">
        </form>
      <?php
         }
      }else{
         echo '<p class="empty">Tidak ada produk yang ditambahkan!</p>';
      }
      ?>
   </div>

</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

<?php

    if (isset($_POST['add_to_cart'])) {

        // Ambil data produk dari form
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];

        // Cek apakah keranjang sudah ada dalam sesi, jika belum buat array kosong
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // tambah produk ke keranjang 
        $product = array(
            'image' => $product_image,
            'name' => $product_name,
            'price' => $product_price
        );

        // tambah produk ke dalam keranjang
        $_SESSION['cart'][] = $product;

        // Redirect ke halaman lain setelah menambahkan produk ke keranjang
        header('Location: cart.php?success=1');
        exit;
    }
    ?>


</body>
</html>
