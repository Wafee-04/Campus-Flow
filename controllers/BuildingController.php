<?php
function showBuildings() {
    $search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

    $buildings = $search === "" ? getAllBuildings() : searchBuildings($search);

    $title = "Buildings";
    $active = "buildings";
    require "views/buildings/index.php";
}

function showBuildingDetails() {
    $id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
    $building = getBuilding($id);

    $title = "Building Details";
    $active = "buildings";
    require "views/buildings/details.php";
}

function manageBuildings() {
    $message = "";
    $messageType = "";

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

        if ($action === "delete") {
            $id = (int) $_POST["id"];
            deleteBuilding($id);
            $message = "Building deleted.";
            $messageType = "success";
        }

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
                    addBuilding($form["name"], $form["location"], $floors, $rooms, $form["status"], $form["description"]);
                    $message = "Building added.";
                } else {
                    $id = (int) $form["id"];
                    updateBuilding($id, $form["name"], $form["location"], $floors, $rooms, $form["status"], $form["description"]);
                    $message = "Building updated.";
                }

                $messageType = "success";
                $form = $defaults;
            }
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["edit"])) {
        $id = (int) $_GET["edit"];
        $row = getBuilding($id);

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

    $buildings = getAllBuildings();

    $title = "Manage Buildings";
    $active = "buildings";
    require "views/buildings/manage.php";
}
