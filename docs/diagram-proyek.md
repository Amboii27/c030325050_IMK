# Diagram Arsitektur & Basis Data Proyek

Dokumen ini menampilkan arsitektur sistem dan relasi tabel yang **benar-benar digunakan** pada aplikasi **Portal Akademi Keperawatan Andalas** (`laravel-akper/`).

---

## 1. Arsitektur Aplikasi & Deployment

```mermaid
flowchart LR
    User["Pengunjung Publik / Admin (Browser)"] --> Vercel["Vercel (Laravel 13 + PHP 8.4)"]
    Vercel --> Blade["Blade Views (Tailwind CSS + Alpine.js)"]
    Vercel --> Controller["Controllers (Home, Training, Admin)"]
    Controller --> Eloquent["Eloquent ORM (Models)"]
    Eloquent --> DB["Database: MySQL Lokal (XAMPP) / PostgreSQL (Supabase)"]
    Controller --> Storage["Media: public/images & Supabase Storage"]
    GitHub["GitHub (Amboii27/c030325050_IMK)"] --> Vercel
```

---

## 2. Diagram Relasi Basis Data (ERD)

```mermaid
erDiagram
    TRAININGS ||--o{ TRAINING_SCHEDULES : "memiliki gelombang"
    INSTRUCTORS ||--o{ TRAINING_SCHEDULES : "mengajar"
    TRAINING_SCHEDULES ||--o{ REGISTRATIONS : "menerima"
    PARTICIPANTS ||--o{ REGISTRATIONS : "mendaftar"

    TRAININGS {
        bigint id PK
        string title
        string slug UK
        string category
        text description
        string instructor
        date start_date
        date end_date
        string location
        int quota
        string certification_name
        date registration_deadline
        string status
        boolean is_featured
        string image
    }

    INSTRUCTORS {
        bigint id PK
        string name
        string email UK
        string phone
        string specialization
        text bio
    }

    TRAINING_SCHEDULES {
        bigint id PK
        bigint training_id FK
        bigint instructor_id FK
        int wave_number
        string batch_name
        date registration_open_date
        date registration_close_date
        date start_date
        date end_date
        string schedule_time
        string location
        int quota
        string status
    }

    PARTICIPANTS {
        bigint id PK
        string full_name
        string identifier_number UK
        string email UK
        string phone
        string institution
    }

    REGISTRATIONS {
        bigint id PK
        bigint training_schedule_id FK
        bigint participant_id FK
        string registration_code UK
        timestamp registered_at
        string status
        string certification_status
        string certificate_number UK
    }

    NEWS {
        bigint id PK
        string title
        string slug UK
        string category
        string summary
        text content
        string image
        string status
        date published_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        string title
        string slug UK
        string summary
        text content
        string priority
        string status
        date published_at
    }

    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
```
