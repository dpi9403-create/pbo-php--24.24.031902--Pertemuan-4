# Catatan Refactor Pertemuan 4: Static, Konstanta, dan Fitur OOP PHP 8

## 1. Perbandingan Jumlah Baris (Sebelum vs. Sesudah)

| File | Sebelum (Pertemuan 2) | Sesudah (Pertemuan 4) | Selisih & Keterangan |
| :--- | :---: | :---: | :--- |
| `produk.php` | 25 baris | 19 baris | **-6 baris** (properti + constructor turun dari 13 baris menjadi 5 baris berkat *constructor promotion*) |
| `mahasiswa.php` | 44 baris | 70 baris | **+26 baris** (properti + constructor turun dari 16 baris menjadi 9 baris, tetapi bertambah 2 `enum`: `Semester` & `Predikat`, `const BATAS_SKS`, dan static counter `$jumlah` + `getJumlah()`) |
| `index.php` | 51 baris | 73 baris | **+22 baris** (penambahan output `BATAS_SKS`, `getJumlah()`, `Semester`, `Predikat::label()`, serta komentar `try...catch` pembuktian `readonly`) |

*Catatan: Dihitung menggunakan `wc -l` (jumlah baris kode termasuk baris kosong pemisah).*

## 2. Ringkasan Perubahan yang Diterapkan

1. **`declare(strict_types=1);`**: Diterapkan di bagian paling atas semua file untuk memastikan pemeriksaan tipe data berjalan ketat.
2. **Constructor Promotion (PHP 8.0+)**: Deklarasi properti dan assignment manual di `__construct()` pada `Mahasiswa` dan `Produk` digabung langsung ke dalam parameter constructor.
3. **`readonly` Property (PHP 8.1+)**: Properti `$nim` pada `Mahasiswa` diubah menjadi `public readonly string $nim` sehingga nilainya hanya dapat diisi sekali saat inisialisasi dan akan memicu `Error: Cannot modify readonly property` jika diubah (dibuktikan di komentar `try...catch` pada `index.php`).
4. **Konstanta & Static Counter**:
   - `public const BATAS_SKS = 24;`
   - `private static int $jumlah = 0;` yang bertambah di constructor (`self::$jumlah++;`) dan diakses melalui `Mahasiswa::getJumlah(): int`.
5. **Enum (PHP 8.1+)**:
   - `enum Semester: string` dengan kasus `Ganjil = 'ganjil'` dan `Genap = 'genap'`.
   - `enum Predikat` dengan kasus `Cumlaude`, `SangatMemuaskan`, `Memuaskan` serta method `label(): string` menggunakan ekspresi `match`.
