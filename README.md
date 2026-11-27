# JANJI
Saya Khalifa Nabil Nur mengerjakan evaluasi Tugas Praktikum 9 dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya, maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## PENJELASAN
1. **Model (`models/`)**:
   - `DB`: Mengelola koneksi PDO ke database `db_mvp_kandidat` dan eksekusi *prepared statement*.
   - `Kandidat` & `Lowongan`: *Entity class* murni yang merepresentasikan atribut baris tabel.
   - `KontrakModel` & `KontrakModelLowongan`: *Interface* yang mendefinisikan operasi CRUD ke database.
   - `TabelKandidat` & `TabelLowongan`: Implementasi konkret query SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) menggunakan *prepared statement*.

2. **View (`views/` & `template/`)**:
   - `KontrakView` & `KontrakViewLowongan`: *Interface* kontrak rendering tampilan daftar dan form.
   - `ViewKandidat` & `ViewLowongan`: Kelas pasif yang hanya memuat template HTML (`skin.html`, `form.html`, `skin_lowongan.html`, `form_lowongan.html`) dan mengganti token placeholder (`{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, dll.). Bebas dari iterasi (`foreach`), perhitungan (`count()`), maupun ketergantungan pada *Entity/Model*.

3. **Presenter (`presenters/`)**:
   - `KontrakPresenter` & `KontrakPresenterLowongan`: *Interface* kontrak interaksi antara `index.php`, `Model`, dan `View`.
   - `PresenterKandidat` & `PresenterLowongan`: Mengambil data dari Model, menghitung total data, merakit elemen baris HTML `<tr>...</tr>`, memvalidasi data form *prefill* saat edit, serta menangani aksi `tambah`, `ubah`, dan `hapus`.

## Alur Program
