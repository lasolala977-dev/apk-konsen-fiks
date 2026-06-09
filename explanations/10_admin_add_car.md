### Fitur: Admin Tambah Mobil

#### Aksi Pengguna

Admin mengklik tombol "Tambah Mobil Baru", mengisi formulir lengkap tentang mobil tersebut (seperti merek, harga, plat nomor), mengunggah foto mobil, lalu menekan tombol simpan.

#### Alur Proses

1. Admin membuka halaman form tambah mobil (`GET /admin/cars/create`).
2. Admin mengisi form dan foto, lalu mengirimkannya.
3. Permintaan dikirim ke rute `POST /admin/cars`.
4. Middleware memastikan bahwa tindakan ini dilakukan oleh admin.
5. Controller (`CarController@store`) dijalankan.
6. Sistem memvalidasi input: misalnya memastikan plat nomor belum pernah terdaftar, harga harus berupa angka, dan file harus berupa gambar.
7. Jika input lolos validasi, sistem menyimpan file gambar ke dalam folder server (`storage/app/public/images/cars`).
8. Sistem menyiapkan data mobil baru, termasuk alamat URL dari gambar yang baru saja diunggah.
9. Sistem menyimpan data mobil tersebut ke tabel database menggunakan `Car::create()`.
10. Admin diarahkan kembali ke halaman daftar mobil.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk menampilkan form dan menyimpan data.
* **app/Http/Controllers/CarController.php**
  * *Alasan*: Menangani validasi, upload foto, dan menyimpan data ke database.
* **app/Http/Middleware/CheckAdmin.php**
  * *Alasan*: Memastikan hanya admin yang bisa menambah mobil.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk menyimpan data ke tabel `cars` di database.
* **resources/views/admin/createCar.blade.php**
  * *Alasan*: Tampilan formulir untuk menambahkan mobil, yang mendukung pengunggahan file gambar.

#### Alur Database

* **Tabel yang digunakan**: `cars`.
* **Data yang dibuat**: Satu baris data baru ditambahkan ke tabel `cars`, berisi semua informasi spesifikasi mobil dan lokasi gambarnya.

#### Hasil Sukses

Foto mobil berhasil tersimpan di server, dan data mobil berhasil masuk ke database. Admin dikembalikan ke halaman daftar mobil dengan pesan "Mobil berhasil ditambahkan". Mobil baru ini akan langsung muncul di halaman utama aplikasi jika statusnya diisi "tersedia".

#### Hasil Eror

* Jika ada input yang salah (misalnya plat nomor sudah ada), admin dikembalikan ke form dengan teks peringatan berwarna merah.
* Jika ada masalah saat menyimpan gambar (seperti folder penuh), sistem akan menangkap error tersebut dan menampilkan pesan peringatan secara umum.

#### Hasil Akhir

Mobil baru telah terdaftar di aplikasi dan siap untuk disewakan.
