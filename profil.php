<?php
// Konfigurasi database
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'katrigo';

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Variabel untuk menampung data
$nama = $alamat = $email = $telepon = $foto_profil = '';
$id_profil = null;
$message = '';

// Fungsi untuk memproses upload gambar
function handleImageUpload() {
    if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $file_name = basename($_FILES['profile-picture']['name']);
        $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = uniqid('img_') . '.' . $imageFileType;
        $target_file = $target_dir . $new_file_name;

        // Validasi file
        $check = getimagesize($_FILES['profile-picture']['tmp_name']);
        if ($check !== false && in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES['profile-picture']['tmp_name'], $target_file)) {
                return $target_file;
            }
        }
    }
    return false;
}

// Proses penyimpanan data baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $nama = $conn->real_escape_string($_POST['nama']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $email = $conn->real_escape_string($_POST['email']);
    $telepon = $conn->real_escape_string($_POST['telepon']);

    // Proses upload foto
    $upload_result = handleImageUpload();
    if ($upload_result) {
        $foto_profil = $upload_result;
    }

    // Simpan data ke database
    $sql = "INSERT INTO profil (nama, alamat, email, telepon, foto_profil)
            VALUES ('$nama', '$alamat', '$email', '$telepon', '$foto_profil')";
    if ($conn->query($sql) === TRUE) {
        $message = "Data berhasil disimpan!";
        // Refresh data setelah simpan
        $id_profil = $conn->insert_id;
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Proses pengubahan data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ubah'])) {
    $id_profil = (int)$_POST['id_profil'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $email = $conn->real_escape_string($_POST['email']);
    $telepon = $conn->real_escape_string($_POST['telepon']);

    // Proses upload foto baru jika ada
    $upload_result = handleImageUpload();
    
    // Update data di database
    $sql = "UPDATE profil SET 
            nama='$nama', 
            alamat='$alamat', 
            email='$email', 
            telepon='$telepon'";
    
    if ($upload_result) {
        $sql .= ", foto_profil='$upload_result'";
    }
    
    $sql .= " WHERE id_profil=$id_profil";

    if ($conn->query($sql) === TRUE) {
        $message = "Data berhasil diubah!";
        if ($upload_result) {
            $foto_profil = $upload_result;
        }
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Ambil data terbaru untuk ditampilkan
$result = $conn->query("SELECT * FROM profil ORDER BY id_profil DESC LIMIT 1");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id_profil = $row['id_profil'];
    $nama = $row['nama'];
    $alamat = $row['alamat'];
    $email = $row['email'];
    $telepon = $row['telepon'];
    $foto_profil = $row['foto_profil'];
}

// Tutup koneksi
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Pengguna - Katering</title>
    <style>
        body {
            font-family: Cambria, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F6E6CB;
            ;
        }

        .container {
            width: 60%;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #0b0c0c;
            margin-bottom: 20px;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            color: #333;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="email"], input[type="tel"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            color: #333;
        }

        textarea {
            resize: vertical;
            height: 120px;
        }

        input[type="submit"] {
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
            display: center;
            margin-left: 280px;
        }

        input[type="submit"]:hover {
            background-color: #F6E6CB;
        }

        .profile-picture {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .profile-picture img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #E8751A;
        }

        .profile-picture input[type="file"] {
            margin-top: 10px;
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
        button{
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
            margin-left: 280px;
        }
        
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
<script>
    function confirmEdit() {
        return confirm("Apakah Anda yakin ingin mengubah data?");
    }

    function previewImage(event) {
        if (event.target.files && event.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-image').src = e.target.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>

<div class="container">
    <h1>Profil Pengguna</h1>
    
    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_profil" value="<?php echo $id_profil; ?>">
        
        <!-- Bagian Foto Profil -->
        <div class="profile-picture">
            <img src="<?php echo !empty($foto_profil) ? $foto_profil : 'https://via.placeholder.com/150'; ?>" 
                 alt="Foto Profil" 
                 id="profile-image">
            <input type="file" 
                   name="profile-picture" 
                   accept="image/*" 
                   onchange="previewImage(event)">
        </div>

        <label for="nama">Nama Lengkap</label>
        <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($nama); ?>" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" value="<?php echo htmlspecialchars($alamat); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="telepon">Nomor Telepon</label>
        <input type="tel" name="telepon" id="telepon" value="<?php echo htmlspecialchars($telepon); ?>" required>

        <input type="submit" name="simpan" value="Simpan">
        <input type="submit" name="ubah" value="Ubah" onclick="return confirmEdit();">
    </form>
    <button onclick="window.location.href='katrigo.php'" class="button">Beranda</button>
</div>

<footer>
    <p>&copy; 2024 Katering Probolinggo. All Rights Reserved.</p>
</footer>

</body>
</html>