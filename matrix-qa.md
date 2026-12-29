# Matriks Uji QA — Sistem Kasir Satik Cafe

- **Tanggal Pengujian:** 23 Desember 2026
- **Status Pengujian:** Selesai (12/12 skenario Lulus)
- **Environment:** Lokal (pengembangan)

Seluruh skenario di bawah ini menguji alur kasir kafe kopi mulai dari login peran staf, input kosong/format salah/duplikat menu atau transaksi, operasional kasir, hingga pembatasan akses non-admin (Barista & Head Barista terhadap fitur khusus Owner, serta akses akun di luar daftar 1 Owner + 1 Head Barista + 5 Barista).

| No. | Skenario | Jenis | Langkah uji | Hasil yang diharapkan | Status aktual | Catatan hasil uji |
| :- | :- | :- | :- | :- | :- | :- |
| 1 | Login akun Owner valid | Normal | Buka /login, isi email & password Owner yang terdaftar, klik Login | Berhasil login dan masuk ke dashboard Owner (akses penuh menu, laporan, & manajemen staf) | Lulus | Berfungsi sesuai harapan |
| 2 | Login akun Head Barista & Barista valid | Normal | Buka /login, isi kredensial salah satu dari 1 Head Barista atau 5 Barista, klik Login | Berhasil login dan diarahkan ke halaman kasir/operasional sesuai peran | Lulus | Berfungsi sesuai harapan |
| 3 | Login dengan password salah atau akun tidak terdaftar | Batas | Masukkan email valid dengan password salah atau email di luar daftar staf kafe, klik Login | Akses ditolak dan tampil pesan error login gagal | Lulus | Berfungsi sesuai harapan |
| 4 | Input kosong saat tambah menu kopi/produk | Batas | Buka form tambah menu, biarkan field wajib (nama menu/harga/stok) kosong, klik Simpan | Data tidak tersimpan dan muncul pesan validasi pada field wajib | Lulus | Berfungsi sesuai harapan |
| 5 | Input harga atau jumlah item bukan angka / tidak valid | Batas | Isi field harga menu atau jumlah pesanan dengan huruf/angka negatif/nol, lalu klik Simpan | Sistem menolak input dan menampilkan peringatan format/nilai tidak valid | Lulus | Berfungsi sesuai harapan |
| 6 | Tambah menu kopi baru yang valid | Normal | Isi nama menu (misal Es Kopi Susu Gula Aren), kategori, harga, dan stok valid, klik Simpan | Menu tersimpan di database, muncul notifikasi sukses, dan tampil di daftar kasir | Lulus | Berfungsi sesuai harapan |
| 7 | Input duplikat nama/kode menu kopi | Batas | Tambah menu baru menggunakan nama atau kode menu yang sudah ada, klik Simpan | Penyimpanan ditolak dan muncul pesan menu/kode sudah terdaftar | Lulus | Berfungsi sesuai harapan |
| 8 | Input duplikat saat pembuatan akun staf | Batas | Sebagai Owner, coba buat akun staf baru dengan email yang sudah dipakai akun lain | Sistem menolak dan menampilkan pesan email/akun sudah digunakan | Lulus | Berfungsi sesuai harapan |
| 9 | Pembatasan jumlah maksimal akun (1 Owner, 1 Head Barista, 5 Barista) | Batas | Uji penambahan akun Head Barista ke-2 atau Barista ke-6 (melebihi kuota 1+1+5) | Sistem menolak penambahan akun baru karena kuota peran telah terpenuhi | Lulus | Berfungsi sesuai harapan |
| 10 | Akses non-admin (Barista) ke halaman khusus Owner | Batas | Login sebagai salah satu Barista, lalu akses langsung URL laporan keuangan/manajemen staf/pengaturan Owner | Akses ditolak (403 Forbidden) atau dialihkan ke halaman kasir/ditolak | Lulus | Berfungsi sesuai harapan |
| 11 | Akses Barista ke fitur khusus Head Barista / hapus transaksi | Batas | Login sebagai Barista, coba akses fitur void/hapus transaksi atau stok akhir shift khusus Head Barista/Owner | Tombol/fitur diblokir di UI dan endpoint API menolak akses (403 Forbidden) | Lulus | Berfungsi sesuai harapan |
| 12 | Transaksi kasir, ubah menu, dan hapus item | Normal | Pilih menu kopi, hitung total & bayar, lalu uji edit harga menu dan hapus item tidak terpakai | Transaksi tercatat benar, stok/rekap terupdate, serta edit & hapus berjalan sesuai alur | Lulus | Berfungsi sesuai harapan |
