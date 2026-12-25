<?php
/**
 * Room Booking Form — POST submission with PHP validation and htmlspecialchars() output
 * No database is used in this file.
 */
$pageTitle = 'Booking Form — Grandview House';
$activePage = 'booking';

require 'rooms_data.php';

/**
 * Helper to escape any user-provided string for safe HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate a YYYY-MM-DD date string strictly.
 */
function isValidDate(string $dateStr): bool
{
    if ($dateStr === '') {
        return false;
    }
    $dt = DateTime::createFromFormat('Y-m-d', $dateStr);
    return $dt !== false && $dt->format('Y-m-d') === $dateStr;
}

/**
 * Index rooms by room number for easy lookup.
 */
$roomsByNumber = [];
foreach ($roomsData as $room) {
    $roomsByNumber[$room['number']] = $room;
}

$todayStr = date('Y-m-d');
$preselectedRoom = isset($_GET['room']) ? trim((string) $_GET['room']) : '';
if (!array_key_exists($preselectedRoom, $roomsByNumber)) {
    $preselectedRoom = '';
}

$values = [
    'guest_name'       => '',
    'email'            => '',
    'phone'            => '',
    'room_number'      => $preselectedRoom,
    'check_in'         => '',
    'check_out'        => '',
    'guests'           => '1',
    'special_requests' => '',
];

$errors = [];
$submittedData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $defaultVal) {
        $values[$key] = isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
    }

    // 1. Guest Name validation
    if ($values['guest_name'] === '') {
        $errors[] = 'Guest full name is required.';
    } elseif (strlen($values['guest_name']) < 2) {
        $errors[] = 'Guest full name must be at least 2 characters long.';
    }

    // 2. Email validation
    if ($values['email'] === '') {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address (for example: name@example.com).';
    }

    // 3. Phone validation (allowed characters + 7 to 15 digits)
    if ($values['phone'] === '') {
        $errors[] = 'Phone number is required.';
    } else {
        $phoneDigits = preg_replace('/\D+/', '', $values['phone']);
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $values['phone']) || strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
            $errors[] = 'Please enter a valid phone number (7 to 15 digits; only digits, spaces, +, -, and parentheses allowed).';
        }
    }

    // 4. Room validation
    $selectedRoom = null;
    if ($values['room_number'] === '') {
        $errors[] = 'Please select a room.';
    } elseif (!array_key_exists($values['room_number'], $roomsByNumber)) {
        $errors[] = 'Selected room is not valid.';
    } else {
        $selectedRoom = $roomsByNumber[$values['room_number']];
    }

    // 5. Check-in and Check-out date validation
    $checkInValid = isValidDate($values['check_in']);
    $checkOutValid = isValidDate($values['check_out']);

    if ($values['check_in'] === '') {
        $errors[] = 'Check-in date is required.';
    } elseif (!$checkInValid) {
        $errors[] = 'Check-in date must be a valid date (YYYY-MM-DD).';
    } elseif ($values['check_in'] < $todayStr) {
        $errors[] = 'Check-in date cannot be in the past (' . $todayStr . ' or later required).';
    }

    if ($values['check_out'] === '') {
        $errors[] = 'Check-out date is required.';
    } elseif (!$checkOutValid) {
        $errors[] = 'Check-out date must be a valid date (YYYY-MM-DD).';
    } elseif ($checkInValid && $values['check_out'] <= $values['check_in']) {
        $errors[] = 'Check-out date must be after the check-in date.';
    }

    // 6. Number of guests validation
    if ($values['guests'] === '') {
        $errors[] = 'Number of guests is required.';
    } elseif (!ctype_digit($values['guests']) || (int) $values['guests'] < 1) {
        $errors[] = 'Number of guests must be a positive whole number (1 or more).';
    } elseif ($selectedRoom !== null && (int) $values['guests'] > (int) $selectedRoom['capacity']) {
        $errors[] = 'Room ' . $selectedRoom['number'] . ' (' . $selectedRoom['name'] . ') allows a maximum of ' . $selectedRoom['capacity'] . ' guests.';
    }

    // If all PHP validations pass, compute summary (no database save)
    if (empty($errors) && $selectedRoom !== null) {
        $dtIn = new DateTime($values['check_in']);
        $dtOut = new DateTime($values['check_out']);
        $nights = (int) $dtIn->diff($dtOut)->days;

        $rate = (float) $selectedRoom['rate'];
        $subtotal = $rate * $nights;
        $tax = round($subtotal * 0.12, 2);
        $serviceFee = 35.00;
        $total = $subtotal + $tax + $serviceFee;

        $submittedData = [
            'guest_name'       => $values['guest_name'],
            'email'            => $values['email'],
            'phone'            => $values['phone'],
            'room'             => $selectedRoom,
            'check_in'         => $values['check_in'],
            'check_out'        => $values['check_out'],
            'nights'           => $nights,
            'guests'           => (int) $values['guests'],
            'special_requests' => $values['special_requests'],
            'subtotal'         => $subtotal,
            'tax'              => $tax,
            'service_fee'      => $serviceFee,
            'total'            => $total,
            'submitted_at'     => date('Y-m-d H:i:s'),
        ];
    }
}

include 'header.php';
include 'navbar.php';
?>

<main class="container">
  <div class="page-header">
    <div>
      <h1>Hotel Room Booking Form</h1>
      <p>Submitted via HTTP POST, validated in PHP, and safely rendered using <code>htmlspecialchars()</code> — no database.</p>
    </div>
    <a href="index.php" class="btn btn-secondary">Back to Rooms</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
      <div>
        <strong>Please fix the following validation errors:</strong>
        <ul style="margin:8px 0 0;padding-left:20px;">
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($submittedData !== null): ?>
    <div class="alert alert-success" role="status">
      <div>
        <strong>Booking request submitted &amp; validated successfully!</strong>
        <div style="font-size:13px;margin-top:2px;">Displayed directly from PHP <code>$_POST</code> using <code>htmlspecialchars()</code> (no database used).</div>
      </div>
      <a href="booking_form.php" class="btn btn-secondary btn-sm">New Booking</a>
    </div>

    <div class="form-layout" style="margin-bottom:32px;">
      <section class="panel">
        <h2>Submitted Booking Details</h2>
        <p class="panel-sub">Received on <?= e($submittedData['submitted_at']) ?> via POST request</p>

        <div class="table-wrap">
          <table>
            <tbody>
              <tr>
                <th style="width:190px;background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Guest Name</th>
                <td><?= e($submittedData['guest_name']) ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Email Address</th>
                <td><?= e($submittedData['email']) ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Phone Number</th>
                <td class="mono"><?= e($submittedData['phone']) ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Selected Room</th>
                <td>
                  Room <span class="mono"><?= e($submittedData['room']['number']) ?></span> — <?= e($submittedData['room']['name']) ?>
                  (<?= e($submittedData['room']['category']) ?>, <?= e($submittedData['room']['bed_type']) ?>)
                </td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Check-in Date</th>
                <td class="mono"><?= e($submittedData['check_in']) ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Check-out Date</th>
                <td class="mono"><?= e($submittedData['check_out']) ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Length of Stay</th>
                <td class="mono"><?= (int) $submittedData['nights'] ?> <?= $submittedData['nights'] === 1 ? 'night' : 'nights' ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Guests</th>
                <td class="mono"><?= (int) $submittedData['guests'] ?></td>
              </tr>
              <tr>
                <th style="background:#f8f9fb;color:var(--ink-muted);font-weight:500;">Special Requests</th>
                <td>
                  <?php if ($submittedData['special_requests'] !== ''): ?>
                    <?= nl2br(e($submittedData['special_requests'])) ?>
                  <?php else: ?>
                    <span style="color:var(--ink-muted);">None</span>
                  <?php endif; ?>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <aside class="panel">
        <h2>Estimated Price Summary</h2>
        <p class="panel-sub">Calculated in PHP (not stored)</p>

        <div class="summary-row">
          <span>Room <?= e($submittedData['room']['number']) ?> × <?= (int) $submittedData['nights'] ?> <?= $submittedData['nights'] === 1 ? 'night' : 'nights' ?></span>
          <span class="mono">$<?= number_format($submittedData['subtotal'], 2) ?></span>
        </div>
        <div class="summary-row">
          <span>Occupancy Tax (12%)</span>
          <span class="mono">$<?= number_format($submittedData['tax'], 2) ?></span>
        </div>
        <div class="summary-row">
          <span>Service Fee</span>
          <span class="mono">$<?= number_format($submittedData['service_fee'], 2) ?></span>
        </div>
        <div class="summary-total">
          <span>Total Estimate</span>
          <span class="mono">$<?= number_format($submittedData['total'], 2) ?></span>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">
          <a href="booking_form.php" class="btn btn-primary">Submit Another</a>
          <a href="index.php" class="btn btn-secondary">Browse Rooms</a>
        </div>
      </aside>
    </div>
  <?php endif; ?>

  <div class="form-layout">
    <section class="panel">
      <h2>Reservation Details</h2>
      <p class="panel-sub">All fields marked with * are validated on the server in PHP (browser HTML5 popup checks disabled via <code>novalidate</code> so you can test PHP validation directly).</p>

      <form method="POST" action="booking_form.php" novalidate>
        <div class="field-grid">
          <div class="field">
            <label for="guest_name">Guest Full Name *</label>
            <input
              type="text"
              id="guest_name"
              name="guest_name"
              value="<?= e($values['guest_name']) ?>"
              placeholder="e.g. Arun Kumar"
            />
          </div>

          <div class="field">
            <label for="email">Email Address *</label>
            <input
              type="email"
              id="email"
              name="email"
              value="<?= e($values['email']) ?>"
              placeholder="e.g. arun@example.com"
            />
          </div>
        </div>

        <div class="field-grid">
          <div class="field">
            <label for="phone">Phone Number *</label>
            <input
              type="tel"
              id="phone"
              name="phone"
              value="<?= e($values['phone']) ?>"
              placeholder="e.g. +91 98765 43210"
            />
          </div>

          <div class="field">
            <label for="room_number">Room Selection *</label>
            <select id="room_number" name="room_number">
              <option value="">-- Select a room --</option>
              <?php foreach ($roomsData as $room): ?>
                <option
                  value="<?= e($room['number']) ?>"
                  <?= $values['room_number'] === $room['number'] ? 'selected' : '' ?>
                >
                  Room <?= e($room['number']) ?> — <?= e($room['name']) ?> ($<?= number_format((float) $room['rate'], 0) ?>/night, max <?= (int) $room['capacity'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="field-grid-3">
          <div class="field">
            <label for="check_in">Check-in Date *</label>
            <input
              type="date"
              id="check_in"
              name="check_in"
              value="<?= e($values['check_in']) ?>"
            />
          </div>

          <div class="field">
            <label for="check_out">Check-out Date *</label>
            <input
              type="date"
              id="check_out"
              name="check_out"
              value="<?= e($values['check_out']) ?>"
            />
          </div>

          <div class="field">
            <label for="guests">Guests *</label>
            <input
              type="number"
              id="guests"
              name="guests"
              min="1"
              max="4"
              value="<?= e($values['guests']) ?>"
            />
          </div>
        </div>

        <div class="field">
          <label for="special_requests">Special Requests (Optional)</label>
          <textarea
            id="special_requests"
            name="special_requests"
            rows="3"
            placeholder="Airport pickup, early check-in, extra pillow, etc."
          ><?= e($values['special_requests']) ?></textarea>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px;">
          <button type="submit" class="btn btn-primary">Submit Booking Request</button>
          <a href="booking_form.php" class="btn btn-secondary">Clear Form</a>
        </div>
      </form>
    </section>

    <aside class="panel">
      <h2>PHP Validation Rules</h2>
      <p class="panel-sub">Checks executed on POST request</p>

      <ul style="margin:0;padding-left:18px;font-size:13.5px;color:var(--ink-secondary);display:grid;gap:8px;">
        <li>No required fields may be empty.</li>
        <li><strong>Email</strong> verified with <code>filter_var()</code>.</li>
        <li><strong>Phone</strong> checked for valid characters and 7–15 digits.</li>
        <li><strong>Dates</strong> verified as valid <code>YYYY-MM-DD</code>, check-in today or later (<code><?= e($todayStr) ?></code>), check-out after check-in.</li>
        <li><strong>Guests</strong> must be a positive integer within the selected room's max capacity.</li>
        <li>All output escaped with <code>htmlspecialchars()</code> to prevent XSS.</li>
      </ul>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);font-size:12.5px;color:var(--ink-muted);">
        <strong>Note:</strong> This version uses <strong>no database</strong>. Submitted values are shown immediately after POST and are not saved to MySQL.
      </div>
    </aside>
  </div>
</main>

<?php include 'footer.php'; ?>
