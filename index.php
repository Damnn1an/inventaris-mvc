<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/BarangController.php';

$controller = new BarangController($pdo);
$aksi       = $_REQUEST['aksi'] ?? 'index';
$errors     = [];
$edit       = [];

switch ($aksi) {
    case 'simpan':
        $hasil = $controller->simpan($_POST);
        if ($hasil['ok']) {
            header('Location: index.php?status=' . urlencode($hasil['pesan']));
            exit;
        }
        $errors = $hasil['errors'];
        // formnya tetap keisi dengan data yang baru elowh kirim
        $edit = $_POST;
        break;

    case 'edit':
        $edit = $controller->cariById((int) ($_GET['id'] ?? 0)) ?? [];
        break;

    case 'hapus':
        $ok = $controller->hapus((int) ($_POST['id'] ?? 0));
        $pesan = $ok ? 'Data barang berhasil dihapus.' : 'Gagal menghapus data.';
        header('Location: index.php?status=' . urlencode($pesan));
        exit;
}

$pesan = $_GET['status'] ?? null;

$filter = [
    'nama'       => trim($_GET['nama'] ?? ''),
    'kategori'   => $_GET['kategori'] ?? '',
    'kondisi'    => $_GET['kondisi'] ?? '',
    'tgl_dari'   => $_GET['tgl_dari'] ?? '',
    'tgl_sampai' => $_GET['tgl_sampai'] ?? '',
    'urut'       => $_GET['urut'] ?? '',
];

$data = $controller->ambilData($filter);

require __DIR__ . '/views/index.php';