# Solutif Leads Management API

API untuk manajemen Leads dengan fitur lengkap termasuk authentication, authorization berbasis role, dan master data LOV (List of Values).

## 📋 Daftar Isi

- [Tech Stack](#tech-stack)
- [Fitur](#fitur)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [API Endpoints](#api-endpoints)
- [Testing dengan Postman](#testing-dengan-postman)
- [User Roles](#user-roles)
- [Database Schema](#database-schema)

## 🚀 Tech Stack

- **Laravel**: 11.x
- **PHP**: 8.2.2
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **API**: RESTful API

## ✨ Fitur

### Authentication & Authorization
- ✅ Register user baru
- ✅ Login dengan email & password
- ✅ Logout
- ✅ Role-based access control (Admin & User)

### Manajemen Leads
- ✅ **Create**: Membuat lead baru
- ✅ **Read**: Melihat daftar leads dan detail lead
- ✅ **Update**: Mengubah informasi lead
- ✅ **Delete**: Menghapus lead
- ✅ **Update Status**: Mengubah status lead
- ✅ Multiple phone numbers per lead
- ✅ Filter by status
- ✅ Search by lead name atau customer name
- ✅ Pagination

### Master LOV (List of Values)
- ✅ Provinsi
- ✅ Kota/Kabupaten
- ✅ Kecamatan
- ✅ Kelurahan
- ✅ Produk (dengan kode dan harga)
- ✅ Status Leads

### Business Rules
- ✅ Status "Converted" tidak dapat diubah kembali
- ✅ Admin dapat melihat/mengubah/menghapus semua leads
- ✅ User hanya dapat melihat/mengubah/menghapus leads miliknya sendiri
- ✅ Ketika LOV diubah, nama otomatis ter-update

## 📦 Instalasi

### 1. Clone atau Download Project

```bash
cd c:\laragon\www\solutif
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

File `.env` sudah dikonfigurasi untuk MySQL. Pastikan konfigurasi sesuai dengan environment Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solutif_leads
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

## 🗄️ Konfigurasi Database

### Buat Database MySQL

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS solutif_leads CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Jalankan Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat semua tabel yang diperlukan
- Mengisi data sample untuk:
  - Roles (Admin, User)
  - Users (3 sample users)
  - Provinces, Regencies, Districts, Villages (data Indonesia)
  - Products (7 produk properti)
  - Leads (5 sample leads dengan berbagai status)

## 🏃 Menjalankan Aplikasi

### Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

### Atau menggunakan Laragon

Akses melalui: `http://localhost/solutif/public`

## 📚 API Endpoints

### Base URL
```
http://localhost/solutif/public/api
```

### Authentication

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/register` | Register user baru | ❌ |
| POST | `/login` | Login | ❌ |
| POST | `/logout` | Logout | ✅ |
| GET | `/me` | Get current user | ✅ |

### Leads Management

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/leads` | Get all leads (with pagination) | ✅ |
| GET | `/leads/{id}` | Get lead detail | ✅ |
| POST | `/leads` | Create new lead | ✅ |
| PUT | `/leads/{id}` | Update lead | ✅ |
| PATCH | `/leads/{id}/status` | Update lead status | ✅ |
| DELETE | `/leads/{id}` | Delete lead | ✅ |

**Query Parameters untuk GET /leads:**
- `status`: Filter by status (new, contacted, unqualified, in_progress, converted, closed)
- `search`: Search by lead name atau customer name
- `page`: Page number untuk pagination

### LOV (List of Values)

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/lov/provinces` | Get all provinces | ✅ |
| GET | `/lov/regencies?province_id={id}` | Get regencies by province | ✅ |
| GET | `/lov/districts?regency_id={id}` | Get districts by regency | ✅ |
| GET | `/lov/villages?district_id={id}` | Get villages by district | ✅ |
| GET | `/lov/products?search={query}` | Get all products | ✅ |
| GET | `/lov/statuses` | Get all statuses | ✅ |

## 🧪 Testing dengan Postman

### Import Collection

1. Buka Postman
2. Click **Import**
3. Pilih file `Solutif_Leads_API.postman_collection.json`
4. Collection akan ter-import dengan semua endpoints

### Setup Environment

Collection sudah include environment variables:
- `base_url`: http://localhost/solutif/public/api
- `auth_token`: (akan otomatis ter-set setelah login)

### Login Flow

1. Jalankan request **Login** dengan salah satu user:
   - Admin: `admin@solutif.com` / `password`
   - User: `user@solutif.com` / `password`
2. Token akan otomatis tersimpan di environment variable `auth_token`
3. Semua request selanjutnya akan menggunakan token ini

## 👥 User Roles

### Default Users

| Email | Password | Role | Permissions |
|-------|----------|------|-------------|
| admin@solutif.com | password | Admin | Full access ke semua leads |
| user@solutif.com | password | User | Hanya leads milik sendiri |
| user2@solutif.com | password | User | Hanya leads milik sendiri |

### Permission Matrix

| Action | Admin | User |
|--------|-------|------|
| Create Lead | ✅ | ✅ |
| View All Leads | ✅ | ❌ (hanya milik sendiri) |
| View Own Leads | ✅ | ✅ |
| Update All Leads | ✅ | ❌ (hanya milik sendiri) |
| Update Own Leads | ✅ | ✅ |
| Delete All Leads | ✅ | ❌ (hanya milik sendiri) |
| Delete Own Leads | ✅ | ✅ |

## 🗃️ Database Schema

### Tabel Utama

#### users
- id
- name
- email
- password
- role_id (FK to roles)
- timestamps

#### roles
- id
- name (Admin, User)
- timestamps

#### leads
- id
- user_id (FK to users)
- lead_name
- lead_description
- customer_name
- customer_address
- province_id (FK to provinces)
- regency_id (FK to regencies)
- district_id (FK to districts)
- village_id (FK to villages)
- postal_code
- product_id (FK to products)
- status (enum: new, contacted, unqualified, in_progress, converted, closed)
- timestamps

#### lead_phones
- id
- lead_id (FK to leads)
- phone_number
- timestamps

### Tabel LOV

#### provinces
- id
- code
- name
- timestamps

#### regencies
- id
- province_id (FK to provinces)
- code
- name
- timestamps

#### districts
- id
- regency_id (FK to regencies)
- code
- name
- timestamps

#### villages
- id
- district_id (FK to districts)
- code
- name
- timestamps

#### products
- id
- code
- name
- price
- timestamps

## 📝 Contoh Request & Response

### Create Lead

**Request:**
```json
POST /api/leads
Authorization: Bearer {token}
Content-Type: application/json

{
    "lead_name": "Lead KPR Pak Budi",
    "lead_description": "Tertarik KPR rumah subsidi",
    "customer_name": "Budi Santoso",
    "customer_address": "Jl. Merdeka No. 123",
    "province_id": 1,
    "regency_id": 1,
    "district_id": 1,
    "village_id": 1,
    "postal_code": "12345",
    "product_id": 1,
    "phone_numbers": [
        "081234567890",
        "021-12345678"
    ]
}
```

**Response:**
```json
{
    "message": "Lead created successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "lead_name": "Lead KPR Pak Budi",
        "lead_description": "Tertarik KPR rumah subsidi",
        "customer_name": "Budi Santoso",
        "customer_address": "Jl. Merdeka No. 123",
        "province_id": 1,
        "regency_id": 1,
        "district_id": 1,
        "village_id": 1,
        "postal_code": "12345",
        "product_id": 1,
        "status": "new",
        "created_at": "2025-12-03T10:00:00.000000Z",
        "updated_at": "2025-12-03T10:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@solutif.com"
        },
        "province": {
            "id": 1,
            "code": "31",
            "name": "DKI Jakarta"
        },
        "regency": {
            "id": 1,
            "code": "3171",
            "name": "Jakarta Pusat"
        },
        "district": {
            "id": 1,
            "code": "317101",
            "name": "Gambir"
        },
        "village": {
            "id": 1,
            "code": "31710101",
            "name": "Gambir"
        },
        "product": {
            "id": 1,
            "code": "KPR-001",
            "name": "KPR Rumah Subsidi",
            "price": "150000000.00"
        },
        "phones": [
            {
                "id": 1,
                "lead_id": 1,
                "phone_number": "081234567890"
            },
            {
                "id": 2,
                "lead_id": 1,
                "phone_number": "021-12345678"
            }
        ]
    }
}
```

## 🔒 Status Lead Rules

### Status Flow
```
new → contacted → in_progress → converted ✓ (LOCKED)
  ↓       ↓            ↓
unqualified/closed
```

### Important Rules:
1. **Status "converted" tidak dapat diubah** - Ketika lead sudah converted, status tidak bisa diubah lagi
2. Lead dengan status converted juga tidak bisa di-update informasinya
3. Semua status lain dapat diubah sesuai kebutuhan

## 🎯 Best Practices

1. **Selalu gunakan token** untuk semua protected endpoints
2. **Cek role user** sebelum melakukan operasi
3. **Validasi input** sudah ditangani oleh Laravel Request Validation
4. **Error handling** sudah diimplementasikan dengan response JSON yang konsisten
5. **Pagination** digunakan untuk performa yang lebih baik

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi tim development.

---

**Dibuat dengan ❤️ menggunakan Laravel 11**
