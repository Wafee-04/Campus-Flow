<?php
require "config.php";
require "models/Json.php";
require "models/Building.php";
require "models/Room.php";
require "controllers/BuildingController.php";
require "controllers/RoomController.php";
require "controllers/FacilityController.php";
require "controllers/ReservationController.php";

$pages = [
    "buildings" => "showBuildings",
    "building-details" => "showBuildingDetails",
    "manage-buildings" => "manageBuildings",
    "rooms" => "showRooms",
    "room-details" => "showRoomDetails",
    "manage-rooms" => "manageRooms",
    "facilities" => "showFacilities",
    "facility-details" => "showFacilityDetails",
    "manage-facilities" => "manageFacilities",
    "reservations" => "showReservations"
];

$page = isset($_GET["page"]) ? $_GET["page"] : "buildings";

if (!isset($pages[$page])) {
    $page = "buildings";
}

$pages[$page]();
