<?php
include('../koneksi.php');

$id  = $_GET['id'];
$qry = mysqli_query($koneksi,"SELECT * FROM poli WHERE Poli_ID = '$id'");
$row = mysqli_fetch_array($qry);
$nama = $row["Nama_Poli"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Poli - Klinik Mekar Sehat</title>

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

<div class="container">
    <div class="row mt-5">
        <div class="col-10 m-auto">
            <div class="card rounded-3">
                <div class="card-header text-center">
                    <h3 class="mb-0"><i class="fa-solid fa-hospital-user me-2"></i>Edit Data Poli</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="proses_edit.php">
                        <input type="hidden" name="idedit" value="<?= $id ?>">
                        <div class="form-floating mb-3">
                            <input
                                name="nama"
                                type="text"
                                class="form-control"
                                id="namaPoli"
                                placeholder="Nama Poli"
                                value="<?= htmlspecialchars($nama) ?>"
                                required>
                            <label for="namaPoli">Nama Poli</label>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary" type="submit">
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
