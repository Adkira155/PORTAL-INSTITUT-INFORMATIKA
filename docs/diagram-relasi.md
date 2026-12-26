# Diagram Relasi Database

Diagram ini menunjukkan relasi utama tabel aplikasi. Kolom teknis bawaan Laravel seperti `email_verified_at` dan `remember_token` tidak digambar agar fokus pada data yang dikelola aplikasi.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
        timestamp created_at
        timestamp updated_at
    }

    NEWS {
        bigint id PK
        bigint user_id FK
        string title
        string slug
        string excerpt
        text content
        string image_path
        string status
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        bigint user_id FK
        string title
        string slug
        text content
        string status
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    STUDENT_PROJECTS {
        bigint id PK
        bigint user_id FK
        string title
        string slug
        string student_name
        string student_nim
        integer year
        text description
        string image_path
        string repo_url
        string demo_url
        string status
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    TAGS {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_TAG {
        bigint student_project_id PK, FK
        bigint tag_id PK, FK
    }

    STUDY_PROGRAMS {
        bigint id PK
        string name
        string level
        text description
        timestamp created_at
        timestamp updated_at
    }

    FACILITIES {
        bigint id PK
        string name
        text description
        string image_path
        timestamp created_at
        timestamp updated_at
    }

    SITE_PROFILES {
        bigint id PK
        string institution_name
        text hero_tagline
        string dean_name
        text dean_message
        string dean_photo_path
        text vision
        text missions
        timestamp created_at
        timestamp updated_at
    }

    USERS ||--o{ NEWS : "menulis"
    USERS ||--o{ ANNOUNCEMENTS : "menulis"
    USERS ||--o{ STUDENT_PROJECTS : "mengelola"
    STUDENT_PROJECTS ||--o{ PROJECT_TAG : "memiliki"
    TAGS ||--o{ PROJECT_TAG : "dipakai"
```

## Penjelasan Relasi

- `users` ke `news`, `announcements`, dan `student_projects` adalah relasi satu ke banyak. Setiap konten mencatat pembuatnya lewat `user_id`. Pengguna yang masih memiliki konten tidak dapat dihapus (foreign key `restrictOnDelete`).
- `student_projects` dan `tags` berelasi banyak ke banyak melalui tabel pivot `project_tag`. Satu proyek divalidasi memiliki 1 sampai 5 tag, dan satu tag dapat dipakai banyak proyek. Menghapus proyek atau tag akan menghapus baris pivot terkait (`cascadeOnDelete`).
- `study_programs`, `facilities`, dan `site_profiles` berdiri sendiri tanpa foreign key. `site_profiles` dirancang hanya memiliki satu baris untuk identitas institut.
- Nilai `role` pada `users` adalah `admin` atau `editor`. Nilai `status` pada konten adalah `draft` atau `published`.
