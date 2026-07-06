<?php
$pageTitle = 'About Us';
include 'includes/header.php';
include 'includes/navbar.php';

$teamMembers = [
  ['name' => 'A. Perera',  'role' => 'Project Lead',        'icon' => 'bi-person-badge-fill'],
  ['name' => 'B. Silva',   'role' => 'Backend Developer',   'icon' => 'bi-code-slash'],
  ['name' => 'C. Fernando','role' => 'Hardware & Sensors',  'icon' => 'bi-cpu-fill'],
  ['name' => 'D. Gunawardena','role' => 'UI/UX Designer',   'icon' => 'bi-palette-fill'],
];
?>

<!-- ============================== ABOUT HERO ============================== -->
<section class="sps-about-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7 reveal">
        <span class="sps-eyebrow"><i class="bi bi-info-circle-fill"></i> About the project</span>
        <h1>Building the future of <span class="accent">Smart Parking</span></h1>
        <p class="lead-text mb-0">
          Smart Parking System is an IoT-based automated car parking management solution,
          developed to remove the guesswork from finding a parking spot — using real-time
          sensors, automatic gate control, and live occupancy tracking.
        </p>
      </div>
      <div class="col-lg-5 reveal">
        <div class="sps-about-stats">
          <div class="sps-about-stat">
            <div class="value">20</div>
            <div class="label">Managed Slots</div>
          </div>
          <div class="sps-about-stat">
            <div class="value">24/7</div>
            <div class="label">Live Monitoring</div>
          </div>
          <div class="sps-about-stat">
            <div class="value">100%</div>
            <div class="label">Automated Entry</div>
          </div>
          <div class="sps-about-stat">
            <div class="value">IT1040</div>
            <div class="label">SLIIT Project</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================== MISSION / VISION ============================== -->
<section class="sps-section">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-4">
      <div class="col-lg-6 reveal">
        <div class="sps-mv-card">
          <span class="sps-feature-icon" style="background:var(--blue-100); color:var(--blue-600);">
            <i class="bi bi-bullseye"></i>
          </span>
          <h3>Our Mission</h3>
          <p>
            To eliminate the frustration of searching for parking by giving drivers real-time
            visibility into slot availability, while giving parking operators an automated,
            data-driven way to manage entry, exit, and capacity.
          </p>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="sps-mv-card">
          <span class="sps-feature-icon" style="background:var(--purple-100); color:var(--purple-500);">
            <i class="bi bi-eye-fill"></i>
          </span>
          <h3>Our Vision</h3>
          <p>
            A future where every car park in every smart city runs on connected sensors and
            software — reducing traffic congestion, saving fuel, and making urban parking
            effortless for everyone.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================== HOW THE SYSTEM WORKS ============================== -->
<section class="sps-section">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-section-head reveal">
      <span class="sps-eyebrow"><i class="bi bi-diagram-3-fill"></i> The technology</span>
      <h2>What Powers Smart Parking System</h2>
      <p>A simple stack of sensors, logic, and dashboards working together in real-time.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-feature-card">
          <span class="sps-feature-icon" style="background:var(--blue-100); color:var(--blue-600);">
            <i class="bi bi-broadcast"></i>
          </span>
          <h5>IoT Sensors</h5>
          <p>Ultrasonic/IR sensors detect vehicle presence at every individual slot.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-feature-card">
          <span class="sps-feature-icon" style="background:var(--green-100); color:var(--green-500);">
            <i class="bi bi-signpost-split"></i>
          </span>
          <h5>Automated Gates</h5>
          <p>Entry and exit barriers open automatically once a vehicle is verified.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-feature-card">
          <span class="sps-feature-icon" style="background:var(--purple-100); color:var(--purple-500);">
            <i class="bi bi-database-fill-gear"></i>
          </span>
          <h5>Central Database</h5>
          <p>Every entry, exit, and slot state is logged for real-time and historical reporting.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-feature-card">
          <span class="sps-feature-icon" style="background:var(--orange-100); color:var(--orange-500);">
            <i class="bi bi-display"></i>
          </span>
          <h5>Live Dashboard</h5>
          <p>Admins and drivers see live slot availability from any device, anytime.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================== TEAM ============================== -->
<section class="sps-section" id="team">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-section-head reveal">
      <span class="sps-eyebrow"><i class="bi bi-people-fill"></i> The people behind it</span>
      <h2>Meet the Team</h2>
      <p>Group WE04 — SLIIT, IT1040 Project.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($teamMembers as $member): ?>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="sps-team-card">
            <div class="sps-team-avatar"><i class="bi <?php echo $member['icon']; ?>"></i></div>
            <h5><?php echo $member['name']; ?></h5>
            <p><?php echo $member['role']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================== CTA ============================== -->
<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-about-cta reveal">
      <div>
        <h3 class="mb-2">Ready to see it in action?</h3>
        <p class="mb-0">Check live slot availability or explore the full parking dashboard.</p>
      </div>
      <div class="d-flex gap-3 flex-wrap">
        <a href="dashboard.php" class="btn-sps-primary">
          <i class="bi bi-speedometer2"></i> Go to Dashboard
        </a>
        <a href="contact.php" class="btn-sps-secondary">
          <span class="play-circle"><i class="bi bi-envelope-fill"></i></span> Contact Us
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>