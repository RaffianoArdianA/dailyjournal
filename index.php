<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.webp" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
            </li>  
            <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
            </li>  
            <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
        </ul>
        <!-- theme switcher begin -->
        <div class="d-flex ms-lg-3 mb-2 mb-lg-0">
            <button type="button" id="btnDark" class="btn btn-dark" title="Dark" aria-label="Dark">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button type="button" id="btnLight" class="btn btn-danger" title="Light" aria-label="Light">
                <i class="bi bi-brightness-high"></i>
            </button>
        </div>
        <!-- theme switcher end -->
        </div>
    </div>
    </nav>
    <!-- nav end -->
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="img/banner.webp" class="img-fluid" width="300" />
                <div>
                    <h1 class="fw-bold display-4">Create Memories, Save Memories, Everyday</h1>
                    <h4 class="lead display-6">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</h4>
                    <span id="tanggal"></span>
                    <span id="jam"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->
    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql); 

            while($row = $hasil->fetch_assoc()){ 
    
            ?>
            <!-- col begin -->
            <div class="col">
                <div class="card h-100">
                    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
                    <div class="card-body">
                    <h5 class="card-title"><?= $row['judul']?></h5>
                    <p class="card-text">
                        <?= $row['isi']?>
                    </p>
                    </div>
                    <div class="card-footer">
                    <small class="text-body-secondary"
                        ><?= $row['tanggal']?></small
                    >
                    </div>
                </div>
            </div> 
            <!-- col end --> 
            <?php
            }
            ?>
            </div>
        </div>
    </section>
    <!-- article end -->
    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                <img src="img/img1.avif" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="img/img2.avif" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="img/img3.avif" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="img/img4.avif" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="img/img5.avif" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            </div>
            </div>
        </div>
    </section>
    <!-- gallery end -->
    <!-- schedule start -->
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>
            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
            <div class="col">
                <div class="card h-100 border-primary">
                <div class="card-header bg-primary text-white schedule-header">Senin</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">09.00 – 10.50</p>
                    <p class="mb-1">Basis Data</p>
                    <p class="mb-1">Ruang H.3.4</p>
                    <hr />
                    <p class="mb-2 fw-semibold">13.00 – 15.00</p>
                    <p class="mb-1">Dasar Pemrograman</p>
                    <p class="mb-1">Ruang H.3.1</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-success">
                <div class="card-header bg-success text-white">Selasa</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">08.00 – 09.30</p>
                    <p class="mb-1">Pemrograman Berbasis Web</p>
                    <p class="mb-1">Ruang D.2.2</p>
                    <hr />
                    <p class="mb-2 fw-semibold">14.00 – 16.00</p>
                    <p class="mb-1">Basis Data</p>
                    <p class="mb-1">Ruang D.3.M</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-danger">
                <div class="card-header bg-danger text-white">Rabu</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">10.00 – 12.00</p>
                    <p class="mb-1">Pemrograman Berbasis Objek</p>
                    <p class="mb-1">Ruang D.2.2</p>
                    <hr />
                    <p class="mb-2 fw-semibold">13.30 – 15.00</p>
                    <p class="mb-1">Pemrograman Sisi Server</p>
                    <p class="mb-1">Ruang D.2.2</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-warning">
                <div class="card-header bg-warning text-dark">Kamis</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">08.00 – 10.00</p>
                    <p class="mb-1">Pengantar Teknologi Informasi</p>
                    <p class="mb-1">Ruang D.3.N</p>
                    <hr />
                    <p class="mb-2 fw-semibold">11.00 – 13.00</p>
                    <p class="mb-1">Kerja Praktek Koordinator DOSCOM</p>
                    <p class="mb-1">Ruang D.1</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-info">
                <div class="card-header bg-info text-dark">Jumat</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">09.00 – 11.00</p>
                    <p class="mb-1">Data Mining</p>
                    <p class="mb-1">Ruang D.2.3</p>
                    <hr />
                    <p class="mb-2 fw-semibold">13.00 – 15.00</p>
                    <p class="mb-1">Information Retrieval</p>
                    <p class="mb-1">Ruang D.2.4</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-secondary">
                <div class="card-header bg-secondary text-white">Sabtu</div>
                <div class="card-body">
                    <p class="mb-2 fw-semibold">08.00 – 10.00</p>
                    <p class="mb-1">Bimbingan Karier</p>
                    <p class="mb-1">Online</p>
                    <hr />
                    <p class="mb-2 fw-semibold">10.30 – 12.00</p>
                    <p class="mb-1">Bimbingan Skripsi</p>
                    <p class="mb-1">Online</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-dark">
                <div class="card-header bg-dark text-white">Minggu</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <p class="mb-0 text-muted fst-italic">Tidak Ada Jadwal</p>
                </div>
                </div>
            </div>
            </div>
        </div>
    </section>
    <!-- schedule end -->
    <!-- profile begin -->
    <section id="profile" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3 text-center">Profil Mahasiswa</h1>
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-5">
                <div class="col-6 col-md-3">
                    <div class="ratio ratio-1x1 rounded-circle overflow-hidden">
                        <img src="img/profile.jpg" alt="Foto Profil" class="object-fit-cover w-100 h-100" />
                    </div>
                </div>
                <div class="ms-md-4">
                    <h2 class="fw-bold mb-3 text-center text-md-start">Raffiano Ardian Ariwibowo</h2>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle text-start mb-0 w-auto">
                            <tbody class="bg-transparent">
                                <tr>
                                    <th scope="row" class="w-25 bg-transparent pe-4">NIM</th>
                                    <td class="bg-transparent ps-4">: A11.2025.16275</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-transparent pe-4">Program Studi</th>
                                    <td class="bg-transparent ps-4">: Teknik Informatika</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-transparent pe-4">Email</th>
                                    <td class="bg-transparent ps-4">: 111202516275@dinus.ac.id</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-transparent pe-4">Telepon</th>
                                    <td class="bg-transparent ps-4">: +62 81228325166</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-transparent pe-4">Alamat</th>
                                    <td class="bg-transparent ps-4">: Jl. Sri Rejeki 3 No. 23, Semarang</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- profile end -->
    <!-- footer begin -->
    <footer class="text-center p-5" p-5>
        <div>
            <a href="#"><i class="bi bi-instagram h2 p-2 text-body"></i></a>
            <a href="#"><i class="bi bi-twitter h2 p-2 text-body"></i></a>
            <a href="#"><i class="bi bi-whatsapp h2 p-2 text-body"></i></a>
        </div>
        <div>
            Raffiano Ardian Ariwibowo &copy; 2026
        </div>
    </footer>
    <!-- footer end -->
    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script>
    function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;
        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }
      tampilWaktu();
      setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript"> 
    const backToTop = document.getElementById("backToTop");

    backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });
    </script>
    <script>
    const btnDark = document.getElementById("btnDark");
    const btnLight = document.getElementById("btnLight");
    const root = document.documentElement; // elemen <html>

    function setTheme(theme) {
        root.setAttribute("data-bs-theme", theme);
    }

    btnDark.addEventListener("click", function () {
        setTheme("dark");
    });

    btnLight.addEventListener("click", function () {
        setTheme("light");
    });
    </script>
  </body>
</html>