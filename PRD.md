# PRD: Fitur Favorit / Wishlist Buku

## 1. Masalah
Pengguna katalog buku UTS saat ini belum memiliki cara untuk menandai atau menyimpan daftar buku yang diminati agar mudah ditemukan kembali tanpa harus mencari ulang di seluruh katalog.

## 2. Penggunanya Siapa
- **Pengguna terautentikasi (User/Pembaca)** yang telah login menggunakan token API (Sanctum) dan mengakses katalog buku melalui aplikasi web.

## 3. Out of Scope
- Tidak mencakup berbagi daftar favorit ke pengguna lain atau publik.
- Tidak mencakup notifikasi perubahan harga/stok buku favorit.
- Tidak mencakup pengelompokan favorit ke dalam folder/kategori kustom.

## 4. Acceptance Criteria
1. **Tambah Favorit Berhasil (`201 Created`):** Pengguna terautentikasi dapat menambahkan buku yang ada ke daftar favoritnya melalui `POST /api/favorites` dengan `buku_id` yang valid, dan buku tersebut muncul pada `GET /api/favorites`.
2. **Batas Maksimal Kuota Favorit (`422 Unprocessable Entity`) — *Aturan Bisnis*:** Setiap pengguna maksimal hanya boleh memiliki **3 buku favorit aktif**; permintaan penambahan buku favorit **ke-4** ditolak dengan status `422` dan pesan error yang jelas.
3. **Tolak Duplikasi Buku Favorit (`422 Unprocessable Entity`):** Jika pengguna mencoba memfavoritkan buku yang sudah ada di daftar favoritnya, permintaan ditolak dengan status `422`.
4. **Hapus Favorit Berhasil (`200 OK`) & Buka Kuota:** Pengguna dapat menghapus buku dari daftar favoritnya melalui `DELETE /api/favorites/{buku_id}`, sehingga jumlah favorit aktif berkurang dan pengguna dapat menambahkan buku lain kembali.
5. **Akses Tanpa Autentikasi Ditolak (`401 Unauthorized`):** Permintaan ke `GET /api/favorites`, `POST /api/favorites`, atau `DELETE /api/favorites/{buku_id}` tanpa Bearer token yang valid ditolak dengan status `401`.
