<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function navActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>
<header class="sps-header">
  <nav class="navbar navbar-expand-lg sps-navbar">
    <div class="container-fluid px-4 px-lg-5">

      <a class="navbar-brand sps-brand" href="index.php">
        <span class="sps-logo-box"><i class="bi bi-p-square-fill"></i></span>
        <span class="sps-brand-text">
          <span class="sps-brand-title">Smart Parking System</span>
          <span class="sps-brand-sub">Automated Car Parking Management</span>
        </span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#spsNav" aria-controls="spsNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="spsNav">
        <ul class="navbar-nav mx-auto sps-nav-links">
          <li class="nav-item"><a class="nav-link <?php echo navActive('index.php', $currentPage); ?>" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link <?php echo navActive('about.php', $currentPage); ?>" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link <?php echo navActive('dashboard.php', $currentPage); ?>" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?php echo navActive('about.php', $currentPage); ?>" href="about.php#team">Team</a></li>
          <li class="nav-item"><a class="nav-link <?php echo navActive('contact.php', $currentPage); ?>" href="contact.php">Contact</a></li>
        </ul>

        <a href="dashboard.php" class="btn sps-btn-nav d-none d-lg-inline-flex">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
      </div>
    </div>
  </nav>
</header>