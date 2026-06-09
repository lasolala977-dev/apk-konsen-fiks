### Fitur: Detail Mobil

#### Aksi Pengguna

Pengguna mengklik gambar atau nama salah satu mobil di daftar utama untuk melihat informasi lengkap tentang mobil tersebut.

#### Alur Proses

1. Pengguna mengklik tautan (link) ke halaman mobil.
2. Permintaan dikirim ke rute `GET /cars/{id}`.
3. Semua pengguna bisa mengakses ini tanpa harus login.
4. Controller (`CarController@show`) dijalankan.
5. Sistem mencari mobil di database berdasarkan ID menggunakan `Car::findOrFail($id)`.
6. Bersamaan dengan itu, sistem juga mengambil semua data ulasan (`reviews`) milik mobil tersebut yang berstatus sudah disetujui (approved).
7. Sistem kemudian mencari "Mobil Terkait" (rekomendasi). Ia mencari mobil lain dalam kategori yang sama yang berstatus "tersedia", lalu diurutkan berdasarkan bintang atau rating tertinggi.
8. Controller menampilkan halaman detail mobil (`detailsCar`), dengan mengirimkan informasi mobil beserta daftar rekomendasi mobil terkait.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk halaman detail mobil.
* **app/Http/Controllers/CarController.php**
  * *Alasan*: Menangani logika untuk mencari satu data mobil beserta relasinya (ulasan).
* **app/Models/Car.php**
  * *Alasan*: Model database untuk mobil.
* **app/Models/Review.php**
  * *Alasan*: Data ulasan yang diambil untuk ditampilkan di halaman ini.
* **resources/views/detailsCar.blade.php**
  * *Alasan*: Tampilan halaman web yang memuat gambar mobil besar, detail harga, spesifikasi, ulasan pembeli, dan tombol "Sewa".

#### Alur Database

* **Tabel yang digunakan**: `cars`, `reviews`.
* **Proses yang terjadi**: Sistem hanya membaca data (SELECT) dari tabel mobil dan tabel ulasan.

#### Hasil Sukses

Mobil ditemukan di database, dan sistem menampilkan halamannya dengan lengkap beserta foto, komentar pengguna lain, dan rekomendasi mobil serupa.

#### Hasil Eror

Jika pengguna mengetikkan URL dengan ID mobil yang salah atau sudah dihapus, sistem akan otomatis menampilkan halaman error "404 Not Found" (halaman tidak ditemukan).

#### Hasil Akhir

Pengguna dapat membaca seluruh spesifikasi mobil dan ulasan orang lain sebelum memutuskan untuk menyewa.
