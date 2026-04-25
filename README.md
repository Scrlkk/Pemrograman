<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# 📦 Sistem CRUD Produk - Manual Pengguna

---

## 📋 Daftar Isi

1. [Tentang Aplikasi](#tentang-aplikasi)
2. [Fitur Utama](#fitur-utama)
3. [Persyaratan Sistem](#persyaratan-sistem)
4. [Instalasi](#instalasi)
5. [Sistem Role & Akses](#sistem-role--akses)
6. [Panduan Pengguna](#panduan-pengguna)
7. [Troubleshooting](#troubleshooting)

---

## 📱 Tentang Aplikasi

**Sistem CRUD Produk** adalah aplikasi web untuk mengelola inventori produk dengan sistem role berbasis web menggunakan Laravel, Vue 3, dan Inertia.js. Aplikasi ini mendukung tiga role pengguna dengan akses dan permission yang berbeda.

**Stack Teknologi:**

- Backend: Laravel 11
- Frontend: Vue 3 + Inertia.js
- Database: MySQL/SQLite
- Styling: Tailwind CSS
- Build Tool: Vite

---

## ✨ Fitur Utama

### 1. **Dashboard dengan Tabel Responsif**

- Menampilkan semua produk dalam format tabel
- Menampilkan: No, Nama Produk, Kategori, Harga, Stok, Status
- Responsive design untuk desktop dan mobile

### 2. **Search & Filter Real-time**

- Cari berdasarkan nama produk, kategori, atau deskripsi
- Filter otomatis per role (teknologi hanya kategori tertentu)
- Hasil pencarian instant tanpa perlu refresh

### 3. **Pagination**

- Tampil 10 data per halaman
- Navigasi halaman dengan tombol Previous/Next
- Tombol langsung ke halaman tertentu
- Info: "Halaman X dari Y"

### 4. **Export CSV**

- Export data produk ke file CSV
- File dapat dibuka di Excel/Spreadsheet
- Hanya untuk Admin
- Format: No, Nama Produk, Kategori, Harga, Stok, Status, Deskripsi

### 5. **Manajemen Produk (Admin)**

- Tambah produk baru
- Edit produk yang ada
- Hapus produk
- Validasi form lengkap

### 6. **Manajemen User**

- Sistem 3 role berbeda
- Setiap role punya permission berbeda
- Logout & session management

### 7. **Format Harga**

- Harga ditampilkan dalam format Rupiah Indonesia
- Contoh: Rp 12.000.000

---

## 💻 Persyaratan Sistem

**Software yang diperlukan:**

- PHP >= 8.1
- MySQL >= 5.7 atau SQLite
- Node.js >= 16
- Composer >= 2.0

**Recommended:**

- Laravel 11
- Vue 3
- npm atau yarn

---

## 🚀 Instalasi

### Step 1: Clone Repository

```bash
cd C:\laragon\www\Learn
git clone <repo-url> MerchantPool
cd MerchantPool
```

### Step 2: Install Dependencies

```bash
composer install
npm install
```

### Step 3: Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Konfigurasi Database

Edit file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=merchantpool
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Jalankan Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

### Step 6: Jalankan Development Server

```bash
# Terminal 1: Backend
php artisan serve

# Terminal 2: Frontend
npm run dev
```

### Step 7: Akses Aplikasi

Buka browser: `http://localhost:8000`

---

## 👥 Sistem Role & Akses

### 1. **Admin**

**Email:** `admin@example.com`  
**Password:** `password`  
**Role:** `admin`

**Akses & Permission:**

- ✅ Lihat semua produk dari semua kategori
- ✅ Tambah produk baru
- ✅ Edit produk
- ✅ Hapus produk
- ✅ Export data ke CSV
- ✅ Search & Filter
- ✅ Pagination

**Fitur Khusus:**

- Tombol "Tambah Produk" di dashboard
- Tombol "Export CSV" untuk unduh data
- Tombol "Edit" dan "Hapus" pada setiap produk

---

### 2. **Guest**

**Email:** `test@example.com`  
**Password:** `password`  
**Role:** `guest`

**Akses & Permission:**

- ✅ Lihat semua produk dari semua kategori
- ❌ TIDAK bisa tambah produk
- ❌ TIDAK bisa edit produk
- ❌ TIDAK bisa hapus produk
- ❌ TIDAK bisa export CSV
- ✅ Search & Filter
- ✅ Pagination

**Fitur Khusus:**

- Mode "Read-only" - hanya bisa melihat
- Tidak ada tombol edit/hapus
- Tidak ada tombol export CSV

---

### 3. **Teknologi**

**Email:** `teknologi@example.com`  
**Password:** `password`  
**Role:** `teknologi`

**Akses & Permission:**

- ✅ Lihat produk dari kategori: **Elektronik, Furniture, Aksesoris**
- ❌ TIDAK bisa lihat kategori: Fashion, Makanan
- ❌ TIDAK bisa tambah produk
- ❌ TIDAK bisa edit produk
- ❌ TIDAK bisa hapus produk
- ❌ TIDAK bisa export CSV
- ✅ Search & Filter (untuk kategori yang diizinkan)
- ✅ Pagination

**Fitur Khusus:**

- Filter kategori otomatis (hanya 3 kategori)
- Mode "Read-only" - hanya bisa melihat
- Tidak ada tombol edit/hapus
- Tidak ada tombol export CSV

---

## 📖 Panduan Pengguna

### Untuk Admin

#### 1. Login

1. Buka http://localhost:8000
2. Login dengan email: `admin@example.com` dan password: `password`
3. Akan masuk ke dashboard

#### 2. Melihat Daftar Produk

1. Dashboard menampilkan semua produk dalam tabel
2. Setiap baris berisi: No, Nama, Kategori, Harga, Stok, Status
3. Status: 🟢 Aktif (stok > 0) atau 🔴 Habis (stok = 0)

#### 3. Mencari Produk

1. Gunakan kolom search di atas tabel
2. Ketik nama produk, kategori, atau deskripsi
3. Hasil otomatis di-filter real-time
4. Halaman otomatis reset ke halaman 1

#### 4. Pagination

1. Lihat total produk di atas tabel
2. Klik tombol page number atau Previous/Next
3. Setiap halaman menampilkan 10 data
4. Nomor urut otomatis menyesuaikan per halaman

#### 5. Tambah Produk

1. Klik tombol "+ Tambah Produk" (warna biru)
2. Isi form:
    - Nama (required)
    - Kategori (required) - pilih dari dropdown
    - Harga (required) - angka tanpa Rp
    - Stok (required) - angka
    - Deskripsi (opsional)
3. Klik "Tambah Produk"
4. Akan redirect ke dashboard dengan notif sukses

#### 6. Edit Produk

1. Lihat produk yang ingin diedit
2. Klik tombol "Edit" (warna abu)
3. Update data yang ingin diubah
4. Klik "Update Produk"
5. Akan redirect ke dashboard dengan notif sukses

#### 7. Hapus Produk

1. Klik tombol "Hapus" (warna merah)
2. Ada konfirmasi: "Yakin ingin menghapus produk ini?"
3. Klik OK untuk hapus
4. Akan redirect ke dashboard dengan notif sukses

#### 8. Export ke CSV

1. Gunakan search/filter untuk pilih data yang ingin di-export
2. Klik tombol "⬇ Export CSV" (warna hijau)
3. File otomatis download dengan nama: `produk-[timestamp].csv`
4. Buka file dengan Excel atau aplikasi spreadsheet
5. Format: No, Nama Produk, Kategori, Harga, Stok, Status, Deskripsi

#### 9. Logout

1. Klik tombol "Logout" di kanan atas
2. Session akan berakhir
3. Redirect ke halaman login

---

### Untuk Guest

#### 1. Login

1. Buka http://localhost:8000
2. Login dengan email: `test@example.com` dan password: `password`
3. Akan masuk ke dashboard (mode read-only)

#### 2. Melihat Semua Produk

1. Dashboard menampilkan semua produk dari semua kategori
2. Tidak ada batasan kategori untuk guest
3. Tampilan sama seperti admin, tapi tanpa tombol edit/hapus

#### 3. Mencari Produk

1. Gunakan kolom search di atas tabel
2. Cari dari semua kategori
3. Hasil otomatis di-filter

#### 4. Pagination

- Sama seperti guest
- Bisa pindah halaman

#### 5. Logout

- Klik "Logout" untuk keluar

---

### Untuk Teknologi

#### 1. Login

1. Buka http://localhost:8000
2. Login dengan email: `teknologi@example.com` dan password: `password`
3. Akan masuk ke dashboard

#### 2. Melihat Produk Kategori Tertentu

1. Dashboard otomatis filter hanya 3 kategori:
    - Elektronik
    - Furniture
    - Aksesoris
2. Kategori lain (Fashion, Makanan) TIDAK ditampilkan
3. Hitung produk yang ditampilkan: jumlah terbatas

#### 3. Mencari Produk

1. Search hanya mencari dalam kategori yang diizinkan
2. Contoh: cari "laptop" akan ketemu (kategori Elektronik)
3. Contoh: cari "kemeja" tidak akan ketemu (kategori Fashion)

#### 4. Pagination

- Sama seperti guest
- Bisa pindah halaman

#### 5. Logout

- Klik "Logout" untuk keluar

---

## 🐛 Troubleshooting

### 1. Error: "Undefined method 'user'"

**Penyebab:** Middleware CheckAdmin tidak terdaftar dengan benar
**Solusi:**

```bash
php artisan cache:clear
php artisan config:clear
php artisan optimize:clear
```

### 2. Error: "Database tidak terhubung"

**Penyebab:** Konfigurasi database salah
**Solusi:**

1. Edit file `.env`
2. Pastikan DB_HOST, DB_USERNAME, DB_PASSWORD benar
3. Jalankan: `php artisan migrate:fresh --seed`

### 3. Login gagal

**Penyebab:** User tidak ada di database
**Solusi:**

```bash
php artisan migrate:fresh --seed
```

Kemudian login dengan user yang ada di seeder

### 4. Role tidak bekerja

**Penyebab:** Kolom role tidak ada atau user belum punya role
**Solusi:**

```bash
php artisan migrate
php artisan db:seed DatabaseSeeder
```

### 5. Frontend tidak memperbarui setelah edit

**Penyebab:** Vite dev server tidak jalan
**Solusi:**

```bash
# Terminal baru
npm run dev
```

### 6. Error 419 Token Mismatch

**Penyebab:** CSRF token tidak valid
**Solusi:**

```bash
php artisan cache:clear
```

### 7. Export CSV tidak download

**Penyebab:** Browser mengblokir, atau data kosong
**Solusi:**

1. Pastikan ada data (lakukan search terlebih dahulu)
2. Periksa setting download browser
3. Coba browser lain

### 8. Tombol Edit/Hapus tidak muncul

**Penyebab:** User bukan admin
**Solusi:**

- Login sebagai admin (`admin@example.com`)
- Atau role yang punya permission edit/hapus

### 9. Pagination tidak bekerja

**Penyebab:** JavaScript error atau cache
**Solusi:**

```bash
npm run build
php artisan serve
```

### 10. Search tidak menemukan produk

**Penyebab:** Role terbatas kategori, atau typo
**Solusi:**

1. Cek role user - jika teknologi, hanya 3 kategori
2. Cek spelling yang dicari
3. Coba search tanpa spasi

---

## 📊 Struktur Database

### Tabel Users

```
id → primary key
name → nama user
email → email user (unique)
password → password (hashed)
role → admin / guest / teknologi
email_verified_at → optional
remember_token → optional
timestamps → created_at, updated_at
```

### Tabel Categories

```
id → primary key
name → nama kategori (unique)
timestamps → created_at, updated_at
```

### Tabel Products

```
id → primary key
nama → nama produk
deskripsi → deskripsi produk (optional)
category_id → foreign key ke categories
harga → harga produk (decimal)
stok → jumlah stok
timestamps → created_at, updated_at
```

---

## 📱 Kategori Produk

Aplikasi ini memiliki 5 kategori produk:

1. **Elektronik** (12 produk)
    - Laptop, smartphone, headphone, kamera, dll

2. **Furniture** (10 produk)
    - Sofa, meja, kursi, tempat tidur, dll

3. **Aksesoris** (10 produk)
    - Jam tangan, tas, dompet, gelang, dll

4. **Fashion** (10 produk)
    - Kemeja, celana, jaket, dress, dll

5. **Makanan** (8 produk)
    - Kopi, coklat, teh, madu, dll

**Total: 50 produk seeded**

---

## 🔐 Keamanan

### Authentication

- Menggunakan Laravel Breeze
- Password di-hash dengan bcrypt
- Session management built-in

### Authorization

- Middleware CheckAdmin untuk validasi role
- Route protection per role
- Permission checking di frontend dan backend

### CSRF Protection

- Token CSRF otomatis di setiap form
- Inertia.js handle CSRF token

---

## 📞 Support & Kontak

Untuk pertanyaan atau bug reports, silakan hubungi:

- Email: support@merchantpool.local
- Issue Tracker: Repository GitHub

---

## 📄 License

Laravel framework is open-sourced software licensed under the MIT license.

---

**Version:** 1.0.0  
**Last Updated:** April 25, 2026  
**Developed with ❤️ by Developer**
