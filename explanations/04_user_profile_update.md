### Fitur: Ubah Profil Pengguna

#### Aksi Pengguna

Pengguna membuka halaman profil mereka, mengubah informasi pribadi (seperti nama atau nomor telepon) pada formulir, lalu mengklik tombol simpan.

#### Alur Proses

1. Pengguna mengunjungi rute halaman profil (`GET /profile`).
2. Middleware memastikan pengguna sudah login.
3. Controller (`ProfileController@index`) mengambil data pengguna dari database dan menampilkannya di form.
4. Pengguna mengubah data lalu mengirim form.
5. Permintaan dikirim ke rute `POST /profile/update`.
6. Sistem memvalidasi apakah data yang dimasukkan sudah benar (misal format email harus valid).
7. Sistem mencari data pengguna tersebut di database berdasarkan ID di session (`session('user_id')`).
8. Sistem mengupdate informasi tersebut di database.
9. Data pada *session* (seperti nama pengguna) juga diperbarui jika diperlukan.
10. Pengguna dikembalikan ke halaman profil dengan pesan sukses.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Menyiapkan rute untuk melihat dan mengupdate profil.
* **app/Http/Controllers/ProfileController.php**
  * *Alasan*: Menangani logika validasi dan update profil.
* **app/Http/Middleware/CheckUser.php**
  * *Alasan*: Mencegah orang yang belum login mengakses halaman profil.
* **app/Models/data_user_model.php**
  * *Alasan*: Digunakan untuk melakukan operasi update di database.
* **resources/views/profile.blade.php**
  * *Alasan*: Tampilan formulir untuk mengedit data pengguna.

#### Alur Database

* **Tabel yang digunakan**: `data_user`
* **Data yang diubah**: Baris data milik pengguna yang login akan diperbarui dengan data form yang baru.

#### Hasil Sukses

Informasi profil di database berhasil diperbarui, dan pengguna melihat datanya sudah berubah di halaman tersebut dengan peringatan hijau (pesan sukses).

#### Hasil Eror

* Jika data tidak valid (misalnya email tidak pakai format @), pengguna dikembalikan ke form dengan pesan error di bawah kolom input.

#### Hasil Akhir

Profil pengguna di sistem sudah menggunakan data terbaru.
