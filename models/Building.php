<?php
function getAllBuildings() {
    global $conn;

    if (!$conn) {
        return readData("buildings");
    }

    return $conn->query("SELECT * FROM buildings ORDER BY id")->fetch_all(MYSQLI_ASSOC);
}

function searchBuildings($search) {
    global $conn;

    if (!$conn) {
        $found = [];
        foreach (readData("buildings") as $b) {
            if (stripos(buildingCode($b["id"]) . "|" . $b["name"] . "|" . $b["location"], $search) !== false) {
                $found[] = $b;
            }
        }
        return $found;
    }

    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM buildings WHERE CONCAT('B', LPAD(id, 3, '0')) LIKE ? OR name LIKE ? OR location LIKE ? ORDER BY id");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getBuilding($id) {
    global $conn;

    if (!$conn) {
        return findById(readData("buildings"), $id);
    }

    $stmt = $conn->prepare("SELECT * FROM buildings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function addBuilding($name, $location, $floors, $rooms, $status, $description) {
    global $conn;

    if (!$conn) {
        $all = readData("buildings");
        $all[] = ["id" => nextId($all), "name" => $name, "location" => $location, "floors" => $floors, "total_rooms" => $rooms, "status" => $status, "description" => $description];
        writeData("buildings", $all);
        return;
    }

    $stmt = $conn->prepare("INSERT INTO buildings (name, location, floors, total_rooms, status, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiss", $name, $location, $floors, $rooms, $status, $description);
    $stmt->execute();
}

function updateBuilding($id, $name, $location, $floors, $rooms, $status, $description) {
    global $conn;

    if (!$conn) {
        $all = readData("buildings");
        foreach ($all as $i => $b) {
            if ($b["id"] == $id) {
                $all[$i] = ["id" => $id, "name" => $name, "location" => $location, "floors" => $floors, "total_rooms" => $rooms, "status" => $status, "description" => $description];
            }
        }
        writeData("buildings", $all);
        return;
    }

    $stmt = $conn->prepare("UPDATE buildings SET name = ?, location = ?, floors = ?, total_rooms = ?, status = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssiissi", $name, $location, $floors, $rooms, $status, $description, $id);
    $stmt->execute();
}

function deleteBuilding($id) {
    global $conn;

    if (!$conn) {
        writeData("buildings", array_filter(readData("buildings"), fn($b) => $b["id"] != $id));
        writeData("rooms", array_filter(readData("rooms"), fn($r) => $r["building_id"] != $id));
        return;
    }

    $stmt = $conn->prepare("DELETE FROM buildings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
