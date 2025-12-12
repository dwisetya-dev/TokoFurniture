<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start(); 
    }
?>
<header class="header">
   <div class="header-2" id="header">
      <div class="flex">
         <a href="home.php" class="logo">Furniture</a>

         <nav class="navbar">
            <a class="home" href="home.php">home</a>
            <a class="about" href="about.php">about</a>
            <a class="shop" href="shop.php">shop</a>
            <a class="contact" href="contact.php">contact</a>
            <!-- <a class="orders" href="orders.php">orders</a> -->
         </nav>

         <div class="sisikanan">
         <div class="icons">
            <a id="menu-btn" href="cart.php" class="fas fa-shopping-cart"></a>
            <div id="user-btn" class="fas fa-user"></div>
         </div>
         <p><a href="loginuser.php">login</a> | <a href="register.php">registerasi</a> | <a href="logoutuser.php">logout</a> </p>
         </div>

      </div>
   </div>
</header>