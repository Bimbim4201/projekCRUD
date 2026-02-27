<?php
require 'connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $sql = "UPDATE tasks SET judul=?, deskripsi=?, deadline=?, status=? WHERE id=?";
    $stmt = $pdo->prepare($sql);

    if($stmt->execute([$judul, $deskripsi, $deadline, $status, $id])){
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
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
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
     style="min-height:100vh;">

    <div class="glass-card p-5 col-md-6">

        <h3 class="mb-4 text-center">✏️ Edit Task</h3>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control"
                       value="<?= htmlspecialchars($data['judul']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-control"
                       value="<?= $data['deadline']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Belum Selesai"
                        <?= $data['status']=='Belum Selesai'?'selected':''; ?>>
                        Belum Selesai
                    </option>
                    <option value="Selesai"
                        <?= $data['status']=='Selesai'?'selected':''; ?>>
                        Selesai
                    </option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>

        </form>

    </div>

</div>

</body>
</html>