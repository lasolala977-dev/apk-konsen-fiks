### Fitur: Logout (Keluar)

#### Aksi Pengguna

Pengguna mengklik tombol "Logout" pada menu navigasi aplikasi.

#### Alur Proses

1. Pengguna mengklik tombol logout.
2. Permintaan dikirim ke rute `POST /logout`.
3. Controller `LoginController@processLogout` dijalankan.
4. Sistem membersihkan semua data pengguna yang tersimpan di dalam memori sesi (session) menggunakan fungsi `session()->flush()`.
5. Pengguna dikembalikan ke halaman login (`/`).

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk aksi `/logout`.
* **app/Http/Controllers/LoginController.php**
  * *Alasan*: Menjalankan kode untuk menghapus sesi.

#### Alur Database

* Tidak ada interaksi dengan database pada proses ini.

#### Hasil Sukses

Sesi pengguna terhapus, sehingga mereka tidak lagi memiliki akses ke halaman yang memerlukan login. Pengguna kembali berada di halaman depan.

#### Hasil Eror

Proses ini sangat sederhana dan jarang mengalami error, kecuali jika terjadi masalah server secara umum.

#### Hasil Akhir

Pengguna berhasil keluar dari aplikasi dengan aman.
