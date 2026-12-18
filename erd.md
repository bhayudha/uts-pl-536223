# ERD: Fitur Favorit / Wishlist Buku

## 1. Diagram Relasi (Mermaid)
```mermaid
erDiagram
    users ||--o{ favorites : "memiliki (maks. 3)"
    bukus ||--o{ favorites : "difavoritkan pada"

    users {
        bigint id PK
        string name
        string email UK
        timestamp created_at
        timestamp updated_at
    }

    bukus {
        bigint id PK
        string judul
        string penulis
        string penerbit
        integer tahun_terbit
        decimal harga
        timestamp created_at
        timestamp updated_at
    }

    favorites {
        bigint id PK
        bigint user_id FK "NOT NULL"
        bigint buku_id FK "NOT NULL"
        timestamp created_at
        timestamp updated_at
    }
```

## 2. Spesifikasi Tabel `favorites`
| Kolom | Tipe Data | Constraint Database | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik entri favorit |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY -> users(id) ON DELETE CASCADE` | Pemilik daftar favorit |
| `buku_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY -> bukus(id) ON DELETE CASCADE` | Buku yang difavoritkan |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu ditambahkan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu diperbarui |

## 3. Constraint Integritas Database
- **`UNIQUE (user_id, buku_id)`:** Mencegah satu pengguna memfavoritkan buku yang sama lebih dari satu kali langsung di level database.
- **`FOREIGN KEY (user_id)` & `FOREIGN KEY (buku_id)`:** Menjamin integritas referensial dengan `ON DELETE CASCADE`.
- **Aturan Bisnis Aplikasi:** Batas maksimal **3 favorit aktif per `user_id`** ditegakkan di layer aplikasi (`FavoriteController@store`) dengan response `422`.
