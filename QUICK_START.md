# 🚀 Quick Start Guide - Solutif Leads API

## ✅ Instalasi Selesai!

Project Anda sudah siap digunakan dengan konfigurasi berikut:

### 📊 Database
- **Type**: MySQL
- **Database**: solutif_leads
- **Host**: 127.0.0.1
- **Port**: 3306
- **Username**: root
- **Password**: (kosong)

### 👥 Default Users

| Email | Password | Role | Akses |
|-------|----------|------|-------|
| admin@solutif.com | password | Admin | Full access semua leads |
| user@solutif.com | password | User | Hanya leads milik sendiri |
| user2@solutif.com | password | User | Hanya leads milik sendiri |

### 📦 Data Sample

Database sudah terisi dengan:
- ✅ 2 Roles (Admin, User)
- ✅ 3 Users
- ✅ 3 Provinces (DKI Jakarta, Jawa Barat, Jawa Tengah)
- ✅ 9 Regencies
- ✅ 6 Districts
- ✅ 6 Villages
- ✅ 7 Products (KPR, Investasi, dll)
- ✅ 5 Sample Leads dengan berbagai status

## 🌐 Akses Aplikasi

### Option 1: Laravel Development Server
```bash
php artisan serve
```
Akses: http://localhost:8000

### Option 2: Laragon (Recommended)
Akses: http://localhost/solutif/public

## 🎯 Testing API

### 1. Menggunakan Frontend Demo

Buka browser dan akses:
- **Laravel Server**: http://localhost:8000
- **Laragon**: http://localhost/solutif/public

Login dengan salah satu user di atas untuk mencoba fitur:
- ✅ View all leads (dengan pagination)
- ✅ Create new lead
- ✅ View lead details
- ✅ Delete lead
- ✅ Search leads
- ✅ Cascading LOV (Province → Regency → District → Village)

### 2. Menggunakan Postman

1. **Import Collection**
   - Buka Postman
   - Click **Import**
   - Pilih file: `Solutif_Leads_API.postman_collection.json`

2. **Setup Environment**
   - Collection sudah include variables:
     - `base_url`: http://localhost/solutif/public/api
     - `auth_token`: (auto-set setelah login)

3. **Test Flow**
   ```
   1. Login (admin@solutif.com / password)
   2. Get All Leads
   3. Create Lead
   4. Get Lead Detail
   5. Update Lead Status
   6. Delete Lead
   ```

## 📝 API Endpoints Summary

### Authentication
```
POST   /api/register        - Register user baru
POST   /api/login           - Login
POST   /api/logout          - Logout
GET    /api/me              - Get current user
```

### Leads Management
```
GET    /api/leads           - Get all leads (with filters)
GET    /api/leads/{id}      - Get lead detail
POST   /api/leads           - Create lead
PUT    /api/leads/{id}      - Update lead
PATCH  /api/leads/{id}/status - Update status
DELETE /api/leads/{id}      - Delete lead
```

### LOV (Master Data)
```
GET    /api/lov/provinces   - Get provinces
GET    /api/lov/regencies   - Get regencies (filter by province_id)
GET    /api/lov/districts   - Get districts (filter by regency_id)
GET    /api/lov/villages    - Get villages (filter by district_id)
GET    /api/lov/products    - Get products (search by name/code)
GET    /api/lov/statuses    - Get all statuses
```

## 🔥 Fitur Unggulan

### 1. Role-Based Access Control
- **Admin**: Dapat melihat, mengubah, dan menghapus SEMUA leads
- **User**: Hanya dapat melihat, mengubah, dan menghapus leads MILIK SENDIRI

### 2. Status Management
- Status available: `new`, `contacted`, `unqualified`, `in_progress`, `converted`, `closed`
- **Rule**: Status `converted` TIDAK DAPAT diubah kembali
- Lead dengan status `converted` juga tidak bisa di-update informasinya

### 3. Multiple Phone Numbers
- Setiap lead dapat memiliki lebih dari 1 nomor telepon
- Stored in separate table `lead_phones`

### 4. Cascading LOV
- Province → Regency → District → Village
- Otomatis filter berdasarkan parent selection
- Ketika LOV diubah, nama otomatis ter-update

### 5. Search & Filter
- Search by lead name atau customer name
- Filter by status
- Pagination support

## 🧪 Testing Scenarios

### Scenario 1: Admin Full Access
```
1. Login sebagai admin@solutif.com
2. GET /api/leads → Akan melihat SEMUA leads (dari semua user)
3. Update/Delete lead milik user lain → SUCCESS
```

### Scenario 2: User Limited Access
```
1. Login sebagai user@solutif.com
2. GET /api/leads → Hanya melihat leads milik sendiri
3. Coba update lead milik user lain → ERROR 403 Unauthorized
```

### Scenario 3: Converted Lead Lock
```
1. Create lead dengan status 'new'
2. Update status ke 'converted'
3. Coba update status lagi → ERROR 422
4. Coba update informasi lead → ERROR 422
```

### Scenario 4: Create Lead with Multiple Phones
```json
POST /api/leads
{
    "lead_name": "Test Lead",
    "customer_name": "John Doe",
    "phone_numbers": [
        "081234567890",
        "021-12345678",
        "082345678901"
    ],
    ...
}
```

## 📊 Database Schema Quick Reference

```
users
├── id
├── name
├── email
├── password
└── role_id → roles.id

leads
├── id
├── user_id → users.id
├── lead_name
├── customer_name
├── province_id → provinces.id
├── regency_id → regencies.id
├── district_id → districts.id
├── village_id → villages.id
├── product_id → products.id
└── status (enum)

lead_phones
├── id
├── lead_id → leads.id
└── phone_number
```

## 🔧 Troubleshooting

### Error: "SQLSTATE[HY000] [1045] Access denied"
**Solution**: Pastikan MySQL credentials di `.env` benar
```env
DB_USERNAME=root
DB_PASSWORD=
```

### Error: "Base table or view not found"
**Solution**: Jalankan migrations
```bash
php artisan migrate:fresh --seed
```

### Error: "Unauthenticated"
**Solution**: Pastikan token di-set di header
```
Authorization: Bearer {your_token}
```

### Frontend tidak bisa connect ke API
**Solution**: Update `API_BASE` di `public/index.html` sesuai URL Anda
```javascript
const API_BASE = 'http://localhost:8000/api'; // atau
const API_BASE = 'http://localhost/solutif/public/api';
```

## 📞 Next Steps

1. ✅ Test semua endpoints di Postman
2. ✅ Coba frontend demo
3. ✅ Explore database structure
4. ✅ Customize sesuai kebutuhan
5. ✅ Deploy to production (optional)

## 🎉 Selamat!

Project Anda sudah siap digunakan! Semua fitur sudah terimplementasi sesuai requirements:

✅ Laravel 11.x dengan PHP 8.2.2  
✅ MySQL Database  
✅ Authentication & Authorization  
✅ Complete CRUD Leads  
✅ Master LOV  
✅ Role-based Access Control  
✅ Status Management  
✅ Multiple Phone Numbers  
✅ Postman Collection  
✅ Frontend Demo  
✅ Complete Documentation  

**Happy Coding! 🚀**
