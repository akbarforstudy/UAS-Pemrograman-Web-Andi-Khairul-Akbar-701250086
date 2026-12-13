<?php

class TiketBioskop {
    private $namaPembeli;
    private $judulFilm;
    private $jenisStudio;
    private $jamTayang;
    private $jumlahTiket;

    public function __construct($namaPembeli, $judulFilm, $jenisStudio, $jamTayang, $jumlahTiket) {
        $this->namaPembeli = trim($namaPembeli);
        $this->judulFilm   = $judulFilm;
        $this->jenisStudio = $jenisStudio;
        $this->jamTayang   = $jamTayang;
        $this->jumlahTiket = (int) $jumlahTiket;
    }

    public function getNamaPembeli() { return $this->namaPembeli; }
    public function getJudulFilm()   { return $this->judulFilm; }
    public function getJenisStudio() { return $this->jenisStudio; }
    public function getJamTayang()   { return $this->jamTayang; }
    public function getJumlahTiket() { return $this->jumlahTiket; }

    public function validasiInput() {
        if (empty($this->namaPembeli)) {
            return "Nama pembeli tidak boleh kosong.";
        }
        if ($this->jumlahTiket < 1 || $this->jumlahTiket > 10) {
            return "Jumlah tiket harus antara 1 sampai 10.";
        }
        return "";
    }

    public function getHargaSatuan() {
        switch ($this->jenisStudio) {
            case "Reguler":  return 35000;
            case "Premiere": return 65000;
            case "IMAX":     return 85000;
            default:         return 35000;
        }
    }

    public function hitungSubtotal() {
        return $this->getHargaSatuan() * $this->jumlahTiket;
    }

    public function hitungDiskon() {
        $subtotal = $this->hitungSubtotal();

        if ($this->jumlahTiket >= 5) {
            return $subtotal * 0.15;
        } elseif ($this->jumlahTiket >= 3) {
            return $subtotal * 0.10;
        } else {
            return 0;
        }
    }

    public function hitungTotalBayar() {
        return $this->hitungSubtotal() - $this->hitungDiskon();
    }
}
?>