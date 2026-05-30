<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #007bff, #00c6ff); /* Gradasi biru */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #ffffff; /* Teks warna putih untuk kontras */
}

.login-container {
    background: #ffffff;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    width: 300px;
    text-align: center;
    color: #333; /* Warna teks default di dalam kotak */
}

.login-container h1 {
    margin-bottom: 20px;
    color: #007bff; /* Warna biru cerah untuk judul */
}

.login-container label {
    font-weight: bold;
    font-size: 14px;
    display: block;
    margin-bottom: 5px;
    text-align: left;
    color: #333;
}

.login-container input,
.login-container select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    color: #333;
}

.login-container input:focus,
.login-container select:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.login-container button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color: #ffffff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
}

.login-container button:hover {
    background: linear-gradient(135deg, #0056b3, #0088cc);
    transition: 0.3s ease;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
 
</style>
<body>
    <div class="login-container">
        <h1>Daftar Akun</h1>
        <form action="proses_daftar.php" method="POST">
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <label for="jabatan">Jabatan:</label>
            <input type="text" id="jabatan" name="jabatan" required>
            
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            
            <button type="submit">Daftar</button>
        </form>
        <div style="margin-top: 10px;">
            <a href="login_admin.php" style="color: #007bff;">Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
