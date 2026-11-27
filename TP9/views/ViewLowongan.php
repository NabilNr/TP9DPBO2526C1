<?php

require_once __DIR__ . '/KontrakViewLowongan.php';

class ViewLowongan implements KontrakViewLowongan {
    public function renderDaftar(string $rowsHtml, int $totalData): string {
        $template = file_get_contents(__DIR__ . '/../template/skin_lowongan.html');
        $template = str_replace('{{TABLE_ROWS}}', $rowsHtml, $template);
        $template = str_replace('{{TOTAL_DATA}}', (string)$totalData, $template);
        return $template;
    }

    public function renderForm(string $formTitle, string $action, array $formData = []): string {
        $template = file_get_contents(__DIR__ . '/../template/form_lowongan.html');
        $status = $formData['statusLowongan'] ?? 'Dibuka';
        
        $template = str_replace('{{FORM_TITLE}}', htmlspecialchars($formTitle), $template);
        $template = str_replace('{{ACTION}}', htmlspecialchars($action), $template);
        $template = str_replace('{{ID}}', htmlspecialchars((string)($formData['id'] ?? '')), $template);
        $template = str_replace('{{JUDUL_POSISI}}', htmlspecialchars($formData['judulPosisi'] ?? ''), $template);
        $template = str_replace('{{DEPARTEMEN}}', htmlspecialchars($formData['departemen'] ?? ''), $template);
        $template = str_replace('{{LOKASI_KERJA}}', htmlspecialchars($formData['lokasiKerja'] ?? ''), $template);
        $template = str_replace('{{KUOTA}}', htmlspecialchars((string)($formData['kuota'] ?? '')), $template);
        $template = str_replace('{{SELECTED_DIBUKA}}', $status === 'Dibuka' ? 'selected' : '', $template);
        $template = str_replace('{{SELECTED_DITUTUP}}', $status === 'Ditutup' ? 'selected' : '', $template);
        return $template;
    }
}