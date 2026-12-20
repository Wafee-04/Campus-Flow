<?php
require_once __DIR__ . '/../../Config/database.php';

$studentID = 1; // Temporary until the login/session module is connected.
$message = isset($_GET['notice']) ? (string)$_GET['notice'] : '';
$messageType = (isset($_GET['type']) && $_GET['type'] === 'error') ? 'error' : 'success';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'report') {
    $reportType = trim($_POST['reportType'] ?? '');
    $itemName = trim($_POST['itemName'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $lfDate = trim($_POST['lfDate'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $validDate = DateTime::createFromFormat('Y-m-d', $lfDate);
    $dateIsValid = $validDate && $validDate->format('Y-m-d') === $lfDate;

    if (!in_array($reportType, ['Lost', 'Found'], true)) {
        $message = 'Please select whether the item was lost or found.';
        $messageType = 'error';
    } elseif (strlen($itemName) < 2 || strlen($itemName) > 150) {
        $message = 'Item name must be between 2 and 150 characters.';
        $messageType = 'error';
    } elseif ($location === '' || strlen($location) > 200) {
        $message = 'Please enter a location (up to 200 characters).';
        $messageType = 'error';
    } elseif (!$dateIsValid || $lfDate > date('Y-m-d')) {
        $message = 'Please select a valid date that is today or earlier.';
        $messageType = 'error';
    } elseif (strlen($description) < 5 || strlen($description) > 1000) {
        $message = 'Description must be between 5 and 1000 characters.';
        $messageType = 'error';
    } else {
        $insert = $conn->prepare(
            "INSERT INTO LostFound
             (reportType, reportedBy, itemName, itemDescription, location, lfDate)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $insert->bind_param(
            "sissss",
            $reportType,
            $studentID,
            $itemName,
            $description,
            $location,
            $lfDate
        );

        if ($insert->execute()) {
            $message = 'Your item report has been submitted successfully.';
        } else {
            $message = 'Your report could not be submitted. Please try again.';
            $messageType = 'error';
        }
        $insert->close();
    }

    header('Location: lost-found.php?notice=' . urlencode($message) . '&type=' . $messageType);
    exit();
}

/* Show open reports from the campus LostFound table. */
$items = [];
$sql = "SELECT lfID, reportType, itemName, itemDescription, location, lfDate, itemStatus
        FROM LostFound
        WHERE itemStatus = 'Open'
        ORDER BY lfDate DESC, lfID DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

$totalReports = count($items);
$lostCount = 0;
$foundCount = 0;
foreach ($items as $item) {
    if ($item['reportType'] === 'Lost') $lostCount++;
    if ($item['reportType'] === 'Found') $foundCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Lost &amp; Found</title>
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/lost-found.css">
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
      <a class="nav-link" href="reservations.php">Reservations</a>
      <a class="nav-link" href="complaints.php">Complaints</a>
      <a class="nav-link active" href="lost-found.php">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.php">My profile</a>
      <a class="nav-link logout-link" href="../../../index.php">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>Lost &amp; Found</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3>
          <p>No new notifications</p>
        </div>
      </div>
    </header>

    <section class="dashboard-content lost-found-content">
      <div class="page-heading">
        <h2>Campus Lost &amp; Found</h2>
        <p>Report lost or found items and browse reports from campus.</p>
      </div>

      <?php if ($message !== ''): ?>
        <p class="form-message <?= $messageType === 'error' ? 'error' : '' ?>" role="status" aria-live="polite">
          <?= e($message) ?>
        </p>
      <?php endif; ?>

      <section class="report-panel">
        <h3>Report an Item</h3>
        <form id="lostFoundForm" method="post" action="lost-found.php">
          <input type="hidden" name="action" value="report">
          <div class="form-row">
            <div class="form-group">
              <label for="reportType">Report Type</label>
              <select id="reportType" name="reportType" required>
                <option value="">Choose type</option>
                <option value="Lost">I lost an item</option>
                <option value="Found">I found an item</option>
              </select>
            </div>
            <div class="form-group">
              <label for="itemName">Item Name</label>
              <input id="itemName" name="itemName" type="text" minlength="2" maxlength="150"
                placeholder="e.g. Black wallet" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="itemLocation">Last Seen / Found Location</label>
              <input id="itemLocation" name="location" type="text" maxlength="200"
                placeholder="Building, floor or room" required>
            </div>
            <div class="form-group">
              <label for="itemDate">Date</label>
              <input id="itemDate" name="lfDate" type="date" max="<?= date('Y-m-d') ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label for="itemDescription">Description</label>
            <textarea id="itemDescription" name="description" rows="3" minlength="5" maxlength="1000"
              placeholder="Add a few details to identify the item..." required></textarea>
          </div>

          <button class="primary-button" type="submit">Submit Report</button>
          <p class="form-message" id="formMessage" role="status" aria-live="polite"></p>
        </form>
      </section>

      <section class="items-section">
        <div class="items-heading">
          <div>
            <h3>Reported Items</h3>
            <p>Browse currently open lost and found reports from campus.</p>
          </div>
          <div class="item-filters">
            <input id="itemSearch" type="search" placeholder="Search items..." aria-label="Search items">
            <select id="typeFilter" aria-label="Filter by report type">
              <option value="all">All Reports</option>
              <option value="Lost">Lost Items</option>
              <option value="Found">Found Items</option>
            </select>
          </div>
        </div>

        <div class="report-counts">
          <span>Open reports: <strong><?= $totalReports ?></strong></span>
          <span>Lost: <strong><?= $lostCount ?></strong></span>
          <span>Found: <strong><?= $foundCount ?></strong></span>
        </div>

        <div class="item-list" id="itemList">
          <?php foreach ($items as $item):
            $typeClass = $item['reportType'] === 'Lost' ? 'lost-tag' : 'found-tag';
          ?>
            <article class="item-card" data-type="<?= e($item['reportType']) ?>">
              <div class="item-card-top">
                <span class="item-tag <?= e($typeClass) ?>"><?= e($item['reportType']) ?></span>
                <span class="item-date"><?= e(date('d M Y', strtotime($item['lfDate']))) ?></span>
              </div>
              <h4><?= e($item['itemName']) ?></h4>
              <p><?= e($item['itemDescription'] ?: 'No additional description provided.') ?></p>
              <span class="item-location">Location: <?= e($item['location']) ?></span>
              <small class="item-status">Status: <?= e($item['itemStatus']) ?></small>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="empty-message" id="emptyMessage" <?= $totalReports > 0 ? 'hidden' : '' ?>>
          No open lost or found reports are currently available.
        </p>
      </section>
    </section>
  </main>
</div>

<script src="js/student.js"></script>
<script>
const reportForm = document.getElementById('lostFoundForm');
const itemList = document.getElementById('itemList');
const itemSearch = document.getElementById('itemSearch');
const typeFilter = document.getElementById('typeFilter');
const emptyMessage = document.getElementById('emptyMessage');
const formMessage = document.getElementById('formMessage');

function filterItems() {
  const searchText = itemSearch.value.trim().toLowerCase();
  const selectedType = typeFilter.value;
  const cards = itemList.querySelectorAll('.item-card');
  let visibleCount = 0;

  cards.forEach(card => {
    const matchesText = card.textContent.toLowerCase().includes(searchText);
    const matchesType = selectedType === 'all' || card.dataset.type === selectedType;
    card.hidden = !(matchesText && matchesType);
    if (!card.hidden) visibleCount++;
  });

  emptyMessage.hidden = visibleCount !== 0;
  if (visibleCount === 0) emptyMessage.textContent = 'No reports match your search.';
}

itemSearch.addEventListener('input', filterItems);
typeFilter.addEventListener('change', filterItems);

reportForm.addEventListener('submit', function(event) {
  formMessage.textContent = '';
  formMessage.classList.remove('error');

  const type = document.getElementById('reportType').value;
  const name = document.getElementById('itemName').value.trim();
  const location = document.getElementById('itemLocation').value.trim();
  const dateValue = document.getElementById('itemDate').value;
  const description = document.getElementById('itemDescription').value.trim();

  if (!type || !name || !location || !dateValue || !description) {
    event.preventDefault();
    showError('Please complete all required fields.');
    return;
  }

  if (name.length < 2 || description.length < 5) {
    event.preventDefault();
    showError('Please enter a valid item name and description.');
    return;
  }

  const selectedDate = new Date(dateValue + 'T00:00:00');
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  if (selectedDate > today) {
    event.preventDefault();
    showError('Please select today or an earlier date.');
  }
});

function showError(message) {
  formMessage.textContent = message;
  formMessage.classList.add('error');
}

filterItems();
</script>
</body>
</html>
