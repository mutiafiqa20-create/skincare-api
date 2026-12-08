
# Skincare Management REST API

## Deskripsi Project

Skincare Management REST API merupakan aplikasi berbasis REST API
menggunakan Laravel untuk mengelola data brand dan produk skincare.
Project ini dibuat untuk memenuhi tugas mandiri mata kuliah
Pemrograman Web Lanjut.

## Teknologi yang Digunakan

- Laravel 13
- PHP 8.3
- MySQL
- Laragon
- Composer
- Postman
- Git dan GitHub

## Fitur

- CRUD Brand
- CRUD Skincare Product
- Relasi One-to-Many
- API Resource
- Conditional Relationship dengan whenLoaded()
- Validasi data
- HTTP Status Code
- Pagination
- Eager Loading
- Database Seeder
- Dokumentasi pengujian Postman

## Relasi Database

Database menggunakan dua tabel utama:

### brands

- id (Primary Key)
- name
- country
- description
- created_at
- updated_at

### skincare_products

- id (Primary Key)
- brand_id (Foreign Key)
- name
- product_type
- skin_type
- price
- stock
- description
- created_at
- updated_at

Relasi yang digunakan adalah One-to-Many, yaitu satu brand
dapat memiliki banyak produk skincare dan setiap produk
skincare memiliki satu brand.

## API Endpoints

### Brand

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /api/brands | Menampilkan seluruh brand |
| GET | /api/brands/{id} | Menampilkan detail brand |
| POST | /api/brands | Menambahkan brand |
| PUT/PATCH | /api/brands/{id} | Memperbarui brand |
| DELETE | /api/brands/{id} | Menghapus brand |

### Skincare Product

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /api/skincare-products | Menampilkan seluruh produk |
| GET | /api/skincare-products/{id} | Menampilkan detail produk |
| POST | /api/skincare-products | Menambahkan produk |
| PUT/PATCH | /api/skincare-products/{id} | Memperbarui produk |
| DELETE | /api/skincare-products/{id} | Menghapus produk |

## Pagination

Data brand ditampilkan sebanyak 3 data per halaman,
sedangkan produk skincare ditampilkan sebanyak 5 data
per halaman.

Contoh endpoint:

- /api/brands?page=1
- /api/brands?page=2
- /api/skincare-products?page=1
- /api/skincare-products?page=2

## HTTP Status Codes

| Status Code | Deskripsi |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Data berhasil ditambahkan |
| 204 No Content | Data berhasil dihapus |
| 404 Not Found | Data tidak ditemukan |
| 422 Unprocessable Entity | Validasi data gagal |

## Validasi Data

- Nama brand tidak boleh duplikat.
- Brand ID harus terdaftar pada database.
- Harga produk tidak boleh negatif.
- Stok produk harus berupa bilangan bulat dan tidak negatif.
- Atribut wajib harus diisi.

## Instalasi Project

1. Clone repository.

   git clone https://github.com/mutiafiqa20-create/skincare-api.git

2. Masuk ke direktori project.

   cd skincare-api

3. Instal dependencies.

   composer install

4. Salin file .env.example menjadi .env.

   Copy-Item .env.example .env

5. Generate application key.

   php artisan key:generate

6. Buat database MySQL dengan nama skincare_db.

7. Konfigurasi database pada file .env.

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skincare_db
   DB_USERNAME=root
   DB_PASSWORD=

8. Jalankan migration dan seeder.

   php artisan migrate --seed

9. Jalankan server Laravel.

   php artisan serve

10. Akses API melalui:

    http://127.0.0.1:8000/api/brands

## Dokumentasi Pengujian

Pengujian API dilakukan menggunakan Postman, meliputi:

- Pengujian CRUD Brand.
- Pengujian CRUD Skincare Product.
- Pengujian nama brand duplikat.
- Pengujian brand ID tidak valid.
- Pengujian harga negatif.
- Pengujian stok negatif.
- Pengujian atribut wajib.
- Pengujian data tidak ditemukan.
- Pengujian pagination.
- Pengujian relasi antartabel.

File Postman Collection:

[Skincare API Collection](Skincare_API.postman_collection.json)

Import file tersebut ke Postman untuk melakukan pengujian.
Sesuaikan ID data pada request UPDATE dan DELETE dengan ID
yang dihasilkan oleh request POST.

## Author

Nama: Mutia Nur Safiqa
NIM: 2450081092
Mata Kuliah: Pemrograman Web Lanjut
