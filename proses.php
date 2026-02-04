<?php
// proses.php

// Fungsi untuk mengonversi ukuran file dari bytes ke MB
function bytesToMB($bytes) {
    return $bytes / 1024 / 1024;
}

// Fungsi untuk memeriksa ukuran file gambar sebelum upload
function cekUkuranGambar($file, $maxSizeMB = 2) {
    // $file adalah array $_FILES['nama_input']
    $fileSizeMB = bytesToMB($file['size']);
    if ($fileSizeMB > $maxSizeMB) {
        return false; // Ukuran file melebihi batas
    }
    return true; // Ukuran file sesuai
}

// Contoh proses upload gambar untuk Create atau Update
if (isset($_POST['submit'])) {
    if (isset($_FILES['gambar'])) {
        $file = $_FILES['gambar'];

        // Cek apakah file adalah gambar
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            echo "File bukan gambar yang valid.";
            exit;
        }

        // Cek ukuran file (misal max 2 MB)
        if (!cekUkuranGambar($file, 2)) {
            echo "Ukuran gambar terlalu besar. Maksimal 2 MB.";
            exit;
        }

        // Proses simpan file ke folder tujuan
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = basename($file['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            echo "File berhasil diupload.";
            // Lanjutkan proses simpan data ke database (CRUD)
        } else {
            echo "Gagal mengupload file.";
        }
    } else {
        echo "Tidak ada file gambar yang diupload.";
    }
}
?>
