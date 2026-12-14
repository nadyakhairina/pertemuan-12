## Pertemuan 12: Pola MVC Sederhana Berbasis OOP

### Identitas Mahasiswa
- **Nama:** Nadya Khairina
- **NIM:** 24.24.032832
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

### Struktur Folder
```text
pertemuan-12/
├── README.md
├── index.php
└── app/
    ├── Core/
    │   └── Router.php
    ├── Models/
    │   └── Laptop.php
    ├── Controllers/
    │   ├── LaptopController.php
    │   └── InfoController.php
    └── Views/
        ├── layout.php
        ├── laptops/
        │   ├── index.php
        │   ├── create.php
        │   └── edit.php
        └── info/
            └── about.php
```

### Ringkasan Arsitektur & Fitur
- **Router (`app/Core/Router.php`)**: Menangani pendaftaran dan eksekusi *route* `GET` maupun `POST` untuk alur tampilan dan pemrosesan *form*.
- **Model (`app/Models/Laptop.php`)**: Merepresentasikan entitas `Laptop` dengan **10 data laptop awal** serta operasi CRUD (`all`, `find`, `create`, `update`, `delete`, `reset`) berbasis `$_SESSION`.
- **Controllers (`app/Controllers/`)**:
  - `LaptopController`: Mengelola daftar, tambah (`createForm` & `store`), ubah (`editForm` & `update`), hapus (`destroy`), dan reset data (`resetData`).
  - `InfoController`: Menampilkan halaman informasi mahasiswa dan ringkasan arsitektur MVC.
- **Views (`app/Views/`)**: Memisahkan tata letak (`layout.php`) dan halaman CRUD laptop (`index.php`, `create.php`, `edit.php`) serta halaman info (`about.php`), dengan seluruh keluaran data terbungkus `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` untuk mencegah XSS.

### Cara Menjalankan Lokal
Jalankan PHP *built-in server* dari dalam folder `pertemuan-12`:
```bash
cd pertemuan-12
php -S localhost:8080
```
Lalu buka `http://localhost:8080/index.php?route=/` di peramban.

### Perintah Git Commit & Push
```bash
git add pertemuan-12/
git commit -m "Lab pertemuan 12"
git push origin main
```
