<?php
class Karyawan
{
    // Property private: hanya bisa diakses dari dalam class
    private $nik;
    private $nama;
    private $golongan;

    // Dijalankan otomatis saat object dibuat
    public function __construct($nik, $nama, $golongan)
    {
        $this->nik      = $nik;
        $this->nama     = $nama;
        $this->golongan = $golongan;
    }

    // Method untuk membaca property
    public function getNik()      { return $this->nik; }
    public function getNama()     { return $this->nama; }
    public function getGolongan() { return $this->golongan; }

    // switch-case: gaji pokok sesuai golongan
    public function getGajiPokok()
    {
        switch ($this->golongan) {
            case "A": return 5000000;
            case "B": return 4000000;
            default:  return 3000000;
        }
    }
}
