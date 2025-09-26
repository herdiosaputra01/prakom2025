<nav class="navbar navbar-expand-lg shadow-sm"
     style="background: linear-gradient(90deg,#0d6efd 0%,#20c997 100%);">
  <div class="container-fluid px-4">
    <!-- Logo / Brand -->
    <a class="navbar-brand d-flex align-items-center fw-bold text-white" href="#">
      <span class="fs-4">Klinik Sehat</span>
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler text-white" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarKlinik"
            aria-controls="navbarKlinik" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarKlinik">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- Form Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white fw-semibold"
             href="#" id="formDropdown" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">
            Form Data
          </a>
          <ul class="dropdown-menu shadow">
            <li><a class="dropdown-item" href="/PRAKOM2025/pasien/index.php">Data Pasien</a></li>
            <li><a class="dropdown-item" href="/PRAKOM2025/dokter/index.php">Data Dokter</a></li>
            <li><a class="dropdown-item" href="/PRAKOM2025/poli/index.php">Data Poli</a></li>
            <li><a class="dropdown-item" href="/PRAKOM2025/berobat/index.php">Berobat</a></li>
          </ul>
        </li>

        <!-- Laporan Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white fw-semibold"
             href="#" id="laporanDropdown" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">
            Laporan
          </a>
          <ul class="dropdown-menu shadow">
            <li><a class="dropdown-item" href="#">List Pasien</a></li>
            <li><a class="dropdown-item" href="#">List Dokter</a></li>
            <li><a class="dropdown-item" href="/PRAKOM2025/listberobat/index.php">List Data Berobat</a></li>
          </ul>
        </li>

      </ul>

      <!-- Search Box -->
      <form class="d-flex">
        <input class="form-control me-2 rounded-pill" type="search" placeholder="Cari data…" aria-label="Search">
        <button class="btn btn-light rounded-pill px-3" type="submit">
          <i class="bi bi-search"></i> Search
        </button>
      </form>
    </div>
  </div>
</nav>