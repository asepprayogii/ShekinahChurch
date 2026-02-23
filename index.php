<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPdI Shekinah</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>
    <!-- Background Slider -->
    <div class="background"></div>
    <div class="overlay"></div>

    <!-- Include Navbar -->
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div style="text-align: left;">
            <h1>Selamat Datang di GPdI Shekinah</h1>
            <p>"Melayani Tuhan dengan Kasih dan Iman."</p>
            <a class="btn btn-login me-2" href="#jadwal">Jadwal Ibadah</a>
            <a class="btn btn-login" href="#tentang">Tentang Kami</a>
        </div>
    </section>

    <!-- Jadwal Ibadah Section -->
    <section id="jadwal" class="content-section">
        <div class="container">
            <h2 class="section-title">Jadwal Ibadah</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="jadwal-card">
                        <h4>Ibadah Raya</h4>
                        <p>Minggu, 09:00 WIB</p>
                        <p>Dipimpin oleh: Pdt. [Nama Pendeta]</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="jadwal-card">
                        <h4>Doa Syafaat</h4>
                        <p>Rabu, 18:00 WIB</p>
                        <p>Dipimpin oleh: Tim Doa</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="jadwal-card">
                        <h4>Ibadah Pemuda</h4>
                        <p>Sabtu, 18:00 WIB</p>
                        <p>Dipimpin oleh: Tim Pemuda</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section id="visi-misi" class="visi-misi-section">
        <div class="container">
            <h2 class="section-title">Visi & Misi</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="jadwal-card">
                        <h3>Visi</h3>
                        <p>"Menjadi gereja yang bertumbuh dalam kasih dan iman, membawa terang Kristus bagi dunia."</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="jadwal-card">
                        <h3>Misi</h3>
                        <ul>
                            <li>Membina jemaat dalam pertumbuhan rohani yang sehat</li>
                            <li>Melayani dengan kasih dan kerendahan hati</li>
                            <li>Menjangkau jiwa-jiwa bagi Kristus</li>
                            <li>Membangun generasi yang takut akan Tuhan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- Include Footer -->
    <?php include 'footer.php'; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>