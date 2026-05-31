# 🎓 Sistem Pendaftaran Beasiswa

Aplikasi web untuk pendaftaran dan pengelolaan pengajuan beasiswa mahasiswa.  
Dibangun sebagai Tugas Praktik Demonstrasi - Uji Kompetensi **Junior Web Developer**.

---

## 🛠️ Teknologi

| Layer      | Teknologi              |
| ---------- | ---------------------- |
| Bahasa     | PHP (Native)           |
| Styling    | Bootstrap 5 (CDN)      |
| Database   | MySQL                  |
| Web Server | Apache (Laragon/XAMPP) |

---

## 📁 Struktur Folder

```
ujikom-dzaki/
├── uploads/            # Folder penyimpanan berkas upload (wajib write-access)
├── index.php           # Halaman utama (wrapper) + navigasi tab & routing
├── koneksi.php         # Koneksi ke database MySQL
├── pilihan.php         # Info beasiswa tersedia (konten tab Pilihan)
├── daftar.php          # Form pendaftaran + logika AJAX/IPK
├── hasil.php           # Tabel hasil pendaftaran
├── database.sql        # Skema database (tabel Pendaftaran)
└── README.md           # Dokumentasi proyek
```

---

## ⚙️ Prasyarat

1. **Web Server & Database Lokal**: Disarankan menggunakan [Laragon](https://laragon.org/) atau [XAMPP](https://www.apachefriends.org/).

---

## 🚀 Cara Setup & Menjalankan

### 1. Pindahkan Project ke Document Root
Pastikan folder `ujikom-dzaki` berada di dalam root folder server lokal Anda:
- **Laragon**: `C:\laragon\www\ujikom-dzaki`
- **XAMPP**: `C:\xampp\htdocs\ujikom-dzaki`

### 2. Setup Database MySQL
Buka *HeidiSQL* (bawaan Laragon) atau *phpMyAdmin*:
1. Buka dan jalankan seluruh isi (script) yang ada di dalam file `database.sql`.
2. Script ini akan otomatis membuat database dengan nama `beasiswa_db` beserta tabel `pendaftaran`.

### 3. Konfigurasi Koneksi (Jika Perlu)
Secara default, file `koneksi.php` menggunakan kredensial bawaan Laragon/XAMPP:
- User: `root`
- Password: *(kosong)*
Jika kredensial MySQL Anda berbeda, silakan ubah pada file tersebut.

### 4. Jalankan Aplikasi
Nyalakan **Apache** dan **MySQL** di Laragon/XAMPP, lalu akses lewat browser:
- Laragon (Auto Virtual Host): `http://ujikom-dzaki.test`
- Localhost Standar: `http://localhost/ujikom-dzaki`
- *Alternatif* (PHP Built-in Server): Buka terminal di dalam folder project, lalu jalankan `php -S localhost:8000` dan akses `http://localhost:8000`.

---

## 🔑 Fitur Utama

- **Routing Sederhana PHP**: Menggunakan `include` dengan parameter GET (`index.php?page=...`).
- **Pilihan Beasiswa**: Informasi syarat beasiswa (Akademik & Non-Akademik).
- **Form Pendaftaran Cerdas**: 
  - Nilai IPK disimulasikan secara otomatis menggunakan backend (PHP).
  - Validasi IPK: Jika IPK < 3.00 atau > 4.00, komponen dropdown beasiswa dan upload berkas otomatis *disabled* sehingga pendaftaran tidak bisa dilanjutkan.
- **Upload Berkas**: Mendukung upload dokumen (PDF/JPG/ZIP). Berkas disimpan di dalam folder `uploads/`.
- **Manajemen Database**: Menyimpan data pendaftar ke MySQL dengan status default "belum di verifikasi".
- **Halaman Hasil**: Menampilkan rekap data yang masuk ke dalam format tabel menggunakan komponen UI dari Bootstrap.

---

## 👤 Author

**Dzaki Alif** - Junior Web Developer  
Uji Kompetensi BNSP 2026
