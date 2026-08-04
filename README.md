# VulnLearn

A deliberately vulnerable PHP + MySQL web application for **local, educational
penetration-testing practice** (XAMPP / Apache / PHP 8.x / MySQL / Bootstrap 5).

> ⚠️ **This application is intentionally insecure.** Run it ONLY on `localhost`
> inside an isolated lab environment. Never deploy it to a public server, a
> shared network, or the internet. Do not reuse any code from this project in
> a real application.

---

## 1. Installation

1. Copy the `VulnLearn/` folder into your XAMPP `htdocs` directory
   (e.g. `C:\xampp\htdocs\VulnLearn` or `/Applications/XAMPP/htdocs/VulnLearn`).
2. Start **Apache** from the XAMPP Control Panel.
3. Start **MySQL** from the XAMPP Control Panel.
4. Import the database:
   - Open `phpMyAdmin` (`http://localhost/phpmyadmin`)
   - Create/select a connection and import `database/vulnlearn.sql`
   - (This creates the `vulnlearn` database, `users` and `comments` tables,
     and sample data.)
5. Make sure the `uploads/` folder is writable by the web server.
6. Visit **`http://localhost/VulnLearn`**

### Sample accounts

| Username | Password  | Role  |
|----------|-----------|-------|
| admin    | admin123  | admin |
| alice    | password  | user  |
| bob      | password  | user  |

---

## 2. Project Structure

```
VulnLearn/
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   ├── images/
│   └── navbar.php
├── config/
│   └── db.php
├── pages/
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── profile.php
│   ├── search.php
│   ├── upload.php
│   ├── comments.php
│   ├── admin.php
│   └── learn.php
├── database/
│   └── vulnlearn.sql
├── uploads/
├── index.php
└── README.md
```

---

## 3. Learning Objectives

This lab covers five core web application vulnerability classes. Each is
explained below with *why it exists*, *an example attack*, and *how to fix
it*. The same explanations are also available in-app on the **Learning
Guide** page (`index.php?page=learn`).

### 3.1 SQL Injection — `pages/login.php`

**Why it exists:** The login query is built with direct string
concatenation instead of a prepared statement:

```php
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
```

**Example attack:** Entering `' OR '1'='1' -- ` as the username (password
can be anything) makes the WHERE clause always evaluate to true, logging
the attacker in as the first matching user without knowing a real password.

**How to fix:**
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
```
Also: hash passwords with `password_hash()`/`password_verify()` instead of
storing them in plaintext, and use a least-privilege database account.

### 3.2 Stored Cross-Site Scripting (XSS) — `pages/comments.php`

**Why it exists:** Comments are saved as-is and echoed back with no output
encoding:

```php
echo $row['comment'];
```

**Example attack:** Submitting a comment containing
`<script>alert(document.cookie)</script>` causes that script to execute in
the browser of every user who later views the comments page — potentially
allowing session hijacking.

**How to fix:**
```php
echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
```
Add a `Content-Security-Policy` header as defense in depth, and consider an
HTML sanitizer library if some formatting must be preserved.

### 3.3 Local File Inclusion (LFI) — `index.php`

**Why it exists:** The page router builds an include path directly from
user input with no whitelist:

```php
include $target; // built from $_GET['page'] with no validation
```

**Example attack:** A crafted `page` parameter using `../` sequences can
traverse outside the `pages/` directory and include unintended files,
potentially disclosing source code or configuration data.

**How to fix:**
```php
$allowed = ['home','login','register','dashboard','profile','search',
            'upload','comments','admin','learn'];
if (!in_array($page, $allowed, true)) {
    $page = 'home';
}
include __DIR__ . "/pages/{$page}.php";
```

### 3.4 Insecure File Upload — `pages/upload.php`

**Why it exists:** Uploaded files are stored under the public `uploads/`
directory using their original name, with no checks on extension, MIME
type, or file content.

**Example attack:** An attacker can upload a script file disguised as an
image and, if the server executes scripts from that directory, achieve
remote code execution by requesting the uploaded file directly.

**How to fix:**
- Whitelist allowed extensions (e.g. `.jpg`, `.png`, `.gif`)
- Verify the real file type using `finfo_file()`, not the client-supplied
  MIME type
- Re-encode images through GD/Imagick to strip any embedded payloads
- Rename uploaded files to random, non-executable names
- Store uploads outside the web root, or disable script execution for the
  upload directory (e.g. via server configuration)

### 3.5 Broken Access Control — `pages/admin.php` / `pages/dashboard.php`

**Why it exists:** `admin.php` only checks that a session exists, not that
the session's role is `admin`:

```php
if (!isset($_SESSION['username'])) { ... } // role is never checked
```

**Example attack:** Any authenticated user (e.g. `alice`, a regular
`user`-role account) can navigate directly to `index.php?page=admin` and
view administrative data that should be restricted.

**How to fix:**
```php
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Forbidden');
}
```
Centralize authorization checks (e.g. in a shared function or middleware)
rather than relying on hiding navigation links — hiding a link is not
access control.

---

## 4. Responsible Use

- Use only in a local, isolated lab (XAMPP on your own machine, an offline
  VM, or a dedicated training network).
- Do not expose this application to the internet or any shared network.
- Do not use techniques practiced here against systems you do not own or
  do not have explicit written authorization to test.
- This project contains no malware, no reverse shells, no persistence
  mechanisms, and no code-execution payloads — it is limited to
  demonstrating the *vulnerable patterns themselves* so students can
  practice identifying and exploiting them safely, then apply the fixes
  described above.
