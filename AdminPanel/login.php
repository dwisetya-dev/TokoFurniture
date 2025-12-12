<?php
    session_start();
    require "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="width: 400px;">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">Login Admin</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" name="loginkan" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="mt-3 text-center">
                <!-- Area untuk pesan error atau informasi lainnya -->
                <?php
                    if (isset($_POST['loginkan'])) {
                        $username = htmlspecialchars($_POST['username']);
                        $password = htmlspecialchars($_POST['password']);
                        
                        $query = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
                        $countdata = mysqli_num_rows($query);
                        $data = mysqli_fetch_array($query);

                        if ($countdata > 0) {
                            if(password_verify($password,$data['password'])){
                                $_SESSION['username'] = $data['username'];
                                $_SESSION['login'] = True;
                                header('location:index.php');
                            }
                            else{
                                echo "<p class='text-danger'>Password salah.</p>";
                            }
                        } else {
                            echo "<p class='text-danger'>Username salah.</p>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Link Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
