### Fitur: Admin Hapus Mobil

#### Aksi Pengguna

Admin mengklik ikon hapus (tempat sampah) pada salah satu mobil di daftar, lalu mengonfirmasi pesan yang menanyakan apakah admin yakin ingin menghapusnya.

#### Alur Proses

1. Admin menyetujui aksi penghapusan.
2. Permintaan dikirim ke rute `DELETE /admin/cars/{car}`.
3. Middleware memastikan admin memiliki akses.
4. Controller (`CarController@destroy`) dijalankan.
5. Sistem mencari mobil tersebut di database.
6. **Pengecekan Keamanan**: Sistem akan melihat ke tabel pesanan (`reservations`). Ia mengecek apakah mobil ini sedang dalam status dipesan aktif atau sedang disewa oleh pengguna.
7. Jika ada pesanan yang masih berjalan, proses hapus dibatalkan dan sistem memunculkan pesan error: "Tidak dapat menghapus mobil yang sedang dalam reservasi aktif".
8. Jika mobil aman untuk dihapus (tidak sedang disewa), sistem mengecek keberadaan file fotonya di server.
9. Sistem menghapus file foto tersebut secara permanen (`Storage::delete`) agar tidak memakan memori.
10. Sistem menghapus data mobil tersebut dari database dengan perintah `delete()`.
11. Admin dikembalikan ke halaman daftar mobil.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk perintah `DELETE`.
* **app/Http/Controllers/CarController.php**
  * *Alasan*: Menjalankan pengecekan keamanan pesanan, menghapus file foto, dan menghapus data.
* **app/Http/Middleware/CheckAdmin.php**
  * *Alasan*: Mengamankan fitur hapus khusus admin.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk melakukan fungsi hapus di tabel `cars`.
* **app/Models/Reservation.php**
  * *Alasan*: Digunakan untuk mengecek pesanan aktif yang terkait dengan mobil tersebut.

#### Alur Database

* **Tabel yang digunakan**: `cars`, `reservations`.
* **Data yang dihapus**: Baris data mobil tersebut di dalam tabel `cars` akan dihapus secara permanen.

#### Hasil Sukses

Foto mobil terhapus dari memori server. Data mobil terhapus dari tabel database. Admin melihat daftar mobil telah berkurang dan muncul pesan berhasil menghapus.

#### Hasil Eror

Jika mobil masih disewa pelanggan, sistem akan mencegah mobil tersebut dihapus dan akan memberikan pesan peringatan.

#### Hasil Akhir

Mobil benar-benar dihapus dari sistem aplikasi dan tidak akan terlihat lagi oleh pelanggan di daftar pencarian mobil.
