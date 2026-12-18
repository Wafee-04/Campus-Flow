<?php
$conn = new mysqli("localhost", "root", "", "campus_flow");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function buildingCode($id) {
    return "B" . str_pad($id, 3, "0", STR_PAD_LEFT);
}


function statusClass($status) {
    if ($status === "Active") {
        return "facilities-status facilities-status-green";
    }
    return "facilities-status facilities-status-gray";
}
?>
