### Fitur: Admin Hapus Ulasan

#### Aksi Pengguna

Admin melihat daftar ulasan, lalu mengklik tombol "Hapus" (Delete) pada ulasan yang dianggap tidak pantas, berisi spam, atau melanggar aturan.

#### Alur Proses

1. Admin mengklik tombol "Hapus" pada ulasan tertentu.
2. Permintaan dikirim ke rute `DELETE /admin/reviews/{id}`.
3. Middleware memastikan hanya admin yang bisa melakukan ini.
4. Controller (`ReviewController@destroy`) dijalankan.
5. Sistem mencari ulasan tersebut di database.
6. Sistem menghapus ulasan tersebut secara permanen (`$review->delete()`).
7. Sistem biasanya juga akan menghitung ulang rata-rata bintang mobil tersebut, agar nilai ulasan yang dihapus tidak lagi masuk ke dalam perhitungan rata-rata mobil.
8. Admin dikembalikan ke halaman daftar ulasan.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute penghapusan ulasan.
* **app/Http/Controllers/ReviewController.php**
  * *Alasan*: Menjalankan kode untuk menghapus data ulasan dari database.
* **app/Models/Review.php**
  * *Alasan*: Digunakan untuk melakukan operasi hapus data.
* **resources/views/admin/reviewsCar.blade.php**
  * *Alasan*: Tampilan daftar ulasan yang memuat tombol "Hapus".

#### Alur Database

* **Tabel yang digunakan**: `reviews`, `cars`.
* **Data yang dihapus**: Baris ulasan tersebut dihapus dari tabel `reviews`.
* **Data yang diubah**: Jika sistem menghitung ulang rating, nilai bintang (`stars`) pada tabel `cars` akan diperbarui.

#### Hasil Sukses

Ulasan berhasil dihapus dari database. Admin dikembalikan ke halaman sebelumnya dengan pesan peringatan bahwa ulasan telah dihapus.

#### Hasil Eror

Jika ID ulasan tidak ditemukan, sistem akan menampilkan error halaman tidak ditemukan (404).

#### Hasil Akhir

Ulasan yang bermasalah hilang dari sistem dan tidak akan pernah tampil lagi di halaman detail mobil.
