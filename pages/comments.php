<?php
/**
 * VULNERABILITY 2: Stored Cross-Site Scripting (XSS)
 * -----------------------------------------------------------------------
 * Comments are stored verbatim in the database and rendered back to
 * every visitor with NO output encoding (no htmlspecialchars()).
 * Any HTML/JS submitted here will execute in other users' browsers.
 *
 * Example payload to try in the comment box:
 *   <script>alert('XSS by ' + document.cookie)</script>
 *   <img src=x onerror="alert('stored xss')">
 *
 * SECURE VERSION (see README.md "How to Fix"):
 *   echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
 *   // plus a Content-Security-Policy header as defense in depth
 * -----------------------------------------------------------------------
 */
if (!isset($_SESSION['username'])) {
    header('Location: index.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'] ?? '';
    $username = $_SESSION['username'];
    if (trim($comment) !== '') {
        // Parameterized insert here (INSERT itself isn't the vuln - the
        // OUTPUT below is). Kept parameterized so long comments with
        // quotes don't just break the query before students even get to
        // the XSS part.
        $stmt = mysqli_prepare($conn, "INSERT INTO comments (username, comment) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $comment);
        mysqli_stmt_execute($stmt);
    }
    header('Location: index.php?page=comments');
    exit;
}

$result = mysqli_query($conn, "SELECT username, comment, created_at FROM comments ORDER BY id DESC");
?>
<h2>Community Comments</h2>

<form method="POST" action="index.php?page=comments" class="mb-4">
    <div class="mb-3">
        <label class="form-label">Add a comment</label>
        <textarea name="comment" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-danger">Post Comment</button>
</form>

<p class="small text-muted">Lab hint: comments are rendered without <code>htmlspecialchars()</code>.</p>

<div class="list-group">
<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="list-group-item">
        <div class="d-flex justify-content-between">
            <strong><?php echo $row['username']; ?></strong>
            <small class="text-muted"><?php echo $row['created_at']; ?></small>
        </div>
        <!-- VULNERABLE: raw output, no escaping -->
        <div><?php echo $row['comment']; ?></div>
    </div>
<?php endwhile; ?>
</div>
