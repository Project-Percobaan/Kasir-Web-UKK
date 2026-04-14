<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alfamede</title>
    <style>
    body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #e8d8b0;
    }

    /* NAVBAR */
    .navbar {
        display: flex;
        justify-content: space-between;
        padding: 1px 35px;
        background: #eee;
        align-items: center;
    }

    .navbar span {
        color: #7b0000;
    }

   .btn-login {
    display: flex;
    align-items: center;
    justify-content: center;

    height: 40px;        /* kontrol tinggi */
    padding: 0 25px;     /* lebar tetap */

    font-size: 18px;     /* kecilin ini */
    line-height: 1;

    border-radius: 20px;
    background: #7b0000;
    color: white;
    text-decoration: none;
}

    /* HERO */
    .hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 60px;
    }

    .hero-text h1 {
        font-size: 50px;
    }

    .hero-text span {
        color: #7b0000;
    }

    .hero-text p {
        width: 500px;
        color: #555;
    }

    .hero-img img {
        width: 500px;
    }

    /* FEATURES */
    .features {
        text-align: center;
        padding: 40px;
    }

    .features .sub {
        color: #7b0000;
        font-weight: bold;
    }

    .cards {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 30px;
    }

    .card {
        background: white;
        padding: 20px;
        width: 250px;
        border-radius: 15px;
    }

    .card.active {
        background: #7b0000;
        color: white;
    }

    /* FOOTER */
    footer {
        text-align: center;
        padding: 20px;
        background: #eee;
    }
    </style>
    <!-- <link rel="stylesheet" href="{{ asset('assets/images/landing.png') }}"> -->
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <h1><span>Alfa</span>mede</h1>
        <a href="{{ route('login') }} " class="btn-login">Log In</a>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-text">
            <h1>
                Kelola Toko Jadi <br>
                <span>Lebih Mudah &</span><br>
                Cepat
            </h1>

            <p>
                Alfamede adalah aplikasi kasir (POS) modern yang dirancang untuk membantu UMKM hingga bisnis besar mengelola transaksi, stok, dan laporan keuangan dalam satu platform.
            </p>
        </div>

        <div class="hero-img">
            <img src="{{ asset('assets/images/landing.png') }}" alt="">
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="features">
        <p class="sub">KEUNGGULAN KAMI</p>
        <h2>Mengapa Memilih Alfamede?</h2>

        <div class="cards">
            <div class="card">
                <h3>Transaksi Kilat</h3>
                <p>Proses pembayaran kurang dari 5 detik dengan integrasi berbagai metode pembayaran digital.</p>
            </div>

            <div class="card active">
                <h3>Manajemen Stok</h3>
                <p>Update stok otomatis secara real-time.</p>
            </div>

            <div class="card">
                <h3>Laporan Akurat</h3>
                <p>Pantau omset harian hingga bulanan dengan grafik yang mudah dimengerti.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        ©Copyright by Shapira Bunga Aulia
    </footer>

</body>
</html>