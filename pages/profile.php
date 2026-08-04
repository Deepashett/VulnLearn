<?php
if (!isset($_SESSION['username'])) {
    header('Location: index.php?page=login');
    exit;
}

// Also vulnerable to SQLi via the "id" GET parameter if a student
// modifies the URL - reinforces that the same bad pattern (raw
// concatenation) appears in multiple places in this app.
$id = $_GET['id'] ?? $_SESSION['user_id'];
$sql = "SELECT id, username, role, created_at FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$profile = $result ? mysqli_fetch_assoc($result) : null;
?>
<h2>Profile</h2>

<?php if ($profile): ?>
<div class="card w-50">
    <div class="card-body">
        <p><strong>ID:</strong> <?php echo $profile['id']; ?></p>
        <p><strong>Username:</strong> <?php echo $profile['username']; ?></p>
        <p><strong>Role:</strong> <?php echo $profile['role']; ?></p>
        <p><strong>Joined:</strong> <?php echo $profile['created_at']; ?></p>
    </div>
</div>
<p class="small text-muted mt-2">
    Lab hint: this page reads an <code>id</code> from the URL
    (<code>index.php?page=profile&id=1</code>) and inserts it directly into
    a SQL query - try classic UNION-based or boolean-based SQLi here too.
</p>
<?php else: ?>
<div class="alert alert-danger">No profile found. <?php echo mysqli_error($conn); ?></div>
<?php endif; ?>
