<?php
session_start();

// Konfigurasi database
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

// Fungsi sanitasi input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// **Proses Login**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];

    // Query untuk cek username di database
    $stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password (plaintext)
        if ($password === $user['password']) {
            $_SESSION['user'] = $user['username'];
            header("Location: katrigo.php");
            exit();
        } else {
            $login_error = "Password salah!";
        }
    } else {
        $login_error = "Username tidak terdaftar!";
    }
    $stmt->close();
}

// **Proses Daftar**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = sanitize_input($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Validasi input
    if (empty($username) || empty($email) || empty($password)) {
        die("Semua field harus diisi!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid!");
    }

    if (strlen($password) < 5) {
        die("Password minimal 5 karakter!");
    }

    // Query untuk cek duplikasi username atau email
    $stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        die("Username atau email sudah terdaftar!");
    }

    // Insert data ke database
    $stmt = $koneksi->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Error preparing statement: " . $koneksi->error);
    }

    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        echo "Data berhasil disimpan.";
        header("Location: login_web.php");
        exit;
    } else {
        die("Gagal menyimpan data: " . $stmt->error);
    }
}


// **Proses Reset Password**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password_baru = $_POST['password_baru'];

    // Validasi input
    if (strlen($password_baru) < 5) {
        $reset_error = "Password baru minimal 5 karakter!";
    } else {
        // Cek apakah email ada di database
        $stmt = $koneksi->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            // Update password di database
            $stmt = $koneksi->prepare("UPDATE user SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $password_baru, $email);

            if ($stmt->execute()) {
                $reset_success = "Password berhasil direset. Password baru Anda adalah: $password_baru";
            } else {
                $reset_error = "Terjadi kesalahan saat mereset password.";
            }
        } else {
            $reset_error = "Email tidak ditemukan!";
        }
        $stmt->close();
    }
}

$koneksi->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk dan Daftar - Web KATRIGO</title>
<style>
        body {
            font-family: Cambria, sans-serif;
              background: linear-gradient(to right, #898121, #FDA403, #E8751A);
  color: white;
  padding: 20px 0;
  color: #fff;
  padding: 20px;
  text-align: center;
              margin: 0;
            text-align: center;
            padding: 50px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 300px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 50%;
            padding: 10px;
            background-color: #C0C78C;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: Cambria, sans-serif;
            font-weight: bold;
        }
        button:hover {
            background-color: #F6E6CB;
        }
        .logout-container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
        }
        .logout-container button {
            background-color: #dc3545;
        }
        .logout-container button:hover {
            background-color: #c82333;
        }
        .switch-form {
            margin-top: 15px;
            cursor: pointer;
            color: #007bff;
            text-decoration: underline;
        }
        .switch-form:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
<div class="form-container" id="login-form">
    <h2>Masuk</h2>
    <?php if (isset($login_error)) echo "<p style='color: red;'>$login_error</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Nama pengguna" required><br>
        <input type="password" name="password" placeholder="Kata sandi" required><br>
        <button type="submit" name="login">Masuk</button>
    </form>
    <div style="margin-top: 10px;">
    <p class="switch-form" onclick="showRegister()">Belum punya akun? Daftar di sini</p>
    <p class="switch-form" onclick="showReset()">Lupa password? Klik di sini</p>
        </div>
</div>

<div class="form-container" id="register-form" style="display: none;">
    <h2>Daftar</h2>
    <?php if (isset($registration_error)) echo "<p style='color: red;'>$registration_error</p>"; ?>
    <?php if (isset($registration_success)) echo "<p style='color: green;'>$registration_success</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Nama pengguna" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Kata sandi" required><br>
        <button type="submit" name="register">Daftar</button>
    </form>
    <p class="switch-form" onclick="showLogin()">Sudah punya akun? Masuk di sini</p>
</div>

<div class="form-container" id="reset-form" style="display: none;">
    <h2>Lupa Password</h2>
    <?php if (isset($reset_error)) echo "<p style='color: red;'>$reset_error</p>"; ?>
    <?php if (isset($reset_success)) echo "<p style='color: green;'>$reset_success</p>"; ?>
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email terdaftar" required><br>
        <input type="password" name="password_baru" placeholder="Password baru" required><br>
        <button type="submit" name="reset_password">Reset Password</button>
        <p class="switch-form" onclick="showLogin()">Kembali ke login</p>
    </form>
</div>
<script>
    function showRegister() {
        document.getElementById('login-form').style.display = 'none';
        document.getElementById('register-form').style.display = 'block';
        document.getElementById('reset-form').style.display = 'none';
    }

    function showLogin() {
        document.getElementById('register-form').style.display = 'none';
        document.getElementById('reset-form').style.display = 'none';
        document.getElementById('login-form').style.display = 'block';
    }

    function showReset() {
        document.getElementById('login-form').style.display = 'none';
        document.getElementById('register-form').style.display = 'none';
        document.getElementById('reset-form').style.display = 'block';
    }
</script>
