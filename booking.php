<?php
require_once 'includes/db.php';
$pageTitle = 'Book a Slot';
include 'includes/header.php';
include 'includes/navbar.php';

// Auto-release slots where the customer didn't show up within 30 minutes of entry time
$expired = $pdo->query("
    SELECT b.booking_id, b.slot_id
    FROM bookings b
    WHERE b.status = 'Booked'
      AND TIMESTAMP(b.booking_date, b.booking_time) < (NOW() - INTERVAL 30 MINUTE)
")->fetchAll(PDO::FETCH_ASSOC);

if ($expired) {
    $cancelStmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE booking_id = ?");
    $freeStmt   = $pdo->prepare("UPDATE parking_slots SET slot_status = 'Available' WHERE slot_id = ?");
    foreach ($expired as $exp) {
        $cancelStmt->execute([$exp['booking_id']]);
        $freeStmt->execute([$exp['slot_id']]);
    }
}

$slotRows = $pdo->query("SELECT slot_id, slot_number, slot_status FROM parking_slots ORDER BY slot_id ASC")->fetchAll(PDO::FETCH_ASSOC);

$submitted = false;
$errors = [];
$vehicleNumber = $entryDate = $entryTime = $duration = $ownerName = $phone = '';
$slotChoice = isset($_GET['slot']) ? preg_replace('/[^0-9]/', '', $_GET['slot']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleNumber = trim($_POST['vehicle_number'] ?? '');
    $ownerName     = trim($_POST['owner_name'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $slotChoice    = $_POST['slot_choice'] ?? '';
    $entryDate     = $_POST['entry_date'] ?? '';
    $entryTime     = $_POST['entry_time'] ?? '';
    $duration      = $_POST['duration'] ?? '';

    if ($vehicleNumber === '') $errors[] = 'Vehicle number is required.';
    if ($ownerName === '') $errors[] = 'Owner name is required.';
    if ($phone === '' || !preg_match('/^(\+94[0-9]{9}|0[0-9]{9})$/', $phone)) $errors[] = 'Enter a valid phone number (start with +94 or 0, e.g. +94771234567 or 0771234567).';
    if ($slotChoice === '') $errors[] = 'Please select a parking slot.';
    if ($entryDate === '') {
        $errors[] = 'Please select an entry date.';
    } elseif ($entryDate !== date('Y-m-d')) {
        $errors[] = 'You can only book for today\'s date.';
    }
    if ($entryTime === '') $errors[] = 'Please select an entry time.';
    if ($duration === '') $errors[] = 'Please select a duration.';

    if (empty($errors)) {
        $slotStmt = $pdo->prepare("SELECT slot_id, slot_number FROM parking_slots WHERE slot_id = ? AND slot_status = 'Available'");
        $slotStmt->execute([$slotChoice]);
        $slotRow = $slotStmt->fetch(PDO::FETCH_ASSOC);

        if (!$slotRow) {
            $errors[] = 'Sorry, that slot was just taken. Please choose another one.';
        } else {
            $insert = $pdo->prepare("INSERT INTO bookings (customer_name, phone_number, vehicle_number, vehicle_type, slot_id, booking_date, booking_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Booked')");
            $insert->execute([$ownerName, $phone, $vehicleNumber, 'Car', $slotRow['slot_id'], $entryDate, $entryTime]);

            $update = $pdo->prepare("UPDATE parking_slots SET slot_status = 'Reserved' WHERE slot_id = ?");
            $update->execute([$slotRow['slot_id']]);

            $slotChoice = $slotRow['slot_number']; // for success message display
            $submitted = true;
        }
    }
}
?>

<!-- ============================== BOOKING HERO ============================== -->
<section class="sps-booking-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-section-head reveal mb-0">
      <span class="sps-eyebrow"><i class="bi bi-calendar-check-fill"></i> Reserve ahead</span>
      <h1 class="mb-2">Book a Parking Slot</h1>
      <p>Choose an available slot, pick your time, and confirm — no queueing at the gate.</p>
    </div>
  </div>
</section>

<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-4">

      <!-- Booking form -->
      <div class="col-lg-7 reveal">
        <div class="sps-booking-card">

          <?php if ($submitted): ?>
            <div class="sps-booking-success">
              <div class="sps-booking-success-icon"><i class="bi bi-check-circle-fill"></i></div>
              <h4>Booking Confirmed!</h4>
              <p>
                Slot <strong>#<?php echo htmlspecialchars($slotChoice); ?></strong> has been reserved for
                <strong><?php echo htmlspecialchars($vehicleNumber); ?></strong>
                on <strong><?php echo htmlspecialchars($entryDate); ?></strong>
                at <strong><?php echo htmlspecialchars($entryTime); ?></strong>.
              </p>

              <div class="sps-booking-actions">
                <a href="booking.php" class="btn-sps-secondary">
                  <span class="play-circle"><i class="bi bi-plus-lg"></i></span> Make Another Booking
                </a>
                <button type="button" id="getDirectionsBtn" class="btn-sps-primary">
                  <i class="bi bi-signpost-2-fill"></i> Get Directions
                </button>
              </div>
              <p id="locationHint" class="sps-form-hint d-none">
                Locating you… allow location access when prompted.
              </p>
            </div>

            <script>
              document.getElementById('getDirectionsBtn').addEventListener('click', function () {
                // Parking building's fixed address / coordinates — update this to your actual location
                const destination = "No. 24, Galle Road, Colombo, Sri Lanka";
                const hint = document.getElementById('locationHint');

                if (!navigator.geolocation) {
                  // No geolocation support — just open maps with destination, Google will ask for location itself
                  window.open(
                    "https://www.google.com/maps/dir/?api=1&destination=" + encodeURIComponent(destination),
                    "_blank"
                  );
                  return;
                }

                hint.classList.remove('d-none');

                navigator.geolocation.getCurrentPosition(
                  function (position) {
                    const origin = position.coords.latitude + "," + position.coords.longitude;
                    const url = "https://www.google.com/maps/dir/?api=1"
                              + "&origin=" + encodeURIComponent(origin)
                              + "&destination=" + encodeURIComponent(destination)
                              + "&travelmode=driving";
                    window.open(url, "_blank");
                    hint.classList.add('d-none');
                  },
                  function () {
                    // Permission denied or failed — fallback: let Google Maps figure out current location itself
                    window.open(
                      "https://www.google.com/maps/dir/?api=1&destination=" + encodeURIComponent(destination),
                      "_blank"
                    );
                    hint.classList.add('d-none');
                  }
                );
              });
            </script>

          <?php else: ?>

            <?php if (!empty($errors)): ?>
              <div class="sps-booking-errors">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                  <?php foreach ($errors as $err): ?>
                    <div><?php echo htmlspecialchars($err); ?></div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <form action="booking.php" method="POST" id="bookingForm" novalidate>

              <div class="sps-form-row">
                <label class="sps-form-label">Owner Name</label>
                <input type="text" name="owner_name" class="sps-form-input" placeholder="e.g. Nimal Perera" value="<?php echo htmlspecialchars($ownerName); ?>" required>
              </div>

              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Vehicle Number</label>
                    <input type="text" name="vehicle_number" class="sps-form-input" placeholder="e.g. CAH 1234" value="<?php echo htmlspecialchars($vehicleNumber); ?>" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Phone Number</label>
                    <input type="tel" name="phone" id="phoneInput" class="sps-form-input" placeholder="+94771234567 or 0771234567" pattern="^(\+94[0-9]{9}|0[0-9]{9})$" maxlength="12" value="<?php echo htmlspecialchars($phone); ?>" required>
                    <small class="sps-form-hint">Start with +94 or 0, digits only</small>
                  </div>
                </div>
              </div>

              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Entry Date</label>
                    <input type="date" name="entry_date" class="sps-form-input" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($entryDate ?: date('Y-m-d')); ?>" required readonly onclick="this.showPicker && this.showPicker()">
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Entry Time</label>
                    <input type="time" name="entry_time" class="sps-form-input" value="<?php echo htmlspecialchars($entryTime); ?>" required>
                  </div>
                </div>
              </div>

              <div class="sps-form-row">
                <label class="sps-form-label">Duration</label>
                <select name="duration" class="sps-form-input" required>
                  <option value="">Select duration</option>
                  <?php foreach (['1 Hour','2 Hours','4 Hours','Half Day','Full Day'] as $opt): ?>
                    <option value="<?php echo $opt; ?>" <?php echo ($duration === $opt ? 'selected' : ''); ?>><?php echo $opt; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="sps-form-row">
                <label class="sps-form-label">Select Parking Slot</label>
                <div class="sps-slot-picker">
                  <?php foreach ($slotRows as $row):
                    $isAvailable = (strtolower($row['slot_status']) === 'available');
                    $isSelected  = ($slotChoice == $row['slot_id']);
                  ?>
                    <label class="sps-slot-pick <?php echo $isAvailable ? 'available' : 'taken'; ?> <?php echo $isSelected ? 'selected' : ''; ?>">
                      <input type="radio" name="slot_choice" value="<?php echo $row['slot_id']; ?>" <?php echo $isAvailable ? '' : 'disabled'; ?> <?php echo $isSelected ? 'checked' : ''; ?>>
                      <?php echo htmlspecialchars($row['slot_number']); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
                <div class="sps-slot-picker-legend">
                  <span><i class="dot available"></i> Available</span>
                  <span><i class="dot taken"></i> Not available</span>
                </div>
              </div>

              <button type="submit" class="btn-sps-primary sps-booking-submit">
                <i class="bi bi-check2-circle"></i> Confirm Booking
              </button>

            </form>
          <?php endif; ?>

        </div>
      </div>

      <!-- Info sidebar -->
      <div class="col-lg-5 reveal">
        <div class="sps-why-card h-100">
          <h3>Booking Guidelines</h3>
          <div class="sps-why-underline"></div>
          <ul class="sps-why-list">
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Arrive within 15 minutes of your entry time</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Gate scans your vehicle number automatically</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Unclaimed slots are released after 20 minutes</li>
            <li><span class="sps-why-check"><i class="bi bi-check-lg"></i></span> Extend your stay anytime from the dashboard</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="js/validation.js"></script>
<script src="js/booking.js"></script>