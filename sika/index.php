<?php
require_once __DIR__ . '/config/database.php';

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$jumlah = ['Mahasiswa' => '-', 'Program Studi' => '-', 'Mata Kuliah' => '-', 'Data KRS' => '-'];
$tabel = ['Mahasiswa' => 'mahasiswa', 'Program Studi' => 'prodi', 'Mata Kuliah' => 'mata_kuliah', 'Data KRS' => 'krs'];

// Nama tabel berasal dari daftar tetap di atas, bukan dari input pengguna
foreach ($tabel as $label => $nama) {
    try {
        $jumlah[$label] = $pdo->query("SELECT COUNT(*) FROM $nama")->fetchColumn();
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
    }
}

$terbaru = [];
try {
    $terbaru = $pdo->query(
        'SELECT m.nim, m.nama, m.angkatan, p.nama_prodi
         FROM mahasiswa m JOIN prodi p ON p.id_prodi = m.id_prodi
         ORDER BY m.angkatan DESC, m.nim DESC LIMIT 5'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SIKA</title>
    <link rel="stylesheet" href="public/assets/dashboard.css">
</head>
<body>
    <nav id="menu">
        <h2>SIKA</h2>
        <a class="aktif" href="index.php">Dashboard</a>
        <a href="mahasiswa/index.php">Data Mahasiswa</a>
        <a href="mahasiswa/tambah.php">Tambah Mahasiswa</a>
        <a href="public/oop-test.php">Pengujian OOP</a>
    </nav>
    <main>
        <header>
            <button type="button" id="tombol-menu">&#9776; Menu</button>
            <h1>Dashboard</h1>
            <span id="jam"></span>
        </header>

        <section class="statistik">
            <?php foreach ($jumlah as $label => $total): ?>
                <div class="kartu"><p><?= e($label) ?></p><strong><?= e($total) ?></strong></div>
            <?php endforeach; ?>
        </section>

        <section class="panel">
            <h3>Mahasiswa Angkatan Terbaru</h3>
            <table>
                <tr><th>NIM</th><th>Nama</th><th>Angkatan</th><th>Program Studi</th></tr>
                <?php foreach ($terbaru as $m): ?>
                    <tr>
                        <td><?= e($m['nim']) ?></td>
                        <td><?= e($m['nama']) ?></td>
                        <td><?= e($m['angkatan']) ?></td>
                        <td><?= e($m['nama_prodi']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$terbaru): ?>
                    <tr><td colspan="4">Belum ada data.</td></tr>
                <?php endif; ?>
            </table>
        </section>
    </main>
    <script src="public/assets/dashboard.js"></script>
</body>
</html>
