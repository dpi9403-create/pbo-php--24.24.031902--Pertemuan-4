<?php

declare(strict_types=1);

require_once __DIR__ . '/mahasiswa.php';
require_once __DIR__ . '/produk.php';

use Pertemuan04\Mahasiswa;
use Pertemuan04\Produk;
use Pertemuan04\Semester;

$mahasiswa1 = new Mahasiswa(
    "24.24.031902",
    "Ahmad Dapi",
    "Pendidikan Teknologi Informasi",
    3.85,
    Semester::Ganjil
);

$mahasiswa2 = new Mahasiswa(
    "24.24.030314",
    "Andi Setiawan",
    "Pendidikan Teknologi Informasi",
    3.30,
    Semester::Genap
);

$mahasiswa3 = new Mahasiswa(
    "24.24.030315",
    "Budi Santoso",
    "Pendidikan Teknologi Informasi",
    2.90,
    Semester::Ganjil
);

$daftarMahasiswa = [
    $mahasiswa1,
    $mahasiswa2,
    $mahasiswa3,
];

// Pembuktian properti readonly $nim:
// Jika kode di bawah dijalankan, PHP akan melempar Error:
// "Cannot modify readonly property Pertemuan04\Mahasiswa::$nim"
/*
try {
    $mahasiswa1->nim = "24.24.999999";
} catch (\Error $e) {
    echo "Error readonly: " . $e->getMessage() . "\n";
}
*/

$produk = new Produk(
    "Buku Pemrograman",
    50000,
    10
);

echo "=== DATA MAHASISWA ===\n";
echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";
echo "Jumlah Object Mahasiswa: " . Mahasiswa::getJumlah() . "\n\n";

foreach ($daftarMahasiswa as $mahasiswa) {
    echo $mahasiswa->info() . "\n";
    echo "Predikat: " . $mahasiswa->predikat()->label() . "\n\n";
}

echo "=== DATA PRODUK ===\n";
echo "Nama Produk: {$produk->nama}\n";
echo "Harga: Rp" . number_format($produk->harga, 0, ',', '.') . "\n";
echo "Stok: {$produk->stok}\n";
echo "Total Nilai: Rp"
    . number_format($produk->totalNilai(), 0, ',', '.') . "\n";
