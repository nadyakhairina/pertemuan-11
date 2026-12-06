<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/SiswaRepository.php';

use App\Database;
use App\SiswaRepository;

$repo = new SiswaRepository(new Database());
$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'tambah';

    try {
        if ($aksi === 'tambah') {
            $nis = (string) ($_POST['nis'] ?? '');
            $nama = (string) ($_POST['nama'] ?? '');
            $kelas = (string) ($_POST['kelas'] ?? '');

            if (trim($nis) === '' || trim($nama) === '' || trim($kelas) === '') {
                $error = 'NIS, Nama, dan Kelas wajib diisi.';
            } else {
                $idBaru = $repo->create($nis, $nama, $kelas);
                $pesan = "Data siswa berhasil ditambahkan (ID #{$idBaru}).";
            }
        } elseif ($aksi === 'hapus') {
            $idHapus = (int) ($_POST['id'] ?? 0);
            if ($idHapus > 0 && $repo->delete($idHapus)) {
                $pesan = "Data siswa ID #{$idHapus} berhasil dihapus.";
            }
        }
    } catch (Throwable $e) {
        $error = 'Terjadi kesalahan: ' . $e->getMessage();
    }
}

$daftarSiswa = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 11 - CRUD PDO Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 32px auto; padding: 0 16px; }
        form.card { border: 1px solid #ccc; padding: 16px; border-radius: 6px; margin-bottom: 24px; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 8px 14px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .alert-ok { background: #e6f7ed; color: #155724; padding: 10px; margin-bottom: 16px; }
        .alert-err { background: #fdecea; color: #721c24; padding: 10px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Data Siswa (PDO - Pertemuan 11)</h1>
    <p>Nadya Khairina (NIM: 24.24.032832) - Pendidikan Teknologi Informasi</p>

    <?php if ($pesan !== ''): ?>
        <div class="alert-ok"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" class="card">
        <h2>Tambah Data Siswa</h2>
        <input type="hidden" name="aksi" value="tambah">
        <div class="field">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" placeholder="Contoh: 24.24.032899" required>
        </div>
        <div class="field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Contoh: Nadya Khairina" required>
        </div>
        <div class="field">
            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" placeholder="Contoh: PTI-B" required>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

    <h2>Daftar Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($daftarSiswa) === 0): ?>
                <tr><td colspan="5">Belum ada data.</td></tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $row): ?>
                    <tr>
                        <td><?= (int) $row['id'] ?></td>
                        <td><?= htmlspecialchars((string) $row['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
