# CARSEC - Platform Jual Beli Mobil Bekas

CARSEC adalah platform web untuk jual beli mobil bekas yang dibangun menggunakan Native PHP dan MySQL. Platform ini memungkinkan pengguna untuk membeli dan menjual mobil bekas dengan mudah dan aman.

## Fitur Utama

### 🚗 **Untuk Pembeli (Buyer)**
- Jelajahi semua mobil tanpa perlu login
- Lihat detail mobil dengan foto dan informasi lengkap
- Buat penawaran melalui WhatsApp
- Kelola riwayat penawaran

### 🏪 **Untuk Penjual (Seller)**
- Dashboard penjual untuk mengelola mobil
- Tambah, edit, dan hapus listing mobil
- Upload foto mobil (multiple images)
- Kelola penawaran dari pembeli
- Tandai mobil sebagai terjual

### 👨‍💼 **Untuk Admin**
- Dashboard admin dengan statistik lengkap
- Kelola users (buyers, sellers, admin)
- Approve/reject listing mobil
- Kelola penawaran dan transaksi
- Monitoring platform

## Teknologi yang Digunakan

- **Backend**: Native PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Icons**: Font Awesome 6
- **Notifications**: SweetAlert2
- **Architecture**: MVC Pattern

## Persyaratan Sistem

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Apache/Nginx web server
- mod_rewrite enabled (untuk clean URLs)
- Extensions PHP: PDO, PDO_MySQL, GD (untuk image processing)

## Instalasi

### 1. Clone atau Download Project
```bash
git clone [repository-url]
# atau download dan extract ZIP file
```

### 2. Setup Database
1. Buat database MySQL baru dengan nama `carsec_db`
2. Import file `carsec_db.sql` ke database
3. Update konfigurasi database di `config/database.php`

### 3. Konfigurasi Database
Edit file `config/database.php`:
```php
private $host = 'localhost';
private $db_name = 'carsec_db';
private $username = 'root';        // username MySQL Anda
private $password = '';             // password MySQL Anda
```

### 4. Setup Permissions
Pastikan folder `uploads/cars/` memiliki permission write:
```bash
chmod 755 uploads/cars/
```

### 5. Akses Website
Buka browser dan akses: `http://localhost/carseccond/`

## Default Login

### Admin
- **Email**: admin@carsec.com
- **Password**: admin123

### Sample Seller
- **Email**: seller1@carsec.com
- **Password**: admin123

### Sample Buyer
- **Email**: buyer1@carsec.com
- **Password**: admin123

## Struktur Project

```
carseccond/
├── config/
│   └── database.php          # Konfigurasi database
├── controllers/
│   ├── AuthController.php    # Controller untuk authentication
│   ├── CarController.php     # Controller untuk mobil
│   ├── AdminController.php   # Controller untuk admin
│   └── OfferController.php   # Controller untuk penawaran
├── models/
│   ├── User.php              # Model untuk user
│   ├── Car.php               # Model untuk mobil
│   └── Offer.php             # Model untuk penawaran
├── views/
│   ├── layouts/
│   │   ├── header.php        # Header template
│   │   └── footer.php        # Footer template
│   ├── auth/
│   │   ├── login.php         # Halaman login
│   │   └── register.php       # Halaman register
│   ├── cars/
│   │   ├── index.php         # Homepage dengan daftar mobil
│   │   └── show.php          # Detail mobil
│   ├── seller/
│   │   ├── dashboard.php     # Dashboard penjual
│   │   ├── add_car.php       # Form tambah mobil
│   │   ├── edit_car.php      # Form edit mobil
│   │   └── offers.php        # Penawaran masuk
│   ├── admin/
│   │   ├── dashboard.php     # Dashboard admin
│   │   ├── users.php         # Kelola users
│   │   ├── cars.php          # Kelola mobil
│   │   └── offers.php        # Kelola penawaran
│   └── buyer/
│       └── offers.php        # Riwayat penawaran pembeli
├── assets/
│   ├── css/
│   │   └── style.css         # Custom CSS
│   ├── js/
│   │   └── script.js         # Custom JavaScript
│   └── images/               # Static images (place brand logos in images/brands)
├── uploads/
│   └── cars/                 # Uploaded car images
├── index.php                 # Main entry point
├── carsec_db.sql            # Database schema
├
└── README.md                # Documentation
```

## Fitur Keamanan

- **Password Hashing**: Menggunakan `password_hash()` dan `password_verify()`
- **SQL Injection Protection**: Prepared statements untuk semua query
- **XSS Protection**: `htmlspecialchars()` untuk output
- **CSRF Protection**: Session-based validation
- **File Upload Security**: Validasi tipe dan ukuran file
- **Input Validation**: Server-side validation untuk semua input

## WhatsApp Integration

Platform terintegrasi dengan WhatsApp untuk komunikasi langsung antara pembeli dan penjual:

- Pembeli dapat langsung chat penjual melalui WhatsApp
- Link WhatsApp otomatis dibuat dengan pesan template
- Nomor WhatsApp penjual tersimpan di database

## Customization

### Mengubah Brand Mobil
Edit file `views/seller/add_car.php` dan `views/seller/edit_car.php` untuk menambah/mengurangi brand mobil.

Brand logo:
- Simpan logo di `assets/images/brands/` dengan nama file berikut:
  - `bmw.png`, `honda.png`, `toyota.png`, `mercedes.png`, `mazda.png`, `vw.png`
  - Disarankan PNG transparan, sekitar 200x200 px.

### Mengubah Tema Warna
Edit file `assets/css/style.css` untuk mengubah warna tema.

### Menambah Fitur
Ikuti pola MVC yang sudah ada:
1. Buat model di folder `models/`
2. Buat controller di folder `controllers/`
3. Buat view di folder `views/`
4. Update routing di `index.php`

## Troubleshooting

### Error Database Connection
- Pastikan MySQL service berjalan
- Cek konfigurasi di `config/database.php`
- Pastikan database `carsec_db` sudah dibuat

### Error Upload Image
- Pastikan folder `uploads/cars/` ada dan writable
- Cek PHP settings untuk `upload_max_filesize` dan `post_max_size`

### Error 404 pada Clean URLs
- Pastikan mod_rewrite enabled di Apache

## Support

Untuk pertanyaan atau bantuan, silakan buat issue di repository atau hubungi developer.

## License

Project ini dibuat untuk keperluan pembelajaran dan dapat digunakan secara bebas.

---

**CARSEC** - Platform Jual Beli Mobil Bekas Terpercaya 🚗

