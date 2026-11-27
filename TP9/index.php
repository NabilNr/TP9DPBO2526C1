<?php

require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$modul = $_GET['modul'] ?? 'kandidat';

if ($modul === 'lowongan') {
    $model = new TabelLowongan();
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $presenter->tambahLowongan(
                $_POST['judulPosisi'] ?? '',
                $_POST['departemen'] ?? '',
                $_POST['lokasiKerja'] ?? '',
                (int)($_POST['kuota'] ?? 1),
                $_POST['statusLowongan'] ?? 'Dibuka'
            );
        } elseif ($action === 'ubah') {
            $presenter->ubahLowongan(
                (int)($_POST['id'] ?? 0),
                $_POST['judulPosisi'] ?? '',
                $_POST['departemen'] ?? '',
                $_POST['lokasiKerja'] ?? '',
                (int)($_POST['kuota'] ?? 1),
                $_POST['statusLowongan'] ?? 'Dibuka'
            );
        } elseif ($action === 'hapus') {
            $presenter->hapusLowongan((int)($_POST['id'] ?? 0));
        }
    }

    $page = $_GET['page'] ?? 'list';
    if ($page === 'form') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        echo $presenter->tampilkanFormLowongan($id);
    } else {
        echo $presenter->tampilkanLowongan();
    }
} else {
    $model = new TabelKandidat();
    $view = new ViewKandidat();
    $presenter = new PresenterKandidat($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'tambah') {
            $presenter->tambahKandidat(
                $_POST['nama'] ?? '',
                $_POST['posisi'] ?? '',
                $_POST['domisili'] ?? '',
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'ubah') {
            $presenter->ubahKandidat(
                (int)($_POST['id'] ?? 0),
                $_POST['nama'] ?? '',
                $_POST['posisi'] ?? '',
                $_POST['domisili'] ?? '',
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'hapus') {
            $presenter->hapusKandidat((int)($_POST['id'] ?? 0));
        }
    }

    $page = $_GET['page'] ?? 'list';
    if ($page === 'form') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        echo $presenter->tampilkanFormKandidat($id);
    } else {
        echo $presenter->tampilkanKandidat();
    }
}