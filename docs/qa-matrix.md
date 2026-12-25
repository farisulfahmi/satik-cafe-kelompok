# Matriks Uji QA — Satik Cafe (Hari 8 & 9)

| No  | Skenario Uji                           | Langkah / Input                                                             | Hasil yang Diharapkan                                                                     | Status  |
| :-- | :------------------------------------- | :-------------------------------------------------------------------------- | :---------------------------------------------------------------------------------------- | :------ |
| 1   | Seeder & migrasi bersih                | Jalankan `php artisan migrate:fresh --seed`                                 | Semua tabel & 10+ data nyata Satik Cafe + akun `owner`, `head_barista`, & `barista` masuk | Pending |
| 2   | Akses halaman Menu QR publik           | Buka `/` sebagai pengunjung tanpa login                                     | Halaman profil UMKM & menu tersedia (`is_available = true`) tampil dengan baik            | Pending |
| 3   | Proteksi rute CRUD oleh non-owner      | Login sebagai `barista`, lalu akses `/menus` atau `/categories`             | Ditolak dengan status `403` (`Akses ditolak untuk peran Anda.`)                           | Pending |
| 4   | Tambah menu dengan input kosong        | Submit form `menus.store` tanpa mengisi `name`, `menu_category_id`, `harga` | Gagal validasi, tampil pesan error per kolom, input lain tetap ada (`old()`)              | Pending |
| 5   | Tambah menu nama duplikat              | Submit form `menus.store` dengan nama menu yang sudah ada                   | Gagal validasi `unique` dengan pesan nama menu sudah ada                                  | Pending |
| 6   | Edit menu dengan nama miliknya sendiri | Buka form edit menu, ubah harga saja tanpa ubah nama, lalu simpan           | Berhasil di-_update_ tanpa error `unique` (`ignore` ID sendiri)                           | Pending |
| 7   | Edit menu dengan nama milik menu lain  | Ubah nama menu menjadi nama menu lain yang sudah ada, lalu simpan           | Gagal validasi `unique`                                                                   | Pending |
| 8   | Pencarian kategori & menu              | Isi kolom `search` di halaman daftar kategori atau menu lalu submit         | Daftar tersaring sesuai kata kunci                                                        | Pending |
| 9   | Flag `is_best_seller` & `is_available` | Centang `is_best_seller` atau matikan `is_available`, lalu cek `/`          | Badge Best Seller muncul / menu tidak tersedia tidak tampil di katalog publik             | Pending |
| 10  | Hapus data dengan konfirmasi           | Klik Hapus pada kategori kosong atau menu, konfirmasi, lalu submit          | Record terhapus dan muncul _flash message_ sukses                                         | Pending |
