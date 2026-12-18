# Plan Implementasi: Fitur Favorit / Wishlist Buku

Setiap langkah di bawah bersifat independen, dapat diverifikasi selesai/gagal secara terpisah, dan dipetakan menjadi **1 commit atomik** secara berurutan.

## Langkah 1: Tulis Feature Test untuk Acceptance Criteria (Fase Merah)
- **Target:** `backend/tests/Feature/FavoriteTest.php`
- **Aksi:** Membuat automated test untuk seluruh acceptance criteria di `PRD.md` (`201` tambah favorit, `422` batas maksimal 3 favorit, `422` duplikasi, `200` hapus favorit & buka kuota, `401` tanpa autentikasi).
- **Verifikasi:** `php artisan test --filter=FavoriteTest` berjalan dan **GAGAL (Merah)** karena endpoint dan model belum dibuat.
- **Commit:** `test(favorites): add feature tests for acceptance criteria (red phase)`

## Langkah 2: Buat Model `Favorite` dan Relasi Eloquent
- **Target:** `backend/app/Models/Favorite.php`, `backend/app/Models/User.php`, `backend/app/Models/Buku.php`
- **Aksi:** Membuat model `Favorite` dengan `$fillable` (`user_id`, `buku_id`) serta relasi `belongsTo` ke `User` dan `Buku`.
- **Verifikasi:** Model `Favorite` dapat di-autoload dan relasi terdefinisi tanpa syntax error.
- **Commit:** `feat(favorites): add Favorite model and Eloquent relationships`

## Langkah 3: Buat `FavoriteController` dengan Aturan Kuota Maksimal 3
- **Target:** `backend/app/Http/Controllers/FavoriteController.php`
- **Aksi:** Mengimplementasikan `index` (`GET`), `store` (`POST` dengan validasi `buku_id`, cek duplikasi `422`, dan cek kuota maksimal 3 favorit `422`), serta `destroy` (`DELETE` mengembalikan `200` atau `404`).
- **Verifikasi:** Controller lolos pengecekan syntax PHP (`php -l`).
- **Commit:** `feat(favorites): implement FavoriteController with max-3 quota rule`

## Langkah 4: Daftarkan Route API `/api/favorites` & Verifikasi Tes Hijau
- **Target:** `backend/routes/api.php`
- **Aksi:** Mendaftarkan route `GET /favorites`, `POST /favorites`, dan `DELETE /favorites/{buku_id}` di dalam middleware `auth:sanctum`.
- **Verifikasi:** `php artisan test --filter=FavoriteTest` berjalan dan seluruh test case **LULUS (Hijau)** tanpa mengubah assertion tes.
- **Commit:** `feat(favorites): register authenticated /api/favorites routes`

## Langkah 5: Integrasi Tombol Favorit di Frontend (Vue.js)
- **Target:** `frontend/src/` (komponen katalog buku)
- **Aksi:** Menambahkan tombol **Favorit / Hapus Favorit** pada daftar buku di frontend serta menampilkan daftar buku favorit dan pesan error jika kuota 3 tercapai.
- **Verifikasi:** Fitur dapat dijalankan melalui `docker compose up -d --build` dan diuji langsung dari browser.
- **Commit:** `feat(frontend): add favorite toggle and quota feedback in book catalog`
