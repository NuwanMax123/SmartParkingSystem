<?php
$pageTitle = 'Reports';
include 'includes/header.php';
include 'includes/navbar.php';

require_once 'includes/db.php';

$totalSlots    = (int) $pdo->query("SELECT COUNT(*) FROM parking_slots")->fetchColumn();
$todaysEntries = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE()")->fetchColumn();
$todaysExits   = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE() AND status = 'Completed'")->fetchColumn();

$peakRow = $pdo->query("SELECT HOUR(booking_time) AS hr, COUNT(*) AS cnt FROM bookings WHERE booking_date = CURDATE() GROUP BY HOUR(booking_time) ORDER BY cnt DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$peakHour = $peakRow ? date('g:00 A', mktime($peakRow['hr'])) . ' - ' . date('g:00 A', mktime($peakRow['hr'] + 1)) : 'No data yet';

$history = [];
$histRows = $pdo->query("
    SELECT b.vehicle_number AS plate, ps.slot_number AS slot, b.booking_time AS entry, b.status AS status
    FROM bookings b
    LEFT JOIN parking_slots ps ON ps.slot_id = b.slot_id
    ORDER BY b.created_at DESC
    LIMIT 20
")->fetchAll(PDO::FETCH_ASSOC);
foreach ($histRows as $r) {
    $history[] = [
        'plate'    => $r['plate'],
        'slot'     => str_pad($r['slot'], 2, '0', STR_PAD_LEFT),
        'entry'    => date('h:i:s A', strtotime($r['entry'])),
        'exit'     => '—',
        'duration' => '—',
        'status'   => $r['status'],
    ];
}

$weekly = ['Mon'=>0,'Tue'=>0,'Wed'=>0,'Thu'=>0,'Fri'=>0,'Sat'=>0,'Sun'=>0];
$weekRows = $pdo->query("
    SELECT DAYNAME(booking_date) AS day, COUNT(*) AS cnt
    FROM bookings
    WHERE booking_date >= CURDATE() - INTERVAL 6 DAY
    GROUP BY booking_date
")->fetchAll(PDO::FETCH_ASSOC);
foreach ($weekRows as $r) {
    $shortDay = substr($r['day'], 0, 3);
    if (isset($weekly[$shortDay])) $weekly[$shortDay] += (int) $r['cnt'];
}
$weeklyMax = max(max($weekly), 1);
?>

<!-- ============================== REPORTS HERO ============================== -->
<section class="sps-avail-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row align-items-center gy-3">
      <div class="col-lg-7 reveal">
        <span class="sps-eyebrow"><i class="bi bi-bar-chart-fill"></i> Insights</span>
        <h1 class="mb-2">Daily &amp; Weekly Reports</h1>
        <p class="lead-text mb-0">Track vehicle entries, exits, and slot usage trends over time.</p>
      </div>
      <div class="col-lg-5 reveal d-flex justify-content-lg-end">
        <select class="sps-dash-select">
          <option>Today</option>
          <option>This Week</option>
          <option>This Month</option>
        </select>
      </div>
    </div>
  </div>
</section>

<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">

    <!-- Summary cards -->
    <div class="sps-dash-stats mb-4">
      <div class="sps-dcard">
        <span class="sps-dcard-icon blue"><i class="bi bi-box-arrow-in-right"></i></span>
        <div>
          <div class="sps-dcard-label">Today's Entries</div>
          <div class="sps-dcard-value"><?php echo $todaysEntries; ?></div>
          <div class="sps-dcard-sub">Vehicles entered</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon green"><i class="bi bi-box-arrow-right"></i></span>
        <div>
          <div class="sps-dcard-label">Today's Exits</div>
          <div class="sps-dcard-value"><?php echo $todaysExits; ?></div>
          <div class="sps-dcard-sub">Vehicles exited</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon orange"><i class="bi bi-clock-fill"></i></span>
        <div>
          <div class="sps-dcard-label">Peak Hour</div>
          <div class="sps-dcard-value" style="font-size:1.1rem;"><?php echo $peakHour; ?></div>
          <div class="sps-dcard-sub">Busiest time slot</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon purple"><i class="bi bi-hourglass-split"></i></span>
        <div>
          <div class="sps-dcard-label">Avg. Duration</div>
          <div class="sps-dcard-value">—</div>
          <div class="sps-dcard-sub">Add exit_time column to enable</div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <!-- Weekly bar chart -->
      <div class="col-lg-8 reveal">
        <div class="sps-dpanel">
          <div class="sps-dpanel-head">
            <h5>Weekly Entries Overview</h5>
          </div>
          <div class="sps-bar-chart">
            <?php foreach ($weekly as $day => $count): ?>
              <div class="sps-bar-col">
                <div class="sps-bar" style="height: <?php echo round($count / $weeklyMax * 100); ?>%;">
                  <span class="sps-bar-value"><?php echo $count; ?></span>
                </div>
                <div class="sps-bar-label"><?php echo $day; ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Export card -->
      <div class="col-lg-4 reveal">
        <div class="sps-why-card h-100">
          <h3>Export Report</h3>
          <div class="sps-why-underline"></div>
          <p style="color:#DCE4FA; font-size:0.9rem; margin-bottom:20px;">
            Download the full history log as a PDF or CSV file for record keeping.
          </p>
          <div class="d-flex flex-column gap-2">
            <button type="button" class="btn-sps-primary justify-content-center">
              <i class="bi bi-file-earmark-pdf-fill"></i> Export as PDF
            </button>
            <button type="button" class="btn-sps-secondary justify-content-center" style="background:rgba(255,255,255,0.08); color:#fff; border-color:rgba(255,255,255,0.18);">
              <span class="play-circle" style="background:rgba(255,255,255,0.12); color:#fff;"><i class="bi bi-filetype-csv"></i></span> Export as CSV
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- History table -->
    <div class="row reveal" id="history">
      <div class="col-12">
        <div class="sps-dpanel">
          <div class="sps-dpanel-head">
            <h5>Vehicle History Log</h5>
            <input type="text" class="sps-form-input sps-history-search" placeholder="Search by plate number..." style="max-width:240px;">
          </div>

          <div class="table-responsive">
            <table class="sps-history-table" id="historyTable">
              <thead>
                <tr>
                  <th>License Plate</th>
                  <th>Slot</th>
                  <th>Entry Time</th>
                  <th>Exit Time</th>
                  <th>Duration</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($history as $row): ?>
                  <tr>
                    <td class="fw-bold"><?php echo htmlspecialchars($row['plate']); ?></td>
                    <td>#<?php echo $row['slot']; ?></td>
                    <td><?php echo $row['entry']; ?></td>
                    <td><?php echo $row['exit']; ?></td>
                    <td><?php echo $row['duration']; ?></td>
                    <td>
                      <span class="sps-status-pill <?php echo $row['status'] === 'Active' ? 'active' : 'completed'; ?>">
                        <?php echo $row['status']; ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="js/dashboard.js"></script>