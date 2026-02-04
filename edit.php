<?php
include 'koneksi.php';

// Inisialisasi variabel
$error = '';
$success = '';
$siswa = null;

// Cek apakah parameter id ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data siswa yang akan diedit
$query = "SELECT * FROM siswa WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}

$siswa = mysqli_fetch_assoc($result);

// Proses form edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    
    // Handle upload gambar baru
    $gambar = $siswa['gambar']; // Default gunakan gambar lama
    
    if ($_FILES['gambar']['name']) {
        // Hapus gambar lama jika bukan default.png
        if ($siswa['gambar'] != 'default.png') {
            if (file_exists('img/' . $siswa['gambar'])) {
                unlink('img/' . $siswa['gambar']);
            }
        }
        
        // Upload gambar baru
        $gambar = time() . '_' . $_FILES['gambar']['name'];
        $upload_dir = 'img/';
        $upload_file = $upload_dir . $gambar;
        
        // Cek apakah file adalah gambar
        $imageFileType = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_file)) {
                // File berhasil diupload
            } else {
                $error = "Gagal mengupload gambar.";
                $gambar = $siswa['gambar']; // Kembali ke gambar lama
            }
        } else {
            $error = "Hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
            $gambar = $siswa['gambar']; // Kembali ke gambar lama
        }
    }
    
    if (empty($error)) {
        // Update data siswa
        $update_query = "UPDATE siswa SET 
                        nisn = '$nisn', 
                        nama = '$nama', 
                        email = '$email', 
                        jurusan = '$jurusan', 
                        gambar = '$gambar' 
                        WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_query)) {
            $success = "Data siswa berhasil diupdate!";
            
            // Ambil data terbaru
            $result = mysqli_query($conn, "SELECT * FROM siswa WHERE id = '$id'");
            $siswa = mysqli_fetch_assoc($result);
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }

        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .user-welcome {
            font-weight: bold;
            color: #333;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            text-align: center;
            display: inline-block;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-logout {
            background-color: #dc3545;
            color: white;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
        }

        .current-image {
            text-align: center;
            margin-bottom: 20px;
        }

        .current-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ddd;
            margin-bottom: 10px;
        }

        .image-preview {
            text-align: center;
            margin-top: 10px;
        }

        .image-preview img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #007bff;
            display: none;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: flex-end;
        }

        .file-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="user-info">
            <div class="user-welcome">
               
            </div>
            <div class="btn-group">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>

        <h1>Edit Data Siswa</h1>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="current-image">
            <img src="img/<?= $siswa['gambar'] ?>" 
                 alt="Foto <?= $siswa['nama'] ?>" 
                 id="currentImage"
                 onerror="this.src='img/default.png'">
            <p>Foto Saat Ini</p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nisn">NISN</label>
                <input type="text" id="nisn" name="nisn" 
                       value="<?= htmlspecialchars($siswa['nisn']) ?>" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" 
                       value="<?= htmlspecialchars($siswa['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?= htmlspecialchars($siswa['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select id="jurusan" name="jurusan" required>
                    <option value="">Pilih Jurusan</option>
                    <option value="PPLG" <?= $siswa['jurusan'] == 'PPLG' ? 'selected' : '' ?>>Pemrograman Perangkat Lunak dan G</option>
                    <option value="AKL" <?= $siswa['jurusan'] == 'AKL' ? 'selected' : '' ?>>Akutan Keuangan Lembaga</option>
                    <option value="MPLB" <?= $siswa['jurusan'] == 'MPLB' ? 'selected' : '' ?>>Manajemen Perkantoran Lembaga Bisnis</option>
                    <option value="KULINER" <?= $siswa['jurusan'] == 'KULINER' ? 'selected' : '' ?>>Teknik Memasak</option>
                  
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Foto</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" 
                       onchange="previewImage(this)">
                <div class="file-info">
                    Kosongkan jika tidak ingin mengganti foto. Format yang didukung: JPG, JPEG, PNG, GIF.
                </div>
            </div>

            <div class="image-preview">
                <img id="imagePreview" src="#" alt="Preview Gambar">
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Update Data</button>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const currentImage = document.getElementById('currentImage');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    currentImage.style.display = 'none';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                currentImage.style.display = 'block';
            }
        }

        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const nisn = document.getElementById('nisn').value.trim();
            const nama = document.getElementById('nama').value.trim();
            const email = document.getElementById('email').value.trim();
            const jurusan = document.getElementById('jurusan').value;
            
            if (!nisn || !nama || !email || !jurusan) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }
            
            // Validasi email sederhana
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Format email tidak valid!');
                return false;
            }
        });
    </script>
</body>
</html>

<?php mysqli_close($conn); ?>