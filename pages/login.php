<?php
/**
 * VULNERABILITY 1: SQL Injection (Authentication Bypass)
 * -----------------------------------------------------------------------
 * User input is concatenated DIRECTLY into the SQL query string with no
 * prepared statements, no parameter binding, and no escaping.
 *
 * Example payloads to try in the "username" field (password can be blank
 * or anything):
 *   admin' -- 
 *   admin' #
 *   ' OR '1'='1
 *   ' OR '1'='1' -- 
 *   ' UNION SELECT 1,'x','x','admin' -- 
 *
 * SECURE VERSION (see README.md "How to Fix"):
 *   $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
 *   $stmt->bind_param("ss", $username, $password);
 *   $stmt->execute();
 *   // ...and NEVER store passwords in plaintext - use password_hash()/password_verify()
 * -----------------------------------------------------------------------
 */

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ---------------------------------------------------------------
    // VULNERABLE QUERY - raw string concatenation, no prepared statement
    // ---------------------------------------------------------------
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['user_id']  = $user['id'];
        header('Location: index.php?page=dashboard');
        exit;
    } else {
        $error = 'Invalid username or password.';
        if (mysqli_error($conn)) {
            // Verbose SQL error output - also intentionally insecure
            // (aids students in crafting injection payloads).
            $error .= '<br><small class="text-muted">DB error: ' . mysqli_error($conn) . '</small>';
        }
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title mb-3">Login</h3>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="index.php?page=login">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Login</button>
                </form>

                <hr>
                <p class="small text-muted mb-0">
                    Lab hint: this form builds its SQL query via string concatenation.
                    Try classic authentication-bypass payloads in the username field.
                </p>
            </div>
        </div>
    </div>
</div>
