<?php
require 'koneksi.php'; // Pastikan koneksi database sudah benar

// Ambil semua data siswa dengan limit dan offset untuk pagination
function getAllSiswa($limit = 10, $offset = 0) {
    global $conn;
    $sql = "SELECT * FROM siswa LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Cari siswa berdasarkan keyword dengan limit dan offset untuk pagination
function getSiswaByKeyword($keyword, $limit = 10, $offset = 0) {
    global $conn;
    $keyword = "%".$keyword."%";
    $sql = "SELECT * FROM siswa WHERE 
            nisn LIKE ? OR 
            nama LIKE ? OR 
            email LIKE ? OR 
            jurusan LIKE ? 
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $keyword, $keyword, $keyword, $keyword, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Hitung total data siswa, dengan atau tanpa keyword pencarian
function countSiswa($keyword = '') {
    global $conn;
    if ($keyword === '') {
        $sql = "SELECT COUNT(*) as total FROM siswa";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    } else {
        $keyword = "%".$conn->real_escape_string($keyword)."%";
        $sql = "SELECT COUNT(*) as total FROM siswa WHERE 
                nisn LIKE ? OR 
                nama LIKE ? OR 
                email LIKE ? OR 
                jurusan LIKE ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $keyword, $keyword, $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
}

// Fungsi lain yang sudah ada, seperti getSiswaById, tambahSiswa, updateSiswa, hapusSiswa, uploadGambar
// Pastikan fungsi-fungsi ini tetap sama seperti sebelumnya dan tidak perlu diubah kecuali ingin menambahkan fitur baru

function getSiswaById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function tambahSiswa($data) {
    global $conn;

    $nisn = $conn->real_escape_string($data['nisn']);
    $nama = $conn->real_escape_string($data['nama']);
    $email = $conn->real_escape_string($data['email']);
    $jurusan = $conn->real_escape_string($data['jurusan']);
    $gambar = uploadGambar();

    if (!$gambar) {
        return false;
    }

    $sql = "INSERT INTO siswa (nisn, nama, email, jurusan, gambar) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nisn, $nama, $email, $jurusan, $gambar);
    return $stmt->execute();
}

function updateSiswa($data) {
    global $conn;

    $id = $data['id'];
    $nisn = $conn->real_escape_string($data['nisn']);
    $nama = $conn->real_escape_string($data['nama']);
    $email = $conn->real_escape_string($data['email']);
    $jurusan = $conn->real_escape_string($data['jurusan']);
    $gambarLama = $data['gambarLama'];

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return false;
        }

        if ($gambarLama != 'default.png' && file_exists('img/' . $gambarLama)) {
            unlink('img/' . $gambarLama);
        }
    }

    $sql = "UPDATE siswa SET nisn=?, nama=?, email=?, jurusan=?, gambar=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nisn, $nama, $email, $jurusan, $gambar, $id);
    return $stmt->execute();
}

function hapusSiswa($id) {
    global $conn;

    $siswa = getSiswaById($id);
    if ($siswa['gambar'] != 'default.png' && file_exists('img/' . $siswa['gambar'])) {
        unlink('img/' . $siswa['gambar']);
    }

    $stmt = $conn->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function uploadGambar() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensi;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}
