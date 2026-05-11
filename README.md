# Personal Notes REST API

> **Activity 14** — REST API for CRUD operations on personal notes.

## Stack
- PHP 8.1+ (no framework)
- MySQL 8 / MariaDB
- Apache with `mod_rewrite` (XAMPP / WAMP / MAMP / Laragon)

## Setup

```bash
# 1. Clone the repo and place it inside htdocs (XAMPP) or www (WAMP/MAMP)
# 2. Import the schema
mysql -u root -p < db/schema.sql

# 3. (Optional) set env vars or edit Database.php defaults
export DB_HOST=localhost
export DB_NAME=notes_api
export DB_USER=root
export DB_PASS=

# 4. Point Apache root to /api — or visit:
http://localhost/notes-api/api/notes
```

## Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/notes` | List all notes (supports `?classification=`, `?author_id=`, `?search=`) |
| GET | `/notes/{id}` | Get a single note |
| POST | `/notes` | Create a note |
| PUT | `/notes/{id}` | Full update of a note |
| PATCH | `/notes/{id}` | Partial update of a note |
| DELETE | `/notes/{id}` | Delete a note |
| GET | `/authors` | List authors |
| POST | `/authors` | Create author |
| GET | `/classifications` | List classifications |

## Request Body (POST / PUT / PATCH notes)

```json
{
  "title": "My Note Title",
  "body": "Body content of the note.",
  "author_id": 1,
  "classification_id": 2
}
```

## ER Diagram

See `docs/ER_Diagram.png` or the report document.

## Author

Activity 14 — Web Services class.
