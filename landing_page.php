<?php
$servername = "localhost"; // Database server
$username = "root";        // Database username
$password = "";            // Database password
$dbname = "katrigo";       // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get testimonials from the database
$sql = "SELECT * FROM landing_page ORDER BY id_landing_page DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Katering Probolinggo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Cambria; line-height: 1.6; background: linear-gradient(to right, #898121, #FDA403, #E8751A); }
        .container { width: 80%; margin: 0 auto; }
        header { background: linear-gradient(to right, #898121, #FDA403, #E8751A); color: white; padding: 20px 0; display: flex; justify-content: space-between; align-items: center; }
        header img { width: 80px; height: 80px; margin-right: 20px; }
        header h1 { font-size: 36px; color: #0c0c0c; }
        nav { margin-left: auto; }
        nav ul { list-style: none; display: flex; justify-content: flex-end; align-items: center; }
        nav ul li { margin-left: 20px; }
        .home-btn { background-color: transparent; border: none; cursor: pointer; color: black; font-size: 20px; margin-right: 40px; }
        .login-btn { background-color: transparent; border: none; cursor: pointer; color: black; font-size: 20px; margin-right: 40px; }
        #home { background-color:  #898121, #FDA403, #E8751A; padding: 100px 0; display: flex; justify-content: space-between; align-items: center; }
        #home .home-content { width: 50%; text-align: left; }
        #home h2 { font-size: 48px; margin-bottom: 20px; }
        #home p { font-size: 24px; margin-bottom: 20px; }
        #home .home-image { width: 40%; text-align: right; }
        #home .home-image img { width: 100%; border-radius: 10px; }
        #testimonials { padding: 50px 0; text-align: center; background-color: #898121, #FDA403, #E8751A; }
        #testimonials h2 { font-size: 36px; margin-bottom: 40px; }
        .testimonial-container { display: flex; justify-content: center; gap: 40px; }
        .testimonial { background-color: #fff; padding: 20px; border-radius: 10px; width: 250px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); display: flex; flex-direction: column; align-items: center; }
        .testimonial img { width: 100px; height: 100px; border-radius: 50%; margin-bottom: 10px; }
        .testimonial p { font-style: italic; color: #555; margin-bottom: 10px; }
        .testimonial h3 { margin-top: 0; font-size: 18px; color: #333; }
        #contact { background-color: #898121, #FDA403, #E8751A; padding: 50px 0; text-align: center; }
        footer { background-color: #898121, #FDA403, #E8751A; color: #114232; text-align: center; padding: 20px 0; }
        footer p { margin: 0; }
    </style>
</head>
<body>
    <header>
        <div class="container" style="display: flex; align-items: center;">
            <img src="logo-removebg-preview.png" alt="Logo">
            <h1>KATERING PROBOLINGGO</h1>
            <nav>
                <ul>
                    <button class="login-btn" onclick="window.location.href='login_web.php'"><i class="fas fa-sign-in-alt"></i></button>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home">
        <div class="container" style="display: flex;">
            <!-- Konten Teks di Sebelah Kiri -->
            <div class="home-content">
                <h2>Selamat Datang di KATRIGO</h2>
                <p>Menawarkan layanan katering sehat dan berkualitas untuk setiap acara Anda.</p>
            </div>

            <!-- Tempat Gambar di Sebelah Kanan -->
            <div class="home-image">
                <img src="logo-removebg-preview.png" alt="logo">
            </div>
        </div>
    </section>

    <section id="testimonials">
        <div class="container">
            <h2>Testimoni Pelanggan</h2>
            <div class="testimonial-container">
                <?php
                // Check if there are testimonials and display them
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="testimonial">';
                        if (!empty($row['image'])) {
                            $imagePath = 'uploads/' . htmlspecialchars($row['image']);
                            if (file_exists($imagePath)) {
                                echo "<td><img src='$imagePath' alt='Gambar' style='width:100px;height:auto;'></td>";
                            } else {
                                echo "<td>Gambar tidak ditemukan</td>";
                            }
                        } else {
                            echo "<td>Tidak ada gambar</td>";
                        }
                        echo '<p>"' . $row['testimonial_text'] . '"</p>';
                        echo '<h3>- ' . $row['name'] . ', ' . $row['location'] . '</h3>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada testimoni pelanggan.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <h2>Kontak Kami</h2>
            <p>Email: info@kateringprobolinggo.com</p>
            <p>Telepon: 0812-3456-7890</p>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Katering Probolinggo. Semua Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <?php
    // Close the database connection
    $conn->close();
    ?>
</body>
</html>
