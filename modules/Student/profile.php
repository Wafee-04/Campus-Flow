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
      <a class="nav-link" href="index.html">Dashboard</a>
      <a class="nav-link" href="announcements.html">Announcements</a>
      <a class="nav-link" href="clubs.html">Clubs</a>
      <a class="nav-link" href="events.html">Events</a>
      <a class="nav-link" href="facilities-rooms.html">Facilities &amp; Rooms</a>
      <a class="nav-link" href="reservations.html">Reservations</a>
      <a class="nav-link" href="complaints.html">Complaints</a>
      <a class="nav-link" href="lost-found.html">Lost &amp; Found</a>
      <a class="nav-link profile-link active" href="profile.html">My Profile</a>
      <a class="nav-link logout-link" href="../../../index.html">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
      <h1>My Profile</h1>
      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">Notifications</button>
        <span class="role-badge">Student</span>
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
          <div class="avatar" aria-hidden="true">S</div>
          <div>
            <h3 id="profileNameDisplay">Student Name</h3>
            <p>Student Account</p>
          </div>
          <span class="account-status">Active</span>
        </div>

        <div class="section-heading">
          <div>
            <h3>Personal Information</h3>
            <p>Keep your contact and academic details up to date.</p>
          </div>
          <button type="button" class="edit-button" id="editProfileButton">Edit Profile</button>
        </div>

        <form id="profileForm">
          <div class="profile-grid">
            <div class="form-group">
              <label for="fullName">Full Name</label>
              <input id="fullName" name="fullName" type="text" value="Student Name" maxlength="80" disabled required>
            </div>
            <div class="form-group">
              <label for="studentId">Student ID</label>
              <input id="studentId" name="studentId" type="text" placeholder="Enter student ID" disabled>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input id="email" name="email" type="email" placeholder="Enter university email" disabled required>
            </div>
            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input id="phone" name="phone" type="tel" placeholder="Enter phone number" maxlength="20" disabled>
            </div>
            <div class="form-group">
              <label for="department">Department</label>
              <input id="department" name="department" type="text" value="Computer Science &amp; Engineering" disabled>
            </div>
            <div class="form-group">
              <label for="semester">Current Semester</label>
              <input id="semester" name="semester" type="text" placeholder="Enter current semester" disabled>
            </div>
          </div>

          <div class="profile-actions" id="profileActions" hidden>
            <button class="save-button" type="submit">Save Changes</button>
            <button class="cancel-button" id="cancelEditButton" type="button">Cancel</button>
          </div>
          <p class="form-message" id="profileMessage" role="status" aria-live="polite"></p>
        </form>
      </section>
    </section>
  </main>
</div>

<script src="js/student.js"></script>
<script src="js/profile.js"></script>
</body>
</html>
