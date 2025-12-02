<?php
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Utility.php';

$db = new Database();
$pdo = $db->pdo;

// ambil semua data buku
$stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f2f2f2; }
        .box {
            background: white;
            padding: 15px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
        .cover {
            width: 50px;
            height: 70px;
            object-fit: cover;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body class="container">
    <?php Utility::showFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
        <h4>Daftar Buku</h4>
        <a href="create.php" class="btn btn-primary btn-sm">Tambah Buku</a>
    </div>
    <div class="box">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Cover</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= $book['year_published'] ?></td>
                    <td><?= $book['category'] ?></td>
                    <td>
                        <?php if ($book['cover_path']): ?>
                            <img src="<?= $book['cover_path'] ?>" class="cover">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($book['status'] == 'available'): ?>
                            <span class="badge bg-success">Available</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Unavailable</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $book['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus buku ini?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
