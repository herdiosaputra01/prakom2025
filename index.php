<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Mekar Sehat - Dashboard</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff; /* warna lembut sama seperti halaman data pasien */
        }
        .card-header{
            background:linear-gradient(90deg,#0d6efd 0%,#20c997 100%);
            color:#fff;
        }
        .welcome-icon{
            font-size:4rem;
            color:#0d6efd;
        }
    </style>
</head>
<body>

<?php include_once('navbar.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0"><i class="fa-solid fa-house-medical me-2"></i>KLINIK MEKAR SEHAT</h3>
                </div>
                <div class="card-body text-center">
                    <i class="fa-solid fa-user-nurse welcome-icon mb-3"></i>
                    <h4 class="mb-3">Selamat Datang</h4>
                    <p class="text-muted">
                        Aplikasi Mekar Sehat membantu pengelolaan data pasien, poli, dan layanan klinik secara mudah dan terstruktur.
                    </p>
                    <a href="pasien/index.php" class="btn btn-primary mt-3">
                        <i class="fa-solid fa-user-injured me-1"></i> Lihat Data Pasien
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
