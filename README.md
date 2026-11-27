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
   - `ViewKandidat` & `ViewLowongan`: Kelas pasif yang hanya memuat template HTML (`skin.html`, `form.html`, `skin_lowongan.html`, `form_lowongan.html`) dan mengganti token placeholder. Bebas dari iterasi, perhitungan, maupun ketergantungan pada *Entity/Model*.

3. **Presenter (`presenters/`)**:
   - `KontrakPresenter` & `KontrakPresenterLowongan`: *Interface* kontrak interaksi antara `index.php`, `Model`, dan `View`.
   - `PresenterKandidat` & `PresenterLowongan`: Mengambil data dari Model, menghitung total data, merakit elemen baris HTML, memvalidasi data form saat edit, serta menangani aksi `tambah`, `ubah`, dan `hapus`.

## Alur Program
1. Pengguna mengakses `index.php`
2. `index.php` menginisiasi pasangan `Model`, `View`, dan `Presenter` yang sesuai.
3. **Alur Read**: `Presenter` memanggil `getAll...()` dari `Model`, menghitung jumlah data, menyusun string HTML baris tabel, dan mengirimkannya ke `View::renderDaftar()`.
4. **Alur Create & Update**: Saat parameter `?page=form` diakses (dengan atau tanpa `?id=`), `Presenter` menyiapkan data *prefill* (jika edit) lalu memanggil `View::renderForm()`. Saat form dikirim via `POST`, `index.php` meneruskan input ke method `tambah...()` atau `ubah...()` pada `Presenter`, yang menyimpannya melalui `Model` lalu melakukan *redirect* ke halaman daftar.
5. **Alur Delete**: Saat tombol Hapus diklik, request `POST` (`action=hapus`) diteruskan ke `Presenter::hapus...()`, menghapus record via `Model::delete...()`, dan me-*refresh* halaman daftar.

## DOKUMENTASI


https://github.com/user-attachments/assets/c974604f-a221-4943-8a18-86b44ca70058

