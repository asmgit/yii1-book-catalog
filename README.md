## Test task: book catalog (Yii1 + MySQL)

**Framework**: Yii 1.1 (installed via Composer in `vendor/yiisoft/yii`).  
**PHP**: 8+  
**DB**: MySQL / MariaDB, schema `yii1_books`.

### Installation

1. Install dependencies:
   ```bash
   composer install
   ```

2. Create DB:
   ```sql
   CREATE DATABASE yii1_books;
   ```

3. Configure DB access in `protected/config/main.php` and `protected/config/console.php` (`username`, `password`).

4. Run migrations:
   ```bash
   php protected/yiic.php migrate
   ```

   Tables will be created:
   - `author` – authors (full name)
   - `book` – books (title, year, description, isbn, cover_image)
   - `book_author` – many-to-many link book–author
   - `subscription` – guest subscriptions to authors (phone)
   - `user` – users (login, password, role)

   And a test user will be added:
   - login: `admin`
   - password: `admin`

5. Configure a vhost so that the project folder is the web root (`index.php` in the root).

### Main functionality

- **Guests**:
  - view list of books and book details;
  - view list of authors and author details;
  - report page `Top 10 authors` by year (`/report/top-authors?year=YYYY`);
  - subscription form on the author page (by phone number).

- **Users (login via `/site/login`)**:
  - everything that guests can do;
  - **CRUD for books** (`BookController`):
    - create/update/delete book;
    - select multiple authors (many-to-many);
    - upload cover file (stored in `uploads/` in the project root).
  - **CRUD for authors** (`AuthorController`).

### Subscriptions and SMS

- Guest subscribes on the author page (`AuthorController::actionView`); a record is created in `subscription` with phone and `author_id`.
- When a new book is created (`BookController::actionCreate`), after saving:
  - book–author links are stored in `book_author`;
  - for each book author all subscriptions are fetched;
  - component `SmsSender` (`protected/components/SmsSender.php`) sends SMS to all subscriber phones.
- SMS provider: `https://smspilot.ru/`, API key **`emulator`**, so no real SMS are sent.

### Top 10 authors report

- Controller `ReportController`, action `actionTopAuthors($year)`.
- SQL aggregation over `author`, `book_author`, `book` filtered by year (`book.year = :year`).
- Result is rendered as a single HTML page (`protected/views/report/topAuthors.php`), available to everyone.

### Access control

- Implemented via `accessControl` filters in controllers:
  - guests (`*`) have access to `index/view` and the report;
  - authenticated users (`@`) can `create/update/delete` books and authors.
- `protected/data/auth.php` defines roles `guest` and `user` for `CPhpAuthManager` (minimal config; actual checks are in controller filters).

### Tests

- Tests use a **separate database** `yii1_books_test` so they do not affect the main data.
- Create the test DB:

  ```sql
  CREATE DATABASE yii1_books_test;
  ```

- Initialize the test schema and seed data (runs initial migration and seed against the test DB):

  ```bash
  php protected/tests/setup-test-db.php
  ```

- Run PHPUnit tests (from the project root, using the config in `protected/tests/phpunit.xml`):

  ```bash
  php vendor/bin/phpunit protected/tests/unit
  ```

  This runs the unit test suite for models, controllers, the SMS component, and the report logic.
