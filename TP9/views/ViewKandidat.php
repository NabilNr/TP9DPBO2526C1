<?php

require_once __DIR__ . '/KontrakView.php';

class ViewKandidat implements KontrakView {
    public function renderDaftar(string $rowsHtml, int $totalData): string {
        $template = file_get_contents(__DIR__ . '/../template/skin.html');
        $template = str_replace('{{TABLE_ROWS}}', $rowsHtml, $template);
        $template = str_replace('{{TOTAL_DATA}}', (string)$totalData, $template);
        return $template;
    }

    public function renderForm(string $formTitle, string $action, array $formData = []): string {
        $template = file_get_contents(__DIR__ . '/../template/form.html');
        $template = str_replace('{{FORM_TITLE}}', htmlspecialchars($formTitle), $template);
        $template = str_replace('{{ACTION}}', htmlspecialchars($action), $template);
        $template = str_replace('{{ID}}', htmlspecialchars((string)($formData['id'] ?? '')), $template);
        $template = str_replace('{{NAMA}}', htmlspecialchars($formData['nama'] ?? ''), $template);
        $template = str_replace('{{POSISI}}', htmlspecialchars($formData['posisi'] ?? ''), $template);
        $template = str_replace('{{DOMISILI}}', htmlspecialchars($formData['domisili'] ?? ''), $template);
        $template = str_replace('{{SKOR_TES}}', htmlspecialchars((string)($formData['skorTes'] ?? '')), $template);
        $template = str_replace('{{PENGALAMAN_TAHUN}}', htmlspecialchars((string)($formData['pengalamanTahun'] ?? '')), $template);
        return $template;
    }
}