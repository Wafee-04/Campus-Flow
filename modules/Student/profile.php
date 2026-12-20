<?php
require_once __DIR__ . '/../../Config/database.php';

// Temporary student ID until the login/session module is connected.
$studentID = 1;
$message = '';
$messageType = '';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateProfile'])) {
    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (strlen($fullName) < 3 || strlen($fullName) > 100) {
        $message = 'Please enter a name between 3 and 100 characters.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare('UPDATE Users SET userName = ?, email = ? WHERE userID = ?');
        if ($stmt) {
            $stmt->bind_param('ssi', $fullName, $email, $studentID);
            if ($stmt->execute()) {
                $message = 'Your profile has been updated successfully.';
                $messageType = 'success';
            } else {
                if ($stmt->errno == 1062) {
                    $message = 'This email address is already used by another account.';
                } else {
                    $message = 'Could not update your profile. Please try again.';
                }
                $messageType = 'error';
            }
            $stmt->close();
        } else {
            $message = 'Could not prepare the profile update.';
            $messageType = 'error';
        }
    }
}

$userName = '';
$userEmail = '';
$departmentName = 'Not assigned';
$roleName = 'Student';
$accountStatus = 'Unknown';
$userFound = false;

$stmt = $conn->prepare('SELECT u.userID, u.userName, u.email, u.accountStatus, r.roleName, d.departmentName FROM Users u LEFT JOIN Roles r ON u.roleID = r.roleID LEFT JOIN Department d ON u.departmentID = d.departmentID WHERE u.userID = ?');
if ($stmt) {
    $stmt->bind_param('i', $studentID);
    $stmt->execute();
    $stmt->bind_result($dbUserID, $dbUserName, $dbUserEmail, $dbAccountStatus, $dbRoleName, $dbDepartmentName);
    if ($stmt->fetch()) {
        $userFound = true;
        $studentID = $dbUserID;
        $userName = $dbUserName;
        $userEmail = $dbUserEmail;
        $accountStatus = $dbAccountStatus;
        $roleName = $dbRoleName ?: 'Student';
        $departmentName = $dbDepartmentName ?: 'Not assigned';
    }
    $stmt->close();
}

if (!$userFound && $message === '') {
    $message = 'No user record was found for the temporary student ID. Check that Users contains userID = 1.';
    $messageType = 'error';
}
$initial = $userName !== '' ? strtoupper(substr($userName, 0, 1)) : 'S';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | My Profile</title>
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/profile.css">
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
      <a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
      <a class="nav-link profile-link active" href="profile.php">My Profile</a>
      <a class="nav-link logout-link" href="../../../index.php">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>My Profile</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge"><?php echo e($roleName); ?></span>
        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3>
          <p>No new notifications</p>
        </div>
      </div>
    </header>

    <section class="dashboard-content profile-content">
      <div class="page-heading">
        <h2>My Profile</h2>
        <p>View and update your student information.</p>
      </div>

      <section class="profile-card">
        <div class="profile-summary">
          <div class="avatar" aria-hidden="true"><?php echo e($initial); ?></div>
          <div>
            <h3 id="profileNameDisplay"><?php echo e($userName ?: 'Student Name'); ?></h3>
            <p><?php echo e($roleName); ?> Account</p>
          </div>
          <span class="account-status"><?php echo e($accountStatus); ?></span>
        </div>

        <div class="section-heading">
          <div>
            <h3>Personal Information</h3>
            <p>Update the information stored in your account.</p>
          </div>
          <button type="button" class="edit-button" id="editProfileButton" <?php echo !$userFound ? 'disabled' : ''; ?>>Edit Profile</button>
        </div>

        <form id="profileForm" method="POST" action="profile.php">
          <div class="profile-grid">
            <div class="form-group">
              <label for="fullName">Full Name</label>
              <input id="fullName" name="fullName" type="text" value="<?php echo e($userName); ?>" maxlength="100" disabled required>
            </div>
            <div class="form-group">
              <label for="studentId">Student ID</label>
              <input id="studentId" name="studentId" type="text" value="<?php echo e($studentID); ?>" disabled>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input id="email" name="email" type="email" value="<?php echo e($userEmail); ?>" maxlength="150" disabled required>
            </div>
            <div class="form-group">
              <label for="department">Department</label>
              <input id="department" name="department" type="text" value="<?php echo e($departmentName); ?>" disabled>
            </div>
          </div>

          <div class="profile-actions" id="profileActions" hidden>
            <button class="save-button" type="submit" name="updateProfile" value="1">Save Changes</button>
            <button class="cancel-button" id="cancelEditButton" type="button">Cancel</button>
          </div>
          <p class="form-message <?php echo $messageType === 'error' ? 'error' : ''; ?>" id="profileMessage" role="status" aria-live="polite"><?php echo e($message); ?></p>
        </form>
      </section>
    </section>
  </main>
</div>

<script src="js/student.js"></script>
<script src="js/profile.js"></script>
</body>
</html>
