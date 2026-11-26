<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

// Nama: Okta Ramadhani | NIM: 24.24.032095

$buku = new Buku('Pemrograman Berorientasi Objek PHP', 'Okta Ramadhani');
$anggota = new Anggota('Okta Ramadhani');

echo $buku->info() . "\n";
echo $anggota->info() . "\n";

$layananPinjam = new Peminjaman();
echo $layananPinjam->pinjam($anggota, $buku) . "\n";
