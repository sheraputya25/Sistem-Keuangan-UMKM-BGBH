SISTEM INFORMASI KEUANGAN BGBH
===============================

CARA MENJALANKAN (XAMPP, Windows)
1. Salin folder BGBH-Frontend-PHP ke C:\xampp\htdocs\
2. Di XAMPP Control Panel, Start **Apache** DAN **MySQL**.
3. Salin includes/config.local.php.example menjadi includes/config.local.php.
4. Atur initial_admin_password dengan password unik 8–72 karakter.
5. Buka http://localhost/BGBH-Frontend-PHP/ lalu login dengan username admin dan password yang tadi dipilih.
6. Setelah login, buka menu Profil Admin untuk mengubah nama, foto profil, dan password.

Database "bgbh_keuangan" dan semua tabelnya dibuat OTOMATIS saat pertama dibuka.
Tidak perlu import database.sql (hanya salinan skema).
Pengaturan koneksi ada di includes/config.local.php; file ini berisi rahasia dan jangan dibagikan.
Password awal hanya digunakan ketika akun admin pertama kali dibuat. Setelah itu, boleh dikosongkan.

CARA MENYIAPKAN DATABASE DI HOSTING
1. Buat database MySQL dan user melalui panel hosting (misalnya cPanel), lalu berikan user akses ke database.
2. Salin includes/config.local.php.example menjadi includes/config.local.php, lalu isi host, name, user, dan pass dari hosting.
3. Set create_database menjadi false karena database di hosting biasanya harus dibuat dari panel hosting.
4. Isi initial_admin_password jika database masih baru; password ini hanya dipakai untuk membuat akun pertama.
5. Upload aplikasi ke hosting. Jangan unggah atau bagikan config.local.php bersama source code.
6. Pastikan hosting memakai PHP dengan ekstensi PDO MySQL aktif, lalu buka alamat situs.
   Tabel aplikasi akan dibuat otomatis saat pertama kali dibuka; database kosong tidak perlu diimpor.

SEBELUM SOURCE CODE DIBAGIKAN
- Jangan sertakan includes/config.local.php. Simpan file tersebut hanya di komputer/hosting yang menjalankan aplikasi.
- Kredensial database yang pernah tertulis di source harus diganti melalui panel hosting.
- database.sql hanya berisi skema; jangan menambahkan data transaksi atau akun asli ke file tersebut.

KONDISI AWAL
- Modal, penjualan, dan pengeluaran KOSONG (mulai dari nol).
- Hanya daftar menu (Data Produk) yang sudah terisi, supaya kasir bisa langsung dipakai.
  Ubah/hapus lewat menu Data Produk.

LAPORAN
Dashboard dan keempat laporan (Penjualan, Pengeluaran, Modal, Laba Bersih) punya pilihan
Harian / Mingguan / Bulanan / Tahunan, tombol sebelumnya/berikutnya, dan pemilih tanggal.
- Laba bersih = total penjualan - total pengeluaran pada periode itu.
- Minggu dihitung Senin-Minggu.
- Tombol "Cetak / Simpan PDF" menyimpan laporan sesuai periode yang sedang dibuka.

BELUM ADA
- Laba kotor / HPP per produk (belum ada harga modal per produk).

FOTO PRODUK
- Saat menambah produk di Data Produk, pilih foto JPG, PNG, atau WebP (maksimal 5 MB).
- Foto tersimpan di folder uploads/produk dan otomatis tampil di daftar produk serta kasir.
