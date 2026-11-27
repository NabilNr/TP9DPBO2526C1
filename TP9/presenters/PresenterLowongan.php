<?php

require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = $lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudulPosisi());
        $departemen = htmlspecialchars($lowongan->getDepartemen());
        $lokasi = htmlspecialchars($lowongan->getLokasiKerja());
        $kuota = $lowongan->getKuota();
        $status = htmlspecialchars($lowongan->getStatusLowongan());
        $badgeClass = ($status === 'Dibuka') ? 'badge-open' : 'badge-closed';

        return "
        <tr>
            <td>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$kuota} Orang</td>
            <td><span class='badge {$badgeClass}'>{$status}</span></td>
            <td class='aksi-cell'>
                <a href='index.php?modul=lowongan&page=form&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='POST' action='index.php?modul=lowongan' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan {$judul}?');\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-hapus'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);
        $rowsHtml = '';

        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center; color: #667280; padding: 24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: index.php?modul=lowongan");
                exit();
            }
            $formData = [
                'id' => $lowongan->getId(),
                'judulPosisi' => $lowongan->getJudulPosisi(),
                'departemen' => $lowongan->getDepartemen(),
                'lokasiKerja' => $lowongan->getLokasiKerja(),
                'kuota' => $lowongan->getKuota(),
                'statusLowongan' => $lowongan->getStatusLowongan(),
            ];
            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", []);
    }

    public function tambahLowongan(string $judulPosisi, string $departemen, string $lokasiKerja, int $kuota, string $statusLowongan): void {
        $this->model->addLowongan(trim($judulPosisi), trim($departemen), trim($lokasiKerja), $kuota, $statusLowongan);
        header("Location: index.php?modul=lowongan");
        exit();
    }

    public function ubahLowongan(int $id, string $judulPosisi, string $departemen, string $lokasiKerja, int $kuota, string $statusLowongan): void {
        $this->model->updateLowongan($id, trim($judulPosisi), trim($departemen), trim($lokasiKerja), $kuota, $statusLowongan);
        header("Location: index.php?modul=lowongan");
        exit();
    }

    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
        header("Location: index.php?modul=lowongan");
        exit();
    }
}