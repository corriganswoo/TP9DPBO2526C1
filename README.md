# TP9DPBO2526C...
TUGAS PRAKTIKUM 9 DPBO MVP PHP Irsyad Afif Musyaffa (2508023) Ilmu Komputer C1 Universitas Pendidikan Indonesia

Aplikasi berbasis web untuk mengelola data **Kandidat** dan **Lowongan Pekerjaan** di divisi HR. Aplikasi ini dibangun menggunakan **PHP Native** dan **MySQL** dengan menerapkan arsitektur **MVP (Model-View-Presenter)** edisi **Strict Passive View (*Dumb View*)**.

## JANJI
Saya Irsyad Afif Musyaffa dengan NIM 2508023 mengerjakan evaluasi Tugas Praktikum 9 dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya, maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## 🚀 Fitur Utama

* **CRUD Kandidat**: Create, Read, Update, dan Delete data pelamar kerja (terurut otomatis berdasarkan skor tes tertinggi).
* **CRUD Lowongan**: Create, Read, Update, dan Delete data posisi lowongan pekerjaan beserta kuota dan statusnya.
* **Navigasi Modul**: Perpindahan halaman daftar Kandidat dan Lowongan menggunakan tab menu dan parameter `?page=`.
* **Strict Passive View**: Layer View dibuat 100% pasif tanpa iterasi (`foreach`), tanpa perhitungan (`count()`), dan tidak mengenal objek Model.
* **Interface Contracts**: Penerapan kontrak (`interface`) pada setiap lapisan MVP agar ketergantungan antar-komponen tetap rendah (*decoupled*).

## 📂 Desain & Struktur Program

Program memisahkan kode ke dalam tiga lapisan utama sesuai pola **MVP Strict Passive View**:

1. **Model**: Bertanggung jawab atas koneksi database, eksekusi query SQL, dan pemetaan data ke objek entitas.
2. **View**: Bertanggung jawab menampilkan antarmuka HTML ke pengguna secara pasif dengan mengganti token *placeholder*.
3. **Presenter**: Bertanggung jawab sebagai pusat kendali yang menghubungkan Model dan View, merakit baris tabel HTML, serta menjalankan logika aplikasi.

### Struktur Folder
```text
TP9DPB02526C.../
│
├── mvp_db.sql                             # File skema & data awal database
├── README.md                              # Dokumentasi proyek
├── dokumentasi/                           # Folder video screenrecord demo program
│
└── project/
    ├── index.php                          # Entry point & Routing utama
    │
    ├── models/                            # Layer Data Access & Interface Model
    │   ├── DB.php
    │   ├── KontrakModel.php
    │   ├── KontrakModelLowongan.php
    │   ├── TabelKandidat.php
    │   ├── TabelLowongan.php
    │   ├── Kandidat.php
    │   └── Lowongan.php
    │
    ├── presenters/                        # Layer Logika Bisnis & Interface Presenter
    │   ├── KontrakPresenter.php
    │   ├── KontrakPresenterLowongan.php
    │   ├── PresenterKandidat.php
    │   └── PresenterLowongan.php
    │
    ├── views/                             # Layer Rendering Pasif & Interface View
    │   ├── KontrakView.php
    │   ├── KontrakViewLowongan.php
    │   ├── ViewKandidat.php
    │   └── ViewLowongan.php
    │
    └── template/                          # File Antarmuka HTML Murni (Skin)
        ├── skin.html
        ├── form.html
        ├── skin_lowongan.html
        └── form_lowongan.html
```

## 🔄 Alur Program (Program Flow)

1. **Inisialisasi**: Pengguna membuka `project/index.php`.
2. **Routing**: Sistem memeriksa parameter URL `?page=` (atau input hidden `page` saat `POST`).
   * Jika `page=lowongan`, sistem memuat komponen MVP Lowongan.
   * Jika kosong atau `page=kandidat`, sistem memuat komponen MVP Kandidat.
3. **Read (Tampil Data)**:
   * `index.php` memanggil `Presenter->tampilkan...()`.
   * `Presenter` meminta daftar entitas ke `Model`.
   * `Model` menjalankan query `SELECT` ke database dan mengembalikan array objek entitas.
   * `Presenter` menghitung total data dan merakit potongan HTML baris tabel (`<tr>...</tr>`), lalu mengirimkannya ke `View`.
   * `View` membaca file HTML dari folder `template/`, mengganti *placeholder* (`{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}`), lalu merender halaman.
4. **Create / Update / Delete (Aksi)**:
   * Form mengirim data via `POST` ke `index.php`.
   * `index.php` membaca `$_POST['action']` (`tambah`, `ubah`, atau `hapus`) dan meneruskannya ke `Presenter`.
   * `Presenter` memerintahkan `Model` mengeksekusi *prepared statement* ke database.
   * Setelah selesai, halaman di-*redirect* kembali ke daftar tabel utama.

## 💿 Penjelasan Struktur Program

### 📂 1. Root Folder & Dokumentasi
Folder utama repositori yang menyimpan konfigurasi database, dokumentasi, dan direktori aplikasi utama.

* **📄 `mvp_db.sql`**
  * **Fungsi:** Skema & Data Awal Database.
  * **Analogi:** **"Cetak Biru"**.
  * **Tugas:** Berisi perintah SQL untuk membuat database `mvp_kandidat_db` beserta tabel `kandidat` dan `lowongan` lengkap dengan data awalnya.
* **📄 `README.md`**
  * **Fungsi:** Dokumentasi Proyek.
  * **Tugas:** Menjelaskan desain arsitektur MVP, struktur direktori, alur kerja program, serta preview demo aplikasi.
* **📁 `dokumentasi/`**
  * **Fungsi:** Penyimpanan Media Demo.
  * **Tugas:** Menyimpan rekaman layar (*screenrecord*) yang mendemonstrasikan seluruh fitur CRUD pada modul Kandidat dan Lowongan.
* **📄 `project/index.php`**
  * **Fungsi:** Entry Point Utama (Router).
  * **Analogi:** **"Resepsionis / Penjaga Pintu"**.
  * **Tugas:** Menerima semua request `GET` dan `POST` dari browser, memeriksa halaman aktif (`?page=kandidat` atau `?page=lowongan`), dan meneruskan aksi ke Presenter yang sesuai.

---

### 📂 2. Folder `project/models/` (Layer Data)
Folder ini adalah **"Gudang Data"**. Fokus mengurus koneksi database, query SQL, dan pemetaan struktur objek tanpa tahu menahu soal tampilan HTML.

* **📄 `DB.php`**
  * **Fungsi:** Wrapper Koneksi Database (PDO).
  * **Tugas:** Membuka koneksi ke MySQL dan menyediakan helper `executeQuery()` dengan *prepared statement* agar aman dari SQL Injection.
* **📄 `Kandidat.php`**
  * **Fungsi:** Entity / Domain Object Class untuk Kandidat.
  * **Analogi:** **"Kotak Penyimpanan Kandidat"**.
  * **Tugas:** Menampung atribut data pelamar (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) beserta *getter* dan *setter*-nya.
* **📄 `Lowongan.php`**
  * **Fungsi:** Entity / Domain Object Class untuk Lowongan.
  * **Analogi:** **"Kotak Penyimpanan Lowongan"**.
  * **Tugas:** Menampung atribut data lowongan (`id`, `judulPosisi`, `departemen`, `lokasiKerja`, `kuota`, `status`) beserta *getter* dan *setter*-nya.
* **📄 `TabelKandidat.php`**
  * **Fungsi:** Data Access Object (DAO) tabel `kandidat`.
  * **Analogi:** **"Petugas Gudang Kandidat"**.
  * **Tugas:** Menjalankan operasi query `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada tabel `kandidat` serta memetakan hasilnya menjadi objek `Kandidat`.
* **📄 `TabelLowongan.php`**
  * **Fungsi:** Data Access Object (DAO) tabel `lowongan`.
  * **Analogi:** **"Petugas Gudang Lowongan"**.
  * **Tugas:** Menjalankan operasi query `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada tabel `lowongan` serta memetakan hasilnya menjadi objek `Lowongan`.
* **📄 `KontrakModel.php`**
  * **Fungsi:** Interface Model Kandidat.
  * **Analogi:** **"Daftar Tugas Gudang Kandidat"**.
  * **Tugas:** Menetapkan kontrak method CRUD wajib (`getAllKandidat`, `getKandidatById`, `addKandidat`, `updateKandidat`, `deleteKandidat`) yang harus diimplementasikan oleh `TabelKandidat`.
* **📄 `KontrakModelLowongan.php`**
  * **Fungsi:** Interface Model Lowongan.
  * **Analogi:** **"Daftar Tugas Gudang Lowongan"**.
  * **Tugas:** Menetapkan kontrak method CRUD wajib (`getAllLowongan`, `getLowonganById`, `addLowongan`, `updateLowongan`, `deleteLowongan`) yang harus diimplementasikan oleh `TabelLowongan`.

---

### 📂 3. Folder `project/presenters/` (Layer Logika Bisnis & Presentasi)
Folder ini adalah **"Pusat Kendali"**. Model dan View tidak pernah berkomunikasi langsung; seluruh alur data dikoordinasikan oleh Presenter.

* **📄 `PresenterKandidat.php`**
  * **Fungsi:** Presenter utama modul Kandidat.
  * **Analogi:** **"Koordinator Modul Kandidat"**.
  * **Tugas:** Mengambil data dari `KontrakModel`, menghitung total pelamar, merakit markup HTML baris `<tr>` via `buildRowHtml()`, memproses aksi tambah/ubah/hapus, dan mengirim hasil akhir ke `KontrakView`.
* **📄 `PresenterLowongan.php`**
  * **Fungsi:** Presenter utama modul Lowongan.
  * **Analogi:** **"Koordinator Modul Lowongan"**.
  * **Tugas:** Mengambil data dari `KontrakModelLowongan`, menghitung total lowongan, merakit markup HTML baris `<tr>` beserta badge status, memproses aksi CRUD, dan mengirim hasil ke `KontrakViewLowongan`.
* **📄 `KontrakPresenter.php`**
  * **Fungsi:** Interface Presenter Kandidat.
  * **Analogi:** **"SOP Kerja Kandidat"**.
  * **Tugas:** Mendefinisikan method tampilan (`tampilkanKandidat`, `tampilkanFormKandidat`) dan aksi CRUD (`tambahKandidat`, `ubahKandidat`, `hapusKandidat`) yang dapat dipanggil oleh router.
* **📄 `KontrakPresenterLowongan.php`**
  * **Fungsi:** Interface Presenter Lowongan.
  * **Analogi:** **"SOP Kerja Lowongan"**.
  * **Tugas:** Mendefinisikan method tampilan (`tampilkanLowongan`, `tampilkanFormLowongan`) dan aksi CRUD (`tambahLowongan`, `ubahLowongan`, `hapusLowongan`) yang dapat dipanggil oleh router.

---

### 📂 4. Folder `project/views/` (Layer Rendering Pasif)
Folder ini adalah **"Pencetak Tampilan"**. Tidak ada query database, tidak ada `foreach`, dan tidak ada `count()` di dalam folder ini.

* **📄 `ViewKandidat.php`**
  * **Fungsi:** Passive View Renderer untuk Kandidat.
  * **Tugas:** Membaca `skin.html` atau `form.html`, lalu mengganti seluruh token *placeholder* (seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{NAMA}}`) menggunakan `str_replace()`.
* **📄 `ViewLowongan.php`**
  * **Fungsi:** Passive View Renderer untuk Lowongan.
  * **Tugas:** Membaca `skin_lowongan.html` atau `form_lowongan.html`, lalu mengganti seluruh token *placeholder* (seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{JUDUL_POSISI}}`) menggunakan `str_replace()`.
* **📄 `KontrakView.php`**
  * **Fungsi:** Interface View Kandidat.
  * **Tugas:** Menetapkan kontrak method standar `renderDaftar()` dan `renderForm()` untuk tampilan modul Kandidat.
* **📄 `KontrakViewLowongan.php`**
  * **Fungsi:** Interface View Lowongan.
  * **Tugas:** Menetapkan kontrak method standar `renderDaftar()` dan `renderForm()` untuk tampilan modul Lowongan.

---

### 📂 5. Folder `project/template/` (Skin / UI)
Folder ini berisi **HTML & CSS Murni** sebagai kerangka visual halaman tanpa kode PHP di dalamnya.

* **📄 `skin.html`**
  * **Fungsi:** Kerangka halaman daftar data (Tabel) Kandidat.
  * **Fitur:** Menampilkan tab navigasi, tabel daftar kandidat dengan placeholder `{{TABLE_ROWS}}`, serta ringkasan jumlah kandidat `{{TOTAL_DATA}}`.
* **📄 `form.html`**
  * **Fungsi:** Kerangka halaman formulir (Tambah & Ubah) Kandidat.
  * **Fitur:** Menyediakan input form dengan placeholder (`{{NAMA}}`, `{{POSISI}}`, `{{DOMISILI}}`, `{{SKOR_TES}}`, `{{PENGALAMAN_TAHUN}}`) untuk fitur *pre-fill* saat Edit data.
* **📄 `skin_lowongan.html`**
  * **Fungsi:** Kerangka halaman daftar data (Tabel) Lowongan.
  * **Fitur:** Menampilkan tab navigasi, tabel daftar lowongan dengan placeholder `{{TABLE_ROWS}}`, serta ringkasan total lowongan `{{TOTAL_DATA}}`.
* **📄 `form_lowongan.html`**
  * **Fungsi:** Kerangka halaman formulir (Tambah & Ubah) Lowongan.
  * **Fitur:** Menyediakan input form dan dropdown status dengan placeholder (`{{JUDUL_POSISI}}`, `{{DEPARTEMEN}}`, `{{LOKASI_KERJA}}`, `{{KUOTA}}`, `{{SELECTED_DIBUKA}}`, `{{SELECTED_DITUTUP}}`) untuk fitur *pre-fill* saat Edit data.


## 📸 Demo



https://github.com/user-attachments/assets/98163916-c240-4c37-a654-dc6fb9cdc906

