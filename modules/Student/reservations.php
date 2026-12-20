<?php
require_once __DIR__ . '/../../Config/database.php';

$studentID = 1; // Temporary until the login/session module is connected.
$message = isset($_GET['notice']) ? (string)$_GET['notice'] : '';
$messageType = (isset($_GET['type']) && $_GET['type'] === 'error') ? 'error' : 'success';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function displayTime($time) {
    return date('h:i A', strtotime($time));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $roomID = (int)($_POST['roomID'] ?? 0);
        $reservationDate = $_POST['reservationDate'] ?? '';
        $startTime = $_POST['startTime'] ?? '';
        $endTime = $_POST['endTime'] ?? '';
        $purpose = trim($_POST['purpose'] ?? '');

        if ($roomID <= 0 || $reservationDate === '' || $startTime === '' ||
            $endTime === '' || $purpose === '') {
            $message = 'Please complete all reservation fields.';
            $messageType = 'error';
        } elseif (strlen($purpose) > 500) {
            $message = 'Purpose must be 500 characters or fewer.';
            $messageType = 'error';
        } elseif ($reservationDate < date('Y-m-d')) {
            $message = 'Please select today or a future date.';
            $messageType = 'error';
        } elseif ($startTime >= $endTime) {
            $message = 'The end time must be later than the start time.';
            $messageType = 'error';
        } else {
            $roomCheck = $conn->prepare("SELECT roomStatus FROM Rooms WHERE roomID = ?");
            $roomCheck->bind_param("i", $roomID);
            $roomCheck->execute();
            $roomCheck->bind_result($roomStatus);

            if (!$roomCheck->fetch()) {
                $roomCheck->close();
                $message = 'The selected room could not be found.';
                $messageType = 'error';
            } else {
                $roomCheck->close();

                if ($roomStatus !== 'Available') {
                    $message = 'This room is not currently available.';
                    $messageType = 'error';
                } else {
                    $conflict = $conn->prepare(
                        "SELECT COUNT(*) FROM Reservations
                         WHERE roomID = ? AND reservationDate = ?
                         AND reservationStatus IN ('Pending', 'Approved')
                         AND startTime < ? AND endTime > ?"
                    );
                    $conflict->bind_param("isss", $roomID, $reservationDate, $endTime, $startTime);
                    $conflict->execute();
                    $conflict->bind_result($conflictCount);
                    $conflict->fetch();
                    $conflict->close();

                    if ($conflictCount > 0) {
                        $message = 'This room already has a pending or approved reservation during that time.';
                        $messageType = 'error';
                    } else {
                        $insert = $conn->prepare(
                            "INSERT INTO Reservations
                             (roomID, userID, reservationDate, startTime, endTime, purpose)
                             VALUES (?, ?, ?, ?, ?, ?)"
                        );
                        $insert->bind_param(
                            "iissss",
                            $roomID,
                            $studentID,
                            $reservationDate,
                            $startTime,
                            $endTime,
                            $purpose
                        );

                        if ($insert->execute()) {
                            $message = 'Your reservation request was submitted successfully.';
                        } else {
                            $message = 'The reservation request could not be submitted. Please try again.';
                            $messageType = 'error';
                        }
                        $insert->close();
                    }
                }
            }
        }

        header('Location: reservations.php?notice=' . urlencode($message) . '&type=' . $messageType);
        exit();
    }

    if ($action === 'cancel') {
        $reservationID = (int)($_POST['reservationID'] ?? 0);
        $cancel = $conn->prepare(
            "UPDATE Reservations
             SET reservationStatus = 'Cancelled'
             WHERE reservationID = ? AND userID = ? AND reservationStatus = 'Pending'"
        );
        $cancel->bind_param("ii", $reservationID, $studentID);

        if ($cancel->execute() && $cancel->affected_rows > 0) {
            $message = 'Your pending reservation request has been cancelled.';
        } else {
            $message = 'Only your pending reservation requests can be cancelled.';
            $messageType = 'error';
        }
        $cancel->close();

        header('Location: reservations.php?notice=' . urlencode($message) . '&type=' . $messageType);
        exit();
    }
}

/* Available rooms for the reservation form. */
$rooms = [];
$roomSQL = "SELECT r.roomID, r.roomNumber, r.roomType, r.capacity, b.buildingName
            FROM Rooms r
            INNER JOIN Building b ON r.buildingID = b.buildingID
            WHERE r.roomStatus = 'Available'
            ORDER BY b.buildingName, r.roomNumber";
$roomResult = $conn->query($roomSQL);
if ($roomResult) {
    while ($room = $roomResult->fetch_assoc()) {
        $rooms[] = $room;
    }
}

/* Current student's reservation requests. */
$reservations = [];
$reservationSQL = "
    SELECT rs.reservationID, rs.reservationDate, rs.startTime, rs.endTime,
           rs.purpose, rs.reservationStatus, rs.requestedAt,
           r.roomNumber, r.roomType, b.buildingName
    FROM Reservations rs
    INNER JOIN Rooms r ON rs.roomID = r.roomID
    INNER JOIN Building b ON r.buildingID = b.buildingID
    WHERE rs.userID = ?
    ORDER BY rs.requestedAt DESC
";
$stmt = $conn->prepare($reservationSQL);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result(
    $reservationID, $reservationDate, $startTime, $endTime, $purpose,
    $reservationStatus, $requestedAt, $roomNumber, $roomType, $buildingName
);

while ($stmt->fetch()) {
    $reservations[] = [
        'reservationID' => $reservationID,
        'reservationDate' => $reservationDate,
        'startTime' => $startTime,
        'endTime' => $endTime,
        'purpose' => $purpose,
        'reservationStatus' => $reservationStatus,
        'requestedAt' => $requestedAt,
        'roomNumber' => $roomNumber,
        'roomType' => $roomType,
        'buildingName' => $buildingName
    ];
}
$stmt->close();

$totalRequests = count($reservations);
$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;
foreach ($reservations as $reservation) {
    if ($reservation['reservationStatus'] === 'Pending') $pendingCount++;
    if ($reservation['reservationStatus'] === 'Approved') $approvedCount++;
    if ($reservation['reservationStatus'] === 'Rejected') $rejectedCount++;
}
?>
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
    <div class="brand"><h2>Campus Flow</h2><p>Student Portal</p></div>
    <nav class="side-nav" aria-label="Student navigation">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link" href="announcements.php">Announcements</a>
      <a class="nav-link" href="clubs.php">Clubs</a>
      <a class="nav-link" href="events.php">Events</a>
      <a class="nav-link" href="facilities-rooms.php">Facilities &amp; Rooms</a>
      <a class="nav-link active" href="reservations.php">Reservations</a>
      <a class="nav-link" href="complaints.php">Complaints</a>
      <a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.php">My profile</a>
      <a class="nav-link logout-link" href="../../../index.php">Logout</a>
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
          <p>Your reservation status is shown in the table below.</p>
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

      <?php if ($message !== ''): ?>
        <p class="form-message" role="status" style="margin:14px 0;color:<?= $messageType === 'error' ? '#B42318' : '#237647' ?>;"><?= e($message) ?></p>
      <?php endif; ?>

      <div class="reservation-stats">
        <article class="reservation-stat"><span>Total Requests</span><strong id="totalRequests"><?= str_pad((string)$totalRequests, 2, '0', STR_PAD_LEFT) ?></strong></article>
        <article class="reservation-stat"><span>Pending</span><strong id="pendingRequests"><?= str_pad((string)$pendingCount, 2, '0', STR_PAD_LEFT) ?></strong></article>
        <article class="reservation-stat"><span>Approved</span><strong id="approvedRequests"><?= str_pad((string)$approvedCount, 2, '0', STR_PAD_LEFT) ?></strong></article>
        <article class="reservation-stat"><span>Rejected</span><strong id="rejectedRequests"><?= str_pad((string)$rejectedCount, 2, '0', STR_PAD_LEFT) ?></strong></article>
      </div>

      <div class="reservation-section-heading">
        <div><h3>My Reservation Requests</h3><p>View the details and current status of your requests.</p></div>
        <select id="statusFilter" aria-label="Filter reservations by status">
          <option value="all">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
          <option value="cancelled">Cancelled</option>
        </select>
      </div>

      <div class="table-card">
        <div class="table-scroll">
          <table>
            <thead><tr>
              <th>Room / Facility</th><th>Building</th><th>Date</th><th>Time</th>
              <th>Purpose</th><th>Status</th><th>Action</th>
            </tr></thead>
            <tbody id="reservationTableBody">
            <?php foreach ($reservations as $reservation):
                $status = $reservation['reservationStatus'];
                $statusClass = strtolower($status);
                $dateLabel = date('d M Y', strtotime($reservation['reservationDate']));
                $timeLabel = displayTime($reservation['startTime']) . ' – ' . displayTime($reservation['endTime']);
            ?>
              <tr data-status="<?= e($statusClass) ?>">
                <td><strong><?= e($reservation['roomType']) ?></strong><small>Room <?= e($reservation['roomNumber']) ?></small></td>
                <td><?= e($reservation['buildingName']) ?></td>
                <td><?= e($dateLabel) ?></td>
                <td><?= e($timeLabel) ?></td>
                <td><?= e($reservation['purpose']) ?></td>
                <td><span class="status-badge <?= e($statusClass) ?>"><?= e($status) ?></span></td>
                <td>
                  <button class="view-button" type="button"
                    data-view="1"
                    data-id="<?= (int)$reservation['reservationID'] ?>"
                    data-room="<?= e($reservation['roomType'] . ' — Room ' . $reservation['roomNumber']) ?>"
                    data-building="<?= e($reservation['buildingName']) ?>"
                    data-date="<?= e($dateLabel) ?>"
                    data-time="<?= e($timeLabel) ?>"
                    data-purpose="<?= e($reservation['purpose']) ?>"
                    data-status="<?= e($status) ?>">View</button>
                  <?php if ($status === 'Pending'): ?>
                    <form method="post" action="reservations.php" style="display:inline;">
                      <input type="hidden" name="action" value="cancel">
                      <input type="hidden" name="reservationID" value="<?= (int)$reservation['reservationID'] ?>">
                      <button class="view-button" type="submit" onclick="return confirm('Cancel this pending reservation request?')">Cancel</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="empty-state" id="emptyReservations" <?= $totalRequests > 0 ? 'hidden' : '' ?>>No reservation requests found.</p>
      </div>
    </section>
  </main>
</div>

<div class="modal-overlay" id="reservationModal" hidden>
  <section class="reservation-modal" role="dialog" aria-modal="true" aria-labelledby="formTitle">
    <button class="modal-close" type="button" data-close aria-label="Close form">×</button>
    <p class="modal-eyebrow">CAMPUS FACILITY</p>
    <h2 id="formTitle">New Reservation Request</h2>
    <p class="modal-description">Select an available room, date, time and purpose for your request.</p>

    <form id="reservationForm" method="post" action="reservations.php">
      <input type="hidden" name="action" value="create">
      <label for="roomSelect">Room / Facility</label>
      <select id="roomSelect" name="roomID" required>
        <option value="">Select a room</option>
        <?php foreach ($rooms as $room): ?>
          <option value="<?= (int)$room['roomID'] ?>">
            <?= e($room['roomType']) ?> — Room <?= e($room['roomNumber']) ?> (<?= e($room['buildingName']) ?>, Capacity: <?= (int)$room['capacity'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (!$rooms): ?><p class="form-message">No available rooms are currently listed in the database.</p><?php endif; ?>

      <div class="form-row">
        <div>
          <label for="reservationDate">Reservation Date</label>
          <input id="reservationDate" name="reservationDate" type="date" min="<?= date('Y-m-d') ?>" required>
        </div>
        <div>
          <label for="startTime">Start Time</label>
          <input id="startTime" name="startTime" type="time" required>
        </div>
      </div>
      <label for="endTime">End Time</label>
      <input id="endTime" name="endTime" type="time" required>

      <label for="reservationPurpose">Purpose</label>
      <textarea id="reservationPurpose" name="purpose" rows="3" maxlength="500" placeholder="Explain why you need this room..." required></textarea>

      <p class="form-message" id="formMessage" role="status"></p>
      <div class="form-actions">
        <button class="secondary-button" type="button" data-close>Cancel</button>
        <button class="primary-button" type="submit" <?= !$rooms ? 'disabled' : '' ?>>Submit Request</button>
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
<script>
const statusFilter = document.getElementById('statusFilter');
const tableBody = document.getElementById('reservationTableBody');
const rows = Array.from(tableBody.querySelectorAll('tr'));
const emptyReservations = document.getElementById('emptyReservations');

function filterReservations() {
  const selected = statusFilter.value;
  let visible = 0;
  rows.forEach(row => {
    const matches = selected === 'all' || row.dataset.status === selected;
    row.hidden = !matches;
    if (matches) visible++;
  });
  emptyReservations.hidden = visible !== 0;
  if (visible === 0) emptyReservations.textContent = 'No reservation requests found for this status.';
}
statusFilter.addEventListener('change', filterReservations);

const reservationModal = document.getElementById('reservationModal');
const detailsModal = document.getElementById('detailsModal');
document.getElementById('newRequestButton').addEventListener('click', () => {
  reservationModal.hidden = false;
});
document.querySelectorAll('[data-close]').forEach(button => {
  button.addEventListener('click', () => { reservationModal.hidden = true; });
});
document.querySelectorAll('[data-close-details]').forEach(button => {
  button.addEventListener('click', () => { detailsModal.hidden = true; });
});

tableBody.addEventListener('click', event => {
  const button = event.target.closest('[data-view]');
  if (!button) return;
  document.getElementById('detailId').textContent = button.dataset.id;
  document.getElementById('detailRoom').textContent = button.dataset.room;
  document.getElementById('detailBuilding').textContent = button.dataset.building;
  document.getElementById('detailDate').textContent = button.dataset.date;
  document.getElementById('detailTime').textContent = button.dataset.time;
  document.getElementById('detailPurpose').textContent = button.dataset.purpose;
  document.getElementById('detailStatus').textContent = button.dataset.status;
  detailsModal.hidden = false;
});

[reservationModal, detailsModal].forEach(modal => {
  modal.addEventListener('click', event => {
    if (event.target === modal) modal.hidden = true;
  });
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') {
    reservationModal.hidden = true;
    detailsModal.hidden = true;
  }
});

document.getElementById('reservationForm').addEventListener('submit', event => {
  const start = document.getElementById('startTime').value;
  const end = document.getElementById('endTime').value;
  if (start && end && start >= end) {
    event.preventDefault();
    document.getElementById('formMessage').textContent = 'End time must be later than start time.';
  }
});
filterReservations();
</script>
</body>
</html>
