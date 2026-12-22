<?php
function getAllBuildings() {
    global $conn;
    return $conn->query("SELECT * FROM buildings ORDER BY id")->fetch_all(MYSQLI_ASSOC);
}

function searchBuildings($search) {
    global $conn;
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM buildings WHERE CONCAT('B', LPAD(id, 3, '0')) LIKE ? OR name LIKE ? OR location LIKE ? ORDER BY id");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getBuilding($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM buildings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function addBuilding($name, $location, $floors, $rooms, $status, $description) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO buildings (name, location, floors, total_rooms, status, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiss", $name, $location, $floors, $rooms, $status, $description);
    $stmt->execute();
}

function updateBuilding($id, $name, $location, $floors, $rooms, $status, $description) {
    global $conn;
    $stmt = $conn->prepare("UPDATE buildings SET name = ?, location = ?, floors = ?, total_rooms = ?, status = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssiissi", $name, $location, $floors, $rooms, $status, $description, $id);
    $stmt->execute();
}

function deleteBuilding($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM buildings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
