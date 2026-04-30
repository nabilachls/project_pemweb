# Sistem Manajemen Buku

Aplikasi web untuk mengelola data buku dengan Laravel.

## Persyaratan

- PHP 8.2+
- Composer
- SQLite (sudah built-in di PHP)

## Setup Awal (Setelah Clone/Pull)

1. **Install Dependencies**
   ```bash
   composer install (gaperlu kalo udah ada)
   ```

2. **Setup Environment File**
   ```bash
   copy .env.example .env
   ```

3. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

4. **Create & Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed Database (Opsional - untuk data dummy)**
   ```bash
   php artisan db:seed
   ```

6. **Start Development Server**
   ```bash
   php artisan serve
   ```
   
   Server akan berjalan di `http://127.0.0.1:8000`

## Fitur

- Menampilkan daftar buku
- Tambah buku baru
- Edit buku
- Hapus buku
- Data relasi: Kategori, Penerbit, Penulis

## Struktur Database

- **books** - Data buku
- **categories** - Kategori buku
- **publishers** - Penerbit buku
- **authors** - Penulis buku

## Routes

- `GET /` - Daftar buku
- `GET /books/create` - Form tambah buku
- `POST /books` - Submit tambah buku
- `GET /books/{id}/edit` - Form edit buku
- `PUT /books/{id}` - Submit edit buku
- `DELETE /books/{id}` - Hapus buku

