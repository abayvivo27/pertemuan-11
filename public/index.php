<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/BukuRepository.php';

use Config\Database;
use Src\BukuRepository;

$db = (new Database())->getConnection();
$repo = new BukuRepository($db);

$pesan = '';
$error = '';
$editItem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'create';

    try {
        if ($aksi === 'create' || $aksi === 'update') {
            $payload = [
                'kode' => trim((string) ($_POST['kode'] ?? '')),
                'judul' => trim((string) ($_POST['judul'] ?? '')),
                'penulis' => trim((string) ($_POST['penulis'] ?? '')),
                'tahun_terbit' => (int) ($_POST['tahun_terbit'] ?? date('Y')),
                'stok' => (int) ($_POST['stok'] ?? 0),
            ];

            if ($payload['kode'] === '' || $payload['judul'] === '' || $payload['penulis'] === '') {
                throw new InvalidArgumentException('Kode, judul, dan penulis wajib diisi.');
            }

            if ($aksi === 'create') {
                $repo->create($payload);
                $pesan = 'Data buku berhasil ditambahkan.';
            } else {
                $id = (int) ($_POST['id'] ?? 0);
                $repo->update($id, $payload);
                $pesan = 'Data buku berhasil diperbarui.';
            }
        } elseif ($aksi === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $repo->delete($id);
            $pesan = 'Data buku berhasil dihapus.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $editItem = $repo->find((int) $_GET['edit']);
}

$keyword = trim((string) ($_GET['q'] ?? ''));
$daftarBuku = $repo->all($keyword);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku (PDO CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f7f9fc; color: #1e293b; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        button { padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; background: #0284c7; color: #fff; font-weight: bold; }
        button.danger { background: #dc2626; }
        button.secondary { background: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .aksi-form { display: inline; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>Data Buku — Pertemuan 11 (PDO)</h2>
        <a href="sqli_demo.php">Lihat Bukti Uji SQL Injection</a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert-ok"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h3><?= $editItem ? 'Edit Data Buku' : 'Tambah Data Buku Baru' ?></h3>
    <form method="post">
        <input type="hidden" name="aksi" value="<?= $editItem ? 'update' : 'create' ?>">
        <?php if ($editItem): ?>
            <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
        <?php endif; ?>

        <div class="grid">
            <div>
                <label for="kode">Kode Buku</label>
                <input type="text" id="kode" name="kode" required value="<?= htmlspecialchars((string) ($editItem['kode'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" required value="<?= htmlspecialchars((string) ($editItem['judul'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" required value="<?= htmlspecialchars((string) ($editItem['penulis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" required value="<?= (int) ($editItem['tahun_terbit'] ?? date('Y')) ?>">
            </div>
            <div>
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" min="0" required value="<?= (int) ($editItem['stok'] ?? 1) ?>">
            </div>
        </div>

        <button type="submit"><?= $editItem ? 'Simpan Perubahan' : 'Simpan Buku' ?></button>
        <?php if ($editItem): ?>
            <a href="index.php"><button type="button" class="secondary">Batal</button></a>
        <?php endif; ?>
    </form>

    <hr style="margin: 24px 0;">

    <form method="get">
        <input type="text" name="q" placeholder="Cari berdasarkan kode, judul, atau penulis..." value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" style="max-width: 320px; display: inline-block;">
        <button type="submit">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="index.php"><button type="button" class="secondary">Reset</button></a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($daftarBuku === []): ?>
            <tr><td colspan="7">Belum ada data buku.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarBuku as $index => $buku): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars((string) $buku['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $buku['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $buku['penulis'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $buku['tahun_terbit'] ?></td>
                    <td><?= (int) $buku['stok'] ?></td>
                    <td>
                        <a href="?edit=<?= (int) $buku['id'] ?>">Edit</a>
                        <form method="post" class="aksi-form" onsubmit="return confirm('Hapus data ini?');">
                            <input type="hidden" name="aksi" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $buku['id'] ?>">
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
