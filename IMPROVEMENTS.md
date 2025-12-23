# PHP-MYSQL User Login System (IMPROVED)

## Deskripsi
Sistem login dan registrasi pengguna yang aman menggunakan PHP dan MySQL. Aplikasi ini telah diupgrade dengan fitur keamanan yang lebih baik dan UX yang ditingkatkan.

## Fitur Utama
✅ Registrasi pengguna dengan validasi email  
✅ Login dengan password hashing  
✅ Dashboard untuk pengguna yang sudah login  
✅ Proteksi SQL Injection dengan prepared statements  
✅ XSS Protection dengan sanitasi input  
✅ Password hashing dengan `password_hash()`  
✅ Session management yang aman  
✅ Logout yang aman  
✅ Responsive design dengan Bootstrap 5  
✅ Alert messages yang user-friendly  

## Keamanan yang Ditingkatkan

### Sebelum Improvement:
- ❌ Query langsung tanpa parameter binding (SQL Injection vulnerable)
- ❌ Input tidak di-sanitasi
- ❌ Error messages yang menunjukkan informasi sensitif
- ❌ Session handling yang kurang aman
- ❌ Tidak ada validasi input yang ketat

### Setelah Improvement:
- ✅ Prepared statements dengan parameterized queries
- ✅ Input validation dan sanitasi yang ketat
- ✅ Error messages yang aman
- ✅ Secure session configuration
- ✅ Email validation dengan FILTER_VALIDATE_EMAIL
- ✅ Username validation dengan regex
- ✅ Password strength requirements
- ✅ XSS protection dengan htmlspecialchars()
- ✅ Helper functions untuk code reusability

## Database Setup

### Create Database
```sql
CREATE DATABASE login;
USE login;
```

### Create Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Struktur File

```
├── index.php              # Halaman homepage
├── login.php              # Halaman login
├── signup.php             # Halaman registrasi
├── home.php               # Dashboard pengguna
├── logout.php             # Logout handler
├── edit.php               # Edit profile
├── contact.php            # Contact page
├── connection.php         # Database connection
├── helpers.php            # Helper functions (NEW)
├── css/
│   ├── style.css          # Homepage styling
│   └── style1.css         # Login/signup styling (IMPROVED)
├── images/                # Image assets
└── readme.md              # Documentation
```

## Cara Menggunakan

### 1. Setup Database
- Buat database dan tabel sesuai perintah di atas
- Pastikan MySQL server berjalan
- Update `connection.php` dengan kredensial database Anda

### 2. Registrasi
- Buka aplikasi dan klik "Signup"
- Isi form dengan:
  - Username (minimal 3 karakter)
  - Email (valid email format)
  - Password (minimal 6 karakter)
  - Confirm password (harus sama)
- Klik "Signup"

### 3. Login
- Klik "Login"
- Masukkan email dan password
- Klik "Login"
- Redirect ke halaman dashboard

### 4. Dashboard
- Lihat konten dan layanan
- Edit profil dari dropdown menu
- Logout dari menu dropdown

## Validasi Input

### Username
- Minimal 3 karakter
- Maksimal 50 karakter
- Hanya alfanumerik, underscore, dash, dan dot

### Email
- Format email yang valid
- Unique di database

### Password
- Minimal 6 karakter
- Harus sesuai dengan confirm password
- Disimpan dengan `password_hash()` menggunakan PASSWORD_DEFAULT algorithm

## Error Handling

Aplikasi menampilkan error messages yang user-friendly:
- "Email and password are required"
- "Invalid email format"
- "Wrong Password"
- "User not found"
- "All fields are required"
- "Username must be at least 3 characters"
- "Password must be at least 6 characters"
- "Password does not match"
- "This email is already registered"

## Security Best Practices

1. **SQL Injection Prevention**: Gunakan prepared statements
2. **XSS Prevention**: Escape semua output dengan `htmlspecialchars()`
3. **Password Security**: Hash password dengan `password_hash()` dan verify dengan `password_verify()`
4. **Session Security**: Set secure session cookies
5. **Input Validation**: Validate semua input dari user
6. **Error Disclosure**: Jangan tampilkan database errors kepada user

## Fitur yang Bisa Ditambahkan di Masa Depan

- [ ] Password reset functionality
- [ ] Two-factor authentication (2FA)
- [ ] Remember me functionality
- [ ] User profile picture upload
- [ ] Email verification on signup
- [ ] Account deactivation
- [ ] User activity logging
- [ ] CSRF token protection

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Framework**: Bootstrap 5
- **Icons**: Bootstrap Icons, Font Awesome

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Troubleshooting

### "Connection failed"
- Pastikan MySQL server berjalan
- Check username dan password di `connection.php`
- Check database name ada atau tidak

### "Error 500 - Internal Server Error"
- Check PHP error log
- Validate syntax PHP file
- Pastikan semua required files ada

### Form tidak submit
- Check form method adalah POST
- Check input names match dengan PHP code
- Check button name="submit" ada

## License

Open Source - Silakan dimodifikasi dan dikembangkan

## Support

Untuk pertanyaan atau issue, bisa hubungi developer.

---

**Last Updated**: Desember 2024  
**Version**: 2.0 (Improved Security)
