### Fitur: Admin Edit Mobil

#### Aksi Pengguna

Admin mengklik tombol "Edit" di sebelah daftar mobil, mengubah informasi di dalam formulir (seperti mengubah harga atau mengganti foto mobil), lalu menekan tombol simpan.

#### Alur Proses

1. Admin membuka form edit (`GET /admin/cars/{car}/edit`). Kolom pada form ini sudah terisi otomatis dengan data mobil yang saat ini ada di database.
2. Admin mengirim form yang sudah diubah.
3. Permintaan dikirim ke rute `POST /admin/cars/{car}` untuk proses update.
4. Middleware memastikan akses ini dilakukan oleh admin.
5. Controller (`CarController@update`) dijalankan.
6. Sistem memvalidasi data yang dikirim.
7. Sistem mengecek apakah admin mengunggah foto baru:
   - Jika iya, sistem akan menghapus file foto mobil yang lama dari server (`Storage::delete`).
   - Sistem lalu menyimpan foto yang baru dan memperbarui data alamat gambarnya.
8. Sistem menyimpan semua perubahan teks (seperti harga atau fitur) ke database menggunakan `$car->update()`.
9. Admin dikembalikan ke halaman daftar mobil.

#### File yang Terlibat

* **routes/web.php**
  * *Alasan*: Mengatur rute untuk halaman edit dan proses update.
* **app/Http/Controllers/CarController.php**
  * *Alasan*: Menangani proses menghapus foto lama, upload foto baru, dan update database.
* **app/Http/Middleware/CheckAdmin.php**
  * *Alasan*: Mencegah pengguna selain admin melakukan edit.
* **app/Models/Car.php**
  * *Alasan*: Digunakan untuk melakukan update pada tabel database.
* **resources/views/admin/updateCar.blade.php**
  * *Alasan*: Tampilan formulir HTML yang sudah terisi dengan data mobil lama.

#### Alur Database

* **Tabel yang digunakan**: `cars`.
* **Data yang diubah**: Baris data milik mobil yang bersangkutan akan diperbarui dengan data baru yang dimasukkan admin.

#### Hasil Sukses

Foto lama (jika diganti) terhapus dari server agar memori tidak penuh. Data mobil yang baru berhasil disimpan. Admin melihat pesan "Mobil berhasil diperbarui" di halaman daftar mobil.

#### Hasil Eror

* Jika form diisi dengan tidak benar (misalnya nama mobil dihapus), form akan ditolak dan admin diminta memperbaiki input yang salah.

#### Hasil Akhir

Informasi mobil yang terbaru sudah tersimpan dan akan langsung terlihat oleh semua pengunjung website.
