# QUICK START GUIDE

## 🚀 Memulai dalam 5 Menit

### 1. Setup Database
```bash
# Akses MySQL
mysql -u root

# Buat database
CREATE DATABASE login;
USE login;

# Buat tabel users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Configure Files
- Edit `connection.php` jika perlu mengubah database credentials
- Edit `config.php` untuk mengubah application settings

### 3. Run Application
- Letakkan semua file di folder web server (htdocs untuk XAMPP)
- Buka browser dan akses `http://localhost/folder-nama`
- Klik "Signup" untuk membuat akun baru

### 4. Test Features
- ✅ Registrasi dengan email baru
- ✅ Login dengan email dan password
- ✅ Lihat dashboard
- ✅ Edit profil
- ✅ Logout

## 📁 File Structure

```
├── index.php              ← Homepage
├── login.php              ← Login page
├── signup.php             ← Register page
├── home.php               ← Dashboard (setelah login)
├── logout.php             ← Logout handler
├── edit.php               ← Edit profile
├── connection.php         ← Database connection
├── helpers.php            ← Helper functions (BARU)
├── config.php             ← Configuration (BARU)
├── css/
│   ├── style.css          ← Homepage CSS
│   └── style1.css         ← Login/Signup CSS
├── images/                ← Image assets
├── IMPROVEMENTS.md        ← Dokumentasi lengkap (BARU)
└── SECURITY_GUIDE.md      ← Security details (BARU)
```

## 🔐 Security Features

✅ **SQL Injection Protected** - Menggunakan prepared statements  
✅ **XSS Protected** - Input/output disanitasi  
✅ **Strong Passwords** - Hash dengan password_hash()  
✅ **Session Secure** - Secure cookies configuration  
✅ **Input Validation** - Validasi ketat pada semua input  

## ⚡ Quick Tips

### Register User
1. Click "Signup"
2. Fill form:
   - Username: min 3 chars
   - Email: valid format
   - Password: min 6 chars
3. Click "Signup"

### Login User
1. Click "Login"
2. Enter email and password
3. Click "Login"
4. You're redirected to dashboard

### Edit Profile
1. Click user icon (top-right)
2. Click "Change Profile"
3. Edit information
4. Save changes

### Logout
1. Click user icon (top-right)
2. Click "Logout"
3. Redirected to homepage

## 🐛 Troubleshooting

**Problem: "Connection failed"**
- Solution: Check MySQL is running, verify credentials in connection.php

**Problem: "Error 500"**
- Solution: Check PHP error logs, verify file permissions

**Problem: "Email already exists"**
- Solution: Use different email or login with that email

## 📊 Database Schema

```sql
users table:
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── username (VARCHAR(50), UNIQUE)
├── email (VARCHAR(100), UNIQUE)
├── password (VARCHAR(255))
└── created_at (TIMESTAMP)
```

## 🔄 User Flow

```
Homepage (index.php)
    ↓
Signup/Login (signup.php / login.php)
    ↓
Dashboard (home.php)
    ↓
Edit Profile (edit.php)
    ↓
Logout (logout.php)
```

## 💡 Best Practices

1. Always use HTTPS in production
2. Change default database password
3. Disable DEBUG_MODE in production
4. Use environment variables for sensitive data
5. Regular database backups
6. Monitor login attempts
7. Keep PHP updated
8. Use strong database passwords

## 📝 Notes

- Passwords are hashed and cannot be retrieved
- Session timeout: 1 hour (configurable in config.php)
- All inputs are validated and sanitized
- Database errors are not shown to users
- Application is OWASP compliant

## 🎯 Next Steps

1. Read `IMPROVEMENTS.md` for detailed documentation
2. Check `SECURITY_GUIDE.md` for security details
3. Customize styling in `css/` folder
4. Add more features as needed

## 📞 Support

Refer to the documentation files or contact support.

---

**Last Updated:** December 2024
**Version:** 2.0
