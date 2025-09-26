<?php
include('../koneksi.php');

$id   = $_GET['id'];
$qry  = mysqli_query($koneksi,"SELECT * FROM dokter WHERE Dokter_ID = '$id'");
$row  = mysqli_fetch_array($qry);

$nama = $row["Nama_Dokter"];
$poli = $row["Poli_ID"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dokter - Klinik Mekar Sehat</title>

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
                        <i class="fa-solid fa-user-doctor me-2"></i>Edit Data Dokter
                    </h3>
                </div>
                <div class="card-body">
                    <form method="post" action="proses_edit.php">
                        <input type="hidden" name="idedit" value="<?= $id ?>">

                        <!-- Nama Dokter -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nama"
                                   name="nama" value="<?= $nama ?>" placeholder="Nama Dokter" required>
                            <label for="nama">Nama Dokter</label>
                        </div>

                        <!-- Pilih Poli -->
                        <div class="form-floating mb-3">
                            <select class="form-select" id="poli" name="poli" required>
                                <option value="">Pilih Poli</option>
                                <?php
                                $qP = mysqli_query($koneksi,"SELECT * FROM poli");
                                while($p = mysqli_fetch_array($qP)){
                                    $selected = ($poli == $p['Poli_ID']) ? 'selected' : '';
                                    echo "<option value='{$p['Poli_ID']}' $selected>{$p['Nama_Poli']}</option>";
                                }
                                ?>
                            </select>
                            <label for="poli">Nama Poli</label>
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
