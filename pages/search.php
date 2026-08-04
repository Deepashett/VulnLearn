<?php
/**
 * Bonus vulnerability: Reflected XSS + SQL Injection in a "search users"
 * feature. Not one of the 5 core labs, but included to give students
 * extra practice distinguishing reflected vs stored XSS.
 */
if (!isset($_SESSION['username'])) {
    header('Location: index.php?page=login');
    exit;
}

$query = $_GET['q'] ?? '';
$results = [];

if ($query !== '') {
    // VULNERABLE: raw concatenation again
    $sql = "SELECT username, role FROM users WHERE username LIKE '%$query%'";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $results[] = $row;
        }
    }
}
?>
<h2>Search Users</h2>
<form method="GET" action="index.php" class="row g-2 mb-3">
    <input type="hidden" name="page" value="search">
    <div class="col-auto">
        <input type="text" name="q" class="form-control" placeholder="Search username..." value="<?php echo $_GET['q'] ?? ''; ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-danger">Search</button>
    </div>
</form>

<?php if ($query !== ''): ?>
    <!-- VULNERABLE: reflected XSS - user input echoed back with no encoding -->
    <p>Results for: <?php echo $query; ?></p>
<?php endif; ?>

<ul class="list-group">
<?php foreach ($results as $r): ?>
    <li class="list-group-item"><?php echo $r['username']; ?> - <?php echo $r['role']; ?></li>
<?php endforeach; ?>
</ul>
