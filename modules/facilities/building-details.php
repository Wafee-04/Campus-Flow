<?php
require_once "config.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = $conn->prepare("SELECT * FROM buildings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$building = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Building Details - Campus Flow</title>
    <link rel="stylesheet" href="../../Assets/css/common.css">
    <link rel="stylesheet" href="../../Assets/css/facilities.css">
</head>

<body>
    <div class="facilities-layout">

        <header class="facilities-navbar">
            <span class="facilities-navbar-brand">Campus Flow</span>
            <span class="facilities-navbar-title">Building Details</span>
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
                <h1>Building Details</h1>
                <a class="facilities-button facilities-button-secondary" href="buildings.php">Back to Buildings</a>
            </div>

            <div class="facilities-card">
                <?php if (!$building): ?>
                    <p>Building not found.</p>
                <?php else: ?>
                    <div class="facilities-image-placeholder">Building Image Placeholder</div>
                    <dl class="facilities-details">
                        <dt>Building ID</dt><dd><?php echo buildingCode($building["id"]); ?></dd>
                        <dt>Name</dt><dd><?php echo htmlspecialchars($building["name"]); ?></dd>
                        <dt>Location</dt><dd><?php echo htmlspecialchars($building["location"]); ?></dd>
                        <dt>Floors</dt><dd><?php echo $building["floors"]; ?></dd>
                        <dt>Status</dt><dd><span class="<?php echo statusClass($building["status"]); ?>"><?php echo $building["status"]; ?></span></dd>
                        <dt>Description</dt><dd><?php echo htmlspecialchars($building["description"] ?? ""); ?></dd>
                        <dt>Total Rooms</dt><dd><?php echo $building["total_rooms"]; ?></dd>
                    </dl>
                <?php endif; ?>
            </div>
        </main>

    </div>
</body>

</html>
