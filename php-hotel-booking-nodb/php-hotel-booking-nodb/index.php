<?php
/**
 * Rooms catalog page (no database — reads static array from rooms_data.php)
 */
$pageTitle = 'Rooms — Grandview House';
$activePage = 'rooms';

require 'rooms_data.php';
include 'header.php';
include 'navbar.php';
?>

<main class="container">
  <div class="page-header">
    <div>
      <h1>Guest Rooms &amp; Suites</h1>
      <p>Select a room below to submit a booking request using PHP POST validation (no database).</p>
    </div>
    <a href="booking_form.php" class="btn btn-primary">New Booking</a>
  </div>

  <div class="kpi-strip">
    <div class="kpi-item">
      <p class="kpi-label">Available Rooms</p>
      <p class="kpi-value mono"><?= count($roomsData) ?></p>
      <p class="kpi-sub">Floors 2 to 7</p>
    </div>
    <div class="kpi-item">
      <p class="kpi-label">Starting Rate</p>
      <p class="kpi-value mono">$<?= htmlspecialchars((string) min(array_column($roomsData, 'rate')), ENT_QUOTES, 'UTF-8') ?></p>
      <p class="kpi-sub">Per night, before tax</p>
    </div>
    <div class="kpi-item">
      <p class="kpi-label">Max Occupancy</p>
      <p class="kpi-value mono"><?= htmlspecialchars((string) max(array_column($roomsData, 'capacity')), ENT_QUOTES, 'UTF-8') ?> Guests</p>
      <p class="kpi-sub">Suites &amp; penthouse loft</p>
    </div>
    <div class="kpi-item">
      <p class="kpi-label">Storage Mode</p>
      <p class="kpi-value">No DB</p>
      <p class="kpi-sub">POST + PHP validation</p>
    </div>
  </div>

  <div class="room-grid">
    <?php foreach ($roomsData as $room): ?>
      <article class="room-card">
        <img
          src="<?= htmlspecialchars($room['image'], ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>"
        />
        <div class="room-card-body">
          <div class="room-meta">
            <span class="mono">Room <?= htmlspecialchars($room['number'], ENT_QUOTES, 'UTF-8') ?> · Floor <?= (int) $room['floor'] ?></span>
            <span class="status-available"><?= htmlspecialchars($room['category'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h3><?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="room-desc"><?= htmlspecialchars($room['description'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="room-specs">
            <?= (int) $room['area_sqm'] ?> m² · Up to <?= (int) $room['capacity'] ?> guests · <?= htmlspecialchars($room['bed_type'], ENT_QUOTES, 'UTF-8') ?>
          </div>
          <p class="room-amenities"><?= htmlspecialchars($room['amenities'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="room-footer">
            <div class="room-price mono">
              $<?= number_format((float) $room['rate'], 0) ?> <span>/ night</span>
            </div>
            <a
              href="booking_form.php?room=<?= urlencode($room['number']) ?>"
              class="btn btn-primary btn-sm"
            >
              Book Room
            </a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
