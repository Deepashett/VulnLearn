<?php
/**
 * VulnLearn - Main Router
 * -----------------------------------------------------------------------
 * VULNERABILITY 3: Local File Inclusion (LFI)
 *
 * The "page" GET parameter is concatenated directly into an include()
 * path with NO whitelist and NO sanitization. This is intentional.
 *
 * Try things like:
 *   index.php?page=login                       (normal navigation)
 *   index.php?page=../config/db                 (path traversal -> discloses DB creds)
 *   index.php?page=../uploads/shell_name_no_ext  (chaining with Vuln #4, if a .php-like
 *                                                 file was uploaded and renamed manually)
 *
 * SECURE VERSION (see README.md "How to Fix"):
 *   $allowed = ['home','login','register','dashboard','profile','search',
 *               'upload','comments','admin','learn'];
 *   if (!in_array($page, $allowed, true)) { $page = 'home'; }
 *   include __DIR__ . "/pages/{$page}.php";
 * -----------------------------------------------------------------------
 */

require_once __DIR__ . '/config/db.php';

$page = $_GET['page'] ?? 'home';

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=home');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VulnLearn - Web Security Training Lab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/assets/navbar.php'; ?>

<div class="container my-4">
<?php
// ---------------------------------------------------------------
// INTENTIONALLY VULNERABLE INCLUDE (Local File Inclusion)
// Mirrors: include($_GET['page'].".php");
// The "pages/" prefix keeps normal links working, but attacker-
// controlled "../" sequences still escape the directory - this is
// the classic LFI pattern used in real-world CVEs.
// ---------------------------------------------------------------
$target = __DIR__ . '/pages/' . $page . '.php';
include $target; // VULNERABLE LINE - no whitelist, no basename(), no realpath check
?>
</div>

<footer class="bg-dark text-light text-center py-3 mt-5">
    <small>VulnLearn &copy; 2026 &mdash; Intentionally Vulnerable Lab for Educational Use Only</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
