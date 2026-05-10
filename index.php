<?php 
$host  = "localhost";
$user  = "root"; 
$pass  = "";
$db    = "db_cafe";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Tidak bisa terkoneksi ke database");
}

/* ================= VARIABEL ================= */

$id_barang   = "";
$nama_barang = "";
$jumlah      = "";
$harga       = "";
$kategori    = "";

$sukses = "";
$error  = "";

/* ================= EDIT ================= */

if(isset($_GET['edit'])){

    $id_edit = $_GET['edit'];

    $sql_edit = "SELECT * FROM barang WHERE id_barang='$id_edit'";
    $q_edit   = mysqli_query($koneksi, $sql_edit);

    if(mysqli_num_rows($q_edit) > 0){

        $data = mysqli_fetch_assoc($q_edit);

        $id_barang   = $data['id_barang'];
        $nama_barang = $data['nama_barang'];
        $jumlah      = $data['jumlah'];
        $harga       = $data['harga'];
        $kategori    = $data['kategori'];
    }
}

/* ================= SIMPAN & UPDATE ================= */

if(isset($_POST['simpan'])){

    $id_barang   = isset($_POST['id_barang']) ? $_POST['id_barang'] : "";
    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $harga       = $_POST['harga'];
    $kategori    = $_POST['kategori'];

    if($nama_barang && $jumlah && $harga && $kategori){

        /* ================= UPDATE ================= */

        if($id_barang != ""){

            $sql_update = "UPDATE barang SET
                            nama_barang='$nama_barang',
                            kategori='$kategori',
                            jumlah='$jumlah',
                            harga='$harga'
                            WHERE id_barang='$id_barang'";

            $q_update = mysqli_query($koneksi, $sql_update);

            if($q_update){

                $sukses = "Berhasil update data";

                // kosongkan form
                $id_barang   = "";
                $nama_barang = "";
                $jumlah      = "";
                $harga       = "";
                $kategori    = "";

            }else{

                $error = "Gagal update data : " . mysqli_error($koneksi);
            }

        }else{

            /* ================= INSERT ================= */

            $sql_insert = "INSERT INTO barang
                            (nama_barang, kategori, jumlah, harga)
                            VALUES
                            ('$nama_barang','$kategori','$jumlah','$harga')";

            $q_insert = mysqli_query($koneksi, $sql_insert);

            if($q_insert){

                $sukses = "Berhasil menambahkan data";

                // kosongkan form
                $nama_barang = "";
                $jumlah      = "";
                $harga       = "";
                $kategori    = "";

            }else{

                $error = "Gagal menambahkan data : " . mysqli_error($koneksi);
            }
        }

    }else{

        $error = "Silahkan isi semua data";
    }
}

/* ================= HAPUS ================= */

if(isset($_GET['hapus'])){

    $id_hapus = $_GET['hapus'];

    $sql_hapus = "DELETE FROM barang WHERE id_barang='$id_hapus'";
    $q_hapus   = mysqli_query($koneksi, $sql_hapus);

    if($q_hapus){

        $sukses = "Berhasil hapus data";

    }else{

        $error = "Gagal hapus data";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <!-- ICON -->
   <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">

   <!-- BOOTSTRAP -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- CSS -->
   <link rel="stylesheet" href="style.css">

   <title>App Toko - Koki</title>
</head>
<body>

<!-- ================= HEADER ================= -->

<header class="header">

   <nav class="nav container">

      <div class="nav__data">

         <a href="#" class="nav__logo">
            <i class="ri-cup-line"></i> planet.Cafe
         </a>

         <div class="nav__toggle" id="nav-toggle">
            <i class="ri-menu-line nav__burger"></i>
            <i class="ri-close-line nav__close"></i>
         </div>

      </div>

      <div class="nav__menu" id="nav-menu">

         <ul class="nav__list">

            <li><a href="#" class="nav__link">Home</a></li>

            <li><a href="#form-barang" class="nav__link">Tambah Barang</a></li>

            <li><a href="#table-barang" class="nav__link">Daftar Barang</a></li>

            <li class="nav__link">Koki Mode</li>

            <li><a href="#" class="nav__link">Logout</a></li>

         </ul>

      </div>

   </nav>

</header>

<!-- ================= MAIN ================= -->

<main style="margin-top: 100px;">

   <!-- FORM -->
   <div class="py-5 text-center" id="form-barang">

      <div class="container">

         <h2>Tambah Barang</h2>
         <p>Pastikan Barang yang dimasukan sudah benar</p>

         <!-- ALERT -->

         <?php if($error){ ?>
            <div class="alert alert-danger col-md-9 mx-auto">
               <?php echo $error; ?>
            </div>
         <?php } ?>

         <?php if($sukses){ ?>
            <div class="alert alert-success col-md-9 mx-auto">
               <?php echo $sukses; ?>
            </div>
         <?php } ?>

         <!-- FORM -->

         <form action="" method="post" class="row g-2 justify-content-center">

            <!-- hidden id -->
            <input type="hidden" name="id_barang" value="<?php echo $id_barang ?>">

            <div class="col-md-3">

               <input 
                  type="text" 
                  class="form-control" 
                  placeholder="Nama Barang"
                  name="nama_barang"
                  value="<?php echo $nama_barang ?>"
               >

            </div>

            <div class="col-md-3">

               <input 
                  type="text" 
                  class="form-control" 
                  placeholder="Kategori"
                  name="kategori"
                  value="<?php echo $kategori ?>"
               >

            </div>

            <div class="col-md-3">

               <input 
                  type="number" 
                  class="form-control" 
                  placeholder="Jumlah"
                  name="jumlah"
                  value="<?php echo $jumlah ?>"
               >

            </div>

            <div class="col-md-3">

               <input 
                  type="number" 
                  class="form-control" 
                  placeholder="Harga"
                  name="harga"
                  value="<?php echo $harga ?>"
               >

            </div>

            <!-- BUTTON -->

            <div class="col-md-9 d-flex gap-2 mt-2">

               <button type="submit" name="simpan" class="btn btn-primary w-100">

                  <?php 
                  if($id_barang != ""){
                     echo "Update";
                  }else{
                     echo "Simpan";
                  }
                  ?>

               </button>

               <a href="index.php" class="btn btn-secondary w-100">
                  Batal
               </a>

            </div>

         </form>

      </div>

   </div>

   <!-- TABLE -->

   <div class="py-5 text-center" id="table-barang">

      <div class="container">

         <h2>Daftar Barang</h2>
         <p>Berikut adalah data barang yang telah ditambahkan</p>

         <section class="table__body">

            <table class="table">

               <thead>

                  <tr>
                     <th>ID</th>
                     <th>Nama Barang</th>
                     <th>Kategori</th>
                     <th>Tanggal Input</th>
                     <th>Jumlah</th>
                     <th>Harga</th>
                     <th>Aksi</th>
                  </tr>

               </thead>

               <tbody>

                  <?php

                  $sql2 = "SELECT * FROM barang ORDER BY id_barang DESC";
                  $result2 = mysqli_query($koneksi, $sql2);

                  if(mysqli_num_rows($result2) > 0){

                     while($row = mysqli_fetch_assoc($result2)){

                  ?>

                  <tr>

                     <td><?php echo $row['id_barang'] ?></td>

                     <td><?php echo $row['nama_barang'] ?></td>

                     <td><?php echo $row['kategori'] ?></td>

                     <td><?php echo $row['tanggal'] ?></td>

                     <td><?php echo $row['jumlah'] ?></td>

                     <td>
                        Rp <?php echo number_format($row['harga'],0,',','.') ?>
                     </td>

                     <td>

                        <a 
                           href="?edit=<?php echo $row['id_barang'] ?>" 
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <a 
                           href="?hapus=<?php echo $row['id_barang'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin hapus data ini?')">
                           Hapus
                        </a>

                     </td>

                  </tr>

                  <?php
                     }

                  }else{
                  ?>

                  <tr>
                     <td colspan="7" class="text-center">
                        Belum ada data barang
                     </td>
                  </tr>

                  <?php } ?>

               </tbody>

            </table>

         </section>

      </div>

   </div>

</main>

<script src="main.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>