<?php
require_once "config.php";

$message = "";
$messageType = "";

// Empty form = "Add" mode
$defaults = [
    "id"          => "",
    "name"        => "",
    "location"    => "AIUB Main Campus, Kuratoli, Dhaka",
    "floors"      => "",
    "total_rooms" => "0",
    "status"      => "Active",
    "description" => ""
];
$form = $defaults;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = isset($_POST["action"]) ? $_POST["action"] : "";

    // ---------- DELETE ----------
    if ($action === "delete") {
        $id = (int) $_POST["id"];
        $stmt = $conn->prepare("DELETE FROM buildings WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $message = "Building deleted.";
        $messageType = "success";
    }

    // ---------- ADD / UPDATE ----------
    if ($action === "save") {
        $form["id"]          = trim($_POST["id"]);
        $form["name"]        = trim($_POST["name"]);
        $form["location"]    = trim($_POST["location"]);
        $form["floors"]      = trim($_POST["floors"]);
        $form["total_rooms"] = trim($_POST["total_rooms"]);
        $form["status"]      = $_POST["status"];
        $form["description"] = trim($_POST["description"]);

        if ($form["name"] === "") {
            $message = "Building name is required.";
        } elseif ($form["location"] === "") {
            $message = "Location is required.";
        } elseif (!ctype_digit($form["floors"]) || (int) $form["floors"] < 1) {
            $message = "Floors must be a whole number of 1 or more.";
        } elseif (!ctype_digit($form["total_rooms"])) {
            $message = "Total rooms must be a whole number of 0 or more.";
        } elseif ($form["status"] !== "Active" && $form["status"] !== "Inactive") {
            $message = "Invalid status.";
        }

        if ($message !== "") {
            $messageType = "error";
        } else {
            $floors = (int) $form["floors"];
            $rooms  = (int) $form["total_rooms"];

            if ($form["id"] === "") {
                $stmt = $conn->prepare(
                    "INSERT INTO buildings (name, location, floors, total_rooms, status, description)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("ssiiss", $form["name"], $form["location"], $floors, $rooms, $form["status"], $form["description"]);
                $stmt->execute();
                $stmt->close();
                $message = "Building added.";
            } else {
                $id = (int) $form["id"];
                $stmt = $conn->prepare(
                    "UPDATE buildings
                     SET name = ?, location = ?, floors = ?, total_rooms = ?, status = ?, description = ?
                     WHERE id = ?"
                );
                $stmt->bind_param("ssiissi", $form["name"], $form["location"], $floors, $rooms, $form["status"], $form["description"], $id);
                $stmt->execute();
                $stmt->close();
                $message = "Building updated.";
            }

            $messageType = "success";
            $form = $defaults; // back to "Add" mode
        }
    }
}

// ---------- LOAD A BUILDING INTO THE FORM FOR EDITING ----------
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM buildings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $form = [
            "id"          => (string) $row["id"],
            "name"        => $row["name"],
            "location"    => $row["location"],
            "floors"      => (string) $row["floors"],
            "total_rooms" => (string) $row["total_rooms"],
            "status"      => $row["status"],
            "description" => $row["description"] ?? ""
        ];
    }
}

$isEditing = ($form["id"] !== "");

// ---------- ALL BUILDINGS FOR THE TABLE ----------
$result = $conn->query("SELECT * FROM buildings ORDER BY id");
$buildings = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Buildings - Campus Flow</title>
    <link rel="stylesheet" href="../../Assets/css/common.css">
    <link rel="stylesheet" href="../../Assets/css/facilities.css">
</head>

<body>
    <div class="facilities-layout">

        <header class="facilities-navbar">
            <span class="facilities-navbar-brand">Campus Flow</span>
            <span class="facilities-navbar-title">Manage Buildings</span>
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
                <h1>Manage Buildings</h1>
                <a class="facilities-button facilities-button-secondary" href="buildings.php">Back to Buildings</a>
            </div>

            <div class="facilities-card">
                <h2><?php echo $isEditing ? "Edit Building" : "Add Building"; ?></h2>

                <?php if ($message): ?>
                    <div class="facilities-message facilities-message-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="manage-buildings.php" class="facilities-form" novalidate>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($form["id"]); ?>">

                    <div class="facilities-form-group">
                        <label for="buildingId">Building ID</label>
                        <input type="text" id="buildingId" placeholder="Created automatically" readonly
                            value="<?php echo $isEditing ? buildingCode($form["id"]) : ""; ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingName">Building Name</label>
                        <input type="text" id="buildingName" name="name"
                            value="<?php echo htmlspecialchars($form["name"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingLocation">Location</label>
                        <input type="text" id="buildingLocation" name="location"
                            value="<?php echo htmlspecialchars($form["location"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingFloors">Floors</label>
                        <input type="number" id="buildingFloors" name="floors" min="1"
                            value="<?php echo htmlspecialchars($form["floors"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingTotalRooms">Total Rooms</label>
                        <input type="number" id="buildingTotalRooms" name="total_rooms" min="0"
                            value="<?php echo htmlspecialchars($form["total_rooms"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingStatus">Status</label>
                        <select id="buildingStatus" name="status">
                            <option value="Active" <?php if ($form["status"] === "Active") echo "selected"; ?>>Active</option>
                            <option value="Inactive" <?php if ($form["status"] === "Inactive") echo "selected"; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="facilities-form-group full-width">
                        <label for="buildingDescription">Description</label>
                        <textarea id="buildingDescription" name="description"><?php echo htmlspecialchars($form["description"]); ?></textarea>
                    </div>

                    <div class="facilities-form-actions">
                        <button type="submit" class="facilities-button">Save Building</button>
                        <a href="manage-buildings.php" class="facilities-button facilities-button-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="facilities-card">
                <h2>All Buildings</h2>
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
                                <th>Actions</th>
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
                                    <td>
                                        <div class="facilities-actions">
                                            <a class="facilities-button facilities-button-small"
                                                href="manage-buildings.php?edit=<?php echo $b["id"]; ?>">Edit</a>

                                            <form method="POST" action="manage-buildings.php"
                                                onsubmit="return confirm('Delete building <?php echo buildingCode($b["id"]); ?>?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $b["id"]; ?>">
                                                <button type="submit" class="facilities-button facilities-button-danger facilities-button-small">Delete</button>
                                            </form>
                                        </div>
                                    </td>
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
