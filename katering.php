<?php
// Konfigurasi database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'katrigo';

$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $id_katering = (int)$_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM katering WHERE id_katering = ?");
    $stmt->bind_param("i", $id_katering);
    $stmt->execute();
    $stmt->close();

    header("Location: katering.php");
    exit;
}

// Proses tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $nama_katering = $koneksi->real_escape_string($_POST['nama_katering']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $link_menu = $koneksi->real_escape_string($_POST['link_menu']);
    $gambar = '';

    // Proses upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $gambar = time() . '_' . basename($_FILES['gambar']['name']); // Hindari nama file yang sama
        $gambarPath = $uploadDir . $gambar;

        // Pastikan folder ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true); // Buat folder jika belum ada
        }

        // Upload file ke server
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $gambarPath)) {
            die("Gagal mengunggah gambar. Error code: " . $_FILES['gambar']['error']);
        }
    }

    // Simpan data ke database
    $stmt = $koneksi->prepare("INSERT INTO katering (nama_katering, alamat, deskripsi, gambar, link_menu) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama_katering, $alamat, $deskripsi, $gambar, $link_menu);
    $stmt->execute();
    $stmt->close();

    header("Location: katering.php");
    exit;
}

// Proses ubah data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ubah'])) {
    $id_katering = (int)$_POST['id_katering'];
    $nama_katering = $koneksi->real_escape_string($_POST['nama_katering']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $link_menu = $koneksi->real_escape_string($_POST['link_menu']);
    $gambar = $_POST['existing_gambar'];

    // Proses upload gambar baru (jika ada)
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        $gambarPath = $uploadDir . $gambar;

        // Upload file ke server
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $gambarPath)) {
            // Ganti file lama dengan yang baru (opsional: hapus file lama)
        }
    }

    // Update data ke database
    $stmt = $koneksi->prepare("UPDATE katering SET nama_katering = ?, alamat = ?, deskripsi = ?, gambar = ?, link_menu = ? WHERE id_katering = ?");
    $stmt->bind_param("sssssi", $nama_katering, $alamat, $deskripsi, $gambar, $link_menu, $id_katering);
    $stmt->execute();
    $stmt->close();

    header("Location: katering.php");
    exit;
}

// Query untuk mengambil data katering
$query = "SELECT * FROM katering";
$result = $koneksi->query($query);
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="deskripsi" content="">
    <meta name="author" content="">

    <title> Admin - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Katrigo</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                    <a class="nav-link" href="admin.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Admin</span>
                </a>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link" href="pengunjung.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Pengunjung</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link" href="katering.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Katering</span>
                </a>
            </li>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="penjualan.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Penjualan</span></a>
            </li>
             <!-- Nav Item - Charts -->
             <li class="nav-item">
                <a class="nav-link" href="data_menu.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Menu</span></a>
            </li>
            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="data_landing_page.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Landing Page</span></a>
            </li>
            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="data_tentang_kami.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Tentang Kami</span></a>
            </li>
            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="data_kontak_lokasi.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Kontak dan Lokasi</span></a>
            </li>
            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="data_home_katrigo.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Home Katrigo</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="data_profil.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Profil</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Notifikasi
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">November 12, 2024</div>
                                        <span class="font-weight-bold">Laporan bulan ini siap untuk diunduh!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">November 7, 2024</div>
                                        Rp 30.000.000 pemasukan bulan ini!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">November 2, 2024</div>
                                        Perbarui laporan bulan ini .
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Lihat Semua</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Pesan
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Lihat lebih banyak</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Berliana Meisintia S</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Data Katering</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Data Katering</h1>

                    <!-- Form tambah data -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data Katering</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="katering.php" enctype="multipart/form-data">
                                <input type="hidden" name="tambah" value="1">

                                <!-- Input Nama Katering -->

                                <div class="form-group">
                                    <label for="nama_katering">Nama Katering</label>
                                    <input type="text" id="nama_katering" name="nama_katering" class="form-control" placeholder="Masukkan nama katering" required>
                                </div>

                                <div class="form-group">
                                    <label for="alamat">Alamat Katering</label>
                                    <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Masukkan alamat katering" required>
                                </div>

                                <!-- Input Alamat -->
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Masukkan deskripsi katering" required></textarea>
                                </div>

                                <!-- Input Gambar -->
                                <div class="form-group">
                                    <label for="gambar">Upload Gambar</label>
                                    <input type="file" id="gambar" name="gambar" class="form-control-file" accept="image/*">
                                </div>

                                <div class="form-group">
                                    <label for="link_menu">Link Menu</label>
                                    <textarea id="link_menu" name="link_menu" class="form-control" placeholder="Masukkan link menu katering"></textarea>
                                </div>

                                <!-- Tombol Submit -->
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel data katering -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tabel Data Katering</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID Katering</th>
                                            <th>Nama Katering</th>
                                            <th>Alamat Katering</th>
                                            <th>Deskripsi</th>
                                            <th>Gambar</th>
                                            <th>Link Menu</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $row['id_katering'] . "</td>";
                                                echo "<td>" . $row['nama_katering'] . "</td>";
                                                echo "<td>" . $row['alamat'] . "</td>";
                                                echo "<td>" . $row['deskripsi'] . "</td>";

                                                if (!empty($row['gambar'])) {
                                                    $imagePath = 'uploads/' . htmlspecialchars($row['gambar']);
                                                    if (file_exists($imagePath)) {
                                                        echo "<td><img src='$imagePath' alt='Gambar' style='width:100px;height:auto;'></td>";
                                                    } else {
                                                        echo "<td>Gambar tidak ditemukan</td>";
                                                    }
                                                } else {
                                                    echo "<td>Tidak ada gambar</td>";
                                                }
                                                
                                                echo "<td>" . $row['link_menu'] . "</td>";
                                                echo "<td>
                                                    <a href='?hapus=" . $row['id_katering'] . "' class='btn btn-danger btn-sm'>Hapus</a>
                                                    <a href='edit_katering.php?id=" . $row['id_katering'] . "' class='btn btn-warning btn-sm'>Ubah</a>
                                                </td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
                                        

<?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_katering'] ?></td>
                        <td><?= $row['nama_katering'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['deskripsi'] ?></td>
                        <td><?= $row['gambar'] ?></td>
                        <td><?= $row['link_menu'] ?></td>
                        <td>
                            <a href="?hapus=<?= $row['id_katering'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            <a href="#" onclick="editKatering(<?= $row['id_katering'] ?>, <?= $row['nama_katering'] ?>, <?= $row['alamat'] ?>, '<?= $row['deskripsi'] ?>', <?= $row['gambar'] ?>, <?= $row['link_menu'] ?>)">Ubah</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">Tidak ada data</td></tr>
            <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
    
    <script>
        function editKatering(id_katering, nama_katering, alamat, deskripsi, gambar, link_menu) {
            document.getElementById('id_katering').value = id_katering;
            document.getElementById('nama_katering').value = nama_katering;
            document.getElementById('alamat').value = alamat;
            document.getElementById('deskripsi').value = deskripsi;
            document.getElementById('gambar').value = gambar;
            document.getElementById('link_menu').value = link_menu;
            document.getElementById('formUbah').scrollIntoView();
        }
    </script>
                    
                    <!-- Footer -->
                    <footer class="sticky-footer bg-white">
                        <div class="container my-auto">
                            <div class="copyright text-center my-auto">
                                <span>Copyright &copy; KATRIGO 2024</span>
                            </div>
                        </div>
                    </footer>
                    <!-- End of Footer -->

                </div>
                <!-- End of Content Wrapper -->

            </div>
            <!-- End of Page Wrapper -->

            <!-- Scroll to Top Button-->
            <a class="scroll-to-top rounded" href="#page-top">
                <i class="fas fa-angle-up"></i>
            </a>

            <!-- Logout Modal-->
            <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Benar ingin Logout?</h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">Pilih Logout jika ingin benar-benar Logout.</div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                            <a class="btn btn-primary" href="login_admin.php">Logout</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap core JavaScript-->
            <script src="vendor/jquery/jquery.min.js"></script>
            <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
            <script src="js/sb-admin-2.min.js"></script>

</body>

</html>

<?php
$koneksi->close();
?>
