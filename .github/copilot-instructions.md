# AI Coding Assistant Instructions

## Project Overview

This is a PHP/MySQL web application for managing students, courses, batches, enrollments, and products. It uses a modular CRUD architecture with separate files for each entity and action.

## Architecture

- **Backend**: PHP with MySQL database
- **Frontend**: HTML with Tailwind CSS + Preline components
- **Structure**: Each entity has dedicated CRUD files (e.g., `student_create.php`, `student_store.php`, `student_list.php`, etc.)
- **Database**: Single `php_shop` database with tables for students, courses, batches, enrollments, products, nationality, gender
- **Connection**: `conn.php` provides mysqli connection

## Key Patterns & Conventions

### File Naming & Structure

- Entity actions: `{entity}_{action}.php` (create, store, list, edit, update, delete)
- Main files: `index.php` (products), `sidebar.php` (navigation)
- Assets: `src/input.css`, `src/style.css` (Tailwind output)
- Scripts: `run.sh` (Tailwind watch), `server.sh` (PHP dev server), `copy.sh` (template copying)

### Database Operations

- Use `require_once "conn.php"` for database connection
- Execute queries with `mysqli_query($conn, $sql)`
- Fetch results with `mysqli_fetch_assoc($query)`
- Redirect after operations: `header("Location: {entity}_list.php")`
- **Security Note**: Avoid SQL injection - current code uses string concatenation; prefer prepared statements for new code

### UI/UX Patterns

- Include `sidebar.php` for navigation
- Use Tailwind utility classes extensively
- Include Preline JS: `<script src="./node_modules/preline/dist/preline.js"></script>`
- Tables with hover effects, pagination, search, and sorting
- Confirm deletions with `onclick="return confirm('message')"`
- Date formatting: `date("d M Y", strtotime($field))` and `date("h: m A", strtotime($field))`

### CRUD Implementation

- **Create**: `{entity}_create.php` (form) → `{entity}_store.php` (insert)
- **Read**: `{entity}_list.php` (table with pagination/search/sort)
- **Update**: `{entity}_edit.php` (pre-filled form) → `{entity}_update.php` (update)
- **Delete**: `{entity}_delete.php` (delete query + redirect)

### Common Features

- **Pagination**: Calculate `$offset = ($currentPage - 1) * $recordPerPage`
- **Search**: Add `WHERE field LIKE '%$search%'` to SQL
- **Sorting**: Add `ORDER BY $sortBy $order` with asc/desc links
- **Joins**: Use LEFT JOIN for related data (e.g., nationality, gender)

## Development Workflow

1. Start PHP server: `./server.sh` (runs `php -S localhost:9900`)
2. Start Tailwind watch: `./run.sh` (compiles CSS)
3. Database: Ensure MySQL running with `php_shop` database, user `han`/`hanwaihtun`
4. Edit PHP files directly - no build step required
5. Test in browser at `localhost:9900`

## Code Examples

### Database Query Pattern

```php
require_once "conn.php";
$sql = "SELECT * FROM students LEFT JOIN nationality ON nationality.id=students.nationality_id";
$query = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($query)) {
    // process row
}
```

### Form Handling

```php
$name = $_POST["name"];
// ... other fields
$sql = "INSERT INTO table (field) VALUES ('$value')";
$query = mysqli_query($conn, $sql);
if ($query) {
    header("Location: table_list.php");
}
```

### Table with Actions

```php
<td>
    <a href="edit.php?row_id=<?= $row['id'] ?>">Edit</a>
    <a onclick="return confirm('Delete?')" href="delete.php?row_id=<?= $row['id'] ?>">Delete</a>
</td>
```

## Important Notes

- Batches are referred to as "baths" in some file names (likely a naming inconsistency)
- Products module uses different structure (PDO commented out)
- All entities follow similar patterns - copy from existing files when creating new features
- Use absolute paths for includes if needed, but relative works from root
