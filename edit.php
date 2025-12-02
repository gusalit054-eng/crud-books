<?php
require_once __DIR__ . '/class/Database.php';
$db = new Database();
$pdo = $db->pdo;

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f2f2f2; }
        .box {
            background: white;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #ddd;
        }
        .cover-img {
            width: 100px;
            height: 130px;
            object-fit: cover;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body class="container">
    <h3 class="mt-3">Edit Buku</h3>
    <div class="box">
        <form action="update.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $book['id'] ?>">
            <div class="mb-2">
                <label>Judul</label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($book['title']) ?>" required>
            </div>
            <div class="mb-2">
                <label>Penulis</label>
                <input type="text" name="author" class="form-control"
                       value="<?= htmlspecialchars($book['author']) ?>" required>
            </div>
            <div class="mb-2">
                <label>Tahun Terbit</label>
                <input type="number" name="year_published" class="form-control"
                       value="<?= $book['year_published'] ?>" required>
            </div>
            <div class="mb-2">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="Fiksi" <?= $book['category']=='Fiksi'?'selected':'' ?>>Fiksi</option>
                    <option value="Nonfiksi" <?= $book['category']=='Nonfiksi'?'selected':'' ?>>Nonfiksi</option>
                    <option value="Referensi" <?= $book['category']=='Referensi'?'selected':'' ?>>Referensi</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="available" <?= $book['status']=='available'?'selected':'' ?>>Available</option>
                    <option value="unavailable" <?= $book['status']=='unavailable'?'selected':'' ?>>Unavailable</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Cover Lama</label><br>
                <?php if ($book['cover_path']): ?>
                    <img src="<?= $book['cover_path'] ?>" class="cover-img">
                <?php else: ?>
                    <small>Tidak ada cover</small>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Ganti Cover</label>
                <input type="file" name="cover" class="form-control" accept="image/*">
            </div>
            <div class="mt-3">
                <a href="books.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
