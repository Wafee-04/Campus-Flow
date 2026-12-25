<?php
function getBuildingList() {
    $list = [];
    foreach (getAllBuildings() as $b) {
        $list[] = ["id" => buildingCode($b["id"]), "name" => $b["name"]];
    }
    return $list;
}

function showFacilities() {
    $buildingList = getBuildingList();

    $title = "Facilities";
    $active = "facilities";
    require "views/facilities/index.php";
}

function showFacilityDetails() {
    $buildingList = getBuildingList();

    $title = "Facility Details";
    $active = "facilities";
    require "views/facilities/details.php";
}

function manageFacilities() {
    $buildingList = getBuildingList();

    $title = "Manage Facilities";
    $active = "facilities";
    require "views/facilities/manage.php";
}
