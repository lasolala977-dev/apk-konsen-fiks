### Fitur: Admin Update Status Pesanan

#### Aksi Pengguna

Admin melihat daftar semua pesanan. Di sana, admin bisa mengklik tombol aksi seperti "Setujui", "Tolak", "Selesai", atau "Update Status" untuk mengubah status pesanan.

#### Alur Proses

1. Admin mengklik tombol aksi (misalnya tombol "Setujui") pada salah satu pesanan.
2. Permintaan dikirim ke rute tertentu, contohnya `POST /admin/reservations/{id}/approve`.
3. Middleware memastikan bahwa pengguna yang melakukan ini benar-benar admin yang sedang login.
4. Controller (`ReservationController@approve` atau `updateStatus`) dijalankan.
5. Sistem mencari data pesanan tersebut di database berdasarkan ID-nya.
6. Tergantung tombol apa yang diklik, sistem akan melakukan:
   - **Setujui (Approve)**: Status pesanan menjadi "dikonfirmasi" dan status pembayaran menjadi "lunas". Status mobil yang dipesan akan berubah menjadi "disewa".
   - **Tolak (Reject)**: Status pesanan menjadi "dibatalkan" dan status pembayaran "gagal". Mobil kembali menjadi "tersedia".
   - **Selesai (Complete)**: Status pesanan menjadi "selesai". Mobil kembali menjadi "tersedia".
7. Perubahan data pesanan dan mobil tersebut disimpan ke database.
8. Admin dikembalikan ke halaman daftar pesanan dengan pesan sukses.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk semua aksi admin pada pesanan (`/admin/reservations/...`).
* **app/Http/Controllers/ReservationController.php**
  * *Alasan*: Menjalankan kode untuk mengubah status pesanan dan status mobil.
* **app/Http/Middleware/CheckAdmin.php**
  * *Alasan*: Mencegah pengguna biasa atau orang yang belum login agar tidak bisa melakukan ini.
* **app/Models/Reservation.php**
  * *Alasan*: Digunakan untuk mengubah status di tabel pesanan.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk mengubah status mobil (tersedia atau disewa).
* **resources/views/admin/reservations.blade.php**
  * *Alasan*: Tampilan tabel daftar pesanan yang berisi tombol-tombol aksi tersebut.

#### Alur Database

* **Tabel yang digunakan**: `reservations`, `cars`.
* **Data yang diubah**: 
  - Kolom `status` dan `payment_status` pada tabel `reservations`.
  - Kolom `status` pada tabel `cars` (ketersediaan mobil).

#### Hasil Sukses

Sistem berhasil menyimpan perubahan status di database. Admin melihat pesan sukses hijau (misal: "Pesanan berhasil disetujui") di halaman daftar pesanan.

#### Hasil Eror

Jika pesanan tidak ditemukan di database, akan muncul error 404. Jika pengguna biasa mencoba mengakses rute ini, mereka akan dikeluarkan ke halaman login dengan pesan "Akses ditolak".

#### Hasil Akhir

Status pesanan berubah, yang langsung terlihat oleh admin dan pelanggan di halaman mereka. Mobil yang bersangkutan akan terkunci (tidak bisa disewa orang lain) atau kembali tersedia sesuai keputusan admin.
