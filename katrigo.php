<?php
// Konfigurasi koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'katrigo';

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data produk
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KATRIGO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Raleway', sans-serif;
            text-decoration: none;
            list-style: none;
            scroll-behavior: smooth;
        }
        :root{
            --text-color: #302e29;
            --main-color: #E8751A;
            --second-color: #858585;
            --bg-color: #F6E6CB;
            --big-font: 4.5rem;
            --h2-font: 2.6rem;
            --p-font: 1.1rem;
        }
        body{
            background: var(--bg-color);
            color: var(--text-color)
        }
        header{
            position: fixed;
            width: 100%;
            top: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            padding: 23px 15%;
            transition: all .40s ease;
        }
        .logo img{
            font-size: 30px;
            width: 100px;
            height: auto;
        }
        .navbar{
            display: flex;
        }
        .navbar a{
            color: var(--text-color);
            font-size: var(--p-font);
            font-weight: 600;
            padding: 5px 10px;
            margin: 2px 25px;
            border-bottom: 2px solid transparent;
            transition: all .40s ease;
        }
        .navbar a:hover{
            border-bottom: 2px solid var(--main-color);
            color: var(--main-color);
        }
        .h-icons{
            display: flex;
            align-items: center;
            padding: 10px 22px;
            background: var(--main-color);
            border-radius: 5rem;
        }
        .h-icons i{
            font-size: 22px;
            color: var(--bg-color);
            margin-right: 15px;
            margin-left: 8px;
        }
        #menu-icon{
            font-size: 32px;
            color: var(--bg-color);
            z-index: 10001;
            cursor: pointer;
            display: none;
        }
        section {
            padding: 90px 15% 80px;
        }
        .home{
            height: 88vh;
            width: 100%;
            position: relative;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            align-items: center;
            gap: 2rem;
            margin-top: 50px;
        }
        .home-img img{
            width: 100%;
            height: auto;
        }
        .home-text h1{
            font-size: var(--big-font);
            line-height: 1.2;
            margin-bottom: 2rem;
        }
        .home-text p{
            font-size: var(--p-font);
            font-weight: 500;
            color: var(--second-color);
            line-height: 32px;
            margin-bottom: 2.3rem;
            
        }
        .btn{
            display: inline-block;
            padding: 14px 26px;
            background: var(--main-color);
            color: var(--bg-color);
            font-size: 15px;
            font-weight: 600;
            border-radius: 5rem;
            transition: all .40s ease;
        }
        .btn:hover{
            letter-spacing: 1px;
        }
        .container-item{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, auto));
            gap: 2rem;
            align-items: center;
            margin-top: 4rem;
            cursor: pointer;
        }
        .row img{
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .row{
            transition: all .40s ease;
        }
        .menu{
            padding-top: 110px;
        }
        .menu-text{
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 15px 0;
        }
        .menu-left h4{
            font-size: 23px;
        }
        .menu-right h5{
            color: var(--main-color);
            font-size: 23px;
        }
        .row p{
            color: var(--second-color);
            font-size: 15px;
            line-height: 30px;
            margin-bottom: 15px;
        }
        .star i{
            color: var(--main-color);
            font-size: 17px;
            margin-right: 4px;
        }
        .row:hover{
            transform: scale(1.02);
        }

        .about{
            padding: 50px 0;
            text-align: center;
        }
        footer {
            background-color: #898121, #FDA403, #E8751A;
            color: #114232;
            text-align: center;
            padding: 20px 0;
        }

        footer p {
            margin: 0;
        }
        
        .promo-container {
            position: relative;
            text-align: center;
            margin-bottom: 5px; /* Sesuaikan sesuai kebutuhan */
          }
          
          .promo-title {
            font-size: 40px; /* Sesuaikan ukuran font sesuai kebutuhan */
            font-weight: bold;
            margin-bottom: 5px; /* Jarak antara judul dan gambar */
          }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <a href="katrigo.php" class="logo">
            <img src="logo-removebg-preview.png" alt="logo">
        </a>
        <ul class="navbar">
            <button onclick="window.location.href='menu.php'" class="btn">Katering</button>
            <button onclick="window.location.href='tentang_kami.php'" class="btn">Tentang Kami</button>
            <button onclick="window.location.href='kontak dan lokasi.php'" class="btn">Kontak</button>
        </ul>
        <div class="h-icons">
            <a href="pesanan.php"><i class='bx bx-cart'></i></a>
            <a href="profil.php" class="profile-icon"><i class='bx bx-user'></i></a>
            <button onclick="logout()" class="btn">
                <i class='bx bx-log-out' style="transform: rotate(180deg);"></i>
            </button>
        </div>
    </header>

    <!-- Home Section -->
    <section class="home" id="home">
        <div class="home-text">
            <h1><span>Selamat Datang </span>Di KATRIGO</h1>
            <h3>Katering Terbaik di Probolinggo</h3>
        </div>
        <div class="home-img">
            <img src="home 2.png" alt="Home">
        </div>
    </section>

    <!-- Produk Section -->
    <section class="container">
        <h1>Produk Andalan Kami</h1>
        <div class="container-item">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="row">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div class="menu-text">
                            <div class="menu-left">
                                <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                            </div>
                            <div class="menu-right">
                                <h5>Rp.<?php echo number_format($row['price'], 0, ',', '.'); ?></h5>
                            </div>
                        </div>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Produk belum tersedia.</p>
            <?php endif; ?>
        </div>
    </section>
 <!-- home section with slideshow-->
 <section class="home" id="home">
        <div class="slideshow-container">

            <div class="mySlides fade">
                <img src="slide 1.jpg" class="slide-image" alt="Gambar 1">
            </div>

            <div class="mySlides fade">
                <img src="slide 2.jpg" class="slide-image" alt="Gambar 2">
            </div>

            <div class="mySlides fade">
                <img src="slide 3.png" class="slide-image" alt="Gambar 3">
            </div>
            <div class="mySlides fade">
                <img src="slide 4.jpg" class="slide-image" alt="Gambar 4">
            </div>

            <div class="mySlides fade">
                <img src="slide 5.jpg" class="slide-image" alt="Gambar 5">
            </div>


            <!-- Tombol navigasi -->
            <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
            <a class="next" onclick="plusSlides(1)">&#10095;</a>
        </div>

        
    </section>
    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Katering Probolinggo. All Rights Reserved.</p>
    </footer>

    <script>
        // Slideshow logic
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let i;
            const slides = document.getElementsByClassName("mySlides");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }
            slides[slideIndex - 1].style.display = "block";
            setTimeout(showSlides, 5000);
        }

        function logout() {
        // Menampilkan pop-up konfirmasi
        const confirmLogout = confirm("Apakah Anda yakin ingin keluar?");
        
        // Jika pengguna menekan OK, arahkan ke halaman login
        if (confirmLogout) {
            window.location.href = 'landing_page.php';
        }
    }
    </script>
</body>
</html>

<?php
// Menutup koneksi database
$conn->close();
?>
