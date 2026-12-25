<?php
/**
 * About page demonstrating shared header.php, navbar.php, and footer.php includes
 * (no database used).
 */
$pageTitle = 'About — Grandview House';
$activePage = 'about';

include 'header.php';
include 'navbar.php';
?>

<main class="container">
  <div class="page-header">
    <div>
      <h1>About Grandview House</h1>
      <p>Hotel Room Booking web project built with PHP includes, POST form handling, and server-side validation.</p>
    </div>
    <a href="booking_form.php" class="btn btn-primary">Book a Room</a>
  </div>

  <div class="form-layout">
    <section class="panel">
      <h2>Project Overview</h2>
      <p class="panel-sub">No-database PHP task structure</p>
      <p style="font-size:14px;color:var(--ink-secondary);margin-top:0;">
        Grandview House is a boutique hotel booking demo running directly inside XAMPP's
        <code>htdocs</code> folder using plain PHP files — with no database required in this version.
      </p>

      <div class="table-wrap" style="margin-top:20px;">
        <table>
          <thead>
            <tr>
              <th>File</th>
              <th>Purpose</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="mono">header.php</td>
              <td>Shared HTML head, Google Fonts, stylesheet link, and escaped <code>&lt;title&gt;</code>.</td>
            </tr>
            <tr>
              <td class="mono">navbar.php</td>
              <td>Shared top navigation bar with active page highlighting.</td>
            </tr>
            <tr>
              <td class="mono">footer.php</td>
              <td>Shared page footer and closing body/html tags.</td>
            </tr>
            <tr>
              <td class="mono">rooms_data.php</td>
              <td>Static PHP array containing the 6 hotel rooms (replaces a database table).</td>
            </tr>
            <tr>
              <td class="mono">index.php</td>
              <td>Displays all room cards using <code>include</code> and <code>htmlspecialchars()</code>.</td>
            </tr>
            <tr>
              <td class="mono">booking_form.php</td>
              <td>Submits via <code>POST</code>, validates empty/email/phone/date/guests fields in PHP, and displays submitted values safely with <code>htmlspecialchars()</code>.</td>
            </tr>
            <tr>
              <td class="mono">about.php</td>
              <td>Project information page reusing the same shared layout includes.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <aside class="panel">
      <h2>House Details</h2>
      <p class="panel-sub">Contact &amp; check-in policy</p>
      <div class="summary-row">
        <span>Check-in</span>
        <span class="mono">From 3:00 PM</span>
      </div>
      <div class="summary-row">
        <span>Check-out</span>
        <span class="mono">Until 11:00 AM</span>
      </div>
      <div class="summary-row">
        <span>Front Desk</span>
        <span class="mono">+1 (555) 234-8900</span>
      </div>
      <div class="summary-row">
        <span>Email</span>
        <span>desk@grandviewhouse.example</span>
      </div>
      <div class="summary-total">
        <span>Database Used</span>
        <span>None</span>
      </div>
    </aside>
  </div>
</main>

<?php include 'footer.php'; ?>
