<?php
/**
 * Registration page.
 * Also uses raw query concatenation (consistent with the SQLi lab theme),
 * and stores passwords in plaintext - both intentional for VulnLearn.
 * New accounts are always created with role='user'.
 */
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        // Intentionally vulnerable to SQLi as well, for students who want
        // to explore injection through the registration form too.
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        if ($check && mysqli_num_rows($check) > 0) {
            $error = 'Username already taken.';
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
            if (mysqli_query($conn, $sql)) {
                $success = 'Account created! You can now log in.';
            } else {
                $error = 'Registration failed: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title mb-3">Register</h3>

                <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

                <form method="POST" action="index.php?page=register">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>
