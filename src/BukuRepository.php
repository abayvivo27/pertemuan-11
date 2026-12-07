<?php

declare(strict_types=1);

namespace Src;

use PDO;

class BukuRepository
{
    public function __construct(
        private readonly PDO $pdo,
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT id, kode, judul, penulis, tahun_terbit, stok, created_at
                 FROM buku
                 WHERE kode LIKE :keyword OR judul LIKE :keyword OR penulis LIKE :keyword
                 ORDER BY id DESC'
            );
            $stmt->execute([':keyword' => '%' . $keyword . '%']);

            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->query(
            'SELECT id, kode, judul, penulis, tahun_terbit, stok, created_at
             FROM buku
             ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, kode, judul, penulis, tahun_terbit, stok, created_at
             FROM buku
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        return $data !== false ? $data : null;
    }

    /**
     * @param array{kode: string, judul: string, penulis: string, tahun_terbit: int, stok: int} $data
     */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO buku (kode, judul, penulis, tahun_terbit, stok)
             VALUES (:kode, :judul, :penulis, :tahun_terbit, :stok)'
        );
        $stmt->execute([
            ':kode' => $data['kode'],
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => $data['tahun_terbit'],
            ':stok' => $data['stok'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @param array{kode: string, judul: string, penulis: string, tahun_terbit: int, stok: int} $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE buku
             SET kode = :kode,
                 judul = :judul,
                 penulis = :penulis,
                 tahun_terbit = :tahun_terbit,
                 stok = :stok
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':kode' => $data['kode'],
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => $data['tahun_terbit'],
            ':stok' => $data['stok'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM buku WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
