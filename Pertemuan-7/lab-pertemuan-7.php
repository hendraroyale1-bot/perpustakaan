<?php
// LAB 7 - Trait (bagian namespace & Composer dikerjakan lokal di Laragon,
//                    kirim tautan repositori GitHub pada kolom tautan)
// Spesifikasi:
//  - trait Timestampable: touch(): void (isi createdAt), getCreatedAt(): ?string
//  - Buku(string $judul) dan Anggota(string $nama) memakai Timestampable

trait Timestampable
{
    private ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

class Buku
{
    use Timestampable;

    public function __construct(public string $judul)
    {
        $this->touch();
    }
}

class Anggota
{
    use Timestampable;

    public function __construct(public string $nama)
    {
        $this->touch();
    }
}

// Uji coba program
$buku = new Buku('Laskar Pelangi');
$anggota = new Anggota('Rizky Pratama');

echo "Buku: {$buku->judul} | Dibuat pada: " . ($buku->getCreatedAt() ?? '-') . "\n";
echo "Anggota: {$anggota->nama} | Terdaftar pada: " . ($anggota->getCreatedAt() ?? '-') . "\n";