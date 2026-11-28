<?php
require_once __DIR__ . '/../models/Barang.php';

class BarangController
{
    private Barang $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Barang($pdo);
    }

    /**
     * Validasi input form. Mengembalikan array error, kosong jika valid.
     */
    public function validasi(array $input, ?int $idEdit = null): array
    {
        $errors = [];

        $kode = trim($input['kode_barang'] ?? '');
        $nama = trim($input['nama_barang'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $kondisi = trim($input['kondisi'] ?? '');
        $jumlah = $input['jumlah'] ?? '';
        $tanggal = trim($input['tanggal_masuk'] ?? '');

        if ($kode === '') {
            $errors[] = 'Kode barang wajib diisi.';
        } elseif ($this->model->kodeSudahAda($kode, $idEdit)) {
            $errors[] = 'Kode barang sudah digunakan.';
        }

        if ($nama === '') {
            $errors[] = 'Nama barang wajib diisi.';
        }

        if ($kategori === '') {
            $errors[] = 'Kategori wajib dipilih.';
        }

        if (!preg_match('/^\d+$/', (string) $jumlah)) {
            $errors[] = 'Jumlah harus bilangan bulat dan tidak boleh negatif.';
        }

        if (!in_array($kondisi, ['Baik', 'Rusak'], true)) {
            $errors[] = 'Kondisi wajib dipilih (Baik atau Rusak).';
        }

        if ($tanggal === '') {
            $errors[] = 'Tanggal masuk wajib diisi.';
        } elseif ($tanggal > date('Y-m-d')) {
            $errors[] = 'Tanggal masuk tidak boleh di masa depan.';
        }

        return $errors;
    }

    /**
     * Mengambil dan menyiapkan data dari form.
     */
    public function ambilInput(array $post): array
    {
        return [
            'kode_barang'   => trim($post['kode_barang'] ?? ''),
            'nama_barang'   => trim($post['nama_barang'] ?? ''),
            'kategori'      => trim($post['kategori'] ?? ''),
            'jumlah'        => (int) ($post['jumlah'] ?? 0),
            'kondisi'       => trim($post['kondisi'] ?? ''),
            'tanggal_masuk' => trim($post['tanggal_masuk'] ?? ''),
            'keterangan'    => trim($post['keterangan'] ?? '') ?: null,
        ];
    }
        /**
     * Simpan data baru, atau perbarui jika ada id.
     */
    public function simpan(array $post): array
    {
        $id     = (int) ($post['id'] ?? 0);
        $idEdit = $id > 0 ? $id : null;

        $errors = $this->validasi($post, $idEdit);
        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $data = $this->ambilInput($post);

        if ($idEdit !== null) {
            $this->model->ubah($idEdit, $data);
            $pesan = 'Data barang berhasil diperbarui.';
        } else {
            $this->model->tambah($data);
            $pesan = 'Data barang berhasil ditambahkan.';
        }

        return ['ok' => true, 'errors' => [], 'pesan' => $pesan];
    }

    public function hapus(int $id): bool
    {
        return $this->model->hapus($id);
    }

    public function cariById(int $id): ?array
    {
        return $this->model->cariById($id);
    }

    /**
     * Mengambil data tabel dan statistik sesuai filter.
     */
    public function ambilData(array $filter): array
    {
        return [
            'rows'      => $this->model->cari($filter),
            'statistik' => $this->model->statistik(),
        ];
    }
}