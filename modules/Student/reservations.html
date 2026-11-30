<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Reservations</title>
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/reservations.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <h2>Campus Flow</h2>
      <p>Student Portal</p>
    </div>
    <nav class="side-nav" aria-label="Student navigation">
      <a class="nav-link" href="index.html">Dashboard</a>
      <a class="nav-link" href="announcements.html">Announcements</a>
      <a class="nav-link" href="clubs.html">Clubs</a>
      <a class="nav-link" href="events.html">Events</a>
      <a class="nav-link" href="facilities-rooms.html">Facilities &amp; Rooms</a>
      <a class="nav-link active" href="reservations.html">Reservations</a>
      <a class="nav-link" href="complaints.html">Complaints</a>
      <a class="nav-link" href="lost-found.html">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.html">My profile</a>
      <a class="nav-link logout-link" href="../../../index.html">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>Reservations</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3>
          <p>Your room reservation request is pending review.</p>
          <p>Campus facilities information has been updated.</p>
        </div>
      </div>
    </header>

    <section class="dashboard-content reservations-content">
      <div class="page-intro">
        <div>
          <h2>Room Reservations</h2>
          <p>Request a campus room and keep track of your reservation status.</p>
        </div>
        <button class="primary-button" id="newRequestButton" type="button">+ New Reservation</button>
      </div>

      <div class="reservation-stats">
        <article class="reservation-stat">
          <span>Total Requests</span>
          <strong id="totalRequests">03</strong>
        </article>
        <article class="reservation-stat">
          <span>Pending</span>
          <strong id="pendingRequests">01</strong>
        </article>
        <article class="reservation-stat">
          <span>Approved</span>
          <strong id="approvedRequests">01</strong>
        </article>
        <article class="reservation-stat">
          <span>Rejected</span>
          <strong id="rejectedRequests">01</strong>
        </article>
      </div>

      <div class="reservation-section-heading">
        <div>
          <h3>My Reservation Requests</h3>
          <p>View the details and current status of your requests.</p>
        </div>
        <select id="statusFilter" aria-label="Filter reservations by status">
          <option value="all">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>

      <div class="table-card">
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Room / Facility</th>
                <th>Building</th>
                <th>Date</th>
                <th>Time</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="reservationTableBody">
              <tr data-status="pending">
                <td><strong>Discussion Room</strong><small>Room 204</small></td>
                <td>Building B</td>
                <td>28 Nov 2026</td>
                <td>10:00 AM – 12:00 PM</td>
                <td>Group study</td>
                <td><span class="status-badge pending">Pending</span></td>
                <td><button class="view-button" type="button" data-view="r-1001">View</button></td>
              </tr>
              <tr data-status="approved">
                <td><strong>Seminar Room</strong><small>Room 301</small></td>
                <td>Building C</td>
                <td>02 Dec 2026</td>
                <td>01:00 PM – 03:00 PM</td>
                <td>Project presentation</td>
                <td><span class="status-badge approved">Approved</span></td>
                <td><button class="view-button" type="button" data-view="r-1002">View</button></td>
              </tr>
              <tr data-status="rejected">
                <td><strong>Auditorium</strong><small>Main Hall</small></td>
                <td>Building C</td>
                <td>20 Nov 2026</td>
                <td>02:00 PM – 04:00 PM</td>
                <td>Club meeting</td>
                <td><span class="status-badge rejected">Rejected</span></td>
                <td><button class="view-button" type="button" data-view="r-1003">View</button></td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="empty-state" id="emptyReservations" hidden>No reservation requests found for this status.</p>
      </div>

      <p class="demo-note">The displayed requests are sample frontend data. New requests are demonstrated in this browser only and are not sent to university administration.</p>
    </section>
  </main>
</div>

<div class="modal-overlay" id="reservationModal" hidden>
  <section class="reservation-modal" role="dialog" aria-modal="true" aria-labelledby="formTitle">
    <button class="modal-close" type="button" data-close aria-label="Close form">×</button>
    <p class="modal-eyebrow">CAMPUS FACILITY</p>
    <h2 id="formTitle">New Reservation Request</h2>
    <p class="modal-description">Provide the room, date, time and purpose for your request.</p>

    <form id="reservationForm">
      <label for="roomSelect">Room / Facility</label>
      <select id="roomSelect" name="room" required>
        <option value="">Select a room</option>
        <option value="Discussion Room">Discussion Room — Building B</option>
        <option value="Seminar Room">Seminar Room — Building C</option>
        <option value="Computer Lab">Computer Lab — Building B</option>
        <option value="Auditorium">Auditorium — Building C</option>
      </select>

      <div class="form-row">
        <div>
          <label for="reservationDate">Reservation Date</label>
          <input id="reservationDate" name="date" type="date" required>
        </div>
        <div>
          <label for="reservationTime">Time Slot</label>
          <select id="reservationTime" name="time" required>
            <option value="">Select time</option>
            <option>09:00 AM – 11:00 AM</option>
            <option>11:00 AM – 01:00 PM</option>
            <option>01:00 PM – 03:00 PM</option>
            <option>03:00 PM – 05:00 PM</option>
          </select>
        </div>
      </div>

      <label for="reservationPurpose">Purpose</label>
      <textarea id="reservationPurpose" name="purpose" rows="3" maxlength="250" placeholder="Explain why you need this room..." required></textarea>

      <p class="form-message" id="formMessage" role="status"></p>
      <div class="form-actions">
        <button class="secondary-button" type="button" data-close>Cancel</button>
        <button class="primary-button" type="submit">Submit Request</button>
      </div>
    </form>
  </section>
</div>

<div class="modal-overlay" id="detailsModal" hidden>
  <section class="reservation-modal details-modal" role="dialog" aria-modal="true" aria-labelledby="detailsTitle">
    <button class="modal-close" type="button" data-close-details aria-label="Close details">×</button>
    <p class="modal-eyebrow">REQUEST INFORMATION</p>
    <h2 id="detailsTitle">Reservation Details</h2>
    <div class="details-list">
      <div><span>Request ID</span><strong id="detailId"></strong></div>
      <div><span>Room / Facility</span><strong id="detailRoom"></strong></div>
      <div><span>Building</span><strong id="detailBuilding"></strong></div>
      <div><span>Date</span><strong id="detailDate"></strong></div>
      <div><span>Time</span><strong id="detailTime"></strong></div>
      <div><span>Purpose</span><strong id="detailPurpose"></strong></div>
      <div><span>Status</span><strong id="detailStatus"></strong></div>
    </div>
  </section>
</div>

<script src="js/student.js"></script>
<script src="js/reservations.js"></script>
</body>
</html>
