### Fitur: Pendaftaran dan Verifikasi Email

#### Aksi Pengguna

Pengguna mengklik menu "Register" (Daftar), mengisi formulir (nama, email, telepon, alamat, jenis kelamin, password), lalu mengklik tombol "Register". Setelah itu, pengguna mengklik tautan di email mereka untuk memverifikasi akun.

#### Alur Proses

**Fase 1: Pendaftaran**
1. Pengguna mengklik tautan daftar.
2. Permintaan dikirim ke rute `GET /register`.
3. Controller `RegisterController@showRegisterPage` menampilkan halaman formulir.
4. Pengguna mengirimkan (submit) formulir pendaftaran.
5. Permintaan dikirim ke rute `POST /register`.
6. Sistem memvalidasi data yang dimasukkan.
7. Controller mengenkripsi password dan menyimpan data pengguna baru ke database dengan status `status_login = 0`.
8. Fungsi `EmailVerificationController@sendVerificationEmail` dipanggil.
9. Email berisi tautan verifikasi dikirim ke pengguna.
10. Pengguna diarahkan ke halaman `/email/verify` yang meminta mereka mengecek email.

**Fase 2: Verifikasi Email**
1. Pengguna mengklik tautan verifikasi di email mereka.
2. Permintaan dikirim ke rute `GET /email/verify/{id}/{hash}`.
3. Middleware `signed` memverifikasi bahwa tautan tersebut valid.
4. Controller `EmailVerificationController@verify` dijalankan.
5. Sistem memastikan data email cocok.
6. Status pengguna (`status_login`) di database diubah menjadi `1` (aktif).
7. Pengguna diarahkan ke halaman login (`/`) dengan pesan sukses.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk `/register` dan `/email/verify`.
* **app/Http/Controllers/RegisterController.php**
  * *Alasan*: Menampilkan form pendaftaran dan memproses data yang dikirim.
* **app/Http/Controllers/EmailVerificationController.php**
  * *Alasan*: Menangani verifikasi dan pengiriman email.
* **app/Models/data_user_model.php**
  * *Alasan*: Berinteraksi dengan tabel pengguna di database.
* **resources/views/register.blade.php**
  * *Alasan*: Tampilan halaman pendaftaran.
* **resources/views/verify-email.blade.php**
  * *Alasan*: Tampilan halaman pemberitahuan untuk mengecek email.
* **resources/views/emails/verify-email.blade.php**
  * *Alasan*: Tampilan/template isi email verifikasi.

#### Alur Database

* **Tabel yang digunakan**: `data_user`
* **Data yang dibuat**: Menambahkan baris pengguna baru dengan data form, `role = 'user'`, dan `status_login = 0`.
* **Data yang diubah**: Mengubah `status_login = 1` setelah pengguna memverifikasi email.
* **Data yang dihapus**: Tidak ada.

#### Hasil Sukses

Setelah mendaftar, pengguna diarahkan ke halaman instruksi untuk mengecek email. Setelah email diverifikasi, akun pengguna menjadi aktif dan mereka bisa langsung login.

#### Hasil Eror

* Jika pengisian form salah (misal email sudah dipakai), pengguna dikembalikan ke halaman pendaftaran dengan pesan error.
* Jika tautan verifikasi kadaluwarsa atau tidak valid, akan muncul error `403 Forbidden`.

#### Hasil Akhir

Pengguna memiliki akun yang aktif dan siap digunakan untuk login.
