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
    <title>Contact</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Ggoogle Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/contact.css">

    <style>
        .contact{
            color: #ffae00 !important;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<!-- mengambil header -->
<?php include 'header.php'; ?>

<!-- edit di sini -->

<section class="contact-info">
    <div class="contact-container">
        <h1>Hubungi Kami</h1>
        <p>Untuk informasi lebih lanjut atau pertanyaan, Anda dapat menghubungi kami melalui kontak kami :</p>

        <div class="contact-details">
            <div class="contact-item">
                <h2>Alamat</h2>
                <p>Jl. Jend. Sudirman, Kalicacing, Kec. Sidomukti, Kota Salatiga</p>
            </div>

            <div class="contact-item">
                <h2>Telepon</h2>
                <p>+62 812-3456-7890 | +62 831 2574 4756</p>
            </div>

            <div class="contact-item">
                <h2>Email</h2>
                <p><a href="mailto:info@furniture.com">support@furniture.com</a></p>
            </div>

            <div class="contact-item">
                <h2>Jam Operasional</h2>
                <p>Senin - Jumat: 09:00 - 17:00 | Sabtu: 10:00 - 14:00</p>
            </div>
        </div>
    </div>
    <div class="contact-socials">
    <h2>Ikuti Kami</h2>
    <div class="social-links">
        <a href="" target="_blank" class="social facebook">
            <i class="fab fa-facebook"></i> Facebook
        </a>
        <a href="" target="_blank" class="social twitter">
            <i class="fab fa-twitter"></i> Twitter
        </a>
        <a href="" target="_blank" class="social instagram">
            <i class="fab fa-instagram"></i> Instagram
        </a>
        <a href="" target="_blank" class="social linkedin">
            <i class="fab fa-linkedin"></i> LinkedIn
        </a>
    </div>
</div>

</section>

<?php include 'footer.php'; ?>

</body>
</html>