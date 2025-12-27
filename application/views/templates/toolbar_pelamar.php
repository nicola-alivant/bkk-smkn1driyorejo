<?php 

if ($this->session->id_pelamar == null) {  
    header("location:".base_url('pelamar/login'));
}

?>

<body class="d-flex h-100" style="background-color: #F8F8F8;" onload="setup()">

  <div class="d-flex w-100 h-100 mx-auto flex-column">
    <header class="mb-5 ps-3 pe-3 pt-2 pb-2">
      <nav class="navbar nav-masthead navbar-expand-lg navbar-light" style="background-color: #f8f8f8;width: 100%;">
        <div class="container-fluid">
        <a class="navbar-brand" href="<?= base_url('pelamar') ?>">BKK SMKN 1 Driyorejo</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
              <a class="nav-link ms-3" href="<?= base_url('pelamar') ?>">Home</a>
              <a class="nav-link" href="<?= base_url('pelamar/profil') ?>">Profil</a>
              <a class="nav-link" href="<?= base_url('pelamar/riwayat') ?>">Riwayat</a>
              <a class="nav-link" href="<?= base_url('pelamar/dashboard/logout') ?>">Logout</a>
            </div>
          </div>
        </div>
      </nav>
    </header>