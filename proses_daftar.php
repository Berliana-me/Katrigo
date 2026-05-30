<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'katrigo';

// Membuat koneksi
$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Validasi data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi data input
    $nama_lengkap = !empty($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : null;
    $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
    $password_plain = !empty($_POST['password']) ? $_POST['password'] : null;
    $jabatan = !empty($_POST['jabatan']) ? trim($_POST['jabatan']) : null;
    $jenis_kelamin = !empty($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : null;

    // Cek apakah ada input yang kosong
    if (!$nama_lengkap || !$email || !$password_plain || !$jabatan || !$jenis_kelamin) {
        die("Semua field harus diisi!");
    }

    // Sanitasi input email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid!");
    }

    // Query untuk memasukkan data
    $query = "INSERT INTO admin (nama_lengkap, email, password, jabatan, jenis_kelamin) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $koneksi->prepare($query)) {
        // Bind parameter
        $stmt->bind_param("sssss", $nama_lengkap, $email, $password_plain, $jabatan, $jenis_kelamin);

        // Eksekusi query
        if ($stmt->execute()) {
            // Redirect ke halaman login setelah berhasil
            header("Location: login_admin.php");
            exit;
        } else {
            // Log error dan beri pesan gagal
            error_log("Gagal mendaftar: " . $stmt->error);
            echo "Gagal mendaftar, coba lagi!";
        }

        // Menutup statement
        $stmt->close();
    } else {
        // Log error jika tidak bisa menyiapkan query
        error_log("Query preparation failed: " . $koneksi->error);
        echo "Terjadi kesalahan pada server, coba lagi!";
    }
}

// Menutup koneksi
$koneksi->close();
?>
