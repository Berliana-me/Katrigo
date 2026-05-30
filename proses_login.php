<?php
session_start();
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'katrigo';

$koneksi = new mysqli($host, $username, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM admin WHERE email = '$email'";
$result = $koneksi->query($query);

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    if ($password === $data['password']) { // Ganti password hashing sesuai kebutuhan
        $_SESSION['admin'] = $data['nama_lengkap'];
        header("Location: dashboard.php");
    } else {
        echo "Password salah!";
    }
} else {
    echo "Email tidak terdaftar!";
}

$koneksi->close();
?>
