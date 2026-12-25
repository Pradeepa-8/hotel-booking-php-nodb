<?php
/**
 * Shared top navigation bar (included on every page)
 */
$activePage = $activePage ?? 'rooms';
?>
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="index.php">Grandview House</a>
    <nav class="nav" aria-label="Primary navigation">
      <a href="index.php" class="<?= $activePage === 'rooms' ? 'active' : '' ?>">Rooms</a>
      <a href="booking_form.php" class="<?= $activePage === 'booking' ? 'active' : '' ?>">Booking Form</a>
      <a href="about.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">About</a>
    </nav>
    <a href="booking_form.php" class="btn btn-primary">Book a room</a>
  </div>
</header>
