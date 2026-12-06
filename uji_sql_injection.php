<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';

use App\Database;

$pdo = (new Database())->getConnection();

// Simulasi input penyerang pada kolom NIS
$inputBerbahaya = "' OR '1'='1";

// 1) VERSI RENTAN (JANGAN DIGUNAKAN DI PRODUKSI)
// Penggabungan langsung variabel ke string SQL memungkinkan manipulasi kondisi WHERE:
$sqlRentan = "SELECT id, nis, nama, kelas FROM siswa WHERE nis = '" . $inputBerbahaya . "'";
echo "SQL Rentan: {$sqlRentan}\n";
$hasilRentan = $pdo->query($sqlRentan)->fetchAll();
echo "Jumlah baris terambil (versi rentan): " . count($hasilRentan) . "\n\n";

// 2) VERSI AMAN DENGAN PDO PREPARED STATEMENT
// Parameter terikat (:nis) diperlakukan sebagai nilai literal, bukan bagian struktur SQL:
$stmtAman = $pdo->prepare('SELECT id, nis, nama, kelas FROM siswa WHERE nis = :nis');
$stmtAman->execute([':nis' => $inputBerbahaya]);
$hasilAman = $stmtAman->fetchAll();
echo "SQL Aman (Prepared): SELECT id, nis, nama, kelas FROM siswa WHERE nis = :nis\n";
echo "Jumlah baris terambil (versi aman): " . count($hasilAman) . "\n";
