### Fitur: Admin Setujui Ulasan

#### Aksi Pengguna

Admin membuka halaman daftar ulasan, lalu mengklik tombol "Setujui" (Approve) pada ulasan yang statusnya masih menunggu.

#### Alur Proses

1. Admin mengklik tombol "Setujui".
2. Permintaan dikirim ke rute `POST /admin/reviews/{id}/approve`.
3. Middleware memastikan yang mengakses ini adalah admin.
4. Controller (`ReviewController@approve`) dijalankan.
5. Sistem mencari ulasan tersebut di database.
6. Sistem mengubah status ulasan menjadi "disetujui".
7. **Proses Penting**: Sistem kemudian menghitung ulang rata-rata bintang untuk mobil tersebut.
8. Sistem mengambil semua ulasan yang sudah disetujui untuk mobil itu, lalu mencari nilai rata-ratanya.
9. Sistem menyimpan nilai rata-rata bintang yang baru ke tabel mobil (`cars`).
10. Admin dikembalikan ke halaman sebelumnya.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk aksi menyetujui ulasan.
* **app/Http/Controllers/ReviewController.php**
  * *Alasan*: Menangani perubahan status ulasan dan menghitung ulang bintang mobil.
* **app/Models/Review.php**
  * *Alasan*: Digunakan untuk mengupdate status ulasan.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk menyimpan angka rata-rata bintang yang baru.
* **resources/views/admin/reviewsCar.blade.php**
  * *Alasan*: Tampilan daftar ulasan yang berisi tombol "Setujui".

#### Alur Database

* **Tabel yang digunakan**: `reviews`, `cars`.
* **Data yang diubah**: 
  - Status pada baris ulasan diubah menjadi "disetujui".
  - Nilai kolom `stars` pada baris mobil diperbarui dengan angka rata-rata yang baru.

#### Hasil Sukses

Ulasan langsung tampil di halaman detail mobil untuk dilihat semua orang. Angka bintang di profil mobil juga langsung berubah sesuai hasil perhitungan baru. Admin melihat pesan sukses di layar.

#### Hasil Eror

Jika ID ulasan yang diklik sudah tidak ada, sistem akan menampilkan halaman error 404 (tidak ditemukan).

#### Hasil Akhir

Ulasan pengguna resmi diterbitkan, dan rating mobil telah diperbarui secara otomatis.
