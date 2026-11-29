# Architecture

## Stack and reasons
- **PHP:** fits the assignment's server-side upload, validation, authentication and database workflows; easy to run in XAMPP.
- **MySQL:** stores visitor records, photo metadata, admin accounts and consent records.
- **HTML/CSS:** provides the visitor form, admin dashboard and display layout.
- **JavaScript:** changes the active slide at a fixed interval in the browser.
- **PDO:** database access with prepared statements.

## High-level architecture

```mermaid
flowchart TD
    V[Visitor browser] -->|Name, email, photos, consent| PHP[PHP upload handler]
    PHP -->|Validate and store files| FS[(uploads folder)]
    PHP -->|Visitor, photo, consent metadata| DB[(MySQL database)]
    A[Admin browser] -->|Login and moderation| ADM[PHP admin module]
    ADM --> DB
    TV[TV / computer browser] -->|Request slideshow| DISP[PHP display page]
    DISP -->|Approved + enabled + consented photos| DB
    DISP -->|Image paths| FS
```

## Data model

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    VISITORS ||--o{ CONSENT_RECORDS : gives
    PHOTOS ||--o{ CONSENT_RECORDS : covered_by
    ADMINS o|--o{ PHOTOS : reviews

    VISITORS {
        int visitor_id PK
        varchar name
        varchar email UK
        timestamp created_at
        timestamp last_visit
    }
    PHOTOS {
        int photo_id PK
        int visitor_id FK
        varchar file_name
        varchar file_path
        varchar file_type
        bigint file_size
        enum approval_status
        boolean display_status
        int reviewed_by FK
        timestamp uploaded_at
        timestamp reviewed_at
    }
    ADMINS {
        int admin_id PK
        varchar username UK
        varchar email UK
        varchar password_hash
    }
    CONSENT_RECORDS {
        int consent_id PK
        int visitor_id FK
        int photo_id FK
        boolean consent_given
        varchar consent_text_version
        timestamp consent_date
        timestamp withdrawn_at
    }
```

## Upload workflow
1. Browser submits visitor information, selected files and consent over POST.
2. PHP verifies CSRF token, required fields, email, file count, size, MIME type and image metadata.
3. PHP finds or creates the visitor using the unique email.
4. Files receive random server-generated names and are moved to `uploads/`.
5. Photo metadata and consent rows are inserted in a database transaction.
6. Photos remain pending until reviewed.

## Slideshow workflow
1. Browser opens `display.php`.
2. PHP queries only approved, enabled photos with active consent.
3. JavaScript rotates through the returned slides every five seconds.
4. Refresh the display page to load newly approved photos.

## Concurrency and file storage
Each request uses unique random filenames. Database inserts are grouped in a transaction. If a database operation fails, the current request removes files it already moved. For a production system, use private object storage, malware scanning, request throttling and a background job for image processing.
