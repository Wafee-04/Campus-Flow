<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Flow | Complaints</title>

  <!-- These paths match the Student folder structure in your screenshot. -->
  <link rel="stylesheet" href="css/student.css">
  <link rel="stylesheet" href="css/complaints.css">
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
      <a class="nav-link" href="reservations.html">Reservations</a>
      <a class="nav-link active" href="complaints.html">Complaints</a>
      <a class="nav-link" href="lost-found.html">Lost &amp; Found</a>
      <a class="nav-link profile-link" href="profile.html">My profile</a>
      <a class="nav-link logout-link" href="../../../index.html">Logout</a>
    </nav>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle" type="button"
              aria-label="Toggle navigation">☰</button>
      <h1>Complaints</h1>

      <div class="topbar-actions">
        <button class="notification-button" id="notificationButton" type="button">
          Notifications
        </button>
        <span class="role-badge">Student</span>

        <div class="notification-popover" id="notificationPopover" hidden>
          <h3>Notifications</h3>
          <p>No new notifications</p>
        </div>
      </div>
    </header>

    <section class="dashboard-content complaints-content">
      <div class="page-heading">
        <h2>Submit a Complaint</h2>
        <p>Report campus issues and track the progress of your complaint.</p>
      </div>

      <section class="complaint-card">
        <div class="complaint-card-heading">
          <h3>Complaint Details</h3>
          <p>Provide details about the issue you experienced on campus.</p>
        </div>

        <form id="complaintForm">
          <div class="form-group">
            <label for="complaintTitle">Complaint Title</label>
            <input
              type="text"
              id="complaintTitle"
              name="title"
              placeholder="Enter a short title for your complaint"
              maxlength="100"
              required
            >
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
              <input
                type="text"
                id="complaintLocation"
                name="location"
                placeholder="Enter building, floor and room"
                maxlength="120"
                required
              >
            </div>
          </div>

          <div class="form-group">
            <label for="complaintDescription">Description</label>
            <textarea
              id="complaintDescription"
              name="description"
              rows="5"
              maxlength="1000"
              placeholder="Describe the issue in detail..."
              required
            ></textarea>
            <small class="field-hint">Maximum 1000 characters.</small>
          </div>

          <div class="form-group">
            <label for="complaintAttachment">
              Attachment <span class="optional-label">(Optional)</span>
            </label>
            <input
              type="file"
              id="complaintAttachment"
              name="attachment"
              accept=".jpg,.jpeg,.png,.webp,.pdf"
            >
            <small class="field-hint">Accepted: JPG, PNG, WEBP or PDF. Maximum 5 MB.</small>
          </div>
          
          <div class="form-actions">
            <button class="submit-complaint" type="submit">Submit Complaint</button>
            <p id="formMessage" class="form-message" role="status" aria-live="polite"></p>
          </div>
        </form>
      </section>
    </section>
  </main>
</div>

<script src="js/student.js"></script>
<script src="js/complaints.js"></script>
</body>
</html>
