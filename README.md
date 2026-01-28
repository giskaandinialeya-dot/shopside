# Shopside - Aplikasi Pengelolaan Pembelian Kredit

Shopside adalah aplikasi berbasis web untuk mengelola data pembelian barang secara kredit. Sistem ini memungkinkan pengelolaan pelanggan, produk, transaksi pembelian kredit, pembayaran cicilan, monitoring tunggakan, dan pelaporan.

## Fitur Utama

### 1. Manajemen Pelanggan

-   Tambah, edit, dan hapus data pelanggan
-   Pencarian pelanggan berdasarkan nama atau nomor telepon
-   Lihat detail pelanggan beserta riwayat transaksi
-   Validasi penghapusan pelanggan dengan transaksi aktif

### 2. Manajemen Produk

-   Tambah, edit, dan hapus data produk
-   Pencarian produk berdasarkan nama
-   Manajemen stok otomatis saat transaksi
-   Validasi penghapusan produk dengan transaksi terkait

### 3. Transaksi Pembelian Kredit

-   Buat transaksi kredit dengan sistem cicilan
-   Perhitungan otomatis: total harga, uang muka, cicilan per periode
-   Generate jadwal cicilan otomatis
-   Pengurangan stok produk otomatis
-   Pembatalan transaksi dengan pengembalian stok

### 4. Manajemen Pembayaran

-   Catat pembayaran cicilan
-   Update status cicilan otomatis
-   Pengurangan sisa hutang otomatis
-   Validasi jumlah pembayaran
-   Riwayat pembayaran per transaksi

### 5. Monitoring Tunggakan

-   Daftar cicilan yang jatuh tempo
-   Perhitungan hari keterlambatan
-   Sorting berdasarkan tingkat keterlambatan
-   Filter berdasarkan pelanggan

### 6. Dashboard & Laporan

-   Dashboard dengan statistik real-time
-   Laporan penjualan dengan filter tanggal
-   Laporan pembayaran dengan filter tanggal
-   Export laporan ke CSV

### 7. Autentikasi & Keamanan

-   Login dan logout
-   Proteksi halaman dengan middleware
-   CSRF protection
-   Password hashing

## Teknologi

-   **Framework**: Laravel 11.x
-   **Database**: MySQL 8.0+
-   **Frontend**: Blade Templates + Tailwind CSS 3.x
-   **Authentication**: Laravel Breeze
-   **PHP Version**: 8.2+

## Instalasi

### Prerequisites

Pastikan sistem sudah terinstall:

-   PHP >= 8.2
-   Composer
-   Node.js & NPM
-   MySQL/MariaDB

### Langkah Instalasi

1. **Clone repository**

    ```bash
    git clone <repository-url>
    cd shopside
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node.js dependencies**

    ```bash
    npm install
    ```

4. **Environment Configuration**

    Copy file `.env.example` menjadi `.env`:

    ```bash
    copy .env.example .env
    ```

    Generate application key:

    ```bash
    php artisan key:generate
    ```

5. **Database Setup**

    Jalankan migrasi untuk membuat tabel:

    ```bash
    php artisan migrate
    ```

6. **Seed data (opsional)**

    Untuk mengisi database dengan data contoh:

    ```bash
    php artisan db:seed
    ```

    Atau jalankan migrasi dan seeding sekaligus:

    ```bash
    php artisan migrate:fresh --seed
    ```

    **User default setelah seeding:**

    - Email: `shopside@email.com`
    - Password: `password`

7. **Build assets**

    Build frontend assets:

    ```bash
    npm run build
    ```

    Atau untuk development dengan hot reload:

    ```bash
    npm run dev
    ```

8. **Start Development Server**

    Jalankan server Laravel:

    ```bash
    php artisan serve
    ```

    Aplikasi akan berjalan di: `http://localhost:8000`

## Struktur Database

### Tabel Database

Aplikasi menggunakan 5 tabel utama:

1. **customers** - Data pelanggan
2. **products** - Data produk
3. **credit_transactions** - Transaksi pembelian kredit
4. **installments** - Jadwal cicilan
5. **payments** - Riwayat pembayaran

### Relasi Database

```
customers (1) ──→ (N) credit_transactions
products (1) ──→ (N) credit_transactions
credit_transactions (1) ──→ (N) installments
credit_transactions (1) ──→ (N) payments
installments (1) ──→ (1) payments
```

### Foreign Key Constraints

-   `credit_transactions.customer_id` → `customers.id` (RESTRICT)
-   `credit_transactions.product_id` → `products.id` (RESTRICT)
-   `installments.credit_transaction_id` → `credit_transactions.id` (CASCADE DELETE)
-   `payments.credit_transaction_id` → `credit_transactions.id` (RESTRICT)
-   `payments.installment_id` → `installments.id` (RESTRICT)

## Penggunaan

### 1. Login

Akses aplikasi di browser dan login menggunakan kredensial yang telah dibuat.

Jika menggunakan seeder, kredensial default:

-   Email: `shopside@email.com`
-   Password: `password`

### 2. Mengelola Pelanggan

-   Navigasi ke menu **Pelanggan**
-   Klik **Tambah Pelanggan** untuk menambah pelanggan baru
-   Gunakan fitur pencarian untuk mencari pelanggan
-   Klik nama pelanggan untuk melihat detail dan riwayat transaksi

### 3. Mengelola Produk

-   Navigasi ke menu **Produk**
-   Klik **Tambah Produk** untuk menambah produk baru
-   Pastikan stok produk mencukupi sebelum membuat transaksi

### 4. Membuat Transaksi Kredit

-   Navigasi ke menu **Transaksi** → **Buat Transaksi**
-   Pilih pelanggan dan produk
-   Masukkan jumlah, uang muka, dan periode cicilan
-   Sistem akan otomatis:
    -   Menghitung total harga dan cicilan per periode
    -   Membuat jadwal cicilan
    -   Mengurangi stok produk

### 5. Mencatat Pembayaran

-   Navigasi ke detail transaksi
-   Klik **Catat Pembayaran**
-   Pilih cicilan yang akan dibayar
-   Masukkan jumlah dan tanggal pembayaran
-   Sistem akan otomatis:
    -   Update status cicilan
    -   Mengurangi sisa hutang
    -   Mengubah status transaksi jika semua lunas

### 6. Monitoring Tunggakan

-   Navigasi ke menu **Tunggakan**
-   Lihat daftar cicilan yang jatuh tempo
-   Filter berdasarkan pelanggan
-   Cicilan diurutkan berdasarkan tingkat keterlambatan

### 7. Melihat Laporan

-   Navigasi ke menu **Laporan**
-   Pilih **Laporan Penjualan** atau **Laporan Pembayaran**
-   Gunakan filter tanggal untuk periode tertentu
-   Klik **Export CSV** untuk mengunduh laporan

## Testing

### Menjalankan Tests

```bash
# Jalankan semua tests
php artisan test

# Jalankan tests dengan coverage
php artisan test --coverage

# Jalankan specific test file
php artisan test --filter CustomerManagementTest
```

### Test Coverage

Aplikasi memiliki test coverage untuk:

-   Unit tests untuk Models
-   Feature tests untuk Controllers
-   Integration tests untuk complete flows
-   Error handling tests

## Validasi Data

### Validasi Pelanggan

-   Nama: wajib diisi, maksimal 255 karakter
-   Alamat: wajib diisi
-   Nomor telepon: wajib diisi, format 10-15 digit
-   Nomor KTP: opsional, maksimal 20 karakter

### Validasi Produk

-   Nama: wajib diisi, maksimal 255 karakter
-   Harga: wajib diisi, minimal 0
-   Stok: wajib diisi, minimal 0

### Validasi Transaksi

-   Pelanggan: wajib dipilih
-   Produk: wajib dipilih
-   Jumlah: wajib diisi, minimal 1
-   Uang muka: wajib diisi, minimal 0
-   Periode cicilan: wajib diisi, 1-36 bulan
-   Stok produk harus mencukupi

### Validasi Pembayaran

-   Cicilan: wajib dipilih
-   Jumlah: wajib diisi, minimal 1, tidak boleh melebihi jumlah cicilan
-   Tanggal pembayaran: wajib diisi

## Error Handling

Aplikasi menangani berbagai error dengan pesan yang user-friendly:

-   **Insufficient Stock**: Stok produk tidak mencukupi
-   **Cannot Delete Customer**: Pelanggan memiliki transaksi aktif
-   **Cannot Delete Product**: Produk memiliki transaksi terkait
-   **Payment Exceeds Installment**: Jumlah pembayaran melebihi cicilan
-   **Cannot Cancel Transaction**: Transaksi sudah ada pembayaran

## Performance Optimization

-   **Database Indexing**: Index pada foreign keys dan kolom yang sering di-query
-   **Eager Loading**: Menggunakan `with()` untuk mencegah N+1 queries
-   **Pagination**: Semua listing menggunakan pagination (15-20 items per page)
-   **Query Optimization**: Select hanya kolom yang diperlukan

## Security

-   **Authentication**: Laravel Breeze untuk autentikasi
-   **Authorization**: Middleware untuk proteksi routes
-   **CSRF Protection**: Token CSRF pada semua forms
-   **SQL Injection Prevention**: Eloquent ORM dengan parameter binding
-   **XSS Prevention**: Blade templating dengan automatic escaping
-   **Password Hashing**: Bcrypt untuk penyimpanan password

## Additional Commands

### Reset Database

Hapus semua tabel dan jalankan ulang migrasi:

```bash
php artisan migrate:fresh
```

Dengan seeding:

```bash
php artisan migrate:fresh --seed
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Troubleshooting

### Database Connection Error

Pastikan konfigurasi database di `.env` sudah benar dan database sudah dibuat.

### Migration Error

Jika terjadi error saat migrasi:

```bash
php artisan migrate:fresh
```

### Permission Error

Pastikan folder `storage/` dan `bootstrap/cache/` memiliki permission yang benar:

```bash
chmod -R 775 storage bootstrap/cache
```

### Asset Not Found

Jika asset tidak ditemukan, rebuild assets:

```bash
npm run build
```

## Kontribusi

Kontribusi selalu diterima! Silakan buat pull request atau laporkan issue.

## Lisensi

Aplikasi ini menggunakan framework Laravel yang berlisensi [MIT license](https://opensource.org/licenses/MIT).

## Kontak & Support

### Developer

-   **Email**: difawitsqard@gmail.com
-   **GitHub**: [@difawitsqard](https://github.com/difawitsqard)

### Jasa Pembuatan Aplikasi Web

Kami menyediakan jasa pembuatan aplikasi web sesuai kebutuhan Anda:

-   Aplikasi berbasis Laravel/PHP
-   Sistem informasi & manajemen
-   E-commerce & marketplace
-   API & integrations
-   Custom web applications

Untuk konsultasi dan penawaran proyek, silakan hubungi melalui email atau GitHub.

### Bug Report & Feature Request

Untuk melaporkan bug atau request fitur baru, silakan buat issue di repository ini.
