<?php
// Konfigurasi koneksi ke database
$host = "localhost"; // Ganti dengan host database Anda
$username = "root";  // Ganti dengan username database Anda
$password = "";      // Ganti dengan password database Anda
$dbname = "katrigo"; // Nama database Anda

// Membuat koneksi ke database
$conn = new mysqli($host, $username, $password, $dbname);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];

    // Validasi input
    if (!empty($name) && !empty($email) && !empty($pesan)) {
        // Menyimpan data ke database
        $stmt = $conn->prepare("INSERT INTO kontak_lokasi (name, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $pesan);

        if ($stmt->execute()) {
            echo "<script>alert('Pesan Anda telah terkirim dan disimpan di database!');</script>";
        } else {
            echo "<script>alert('Gagal menyimpan pesan. Silakan coba lagi nanti.');</script>";
        }

        // Menutup prepared statement
        $stmt->close();
    } else {
        echo "<script>alert('Semua bidang harus diisi!');</script>";
    }
}

// Menutup koneksi ke database
$conn->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kontak dan Lokasi</title>
    <style>
        /* CSS untuk tampilan dasar */
        body {
            font-family: Cambria, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F6E6CB;
        }

        header {
            background: linear-gradient(to right, #898121, #FDA403, #E8751A);
            color: black;
            padding: 20px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 36px;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-top: 30px;
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .contact-form {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .form-group {
            width: 48%;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-group textarea {
            resize: vertical;
            height: 150px;
        }

        .form-group button {
            width: 30%;
            background-color: #C0C78C;
            color: rgb(10, 10, 10);
            padding: 10px 15px;
            border: none;
            border-radius: 10px;
            font-family: cambria;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            margin-left: 375px;
        }

        .form-group button:hover {
            background-color: #F6E6CB;
        }

        /* CSS untuk Google Maps */
        #map {
            width: 100%;
            height: 400px;
            border-radius: 10px;
            margin-top: 30px;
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

        @media (max-width: 768px) {
            .form-group {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Kontak dan Lokasi</h1>
    </header>

    <div class="container">
        <h2>Hubungi Kami</h2>
        <!-- Form menggunakan method POST untuk mengirim data -->
        <form class="contact-form" method="POST" action="">
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
            </div>
            <div class="form-group" style="width: 100%;">
                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" placeholder="Tulis pesan Anda..." required></textarea>
            </div>
            <div class="form-group" style="width: 100%;">
                <button type="submit">Kirim Pesan</button>
                <button onclick="window.location.href='katrigo.php'" class="btn">Beranda</button>
            </div>
        </form>

        <h2>Lokasi Kami</h2>
        <!-- Embed Google Maps using iframe -->
        <div id="map">
            <iframe 
                src="https://maps.google.com/maps?q=Probolinggo&t=&z=13&ie=UTF8&iwloc=&output=embed"
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Katering Probolinggo. Semua Hak Dilindungi.</p>
    </footer>

</body>
</html>
