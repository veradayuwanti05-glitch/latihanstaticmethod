<?php

class Buku
{
    public static int $jumlahDibuat = 0;

    public string $judul;
    public int $tahunTerbit;
    public string $penulis;
    public bool $sedangDipinjam;

    public function __construct(string $judul, int $tahunTerbit, string $penulis, bool $sedangDipinjam = false)
    {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
        $this->penulis = $penulis;
        $this->sedangDipinjam = $sedangDipinjam;
        self::$jumlahDibuat++;
    }

    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }

    public function setSedangDipinjam(bool $status): void
    {
        $this->sedangDipinjam = $status;
    }

    public function getSedangDipinjam(): bool
    {
        return $this->sedangDipinjam;
    }
}