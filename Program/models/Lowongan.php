<?php
class Lowongan {
    private ?int $id;
    private string $judulPosisi;
    private string $departemen;
    private string $lokasiKerja;
    private int $kuota;
    private string $status;

    public function __construct(
        ?int $id,
        string $judulPosisi,
        string $departemen,
        string $lokasiKerja,
        int $kuota,
        string $status
    ) {
        $this->id = $id;
        $this->judulPosisi = $judulPosisi;
        $this->departemen = $departemen;
        $this->lokasiKerja = $lokasiKerja;
        $this->kuota = $kuota;
        $this->status = $status;
    }

    public function getId(): ?int { return $this->id; }
    public function getJudulPosisi(): string { return $this->judulPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasiKerja(): string { return $this->lokasiKerja; }
    public function getKuota(): int { return $this->kuota; }
    public function getStatus(): string { return $this->status; }

    public function setJudulPosisi(string $judulPosisi): void { $this->judulPosisi = $judulPosisi; }
    public function setDepartemen(string $departemen): void { $this->departemen = $departemen; }
    public function setLokasiKerja(string $lokasiKerja): void { $this->lokasiKerja = $lokasiKerja; }
    public function setKuota(int $kuota): void { $this->kuota = $kuota; }
    public function setStatus(string $status): void { $this->status = $status; }
}
?>