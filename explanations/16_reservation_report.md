### Fitur: Cetak Laporan Pesanan

#### Aksi Pengguna

Admin membuka halaman laporan, lalu mengklik tombol "Cetak Laporan Pesanan" untuk mengunduh dokumen PDF yang berisi daftar semua transaksi pemesanan.

#### Alur Proses

1. Admin mengklik tombol "Cetak".
2. Permintaan dikirim ke rute `GET /admin/reports/reservations`.
3. Middleware memastikan pengguna adalah admin.
4. Controller (`ReportController@exportReservationsPdf`) dijalankan.
5. Sistem mengambil semua data pesanan dari database, termasuk data nama pengguna dan mobil yang disewa.
6. Sistem menggunakan data tersebut untuk mengisi halaman template khusus (`admin.reports.reservations_pdf`).
7. Halaman template tersebut kemudian dikonversi (diubah) menjadi format file PDF menggunakan pustaka pembuat PDF.
8. Setelah PDF selesai dibuat, sistem akan mengirimkan file PDF tersebut agar otomatis terunduh (ter-download) oleh komputer admin.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk tombol cetak laporan.
* **app/Http/Controllers/ReportController.php**
  * *Alasan*: Menjalankan logika pengambilan data dan pembuatan PDF.
* **app/Models/Reservation.php**
  * *Alasan*: Digunakan untuk mengambil data pesanan dari database.
* **resources/views/admin/reports/reservations_pdf.blade.php**
  * *Alasan*: Tampilan desain halaman (tabel hitam putih yang rapi) yang khusus dibuat untuk dicetak ke PDF, tanpa ada tombol atau menu navigasi.

#### Alur Database

* **Tabel yang digunakan**: `reservations`, `cars`, `data_user`.
* **Proses yang terjadi**: Sistem hanya membaca data pesanan, nama pelanggan, dan nama mobil untuk dimasukkan ke laporan. Tidak ada data yang diubah.

#### Hasil Sukses

Komputer admin akan otomatis mengunduh file dokumen bernama `laporan_reservasi.pdf`. File ini berisi tabel rapi yang menampilkan data peminjam, mobil, tanggal, dan pendapatan kotor.

#### Hasil Eror

Jika aplikasi pembuat PDF di server bermasalah (misalnya tidak terinstal dengan benar), proses pembuatan PDF akan gagal dan sistem akan menampilkan error 500 (kesalahan server).

#### Hasil Akhir

Admin mendapatkan salinan dokumen laporan berformat PDF untuk disimpan atau dicetak ke kertas.
