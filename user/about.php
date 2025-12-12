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
    <title>About</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Ggoogle Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/about.css">

    <style>
        .about{
            color: #ffae00 !important;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<!-- mengambil header -->
<?php include 'header.php'; ?>

<!-- <h1 class="about">Tentang Kami</h1> -->

<div class="about-section">
    <div class="about-text">
        <h2>Tentang Kami</h2>
        <p>Kami adalah toko furniture yang berkomitmen untuk menyediakan produk berkualitas tinggi untuk rumah Anda. 
           Dengan pengalaman bertahun-tahun di industri ini, kami memahami kebutuhan pelanggan dan berusaha untuk memberikan 
           solusi furniture yang tepat dan stylish.</p>
        <p>Visi kami adalah menjadi pemimpin dalam industri furniture, dengan fokus pada inovasi dan kepuasan pelanggan. 
           Kami percaya bahwa setiap rumah layak mendapatkan furniture yang tidak hanya fungsional tetapi juga estetis.</p>   
        <p>Jelajahi koleksi kami dan temukan furniture yang sempurna untuk rumah Anda!</p>

    </div>
    <img src="../imageassets/we.jpeg" alt="Tentang Toko Furniture" class="about-image">

</div>

<?php include 'footer.php'; ?>

</body>
</html>