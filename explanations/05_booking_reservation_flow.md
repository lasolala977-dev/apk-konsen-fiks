### Fitur: Alur Pemesanan / Reservasi

#### Aksi Pengguna

Pengguna mengklik tombol "Sewa Sekarang" pada sebuah mobil. Mereka mengisi tanggal mulai, tanggal selesai, dan catatan (opsional), lalu menekan tombol submit untuk memesan.

#### Alur Proses

**Fase 1: Menampilkan Form**
1. Pengguna mengklik tombol sewa.
2. Permintaan dikirim ke rute `GET /reservations/create/{car}`.
3. Middleware memastikan pengguna sudah login.
4. Controller (`CarController@showReservationForm` atau `ReservationController@create`) dijalankan.
5. Sistem mengecek apakah mobil tersebut statusnya "tersedia". Jika tidak, pengguna dikembalikan.
6. Sistem menampilkan halaman form sewa dengan data mobil tersebut.

**Fase 2: Menyimpan Pesanan**
1. Pengguna mengisi dan mengirimkan form.
2. Permintaan dikirim ke rute `POST /reservations`.
3. Middleware memastikan pengguna sudah login.
4. Controller (`CarController@processReservation` atau `ReservationController@store`) dijalankan.
5. Sistem memastikan tanggal mulai tidak lewat, dan tanggal selesai harus setelah tanggal mulai.
6. Sistem mengecek lagi apakah mobil masih "tersedia".
7. Sistem menghitung berapa hari mobil disewa.
8. Sistem mengecek apakah jumlah hari memenuhi syarat minimal sewa mobil tersebut.
9. Sistem menghitung total harga (harga per hari dikali jumlah hari).
10. Sistem menyimpan data pemesanan ke database (`reservations`) dengan status "menunggu" dan status pembayaran "belum_bayar".
11. Pengguna diarahkan ke halaman pembayaran.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk menampilkan dan mengirim form pemesanan.
* **app/Http/Controllers/ReservationController.php** (atau `CarController.php`)
  * *Alasan*: Mengatur perhitungan tanggal, harga, dan proses penyimpanan pesanan.
* **app/Models/Reservation.php**
  * *Alasan*: Berinteraksi dengan tabel `reservations` di database.
* **app/Models/Car.php**
  * *Alasan*: Mengambil data mobil untuk dicek ketersediaan dan harganya.
* **resources/views/createReservation.blade.php**
  * *Alasan*: Tampilan formulir penyewaan mobil.

#### Alur Database

* **Tabel yang digunakan**: `cars`, `reservations`.
* **Data yang dibuat**: Menambahkan baris baru di tabel `reservations` yang berisi ID pengguna, ID mobil, tanggal, total harga, dan status pemesanan.
* **Data yang diubah**: Tidak ada (status mobil tetap "tersedia" sampai admin mengonfirmasi pembayaran).

#### Hasil Sukses

Pemesanan berhasil dibuat, dan pengguna langsung diarahkan ke halaman untuk mengunggah bukti pembayaran.

#### Hasil Eror

* Jika form salah isi (misal tanggal selesai lebih dulu dari tanggal mulai), pengguna dikembalikan dengan pesan peringatan.
* Jika hari sewa kurang dari batas minimal, muncul pesan "Minimal sewa X hari untuk mobil ini".
* Jika mobil tiba-tiba tidak tersedia, muncul pesan "Mobil tidak tersedia untuk disewa".

#### Hasil Akhir

Pesanan tercatat di sistem, dan pengguna melihat halaman "Upload Bukti Pembayaran".
