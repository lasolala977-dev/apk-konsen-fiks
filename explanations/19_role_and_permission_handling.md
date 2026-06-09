### Fitur: Pengaturan Hak Akses (Admin vs Pengguna)

#### Gambaran Umum

Aplikasi ini menggunakan cara sederhana untuk membedakan antara Admin dan Pengguna biasa. Sistem hanya melihat tulisan peran (role) yang disimpan saat pengguna login.

#### Alur Proses

1. **Saat Login**: Ketika seseorang berhasil login, sistem (`LoginController@processLogin`) akan mengambil data perannya (role) dari tabel database.
2. Jika datanya kosong, sistem akan menganggap dia sebagai pengguna biasa (`'user'`).
3. Sistem menyimpan data peran ini ke dalam memori sesi (session): `session(['user_role' => $user->role])`.
4. **Saat Membuka Halaman**: Ketika seseorang mencoba membuka halaman khusus admin (misalnya halaman tambah mobil `/admin/cars`), sistem akan menahannya sejenak di pos penjagaan (`app/Http/Middleware/CheckAdmin.php`).
5. Pos penjagaan (Middleware) ini mengecek dua hal:
   - Apakah orang ini sudah login?
   - Apakah perannya (role) adalah `'admin'`?
6. Jika jawabannya tidak (misalnya dia hanya pengguna biasa), sistem langsung menolaknya dan mengembalikannya ke halaman utama dengan pesan "Akses ditolak".
7. Jika jawabannya ya (dia benar-benar admin), barulah sistem mengizinkannya membuka halaman tersebut.
8. Hal yang sama berlaku untuk pos penjagaan pengguna biasa (`CheckUser`). Pos ini hanya memastikan bahwa orang tersebut sudah login, terlepas dari apakah dia admin atau bukan.

#### File yang Terlibat

* **app/Http/Controllers/LoginController.php**
  * *Alasan*: Menentukan dan menyimpan peran seseorang saat pertama kali login.
* **app/Http/Middleware/CheckAdmin.php**
  * *Alasan*: Menjaga halaman-halaman penting agar hanya bisa dibuka oleh admin.
* **app/Http/Middleware/CheckUser.php**
  * *Alasan*: Menjaga halaman agar hanya bisa dibuka oleh orang yang sudah login.
* **routes/web.php**
  * *Alasan*: Menempelkan pos-pos penjagaan (middleware) ini ke rute-rute URL yang ada di aplikasi.

#### Alur Database

* **Tabel yang digunakan**: Tabel `data_user`.
* **Proses yang terjadi**: Peran (role) seseorang hanya ditentukan dari isi kolom `role` di tabel pengguna.

#### Hasil Akhir

Aplikasi berhasil memisahkan dengan tegas bagian mana yang boleh dilihat pengguna biasa dan bagian mana yang khusus untuk admin. Orang yang tidak berhak tidak akan bisa menembus halaman admin.
