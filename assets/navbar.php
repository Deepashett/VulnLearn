<?php
// Shared Bootstrap navbar. Included by pages via ?page=... router in index.php
$loggedIn = isset($_SESSION['username']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php?page=home">
      <span class="text-danger">Vuln</span>Learn
      <span class="badge bg-danger ms-1" style="font-size:0.55rem;">LAB - INTENTIONALLY INSECURE</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php?page=home">Home</a></li>
        <?php if ($loggedIn): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=profile">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=comments">Comments</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=upload">Upload</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=search">Search</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="index.php?page=admin">Admin Panel</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="index.php?page=learn">Learning Guide</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if ($loggedIn): ?>
          <li class="nav-item"><span class="nav-link text-light">Signed in as <strong><?php echo $_SESSION['username']; ?></strong> (<?php echo $_SESSION['role'] ?? 'user'; ?>)</span></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=logout">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php?page=login">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=register">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
