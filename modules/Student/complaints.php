<?php
require_once __DIR__ . '/../../Config/database.php';

$studentID = 1; // Temporary until the login/session module is connected.
$message = isset($_GET['notice']) ? (string)$_GET['notice'] : '';
$messageType = (isset($_GET['type']) && $_GET['type'] === 'error') ? 'error' : 'success';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $allowedCategories = [
        'Classroom', 'Washroom', 'Electricity', 'Air Conditioning',
        'Internet', 'Furniture', 'Other'
    ];

    if ($title === '' || $category === '' || $location === '' || $description === '') {
        $message = 'Please complete all required fields.';
        $messageType = 'error';
    } elseif (strlen($title) < 3 || strlen($title) > 100) {
        $message = 'Complaint title must be between 3 and 100 characters.';
        $messageType = 'error';
    } elseif (!in_array($category, $allowedCategories, true)) {
        $message = 'Please select a valid complaint category.';
        $messageType = 'error';
    } elseif (strlen($location) > 120) {
        $message = 'Location must be 120 characters or fewer.';
        $messageType = 'error';
    } elseif (strlen($description) < 10 || strlen($description) > 1000) {
        $message = 'Description must be between 10 and 1000 characters.';
        $messageType = 'error';
    } else {
        // The current database schema has no separate title or location columns.
        // Save these details together in complaintDescription.
        $fullDescription = "Title: " . $title . "\nLocation: " . $location . "\n\nDetails: " . $description;

        $insert = $conn->prepare(
            "INSERT INTO Complaints (submittedBy, faultyRoom, complaintDescription, category)
             VALUES (?, NULL, ?, ?)"
        );
        $insert->bind_param("iss", $studentID, $fullDescription, $category);

        if ($insert->execute()) {
            $message = 'Your complaint has been submitted successfully.';
        } else {
            $message = 'Your complaint could not be submitted. Please try again.';
            $messageType = 'error';
        }
        $insert->close();
    }

    header('Location: complaints.php?notice=' . urlencode($message) . '&type=' . $messageType);
    exit();
}

/* Load complaints submitted by this student. */
$complaints = [];
$stmt = $conn->prepare(
    "SELECT complaintID, complaintDescription, category, complaintStatus,
            submissionDate, resolutionNotes, resolvedAt
     FROM Complaints
     WHERE submittedBy = ?
     ORDER BY submissionDate DESC"
);
$stmt->bind_param("i", $studentID);
$stmt->execute();
$stmt->bind_result(
    $complaintID, $complaintDescription, $complaintCategory,
    $complaintStatus, $submissionDate, $resolutionNotes, $resolvedAt
);

while ($stmt->fetch()) {
    $complaints[] = [
        'complaintID' => $complaintID,
        'complaintDescription' => $complaintDescription,
        'category' => $complaintCategory,
        'complaintStatus' => $complaintStatus,
        'submissionDate' => $submissionDate,
        'resolutionNotes' => $resolutionNotes,
        'resolvedAt' => $resolvedAt
    ];
}
$stmt->close();

$totalComplaints = count($complaints);
$openComplaints = 0;
$resolvedComplaints = 0;
foreach ($complaints as $complaint) {
    if ($complaint['complaintStatus'] === 'Resolved') {
        $resolvedComplaints++;
    } else {
        $openComplaints++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Complaints</title>
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/complaints.css">
  <style>
    .complaint-history { max-width: 1000px; margin-top: 24px; }
    .complaint-history-card { background:#fff; border:1px solid #E2E8F0; border-radius:7px; padding:18px; margin-bottom:12px; }
    .complaint-history-top { display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap; }
    .complaint-history-card h4 { margin:0; color:#173B70; font-size:13px; }
    .complaint-history-card p { color:#64748B; font-size:11px; line-height:1.6; white-space:pre-line; }
    .complaint-history-meta { color:#64748B; font-size:10px; }
    .complaint-status { display:inline-block; padding:5px 9px; border-radius:20px; background:#EFF6FF; color:#1D4ED8; font-size:10px; }
    .complaint-status.resolved { background:#ECFDF3; color:#167447; }
    .complaint-status.rejected { background:#FEF2F2; color:#B42318; }
    .complaint-status.in-progress, .complaint-status.assigned { background:#FFF7ED; color:#C2410C; }
    .complaint-resolution { border-top:1px solid #E2E8F0; padding-top:10px; }
    .complaint-resolution strong { font-size:10px; color:#334155; }
    .complaint-resolution p { margin-bottom:0; }
    .complaint-summary { display:flex; gap:12px; flex-wrap:wrap; margin:0 0 16px; }
    .complaint-summary span { background:#fff; border:1px solid #E2E8F0; border-radius:6px; padding:10px 14px; color:#64748B; font-size:10px; }
    .complaint-summary strong { color:#173B70; font-size:14px; margin-left:6px; }
  </style>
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
      <a class="nav-link active" href="complaints.php">Complaints</a>
      <a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.php">My profile</a>
      <a class="nav-link logout-link" href="../../../index.php">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>Complaints</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3><p>No new notifications</p>
        </div>
      </div>
    </header>

    <section class="dashboard-content complaints-content">
      <div class="page-heading">
        <h2>Submit a Complaint</h2>
        <p>Report campus issues and track the progress of your complaint.</p>
      </div>

      <?php if ($message !== ''): ?>
        <p class="form-message <?= $messageType === 'error' ? 'error' : '' ?>" role="status" aria-live="polite"
           style="margin:0 0 14px;"><?= e($message) ?></p>
      <?php endif; ?>

      <section class="complaint-card">
        <div class="complaint-card-heading">
          <h3>Complaint Details</h3>
          <p>Provide details about the issue you experienced on campus.</p>
        </div>

        <form id="complaintForm" method="post" action="complaints.php">
          <input type="hidden" name="action" value="submit">
          <div class="form-group">
            <label for="complaintTitle">Complaint Title</label>
            <input type="text" id="complaintTitle" name="title"
              placeholder="Enter a short title for your complaint" maxlength="100" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="complaintCategory">Complaint Category</label>
              <select id="complaintCategory" name="category" required>
                <option value="">Select a category</option>
                <option value="Classroom">Classroom</option>
                <option value="Washroom">Washroom</option>
                <option value="Electricity">Electricity</option>
                <option value="Air Conditioning">Air Conditioning</option>
                <option value="Internet">Internet</option>
                <option value="Furniture">Furniture</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="form-group">
              <label for="complaintLocation">Location</label>
              <input type="text" id="complaintLocation" name="location"
                placeholder="Enter building, floor and room" maxlength="120" required>
            </div>
          </div>

          <div class="form-group">
            <label for="complaintDescription">Description</label>
            <textarea id="complaintDescription" name="description" rows="5" maxlength="1000"
              placeholder="Describe the issue in detail..." required></textarea>
            <small class="field-hint">Minimum 10 and maximum 1000 characters.</small>
          </div>

          <div class="form-actions">
            <button class="submit-complaint" type="submit">Submit Complaint</button>
            <p id="formMessage" class="form-message" role="status" aria-live="polite"></p>
          </div>
        </form>
      </section>

      <section class="complaint-history">
        <div class="page-heading">
          <h2>My Complaints</h2>
          <p>Track the status and response to your submitted complaints.</p>
        </div>
        <div class="complaint-summary">
          <span>Total Complaints <strong><?= $totalComplaints ?></strong></span>
          <span>Open / In Progress <strong><?= $openComplaints ?></strong></span>
          <span>Resolved <strong><?= $resolvedComplaints ?></strong></span>
        </div>

        <?php if (!$complaints): ?>
          <div class="complaint-history-card"><p>You have not submitted any complaints yet.</p></div>
        <?php else: ?>
          <?php foreach ($complaints as $complaint):
            $statusClass = strtolower(str_replace(' ', '-', $complaint['complaintStatus']));
            $title = 'Complaint #' . $complaint['complaintID'];
            $description = $complaint['complaintDescription'];
            if (preg_match('/^Title: (.+)$/m', $description, $matches)) {
                $title = $matches[1];
            }
          ?>
            <article class="complaint-history-card">
              <div class="complaint-history-top">
                <h4><?= e($title) ?></h4>
                <span class="complaint-status <?= e($statusClass) ?>"><?= e($complaint['complaintStatus']) ?></span>
              </div>
              <div class="complaint-history-meta">
                <?= e($complaint['category']) ?> · Submitted <?= e(date('d M Y, h:i A', strtotime($complaint['submissionDate']))) ?>
              </div>
              <p><?= e($description) ?></p>
              <?php if (!empty($complaint['resolutionNotes'])): ?>
                <div class="complaint-resolution">
                  <strong>Staff response</strong>
                  <p><?= e($complaint['resolutionNotes']) ?></p>
                  <?php if (!empty($complaint['resolvedAt'])): ?>
                    <small class="field-hint">Updated <?= e(date('d M Y, h:i A', strtotime($complaint['resolvedAt']))) ?></small>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>
    </section>
  </main>
</div>

<script src="js/student.js"></script>
<script>
const complaintForm = document.getElementById('complaintForm');
const formMessage = document.getElementById('formMessage');

complaintForm.addEventListener('submit', function(event) {
  formMessage.textContent = '';
  formMessage.classList.remove('error');

  const title = document.getElementById('complaintTitle').value.trim();
  const category = document.getElementById('complaintCategory').value;
  const location = document.getElementById('complaintLocation').value.trim();
  const description = document.getElementById('complaintDescription').value.trim();

  if (!title || !category || !location || !description) {
    event.preventDefault();
    showError('Please complete all required fields.');
  } else if (title.length < 3) {
    event.preventDefault();
    showError('Complaint title must contain at least 3 characters.');
  } else if (description.length < 10) {
    event.preventDefault();
    showError('Please describe the issue in at least 10 characters.');
  }
});

function showError(message) {
  formMessage.textContent = message;
  formMessage.classList.add('error');
}
</script>
</body>
</html>
