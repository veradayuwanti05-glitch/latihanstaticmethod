<?php

require_once "Buku.php";

echo "<h2>Pengujian Static Method & Static Property - Sistem Informasi Buku Perpustakaan</h2>";
echo "<hr>";

$hasilValidBenar = Buku::judulValid("OOP PHP");
echo "Validasi judul benar : " . ($hasilValidBenar ? "true" : "false") . "<br>";

$hasilValidKosong = Buku::judulValid("   ");
echo "Validasi judul kosong : " . ($hasilValidKosong ? "true" : "false") . "<br><br>";

$bukuA = new Buku("Pemrograman Web", 2024, "Andi");
$bukuB = new Buku("Basis Data", 2023, "Siti");

echo "getJumlahDibuat() : " . Buku::getJumlahDibuat() . "<br>";
echo "Buku::\$jumlahDibuat : " . Buku::$jumlahDibuat . "<br><br>";

$bukuA->setSedangDipinjam(true);
$bukuB->setSedangDipinjam(false);

echo "Status " . $bukuA->judul . " : " . ($bukuA->getSedangDipinjam() ? "true (dipinjam)" : "false (tidak dipinjam)") . "<br>";
echo "Status " . $bukuB->judul . " : " . ($bukuB->getSedangDipinjam() ? "true (dipinjam)" : "false (tidak dipinjam)") . "<br>";