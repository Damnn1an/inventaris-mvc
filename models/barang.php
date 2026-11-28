<?php
require_once __DIR__ . '/../config/database.php';

class Barang
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function semua(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM barang ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function cariById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM barang WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $hasil = $stmt->fetch();
        return $hasil ?: null;
    }

    public function kodeSudahAda(string $kode, ?int $kecualiId = null): bool
    {
        $sql    = "SELECT COUNT(*) FROM barang WHERE kode_barang = :kode";
        $params = [':kode' => $kode];

        if ($kecualiId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $kecualiId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function tambah(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO barang
                (kode_barang, nama_barang, kategori, jumlah, kondisi, tanggal_masuk, keterangan)
             VALUES
                (:kode, :nama, :kategori, :jumlah, :kondisi, :tanggal, :keterangan)"
        );

        return $stmt->execute([
            ':kode'       => $data['kode_barang'],
            ':nama'       => $data['nama_barang'],
            ':kategori'   => $data['kategori'],
            ':jumlah'     => $data['jumlah'],
            ':kondisi'    => $data['kondisi'],
            ':tanggal'    => $data['tanggal_masuk'],
            ':keterangan' => $data['keterangan'],
        ]);
    }

    public function ubah(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE barang
             SET kode_barang   = :kode,
                 nama_barang   = :nama,
                 kategori      = :kategori,
                 jumlah        = :jumlah,
                 kondisi       = :kondisi,
                 tanggal_masuk = :tanggal,
                 keterangan    = :keterangan
             WHERE id = :id"
        );

        return $stmt->execute([
            ':kode'       => $data['kode_barang'],
            ':nama'       => $data['nama_barang'],
            ':kategori'   => $data['kategori'],
            ':jumlah'     => $data['jumlah'],
            ':kondisi'    => $data['kondisi'],
            ':tanggal'    => $data['tanggal_masuk'],
            ':keterangan' => $data['keterangan'],
            ':id'         => $id,
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM barang WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
        public function cari(array $f): array
    {
        $where  = [];
        $params = [];

        if (($f['nama'] ?? '') !== '') {
            $where[] = "nama_barang LIKE :nama";
            $params[':nama'] = '%' . $f['nama'] . '%';
        }
        if (($f['kategori'] ?? '') !== '') {
            $where[] = "kategori = :kategori";
            $params[':kategori'] = $f['kategori'];
        }
        if (($f['kondisi'] ?? '') !== '') {
            $where[] = "kondisi = :kondisi";
            $params[':kondisi'] = $f['kondisi'];
        }
        if (($f['tgl_dari'] ?? '') !== '') {
            $where[] = "tanggal_masuk >= :dari";
            $params[':dari'] = $f['tgl_dari'];
        }
        if (($f['tgl_sampai'] ?? '') !== '') {
            $where[] = "tanggal_masuk <= :sampai";
            $params[':sampai'] = $f['tgl_sampai'];
        }

        $sql = "SELECT * FROM barang";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY " . $this->urutan($f['urut'] ?? '');

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Urutan hanya boleh dari daftar aman (whitelist), tidak langsung dari input user.
     */
    private function urutan(string $pilihan): string
    {
        $daftar = [
            'nama_asc'    => 'nama_barang ASC',
            'nama_desc'   => 'nama_barang DESC',
            'jumlah_asc'  => 'jumlah ASC',
            'jumlah_desc' => 'jumlah DESC',
            'terbaru'     => 'tanggal_masuk DESC',
        ];
        return $daftar[$pilihan] ?? 'id DESC';
    }

    public function statistik(): array
    {
        $sql = "SELECT
                    COUNT(*) AS jenis,
                    COALESCE(SUM(jumlah), 0) AS total,
                    COALESCE(SUM(CASE WHEN kondisi = 'Baik' THEN jumlah ELSE 0 END), 0) AS baik,
                    COALESCE(SUM(CASE WHEN kondisi = 'Rusak' THEN jumlah ELSE 0 END), 0) AS rusak
                FROM barang";
        return $this->pdo->query($sql)->fetch();
    }
}