<?php
/**
 * VULNERABILITY 5: Broken Access Control
 * -----------------------------------------------------------------------
 * This page only checks that a user is LOGGED IN - it never checks that
 * $_SESSION['role'] === 'admin'. Any authenticated user (alice, bob, or
 * a self-registered account) can browse directly to
 * index.php?page=admin and view/manage data meant for admins only.
 *
 * SECURE VERSION (see README.md "How to Fix"):
 *   if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
 *       http_response_code(403);
 *       exit('Forbidden');
 *   }
 * -----------------------------------------------------------------------
 */
if (!isset($_SESSION['username'])) {
    // Only checks login state - NOT role. This is the vulnerability.
    header('Location: index.php?page=login');
    exit;
}

$users = mysqli_query($conn, "SELECT id, username, role, created_at FROM users");
?>
<h2>Admin Panel</h2>

<div class="alert alert-danger">
    <strong>Broken Access Control lab:</strong> This page never verifies
    <code>$_SESSION['role'] === 'admin'</code>. If you are logged in as
    <code>alice</code> or <code>bob</code> and can still see this page and
    the user table below, you have successfully identified the vulnerability.
</div>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Username</th><th>Role</th><th>Joined</th></tr>
    </thead>
    <tbody>
    <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['username']; ?></td>
            <td><?php echo $u['role']; ?></td>
            <td><?php echo $u['created_at']; ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
