<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    /** @var array<int, array<string, mixed>> */
    private array $daftarPinjam = [];

    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        $record = [
            'anggota' => $anggota->nama,
            'buku' => $buku->judul,
            'waktu_pinjam' => date('Y-m-d H:i:s'),
        ];
        $this->daftarPinjam[] = $record;

        return "{$anggota->nama} meminjam buku \"{$buku->judul}\" pada {$record['waktu_pinjam']}";
    }

    /** @return array<int, array<string, mixed>> */
    public function getDaftarPinjam(): array
    {
        return $this->daftarPinjam;
    }
}
