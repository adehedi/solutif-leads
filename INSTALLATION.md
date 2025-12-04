# 📥 INSTALLATION GUIDE - Solutif Leads API

Panduan instalasi step-by-step untuk setup project dari awal.

---

## 📋 Prerequisites

Pastikan sudah terinstall:
- ✅ PHP >= 8.2.2
- ✅ Composer
- ✅ MySQL (via Laragon atau standalone)
- ✅ Git (optional)

---

## 🔧 Step 1: Setup Project Directory

Project sudah ada di:
```
c:\laragon\www\solutif
```

Jika belum ada, clone atau copy project ke directory tersebut.

---

## 📦 Step 2: Install Dependencies

Buka terminal/command prompt di directory project:

```bash
cd c:\laragon\www\solutif
composer install
```

**Expected Output:**
```
Installing dependencies from lock file
...
Generating optimized autoload files
```

---

## ⚙️ Step 3: Setup Environment File

Copy file environment example:

```bash
copy .env.example .env
```

File `.env` sudah dikonfigurasi untuk MySQL dengan settings:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solutif_leads
DB_USERNAME=root
DB_PASSWORD=
```

**Jika password MySQL Anda berbeda**, edit file `.env` dan sesuaikan `DB_PASSWORD`.

---

## 🔑 Step 4: Generate Application Key

```bash
php artisan key:generate
```

**Expected Output:**
```
INFO  Application key set successfully.
```

---

## 🗄️ Step 5: Create Database

### Option A: Via Command Line
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS solutif_leads CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Option B: Via phpMyAdmin
1. Buka http://localhost/phpmyadmin
2. Click "New" di sidebar
3. Database name: `solutif_leads`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Option C: Via HeidiSQL (Laragon)
1. Buka HeidiSQL dari Laragon
2. Right-click pada connection → Create new → Database
3. Name: `solutif_leads`
4. Collation: `utf8mb4_unicode_ci`
5. Click OK

---

## 🚀 Step 6: Run Migrations & Seeders

Jalankan migrations untuk create tables dan seeders untuk insert sample data:

```bash
php artisan migrate:fresh --seed
```

**Expected Output:**
```
INFO  Preparing database.
Creating migration table ........................... DONE

INFO  Running migrations.
0001_01_01_000000_create_users_table ............... DONE
0001_01_01_000001_create_cache_table ............... DONE
0001_01_01_000002_create_jobs_table ................ DONE
2025_12_03_105301_create_personal_access_tokens_table ... DONE
2025_12_03_105345_create_roles_table ............... DONE
2025_12_03_105347_create_provinces_table ........... DONE
2025_12_03_105351_create_regencies_table ........... DONE
2025_12_03_105353_create_districts_table ........... DONE
2025_12_03_105357_create_villages_table ............ DONE
2025_12_03_105359_create_products_table ............ DONE
2025_12_03_105403_create_leads_table ............... DONE
2025_12_03_105405_create_lead_phones_table ......... DONE
2025_12_03_105408_add_role_id_to_users_table ....... DONE

INFO  Seeding database.
Database\Seeders\RoleSeeder ........................ DONE
Database\Seeders\UserSeeder ........................ DONE
Database\Seeders\ProvinceSeeder .................... DONE
Database\Seeders\ProductSeeder ..................... DONE
Database\Seeders\LeadSeeder ........................ DONE
Sample leads created successfully!
```

✅ **13 tables created**  
✅ **Sample data inserted**

---

## 🌐 Step 7: Start Development Server

### Option A: Laravel Development Server

```bash
php artisan serve
```

**Expected Output:**
```
INFO  Server running on [http://127.0.0.1:8000].
Press Ctrl+C to stop the server
```

**Access:**
- API: http://localhost:8000/api
- Frontend: http://localhost:8000

### Option B: Laragon (Recommended)

Jika menggunakan Laragon, server sudah otomatis running.

**Access:**
- API: http://localhost/solutif/public/api
- Frontend: http://localhost/solutif/public

---

## ✅ Step 8: Verify Installation

### Test 1: Check Frontend

Buka browser dan akses:
- Laravel Server: http://localhost:8000
- Laragon: http://localhost/solutif/public

**Expected:** Halaman login muncul dengan UI yang bagus

### Test 2: Login

Gunakan credentials:
```
Email: admin@solutif.com
Password: password
```

**Expected:** Login berhasil dan masuk ke dashboard

### Test 3: View Leads

Setelah login, Anda akan melihat 5 sample leads.

**Expected:** Leads ditampilkan dalam grid cards

### Test 4: Test API via Postman

1. Import `Solutif_Leads_API.postman_collection.json`
2. Run request "Login"
3. Token akan auto-save
4. Test request "Get All Leads"

**Expected:** Response JSON dengan data leads

---

## 🎯 Post-Installation

### Default Users Created

| Email | Password | Role |
|-------|----------|------|
| admin@solutif.com | password | Admin |
| user@solutif.com | password | User |
| user2@solutif.com | password | User |

### Sample Data Created

- **Roles**: 2 (Admin, User)
- **Users**: 3
- **Provinces**: 3 (DKI Jakarta, Jawa Barat, Jawa Tengah)
- **Regencies**: 9
- **Districts**: 6
- **Villages**: 6
- **Products**: 7
- **Leads**: 5 (various statuses)

---

## 🔧 Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"

**Problem:** MySQL credentials salah

**Solution:**
1. Buka file `.env`
2. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD`
3. Jalankan ulang migrations

### Error: "Unknown database 'solutif_leads'"

**Problem:** Database belum dibuat

**Solution:**
```bash
mysql -u root -e "CREATE DATABASE solutif_leads"
php artisan migrate:fresh --seed
```

### Error: "Class 'Laravel\Sanctum\HasApiTokens' not found"

**Problem:** Dependencies belum terinstall

**Solution:**
```bash
composer install
```

### Error: "No application encryption key has been specified"

**Problem:** APP_KEY belum di-generate

**Solution:**
```bash
php artisan key:generate
```

### Frontend tidak bisa connect ke API

**Problem:** Base URL salah

**Solution:**
1. Buka `public/index.html`
2. Cari baris: `const API_BASE = ...`
3. Sesuaikan dengan URL Anda:
   ```javascript
   // Untuk Laravel Server
   const API_BASE = 'http://localhost:8000/api';
   
   // Untuk Laragon
   const API_BASE = 'http://localhost/solutif/public/api';
   ```

### Port 8000 already in use

**Problem:** Port sudah digunakan aplikasi lain

**Solution:**
```bash
# Gunakan port lain
php artisan serve --port=8080

# Atau gunakan Laragon
```

---

## 🔄 Reset Database

Jika ingin reset database ke kondisi awal:

```bash
php artisan migrate:fresh --seed
```

**Warning:** Ini akan **menghapus semua data** dan membuat ulang dengan sample data.

---

## 📝 Configuration Files

### .env
Main configuration file untuk:
- Database connection
- App settings
- Cache, queue, mail settings

### config/database.php
Database connection settings

### routes/api.php
API routes definition

---

## 🚀 Next Steps After Installation

1. **Test API dengan Postman**
   ```
   1. Import collection
   2. Test Login
   3. Test Get Leads
   4. Test Create Lead
   5. Test Update Lead
   6. Test Delete Lead
   ```

2. **Explore Frontend**
   ```
   1. Login sebagai Admin
   2. View all leads
   3. Create new lead
   4. Test cascading LOV
   5. Delete lead
   ```

3. **Check Database**
   ```
   1. Open phpMyAdmin/HeidiSQL
   2. Browse tables
   3. Check relationships
   4. View sample data
   ```

4. **Read Documentation**
   ```
   1. README.md - Overview
   2. QUICK_START.md - Quick guide
   3. API_DOCUMENTATION.md - API reference
   4. PROJECT_SUMMARY.md - Complete summary
   ```

---

## ✅ Installation Checklist

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] MySQL running
- [ ] Project in correct directory
- [ ] Dependencies installed (`composer install`)
- [ ] `.env` file configured
- [ ] APP_KEY generated
- [ ] Database created
- [ ] Migrations run successfully
- [ ] Seeders run successfully
- [ ] Server running
- [ ] Frontend accessible
- [ ] API accessible
- [ ] Login works
- [ ] Postman collection imported

---

## 🎉 Installation Complete!

Jika semua step sudah dilakukan, project Anda sudah siap digunakan!

**Access Points:**
- 🌐 Frontend: http://localhost:8000 atau http://localhost/solutif/public
- 🔌 API: http://localhost:8000/api atau http://localhost/solutif/public/api
- 📊 Database: solutif_leads

**Default Login:**
- Email: admin@solutif.com
- Password: password

**Happy Coding! 🚀**

---

**Need Help?**
- Check QUICK_START.md for quick reference
- Check API_DOCUMENTATION.md for API details
- Check PROJECT_SUMMARY.md for complete overview
