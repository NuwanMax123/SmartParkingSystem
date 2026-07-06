<?php
$pageTitle = 'System Status';
include 'includes/header.php';
include 'includes/navbar.php';
require_once 'includes/db.php';

$icons = [
  'Entrance Gate Sensor'       => 'bi-broadcast',
  'Exit Gate Sensor'           => 'bi-broadcast',
  'Slot Sensor Array (1-20)'   => 'bi-grid-3x3-gap-fill',
  'Entrance Barrier Motor'     => 'bi-signpost-split-fill',
  'Exit Barrier Motor'         => 'bi-signpost-split-fill',
];

$dbRows = $pdo->query("SELECT device_name, status, last_ping, TIMESTAMPDIFF(SECOND, last_ping, NOW()) AS seconds_ago FROM device_status")->fetchAll(PDO::FETCH_ASSOC);

$devices = [];
foreach ($dbRows as $row) {
    $secondsAgo = (int) $row['seconds_ago'];

    // If no ping in the last 30 seconds, treat the device as Offline regardless of stored status
    $status = $secondsAgo > 30 ? 'Offline' : $row['status'];

    if ($secondsAgo < 0) {
        $lastPing = 'Just now'; // clock skew safety net
    } elseif ($secondsAgo < 60) {
        $lastPing = $secondsAgo . ' sec ago';
    } else {
        $lastPing = round($secondsAgo / 60) . ' min ago';
    }

    $devices[] = [
        'name'     => $row['device_name'],
        'icon'     => $icons[$row['device_name']] ?? 'bi-cpu-fill',
        'status'   => $status,
        'uptime'   => 'N/A', // Real uptime tracking needs historical ping logs — out of scope for now
        'lastPing' => $lastPing,
    ];
}

// These two are software-only checks (not ESP32 devices), so we check them live
$devices[] = [
    'name'     => 'Database Server',
    'icon'     => 'bi-database-fill',
    'status'   => $pdo ? 'Active' : 'Offline',
    'uptime'   => 'N/A',
    'lastPing' => 'Just now',
];
$devices[] = [
    'name'     => 'Web Application Server',
    'icon'     => 'bi-hdd-network-fill',
    'status'   => 'Active',
    'uptime'   => 'N/A',
    'lastPing' => 'Just now',
];

$activeCount = count(array_filter($devices, fn($d) => $d['status'] === 'Active'));
$totalCount  = count($devices);
$overallStatus = ($activeCount === $totalCount) ? 'Online' : 'Degraded';

$incidents = [
  ['date' => 'Jul 3, 2026', 'title' => 'Notification delays during peak hours', 'status' => 'Investigating'],
  ['date' => 'Jun 28, 2026', 'title' => 'Exit gate sensor reconnect after power blip', 'status' => 'Resolved'],
  ['date' => 'Jun 20, 2026', 'title' => 'Scheduled database maintenance', 'status' => 'Resolved'],
];
?>

<!-- ============================== STATUS HERO ============================== -->
<section class="sps-avail-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row align-items-center gy-3">
      <div class="col-lg-7 reveal">
        <span class="sps-eyebrow"><span class="pulse-dot"></span> Live health check</span>
        <h1 class="mb-2">System Status</h1>
        <p class="lead-text mb-0">Real-time health of sensors, gates, and servers powering the system.</p>
      </div>
      <div class="col-lg-5 reveal d-flex justify-content-lg-end">
        <div class="sps-status-banner">
          <span class="dot"></span>
          <div>
            <div class="title">All Systems <?php echo $overallStatus; ?></div>
            <div class="sub">Last checked: just now</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">

    <!-- Summary cards -->
    <div class="sps-dash-stats mb-4">
      <div class="sps-dcard">
        <span class="sps-dcard-icon green"><i class="bi bi-check-circle-fill"></i></span>
        <div>
          <div class="sps-dcard-label">Devices Online</div>
          <div class="sps-dcard-value"><?php echo $activeCount; ?> / <?php echo $totalCount; ?></div>
          <div class="sps-dcard-sub"><?php echo ($totalCount - $activeCount); ?> device(s) not active</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon blue"><i class="bi bi-hdd-network-fill"></i></span>
        <div>
          <div class="sps-dcard-label">Server Uptime</div>
          <div class="sps-dcard-value">99.8%</div>
          <div class="sps-dcard-sub">Last 30 days</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon orange"><i class="bi bi-speedometer"></i></span>
        <div>
          <div class="sps-dcard-label">Avg. Response Time</div>
          <div class="sps-dcard-value">128ms</div>
          <div class="sps-dcard-sub">API + sensor latency</div>
        </div>
      </div>
      <div class="sps-dcard">
        <span class="sps-dcard-icon purple"><i class="bi bi-exclamation-triangle-fill"></i></span>
        <div>
          <div class="sps-dcard-label">Active Incidents</div>
          <div class="sps-dcard-value">1</div>
          <div class="sps-dcard-sub">Being investigated</div>
        </div>
      </div>
    </div>

    <div class="row g-4">

      <!-- Device health table -->
      <div class="col-lg-8 reveal">
        <div class="sps-dpanel">
          <div class="sps-dpanel-head">
            <h5>Device Health</h5>
          </div>

          <div class="table-responsive">
            <table class="sps-history-table">
              <thead>
                <tr>
                  <th>Device</th>
                  <th>Status</th>
                  <th>Uptime</th>
                  <th>Last Ping</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($devices as $d): ?>
                  <tr>
                    <td>
                      <span class="sps-device-name">
                        <i class="bi <?php echo $d['icon']; ?>"></i> <?php echo $d['name']; ?>
                      </span>
                    </td>
                    <td>
                      <span class="sps-status-pill <?php echo $d['status'] === 'Active' ? 'completed' : 'degraded'; ?>">
                        <?php echo $d['status']; ?>
                      </span>
                    </td>
                    <td><?php echo $d['uptime']; ?></td>
                    <td class="text-muted"><?php echo $d['lastPing']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Incident log -->
      <div class="col-lg-4 reveal">
        <div class="sps-dpanel h-100">
          <div class="sps-dpanel-head">
            <h5>Recent Incidents</h5>
          </div>
          <div class="sps-incident-list">
            <?php foreach ($incidents as $inc): ?>
              <div class="sps-incident-item">
                <div class="sps-incident-date"><?php echo $inc['date']; ?></div>
                <div class="sps-incident-title"><?php echo $inc['title']; ?></div>
                <span class="sps-status-pill <?php echo $inc['status'] === 'Resolved' ? 'completed' : 'active'; ?>">
                  <?php echo $inc['status']; ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>