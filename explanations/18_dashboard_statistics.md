### Fitur: Statistik Dasbor

#### Aksi Pengguna

Admin login ke aplikasi dan otomatis diarahkan ke halaman dasbor (Dashboard), atau mengklik menu "Dashboard".

#### Alur Proses

1. Admin membuka halaman dasbor.
2. Permintaan dikirim ke rute `GET /admin/dashboard`.
3. Middleware memastikan hanya admin yang bisa mengakses halaman ini.
4. Controller (`MenuController@showAdminDashboard`) dijalankan.
5. Sistem mengambil dan menghitung berbagai data dari database:
   - **Total Pendapatan**: Menjumlahkan uang dari semua pesanan yang sudah lunas dan tidak dibatalkan.
   - **Total Pesanan**: Menghitung jumlah semua pesanan yang tidak dibatalkan.
   - **Pesanan Aktif**: Menghitung pesanan yang sedang berjalan atau sudah dikonfirmasi.
   - **Rata-rata Bintang & Ulasan Baru**: Menghitung nilai bintang dan ulasan yang belum disetujui.
   - **Pendapatan Harian**: Menghitung total uang masuk per hari selama 3 hari terakhir.
   - **Mobil Terpopuler**: Mencari mobil mana yang paling sering disewa.
6. Controller mengirimkan semua data hitungan tersebut ke tampilan halaman dasbor (`admin.dashboard`).

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk halaman dasbor.
* **app/Http/Controllers/MenuController.php**
  * *Alasan*: Menjalankan perhitungan matematika dan pencarian data untuk ditampilkan.
* **app/Models/Reservation.php**, **app/Models/Review.php**, **app/Models/Car.php**
  * *Alasan*: Model yang datanya diambil dan dihitung oleh sistem.
* **resources/views/admin/dashboard.blade.php**
  * *Alasan*: Tampilan halaman yang berisi kotak-kotak angka statistik, grafik, dan tabel.

#### Alur Database

* **Tabel yang digunakan**: `reservations`, `reviews`, `cars`.
* **Proses yang terjadi**: Sistem hanya membaca dan menghitung data. Tidak ada data yang ditambah, diubah, atau dihapus.

#### Hasil Sukses

Sistem berhasil menghitung semua data dengan cepat. Admin melihat halaman dasbor yang berisi ringkasan pendapatan, jumlah pesanan, dan mobil terlaris secara jelas.

#### Hasil Eror

Jika ada masalah pada perintah perhitungan database (misalnya ada fungsi yang tidak didukung oleh versi database tertentu), halaman dasbor mungkin akan menampilkan pesan error (500 Server Error).

#### Hasil Akhir

Admin mendapatkan gambaran umum yang jelas mengenai kondisi bisnis penyewaan mobilnya saat ini.
