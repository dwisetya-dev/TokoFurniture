<?php
    require "session.php";
    require "../koneksi.php";
    $id = $_GET['yoi'];
    

    $query = mysqli_query($con, "SELECT * FROM kategori WHERE id='$id'");
    $data = mysqli_fetch_array($query);
    
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori</title>
    <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            rel="stylesheet">
</head>

<body>
    <?php require "navbar.php"?>
    <div class="container">
    <h2>Detail Kategori</h2>
    <div class="col-12 col-md-6" >
    <form action="" method="post">
        <div>
        <label for="kategori">Kategori</label>
        <input type="text"name="kategori" id="kategori" class="form-control" value="<?php echo $data['nama'];?>">
        </div>
        <div class="mt-3 d-flex justify-content-between">
            <button type="submit" class="btn btn-primary" name="editbtn">Edit</button>
            <button type="submit" class="btn btn-danger" name="hapusbtn">Hapus</button>
        </div>
    </form>
    <?php
        if(isset($_POST['editbtn'])){
            $kategori = htmlspecialchars($_POST['kategori']);

            if($data['nama']==$kategori){
                ?>
                    <meta http-equiv="refresh" content="0; url= kategori.php">
                <?php
            }else{
                $query = mysqli_query($con, "SELECT * FROM kategori WHERE nama='$kategori'");
                $jumlahdata = mysqli_num_rows($query);
                if($jumlahdata>0){
                    ?>
                        <div class="alert alert-warning mt-3" role="alert">
                            nama diinput sudah ada
                        </div>
                    <?php
                }else{
                    $querysimpan = mysqli_query($con, "UPDATE kategori SET nama='$kategori' WHERE id='$id'");

                    if($querysimpan){
                        ?>
                        <div class="alert alert-primary mt-3" role="alert">
                        Data berhasil Terupdate
                        </div>
                        <meta http-equiv="refresh" content="2; url= kategori.php">
                        <?php
                    }else{
                        echo mysqli_error($con);
                    }
                }
            }
        }
        if(isset($_POST['hapusbtn'])){
            $queryhapus = mysqli_query($con, "DELETE FROM kategori WHERE id= '$id'");
            
            if($queryhapus){
                ?>
            <div class="alert alert-primary mt-3" role="alert">
                        Data berhasil dihapus
                        </div>
                        <meta http-equiv="refresh" content="2; url= kategori.php">
            <?php
            }else{
                echo mysqli_error($con);
            }

        }
    ?>
    </div>
    </div>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>