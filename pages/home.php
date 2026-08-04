<div class="p-5 mb-4 bg-light rounded-3 border">
    <h1 class="display-5 fw-bold">Welcome to VulnLearn</h1>
    <p class="col-md-8 fs-5">
        VulnLearn is a deliberately vulnerable PHP web application built for
        <strong>local penetration testing labs and security education</strong>.
        It contains intentionally insecure code so students can safely practice
        identifying and exploiting common web vulnerabilities.
    </p>
    <div class="alert alert-danger">
        <strong>Warning:</strong> This application is insecure by design. Never deploy
        it on a public server or a shared network. Use only on <code>localhost</code>
        inside an isolated lab (e.g., XAMPP on your own machine).
    </div>
    <a class="btn btn-danger" href="index.php?page=learn">View Learning Guide &raquo;</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body">
                <h5 class="card-title">SQL Injection</h5>
                <p class="card-text">Bypass the login form on <code>index.php?page=login</code> using classic SQLi payloads.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body">
                <h5 class="card-title">Stored XSS</h5>
                <p class="card-text">Post a malicious comment on <code>index.php?page=comments</code> and watch it fire for other visitors.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body">
                <h5 class="card-title">Local File Inclusion</h5>
                <p class="card-text">Manipulate the <code>page</code> parameter to include arbitrary files.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body">
                <h5 class="card-title">Insecure File Upload</h5>
                <p class="card-text">Upload any file type on <code>index.php?page=upload</code> - no validation performed.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-body">
                <h5 class="card-title">Broken Access Control</h5>
                <p class="card-text">Access <code>index.php?page=admin</code> as a normal user without any role check.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-secondary">
            <div class="card-body">
                <h5 class="card-title">Sample Accounts</h5>
                <p class="card-text mb-0">
                    <code>admin / admin123</code><br>
                    <code>alice / password</code><br>
                    <code>bob / password</code>
                </p>
            </div>
        </div>
    </div>
</div>
