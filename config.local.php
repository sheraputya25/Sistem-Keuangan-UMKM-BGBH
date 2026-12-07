<?php
/*
 * Konfigurasi LOKAL BGBH (XAMPP / localhost).
 * Simpan file ini di: BGBH-Frontend-PHP/includes/config.local.php
 * Jangan dibagikan atau di-upload ke hosting/GitHub (sudah ada di .gitignore).
 */
return [
    'host' => '127.0.0.1',
    'port' => 3306,                 // ganti ke 3307 dst. jika MySQL XAMPP bukan di port default
    'name' => 'bgbh_keuangan',      // database dibuat otomatis saat pertama dibuka
    'user' => 'root',               // default XAMPP
    'pass' => '',                   // default XAMPP kosong
    'charset' => 'utf8mb4',
    'create_database' => true,      // true = buat database otomatis (lokal)

    // Password login awal untuk username "admin" (8-72 karakter).
    // Hanya dipakai sekali saat akun admin pertama dibuat; ganti lewat menu Profil Admin.
    'initial_admin_password' => 'admin12345',
];
