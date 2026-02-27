<?php
require 'connection.php';
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY id DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        font-family: 'Segoe UI', sans-serif;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .navbar-custom {
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(5px);
    }
    </style>
</head>

<body>

<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <span class="navbar-brand">🚀 Task Manager</span>
    </div>
</nav>

<div class="container mt-5">

    <div class="glass-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Tugas</h3>
            <a href="tambah.php" class="btn btn-success">+ Tambah Task</a>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if(count($tasks) > 0): ?>
                <?php $no=1; foreach($tasks as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= $row['deadline']; ?></td>
                    <td>
                        <?php if($row['status']=='Selesai'): ?>
                            <span class="badge bg-success">Selesai</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Belum</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST" action="hapus.php" class="d-inline"
                            onsubmit="return confirm('Yakin hapus task ini?')">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Belum ada task.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>