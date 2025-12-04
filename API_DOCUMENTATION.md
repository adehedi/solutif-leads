# 📖 API Documentation - Solutif Leads Management

## Base URL
```
http://localhost/solutif/public/api
```

## Authentication
All protected endpoints require Bearer token authentication.

**Header:**
```
Authorization: Bearer {your_token}
Accept: application/json
Content-Type: application/json
```

---

## 🔐 Authentication Endpoints

### 1. Register
Create a new user account.

**Endpoint:** `POST /register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role_id": 2
}
```

**Response (201):**
```json
{
    "message": "User registered successfully",
    "user": {
        "id": 4,
        "name": "John Doe",
        "email": "john@example.com",
        "role_id": 2,
        "role": {
            "id": 2,
            "name": "User"
        }
    },
    "token": "1|abc123..."
}
```

---

### 2. Login
Authenticate and get access token.

**Endpoint:** `POST /login`

**Request Body:**
```json
{
    "email": "admin@solutif.com",
    "password": "password"
}
```

**Response (200):**
```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@solutif.com",
        "role": {
            "id": 1,
            "name": "Admin"
        }
    },
    "token": "2|xyz789..."
}
```

---

### 3. Get Current User
Get authenticated user information.

**Endpoint:** `GET /me`  
**Auth:** Required

**Response (200):**
```json
{
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@solutif.com",
        "role": {
            "id": 1,
            "name": "Admin"
        }
    }
}
```

---

### 4. Logout
Invalidate current token.

**Endpoint:** `POST /logout`  
**Auth:** Required

**Response (200):**
```json
{
    "message": "Logged out successfully"
}
```

---

## 📋 Leads Management Endpoints

### 1. Get All Leads
Get paginated list of leads with filters.

**Endpoint:** `GET /leads`  
**Auth:** Required

**Query Parameters:**
- `status` (optional): Filter by status (new, contacted, unqualified, in_progress, converted, closed)
- `search` (optional): Search by lead name or customer name
- `page` (optional): Page number for pagination

**Example:**
```
GET /leads?status=new&search=Budi&page=1
```

**Response (200):**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "lead_name": "Lead KPR Pak Budi",
            "lead_description": "Tertarik KPR rumah subsidi untuk keluarga",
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
    ],
    "first_page_url": "http://localhost/api/leads?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost/api/leads?page=1",
    "links": [...],
    "next_page_url": null,
    "path": "http://localhost/api/leads",
    "per_page": 15,
    "prev_page_url": null,
    "to": 5,
    "total": 5
}
```

**Access Rules:**
- **Admin**: Can see ALL leads
- **User**: Can only see their OWN leads

---

### 2. Get Lead Detail
Get detailed information of a specific lead.

**Endpoint:** `GET /leads/{id}`  
**Auth:** Required

**Response (200):**
```json
{
    "data": {
        "id": 1,
        "user_id": 1,
        "lead_name": "Lead KPR Pak Budi",
        "lead_description": "Tertarik KPR rumah subsidi untuk keluarga",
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
        "user": {...},
        "province": {...},
        "regency": {...},
        "district": {...},
        "village": {...},
        "product": {...},
        "phones": [...]
    }
}
```

**Error (403):**
```json
{
    "message": "Unauthorized to access this lead"
}
```

---

### 3. Create Lead
Create a new lead.

**Endpoint:** `POST /leads`  
**Auth:** Required

**Request Body:**
```json
{
    "lead_name": "Lead KPR Pak Ahmad",
    "lead_description": "Mencari rumah untuk keluarga",
    "customer_name": "Ahmad Wijaya",
    "customer_address": "Jl. Sudirman No. 456",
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

**Validation Rules:**
- `lead_name`: required, string, max 255
- `lead_description`: optional, string
- `customer_name`: required, string, max 255
- `customer_address`: optional, string
- `province_id`: optional, must exist in provinces table
- `regency_id`: optional, must exist in regencies table
- `district_id`: optional, must exist in districts table
- `village_id`: optional, must exist in villages table
- `postal_code`: optional, string, max 10
- `product_id`: optional, must exist in products table
- `phone_numbers`: required, array, minimum 1 item
- `phone_numbers.*`: required, string, max 20

**Response (201):**
```json
{
    "message": "Lead created successfully",
    "data": {
        "id": 6,
        "user_id": 1,
        "lead_name": "Lead KPR Pak Ahmad",
        ...
    }
}
```

---

### 4. Update Lead
Update lead information.

**Endpoint:** `PUT /leads/{id}`  
**Auth:** Required

**Request Body:**
```json
{
    "lead_name": "Lead KPR Pak Ahmad (Updated)",
    "lead_description": "Sudah menemukan rumah yang cocok",
    "customer_name": "Ahmad Wijaya",
    "customer_address": "Jl. Sudirman No. 456A",
    "province_id": 1,
    "regency_id": 1,
    "district_id": 1,
    "village_id": 1,
    "postal_code": "12345",
    "product_id": 1,
    "phone_numbers": [
        "081234567890",
        "021-12345678",
        "082345678901"
    ]
}
```

**Response (200):**
```json
{
    "message": "Lead updated successfully",
    "data": {
        "id": 1,
        "lead_name": "Lead KPR Pak Ahmad (Updated)",
        ...
    }
}
```

**Error (422) - Converted Lead:**
```json
{
    "message": "Cannot update lead with status converted"
}
```

**Error (403) - Unauthorized:**
```json
{
    "message": "Unauthorized to update this lead"
}
```

**Access Rules:**
- **Admin**: Can update ALL leads
- **User**: Can only update their OWN leads
- **Cannot update** leads with status "converted"

---

### 5. Update Lead Status
Update only the status of a lead.

**Endpoint:** `PATCH /leads/{id}/status`  
**Auth:** Required

**Request Body:**
```json
{
    "status": "contacted"
}
```

**Valid Statuses:**
- `new`
- `contacted`
- `unqualified`
- `in_progress`
- `converted`
- `closed`

**Response (200):**
```json
{
    "message": "Lead status updated successfully",
    "data": {
        "id": 1,
        "status": "contacted",
        ...
    }
}
```

**Error (422) - Converted Lead:**
```json
{
    "message": "Cannot update status of a converted lead"
}
```

**Important Rule:**
⚠️ Once a lead status is set to "converted", it CANNOT be changed anymore!

---

### 6. Delete Lead
Delete a lead permanently.

**Endpoint:** `DELETE /leads/{id}`  
**Auth:** Required

**Response (200):**
```json
{
    "message": "Lead deleted successfully"
}
```

**Error (403):**
```json
{
    "message": "Unauthorized to delete this lead"
}
```

**Access Rules:**
- **Admin**: Can delete ALL leads
- **User**: Can only delete their OWN leads

---

## 📚 LOV (List of Values) Endpoints

### 1. Get Provinces
Get all provinces.

**Endpoint:** `GET /lov/provinces`  
**Auth:** Required

**Response (200):**
```json
{
    "data": [
        {
            "id": 1,
            "code": "31",
            "name": "DKI Jakarta"
        },
        {
            "id": 2,
            "code": "32",
            "name": "Jawa Barat"
        },
        {
            "id": 3,
            "code": "33",
            "name": "Jawa Tengah"
        }
    ]
}
```

---

### 2. Get Regencies
Get regencies, optionally filtered by province.

**Endpoint:** `GET /lov/regencies`  
**Auth:** Required

**Query Parameters:**
- `province_id` (optional): Filter by province ID

**Example:**
```
GET /lov/regencies?province_id=1
```

**Response (200):**
```json
{
    "data": [
        {
            "id": 1,
            "province_id": 1,
            "code": "3171",
            "name": "Jakarta Pusat"
        },
        {
            "id": 2,
            "province_id": 1,
            "code": "3172",
            "name": "Jakarta Utara"
        }
    ]
}
```

---

### 3. Get Districts
Get districts, optionally filtered by regency.

**Endpoint:** `GET /lov/districts`  
**Auth:** Required

**Query Parameters:**
- `regency_id` (optional): Filter by regency ID

**Example:**
```
GET /lov/districts?regency_id=1
```

**Response (200):**
```json
{
    "data": [
        {
            "id": 1,
            "regency_id": 1,
            "code": "317101",
            "name": "Gambir"
        },
        {
            "id": 2,
            "regency_id": 1,
            "code": "317102",
            "name": "Tanah Abang"
        }
    ]
}
```

---

### 4. Get Villages
Get villages, optionally filtered by district.

**Endpoint:** `GET /lov/villages`  
**Auth:** Required

**Query Parameters:**
- `district_id` (optional): Filter by district ID

**Example:**
```
GET /lov/villages?district_id=1
```

**Response (200):**
```json
{
    "data": [
        {
            "id": 1,
            "district_id": 1,
            "code": "31710101",
            "name": "Gambir"
        },
        {
            "id": 2,
            "district_id": 1,
            "code": "31710102",
            "name": "Cideng"
        }
    ]
}
```

---

### 5. Get Products
Get all products with optional search.

**Endpoint:** `GET /lov/products`  
**Auth:** Required

**Query Parameters:**
- `search` (optional): Search by product name or code

**Example:**
```
GET /lov/products?search=KPR
```

**Response (200):**
```json
{
    "data": [
        {
            "id": 1,
            "code": "KPR-001",
            "name": "KPR Rumah Subsidi",
            "price": "150000000.00"
        },
        {
            "id": 2,
            "code": "KPR-002",
            "name": "KPR Rumah Komersial",
            "price": "500000000.00"
        }
    ]
}
```

---

### 6. Get Statuses
Get all available lead statuses.

**Endpoint:** `GET /lov/statuses`  
**Auth:** Required

**Response (200):**
```json
{
    "data": [
        {
            "value": "new",
            "label": "New"
        },
        {
            "value": "contacted",
            "label": "Contacted"
        },
        {
            "value": "unqualified",
            "label": "Unqualified"
        },
        {
            "value": "in_progress",
            "label": "In Progress"
        },
        {
            "value": "converted",
            "label": "Converted"
        },
        {
            "value": "closed",
            "label": "Closed"
        }
    ]
}
```

---

## 🔒 Authorization Matrix

| Endpoint | Admin | User |
|----------|-------|------|
| GET /leads | ✅ All leads | ✅ Own leads only |
| GET /leads/{id} | ✅ Any lead | ✅ Own lead only |
| POST /leads | ✅ | ✅ |
| PUT /leads/{id} | ✅ Any lead | ✅ Own lead only |
| PATCH /leads/{id}/status | ✅ Any lead | ✅ Own lead only |
| DELETE /leads/{id} | ✅ Any lead | ✅ Own lead only |
| All LOV endpoints | ✅ | ✅ |

---

## ⚠️ Error Responses

### 401 Unauthorized
```json
{
    "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
    "message": "Unauthorized to access this lead"
}
```

### 404 Not Found
```json
{
    "message": "No query results for model [App\\Models\\Lead] 999"
}
```

### 422 Validation Error
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "lead_name": [
            "The lead name field is required."
        ],
        "phone_numbers": [
            "The phone numbers field is required."
        ]
    }
}
```

### 500 Server Error
```json
{
    "message": "Failed to create lead",
    "error": "Error details here"
}
```

---

## 📝 Notes

1. **All timestamps** are in UTC format (ISO 8601)
2. **Pagination** default is 15 items per page
3. **Phone numbers** are stored as strings, no format validation
4. **Prices** are stored as decimal with 2 decimal places
5. **Cascading deletes** are enabled for related data
6. **Soft deletes** are NOT implemented (hard delete)

---

**Last Updated:** 2025-12-04  
**API Version:** 1.0
