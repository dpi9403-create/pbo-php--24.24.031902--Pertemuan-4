<?php

declare(strict_types=1);

namespace Pertemuan04;

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}

class Mahasiswa
{
    public const BATAS_SKS = 24;
    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Prodi: {$this->prodi}\n"
            . "Semester: " . ucfirst($this->semester->value) . "\n"
            . "IPK: " . number_format($this->ipk, 2);
    }

    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.51) {
            return Predikat::Cumlaude;
        }

        if ($this->ipk >= 3.01) {
            return Predikat::SangatMemuaskan;
        }

        return Predikat::Memuaskan;
    }
}
