# Entity Relationship Diagram (ERD)

Dokumen ini menggambarkan struktur tabel database serta relasi Eloquent pada **Sistem Limbah Organik (Botol & Kaleng)**.

## 1. Diagram Relasi Entitas

```mermaid
erDiagram
    USERS ||--o{ WASTE_SUBMISSIONS : "submits (user_id)"
    USERS ||--o{ WASTE_SUBMISSIONS : "verifies (verified_by)"
    USERS ||--o{ POINT_REDEMPTIONS : "requests (user_id)"
    USERS ||--o{ POINT_REDEMPTIONS : "processes (processed_by)"

    USERS {
        bigint id PK
        string name
        string email UK
        string role
        unsignedInteger points_balance
        timestamp email_verified_at
        string password
        string remember_token
        timestamps created_at_updated_at
    }

    WASTE_SUBMISSIONS {
        bigint id PK
        bigint user_id FK
        string waste_type
        string grade
        unsignedInteger quantity
        unsignedInteger actual_quantity
        unsignedInteger weight_grams
        unsignedInteger actual_weight_grams
        decimal weight_kg
        unsignedInteger points_earned
        string status
        text notes
        text admin_notes
        bigint verified_by FK
        timestamp verified_at
        timestamps created_at_updated_at
    }

    POINT_REDEMPTIONS {
        bigint id PK
        bigint user_id FK
        string reward_name
        unsignedInteger points_used
        unsignedInteger rupiah_amount
        string status
        text notes
        text admin_notes
        bigint processed_by FK
        timestamp processed_at
        timestamps created_at_updated_at
    }
```

## 2. Detail Tabel & Relasi Eloquent

### 2.1 `users` (`App\Models\User`)
- **Kolom utama:** `id`, `name`, `email` (unik), `role` (`admin` | `peserta`, default `peserta`), `points_balance` (default `0`), `password`.
- **Relasi Eloquent:**
  - `wasteSubmissions()` → `hasMany(WasteSubmission::class, 'user_id')`
  - `pointRedemptions()` → `hasMany(PointRedemption::class, 'user_id')`
  - `verifiedWasteSubmissions()` → `hasMany(WasteSubmission::class, 'verified_by')`
  - `processedPointRedemptions()` → `hasMany(PointRedemption::class, 'processed_by')`

### 2.2 `waste_submissions` (`App\Models\WasteSubmission`)
- **Kolom utama:** `id`, `user_id` (FK ke `users.id`, cascade delete), `waste_type` (`botol` | `kaleng`), `grade` (`A`–`D`, nullable), `quantity` (`pcs`, nullable), `actual_quantity` (`pcs`, nullable), `weight_grams` (`gram`, nullable), `actual_weight_grams` (`gram`, nullable), `weight_kg` (nullable), `points_earned` (default `0`), `status` (`pending` | `approved` | `rejected`), `notes`, `admin_notes`, `verified_by` (FK nullable ke `users.id`, null on delete), `verified_at`.
- **Relasi Eloquent:**
  - `user()` → `belongsTo(User::class, 'user_id')`
  - `verifier()` → `belongsTo(User::class, 'verified_by')`

### 2.3 `point_redemptions` (`App\Models\PointRedemption`)
- **Kolom utama:** `id`, `user_id` (FK ke `users.id`, cascade delete), `reward_name`, `points_used`, `rupiah_amount`, `status` (`pending` | `approved` | `completed` | `rejected`), `notes`, `admin_notes`, `processed_by` (FK nullable ke `users.id`, null on delete), `processed_at`.
- **Relasi Eloquent:**
  - `user()` → `belongsTo(User::class, 'user_id')`
  - `processor()` → `belongsTo(User::class, 'processed_by')`
