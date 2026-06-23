# Webservice API

REST API Laravel untuk CRUD Customer dengan dokumentasi Swagger.

![alt text](image.png)

## Persyaratan

- PHP ^8.2
- Composer
- MySQL
- Laravel 12

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webservice
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi:

```bash
php artisan migrate
```

## Menjalankan Server

```bash
php artisan serve
```

## Endpoint API

| Method   | Endpoint                  | Deskripsi            |
| -------- | ------------------------- | -------------------- |
| `GET`    | `/api/customers`          | Semua data customer  |
| `GET`    | `/api/customers/{id}`     | Customer by ID       |
| `POST`   | `/api/customers`          | Tambah customer baru |
| `PUT`    | `/api/customers/{id}`     | Update customer      |
| `DELETE` | `/api/customers/{id}`     | Hapus customer       |

### Contoh Request

**POST /api/customers**

```json
{
  "name": "Elsa",
  "email": "elsa@gmail.com"
}
```

### Contoh Response

```json
{
  "id": 1,
  "name": "Elsa",
  "email": "elsa@gmail.com",
  "created_at": "2026-06-23T13:00:00.000000Z",
  "updated_at": "2026-06-23T13:00:00.000000Z"
}
```

## Swagger Documentation

Dokumentasi API tersedia di:

```
http://127.0.0.1:8000/api/documentation
```

### Generate Ulang Dokumentasi

```bash
php artisan l5-swagger:generate
```

## Struktur Proyek

```
app/
├── Http/
│   └── Controllers/
│       └── CustomerController.php    # CRUD controller
└── Models/
    └── Customer.php                  # Customer model

database/
└── migrations/
    └── *_create_customers_table.php  # Migration tabel customers

routes/
└── api.php                           # API routes
```
