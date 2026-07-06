<?php
require_once 'includes/db.php';
$pageTitle = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';

$totalSlots    = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots")->fetchColumn();
$available     = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots WHERE slot_status = 'available'")->fetchColumn();
$occupied      = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots WHERE slot_status = 'occupied'")->fetchColumn();
$todaysEntries = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE()")->fetchColumn();
?>

<!-- ============================== HERO ============================== -->
<section class="sps-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row align-items-center gy-5">

      <div class="col-lg-6">
        <span class="sps-eyebrow"><span class="pulse-dot"></span> Live monitoring active</span>

        <h1>
          Smart Parking,
          <span class="accent">Smart Cities</span>
        </h1>

        <p class="lead-text">
          An automated car parking management system using IoT and sensor technology
          to provide real-time parking availability and a seamless parking experience.
        </p>

        <div class="sps-hero-ctas">
          <a href="booking.php" class="btn-sps-primary">
            <i class="bi bi-calendar-check-fill"></i> Book a Slot
          </a>
          <a href="dashboard.php" class="btn-sps-secondary">
            <span class="play-circle"><i class="bi bi-speedometer2"></i></span> Go to Dashboard
          </a>
        </div>
      </div>

      <div class="col-lg-6 d-none d-lg-block">
        <div class="sps-stat-float reveal">
          <div class="sps-stat-row">
            <span class="sps-stat-icon blue"><i class="bi bi-p-square-fill"></i></span>
            <div>
              <div class="label">Total Slots</div>
              <div class="value"><?php echo $totalSlots; ?></div>
            </div>
          </div>
          <div class="sps-stat-row">
            <span class="sps-stat-icon green"><i class="bi bi-car-front-fill"></i></span>
            <div>
              <div class="label">Available</div>
              <div class="value"><?php echo $available; ?></div>
            </div>
          </div>
          <div class="sps-stat-row">
            <span class="sps-stat-icon orange"><i class="bi bi-car-front-fill"></i></span>
            <div>
              <div class="label">Occupied</div>
              <div class="value"><?php echo $occupied; ?></div>
            </div>
          </div>
          <div class="sps-stat-row">
            <span class="sps-stat-icon purple"><i class="bi bi-bar-chart-fill"></i></span>
            <div>
              <div class="label">Today's Entries</div>
              <div class="value"><?php echo $todaysEntries; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====================== FEATURES + WHY SECTION ====================== -->
<section class="sps-section" id="features">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-4">

      <div class="col-lg-8">
        <div class="row g-3 h-100">

          <div class="col-sm-6 reveal">
            <div class="sps-feature-card">
              <span class="sps-feature-icon" style="background:var(--blue-100); color:var(--blue-600);">
                <i class="bi bi-display"></i>
              </span>
              <h5>Real-time Monitoring</h5>
              <p>Monitor parking spaces in real-time.</p>
            </div>
          </div>

          <div class="col-sm-6 reveal">
            <div class="sps-feature-card">
              <span class="sps-feature-icon" style="background:var(--green-100); color:var(--green-500);">
                <i class="bi bi-signpost-split"></i>
              </span>
              <h5>Automated Entry/Exit</h5>
              <p>Sensor based automatic gate control.</p>
            </div>
          </div>

          <div class="col-sm-6 reveal">
            <div class="sps-feature-card">
              <span class="sps-feature-icon" style="background:var(--purple-100); color:var(--purple-500);">
                <i class="bi bi-bar-chart-line-fill"></i>
              </span>
              <h5>Smart Analytics</h5>
              <p>Data insights and report generation.</p>
            </div>
          </div>

          <div class="col-sm-6 reveal">
            <div class="sps-feature-card">
              <span class="sps-feature-icon" style="background:var(--orange-100); color:var(--orange-500);">
                <i class="bi bi-shield-check"></i>
              </span>
              <h5>Secure &amp; Reliable</h5>
              <p>Safe, efficient and user friendly system.</p>
            </div>
          </div>

          <div class="col-12">
            <div class="sps-stats-strip">
              <div class="row gy-3">
                <div class="col-6 col-md-3">
                  <div class="sps-strip-item">
                    <span class="sps-strip-icon blue"><i class="bi bi-p-square-fill"></i></span>
                    <div>
                      <div class="sps-strip-value" data-count="<?php echo $totalSlots; ?>">0</div>
                      <div class="sps-strip-label">Total Slots</div>
                    </div>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="sps-strip-item">
                    <span class="sps-strip-icon green"><i class="bi bi-car-front-fill"></i></span>
                    <div>
                      <div class="sps-strip-value" data-count="<?php echo $available; ?>">0</div>
                      <div class="sps-strip-label">Available</div>
                    </div>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="sps-strip-item">
                    <span class="sps-strip-icon orange"><i class="bi bi-car-front-fill"></i></span>
                    <div>
                      <div class="sps-strip-value" data-count="<?php echo $occupied; ?>">0</div>
                      <div class="sps-strip-label">Occupied</div>
                    </div>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="sps-strip-item">
                    <span class="sps-strip-icon purple"><i class="bi bi-bar-chart-fill"></i></span>
                    <div>
                      <div class="sps-strip-value" data-count="<?php echo $todaysEntries; ?>">0</div>
                      <div class="sps-strip-label">Today's Entries</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-lg-4 reveal">
        <div class="sps-why-card h-100">
          <h3>Why Smart Parking?</h3>
          <div class="sps-why-underline"></div>
          <ul class="sps-why-list">
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Reduce traffic congestion</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Save time and fuel</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Efficient space utilization</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Eco-friendly solution</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================ HOW IT WORKS ============================ -->
<section class="sps-section" id="how-it-works">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-section-head reveal">
      <span class="sps-eyebrow"><i class="bi bi-stars"></i> Simple by design</span>
      <h2>How It Works</h2>
      <p>From arrival to exit, every step is sensor-driven and tracked automatically.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-step-card">
          <span class="sps-step-num">01</span>
          <span class="sps-step-icon"><i class="bi bi-search"></i></span>
          <h5>Check Availability</h5>
          <p class="mb-0 small text-muted">View live open slots before you even leave home.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-step-card">
          <span class="sps-step-num">02</span>
          <span class="sps-step-icon"><i class="bi bi-calendar-check"></i></span>
          <h5>Book a Slot</h5>
          <p class="mb-0 small text-muted">Reserve your spot in seconds through the booking page.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-step-card">
          <span class="sps-step-num">03</span>
          <span class="sps-step-icon"><i class="bi bi-signpost-split-fill"></i></span>
          <h5>Automatic Entry</h5>
          <p class="mb-0 small text-muted">Sensors detect your arrival and lift the barrier automatically.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal">
        <div class="sps-step-card">
          <span class="sps-step-num">04</span>
          <span class="sps-step-icon"><i class="bi bi-graph-up-arrow"></i></span>
          <h5>Track &amp; Report</h5>
          <p class="mb-0 small text-muted">Every entry and exit rolls up into daily usage reports.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>