<?php
require_once __DIR__ . '/../../Config/database.php';

$studentID = 1; // Temporary until the login/session module is connected.
$message = '';
$messageType = 'success';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eventID'], $_POST['action'])) {
    $eventID = (int)$_POST['eventID'];
    $action = $_POST['action'];

    if ($eventID > 0 && ($action === 'register' || $action === 'cancel')) {
        if ($action === 'register') {
            $check = $conn->prepare(
                "SELECT eventStatus, eventDate, registrationDeadline, registrationCapacity,
                        (SELECT COUNT(*) FROM EventRegistration er
                         WHERE er.eventID = Events.eventID
                         AND er.registrationStatus = 'Registered') AS registeredTotal
                 FROM Events WHERE eventID = ?"
            );
            $check->bind_param("i", $eventID);
            $check->execute();
            $check->bind_result($eventStatus, $eventDate, $deadline, $capacity, $registeredTotal);

            if ($check->fetch()) {
                $check->close();

                if ($eventStatus !== 'Scheduled' || $eventDate < date('Y-m-d')) {
                    $message = 'This event is no longer available for registration.';
                    $messageType = 'error';
                } elseif ($deadline !== null && strtotime($deadline) < time()) {
                    $message = 'The registration deadline has passed.';
                    $messageType = 'error';
                } elseif ($capacity !== null && $registeredTotal >= $capacity) {
                    $message = 'This event has reached its registration capacity.';
                    $messageType = 'error';
                } else {
                    $save = $conn->prepare(
                        "INSERT INTO EventRegistration (eventID, userID, registrationStatus)
                         VALUES (?, ?, 'Registered')
                         ON DUPLICATE KEY UPDATE registrationStatus = 'Registered',
                                                 registrationDate = CURRENT_TIMESTAMP"
                    );
                    $save->bind_param("ii", $eventID, $studentID);
                    if ($save->execute()) {
                        $message = 'You have successfully registered for the event.';
                    } else {
                        $message = 'Registration could not be completed. Please try again.';
                        $messageType = 'error';
                    }
                    $save->close();
                }
            } else {
                $check->close();
                $message = 'Event not found.';
                $messageType = 'error';
            }
        } else {
            $cancel = $conn->prepare(
                "UPDATE EventRegistration
                 SET registrationStatus = 'Cancelled'
                 WHERE eventID = ? AND userID = ? AND registrationStatus = 'Registered'"
            );
            $cancel->bind_param("ii", $eventID, $studentID);
            if ($cancel->execute() && $cancel->affected_rows > 0) {
                $message = 'Your event registration has been cancelled.';
            } else {
                $message = 'No active registration was found for this event.';
                $messageType = 'error';
            }
            $cancel->close();
        }
    }

    header('Location: events.php' . ($message !== '' ? '?notice=' . urlencode($message) . '&type=' . urlencode($messageType) : ''));
    exit();
}

if (isset($_GET['notice'])) {
    $message = (string)$_GET['notice'];
    $messageType = isset($_GET['type']) && $_GET['type'] === 'error' ? 'error' : 'success';
}

$events = [];
$sql = "SELECT e.eventID, e.eventTitle, e.eventDetails, e.eventDate, e.eventStart,
               e.eventEnd, e.eventLocation, e.registrationDeadline,
               e.registrationCapacity,
               (SELECT COUNT(*) FROM EventRegistration er
                WHERE er.eventID = e.eventID
                AND er.registrationStatus = 'Registered') AS registeredTotal,
               (SELECT COUNT(*) FROM EventRegistration mine
                WHERE mine.eventID = e.eventID AND mine.userID = ?
                AND mine.registrationStatus = 'Registered') AS isRegistered
        FROM Events e
        WHERE e.eventStatus = 'Scheduled' AND e.eventDate >= CURDATE()
        ORDER BY e.eventDate ASC, e.eventStart ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result(
    $eventID, $eventTitle, $eventDetails, $eventDate, $eventStart,
    $eventEnd, $eventLocation, $registrationDeadline,
    $registrationCapacity, $registeredTotal, $isRegistered
);

while ($stmt->fetch()) {
    $events[] = [
        'eventID' => $eventID,
        'eventTitle' => $eventTitle,
        'eventDetails' => $eventDetails,
        'eventDate' => $eventDate,
        'eventStart' => $eventStart,
        'eventEnd' => $eventEnd,
        'eventLocation' => $eventLocation,
        'registrationDeadline' => $registrationDeadline,
        'registrationCapacity' => $registrationCapacity,
        'registeredTotal' => $registeredTotal,
        'isRegistered' => $isRegistered
    ];
}
$stmt->close();

$myRegisteredCount = 0;
foreach ($events as $event) {
    if ((int)$event['isRegistered'] > 0) {
        $myRegisteredCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Events</title>
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/events.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><h2>Campus Flow</h2><p>Student Portal</p></div>
    <nav class="side-nav" aria-label="Student navigation">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link" href="announcements.php">Announcements</a>
      <a class="nav-link" href="clubs.php">Clubs</a>
      <a class="nav-link active" href="events.php">Events</a>
      <a class="nav-link" href="facilities-rooms.php">Facilities &amp; Rooms</a>
      <a class="nav-link" href="reservations.php">Reservations</a>
      <a class="nav-link" href="complaints.php">Complaints</a>
      <a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.php">My profile</a>
      <a class="nav-link logout-link" href="../../../index.php">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>Events</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
        <div class="notification-popover" id="notificationPopover" hidden><h3>Notifications</h3><p>No event notifications are displayed here yet.</p></div>
      </div>
    </header>

    <section class="dashboard-content events-content">
      <div class="events-heading">
        <div>
          <h2>Explore Campus Events</h2>
          <p>Browse upcoming university events, view their details and manage your registrations.</p>
        </div>
        <div class="registered-summary">
          <span>My Registered Events</span>
          <strong id="registeredCount"><?= str_pad((string)$myRegisteredCount, 2, '0', STR_PAD_LEFT) ?></strong>
        </div>
      </div>

      <?php if ($message !== ''): ?>
        <p class="events-note" role="status"><?= e($message) ?></p>
      <?php endif; ?>

      <div class="events-toolbar">
        <label class="event-search" for="eventSearch">
          <span aria-hidden="true">⌕</span>
          <input type="search" id="eventSearch" placeholder="Search events..." autocomplete="off">
        </label>
        <select id="eventCategory" aria-label="Filter events by category">
          <option value="all">All Events</option>
        </select>
        <select id="registrationFilter" aria-label="Filter events by registration status">
          <option value="all">All Events</option>
          <option value="registered">Registered</option>
          <option value="not-registered">Not Registered</option>
        </select>
      </div>

      <div class="events-results">
        <h3>Upcoming Events</h3>
        <span id="resultsText">Showing <?= count($events) ?> events</span>
      </div>

      <div class="events-grid" id="eventsGrid">
        <?php foreach ($events as $event):
          $title = $event['eventTitle'];
          $description = $event['eventDetails'] ?: 'No additional event details have been provided.';
          $date = new DateTime($event['eventDate']);
          $start = date('h:i A', strtotime($event['eventStart']));
          $end = date('h:i A', strtotime($event['eventEnd']));
          $searchText = strtolower($title . ' ' . $description . ' ' . $event['eventLocation']);
          $registered = (int)$event['isRegistered'] > 0;
          $full = $event['registrationCapacity'] !== null && (int)$event['registeredTotal'] >= (int)$event['registrationCapacity'] && !$registered;
        ?>
          <article class="event-card"
            data-category="all"
            data-search="<?= e($searchText) ?>"
            data-event-id="<?= (int)$event['eventID'] ?>"
            data-registered="<?= $registered ? 'true' : 'false' ?>">
            <div class="event-banner technology-banner">
              <span>CAMPUS EVENT</span><strong>EV</strong>
            </div>
            <div class="event-card-body">
              <div class="event-date">
                <strong><?= $date->format('d') ?></strong>
                <span><?= strtoupper($date->format('M')) ?><br><?= $date->format('Y') ?></span>
              </div>
              <div class="event-main">
                <h3><?= e($title) ?></h3>
                <p><?= e($description) ?></p>
              </div>
            </div>
            <div class="event-meta">
              <span>◷ <?= e($start) ?> – <?= e($end) ?></span>
              <span>⌖ <?= e($event['eventLocation'] ?: 'Location to be announced') ?></span>
            </div>
            <div class="event-actions">
              <button class="details-button" type="button"
                data-detail="<?= (int)$event['eventID'] ?>"
                data-title="<?= e($title) ?>"
                data-description="<?= e($description) ?>"
                data-date="<?= e($date->format('d F Y')) ?>"
                data-time="<?= e($start . ' – ' . $end) ?>"
                data-location="<?= e($event['eventLocation'] ?: 'To be announced') ?>"
                data-status="<?= $registered ? 'Registered' : 'Not registered' ?>">View Details</button>
              <?php if ($registered): ?>
                <form method="post" action="events.php">
                  <input type="hidden" name="eventID" value="<?= (int)$event['eventID'] ?>">
                  <input type="hidden" name="action" value="cancel">
                  <button class="register-button registered" type="submit">Cancel Registration</button>
                </form>
              <?php elseif ($full): ?>
                <button class="register-button" type="button" disabled>Event Full</button>
              <?php else: ?>
                <form method="post" action="events.php">
                  <input type="hidden" name="eventID" value="<?= (int)$event['eventID'] ?>">
                  <input type="hidden" name="action" value="register">
                  <button class="register-button" type="submit">Register</button>
                </form>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="events-note" id="eventsEmpty" <?= count($events) > 0 ? 'hidden' : '' ?>>
        No upcoming events are currently available.
      </p>
    </section>
  </main>
</div>

<div class="modal-overlay" id="eventModal" hidden>
  <section class="event-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button class="modal-close" type="button" data-close-modal aria-label="Close details">×</button>
    <p class="modal-eyebrow">EVENT DETAILS</p>
    <h2 id="modalTitle">Event title</h2>
    <p id="modalDescription"></p>
    <div class="modal-information">
      <div><span>Date</span><strong id="modalDate"></strong></div>
      <div><span>Time</span><strong id="modalTime"></strong></div>
      <div><span>Location</span><strong id="modalLocation"></strong></div>
      <div><span>Category</span><strong id="modalCategory">Campus event</strong></div>
      <div><span>Registration</span><strong id="modalStatus"></strong></div>
    </div>
    <button class="modal-action" type="button" data-close-modal>Close</button>
  </section>
</div>

<script src="js/student.js"></script>
<script>
const searchInput = document.getElementById('eventSearch');
const categoryFilter = document.getElementById('eventCategory');
const registrationFilter = document.getElementById('registrationFilter');
const cards = Array.from(document.querySelectorAll('.event-card'));
const emptyMessage = document.getElementById('eventsEmpty');
const resultsText = document.getElementById('resultsText');

function filterEvents() {
  const term = searchInput.value.trim().toLowerCase();
  let visible = 0;
  cards.forEach(card => {
    const matches = card.dataset.search.includes(term);
    const registered = card.dataset.registered === 'true';
    const status = registrationFilter.value;
    const statusMatches = status === 'all' ||
      (status === 'registered' && registered) ||
      (status === 'not-registered' && !registered);
    card.hidden = !(matches && statusMatches);
    if (!card.hidden) visible++;
  });
  emptyMessage.hidden = visible !== 0;
  resultsText.textContent = 'Showing ' + visible + ' of ' + cards.length + ' events';
}
searchInput.addEventListener('input', filterEvents);
registrationFilter.addEventListener('change', filterEvents);

const modal = document.getElementById('eventModal');
document.querySelectorAll('[data-detail]').forEach(button => {
  button.addEventListener('click', () => {
    document.getElementById('modalTitle').textContent = button.dataset.title;
    document.getElementById('modalDescription').textContent = button.dataset.description;
    document.getElementById('modalDate').textContent = button.dataset.date;
    document.getElementById('modalTime').textContent = button.dataset.time;
    document.getElementById('modalLocation').textContent = button.dataset.location;
    document.getElementById('modalStatus').textContent = button.dataset.status;
    modal.hidden = false;
  });
});
function closeModal() { modal.hidden = true; }
document.querySelectorAll('[data-close-modal]').forEach(button => button.addEventListener('click', closeModal));
modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
document.addEventListener('keydown', event => { if (event.key === 'Escape') closeModal(); });
filterEvents();
</script>
</body>
</html>
