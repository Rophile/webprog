<?php
require 'connection.php';
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7f6;
            padding-top: 50px;
        }
        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .table thead {
            background-color: #4e73df;
            color: white;
        }
        .btn-add {
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .action-btns a {
            margin-right: 5px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold text-dark"><i class="fas fa-users-graduate me-2 text-primary"></i> Data Mahasiswa</h2>
                <p class="text-muted">Manajemen data praktikum pemrograman web</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="tambah.php" class="btn btn-primary btn-add">
                    <i class="fas fa-plus me-2"></i> Tambah Data Baru
                </a>
            </div>
        </div>

        <div class="card main-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>NIM (NPM)</th>
                                <th>Nama Lengkap</th>
                                <th>Jurusan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mahasiswa)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data mahasiswa.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($mahasiswa as $row): ?>
                                    <tr class="align-middle">
                                        <td class="ps-4 fw-bold text-muted"><?= $no++; ?></td>
                                        <td><span class="badge bg-light text-dark p-2 border"><?= htmlspecialchars($row['npm']); ?></span></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                        <td class="text-center action-btns">
                                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm shadow-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm shadow-sm" 
                                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <footer class="text-center mt-5 text-muted pb-4">
            <small>&copy; 2026 Praktikum Web - Syaila</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
