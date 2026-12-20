<?php
require_once "config.php";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

if ($search === "") {
    $result = $conn->query("SELECT * FROM buildings ORDER BY id");
} else {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT * FROM buildings
         WHERE CONCAT('B', LPAD(id, 3, '0')) LIKE ? OR name LIKE ? OR location LIKE ?
         ORDER BY id"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
}

$buildings = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buildings - Campus Flow</title>
    <link rel="stylesheet" href="../../Assets/css/common.css">
    <link rel="stylesheet" href="../../Assets/css/facilities.css">
</head>

<body>
    <div class="facilities-layout">

        <header class="facilities-navbar">
            <span class="facilities-navbar-brand">Campus Flow</span>
            <span class="facilities-navbar-title">Buildings</span>
            <span class="facilities-navbar-user">Demo User</span>
        </header>

        <aside class="facilities-sidebar">
            <ul>
                <li><a href="#">Overview</a></li>
                <li><a href="buildings.php" class="active">Buildings</a></li>
                <li><a href="rooms.html">Rooms</a></li>
                <li><a href="facilities.html">Facilities</a></li>
                <li><a href="reservations.html">Reservations</a></li>
            </ul>
        </aside>

        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Buildings</h1>
                <a class="facilities-button" href="manage-buildings.php">Manage Buildings</a>
            </div>

            <div class="facilities-card">
                <form method="GET" class="facilities-toolbar">
                    <label for="searchInput" class="facilities-note">Search:</label>
                    <input type="text" id="searchInput" name="search" placeholder="Search by ID, name or location"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="facilities-button facilities-button-small">Search</button>
                </form>

                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Building Name</th>
                                <th>Location</th>
                                <th>Floors</th>
                                <th>Total Rooms</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($buildings) === 0): ?>
                                <tr><td colspan="7" class="facilities-empty">No buildings found.</td></tr>
                            <?php endif; ?>

                            <?php foreach ($buildings as $b): ?>
                                <tr>
                                    <td><?php echo buildingCode($b["id"]); ?></td>
                                    <td><?php echo htmlspecialchars($b["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($b["location"]); ?></td>
                                    <td><?php echo $b["floors"]; ?></td>
                                    <td><?php echo $b["total_rooms"]; ?></td>
                                    <td><span class="<?php echo statusClass($b["status"]); ?>"><?php echo $b["status"]; ?></span></td>
                                    <td><a class="facilities-button facilities-button-small" href="building-details.php?id=<?php echo $b["id"]; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

    </div>
</body>

</html>
