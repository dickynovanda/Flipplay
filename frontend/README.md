# Frontend FlipPlay

Jalankan backend Laravel dengan `php artisan serve`, lalu dari folder `frontend` jalankan `npm install` dan `npm run dev`.

Salin `.env.example` menjadi `.env` dan sesuaikan `VITE_API_BASE_URL`. Frontend menyediakan register, login JWT, role guard Creator Studio, katalog media, upload poster dengan FormData, loading, serta penanganan validasi.

Akun demo mengikuti data seeder project. Endpoint utama: `POST /auth/register`, `POST /auth/login`, `GET /auth/me`, `POST /auth/logout`, `GET /media`, `POST/PATCH/DELETE /media/{id}`. Endpoint media perubahan membutuhkan role creator.
