<?php
    require "session.php";
    require "../koneksi.php";

    $querykategori = mysqli_query($con, "SELECT * FROM kategori");
    $jumlahkategori = mysqli_num_rows($querykategori);

   
    
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kategori</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            rel="stylesheet">
    </head>
    <style>
        .no-decoration {
            text-decoration: none;
        }
    </style>
    <body>
        <?php require "navbar.php";?>
        <div class="container mt-5">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <a href="../AdminPanel" class="no-decoration text-muted">
                            <i class="fas fa-home"></i>
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-align-justify"></i>
                        Kategori
                    </li>
                </ol>
            </nav>
            <div class="my-5 col-12 col-md-6">
                <h3>Tambah Kategori</h3>
                <form action="" method="post">
                    <div class="">
                        <label for="kategori">Kategori</label>
                        <input
                            type="text"
                            id="kategori"
                            name="kategori"
                            placeholder="Input kategori"
                            class="form-control">
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary" type="sumbit" name="simpan_kategori">Simpan</button>
                    </div>
                </form>
                    <?php
                        if(isset($_POST['simpan_kategori'])){
                            $kategori = htmlspecialchars($_POST['kategori']);

                            $querynama = mysqli_query($con,"SELECT * FROM kategori WHERE nama = '$kategori'");
                            $jumlahkategorisimpan = mysqli_num_rows($querynama);

                            if($jumlahkategorisimpan>0){
                                ?>
                                    <div class="alert alert-warning mt-3" role="alert">
                                        nama diinput sudah ada
                                    </div>
                                <?php
                            }else{
                                $querysimpan = mysqli_query($con, "INSERT INTO kategori (nama) VALUES('$kategori')");

                                if($querysimpan){
                                    ?>
                                    <div class="alert alert-primary mt-3" role="alert">
                                    Data berhasil tersimpan
                                    </div>
                                    <meta http-equiv="refresh" content="2; url= kategori.php">
                                    <?php
                                }else{
                                    echo mysqli_error($con);
                                }
                            }

                        }
                    ?>
                <!-- <div class="alert alert-primary mt-3" role="alert">
                    A simple primary alert—check it out!
                </div> -->
            </div>
            <div class="mt-3">
                <h2>List Kategori</h2>
                <div class="table-responsive mt-5">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $number = 1;


                            if ($jumlahkategori == 0) {
                            ?>
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data</td>
                            </tr>
                        <?php
                        } else {
    
                         while ($data = mysqli_fetch_array($querykategori)) {
                        ?>
                            <tr>
                                <td><?php echo $number; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td>
                                    <a href="kategori-detail.php?yoi=<?php echo$data['id']?>" class="btn btn-info"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                            <?php
                        $number++;
                                }
                                    }
                                    ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>