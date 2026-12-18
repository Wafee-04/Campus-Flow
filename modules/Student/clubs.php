<?php
require_once __DIR__ . '/../../Config/database.php';

// Temporary student ID. Replace this with the login session value later.
$studentID = 1;

$message = "";

// Handle a student's request to join a club.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["joinClubID"])) {
    $clubID = (int) $_POST["joinClubID"];

    $stmt = $conn->prepare(
        "INSERT INTO ClubMemberships (userID, clubID) VALUES (?, ?)"
    );
    $stmt->bind_param("ii", $studentID, $clubID);

    if ($stmt->execute()) {
        $message = "You joined the club successfully.";
    } else {
        if ($conn->errno == 1062) {
            $message = "You are already a member of this club.";
        } else {
            $message = "Unable to join this club. Please try again.";
        }
    }
    $stmt->close();
}

// Get all clubs and check whether the current student has joined each one.
$clubs = [];

$stmt = $conn->prepare(
    "SELECT c.clubID, c.clubName, c.clubDescription, c.contactEmail,
            CASE WHEN cm.membershipID IS NULL THEN 0 ELSE 1 END AS isMember
     FROM Clubs AS c
     LEFT JOIN ClubMemberships AS cm
       ON c.clubID = cm.clubID AND cm.userID = ?
     ORDER BY c.clubName ASC"
);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result($clubID, $clubName, $clubDescription, $contactEmail, $isMember);

while ($stmt->fetch()) {
    $clubs[] = [
        "id" => $clubID,
        "name" => $clubName,
        "description" => $clubDescription,
        "email" => $contactEmail,
        "isMember" => (int) $isMember
    ];
}
$stmt->close();

// Count this student's club memberships.
$membershipCount = 0;
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM ClubMemberships WHERE userID = ?"
);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result($membershipCount);
$stmt->fetch();
$stmt->close();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Flow | Clubs</title>
<link rel="stylesheet" href="../../Assets/css/common.css">
<link rel="stylesheet" href="css/student.css">
<link rel="stylesheet" href="css/clubs.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <div class="brand"><h2>Campus Flow</h2><p>Student Portal</p></div>
  <nav class="side-nav" aria-label="Student navigation">
    <a class="nav-link" href="index.php">Dashboard</a>
    <a class="nav-link" href="announcements.php">Announcements</a>
    <a class="nav-link active" href="clubs.php">Clubs</a>
    <a class="nav-link" href="events.php">Events</a>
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
  <h1>Clubs</h1>
  <div class="topbar-actions">
    <button class="notification-button" id="notificationButton" type="button">Notifications</button>
    <span class="role-badge">Student</span>
    <div class="notification-popover" id="notificationPopover" hidden>
      <h3>Notifications</h3><p>Registration for Tech Fest is Open</p>
      <p>Campus maintenance schedule updated</p><p>Club membership applications are open</p>
    </div>
  </div>
</header>
<section class="dashboard-content clubs-content">
  <div class="clubs-heading">
    <div><h2>Explore Campus Clubs</h2><p>Discover student communities and explore membership opportunities.</p></div>
    <div class="membership-summary"><span>My Memberships</span><strong id="membershipCount"><?php echo (int) $membershipCount; ?></strong></div>
  </div>
  <div class="clubs-toolbar">
    <label class="club-search" for="clubSearch"><span aria-hidden="true">⌕</span><input id="clubSearch" type="search" placeholder="Search clubs..."></label>
    <select id="clubCategory" aria-label="Filter clubs">
      <option value="all">All Clubs</option>
    </select>
  </div>
  <?php if ($message !== ""): ?>
    <p class="clubs-note"><?php echo e($message); ?></p>
  <?php endif; ?>

  <div class="clubs-grid">
    <?php if (count($clubs) > 0): ?>
      <?php foreach ($clubs as $club): ?>
        <?php
          $symbol = strtoupper(substr($club["name"], 0, 2));
          $joined = $club["isMember"] === 1;
        ?>
        <article class="club-card"
                 data-category="all"
                 data-name="<?php echo e(strtolower($club["name"])); ?>">
          <div class="club-card-top">
            <div class="club-symbol"><?php echo e($symbol); ?></div>
            <span class="club-category">Campus Club</span>
          </div>
          <h3><?php echo e($club["name"]); ?></h3>
          <p><?php echo e($club["description"] ?: "No description has been added for this club yet."); ?></p>
          <div class="club-meta">
            <span>Student Community</span>
            <span><?php echo $joined ? "Membership active" : "Open membership"; ?></span>
          </div>
          <div class="club-actions">
            <?php if (!empty($club["email"])): ?>
              <a href="mailto:<?php echo e($club["email"]); ?>" class="club-details-link">Contact Club</a>
            <?php else: ?>
              <span class="club-details-link">Campus Club</span>
            <?php endif; ?>

            <?php if ($joined): ?>
              <button class="join-button joined" data-joined="true" type="button" disabled>Joined</button>
            <?php else: ?>
              <form method="POST">
                <input type="hidden" name="joinClubID" value="<?php echo (int) $club["id"]; ?>">
                <button class="join-button" data-joined="false" type="submit">Join Club</button>
              </form>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="clubs-empty">No clubs have been added yet.</p>
    <?php endif; ?>
  </div>
  <p class="clubs-empty" id="clubsEmpty" hidden>No clubs match your search.</p>
  
</section>
</main></div>
<script src="js/student.js"></script><script src="js/clubs.js"></script>
</body></html>
