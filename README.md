# Janji
Saya Razan Raihan Malik dengan NIM 2508838 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## 1. Tema & Fitur
```
| Halaman | Fungsi |
|---|---|
| Dashboard | Ringkasan statistik + 5 peminjaman terbaru |
| Buku | CRUD buku (terhubung ke Kategori & Penerbit) |
| Kategori | CRUD kategori buku |
| Penerbit | CRUD penerbit buku |
| Anggota | CRUD anggota perpustakaan |
| Peminjaman | CRUD transaksi peminjaman (terhubung ke Anggota & Buku) |
```
Fitur tambahan: validasi input di sisi server, pesan flash (sukses/gagal), konfirmasi hapus, proteksi hapus data yang masih dipakai relasi, serta tampilan responsif.

---

## 2. Desain Database

**5 tabel** dan **4 relasi** (Primary Key → Foreign Key).

```
kategori (1) ──< buku >── (1) penerbit
                  │
                 (1)
                  │
anggota (1) ──< peminjaman >── (1) buku
```

| Tabel | Kolom |
|---|---|
| `kategori` | **id_kategori** (PK), nama_kategori, deskripsi |
| `penerbit` | **id_penerbit** (PK), nama_penerbit, kota |
| `anggota` | **id_anggota** (PK), nama, email (unique), telepon, alamat |
| `buku` | **id_buku** (PK), judul, pengarang, tahun_terbit, stok, _id_kategori_ (FK), _id_penerbit_ (FK) |
| `peminjaman` | **id_peminjaman** (PK), _id_anggota_ (FK), _id_buku_ (FK), tanggal_pinjam, tanggal_kembali, status |

| Relasi | Keterangan |
|---|---|
| `buku.id_kategori` → `kategori.id_kategori` | satu kategori punya banyak buku |
| `buku.id_penerbit` → `penerbit.id_penerbit` | satu penerbit menerbitkan banyak buku |
| `peminjaman.id_anggota` → `anggota.id_anggota` | satu anggota bisa meminjam berkali-kali |
| `peminjaman.id_buku` → `buku.id_buku` | satu buku bisa dipinjam berkali-kali |

Semua FK memakai `ON DELETE RESTRICT`, sehingga data induk yang masih dipakai tidak bisa dihapus (aplikasi menampilkan pesan yang ramah, bukan error).

---

## 3. Struktur Proyek

```
TP10DPBO2526C/
├── project/
│   ├── config/
│   │   └── Database.php            # koneksi PDO
│   ├── database/
│   │   └── perpustakaan_db.sql     # skema + data contoh
│   ├── Models/                     # akses database (CRUD, JOIN)
│   │   ├── BaseModel.php
│   │   ├── KategoriModel.php  PenerbitModel.php  AnggotaModel.php
│   │   └── BukuModel.php      PeminjamanModel.php
│   ├── ViewModels/                 # logika presentasi + data binding
│   │   ├── ViewModel.php           # render(), sanitasi, layout, flash
│   │   ├── CrudViewModel.php       # alur CRUD generik
│   │   ├── DashboardViewModel.php  ErrorViewModel.php
│   │   └── Kategori / Penerbit / Anggota / Buku / PeminjamanViewModel.php
│   ├── Views/                      # HANYA .html murni
│   │   ├── layout.html  error.html
│   │   ├── partials/   (nav_item, flash, error, empty, option)
│   │   ├── dashboard/  (index, recent_row)
│   │   └── buku/ kategori/ penerbit/ anggota/ peminjaman/   (index, row, form)
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/app.js
│   └── index.php                   # router (front controller)
├── dokumentasi/                    # screen record
└── README.md
```

---

## 4. Alur MVVM & Data Binding

```
Browser ──> index.php (router) ──> ViewModel ──> Model ──> MySQL
                                       │
                                       └──> Views/*.html  (template murni)
```

- **Model** — hanya berbicara dengan database (PDO + prepared statement). Tidak tahu apa-apa soal HTML.
- **ViewModel** — mengambil data dari Model, memvalidasi input, lalu **mengikat (bind)** data ke template.
- **View** — file `.html` murni berisi placeholder. **Tidak ada satu pun tag PHP** di folder `Views/`.

Cara binding (`ViewModels/ViewModel.php`):

1. Template dibaca dengan `file_get_contents()`.
2. Placeholder diganti dengan `str_replace()`:
   - `{{nama}}` → nilai yang **disanitasi** dengan `htmlspecialchars()` (cegah XSS).
   - `{{{rows}}}` → potongan HTML yang sudah dirender ViewModel (mis. baris tabel, `<option>`), tidak disanitasi dua kali.
3. Tanda kurung kurawal pada input pengguna ikut di-encode (`&#123;`), jadi teks seperti `{{judul}}` yang diketik user tidak akan dianggap placeholder.

Contoh `Views/kategori/row.html`:

```html
<tr>
    <td>{{no}}</td>
    <td class="strong">{{nama_kategori}}</td>
    <td>{{deskripsi}}</td>
    ...
</tr>
```

Rute: `index.php?page=<halaman>&action=<aksi>` dengan aksi `index | create | edit | store | update | delete` (store/update/delete hanya menerima `POST`).

---

## 5. Cara Menjalankan

**Kebutuhan:** PHP 8.0+ (ekstensi `pdo_mysql`) dan MySQL/MariaDB (XAMPP / Laragon / dsb).

1. **Clone** repository ini.
2. **Import database**: buka phpMyAdmin → Import → pilih `project/database/perpustakaan_db.sql`
   (atau lewat terminal: `mysql -u root < project/database/perpustakaan_db.sql`).
3. **Cek konfigurasi** di `project/config/Database.php` (default: host `localhost`, user `root`, password kosong, database `perpustakaan_db`).
4. **Jalankan**:
   - XAMPP/Laragon: letakkan folder `project` di `htdocs`/`www`, lalu buka `http://localhost/project/`
   - atau PHP built-in server:
     ```bash
     cd project
     php -S localhost:8000
     ```
     lalu buka `http://localhost:8000`.

---

## 6. Dokumentasi

Screen record penggunaan aplikasi (semua CRUD) ada di folder [`dokumentasi/`](dokumentasi/).

---

## 7. Checklist Ketentuan Tugas

- [x] Minimal 4 tabel → **5 tabel**
- [x] Setiap tabel minimal 2 kolom
- [x] Minimal 2 relasi PK–FK → **4 relasi**
- [x] CRUD untuk semua tabel
- [x] Struktur `config/`, `Models/`, `ViewModels/`, `Views/`, `index.php`
- [x] View `.html` murni + placeholder `{{...}}` (`file_get_contents()` + `str_replace()` + `htmlspecialchars()`)
