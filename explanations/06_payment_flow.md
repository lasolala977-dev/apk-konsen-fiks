### Fitur: Alur Pembayaran

#### Aksi Pengguna

Pengguna membuka halaman pembayaran untuk pesanan mereka. Mereka memilih foto bukti transfer, lalu mengklik tombol "Upload Bukti Pembayaran".

#### Alur Proses

**Fase 1: Tampil Halaman Pembayaran**
1. Permintaan dikirim ke rute `GET /payments/{id}`.
2. Middleware memastikan pengguna sudah login.
3. Controller (`PaymentController@show`) dijalankan.
4. Sistem mencari data pemesanan (`Reservation`) dan memastikan bahwa pesanan tersebut benar-benar milik pengguna yang sedang login.
5. Sistem menampilkan halaman `paymentsShow` yang berisi petunjuk transfer dan form upload.

**Fase 2: Proses Upload Bukti Pembayaran**
1. Pengguna mengunggah gambar dan menekan tombol kirim.
2. Permintaan dikirim ke rute `POST /payments/{id}/process`.
3. Middleware memastikan pengguna sudah login.
4. Controller (`PaymentController@process`) dijalankan.
5. Sistem memastikan file yang diunggah adalah gambar (seperti JPG atau PNG) dengan ukuran maksimal 2MB.
6. Sistem menyimpan file gambar tersebut ke dalam folder penyimpanan server (`storage/app/public/images/payments`).
7. Sistem mengambil data pesanan.
8. Sistem memperbarui pesanan: menyimpan lokasi gambar ke kolom `payment_proof` dan mengubah status pembayaran menjadi `menunggu_verifikasi`.
9. Pengguna diarahkan ke halaman pemberitahuan sukses (`GET /payments/{id}/success`).

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute halaman pembayaran dan rute proses upload.
* **app/Http/Controllers/PaymentController.php**
  * *Alasan*: Menangani proses upload file gambar dan update data.
* **app/Models/Reservation.php**
  * *Alasan*: Digunakan untuk mencari pesanan dan memperbarui datanya.
* **resources/views/paymentsShow.blade.php**
  * *Alasan*: Tampilan formulir upload bukti transfer.
* **resources/views/paymentsSuccess.blade.php**
  * *Alasan*: Tampilan pesan konfirmasi bahwa pembayaran sedang dicek.

#### Alur Database

* **Tabel yang digunakan**: `reservations`.
* **Data yang diubah**: Mengisi kolom `payment_proof` dengan nama file gambar dan mengubah `payment_status` menjadi 'menunggu_verifikasi'.

#### Hasil Sukses

Foto bukti transfer berhasil disimpan di server. Data pesanan diperbarui. Pengguna melihat halaman konfirmasi sukses.

#### Hasil Eror

* Jika file terlalu besar atau bukan gambar, pengguna dikembalikan ke halaman form dengan pesan peringatan.
* Jika pesanan tidak ditemukan atau milik orang lain, sistem akan menampilkan halaman error 404 atau 403.

#### Hasil Akhir

Pengguna mengetahui bahwa bukti pembayaran mereka sudah terkirim dan tinggal menunggu persetujuan dari admin.
