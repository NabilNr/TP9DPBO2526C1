<?php

class Lowongan {
    private int $id;
    private string $judulPosisi;
    private string $departemen;
    private string $lokasiKerja;
    private int $kuota;
    private string $statusLowongan;

    public function __construct(int $id, string $judulPosisi, string $departemen, string $lokasiKerja, int $kuota, string $statusLowongan) {
        $this->id = $id;
        $this->judulPosisi = $judulPosisi;
        $this->departemen = $departemen;
        $this->lokasiKerja = $lokasiKerja;
        $this->kuota = $kuota;
        $this->statusLowongan = $statusLowongan;
    }

    public function getId(): int { return $this->id; }
    public function getJudulPosisi(): string { return $this->judulPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasiKerja(): string { return $this->lokasiKerja; }
    public function getKuota(): int { return $this->kuota; }
    public function getStatusLowongan(): string { return $this->statusLowongan; }
}