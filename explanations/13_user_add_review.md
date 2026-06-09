### Fitur: Pengguna Menambah Ulasan

#### Aksi Pengguna

Pengguna membuka halaman "Ulasan Saya" atau riwayat pesanan yang sudah selesai. Mereka memilih jumlah bintang (1-5) dan menuliskan komentar untuk mobil yang pernah mereka sewa, lalu mengklik tombol "Kirim Ulasan".

#### Alur Proses

1. Pengguna mengirim form ulasan.
2. Permintaan dikirim ke rute `POST /reviews`.
3. Middleware memastikan pengguna sudah login.
4. Controller (`ReviewController@store` atau `CarController@submitReview`) dijalankan.
5. Sistem memastikan data yang diisi benar: mobilnya ada di database, rating berupa angka 1-5, dan komentar tidak lebih dari 500 karakter.
6. Sistem menyimpan ulasan baru tersebut ke dalam database (tabel `reviews`).
7. Ulasan yang baru dikirim akan memiliki status awal "menunggu" (belum langsung tampil) dan terhubung dengan akun pengguna yang mengirimnya.
8. Pengguna dikembalikan ke halaman sebelumnya.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk form ulasan.
* **app/Http/Controllers/ReviewController.php**
  * *Alasan*: Menjalankan pengecekan data dan menyimpan ulasan.
* **app/Http/Middleware/CheckUser.php**
  * *Alasan*: Memastikan pengguna sudah login sebelum bisa mengulas.
* **app/Models/Review.php**
  * *Alasan*: Menghubungkan sistem dengan tabel ulasan di database.
* **resources/views/reviews/index.blade.php**
  * *Alasan*: Tampilan formulir untuk mengisi bintang dan komentar.

#### Alur Database

* **Tabel yang digunakan**: `reviews`.
* **Data yang dibuat**: Satu baris data ulasan baru ditambahkan ke tabel.

#### Hasil Sukses

Ulasan berhasil disimpan ke database dengan status "menunggu". Pengguna melihat pesan sukses di layar yang memberitahukan bahwa ulasan sedang menunggu persetujuan admin.

#### Hasil Eror

Jika form tidak diisi dengan benar (misalnya komentar kosong), sistem akan menolak dan mengembalikan pengguna ke form ulasan dengan pesan error.

#### Hasil Akhir

Sistem telah menerima ulasan dari pengguna dan siap untuk diperiksa oleh admin.
