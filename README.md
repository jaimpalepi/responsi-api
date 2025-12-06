# API Mart - Sistem Manajemen Toko Komputer

API ini dibangun menggunakan CodeIgniter 4 untuk mengelola sistem toko komputer yang mencakup manajemen member, autentikasi, dan inventori komputer.

## Persyaratan Server

- PHP versi 8.1 atau lebih tinggi
- Ekstensi PHP yang diperlukan:
  - intl
  - mbstring
  - json
  - mysqlnd (untuk database MySQL)
  - libcurl (untuk HTTP requests)

## Instalasi

1. Clone repository ini
2. Jalankan `composer install` untuk menginstall dependencies
3. Konfigurasi database di `app/Config/Database.php`
4. Jalankan migrasi database jika diperlukan
5. Jalankan server dengan `php spark serve`

## Format Response

Semua response API menggunakan format JSON standar:

```json
{
  "code": 200,
  "status": true,
  "data": "data_response"
}
```

## Endpoint API

### 1. Registrasi Member

**Endpoint:** `POST /registrasi`

**Deskripsi:** Mendaftarkan member baru ke dalam sistem.

**Request Body:**
```json
{
  "nama": "Nama Lengkap",
  "email": "email@example.com",
  "password": "password123"
}
```

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": "Registrasi Berhasil"
}
```

### 2. Login Member

**Endpoint:** `POST /login`

**Deskripsi:** Login member dan mendapatkan token autentikasi.

**Request Body:**
```json
{
  "email": "email@example.com",
  "password": "password123"
}
```

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": {
    "token": "auth_token_string",
    "user": {
      "id": 1,
      "email": "email@example.com"
    }
  }
}
```

**Response Error (400):**
```json
{
  "code": 400,
  "status": false,
  "data": "Email tidak ditemukan"
}
```

### 3. Membuat Produk Komputer

**Endpoint:** `POST /komputer`

**Deskripsi:** Menambahkan produk komputer baru ke inventori.

**Request Body:**
```json
{
  "nama": "Laptop Gaming XYZ",
  "harga": 15000000,
  "jumlah": 5,
  "tanggal_masuk": "2024-01-15"
}
```

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": {
    "id": 1,
    "nama": "Laptop Gaming XYZ",
    "harga": 15000000,
    "jumlah": 5,
    "tanggal_masuk": "2024-01-15"
  }
}
```

### 4. Mengambil Daftar Komputer

**Endpoint:** `GET /komputer`

**Deskripsi:** Mengambil semua produk komputer dalam inventori.

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": [
    {
      "id": 1,
      "nama": "Laptop Gaming XYZ",
      "harga": 15000000,
      "jumlah": 5,
      "tanggal_masuk": "2024-01-15"
    }
  ]
}
```

### 5. Mengambil Detail Komputer

**Endpoint:** `GET /komputer/{id}`

**Deskripsi:** Mengambil detail produk komputer berdasarkan ID.

**Parameter URL:**
- `id` (integer): ID produk komputer

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": {
    "id": 1,
    "nama": "Laptop Gaming XYZ",
    "harga": 15000000,
    "jumlah": 5,
    "tanggal_masuk": "2024-01-15"
  }
}
```

### 6. Mengupdate Produk Komputer

**Endpoint:** `PUT /komputer/{id}`

**Deskripsi:** Mengupdate informasi produk komputer.

**Parameter URL:**
- `id` (integer): ID produk komputer

**Request Body:**
```json
{
  "nama": "Laptop Gaming XYZ Updated",
  "harga": 16000000,
  "jumlah": 3,
  "tanggal_masuk": "2024-01-15"
}
```

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": {
    "id": 1,
    "nama": "Laptop Gaming XYZ Updated",
    "harga": 16000000,
    "jumlah": 3,
    "tanggal_masuk": "2024-01-15"
  }
}
```

### 7. Menghapus Produk Komputer

**Endpoint:** `DELETE /komputer/{id}`

**Deskripsi:** Menghapus produk komputer dari inventori.

**Parameter URL:**
- `id` (integer): ID produk komputer

**Response Sukses (200):**
```json
{
  "code": 200,
  "status": true,
  "data": true
}
```

## Struktur Database

### Tabel `member`
- `id` (Primary Key)
- `nama` (VARCHAR)
- `email` (VARCHAR)
- `password` (VARCHAR, hashed)

### Tabel `login`
- `id` (Primary Key)
- `member_id` (Foreign Key ke member.id)
- `auth_key` (VARCHAR, token autentikasi)

### Tabel `komputer`
- `id` (Primary Key)
- `nama` (VARCHAR)
- `harga` (DECIMAL)
- `jumlah` (INT)
- `tanggal_masuk` (DATE)

## Penggunaan

1. **Registrasi** member baru melalui endpoint `/registrasi`
2. **Login** untuk mendapatkan token autentikasi melalui endpoint `/login`
3. Gunakan token untuk mengakses endpoint lainnya (implementasi autentikasi dapat ditambahkan)
4. **Kelola inventori komputer** melalui endpoint `/komputer` dengan berbagai operasi CRUD

## Error Handling

API ini menggunakan kode HTTP standar:
- `200`: Sukses
- `400`: Bad Request (data tidak valid)
- `404`: Not Found (resource tidak ditemukan)
- `500`: Internal Server Error

## Testing

Jalankan unit test dengan:
```bash
php spark test
```

## Lisensi

This project is licensed under the MIT License.
