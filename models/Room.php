<?php
function getAllRooms() {
    global $conn;

    if (!$conn) {
        $buildings = readData("buildings");
        $all = [];
        foreach (readData("rooms") as $r) {
            $building = findById($buildings, $r["building_id"]);
            $r["building_name"] = $building ? $building["name"] : "";
            $all[] = $r;
        }
        return $all;
    }

    return $conn->query("SELECT rooms.*, buildings.name AS building_name FROM rooms JOIN buildings ON rooms.building_id = buildings.id ORDER BY rooms.id")->fetch_all(MYSQLI_ASSOC);
}

function searchRooms($search, $type, $status) {
    global $conn;

    if (!$conn) {
        $found = [];
        foreach (getAllRooms() as $r) {
            if (($search === "" || stripos($r["room_number"] . "|" . $r["building_name"], $search) !== false)
                && ($type === "" || $r["type"] === $type)
                && ($status === "" || $r["status"] === $status)) {
                $found[] = $r;
            }
        }
        return $found;
    }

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

    if (!$conn) {
        return findById(getAllRooms(), $id);
    }

    $stmt = $conn->prepare("SELECT rooms.*, buildings.name AS building_name FROM rooms JOIN buildings ON rooms.building_id = buildings.id WHERE rooms.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function addRoom($room) {
    global $conn;

    if (!$conn) {
        $all = readData("rooms");
        $room["id"] = nextId($all);
        $all[] = $room;
        writeData("rooms", $all);
        updateRoomCounts();
        return;
    }

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, building_id, floor, type, capacity, status, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siisiss", $room["room_number"], $room["building_id"], $room["floor"], $room["type"], $room["capacity"], $room["status"], $room["description"]);
    $stmt->execute();
    updateRoomCounts();
}

function updateRoom($room) {
    global $conn;

    if (!$conn) {
        $all = readData("rooms");
        foreach ($all as $i => $r) {
            if ($r["id"] == $room["id"]) {
                $all[$i] = $room;
            }
        }
        writeData("rooms", $all);
        updateRoomCounts();
        return;
    }

    $stmt = $conn->prepare("UPDATE rooms SET room_number = ?, building_id = ?, floor = ?, type = ?, capacity = ?, status = ?, description = ? WHERE id = ?");
    $stmt->bind_param("siisissi", $room["room_number"], $room["building_id"], $room["floor"], $room["type"], $room["capacity"], $room["status"], $room["description"], $room["id"]);
    $stmt->execute();
    updateRoomCounts();
}

function deleteRoom($id) {
    global $conn;

    if (!$conn) {
        writeData("rooms", array_filter(readData("rooms"), fn($r) => $r["id"] != $id));
        updateRoomCounts();
        return;
    }

    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    updateRoomCounts();
}

function updateRoomCounts() {
    global $conn;

    if (!$conn) {
        $rooms = readData("rooms");
        $all = readData("buildings");
        foreach ($all as $i => $b) {
            $all[$i]["total_rooms"] = count(array_filter($rooms, fn($r) => $r["building_id"] == $b["id"]));
        }
        writeData("buildings", $all);
        return;
    }

    $conn->query("UPDATE buildings SET total_rooms = (SELECT COUNT(*) FROM rooms WHERE rooms.building_id = buildings.id)");
}
