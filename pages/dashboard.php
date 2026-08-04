<?php
/**
 * Dashboard - requires login, but performs NO role check.
 * This is intentional: it's the "normal user" landing page that sits
 * next to the unprotected admin.php (see Vulnerability 5: Broken Access
 * Control). A logged-in user of ANY role can view this page, and more
 * importantly, nothing here stops them from also just navigating
 * straight to index.php?page=admin.
 */
if (!isset($_SESSION['username'])) {
    header('Location: index.php?page=login');
    exit;
}
?>
<h2>Dashboard</h2>
<p class="text-muted">Logged in as <strong><?php echo $_SESSION['username']; ?></strong> (role: <?php echo $_SESSION['role']; ?>)</p>

<div class="alert alert-warning">
    <strong>Broken Access Control lab hint:</strong> Notice there is a link to
    <em>Admin Panel</em> in the navbar for every logged-in user, regardless of role.
    Try visiting <code>index.php?page=admin</code> directly as <code>alice</code> or <code>bob</code>.
</div>

<div class="row g-3 mt-2">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Your Profile</h5>
                <p>View and edit your profile information.</p>
                <a href="index.php?page=profile" class="btn btn-outline-danger btn-sm">Go to Profile</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Community Comments</h5>
                <p>Read and post comments (Stored XSS lab).</p>
                <a href="index.php?page=comments" class="btn btn-outline-danger btn-sm">Go to Comments</a>
            </div>
        </div>
    </div>
</div>
