<?php
require_once 'includes/db.php';
$pageTitle = 'Contact Us';
include 'includes/header.php';
include 'includes/navbar.php';

$submitted = false;
$errors = [];
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if ($message === '') $errors[] = 'Message cannot be empty.';

    if (empty($errors)) {
        $insert = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $insert->execute([$name, $email, $subject, $message]);
        $submitted = true;
    }
}
?>

<!-- ============================== CONTACT HERO ============================== -->
<section class="sps-avail-hero">
  <div class="container-fluid px-4 px-lg-5">
    <div class="sps-section-head reveal mb-0" style="margin: 0;">
      <span class="sps-eyebrow"><i class="bi bi-envelope-fill"></i> Get in touch</span>
      <h1 class="mb-2">Contact Us</h1>
      <p>Questions, feedback, or partnership ideas — we'd love to hear from you.</p>
    </div>
  </div>
</section>

<section class="sps-section pt-0">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-4">

      <!-- Contact info cards -->
      <div class="col-lg-4 reveal">
        <div class="d-flex flex-column gap-3 h-100">
          <div class="sps-feature-card">
            <span class="sps-feature-icon" style="background:var(--blue-100); color:var(--blue-600);">
              <i class="bi bi-geo-alt-fill"></i>
            </span>
            <h5>Our Location</h5>
            <p>SLIIT Malabe Campus, New Kandy Road, Malabe, Sri Lanka</p>
          </div>
          <div class="sps-feature-card">
            <span class="sps-feature-icon" style="background:var(--green-100); color:var(--green-500);">
              <i class="bi bi-telephone-fill"></i>
            </span>
            <h5>Phone</h5>
            <p>+94 11 234 5678</p>
          </div>
          <div class="sps-feature-card">
            <span class="sps-feature-icon" style="background:var(--purple-100); color:var(--purple-500);">
              <i class="bi bi-envelope-fill"></i>
            </span>
            <h5>Email</h5>
            <p>support@smartparkingsystem.lk</p>
          </div>
          <div class="sps-feature-card">
            <span class="sps-feature-icon" style="background:var(--orange-100); color:var(--orange-500);">
              <i class="bi bi-clock-fill"></i>
            </span>
            <h5>Working Hours</h5>
            <p>Mon – Sat: 8:00 AM – 8:00 PM</p>
          </div>
        </div>
      </div>

      <!-- Contact form -->
      <div class="col-lg-8 reveal">
        <div class="sps-booking-card">

          <?php if ($submitted): ?>
            <div class="sps-booking-success">
              <div class="sps-booking-success-icon"><i class="bi bi-check-circle-fill"></i></div>
              <h4>Message Sent!</h4>
              <p>Thanks, <strong><?php echo htmlspecialchars($name); ?></strong> — we'll get back to you at <strong><?php echo htmlspecialchars($email); ?></strong> soon.</p>
              <a href="contact.php" class="btn-sps-secondary">
                <span class="play-circle"><i class="bi bi-arrow-left"></i></span> Send Another Message
              </a>
            </div>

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

            <form action="contact.php" method="POST" id="contactForm" novalidate>
              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Full Name</label>
                    <input type="text" name="name" class="sps-form-input" placeholder="e.g. Nimal Perera" value="<?php echo htmlspecialchars($name); ?>" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="sps-form-row">
                    <label class="sps-form-label">Email Address</label>
                    <input type="email" name="email" class="sps-form-input" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
                  </div>
                </div>
              </div>

              <div class="sps-form-row">
                <label class="sps-form-label">Subject</label>
                <input type="text" name="subject" class="sps-form-input" placeholder="What's this about?" value="<?php echo htmlspecialchars($subject); ?>" required>
              </div>

              <div class="sps-form-row">
                <label class="sps-form-label">Message</label>
                <textarea name="message" class="sps-form-input" rows="5" placeholder="Write your message here..." required><?php echo htmlspecialchars($message); ?></textarea>
              </div>

              <button type="submit" class="btn-sps-primary sps-booking-submit">
                <i class="bi bi-send-fill"></i> Send Message
              </button>
            </form>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="js/validation.js"></script>