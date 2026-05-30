<?php
if (isset($_GET['file'])) {
    // Mengambil nama file dari parameter GET
    $file = basename($_GET['file']); // Menggunakan basename untuk menghindari directory traversal
    $file_path = "dokumen/" . $file;

    // Memastikan file berada dalam direktori yang benar
    if (file_exists($file_path) && is_file($file_path)) {
        // Mengatur header untuk transfer file
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));

        // Membaca dan mengirim file ke browser
        readfile($file_path);
        exit;
    } else {
        echo "File tidak ditemukan.";
    }
} else {
    echo "Parameter file tidak ditemukan.";
}
?>
