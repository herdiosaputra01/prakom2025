<?php
include('../koneksi.php');

$id = $_GET['id'];
$qry = mysqli_query($koneksi, "SELECT * FROM pasien WHERE pasienKlinik_ID = '$id'");
$row = mysqli_fetch_array($qry);

$nama    = $row["Nama_pasienKlinik"];
$tgl_lahir = $row["Tanggal_LahirPasien"];
$jk      = $row["Jenis_KelaminPasien"];
$alamat  = $row["Alamat_Pasien"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien - Klinik Mekar Sehat</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff; /* warna lembut konsisten */
        }
        .card-header{
            background:linear-gradient(90deg,#0d6efd 0%,#20c997 100%);
            color:#fff;
        }
        .btn-primary{
            background-color:#0d6efd;
            border:none;
        }
        .btn-primary:hover{
            background-color:#0b5ed7;
        }
    </style>
</head>

<body>

<?php include_once('../navbar.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0">
                        <i class="fa-solid fa-user-pen me-2"></i>Edit Data Pasien
                    </h3>
                </div>
                <div class="card-body">
                    <form method="post" action="proses_edit.php">
                        <input type="hidden" name="idedit" value="<?= $id ?>">

                        <!-- Nama Pasien -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nama"
                                   name="nama" value="<?= $nama ?>" placeholder="Nama Pasien" required>
                            <label for="nama">Nama Pasien</label>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control" id="tgl"
                                   name="tgl" value="<?= $tgl_lahir ?>" required>
                            <label for="tgl">Tanggal Lahir</label>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-floating mb-3">
                            <select name="jk" class="form-select" id="jk" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-Laki" <?= ($jk=="Laki-Laki") ? 'selected' : '' ?>>Laki-Laki</option>
                                <option value="Perempuan" <?= ($jk=="Perempuan") ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                            <label for="jk">Jenis Kelamin</label>
                        </div>

                        <!-- Alamat -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="alamat"
                                   name="alamat" value="<?= $alamat ?>" placeholder="Alamat" required>
                            <label for="alamat">Alamat</label>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
