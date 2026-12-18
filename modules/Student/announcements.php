<?php
require_once __DIR__ . '/../../Config/database.php';

$studentID = 1;

$studentRoleID = 0;
$roleResult = $conn->query("SELECT roleID FROM Roles WHERE roleName = 'Student'");
if ($roleResult && $roleRow = $roleResult->fetch_assoc()) {
    $studentRoleID = (int) $roleRow['roleID'];
}

$announcements = [];
$stmt = $conn->prepare(
    "SELECT DISTINCT a.title, a.category, a.content, a.publishedAt
     FROM Announcements AS a
     INNER JOIN AnnouncementAudience AS aa
        ON a.announcementID = aa.announcementID
     WHERE a.announcementStatus = 'Published'
       AND aa.roleID = ?
     ORDER BY a.publishedAt DESC"
);
$stmt->bind_param("i", $studentRoleID);
$stmt->execute();
$stmt->bind_result($title, $category, $content, $publishedAt);

while ($stmt->fetch()) {
    $announcements[] = [
        'title' => $title,
        'category' => $category,
        'content' => $content,
        'publishedAt' => $publishedAt
    ];
}
$stmt->close();

$notifications = [];
$stmt = $conn->prepare(
    "SELECT notificationMessage
     FROM Notifications
     WHERE userID = ?
     ORDER BY createdAt DESC
     LIMIT 5"
);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result($notificationMessage);

while ($stmt->fetch()) {
    $notifications[] = $notificationMessage;
}
$stmt->close();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Announcements</title>
  <link rel="stylesheet" href="../../Assets/css/common.css">
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/announcements.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><h2>Campus Flow</h2><p>Student Portal</p></div>
    <nav class="side-nav" aria-label="Student navigation">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link active" href="announcements.php">Announcements</a>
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
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3>
          <?php if (count($notifications) > 0): ?>
            <?php foreach ($notifications as $notification): ?>
              <p><?php echo e($notification); ?></p>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No notifications yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <section class="dashboard-content announcements-content">
      <div class="page-heading">
        <h2>Campus Announcements</h2>
        <p>Stay updated with the latest news and notices from your campus.</p>
      </div>

      <div class="announcement-tools">
        <label class="search-box" for="announcementSearch">
          <span aria-hidden="true">⌕</span>
          <input type="search" id="announcementSearch" placeholder="Search announcements...">
        </label>
        <select id="categoryFilter" aria-label="Filter announcements by category">
          <option value="all">All Categories</option>
          <option value="events">Events</option>
          <option value="academic">Academic</option>
          <option value="maintenance">Maintenance</option>
          <option value="clubs">Clubs</option>
        </select>
      </div>

      <div class="announcement-list" id="announcementList">
        <?php foreach ($announcements as $announcement): ?>
          <?php
            $categorySlug = strtolower(trim($announcement['category']));
            $categorySlug = preg_replace('/[^a-z0-9]+/', '-', $categorySlug);
            $categoryLabel = htmlspecialchars($announcement['category'], ENT_QUOTES, 'UTF-8');
          ?>
          <article class="announcement-card" data-category="<?php echo e($categorySlug); ?>">
            <div class="announcement-topline">
              <span class="announcement-category category-<?php echo e($categorySlug); ?>"><?php echo $categoryLabel; ?></span>
              <time datetime="<?php echo e(date('Y-m-d', strtotime($announcement['publishedAt']))); ?>">
                <?php echo e(date('d M Y', strtotime($announcement['publishedAt']))); ?>
              </time>
            </div>
            <h3><?php echo e($announcement['title']); ?></h3>
            <p><?php echo e($announcement['content']); ?></p>
            <?php if ($categorySlug === 'events'): ?>
              <a href="events.php" class="announcement-link">Explore Events <span aria-hidden="true">→</span></a>
            <?php elseif ($categorySlug === 'maintenance'): ?>
              <a href="facilities-rooms.php" class="announcement-link">View Facilities <span aria-hidden="true">→</span></a>
            <?php elseif ($categorySlug === 'clubs'): ?>
              <a href="clubs.php" class="announcement-link">Browse Clubs <span aria-hidden="true">→</span></a>
            <?php else: ?>
              <span class="announcement-link announcement-link-muted">Campus Notice</span>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="empty-message" id="emptyMessage" <?php echo count($announcements) > 0 ? 'hidden' : ''; ?>>
        No announcements have been published for students yet.
      </p>
    </section>
  </main>
</div>
<script src="js/student.js"></script>
<script src="js/announcements.js"></script>
</body>
</html>
