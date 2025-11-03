# Online Blood Donation System (PHP/MySQL/Tailwind)

## Quick Start (XAMPP)
- Copy this folder to htdocs as `OnlineBlood`.
- Create database `online_blood` in phpMyAdmin.
- Import `sql/schema.sql`.
- Set DB credentials in `config/config.php`.
- Browse: http://localhost/OnlineBlood/public/

Default users:
- admin: admin@example.com / Admin@123
- staff: staff@example.com / Staff@123
- donor: donor@example.com / Donor@123

## Features (MVP)
- Auth with roles: admin, staff, donor
- Donor CRUD
- Blood Types CRUD
- Blood Inventory management (increment on donation, decrement on allocation)
- Activity logs (basic)

## ERD (Mermaid)
```mermaid
erDiagram
  USERS ||--o{ ACTIVITY_LOGS : logs
  USERS ||--o{ DONORS : owns
  USERS {
    int id PK
    varchar email
    varchar password_hash
    enum role
    varchar name
    timestamp created_at
  }
  BLOOD_TYPES ||--o{ DONORS : has
  BLOOD_TYPES ||--o{ BLOOD_INVENTORY : has
  BLOOD_TYPES {
    int id PK
    varchar name
  }
  DONORS ||--o{ DONOR_TRANSACTIONS : makes
  DONORS ||--o{ DONATION_CARDS : has
  DONORS {
    int id PK
    int user_id FK
    int blood_type_id FK
    date date_of_birth
    enum gender
    varchar contact_number
    varchar email
    date last_donation_date
    text medical_history
    timestamp created_at
    timestamp updated_at
  }
  BLOOD_INVENTORY {
    int id PK
    int blood_type_id FK
    int quantity_ml
    date expiration_date
    int hospital_id FK
    timestamp updated_at
  }
  DONOR_TRANSACTIONS {
    int id PK
    int donor_id FK
    datetime donation_date
    varchar blood_bag_number
    int volume_ml
    varchar location
    text notes
  }
  RECIPIENTS ||--o{ RECIPIENT_TRANSACTIONS : receives
  RECIPIENTS {
    int id PK
    int blood_type_id FK
    varchar name
    varchar contact_number
  }
  RECIPIENT_TRANSACTIONS {
    int id PK
    int recipient_id FK
    varchar blood_bag_number
    datetime transfusion_date
    varchar reason
    varchar hospital
    varchar doctor_in_charge
  }
  HOSPITALS {
    int id PK
    varchar name
    varchar phone
    varchar address
  }
  DONATION_CARDS {
    int id PK
    int donor_id FK
    date issue_date
    date expiry_date
    int points_earned
  }
  ACTIVITY_LOGS {
    int id PK
    int user_id FK
    varchar activity_type
    text description
    varchar ip_address
    timestamp created_at
  }
```

## Logical/Physical Design
- 3NF tables with PK/FK constraints, unique email constraints.
- Indexes on FKs and `blood_inventory(blood_type_id, expiration_date)` for faster lookups.
- Transactions used in donation processing to keep inventory consistent.

## Folders
- config/ – DB config
- lib/ – DB and auth helpers
- public/ – Web root
- public/partials – Layout
- sql/ – Schema
- docs/ – Additional docs

## Roadmap
- Appointments module
- Reports & charts
- Recipient request workflow
- Email/SMS reminders
