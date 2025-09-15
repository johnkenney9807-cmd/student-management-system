<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <a class="navbar-brand" href="/index.php">
    <img src="/assets/favicon.ico" width="30" height="30" class="d-inline-block align-top mr-2" alt="">
    Student System
  </a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav ml-auto">
      <?php if(isset($_SESSION['role'])): ?>
        <li class="nav-item"><a href="/logout.php" class="nav-link">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a href="/login.php" class="nav-link">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>