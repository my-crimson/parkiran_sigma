📌 Penjelasan Sistem Parkir Berbasis Zona

Sistem ini adalah aplikasi manajemen parkir berbasis web yang digunakan untuk mencatat kendaraan masuk dan keluar, menghitung tarif otomatis, serta memantau lokasi parkir kendaraan berdasarkan zona. Sistem ini cocok untuk area parkir gedung, mall, sekolah, rumah sakit, atau tempat umum lainnya.

Aplikasi dibangun menggunakan:

Backend: Laravel

Frontend: Blade Template + Livewire

Bahasa Pemrograman: PHP, HTML, CSS, JavaScript

Database: MySQL

Desain UI: Dominan warna merah, modern, dan mudah digunakan

Autentikasi: Multi-role (Admin, Petugas Parkir, Owner/Manajemen)

🎯 Konsep Utama: Zona Parkir

Agar kita tahu mobil parkir di mana, sistem menggunakan Zona Parkir.

Apa itu Zona Parkir?

Zona adalah pembagian area parkir berdasarkan lokasi fisik, misalnya:

Zona A – Basement

Zona B – Lantai 1

Zona C – Area Outdoor

Setiap zona memiliki:

Nama zona

Lokasi

Kapasitas total

Jumlah slot terisi & tersedia

Saat kendaraan masuk, petugas memilih zona, sehingga sistem tahu:

🚗 Kendaraan dengan plat B 1234 ABC parkir di Zona A

🔐 Sistem User & Hak Akses

Sistem memiliki login untuk semua user, dengan hak akses berbeda:

👤 Admin

Mengelola user & role

Mengelola zona parkir

Mengelola tarif dan tipe kendaraan

Melihat semua laporan

Backup & restore database

Melihat activity log

🧍 Petugas Parkir

Input kendaraan masuk

Input kendaraan keluar

Memilih zona parkir

Verifikasi pembayaran

Cetak struk parkir

Melihat riwayat transaksi

👔 Owner / Manajemen

Login & logout

Melihat laporan pendapatan

Melihat laporan okupansi zona

Monitoring performa parkir

⚙️ Fitur Utama (Sesuai Tabel yang Kamu Berikan)
1️⃣ Autentikasi & Akun

Login & logout untuk semua user

Admin bisa CRUD user & assign role

Semua user bisa ubah password sendiri

Sistem validasi hak akses (role-based access)

2️⃣ Manajemen Data Master

CRUD Zona Parkir (nama, lokasi, kapasitas)

CRUD Area Parkir

CRUD Tarif Parkir (durasi, harga, tipe kendaraan)

CRUD Tipe Kendaraan (motor, mobil, bus)

CRUD Data Kendaraan

Semua user bisa melihat kapasitas & zona parkir

3️⃣ Transaksi Parkir (Berbasis Zona)

Kendaraan Masuk

Petugas input:

Plat nomor

Tipe kendaraan

Zona parkir

Jam masuk

Sistem generate tiket masuk otomatis

Kendaraan Keluar

Petugas input plat nomor

Sistem:

Ambil data zona & waktu masuk

Hitung durasi parkir

Hitung tarif otomatis

Terapkan diskon jika member

Verifikasi pembayaran

Cetak struk parkir

4️⃣ Tracking Lokasi Kendaraan

Sistem menampilkan:

Plat nomor

Zona parkir

Status (parkir / keluar)

Admin & petugas bisa memantau kendaraan yang masih parkir

Owner hanya melihat data rekap

5️⃣ Laporan Dasar

Laporan transaksi harian

Laporan rentang waktu

Laporan per tipe kendaraan

Laporan okupansi zona (terisi vs tersedia)

Total pendapatan parkir

🎨 Desain UI (Warna Merah)

Desain aplikasi:

Dominan merah sebagai warna utama

Putih & abu-abu sebagai warna pendukung

Layout dashboard modern

Tabel data responsif

Button aksi jelas (Tambah, Edit, Hapus)

Notifikasi sukses & error yang informatif

🗄️ Struktur Database (MySQL)
Tabel Utama
users

id

name

email

password

role (admin, petugas, owner)

zona_parkir

id

nama_zona

lokasi

kapasitas

created_at

tipe_kendaraan

id

nama_tipe

tarif_parkir

id

tipe_kendaraan_id

harga_per_jam

diskon_member

kendaraan

id

plat_nomor

tipe_kendaraan_id

status (parkir / keluar)

transaksi_parkir

id

kendaraan_id

zona_id

waktu_masuk

waktu_keluar

durasi

total_bayar

metode_pembayaran

members

id

nama

plat_nomor

berlaku_hingga

✅ Kesimpulan

Dengan zona parkir, sistem bisa:

Mengetahui kendaraan parkir di mana

Mengontrol kapasitas area

Membuat laporan okupansi yang akurat

Mudah dikembangkan ke level lebih lanjut (slot detail, QR code, RFID)