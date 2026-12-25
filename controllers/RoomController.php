<?php
function showRooms() {
    global $roomTypes, $statuses;

    $search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
    $type = isset($_GET["type"]) ? $_GET["type"] : "";
    $status = isset($_GET["status"]) ? $_GET["status"] : "";

    $rooms = searchRooms($search, $type, $status);

    $title = "Rooms";
    $active = "rooms";
    require "views/rooms/index.php";
}

function showRoomDetails() {
    global $roomTypes, $statuses;

    $id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
    $room = getRoom($id);

    $title = "Room Details";
    $active = "rooms";
    require "views/rooms/details.php";
}

function manageRooms() {
    global $roomTypes, $statuses;

    $message = "";
    $room = ["id" => 0, "room_number" => "", "building_id" => 0, "floor" => "", "type" => "", "capacity" => "", "status" => "Active", "description" => ""];
    if (isset($_POST["delete"])) {
        $id = (int)$_POST["delete"];
        deleteRoom($id);
        $message = "Room deleted.";
    } elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
        $room["id"] = (int)$_POST["id"];
        $room["room_number"] = trim($_POST["room_number"]);
        $room["building_id"] = (int)$_POST["building_id"];
        $room["floor"] = (int)$_POST["floor"];
        $room["type"] = $_POST["type"];
        $room["capacity"] = (int)$_POST["capacity"];
        $room["status"] = $_POST["status"];
        $room["description"] = trim($_POST["description"]);

        $building = getBuilding($room["building_id"]);

        if ($room["room_number"] === "" || !$building || !in_array($room["type"], $roomTypes) || !in_array($room["status"], $statuses) || $room["capacity"] < 1) {
            $message = "Please fill in all fields correctly.";
        } elseif ($room["floor"] < 1 || $room["floor"] > $building["floors"]) {
            $message = "Floor must be between 1 and " . $building["floors"] . ".";
        } else {
            if ($room["id"]) {
                updateRoom($room);
            } else {
                addRoom($room);
            }
            header("Location: index.php?page=manage-rooms");
            exit;
        }
    } elseif (isset($_GET["edit"])) {
        $id = (int)$_GET["edit"];
        $found = getRoom($id);
        if ($found) {
            $room = $found;
        }
    }

    $buildings = getAllBuildings();
    $rooms = getAllRooms();

    $title = "Manage Rooms";
    $active = "rooms";
    require "views/rooms/manage.php";
}
