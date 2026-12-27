
<?php
$adminName = $user['user_name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Campus Flow</title>

    <link rel="stylesheet" href="/CampusFlow/public/assets/css/common.css">
    <link rel="stylesheet" href="/CampusFlow/public/assets/css/admin.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Campus Flow</h2>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li>
                    <a href="/CampusFlow/public/index.php?url=admin/dashboard" class="active">
                        Dashboard
                    </a>
                </li>
                <li><a href="/CampusFlow/public/index.php?url=admin/users">User Management</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/announcements">Announcements</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/clubs">Clubs</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/events">Events</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/facilities">Facilities</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/complaints">Complaints</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </nav>
    </aside>

    <div class="dashboard-container">

        <header class="topbar">
            <div class="topbar-left">
                <h1>Dashboard</h1>
                <p>Welcome to Campus Flow Administration</p>
            </div>

            <div class="topbar-right">

                <div class="notification-wrapper">

                    <button class="notification-btn" id="notificationBtn">
                        Notifications
                        <span class="notification-count" id="notificationCount">3</span>
                    </button>

                    <div class="notification-dropdown" id="notificationDropdown">

                        <div class="notification-header">
                            <h3>Notifications</h3>
                            <button id="markAllRead">Mark All as Read</button>
                        </div>

                        <div id="notificationList"></div>

                        <div class="notification-footer">
                            <span>You're all caught up!</span>
                        </div>

                    </div>

                </div>

                <div class="admin-profile">
                    <span><?= htmlspecialchars($adminName) ?></span>
                    <a href="/CampusFlow/public/index.php?url=logout">Logout</a>
                </div>

            </div>
        </header>

        <main class="main-content">

            <section class="welcome-section">
                <h2>Welcome, <?= htmlspecialchars($adminName) ?>!</h2>
                <p>Here's what's happening across your campus today.</p>
            </section>

            <section class="stats-section">

                <div class="stat-card">
                    <h3>Total Users</h3>
                    <p class="stat-number"><?= number_format($statistics['totalUsers']) ?></p>
                </div>

                <div class="stat-card">
                    <h3>Active Events</h3>
                    <p class="stat-number"><?= number_format($statistics['activeEvents']) ?></p>
                </div>

                <div class="stat-card">
                    <h3>Announcements</h3>
                    <p class="stat-number"><?= number_format($statistics['announcements']) ?></p>
                </div>

                <div class="stat-card">
                    <h3>Pending Complaints</h3>
                    <p class="stat-number"><?= number_format($statistics['pendingComplaints']) ?></p>
                </div>

            </section>

        </main>

    </div>

    <script src="CampusFlow/public/assets/js/common.js"></script>

</body>
</html>
