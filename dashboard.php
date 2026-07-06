<?php
require 'includes/auth-check.php';
$pageTitle = 'Dashboard';
include 'includes/header.php';

require_once 'includes/db.php';

$totalSlots    = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots")->fetchColumn();
$available     = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots WHERE slot_status = 'Available'")->fetchColumn();
$occupied      = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots WHERE slot_status IN ('Occupied', 'Reserved')")->fetchColumn();
$todaysEntries = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE()")->fetchColumn();
$occupancyRate = $totalSlots > 0 ? round($occupied / $totalSlots * 100) : 0;

$slots = [];
$slotRows = $pdo->query("SELECT slot_number, slot_status FROM parking_slots ORDER BY slot_id ASC")->fetchAll(PDO::FETCH_ASSOC);
foreach ($slotRows as $r) {
    $status = strtolower(trim($r['slot_status']));
    $slots[$r['slot_number']] = $status !== '' ? $status : 'occupied'; // fallback so it's visible, not invisible
}

$activity = [];
$actRows = $pdo->query("SELECT vehicle_number, booking_time, status FROM bookings ORDER BY created_at DESC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
foreach ($actRows as $r) {
    $type = (strtolower($r['status']) === 'completed') ? 'out' : 'in';
    $activity[] = [
        'type'  => $type,
        'text'  => $type === 'in' ? 'Vehicle Entered' : 'Vehicle Exited',
        'plate' => $r['vehicle_number'],
        'time'  => date('h:i:s A', strtotime($r['booking_time'])),
    ];
}

$chartData = array_fill(0, 24, 0);
$hourRows = $pdo->query("SELECT HOUR(booking_time) AS hr, COUNT(*) AS cnt FROM bookings WHERE booking_date = CURDATE() GROUP BY HOUR(booking_time)")->fetchAll(PDO::FETCH_ASSOC);
foreach ($hourRows as $r) {
    $chartData[(int) $r['hr']] = (int) $r['cnt'];
}
?>

<div class="sps-dash-wrap">

  <!-- ============ TOP BAR ============ -->
  <header class="sps-dash-topbar">
    <a href="index.php" class="sps-dash-brand">
      <span class="sps-logo-box"><i class="bi bi-p-square-fill"></i></span>
      <span class="sps-brand-text">
        <span class="sps-brand-title">Smart Parking System</span>
        <span class="sps-brand-sub">Automated Car Parking Management</span>
      </span>
    </a>

    <nav class="sps-dash-tabs">
      <a href="dashboard.php" class="active">Dashboard</a>
      <a href="availability.php">Live View</a>
      <a href="booking.php">Entry/Exit</a>
      <a href="reports.php#history">History</a>
      <a href="reports.php">Reports</a>
      <a href="about.php">About Us</a>
    </nav>

    <div class="sps-dash-clock">
      <div class="sps-dash-date" id="dashDate">--</div>
      <div class="sps-dash-time" id="dashTime">--</div>
    </div>
    <button class="sps-dash-theme-btn" type="button" title="Toggle theme">
      <i class="bi bi-sun-fill"></i>
    </button>
  </header>

  <div class="sps-dash-body">

    <!-- ============ SIDEBAR ============ -->
    <aside class="sps-dash-sidebar">
      <nav class="sps-dash-nav">
        <a href="dashboard.php" class="active"><i class="bi bi-house-door-fill"></i> Dashboard</a>
        <a href="availability.php"><i class="bi bi-p-square-fill"></i> Live Parking</a>
        <a href="booking.php"><i class="bi bi-car-front-fill"></i> Entry / Exit</a>
        <a href="reports.php#history"><i class="bi bi-clock-history"></i> History</a>
        <a href="reports.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
        <a href="system-status.php"><i class="bi bi-gear-fill"></i> System Status</a>
        <a href="about.php"><i class="bi bi-person-circle"></i> About Us</a>
      </nav>

      <div class="sps-dash-status-box">
        <div class="label">System Status</div>
        <div class="status-line"><span class="dot"></span> Online</div>
        <div class="sub">All systems operational</div>
      </div>

      <a href="logout.php" class="sps-dash-logout">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </aside>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="sps-dash-main">

      <!-- Stat cards -->
      <div class="sps-dash-stats">
        <div class="sps-dcard">
          <span class="sps-dcard-icon blue"><i class="bi bi-p-square-fill"></i></span>
          <div>
            <div class="sps-dcard-label">Total Slots</div>
            <div class="sps-dcard-value"><?php echo $totalSlots; ?></div>
            <div class="sps-dcard-sub">Parking capacity</div>
          </div>
        </div>
        <div class="sps-dcard">
          <span class="sps-dcard-icon green"><i class="bi bi-car-front-fill"></i></span>
          <div>
            <div class="sps-dcard-label">Available Slots</div>
            <div class="sps-dcard-value" id="availableCount"><?php echo $available; ?></div>
            <div class="sps-dcard-sub" id="availablePercent"><?php echo $totalSlots > 0 ? round($available / $totalSlots * 100) : 0; ?>% Available</div>
          </div>
        </div>
        <div class="sps-dcard">
          <span class="sps-dcard-icon orange"><i class="bi bi-car-front-fill"></i></span>
          <div>
            <div class="sps-dcard-label">Occupied Slots</div>
            <div class="sps-dcard-value" id="occupiedCount"><?php echo $occupied; ?></div>
            <div class="sps-dcard-sub" id="occupiedPercent"><?php echo $totalSlots > 0 ? round($occupied / $totalSlots * 100) : 0; ?>% Occupied</div>
          </div>
        </div>
        <div class="sps-dcard">
          <span class="sps-dcard-icon purple"><i class="bi bi-bar-chart-fill"></i></span>
          <div>
            <div class="sps-dcard-label">Today's Vehicles</div>
            <div class="sps-dcard-value"><?php echo $todaysEntries; ?></div>
            <div class="sps-dcard-sub">Total entries</div>
          </div>
        </div>
      </div>

      <!-- Slot status + Gate status -->
      <div class="sps-dash-row">

        <div class="sps-dpanel sps-dash-slots">
          <div class="sps-dpanel-head">
            <h5>Parking Slot Status</h5>
            <div class="sps-slot-legend">
              <span><i class="dot available"></i> Available</span>
              <span><i class="dot occupied"></i> Occupied</span>
              <span><i class="dot reserved"></i> Reserved</span>
            </div>
          </div>

          <div class="sps-slot-grid">
            <?php foreach ($slots as $num => $status): ?>
              <div class="sps-slot <?php echo $status; ?>" data-slot="<?php echo htmlspecialchars($num); ?>">
                <?php echo htmlspecialchars($num); ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="sps-slot-legend bottom">
            <span><i class="dot available"></i> Available</span>
            <span><i class="dot occupied"></i> Occupied</span>
            <span><i class="dot reserved"></i> Reserved</span>
          </div>
        </div>

        <div class="sps-dash-side">
          <div class="sps-dpanel">
            <h5>Entry / Exit Gate Status</h5>
            <div class="sps-gate-row">
              <div class="sps-gate-card">
                <div class="sps-gate-title">Entrance Gate</div>
                <span class="sps-gate-pill open">Open</span>
                <div class="sps-gate-icon in"><i class="bi bi-car-front-fill"></i><i class="bi bi-arrow-up"></i></div>
                <div class="sps-gate-meta"><span class="dot green"></span> Sensor: Active</div>
                <div class="sps-gate-meta">Status: Ready</div>
              </div>
              <div class="sps-gate-card">
                <div class="sps-gate-title">Exit Gate</div>
                <span class="sps-gate-pill open">Open</span>
                <div class="sps-gate-icon out"><i class="bi bi-car-front-fill"></i><i class="bi bi-arrow-down"></i></div>
                <div class="sps-gate-meta"><span class="dot green"></span> Sensor: Active</div>
                <div class="sps-gate-meta">Status: Ready</div>
              </div>
            </div>
          </div>

          <div class="sps-dpanel">
            <h5>Live Activity</h5>
            <div class="sps-activity-list">
              <?php foreach ($activity as $a): ?>
                <div class="sps-activity-item">
                  <span class="sps-activity-icon <?php echo $a['type']; ?>">
                    <i class="bi bi-arrow-<?php echo $a['type'] === 'in' ? 'down' : 'up'; ?>"></i>
                  </span>
                  <div class="sps-activity-text">
                    <div class="title"><?php echo $a['text']; ?></div>
                    <div class="plate">License: <?php echo $a['plate']; ?></div>
                  </div>
                  <div class="sps-activity-time"><?php echo $a['time']; ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- System overview + occupancy -->
      <div class="sps-dash-row">
        <div class="sps-dpanel sps-overview">
          <div class="sps-dpanel-head">
            <h5>System Overview</h5>
            <select class="sps-dash-select">
              <option>Today</option>
              <option>This Week</option>
              <option>This Month</option>
            </select>
          </div>
          <div class="sps-chart-wrap">
            <?php
              $w = 640; $h = 220; $pad = 30;
              $max = max($chartData); $min = 0;
              $n = count($chartData);
              $points = [];
              foreach ($chartData as $i => $v) {
                $x = $pad + ($i / ($n - 1)) * ($w - $pad * 2);
                $y = $h - $pad - (($v - $min) / ($max - $min)) * ($h - $pad * 2);
                $points[] = "$x,$y";
              }
              $lineStr = implode(' ', $points);
              $areaStr = "$pad,".($h-$pad)." " . $lineStr . " " . ($w-$pad).",".($h-$pad);
            ?>
            <svg viewBox="0 0 <?php echo $w; ?> <?php echo $h; ?>" class="sps-chart-svg" preserveAspectRatio="none">
              <polygon points="<?php echo $areaStr; ?>" fill="rgba(59,107,240,0.15)"></polygon>
              <polyline points="<?php echo $lineStr; ?>" fill="none" stroke="#3B6BF0" stroke-width="2.5"></polyline>
            </svg>
            <div class="sps-chart-xaxis">
              <span>00:00</span><span>04:00</span><span>08:00</span><span>12:00</span>
              <span>16:00</span><span>20:00</span><span>24:00</span>
            </div>
          </div>
        </div>

        <div class="sps-dpanel sps-occupancy">
          <div class="sps-donut" style="--val: <?php echo $occupancyRate; ?>">
            <div class="sps-donut-hole"><?php echo $occupancyRate; ?>%</div>
          </div>
          <div class="sps-occupancy-label">Occupancy Rate</div>
        </div>
      </div>

    </main>
  </div>

  <footer class="sps-dash-footer">
    <span>© 2026 Smart Parking System | Automated Car Parking Management System</span>
    <span>Developed by Group WE04 – SLIIT | IT1040 Project</span>
  </footer>

</div>

<script src="js/dashboard.js"></script>
</body>
</html>