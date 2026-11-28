<?php
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

$isEdit   = !empty($edit['id']);
$baris    = $data['rows'];
$stat     = $data['statistik'];
$kategori = ['Furniture', 'Elektronik', 'ATK', 'Kebersihan', 'Lainnya'];
$errors   = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <h3 class="mb-4">Sistem Inventaris Kelas</h3>

    <?php if (!empty($pesan)): ?>
        <div class="alert alert-success"><?= e($pesan) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Data belum tersimpan:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <small class="text-muted">Jenis Barang</small>
                <h4 class="mb-0"><?= e($stat['jenis']) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <small class="text-muted">Total Unit</small>
                <h4 class="mb-0"><?= e($stat['total']) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <small class="text-muted">Unit Baik</small>
                <h4 class="mb-0 text-success"><?= e($stat['baik']) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <small class="text-muted">Unit Rusak</small>
                <h4 class="mb-0 text-danger"><?= e($stat['rusak']) ?></h4>
            </div>
        </div>
    </div>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $isEdit ? 'Edit Barang' : 'Tambah Barang' ?>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" maxlength="10"
                               value="<?= e($edit['kode_barang'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" maxlength="100"
                               value="<?= e($edit['nama_barang'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= e($k) ?>" <?= (($edit['kategori'] ?? '') === $k) ? 'selected' : '' ?>>
                                    <?= e($k) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="0" step="1"
                               value="<?= e($edit['jumlah'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Kondisi</label>
                        <?php foreach (['Baik', 'Rusak'] as $k): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kondisi" id="k<?= $k ?>"
                                       value="<?= $k ?>" <?= (($edit['kondisi'] ?? 'Baik') === $k) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="k<?= $k ?>"><?= $k ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control"
                               max="<?= date('Y-m-d') ?>"
                               value="<?= e($edit['tanggal_masuk'] ?? '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                        <textarea name="keterangan" class="form-control" rows="2"><?= e($edit['keterangan'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <?php if ($isEdit): ?>
                        <a href="index.php" class="btn btn-outline-dark">Batal Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card mb-4">
        <div class="card-header">Pencarian & Filter</div>
        <div class="card-body">
            <form method="GET" action="index.php">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Cari nama barang"
                               value="<?= e($filter['nama'] ?? $_GET['nama'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="kategori" class="form-select">
                            <option value="">Semua kategori</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= e($k) ?>" <?= (($_GET['kategori'] ?? '') === $k) ? 'selected' : '' ?>>
                                    <?= e($k) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="kondisi" class="form-select">
                            <option value="">Semua kondisi</option>
                            <option value="Baik"   <?= (($_GET['kondisi'] ?? '') === 'Baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak"  <?= (($_GET['kondisi'] ?? '') === 'Rusak') ? 'selected' : '' ?>>Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tgl_dari" class="form-control" title="Dari tanggal"
                               value="<?= e($_GET['tgl_dari'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tgl_sampai" class="form-control" title="Sampai tanggal"
                               value="<?= e($_GET['tgl_sampai'] ?? '') ?>">
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-primary w-100">Cari</button>
                    </div>
                    <div class="col-md-3">
                        <select name="urut" class="form-select">
                            <option value="">Urutan default</option>
                            <option value="nama_asc"    <?= (($_GET['urut'] ?? '') === 'nama_asc') ? 'selected' : '' ?>>Nama A–Z</option>
                            <option value="nama_desc"   <?= (($_GET['urut'] ?? '') === 'nama_desc') ? 'selected' : '' ?>>Nama Z–A</option>
                            <option value="jumlah_desc" <?= (($_GET['urut'] ?? '') === 'jumlah_desc') ? 'selected' : '' ?>>Jumlah terbanyak</option>
                            <option value="jumlah_asc"  <?= (($_GET['urut'] ?? '') === 'jumlah_asc') ? 'selected' : '' ?>>Jumlah tersedikit</option>
                            <option value="terbaru"     <?= (($_GET['urut'] ?? '') === 'terbaru') ? 'selected' : '' ?>>Tanggal terbaru</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php" class="btn btn-outline-secondary w-100">Reset Filter</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tanggal Masuk</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($baris)): ?>
                        <tr><td colspan="9" class="text-center text-muted">Tidak ada data.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($baris as $b): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($b['kode_barang']) ?></td>
                            <td><?= e($b['nama_barang']) ?></td>
                            <td><?= e($b['kategori']) ?></td>
                            <td><?= e($b['jumlah']) ?></td>
                            <td>
                                <span class="badge <?= $b['kondisi'] === 'Baik' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= e($b['kondisi']) ?>
                                </span>
                            </td>
                            <td><?= e($b['tanggal_masuk']) ?></td>
                            <td><?= e($b['keterangan']) ?></td>
                            <td class="text-nowrap">
                                <a href="index.php?aksi=edit&id=<?= (int) $b['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="index.php" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>