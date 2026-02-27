<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID tidak valid.");
}

$id = (int) $_POST['id'];

// Pastikan data ada dulu
$stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
$stmt->execute([$id]);

if ($stmt->rowCount() === 0) {
    die("Data tidak ditemukan.");
}

// Hapus data
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>