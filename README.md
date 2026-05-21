# 🩸 SIDARA BANTEN

### Sistem Informasi Donor dan Bank Darah Berbasis Web

SIDARA BANTEN (Sistem Informasi Donor dan Bank Darah Banten) merupakan aplikasi berbasis web yang dirancang untuk membantu proses pengelolaan donor darah dan bank darah secara terintegrasi di wilayah Provinsi Banten. Sistem ini memudahkan masyarakat dalam melakukan pendaftaran donor darah, pengajuan permintaan darah, melihat stok darah, serta membantu petugas dan admin dalam pengelolaan data dan laporan.

---

# 📌 Fitur Utama

## 👤 Fitur User / Masyarakat

* Registrasi akun
* Login user
* Pendaftaran donor darah
* Pengajuan permintaan darah
* Melihat stok darah
* Melihat riwayat donor dan permintaan darah
* Cetak kartu donor / permintaan darah
* Edit profil akun

---

## 🏥 Fitur Petugas

* Login petugas
* Validasi donor darah
* Pengelolaan permintaan darah
* Pengelolaan stok darah
* Pengelolaan laporan
* Pengelolaan akun user

---

## ⚙️ Fitur Admin

* Dashboard admin
* Kelola akun petugas
* Kelola akun user
* Kelola data donor
* Kelola stok darah
* Kelola permintaan darah
* Kelola laporan
* Pengaturan sistem

---

# 🛠️ Teknologi yang Digunakan

| Teknologi  | Keterangan         |
| ---------- | ------------------ |
| PHP        | Bahasa Pemrograman |
| MySQL      | Database           |
| XAMPP      | Local Server       |
| HTML/CSS   | Tampilan Antarmuka |
| JavaScript | Interaksi Sistem   |
| Bootstrap  | Framework UI       |

---

# 🗂️ Struktur Database

Database SIDARA BANTEN terdiri dari 11 tabel utama:

1. users
2. member_users
3. blood_groups
4. blood_stock
5. donors
6. donation_history
7. blood_requests
8. stock_transactions
9. eligibility_screenings
10. notifications
11. contact_messages

---

# 🔄 Alur Sistem

## User

1. Registrasi akun
2. Login ke sistem
3. Melakukan donor darah / permintaan darah
4. Data diproses oleh petugas
5. User dapat melihat riwayat dan mencetak kartu

## Petugas

1. Login petugas
2. Validasi donor darah
3. Kelola stok darah
4. Kelola permintaan darah
5. Membuat laporan

## Admin

1. Login admin
2. Mengelola seluruh data sistem
3. Mengelola akun user dan petugas
4. Mengelola laporan dan pengaturan sistem

---

# 🚀 Cara Menjalankan Program

## 1. Clone Repository

```bash
git clone https://github.com/username/Web-SIDARA-BANTEN.git
```

---

## 2. Pindahkan Folder Project

Pindahkan folder project ke directory:

```bash
C:/xampp/htdocs/
```

---

## 3. Jalankan XAMPP

Aktifkan:

* Apache
* MySQL

---

## 4. Import Database

1. Buka phpMyAdmin
2. Buat database baru:

```sql
sidara_bank_darah
```

3. Import file database `.sql`

---

## 5. Jalankan Program

Buka browser dan akses:

```bash
http://localhost/sidara_banten_revisi_final
```

---

# 📍 Wilayah Cakupan

Sistem digunakan untuk wilayah Provinsi Banten:

* Kabupaten Tangerang
* Kabupaten Serang
* Kabupaten Pandeglang
* Kabupaten Lebak
* Kota Tangerang
* Kota Tangerang Selatan
* Kota Serang
* Kota Cilegon

---

# 🎯 Tujuan Sistem

* Mempermudah proses donor darah
* Membantu pengelolaan bank darah
* Menyediakan informasi stok darah
* Membantu admin dan petugas dalam pengelolaan data
* Meningkatkan efektivitas pelayanan donor darah

---

# 📖 Pengembangan Selanjutnya

* Integrasi notifikasi WhatsApp/email
* Fitur maps lokasi donor darah
* Validasi NIK otomatis
* Dashboard statistik interaktif
* Versi mobile application
* Peningkatan keamanan sistem

---

# 👨‍💻 Developer

SIDARA BANTEN dikembangkan sebagai project sistem informasi donor dan bank darah berbasis web menggunakan PHP dan MySQL.
