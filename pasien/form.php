<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pasien - Klinik Mekar Sehat</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff; /* sama seperti halaman data pasien */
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
        <div class="col-lg-6">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Tambah Data Pasien</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="proses_form.php">
                        <div class="form-floating mb-3">
                            <input name="nama" type="text" class="form-control" id="namaPasien" placeholder="Nama Pasien" required>
                            <label for="namaPasien">Nama Pasien</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input name="tgl" type="date" class="form-control" id="tglLahir" placeholder="Tanggal Lahir" required>
                            <label for="tglLahir">Tanggal Lahir</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select name="jk" class="form-select" id="jenisKelamin" required>
                                <option value="" selected disabled>Pilih Jenis Kelamin</option>
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            <label for="jenisKelamin">Jenis Kelamin</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input name="alamat" type="text" class="form-control" id="alamatPasien" placeholder="Alamat" required>
                            <label for="alamatPasien">Alamat</label>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa-solid fa-plus me-1"></i> Tambah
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
