<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'katrigo';

// Koneksi ke database
$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$email = $_POST['email'];
$password_baru = $_POST['password_baru'];

// Cek apakah email terdaftar di database
$query = "SELECT * FROM admin WHERE email = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update password jika email ditemukan
    $update_query = "UPDATE admin SET password = ? WHERE email = ?";
    $update_stmt = $koneksi->prepare($update_query);
    $update_stmt->bind_param("ss", $password_baru, $email);

    if ($update_stmt->execute()) {
        echo "Password berhasil direset. <a href='login_admin.php'>Login sekarang</a>";
    } else {
        echo "Terjadi kesalahan saat mengupdate password.";
    }

    $update_stmt->close();
} else {
    echo "Email tidak ditemukan.";
}

$stmt->close();
$koneksi->close();
?>
