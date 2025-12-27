<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>BKK SMKN 1 Driyorejo</title>

  <!-- Icon -->
  <link href="<?= base_url() ?>assets/img/logo_smk_1_driyorejo.png" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url() ?>assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Bootstrap core CSS -->
  <link href="<?= base_url() ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <!-- Template Home CSS File -->
  <link href="<?= base_url() ?>assets/css/home.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top" style="visibility: hidden;">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <nav id="navbar" class="navbar">
        <ul>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero d-flex align-items-center">

    <div class="container">
      <div class="row">
        <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200" style="margin-top: auto;">
          <center>
            <img src="<?= base_url() ?>assets/img/logo_smk_1_driyorejo.png" class="img-fluid rounded-circle">
          </center>
        </div>
        <div class="col-lg-6 d-flex flex-column justify-content-center">
          <h1 data-aos="fade-up" class="text-primary">BKK SMKN 1 Driyorejo</h1>
          <h2 data-aos="fade-up" data-aos-delay="400">Bangun karirmu Dengan Mudah</h2>
          <div data-aos="fade-up" data-aos-delay="600">
            <div class="text-center text-lg-start mt-3">

              <div class="row">
                <div class="col-md-6 mb-3">
                  <a href="<?= base_url('pelamar/login') ?>" class="btn btn-primary btn-lg w-100 scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                    <span>Cari Pekerjaan</span>
                  </a>
                </div>

                <div class="col-md-6 mb-3">
                  <a href="<?= base_url('perekrut/login') ?>" class="btn btn-outline-primary btn-lg w-100 scrollto d-inline-flex align-items-center justify-content-center align-self-center ms-2 me-2">
                    <span>Unggah Pekerjaan</span>
                  </a>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!-- End Hero -->

  <!-- ======= Counts Section ======= -->
  <section id="counts" class="counts">
    <div class="container" data-aos="fade-up">

      <div class="row gy-4 mb-5">

        <div class="col-lg-4 col-md-6">
          <div class="count-box">
            <i class="bi bi-building" style="color: #15be56;"></i>
            <div class="text-primary">
              <span data-purecounter-start="0" data-purecounter-end="<?= $jml_mitra; ?>" data-purecounter-duration="1" class="purecounter text-primary"></span>
              <p>Mitra Kerja</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="count-box">
            <i class="bi bi-people" style="color: #bb0852;"></i>
            <div class="text-primary">
              <span data-purecounter-start="0" data-purecounter-end="<?= $jml_alumni; ?>" data-purecounter-duration="1" class="purecounter text-primary"></span>
              <p>Alumni terdaftar</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="count-box">
            <i class="bi bi-journal-richtext" style="color: #ee6c20;"></i>
            <div class="text-primary">
              <span data-purecounter-start="0" data-purecounter-end="<?= $jml_pekerjaan; ?>" data-purecounter-duration="1" class="purecounter text-primary"></span>
              <p>Lowongan Kerja</p>
            </div>
          </div>
        </div>

      </div>

    </div>

  </section><!-- End Counts Section -->

  <!-- ======= Testimonials Section ======= -->
  <section id="testimonials" class="testimonials mb-4">

    <div class="container" data-aos="fade-up">

      <header class="section-header">
        <p>Mitra Kami</p>
      </header>

      <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="200">
        <div class="swiper-wrapper">

          <?php
          if ($mitra == null) : ?>
            <div class="col-lg-12">
              <center>
                <p>Tidak ada mitra yang terdaftar</p>
              </center>
            </div>
            <?php
          else :
            foreach ($mitra as $row) : ?>
              <div class="swiper-slide">
                <div class="testimonial-item">
                  <div class="profile mt-auto">
                    <img src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" class="testimonial-img" alt="">
                    <h3><?= $row->perusahaan; ?></h3>
                    <h4><?= $row->bidang; ?></h4>
                  </div>
                </div>
              </div><!-- End testimonial item -->
          <?php endforeach;
          endif; ?>

        </div>
        <div class="swiper-pagination"></div>
      </div>

    </div>

  </section>
  <!-- End Testimonials Section -->

  <!-- ======= Recent Blog Posts Section ======= -->
  <section id="recent-blog-posts" class="recent-blog-posts" style="margin-top: 50px;">

    <div class="container" data-aos="fade-up">

      <header class="section-header">
        <p>Alumni Terdaftar</p>
      </header>

      <div class="row">

        <?php
        if ($alumni == null) : ?>
          <div class="col-lg-12">
            <center>
              <p>Tidak ada Alumni</p>
            </center>
          </div>
          <?php
        else :
          foreach ($alumni as $row) : ?>
            <div class="col-lg-3">
              <div class="post-box">
                <center>
                  <div class="post-img"><img src="<?= base_url() ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->foto; ?>" class="img-fluid rounded-circle" alt=""></div>
                </center>
                <h3 class="post-title text-primary mb-2" style="color: #0d6efd !important;"><?= $row->nama; ?></h3>
                <span class="post-date text-dark"><?= $row->pekerjaan; ?></span>
                <i class="readmore mt-auto text-secondary"><span>Tahun lulus : <?= $row->thn_lulus; ?></span></i>
              </div>
            </div>

        <?php
          endforeach;
        endif;
        ?>

        <center class="mt-5">
          <a href="<?= base_url('daftar_alumni') ?>">Lihat Daftar Alumni</a>
        </center>

      </div>

    </div>

  </section>
  <!-- End Recent Blog Posts Section -->

  <!-- ======= Recent Blog Posts Section ======= -->
  <section id="recent-blog-posts" class="recent-blog-posts" style="margin-top: 50px; margin-bottom: 80px;">

    <div class="container" data-aos="fade-up">

      <header class="section-header">
        <p>Lowongan Di Posting Bulan Ini</p>
      </header>

      <div class="row">

        <?php
        if ($pekerjaan == null) : ?>
          <div class="col-lg-12">
            <center>
              <p>Tidak ada lowongan bulan ini</p>
            </center>
          </div>
          <?php
        else :
          foreach ($pekerjaan as $row) : ?>
            <div class="col-lg-3">
              <a href="<?= base_url('daftar_pekerjaan/detail/' . $row->id_pekerjaan) ?>" style="text-decoration: none; color: #000000;">
                <div class="post-box">
                  <center>
                    <div class="post-img"><img src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" class="img-fluid rounded-circle" alt="" style="height: 120px; width: 120px"></div>
                  </center>
                  <span class="post-date"><?= date("jS F Y", strtotime($row->tgl_unggah)); ?></span>
                  <h3 class="post-title"><?= $row->nama_pekerjaan; ?></h3>
                  <p class="readmore mt-auto"><span><?= $row->perusahaan; ?></span></p>
                </div>
              </a>
            </div>

        <?php
          endforeach;
        endif;
        ?>

        <center class="mt-5">
          <a href="<?= base_url('daftar_pekerjaan') ?>">Lihat Daftar Pekerjaan</a>
        </center>

      </div>

    </div>

  </section>
  <!-- End Recent Blog Posts Section -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="footer-top">
      <div class="container">

        <div class="row gy-4">
          <div class="col-lg-5 col-md-12 footer-info text-center text-md-start">
            <a href="http://www.smknegeri1driyorejo.sch.id/" class="logo text-center">
              <span>SMKN 1 Driyorejo</span>
            </a><br><br>
            <p>Jl. Mirah Delima Kota Baru Driyorejo (KBD)<br>Driyorejo, Gresik, Jawa Timur</p>
            <strong>Telpon:</strong> 031-7580088<br>
            <strong>Email:</strong> smknegeri1driyorejo@yahoo.co.id<br>
          </div>

          <div class="col-lg-5 col-md-12 footer-links text-center text-md-start">
            <h4>Web Terkait</h4>
            <a href="http://www.smknegeri1driyorejo.sch.id/">> Web Resmi SMKN 1 Driyorejo</a><br>
            <a href="https://disnakertrans.jatimprov.go.id/">> Disnakertrans Provinsi Jawa Timur</a><br>
            <a href="https://disnaker.gresikkab.go.id/">> Disnaker Kabupaten Gresik</a><br>
          </div>

          <div class="col-lg-2 col-md-12 footer-contact text-center text-md-start">
            <h4>Media Sosial</h4>
            <a class="btn btn-outline-primary me-2" href=""><i class="bi bi-instagram"></i></a>
            <a class="btn btn-outline-primary me-2" href=""><i class="bi bi-facebook"></i></a>
            <a class="btn btn-outline-primary me-2" href=""><i class="bi bi-youtube"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container">
      <div class="copyright">
        Copyright © 2022 <strong><a href="https://alco-845.github.io/">Nicola Yanni Alivant</a></strong>
      </div>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?= base_url() ?>assets/vendor/purecounter/purecounter.js"></script>
  <script src="<?= base_url() ?>assets/vendor/aos/aos.js"></script>
  <script src="<?= base_url() ?>assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Bootstrap core JS -->
  <script src="<?= base_url() ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Template Home JS File -->
  <script src="<?= base_url() ?>assets/js/home.js"></script>

</body>

</html>