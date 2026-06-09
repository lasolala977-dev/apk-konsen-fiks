### Fitur: Cetak Laporan Mobil

#### Aksi Pengguna

Admin menekan tombol "Cetak Laporan Mobil" untuk membuat dan mengunduh file PDF yang berisi daftar semua mobil beserta status ketersediaannya.

#### Alur Proses

1. Admin menekan tombol cetak laporan.
2. Permintaan dikirim ke rute `GET /admin/reports/cars`.
3. Middleware memastikan akses ini dilakukan oleh admin.
4. Controller (`ReportController@exportCarsPdf`) dijalankan.
5. Sistem mengambil semua data mobil dari database.
6. Sistem memasukkan data mobil tersebut ke dalam tampilan halaman template khusus PDF (`admin.reports.cars_pdf`).
7. Halaman template tersebut kemudian diubah menjadi dokumen berekstensi `.pdf`.
8. Sistem mengirimkan file PDF tersebut ke browser admin agar langsung terunduh.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk mendownload PDF mobil.
* **app/Http/Controllers/ReportController.php**
  * *Alasan*: Menangani proses pengambilan data mobil dan mengubahnya menjadi PDF.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk mengambil daftar semua mobil dari database.
* **resources/views/admin/reports/cars_pdf.blade.php**
  * *Alasan*: Tampilan kerangka laporan berupa tabel (Merek, Plat Nomor, Status) yang dirancang agar rapi saat dicetak di kertas.

#### Alur Database

* **Tabel yang digunakan**: `cars`.
* **Proses yang terjadi**: Sistem hanya menarik semua data yang ada di tabel mobil untuk ditampilkan. Tidak ada data yang ditambah atau dihapus.

#### Hasil Sukses

Browser admin akan otomatis memunculkan kotak dialog unduhan (download) untuk menyimpan file bernama `laporan_mobil.pdf`.

#### Hasil Eror

Jika ada masalah pada pengaturan pembuat PDF di server (misalnya *font* tidak terbaca), proses ini bisa memunculkan halaman error.

#### Hasil Akhir

Admin mendapatkan dokumen PDF yang merangkum inventaris seluruh armada mobil rental perusahaan.
