<?php
include '../koneksi.php';
session_start();

if(isset($_POST['submit'])){
   $email = mysqli_real_escape_string($con, $_POST['email']);
   $pass = mysqli_real_escape_string($con, md5($_POST['password']));

   $select_users = mysqli_query($con, "SELECT * FROM `akun_users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $row = mysqli_fetch_assoc($select_users);
      $_SESSION['user_name'] = $row['nama'];
      $_SESSION['user_email'] = $row['email'];
      $_SESSION['user_id'] = $row['id'];
      header('location:home.php');
   }else{
      $message[] = 'Email atau password salah!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

   <!-- Custom Styles -->
   <style>
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
      }
      body {
         display: flex;
         justify-content: center;
         align-items: center;
         height: 100vh;
         background-color: #333;
         font-family: "Poppins", sans-serif;
      }
      h2 {
         text-align: center;
         font-size: 1.8rem;
         font-weight: bold;
         color: #ffae00;
         font-family: "Courgette", cursive;
      }
      .form-container {
         max-width: 400px;
         width: 100%;
         padding: 30px;
         background-color: #fff;
         border-radius: 8px;
         box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }
      .form-container h3 {
         text-align: center;
         font-size: 24px;
         font-weight: bold;
         color: #2C2D32;
         margin-bottom: 20px;
      }
      .form-container .box {
         width: 100%;
         padding: 12px;
         margin-bottom: 15px;
         border: 1px solid #ddd;
         border-radius: 4px;
         background-color: #f8f8f8;
         font-size: 16px;
         color: #2C2D32;
      }
      .form-container .box:focus {
         outline: none;
         border-color: #00b1f2;
         background-color: #ffffff;
      }
      .form-container .btn {
         width: 100%;
         padding: 14px;
         background-color: #00b1f2;
         color: #fff;
         border: none;
         border-radius: 4px;
         font-size: 18px;
         cursor: pointer;
         transition: background-color 0.3s ease;
      }
      .form-container .btn:hover {
         background-color: #007b9f;
      }
      .form-container p {
         text-align: center;
         margin-top: 20px;
         font-size: 14px;
         color: #2C2D32;
      }
      .form-container p a {
         color: #00b1f2;
         text-decoration: none;
         font-weight: bold;
      }
      .form-container p a:hover {
         text-decoration: underline;
      }
      .message {
         width: 400px;
         position: absolute;
         margin-bottom: 15px;
         padding: 20px;
         top: 20px;
         background-color: #fff;
         color: #842029;
         border: 1px solid #f5c2c7;
         border-radius: 4px;
         display: flex;
         align-items:top !important;
         justify-content: space-between;
      }
      .message span {
         font-size: 14px;
      }
      .message i {
         cursor: pointer;
         font-size: 18px;
         color: #842029;
      }
   </style>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<div class="container">
   <h2>Furniture</h2>
   <div class="form-container">
      <form action="" method="post">
         <h3>Login Pengguna</h3>
         <input type="email" name="email" placeholder="E-mail" required class="box">
         <input type="password" name="password" placeholder="Password" required class="box">
         <input type="submit" name="submit" value="Masuk" class="btn">
         <p>Belum memiliki akun? <a href="register.php">Daftar sekarang</a></p>
      </form>
   </div>
</div>

</body>
</html>