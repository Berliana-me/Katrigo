<?php
// Menampilkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'katrigo';

// Membuat koneksi ke database
$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Data yang akan dimasukkan
$nama_lengkap = "Contoh Admin";
$jabatan = "Manager";
$jenis_kelamin = "Laki-laki";
$email = "admin@example.com";
$password = "admin123"; // Password asli sebelum hashing

// Mengenkripsi password (opsional tetapi direkomendasikan)
$password = password($password, PASSWORD_DEFAULT);

// Query untuk memasukkan data
$query = "INSERT INTO admin (nama_lengkap, jabatan, jenis_kelamin, email, password) 
          VALUES (?, ?, ?, ?, ?)";

// Menggunakan prepared statement untuk keamanan
$stmt = $koneksi->prepare($query);
$stmt->bind_param("sssss", $nama_lengkap, $jabatan, $jenis_kelamin, $email, $password);

// Eksekusi query
if ($stmt->execute()) {
    echo "Admin berhasil ditambahkan.";
} else {
    echo "Error: " . $stmt->error;
}

// Menutup koneksi
$stmt->close();
$koneksi->close();
?>
<?php
// Cek login
$email_input = "admin@example.com";
$password_input = "admin123";

// Query untuk mengambil data user berdasarkan email
$query = "SELECT * FROM admin WHERE email = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("s", $email_input);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    if (password_verify($password_input, $data['password'])) {
        echo "Login berhasil! Selamat datang, " . $data['nama_lengkap'];
    } else {
        echo "Password salah!";
    }
} else {
    echo "Email tidak ditemukan!";
}

// Menutup koneksi
$stmt->close();
$koneksi->close();
?>
