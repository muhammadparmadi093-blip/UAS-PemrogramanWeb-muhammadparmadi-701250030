<?php
class Karyawan
{
    // Property private: hanya bisa diakses dari dalam class
    private $nik;
    private $nama;
    private $golongan;
    private $lembur = 0;
    private $status = "Belum Dibayar";

    // Dijalankan otomatis saat object dibuat
    public function __construct($nik, $nama, $golongan, $lembur)
    {
        $this->nik      = $nik;
        $this->nama     = $nama;
        $this->golongan = $golongan;
        $this->lembur   = $lembur;
    }

    // Method untuk membaca property
    public function getNik()      { return $this->nik; }
    public function getNama()     { return $this->nama; }
    public function getGolongan() { return $this->golongan; }
    public function getLembur()   { return $this->lembur; }
    public function getStatus()   { return $this->status; }

    // switch-case: gaji pokok sesuai golongan
    public function getGajiPokok()
    {
        switch ($this->golongan) {
            case "A": return 5000000;
            case "B": return 4000000;
            default:  return 3000000;
        }
    }

    public function getUangLembur() { return $this->lembur * 25000; }

    public function getTotalGaji()
    {
        return $this->getGajiPokok() + $this->getUangLembur();
    }

    public function ubahStatus()
    {
        if ($this->status == "Belum Dibayar") {
            $this->status = "Sudah Dibayar";
        } else {
            $this->status = "Belum Dibayar";
        }
    }
}
