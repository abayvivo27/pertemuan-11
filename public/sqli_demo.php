<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use Config\Database;

$pdo = (new Database())->getConnection();
$inputKode = (string) ($_GET['kode'] ?? "' OR '1'='1");

// 1) VERSI RENTAN (penggabungan string langsung ke SQL - JANGAN dipakai di produksi)
$sqlRentan = "SELECT id, kode, judul, penulis FROM buku WHERE kode = '" . $inputKode . "'";
$hasilRentan = $pdo->query($sqlRentan)->fetchAll();

// 2) VERSI AMAN (PDO prepared statement + bind parameter)
$sqlAman = 'SELECT id, kode, judul, penulis FROM buku WHERE kode = :kode';
$stmtAman = $pdo->prepare($sqlAman);
$stmtAman->execute([':kode' => $inputKode]);
$hasilAman = $stmtAman->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji SQL Injection vs PDO Prepared Statement</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; }
        .box { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; border: 1px solid #e2e8f0; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; display: block; margin: 8px 0; white-space: pre-wrap; }
    </style>
</head>
<body>
<div class="box">
    <h2>Simulasi SQL Injection (Versi Rentan vs Versi PDO Aman)</h2>
    <form method="get">
        <label for="kode">Payload Input Kode:</label>
        <input type="text" id="kode" name="kode" value="<?= htmlspecialchars($inputKode, ENT_QUOTES, 'UTF-8') ?>" style="width: 300px; padding: 6px;">
        <button type="submit" style="padding: 6px 12px;">Uji Payload</button>
    </form>
    <p><a href="index.php">Kembali ke Halaman CRUD</a></p>
</div>

<div class="box">
    <h3>1. Versi Rentan (String Concatenation)</h3>
    <code><?= htmlspecialchars($sqlRentan, ENT_QUOTES, 'UTF-8') ?></code>
    <p>Jumlah baris terambil: <strong><?= count($hasilRentan) ?></strong> (payload manipulasi kondisi SQL ikut tereksekusi).</p>
    <pre><?= htmlspecialchars((string) json_encode($hasilRentan, JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8') ?></pre>
</div>

<div class="box">
    <h3>2. Versi Aman (PDO Prepared Statement)</h3>
    <code><?= htmlspecialchars($sqlAman, ENT_QUOTES, 'UTF-8') ?></code>
    <p>Jumlah baris terambil: <strong><?= count($hasilAman) ?></strong> (input diperlakukan murni sebagai nilai literal, bukan perintah SQL).</p>
    <pre><?= htmlspecialchars((string) json_encode($hasilAman, JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8') ?></pre>
</div>
</body>
</html>
