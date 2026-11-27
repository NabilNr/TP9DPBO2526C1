<?php

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/Lowongan.php';
require_once __DIR__ . '/KontrakModelLowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {
    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],
            $row['judulPosisi'],
            $row['departemen'],
            $row['lokasiKerja'],
            (int)$row['kuota'],
            $row['statusLowongan']
        );
    }

    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();
        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, ['id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judulPosisi, string $departemen, string $lokasiKerja, int $kuota, string $statusLowongan): bool {
        $query = "INSERT INTO lowongan (judulPosisi, departemen, lokasiKerja, kuota, statusLowongan) 
                  VALUES (:judulPosisi, :departemen, :lokasiKerja, :kuota, :statusLowongan)";
        return $this->executeQuery($query, [
            'judulPosisi' => $judulPosisi,
            'departemen' => $departemen,
            'lokasiKerja' => $lokasiKerja,
            'kuota' => $kuota,
            'statusLowongan' => $statusLowongan
        ]);
    }

    public function updateLowongan(int $id, string $judulPosisi, string $departemen, string $lokasiKerja, int $kuota, string $statusLowongan): bool {
        $query = "UPDATE lowongan 
                  SET judulPosisi = :judulPosisi, departemen = :departemen, lokasiKerja = :lokasiKerja, kuota = :kuota, statusLowongan = :statusLowongan 
                  WHERE id = :id";
        return $this->executeQuery($query, [
            'id' => $id,
            'judulPosisi' => $judulPosisi,
            'departemen' => $departemen,
            'lokasiKerja' => $lokasiKerja,
            'kuota' => $kuota,
            'statusLowongan' => $statusLowongan
        ]);
    }

    public function deleteLowongan(int $id): bool {
        $query = "DELETE FROM lowongan WHERE id = :id";
        return $this->executeQuery($query, ['id' => $id]);
    }
}