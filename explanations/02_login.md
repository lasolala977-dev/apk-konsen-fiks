### Fitur: Login

#### Aksi Pengguna

Pengguna membuka halaman utama, memasukkan email dan password mereka, lalu mengklik tombol "Login".

#### Alur Proses

1. Pengguna membuka halaman utama (`/`).
2. Controller `LoginController@showLoginPage` menampilkan halaman form login.
3. Pengguna mengirimkan (submit) data login.
4. Permintaan dikirim ke rute `POST /`.
5. Sistem memvalidasi bahwa email dan password sudah diisi.
6. Sistem mencari data pengguna di database berdasarkan email (`LoginModel`).
7. Sistem mencocokkan password yang dimasukkan dengan yang ada di database menggunakan `Hash::check()`.
8. Sistem mengecek apakah status akun pengguna sudah aktif (`status_login == true`).
   - Jika belum aktif, pengguna diarahkan ke halaman pemberitahuan untuk verifikasi email.
9. Jika data benar dan aktif, sistem menyimpan informasi pengguna (seperti id, nama, email, role) ke dalam *session* Laravel.
10. Sistem mengecek peran (role) pengguna. Jika admin, diarahkan ke `/admin/dashboard`. Jika pengguna biasa, diarahkan ke `/home`.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk halaman utama (`/`).
* **app/Http/Controllers/LoginController.php**
  * *Alasan*: Menangani proses pengecekan login secara manual (menggunakan session, bukan Auth bawaan Laravel).
* **app/Models/LoginModel.php**
  * *Alasan*: Mengambil data pengguna dari database.
* **resources/views/login.blade.php**
  * *Alasan*: Tampilan formulir login.

#### Alur Database

* **Tabel yang digunakan**: Tabel pengguna.
* **Data yang dibuat/diubah/dihapus**: Tidak ada. Sistem hanya melakukan pencarian (read) data.

#### Hasil Sukses

Informasi pengguna tersimpan di session, dan pengguna berhasil masuk ke halaman dashboard/home mereka dengan pesan sukses.

#### Hasil Eror

* Jika form kosong, pengguna dikembalikan dengan pesan peringatan.
* Jika email tidak ditemukan, muncul pesan "Email tidak terdaftar".
* Jika password salah, muncul pesan "Password salah".
* Jika belum diverifikasi, pengguna disuruh untuk verifikasi email terlebih dahulu.

#### Hasil Akhir

Pengguna berhasil login dan dapat menggunakan fitur-fitur aplikasi.
