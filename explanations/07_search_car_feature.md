### Fitur: Pencarian Mobil

#### Aksi Pengguna

Pengguna mengetik kata kunci pencarian, memilih filter (seperti kategori, transmisi, atau harga), lalu mengklik tombol "Cari".

#### Alur Proses

1. Pengguna mengirim form pencarian.
2. Permintaan dikirim ke rute `GET /cars/search` (atau `GET /cars`).
3. Semua orang bisa mengakses fitur ini (tidak harus login).
4. Controller (`CarController@search` atau `index`) dijalankan.
5. Sistem mulai menyiapkan query (pencarian database) untuk model `Car`.
6. Sistem memeriksa filter apa saja yang diisi oleh pengguna:
   - Jika isi nama merek (`brand`), sistem akan mencari mobil dengan merek tersebut.
   - Jika isi kategori, sistem memfilter berdasarkan kategori.
   - Begitu juga untuk transmisi, rentang harga, dan lain-lain.
7. Sistem mengurutkan hasil pencarian, biasanya berdasarkan nama merek (abjad).
8. Sistem membagi hasil pencarian ke dalam beberapa halaman (paginasi), misalnya 12 mobil per halaman.
9. Controller menampilkan halaman `cars` beserta daftar mobil hasil pencarian.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute pencarian.
* **app/Http/Controllers/CarController.php**
  * *Alasan*: Memiliki logika untuk membangun perintah pencarian secara fleksibel berdasarkan input pengguna.
* **app/Models/Car.php**
  * *Alasan*: Model untuk tabel mobil di database.
* **resources/views/cars.blade.php**
  * *Alasan*: Tampilan daftar mobil yang muncul dalam bentuk kotak (grid).

#### Alur Database

* **Tabel yang digunakan**: `cars`.
* **Proses yang terjadi**: Sistem hanya membaca data (SELECT) dari database menggunakan kondisi (WHERE) yang sesuai dengan filter pencarian pengguna.

#### Hasil Sukses

Database berhasil menemukan mobil yang sesuai dengan permintaan pengguna. Sistem menampilkan daftar mobil tersebut di halaman, lengkap dengan tombol untuk pindah halaman (paginasi) jika hasilnya banyak.

#### Hasil Eror

Fitur ini menggunakan metode GET, jadi sangat aman dari error fatal. Jika tidak ada mobil yang cocok dengan pencarian, sistem tidak akan error, melainkan hanya menampilkan halaman kosong dengan tulisan "Tidak ada mobil yang ditemukan".

#### Hasil Akhir

Pengguna dapat melihat daftar mobil yang sesuai dengan kriteria yang mereka inginkan.
