<?php
require_once __DIR__ . '/../../Config/database.php';

// TEMPORARY
$studentID = 1;

$studentName = "Student";
$stmt = $conn->prepare("SELECT userName FROM Users WHERE userID = ?");
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result($userName);

if ($stmt->fetch()) {
    $studentName = $userName;
}
$stmt->close();
$studentRoleID = 0;

$result = $conn->query("SELECT roleID FROM Roles WHERE roleName = 'Student'");
if ($result && $row = $result->fetch_assoc()) {
    $studentRoleID = (int) $row["roleID"];
}

function getStudentCount($conn, $sql, $studentID) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $studentID);
    $stmt->execute();
    $stmt->bind_result($total);
    $stmt->fetch();
    $stmt->close();

    return (int) $total;
}

$registeredEvents = getStudentCount(
    $conn,
    "SELECT COUNT(*) FROM EventRegistration
     WHERE userID = ? AND registrationStatus = 'Registered'",
    $studentID
);

$clubMemberships = getStudentCount(
    $conn,
    "SELECT COUNT(*) FROM ClubMemberships WHERE userID = ?",
    $studentID
);

$pendingReservations = getStudentCount(
    $conn,
    "SELECT COUNT(*) FROM Reservations
     WHERE userID = ? AND reservationStatus = 'Pending'",
    $studentID
);

$activeComplaints = getStudentCount(
    $conn,
    "SELECT COUNT(*) FROM Complaints
     WHERE submittedBy = ?
     AND complaintStatus IN ('Submitted', 'Assigned', 'In Progress')",
    $studentID
);

// Get upcoming scheduled events.
$upcomingEvents = [];

$stmt = $conn->prepare(
    "SELECT eventTitle, eventDate, eventStart, eventLocation
     FROM Events
     WHERE eventStatus = 'Scheduled' AND eventDate >= CURDATE()
     ORDER BY eventDate ASC, eventStart ASC
     LIMIT 5"
);
$stmt->execute();
$stmt->bind_result($eventTitle, $eventDate, $eventStart, $eventLocation);

while ($stmt->fetch()) {
    $upcomingEvents[] = [
        "title" => $eventTitle,
        "date" => $eventDate,
        "time" => $eventStart,
        "location" => $eventLocation
    ];
}
$stmt->close();

$announcements = [];

$stmt = $conn->prepare(
    "SELECT DISTINCT a.title, a.publishedAt
     FROM Announcements AS a
     INNER JOIN AnnouncementAudience AS aa
        ON a.announcementID = aa.announcementID
     WHERE a.announcementStatus = 'Published'
       AND aa.roleID = ?
     ORDER BY a.publishedAt DESC
     LIMIT 5"
);
$stmt->bind_param("i", $studentRoleID);
$stmt->execute();
$stmt->bind_result($announcementTitle, $publishedAt);

while ($stmt->fetch()) {
    $announcements[] = [
        "title" => $announcementTitle,
        "date" => $publishedAt
    ];
}
$stmt->close();

$notifications = [];

$stmt = $conn->prepare(
    "SELECT notificationMessage, createdAt, isRead
     FROM Notifications
     WHERE userID = ?
     ORDER BY createdAt DESC
     LIMIT 5"
);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result($notificationMessage, $notificationDate, $isRead);

while ($stmt->fetch()) {
    $notifications[] = [
        "message" => $notificationMessage,
        "date" => $notificationDate,
        "isRead" => $isRead
    ];
}
$stmt->close();

$unreadNotifications = 0;
foreach ($notifications as $notification) {
    if (!$notification["isRead"]) {
        $unreadNotifications++;
    }
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Student Dashboard</title>
  <link rel="stylesheet" href="../../Assets/css/common.css">
  <link rel="stylesheet" href="css/student.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <div class="brand">
        <h2>Campus Flow</h2>
        <p>Student Portal</p>
      </div>

      <nav class="side-nav" aria-label="Student navigation">
        <a class="nav-link active" href="index.php">Dashboard</a>
        <a class="nav-link" href="announcements.php">Announcements</a>
        <a class="nav-link" href="clubs.php">Clubs</a>
        <a class="nav-link" href="events.php">Events</a>
        <a class="nav-link" href="facilities-rooms.php">Facilities &amp; Rooms</a>
        <a class="nav-link" href="reservations.php">Reservations</a>
        <a class="nav-link" href="complaints.php">Complaints</a>
        <a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
        <a class="nav-link profile-link" href="profile.php">My profile</a>
        <a class="nav-link logout-link" href="../../index.php">Logout</a>
      </nav>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <h1>Student Dashboard</h1>
        <div class="topbar-actions">
          <button class="notification-button" id="notificationButton" type="button">
            Notifications (<?= $unreadNotifications ?>)
          </button>
          <span class="role-badge">Student</span>
          <div class="notification-popover" id="notificationPopover" hidden>
            <h3>Notifications</h3>
            <?php if (count($notifications) > 0): ?>
              <?php foreach ($notifications as $notification): ?>
                <p><?= e($notification["message"]) ?></p>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No notifications yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <section class="dashboard-content">
        <div class="welcome">
          <h2>Welcome back, <?= e($studentName) ?>!</h2>
          <p>Here’s what’s happening around your campus.</p>
        </div>

        <section class="stats-grid" aria-label="Student summary">
          <article class="stat-card">
            <p>Registered Events</p>
            <strong><?= $registeredEvents ?></strong>
          </article>
          <article class="stat-card">
            <p>Club Memberships</p>
            <strong><?= $clubMemberships ?></strong>
          </article>
          <article class="stat-card">
            <p>Pending Reservations</p>
            <strong><?= $pendingReservations ?></strong>
          </article>
          <article class="stat-card">
            <p>Active Complaints</p>
            <strong><?= $activeComplaints ?></strong>
          </article>
        </section>

        <section class="information-grid">
          <article class="info-card">
            <h3>Upcoming Events</h3>
            <ul>
              <?php if (count($upcomingEvents) > 0): ?>
                <?php foreach ($upcomingEvents as $event): ?>
                  <li>
                    <strong><?= e($event["title"]) ?></strong><br>
                    <?= e(date("d M Y", strtotime($event["date"]))) ?>
                    <?php if (!empty($event["time"])): ?>
                      at <?= e(date("h:i A", strtotime($event["time"]))) ?>
                    <?php endif; ?>
                    <?php if (!empty($event["location"])): ?>
                      — <?= e($event["location"]) ?>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li>No upcoming events available.</li>
              <?php endif; ?>
            </ul>
          </article>
          <article class="info-card">
            <h3>Recent Announcements</h3>
            <ul>
              <?php if (count($announcements) > 0): ?>
                <?php foreach ($announcements as $announcement): ?>
                  <li><?= e($announcement["title"]) ?></li>
                <?php endforeach; ?>
              <?php else: ?>
                <li>No recent announcements available.</li>
              <?php endif; ?>
            </ul>
          </article>
        </section>

        <section class="quick-access">
          <h3>Quick Access</h3>
          <div class="quick-grid">
            <a class="quick-card" href="clubs.php">Browse<br>Clubs</a>
            <a class="quick-card" href="events.php">Explore<br>Events</a>
            <a class="quick-card" href="facilities-rooms.php">Reserve a<br>Room</a>
            <a class="quick-card" href="complaints.php">Submit a<br>Complaint</a>
          </div>
        </section>
      </section>
    </main>
  </div>
  <script src="js/student.js"></script>
</body>
</html>
