<?php

require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Data contoh (fiktif)
$mhs1 = new Mahasiswa('24010001', 'Ayu Lestari', 'ayu@kampus.ac.id', 2024);
$mhs2 = new Mahasiswa('25010002', 'Budi Santoso', 'budi@kampus.ac.id', 2025);
$dsn1 = new Dosen('0801018001', 'Dr. Sari Dewi', 'sari@kampus.ac.id');
$dsn2 = new Dosen('0802028502', 'Rahmat Hidayat, M.Kom.', 'rahmat@kampus.ac.id');

$hasil = [
    'OOP-01 Dua object Mahasiswa dengan state berbeda' => [
        $mhs1->getNim() . ' | ' . $mhs1->getNama() . ' | angkatan ' . $mhs1->getAngkatan(),
        $mhs2->getNim() . ' | ' . $mhs2->getNama() . ' | angkatan ' . $mhs2->getAngkatan(),
    ],
    'OOP-02 Dua object Dosen dengan state berbeda' => [
        $dsn1->getNidn() . ' | ' . $dsn1->getNama(),
        $dsn2->getNidn() . ' | ' . $dsn2->getNama(),
    ],
    'OOP-03 Method parent dipakai subclass' => [
        'Mahasiswa getEmail(): ' . $mhs1->getEmail(),
        'Dosen getEmail(): ' . $dsn1->getEmail(),
    ],
    'OOP-04 Override labelIdentitas()' => [
        $mhs1->labelIdentitas(),
        $dsn1->labelIdentitas(),
    ],
    'OOP-05 Property non-public' => [
        'nim dapat diakses langsung dari luar: ' . (isset(get_object_vars($mhs1)['nim']) ? 'YA' : 'TIDAK'),
        'nidn dapat diakses langsung dari luar: ' . (isset(get_object_vars($dsn1)['nidn']) ? 'YA' : 'TIDAK'),
    ],
    'OOP-06 Constructor mengisi data parent dan child' => [
        'Parent: ' . $mhs2->getNama() . ', ' . $mhs2->getEmail(),
        'Child: ' . $mhs2->getNim() . ', ' . $mhs2->getAngkatan(),
    ],
];
?>
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengujian OOP - SIKA</title>
    <link rel="stylesheet" href="assets/oop.css">
</head>
<body>
    <header>
        <h1>SIKA - Pengujian OOP</h1>
        <p>CivitasAkademika &rarr; Mahasiswa &amp; Dosen</p>
    </header>
    <main>
        <section class="orang">
            <?php foreach ([$mhs1, $mhs2, $dsn1, $dsn2] as $o): ?>
                <article class="kartu <?= $o instanceof Mahasiswa ? 'mhs' : 'dsn' ?>">
                    <span class="badge"><?= e(get_class($o)) ?></span>
                    <h3><?= e($o->getNama()) ?></h3>
                    <p><?= e($o->labelIdentitas()) ?></p>
                    <p><?= e($o->getEmail()) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <div class="alat">
            <input type="search" id="cari" placeholder="Cari hasil pengujian...">
            <button type="button" id="semua">Tutup semua</button>
        </div>

        <?php foreach ($hasil as $judul => $baris): ?>
            <details class="tes" open>
                <summary><?= e($judul) ?></summary>
                <ul>
                    <?php foreach ($baris as $b): ?>
                        <li><?= e($b) ?></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
    </main>
    <script src="assets/oop.js"></script>
    <script src="assets/menu.js"></script>
</body>
</html>
