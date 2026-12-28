# FlipPlay — REST API & Frontend

FlipPlay adalah aplikasi katalog anime dan manga dengan backend Laravel REST API serta frontend JavaScript yang terpisah. Pengguna dapat melihat konten dan menyimpan media ke koleksi, sedangkan creator dapat mengelola konten melalui Creator Studio.

## Fitur

### User

- Register dan login menggunakan JWT
- Melihat katalog media
- Menyimpan media ke **My Collection**
- Menghapus media dari koleksi
- Melihat nama akun yang sedang login
- Mendapatkan pengalihan saat token tidak valid atau sesi berakhir
- Tidak dapat membuka Creator Studio

### Creator

- Login menggunakan akun creator
- Melihat menu Creator Studio
- Menambah media baru
- Mengunggah poster dengan `FormData`
- Mengubah media dan poster
- Menghapus media dengan konfirmasi
- Melihat data terbaru tanpa reload manual
- Melihat halaman detail media
- Memilih rating pribadi melalui combo box
- Mengubah dan menghapus rating pribadi

## Teknologi

- Laravel 12
- PHP 8.2+
- MySQL atau SQLite
- JWT Authentication
- JavaScript ES Modules
- Vite
- HTML dan CSS

## Struktur Folder

```text
.
├── app/                    # Model, controller, request, resource, middleware
├── database/               # Migration dan seeder
├── routes/api.php          # Route REST API
├── resources/views/        # Halaman Laravel lama/referensi
├── frontend/               # Frontend Modul 6
│   ├── public/             # File statis, termasuk kucing-melet.jpeg
│   ├── index.html
│   ├── package.json
│   └── .env.example
├── storage/app/public/     # Penyimpanan file poster
├── .env.example
└── README.md
```

## Requirement

Pastikan sudah terpasang:

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau SQLite

Cek instalasi:

```bash
php -v
composer -V
node -v
npm -v
```

## Instalasi Backend

Dari root project:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Linux/macOS dapat menggunakan:

```bash
cp .env.example .env
```

Atur database di `.env`. Contoh MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay
DB_USERNAME=root
DB_PASSWORD=
```

Atur JWT secret:

```bash
php artisan jwt:secret
```

Jalankan migration dan seeder:

```bash
php artisan migrate:fresh --seed
```

Buat symbolic link untuk file poster:

```bash
php artisan storage:link
```

Jalankan backend:

```bash
php artisan serve
```

Backend tersedia di:

```text
http://127.0.0.1:8000
```

## Instalasi Frontend

Buka terminal baru:

```bash
cd frontend
npm install
```

Buat file `.env` dari contoh:

```bash
copy .env.example .env
```

Isi `frontend/.env`:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

Jalankan frontend:

```bash
npm run dev
```

Frontend tersedia di alamat yang ditampilkan Vite, biasanya:

```text
http://localhost:5173
```

## Akun Demo

Seeder membuat akun creator berikut:

```text
Email    : creator@flipplay.test
Password : password123
Role     : creator
```

Untuk akun user, gunakan form **Create account** pada frontend. Akun yang dibuat melalui register publik memiliki role `user`.

Jika akun creator tidak tersedia, jalankan:

```bash
php artisan db:seed
```

## Alur Role

### User

1. Register atau login.
2. Frontend menyimpan token JWT, ID, nama, dan role.
3. User dapat melihat katalog media.
4. User dapat menambahkan media ke My Collection.
5. Menu Creator Studio tidak ditampilkan.
6. Jika user membuka `/creator-studio`, halaman akses ditolak ditampilkan.

### Creator

1. Login menggunakan akun creator.
2. Menu Creator Studio ditampilkan.
3. Creator dapat menambah media dengan poster.
4. Creator dapat mengedit media.
5. Creator dapat menghapus media setelah konfirmasi.

### Rating Personal

User dapat memberikan rating pribadi pada media melalui halaman detail media. Rating menggunakan pilihan nilai, bukan input teks.

Aturan rating:

- Nilai harus berupa bilangan bulat 1–5: sangat buruk, buruk, cukup, baik, atau sangat baik.
- Satu user hanya boleh memiliki satu rating untuk satu media.
- Rating duplikat ditolak dengan status `409 Conflict`.
- User hanya dapat melihat, mengubah, dan menghapus rating miliknya sendiri.
- `user_id` diambil dari token JWT, bukan dari input frontend.
- Tidak ada perhitungan rata-rata, statistik, atau ranking media.

Alur penggunaan:

1. Login sebagai user.
2. Klik kartu media pada katalog untuk membuka halaman detail.
3. Pilih rating dari combo box 1–5.
4. Klik **Beri rating**.
5. Gunakan **Update rating** untuk mengubah nilai.
6. Gunakan **Hapus rating** untuk menghapus rating pribadi.

## Daftar Endpoint API

### Authentication

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/api/auth/register` | Tidak | Semua | Membuat akun user baru |
| POST | `/api/auth/login` | Tidak | Semua | Login dan mendapatkan token JWT |
| GET | `/api/auth/me` | Bearer | Login | Mendapatkan profil pengguna aktif |
| POST | `/api/auth/logout` | Bearer | Login | Mengakhiri sesi |

### Media

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/api/media` | Tidak | Semua | Menampilkan daftar media |
| GET | `/api/media/{id}` | Tidak | Semua | Menampilkan detail media |
| POST | `/api/media` | Bearer | Creator | Membuat media dan upload poster |
| PATCH | `/api/media/{id}` | Bearer | Creator | Mengubah media |
| DELETE | `/api/media/{id}` | Bearer | Creator | Menghapus media |

### Rating

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/api/my-ratings` | Bearer | User | Menampilkan semua rating milik user aktif |
| POST | `/api/media/{media}/ratings` | Bearer | User | Memberikan rating baru pada media |
| PATCH | `/api/ratings/{rating}` | Bearer | User | Mengubah rating milik sendiri |
| DELETE | `/api/ratings/{rating}` | Bearer | User | Menghapus rating milik sendiri |

Request membuat atau mengubah rating:

```json
{
  "rating": 5
}
```

Status penting:

- `201 Created`: rating berhasil dibuat.
- `403 Forbidden`: rating bukan milik user yang login.
- `409 Conflict`: user sudah memberi rating pada media tersebut.
- `422 Unprocessable Entity`: nilai bukan bilangan bulat 1–5.

### Collection

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/api/users/{user}` | Bearer | Login | Menampilkan profil dan koleksi user |
| POST | `/api/users/{user}/collection/{media}` | Bearer | User | Menambahkan media ke koleksi |
| DELETE | `/api/users/{user}/collection/{media}` | Bearer | User | Menghapus media dari koleksi |

## Database Rating

Fitur rating menggunakan tabel baru `ratings` dengan relasi:

```text
ratings.user_id  → users.id
ratings.media_id → media.id
```

Tabel memiliki unique constraint pada kombinasi `user_id` dan `media_id`, sehingga satu user tidak dapat memiliki rating duplikat untuk media yang sama. Operasi rating mengambil identitas user dari JWT yang sedang terautentikasi.

## Upload Poster

Upload poster harus menggunakan `multipart/form-data` dan `FormData`.

Field yang digunakan:

```text
title
 type
 genre
episodes
chapters
poster
```

Untuk update media dengan file, frontend menggunakan method spoofing:

```text
_method=PATCH
```

Jangan mengatur header `Content-Type` secara manual ketika memakai `FormData`. Browser akan mengaturnya beserta boundary file.

File yang berhasil diunggah tersedia melalui `poster_url` dari response API.

## Token dan Session

Token JWT disimpan di `localStorage`:

```text
token
userId
userName
userRole
```

Jika API mengembalikan status `401`, frontend akan:

- Menghapus session lokal
- Menampilkan pesan sesi berakhir
- Mengarahkan pengguna ke halaman login

Untuk pengujian manual, buka DevTools lalu jalankan:

```javascript
localStorage.removeItem('token')
```

Kemudian jalankan aksi yang membutuhkan autentikasi.

## Loading dan Error

Frontend menyediakan:

- Skeleton shimmer saat mengambil daftar media
- Tombol submit nonaktif selama request
- Pesan error API
- Konfirmasi sebelum menghapus media
- Penanganan error `401`, `403`, `409`, dan `422`

## CORS

Jika browser menampilkan error `blocked by CORS policy`, pastikan backend mengizinkan alamat frontend:

```text
http://localhost:5173
http://127.0.0.1:5173
```

Setelah mengubah konfigurasi, bersihkan cache:

```bash
php artisan config:clear
```

## Verifikasi Route

Untuk melihat seluruh route API:

```bash
php artisan route:list --path=api
```

## Troubleshooting

### `vite is not recognized`

Pastikan dependency frontend sudah dipasang dari folder `frontend`:

```bash
cd frontend
npm install
npm run dev
```

### Poster tidak tampil

Jalankan:

```bash
php artisan storage:link
```

Pastikan backend berjalan dan `poster_url` dapat dibuka dari browser.

### Frontend tidak dapat mengakses API

Pastikan:

1. Backend sedang berjalan.
2. `frontend/.env` memiliki `VITE_API_BASE_URL` yang benar.
3. Konfigurasi CORS mengizinkan port frontend.
4. Jalankan ulang Vite setelah mengubah `.env`.

### Koleksi tidak tampil

Pastikan user sudah login ulang agar `userId` tersimpan di `localStorage`. Periksa juga tabel pivot:

```text
media_user
```

## Build Production Frontend

```bash
cd frontend
npm run build
```

Hasil build berada di:

```text
frontend/dist
```

## Catatan Keamanan

- Jangan commit file `.env` ke repository publik.
- Gunakan JWT secret berbeda untuk production.
- Set `APP_DEBUG=false` pada production.
- Endpoint creator harus tetap dilindungi middleware role di backend.
- Penyembunyian menu di frontend bukan pengganti authorization backend.
