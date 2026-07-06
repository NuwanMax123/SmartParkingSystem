<?php
$pageTitle = 'Live Availability';
include 'includes/header.php';
include 'includes/navbar.php';
require_once 'includes/db.php';

$slots = [];
$slotRows = $pdo->query("SELECT slot_number, slot_status FROM parking_slots ORDER BY slot_id ASC")->fetchAll(PDO::FETCH_ASSOC);
foreach ($slotRows as $r) {
    $status = strtolower(trim($r['slot_status']));
    $slots[$r['slot_number']] = $status !== '' ? $status : 'occupied'; // fallback so blank status is never invisible
}

$totalSlots = count($slots);
$available  = count(array_filter($slots, fn($s) => $s === 'available'));
$occupied   = count(array_filter($slots, fn($s) => $s === 'occupied'));
$reserved   = count(array_filter($slots, fn($s) => $s === 'reserved'));
?>

<!-- ============================== AVAILABILITY HERO ============================== -->
<section class="sps-avail-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 reveal">
      <div>
        <span class="sps-eyebrow"><span class="pulse-dot"></span> Updating in real-time</span>
        <h1 class="mb-0">Live Parking Availability</h1>
      </div>
      <div class="sps-avail-refresh">
        <i class="bi bi-arrow-repeat"></i> Last updated: <span id="lastUpdated">just now</span>
      </div>
    </div>
  </div>
</section>

<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">

    <!-- Summary strip -->
    <div class="sps-avail-summary reveal">
      <div class="sps-avail-sum-item">
        <span class="sps-dcard-icon blue"><i class="bi bi-p-square-fill"></i></span>
        <div>
          <div class="sps-dcard-value"><?php echo $totalSlots; ?></div>
          <div class="sps-dcard-label">Total Slots</div>
        </div>
      </div>
      <div class="sps-avail-sum-item">
        <span class="sps-dcard-icon green"><i class="bi bi-car-front-fill"></i></span>
        <div>
          <div class="sps-dcard-value"><?php echo $available; ?></div>
          <div class="sps-dcard-label">Available Now</div>
        </div>
      </div>
      <div class="sps-avail-sum-item">
        <span class="sps-dcard-icon orange"><i class="bi bi-car-front-fill"></i></span>
        <div>
          <div class="sps-dcard-value"><?php echo $occupied; ?></div>
          <div class="sps-dcard-label">Occupied</div>
        </div>
      </div>
      <div class="sps-avail-sum-item">
        <span class="sps-dcard-icon purple"><i class="bi bi-bookmark-star-fill"></i></span>
        <div>
          <div class="sps-dcard-value"><?php echo $reserved; ?></div>
          <div class="sps-dcard-label">Reserved</div>
        </div>
      </div>
    </div>

    <!-- Filter + grid panel -->
    <div class="sps-dpanel reveal">
      <div class="sps-avail-toolbar">
        <div class="sps-slot-legend">
          <span><i class="dot available"></i> Available</span>
          <span><i class="dot occupied"></i> Occupied</span>
          <span><i class="dot reserved"></i> Reserved</span>
        </div>

        <div class="sps-avail-filters">
          <button type="button" class="sps-filter-btn active" data-filter="all">All</button>
          <button type="button" class="sps-filter-btn" data-filter="available">Available</button>
          <button type="button" class="sps-filter-btn" data-filter="occupied">Occupied</button>
          <button type="button" class="sps-filter-btn" data-filter="reserved">Reserved</button>
        </div>
      </div>

      <div class="sps-avail-grid" id="availGrid">
       <?php foreach ($slots as $num => $status): ?>
  <div class="sps-avail-slot <?php echo $status; ?>" data-status="<?php echo $status; ?>">
    <span class="sps-avail-slot-num"><?php echo htmlspecialchars($num); ?></span>
            <span class="sps-avail-slot-status"><?php echo ucfirst($status); ?></span>
            <?php if ($status === 'available'): ?>
              <a href="booking.php" class="sps-avail-slot-book">Book <i class="bi bi-arrow-right"></i></a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <p class="sps-avail-empty d-none" id="availEmpty">No slots match this filter.</p>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="js/availability.js"></script>