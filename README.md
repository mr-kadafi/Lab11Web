# Praktikum 11 — AUTENTIKASI DAN MANAJEMEN SESI PHP

## Identitas Praktikum

| Keterangan | Informasi |
|---|---|
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi / Semester | Teknik Informatika / 3 |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Kelas | I253C |
| Hari / Tanggal | Sabtu, 12 Desember 2026 |
| Pertemuan | 13 (Online) |

---

## 1. Deskripsi Project

Praktikum 11 merupakan pengembangan dari project Praktikum 10 menggunakan konsep Object-Oriented Programming (OOP) dan sistem modular pada PHP.

Project ini mengimplementasikan fitur autentikasi dan manajemen sesi pengguna yang meliputi registrasi, login, logout, halaman profil, serta pembatasan hak akses berdasarkan role pengguna (*Role-Based Access Control*).

Aplikasi menggunakan database MySQL dengan MySQLi sebagai penghubung database. Password pengguna diamankan menggunakan fungsi `password_hash()` dan diverifikasi menggunakan `password_verify()`.

Project ini juga tetap mempertahankan fitur pengelolaan data barang dan artikel dari Praktikum 10.

## 2. Tujuan Praktikum

1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP dan membatasi akses route berdasarkan status login/role.
5. Mengintegrasikan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

## 3. Kebutuhan Perangkat

### Perangkat Lunak

| Perangkat | Keterangan |
|---|---|
| Sistem Operasi | Windows |
| Code Editor | Visual Studio Code |
| Web Server | Apache |
| Bahasa Pemrograman | PHP 8.2 |
| Database | MySQL / MariaDB |
| Database Management | phpMyAdmin |
| Local Server | XAMPP |

### Kebutuhan Project

- PHP dengan ekstensi MySQLi.
- Apache dengan modul `mod_rewrite` aktif.
- MySQL atau MariaDB.
- Browser untuk menjalankan aplikasi.

## 4. Instalasi dan Konfigurasi

### 4.1 Persiapan Project

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder project `lab10_php_oop` di dalam direktori:

```text
C:\xampp\htdocs\projek-mrkadafi\projek\pemrograman_web\
```

4. Buka project menggunakan Visual Studio Code.

### 4.2 Membuat Database

1. Buka phpMyAdmin melalui browser:

```text
http://localhost/phpmyadmin/
```

2. Gunakan database `latihan1` yang telah dibuat pada Praktikum 10.
3. Pastikan tabel `data_barang` tetap tersedia.
4. Buat tabel `users` melalui tab SQL menggunakan perintah berikut:

```sql
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    PRIMARY KEY (id),
    UNIQUE KEY unique_email (email)
);
```

### 4.3 Konfigurasi Database

Buka file `config.php`, kemudian sesuaikan konfigurasi database dengan pengaturan MySQL lokal.

```php
<?php

$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];

?>
```

### 4.4 Menjalankan Aplikasi

Buka browser dan akses alamat berikut:

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/
```

Halaman login dan registrasi dapat diakses melalui:

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/index.php/auth/login

http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/index.php/auth/register
```

## 5. Struktur Folder Project

```text
lab10_php_oop/
│
├── assets/
│   └── css/
│       └── style.css
│
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── admin/
│   │   └── kelola.php
│   │
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── logout.php
│   │
│   ├── barang/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   └── profil/
│       └── index.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
├── index.php
├── .htaccess
└── README.md
```

## 6. Penjelasan File Utama

| File / Folder | Fungsi |
|---|---|
| `config.php` | Menyimpan konfigurasi koneksi database. |
| `index.php` | Front controller dan pengaturan routing aplikasi. |
| `.htaccess` | Mengatur URL agar diteruskan ke front controller. |
| `class/Database.php` | Mengelola koneksi dan operasi database menggunakan MySQLi. |
| `class/Form.php` | Menyediakan class untuk membantu pengolahan formulir. |
| `class/Auth.php` | Mengelola registrasi, login, pemeriksaan sesi, dan logout. |
| `module/auth/` | Menyediakan halaman registrasi, login, dan logout. |
| `module/profil/` | Menampilkan informasi pengguna yang sedang login. |
| `module/admin/` | Menampilkan halaman manajemen pengguna khusus admin. |
| `module/barang/` | Mengelola data barang. |
| `module/artikel/` | Mengelola data artikel. |
| `template/` | Menyediakan template header, sidebar, dan footer. |
| `assets/css/style.css` | Mengatur tampilan antarmuka aplikasi. |

## 7. Fitur Aplikasi

### 7.1 Autentikasi Pengguna

- Registrasi akun pengguna baru.
- Validasi kolom registrasi.
- Validasi format email.
- Validasi panjang password minimal 8 karakter.
- Validasi konfirmasi password.
- Pencegahan penggunaan email yang sudah terdaftar.
- Penyimpanan password dalam bentuk hash.
- Login menggunakan email dan password.
- Logout untuk menghapus sesi pengguna.

### 7.2 Manajemen Sesi

- Memulai session menggunakan `session_start()`.
- Menyimpan informasi pengguna setelah login berhasil.
- Memperbarui session ID menggunakan `session_regenerate_id(true)`.
- Menghapus informasi session saat logout.
- Mengarahkan pengguna yang belum login ke halaman login ketika mengakses halaman yang dilindungi.

### 7.3 Pembatasan Hak Akses

Aplikasi menggunakan dua jenis role pengguna:

| Role | Hak Akses |
|---|---|
| User | Mengakses fitur aplikasi sesuai hak akses pengguna biasa. |
| Admin | Memiliki akses ke halaman manajemen pengguna. |

Pengguna dengan role `user` tidak diperbolehkan membuka halaman manajemen pengguna. Pemeriksaan hak akses dilakukan di sisi server melalui `index.php`.

## 8. Pengaturan Role Administrator

Secara default, pengguna yang melakukan registrasi mendapatkan role `user`.

Untuk memberikan hak akses administrator, jalankan perintah SQL berikut melalui phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email_admin@example.com';
```

Ganti `email_admin@example.com` dengan alamat email akun yang akan dijadikan administrator.

Untuk memeriksa role pengguna:

```sql
SELECT id, nama, email, role
FROM users;
```

## 9. Daftar Route Aplikasi

| Route | Fungsi | Hak Akses |
|---|---|---|
| `auth/register` | Registrasi pengguna | Publik |
| `auth/login` | Login pengguna | Publik |
| `auth/logout` | Logout pengguna | Pengguna login |
| `barang/index` | Daftar barang | Login |
| `barang/tambah` | Tambah barang | Login |
| `barang/ubah` | Ubah barang | Login |
| `barang/hapus` | Hapus barang | Login |
| `artikel/index` | Daftar artikel | Publik |
| `artikel/tambah` | Tambah artikel | Login |
| `artikel/ubah` | Ubah artikel | Login |
| `profil/index` | Profil pengguna | Login |
| `admin/kelola` | Manajemen pengguna | Admin |

Route yang tidak terdaftar dalam whitelist akan menampilkan halaman 404.

## 10. Pengujian Sistem

Pengujian dilakukan untuk memastikan seluruh fitur autentikasi, manajemen sesi, dan pembatasan hak akses berjalan sesuai kebutuhan.

### 10.1 Pengujian Registrasi dan Login

1. **Wajib input kolom registrasi.**

   Memastikan seluruh kolom registrasi wajib diisi sebelum formulir dikirim.

   ![Wajib input kolom registrasi](screenshots/kolom_registrasi.png)

3. **Input password kurang dari 8 karakter.**

   Memastikan sistem menolak password yang memiliki panjang kurang dari 8 karakter.

    ![Input password kurang dari 8 karakter](screenshots/minimal_pw.png)

5. **Konfirmasi password tidak sesuai.**

   Memastikan sistem menolak registrasi apabila password dan konfirmasi password berbeda.

   ![Konfirmasi password tidak sesuai](screenshots/pw_tidak_sesuai.png)

7. **Registrasi akun baru berhasil.**

   Memastikan pengguna dapat membuat akun baru menggunakan data yang valid.

   ![Registrasi akun baru berhasil](screenshots/registrasi_berhasil.png)

9. **User berhasil disimpan di database dan password tersimpan dalam bentuk hash.**

   Memastikan data pengguna tersimpan pada tabel `users` dan password tidak disimpan dalam bentuk teks biasa.

    ![User berhasil disimpan di database dan password tersimpan dalam bentuk hash](screenshots/user_tersimpan.png)

11. **Login dengan email dan password salah.**

   Memastikan sistem menolak proses login apabila password yang dimasukkan tidak sesuai.

   ![Login dengan email dan password salah](screenshots/email_pw_salah.png)

11. **Login dengan email dan password benar.**

   Memastikan pengguna dapat login menggunakan kombinasi email dan password yang benar.

   ![Login dengan email dan password benar](screenshots/email_pw_benar.png)

11. **Logout menghapus sesi pengguna.**

   Memastikan informasi session dihapus setelah pengguna melakukan logout.

   ![Logout menghapus sesi pengguna](screenshots/hapus_sesi.png)

11. **Email yang sudah terdaftar.**

   Memastikan sistem menolak registrasi menggunakan email yang telah digunakan sebelumnya.

   ![Email yang sudah terdaftar](screenshots/email_terdaftar.png)

### 10.2 Pengujian Manajemen Sesi dan Hak Akses

10. **Halaman profil atau menu yang lain hanya dapat diakses setelah login.**

    Memastikan halaman yang dilindungi tidak dapat diakses oleh pengguna yang belum login.

    ![Halaman profil atau menu yang lain hanya dapat diakses setelah login](screenshots/after_login.png)

12. **Pengguna dengan role user ditolak saat membuka halaman admin.**

    Memastikan pengguna biasa tidak dapat mengakses halaman manajemen pengguna.

    ![Pengguna dengan role user ditolak saat membuka halaman admin](screenshots/login_user.png)

14. **Pengguna dengan role admin dapat membuka halaman manajemen pengguna.**

    Memastikan administrator dapat membuka halaman khusus admin dan melihat daftar pengguna.

    ![Pengguna dengan role admin dapat membuka halaman manajemen pengguna](screenshots/login_admin.png)

16. **Pengguna yang belum login diarahkan ke halaman login.**

    Memastikan sistem mengarahkan pengguna ke halaman login ketika mencoba membuka halaman yang memerlukan autentikasi.
