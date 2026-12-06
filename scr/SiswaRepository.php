<?php

declare(strict_types=1);

namespace App;

use PDO;

class SiswaRepository
{
    private PDO $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    public function create(string $nis, string $nama, string $kelas): int
    {
        $sql = 'INSERT INTO siswa (nis, nama, kelas) VALUES (:nis, :nama, :kelas)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** @return array<int, array<string, mixed>> */
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT id, nis, nama, kelas, created_at FROM siswa ORDER BY id DESC');

        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nis, nama, kelas, created_at FROM siswa WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        return $data !== false ? $data : null;
    }

    public function update(int $id, string $nis, string $nama, string $kelas): bool
    {
        $sql = 'UPDATE siswa SET nis = :nis, nama = :nama, kelas = :kelas WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
