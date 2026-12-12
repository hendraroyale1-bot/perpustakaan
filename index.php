<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Buku;
use App\Models\Anggota;
use App\Services\Peminjaman;

$buku1 = new Buku('Bumi Manusia', 'Pramoedya Ananta Toer');
$anggota1 = new Anggota('Rizky Pratama', '24.24.032829');
$transaksi = new Peminjaman($anggota1, $buku1);

echo "Data Buku: {$buku1->judul} (Input: {$buku1->getCreatedAt()})\n";
echo "Data Anggota: {$anggota1->nama} (Daftar: {$anggota1->getCreatedAt()})\n";
echo "Log Transaksi: " . $transaksi->info() . "\n";
