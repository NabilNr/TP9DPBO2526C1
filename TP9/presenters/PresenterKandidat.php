<?php

require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterKandidat implements KontrakPresenter {
    private KontrakModel $model;
    private KontrakView $view;

    public function __construct(KontrakModel $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Kandidat $kandidat): string {
        $id = $kandidat->getId();
        $nama = htmlspecialchars($kandidat->getNama());
        $posisi = htmlspecialchars($kandidat->getPosisi());
        $domisili = htmlspecialchars($kandidat->getDomisili());
        $skorTes = $kandidat->getSkorTes();
        $pengalaman = $kandidat->getPengalamanTahun();

        return "
        <tr>
            <td>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td>{$posisi}</td>
            <td>{$domisili}</td>
            <td>{$skorTes}/100</td>
            <td>{$pengalaman} Tahun</td>
            <td class='aksi-cell'>
                <a href='index.php?modul=kandidat&page=form&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='POST' action='index.php?modul=kandidat' style='display:inline;' onsubmit=\"return confirm('Hapus data kandidat {$nama}?');\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-hapus'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanKandidat(): string {
        $listKandidat = $this->model->getAllKandidat();
        $totalKandidat = count($listKandidat);
        $rowsHtml = '';

        if (empty($listKandidat)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center; color: #667280; padding: 24px;">Belum ada data kandidat.</td></tr>';
        } else {
            $no = 1;
            foreach ($listKandidat as $kandidat) {
                $rowsHtml .= $this->buildRowHtml($no, $kandidat);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalKandidat);
    }

    public function tampilkanFormKandidat(?int $id = null): string {
        if ($id !== null) {
            $kandidat = $this->model->getKandidatById($id);
            if ($kandidat === null) {
                header("Location: index.php?modul=kandidat");
                exit();
            }
            $formData = [
                'id' => $kandidat->getId(),
                'nama' => $kandidat->getNama(),
                'posisi' => $kandidat->getPosisi(),
                'domisili' => $kandidat->getDomisili(),
                'skorTes' => $kandidat->getSkorTes(),
                'pengalamanTahun' => $kandidat->getPengalamanTahun(),
            ];
            return $this->view->renderForm("Ubah Data Kandidat", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Kandidat Baru", "tambah", []);
    }

    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $this->model->addKandidat(trim($nama), trim($posisi), trim($domisili), $skorTes, $pengalamanTahun);
        header("Location: index.php?modul=kandidat");
        exit();
    }

    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $this->model->updateKandidat($id, trim($nama), trim($posisi), trim($domisili), $skorTes, $pengalamanTahun);
        header("Location: index.php?modul=kandidat");
        exit();
    }

    public function hapusKandidat(int $id): void {
        $this->model->deleteKandidat($id);
        header("Location: index.php?modul=kandidat");
        exit();
    }
}