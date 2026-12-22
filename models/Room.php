<?php
function getAllRooms() {
    global $conn;
    return $conn->query("SELECT rooms.*, buildings.name AS building_name FROM rooms JOIN buildings ON rooms.building_id = buildings.id ORDER BY rooms.id")->fetch_all(MYSQLI_ASSOC);
}

function searchRooms($search, $type, $status) {
    global $conn;
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT rooms.*, buildings.name AS building_name FROM rooms JOIN buildings ON rooms.building_id = buildings.id
        WHERE (rooms.room_number LIKE ? OR buildings.name LIKE ?)
        AND (? = '' OR rooms.type = ?) AND (? = '' OR rooms.status = ?)
        ORDER BY rooms.id");
    $stmt->bind_param("ssssss", $like, $like, $type, $type, $status, $status);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getRoom($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT rooms.*, buildings.name AS building_name FROM rooms JOIN buildings ON rooms.building_id = buildings.id WHERE rooms.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function addRoom($room) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO rooms (room_number, building_id, floor, type, capacity, status, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siisiss", $room["room_number"], $room["building_id"], $room["floor"], $room["type"], $room["capacity"], $room["status"], $room["description"]);
    $stmt->execute();
    updateRoomCounts();
}

function updateRoom($room) {
    global $conn;
    $stmt = $conn->prepare("UPDATE rooms SET room_number = ?, building_id = ?, floor = ?, type = ?, capacity = ?, status = ?, description = ? WHERE id = ?");
    $stmt->bind_param("siisissi", $room["room_number"], $room["building_id"], $room["floor"], $room["type"], $room["capacity"], $room["status"], $room["description"], $room["id"]);
    $stmt->execute();
    updateRoomCounts();
}

function deleteRoom($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    updateRoomCounts();
}

function updateRoomCounts() {
    global $conn;
    $conn->query("UPDATE buildings SET total_rooms = (SELECT COUNT(*) FROM rooms WHERE rooms.building_id = buildings.id)");
}
