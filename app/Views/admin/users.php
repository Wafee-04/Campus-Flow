<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Campus Flow</title>

    <link rel="stylesheet" href="/CampusFlow/public/assets/css/common.css">
    <link rel="stylesheet" href="/CampusFlow/public/assets/css/admin.css">
    <link rel="stylesheet" href="/CampusFlow/public/assets/css/users.css">

</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Campus Flow</h2>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li><a href="/CampusFlow/public/index.php?url=admin/dashboard">Dashboard</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/users" class="active">User Management</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/announcements">Announcements</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/clubs">Clubs</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/events">Events</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/facilities">Facilities</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/complaints">Complaints</a></li>
                <li><a href="/CampusFlow/public/index.php?url=admin/settings">Settings</a></li>
            </ul>
        </nav>
    </aside>

    <div class="dashboard-container">
        <header class="topbar">
            <div class="topbar-left">
                <h1>User Management</h1>
                <p>Manage student, faculty, and staff accounts.</p>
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
                    <span>Admin</span>
                </div>
            </div>
        </header>

        
<main class="main-content">

    <section class="page-heading">
        
        <button class="btn-primary">+ Add New User</button>
    </section>

    <!-- User Statistics -->
    <section class="user-stats">

        <div class="user-stat-card">
            <h3>Total Users</h3>
            <p><?= number_format($statistics['totalUsers']) ?></p>
        </div>

        <div class="user-stat-card">
            <h3>Students</h3>
            <p><?= number_format($statistics['students']) ?></p>
        </div>

        <div class="user-stat-card">
            <h3>Faculty</h3>
            <p><?= number_format($statistics['faculty']) ?></p>
        </div>

        <div class="user-stat-card">
            <h3>Staff</h3>
            <p><?= number_format($statistics['staff']) ?></p>
        </div>

    </section>

    <!-- User Table Section -->
    <section class="users-section">

        <div class="users-toolbar">
            <div class="toolbar-heading">
                <h2>All Users</h2>
                <p>View and manage registered accounts.</p>
            </div>

            

            <div class="users-filters">
                <div class="search-box">
                    <input
                    type="text"
                    placeholder="Search users..."
                    id="userSearch"
                >
                </div>

                <div class="filter-box">
                    <select id="roleFilter">
                        <option value="">All Roles</option>
                        <option value="Student">Student</option>
                        <option value="Faculty">Faculty</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Maintenance Staff">Maintenance Staff</option>
                    </select>
                </div>

                
            </div>
        </div>

        <div class="table-container">
            <table class="users-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                

                    <tbody id="userTableBody">

                        <?php foreach ($users as $row): ?>

                            <tr>
                                <td><?= htmlspecialchars($row['userName']) ?></td>

                                <td><?= htmlspecialchars($row['email']) ?></td>

                                <td><?= htmlspecialchars($row['roleName']) ?></td>

                                <td>
                                    <?= htmlspecialchars($row['departmentName'] ?? 'N/A') ?>
                                </td>

                                <td>
                                    <span class="status <?= strtolower($row['accountStatus']) ?>">
                                        <?= htmlspecialchars($row['accountStatus']) ?>
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn" data-action="view">View</button>
                                    <button class="action-btn" data-action="edit">Edit</button>
                                    <button class="action-btn" data-action="delete">Delete</button>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    

                

            </table>
        </div>

    </section>

    <div class="modal-overlay" id="userModal">
        <div class="user-modal">
            <div class="modal-header">
                <h2>User Details</h2>
                <button class="close-modal" id="closeModal">&times;</button>
                
            </div>

            <div class="modal-body">
                <div class="detail-row">
                    <span>Full Name</span>
                    <strong id="modalName"></strong>
                </div>
                <div class="detail-row">
                    <span>Email</span>
                    <strong id="modalEmail"></strong>
                </div>
                <div class="detail-row">
                    <span>Role</span>
                    <strong id="modalRole"></strong>
                </div>
                <div class="detail-row">
                    <span>Department</span>
                    <strong id="modalDepartment"></strong>
                </div>
                <div class="detail-row">
                    <span>Account Status</span>
                    <strong id="modalStatus"></strong>
                </div>
                <div class="modal-footer">
                    <button class="btn-primary" id="doneModal">Close</button>
                </div>
            </div>
        </div>
    </div>


<!-- Add New User Modal -->
<div class="modal-overlay" id="addUserModal">
    <div class="user-modal">

        <div class="modal-header">
            <h2>Add New User</h2>
            <button class="close-modal" id="closeAddModal">&times;</button>
        </div>

        <form id="addUserForm">

            <div class="modal-body">

                <div class="form-group">
                    <label for="newUserName">Full Name</label>
                    <input type="text" id="newUserName" required
                           placeholder="Enter full name">
                </div>

                <div class="form-group">
                    <label for="newUserEmail">Email Address</label>
                    <input type="email" id="newUserEmail" required
                           placeholder="Enter email address">
                </div>

                <div class="form-group">
                    <label for="newUserRole">Role</label>
                    <select id="newUserRole" required>
                        <option value="">Select Role</option>
                        <option value="Student">Student</option>
                        <option value="Faculty">Faculty</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Maintenance Staff">Maintenance Staff</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="newUserDepartment">Department</label>
                    <input type="text" id="newUserDepartment" required
                           placeholder="Enter department">
                </div>

                <div class="form-group">
                    <label for="newUserStatus">Account Status</label>
                    <select id="newUserStatus" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="newUserPassword">Password</label>
                    <input type="password" id="newUserPassword" required minlength="8"
                           placeholder="Enter password">
                </div>

                <div class="form-group">
                    <label for="confirmUserPassword">Confirm Password</label>
                    <input type="password" id="confirmUserPassword" required minlength="8"
                           placeholder="Confirm password">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary"
                        id="cancelAddUser">Cancel</button>

                <button type="submit" class="btn-primary">
                    Add User
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="editUserModal">
    <div class="user-modal">

        <div class="modal-header">
            <h2>Edit User</h2>
            <button class="close-modal" id="closeEditModal">&times;</button>
        </div>
        
        <form id="editUserForm">
            <div class="modal-body">

                <div class="form-group">
                    <label for="editUserName">Full Name</label>
                    <input type="text" id="editUserName" required>
                </div>

                <div class="form-group">
                    <label for="editUserEmail">Email Address</label>
                    <input type="email" id="editUserEmail" required>
                </div>

                <div class="form-group">
                    <label for="editUserRole">Role</label>
                    <select id="editUserRole" required>
                        <option value="Student">Student</option>
                        <option value="Faculty">Faculty</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Maintenance Staff">Maintenance Staff</option>
                    </select>                    
                </div>

                <div class="form-group">
                    <label for="editUserDepartment">Department</label>
                    <input type="text" id="editUserDepartment" required>                    
                </div>

                <div class="form-group">
                    <label for="editUserStatus">Account Status</label>
                    <select id="editUserStatus" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>

            </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary"
                            id="cancelEditUser">Cancel</button>

                    <button type="submit" class="btn-primary">
                        Save Changes
                    </button>
                </div>
            
        </form>
    </div>
</div>
</main>

    </div>
    <script src="CampusFlow/public/assets/js/users.js"></script>
</body>
</html>