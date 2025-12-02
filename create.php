<?php
require_once __DIR__ . '/class/Utility.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f2f2f2; }
        .box {
            background: white;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #ddd;
        }

    </style>
</head>
<body class="container">
    <h3 class="mt-3">Tambah Buku</h3>
    <?php Utility::showFlash(); ?>
    <div class="box">
        <form action="save.php" method="post" enctype="multipart/form-data">
            <div class="mb-2">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Penulis</label>
                <input type="text" name="author" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Tahun Terbit</label>
                <input type="number" name="year_published" class="form-control" min="0" required>
            </div>
            <div class="mb-2">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="Fiksi">Fiksi</option>
                    <option value="Nonfiksi">Nonfiksi</option>
                    <option value="Referensi">Referensi</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Cover Buku</label>
                <input type="file" name="cover" class="form-control" 
                       accept="image/jpeg, image/png" required>
            </div>
            <div class="mt-3">
                <a href="books.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
