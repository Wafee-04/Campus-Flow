<?php
require_once __DIR__ . '/../../Config/database.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$items = [];
$sql = "
    SELECT
        'facility' AS itemType,
        f.facilityID AS itemID,
        f.facilityName AS itemName,
        f.facilityDescription AS itemDescription,
        f.facilityStatus AS itemStatus,
        r.roomNumber,
        r.floor,
        r.capacity,
        r.roomType,
        b.buildingName,
        (
            SELECT GROUP_CONCAT(
                CASE WHEN h.isClosed = 1 THEN CONCAT(h.dayOfWeek, ': Closed')
                     ELSE CONCAT(h.dayOfWeek, ': ', TIME_FORMAT(h.opensAt, '%h:%i %p'),
                                 ' - ', TIME_FORMAT(h.closesAt, '%h:%i %p'))
                END
                ORDER BY FIELD(h.dayOfWeek, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')
                SEPARATOR '; '
            )
            FROM FacilityOpeningHours h
            WHERE h.facilityID = f.facilityID
        ) AS openingHours
    FROM CampusFacility f
    LEFT JOIN Rooms r ON f.roomID = r.roomID
    LEFT JOIN Building b ON r.buildingID = b.buildingID

    UNION ALL

    SELECT
        'room' AS itemType,
        r.roomID AS itemID,
        CONCAT(r.roomType, ' - ', r.roomNumber) AS itemName,
        CONCAT('Room ', r.roomNumber, ', floor ', r.floor,
               '. Capacity: ', r.capacity, ' people.') AS itemDescription,
        r.roomStatus AS itemStatus,
        r.roomNumber,
        r.floor,
        r.capacity,
        r.roomType,
        b.buildingName,
        NULL AS openingHours
    FROM Rooms r
    INNER JOIN Building b ON r.buildingID = b.buildingID
    WHERE NOT EXISTS (
        SELECT 1 FROM CampusFacility f WHERE f.roomID = r.roomID
    )
    ORDER BY buildingName, itemName
";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

$totalCount = count($items);
$availableCount = 0;
$buildings = [];
foreach ($items as $item) {
    if ($item['itemStatus'] === 'Available') {
        $availableCount++;
    }
    if (!empty($item['buildingName']) && !in_array($item['buildingName'], $buildings, true)) {
        $buildings[] = $item['buildingName'];
    }
}
sort($buildings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Flow | Facilities &amp; Rooms</title>
<link rel="stylesheet" href="css/student.css">
<link rel="stylesheet" href="css/facilities.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
<div class="brand"><h2>Campus Flow</h2><p>Student Portal</p></div>
<nav class="side-nav" aria-label="Student navigation">
<a class="nav-link" href="index.php">Dashboard</a>
<a class="nav-link" href="announcements.php">Announcements</a>
<a class="nav-link" href="clubs.php">Clubs</a>
<a class="nav-link" href="events.php">Events</a>
<a class="nav-link active" href="facilities-rooms.php">Facilities &amp; Rooms</a>
<a class="nav-link" href="reservations.php">Reservations</a>
<a class="nav-link" href="complaints.php">Complaints</a>
<a class="nav-link" href="lost-found.php">Lost &amp; Found</a>
<a class="nav-link profile-link" href="profile.php">My profile</a>
<a class="nav-link logout-link" href="../../../index.php">Logout</a>
</nav>
</aside>
<main class="main-area">
<header class="topbar">
<h1>Facilities &amp; Rooms</h1>
<div class="topbar-actions">
<button class="notification-button" id="notificationButton" type="button">Notifications</button>
<span class="role-badge">Student</span>
<div class="notification-popover" id="notificationPopover" hidden>
<h3>Notifications</h3><p>No new notifications.</p>
</div>
</div>
</header>

<section class="dashboard-content facilities-content">
<div class="facilities-heading">
<h2>Explore Campus Facilities</h2>
<p>Find campus facilities and check room information, availability and operating hours.</p>
</div>

<div class="facility-summary">
<article class="facility-stat"><span class="stat-icon">⌂</span><div><strong id="totalCount"><?= str_pad((string)$totalCount, 2, '0', STR_PAD_LEFT) ?></strong><span>Facilities &amp; Rooms</span></div></article>
<article class="facility-stat"><span class="stat-icon">✓</span><div><strong id="availableCount"><?= str_pad((string)$availableCount, 2, '0', STR_PAD_LEFT) ?></strong><span>Currently Available</span></div></article>
<article class="facility-stat"><span class="stat-icon">◷</span><div><strong>See details</strong><span>Opening hours vary by facility</span></div></article>
</div>

<div class="facilities-toolbar">
<label class="facility-search" for="facilitySearch"><span>⌕</span><input id="facilitySearch" type="search" placeholder="Search facilities or rooms..."></label>
<select id="buildingFilter" aria-label="Filter by building">
<option value="all">All Buildings</option>
<?php foreach ($buildings as $building): ?>
<option value="<?= e(strtolower($building)) ?>"><?= e($building) ?></option>
<?php endforeach; ?>
</select>
<select id="availabilityFilter" aria-label="Filter by availability">
<option value="all">All Availability</option>
<option value="available">Available</option>
<option value="unavailable">Unavailable</option>
<option value="maintenance">Under Maintenance</option>
</select>
</div>

<div class="section-heading"><div><h3>Campus Facilities &amp; Rooms</h3><p id="resultsText">Showing <?= $totalCount ?> facilities and rooms</p></div></div>

<div class="facilities-grid" id="facilitiesGrid">
<?php foreach ($items as $item):
    $status = $item['itemStatus'];
    $statusClass = $status === 'Available' ? 'available' : ($status === 'Unavailable' ? 'unavailable' : 'maintenance');
    $building = $item['buildingName'] ?: 'Building not specified';
    $hours = $item['openingHours'] ?: 'Opening hours not provided';
    $search = strtolower($item['itemName'] . ' ' . $item['itemDescription'] . ' ' . $building . ' ' . ($item['roomNumber'] ?? ''));
    $features = [];
    if ($item['roomType']) $features[] = $item['roomType'];
    if ($item['capacity']) $features[] = 'Capacity: ' . $item['capacity'];
    if ($item['floor'] !== null) $features[] = 'Floor: ' . $item['floor'];
?>
<article class="facility-card"
 data-building="<?= e(strtolower($building)) ?>"
 data-status="<?= e($statusClass) ?>"
 data-search="<?= e($search) ?>">
<div class="card-top">
<span class="facility-icon"><?= $item['itemType'] === 'room' ? '▣' : '▤' ?></span>
<span class="status <?= e($statusClass) ?>"><?= e($status) ?></span>
</div>
<small><?= $item['itemType'] === 'room' ? 'Room' : 'Campus Facility' ?></small>
<h3><?= e($item['itemName']) ?></h3>
<p><?= e($item['itemDescription'] ?: 'No description has been provided.') ?></p>
<div class="facility-meta">
<span>⌖ <?= e($building) ?><?= $item['roomNumber'] ? ' · Room ' . e($item['roomNumber']) : '' ?></span>
<?php if ($item['floor'] !== null): ?><span>Floor <?= e($item['floor']) ?></span><?php endif; ?>
</div>
<button type="button" class="facility-detail-button"
 data-name="<?= e($item['itemName']) ?>"
 data-type="<?= $item['itemType'] === 'room' ? 'Room' : 'Campus Facility' ?>"
 data-description="<?= e($item['itemDescription'] ?: 'No description available.') ?>"
 data-building="<?= e($building) ?>"
 data-hours="<?= e($hours) ?>"
 data-status="<?= e($status) ?>"
 data-features="<?= e($features ? implode(', ', $features) : 'Not specified') ?>"
 data-contact="<?= e($item['contactEmail'] ?? '') ?>">View Details <span>→</span></button>
</article>
<?php endforeach; ?>
</div>

<p class="facilities-empty" id="facilitiesEmpty" <?= $totalCount ? 'hidden' : '' ?>>No facilities or rooms have been added to the database yet.</p>
</section>
</main>
</div>

<div class="facility-modal" id="facilityModal" hidden>
<div class="modal-backdrop" data-close></div>
<section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
<button class="modal-close" type="button" aria-label="Close" data-close>×</button>
<small id="modalType">Facility</small>
<h2 id="modalTitle"></h2>
<p id="modalDescription"></p>
<div class="modal-grid">
<div><span>Building</span><strong id="modalBuilding"></strong></div>
<div><span>Opening Hours</span><strong id="modalHours"></strong></div>
<div><span>Availability</span><strong id="modalStatus"></strong></div>
<div><span>Room Details</span><strong id="modalFeatures"></strong></div>
<div id="contactRow" hidden><span>Contact</span><strong id="modalContact"></strong></div>
</div>
<a class="reserve-link" href="reservations.php">Go to Reservations <span>→</span></a>
</section>
</div>

<script src="js/student.js"></script>
<script>
const facilityCards = Array.from(document.querySelectorAll('.facility-card'));
const searchBox = document.getElementById('facilitySearch');
const buildingSelect = document.getElementById('buildingFilter');
const availabilitySelect = document.getElementById('availabilityFilter');
const emptyState = document.getElementById('facilitiesEmpty');
const resultsText = document.getElementById('resultsText');

function filterFacilities() {
  const term = searchBox.value.trim().toLowerCase();
  let shown = 0;
  facilityCards.forEach(card => {
    const buildingMatch = buildingSelect.value === 'all' || card.dataset.building === buildingSelect.value;
    const filter = availabilitySelect.value;
    const statusMatch = filter === 'all' ||
      (filter === 'available' && card.dataset.status === 'available') ||
      (filter === 'unavailable' && card.dataset.status === 'unavailable') ||
      (filter === 'maintenance' && card.dataset.status === 'maintenance');
    const match = card.dataset.search.includes(term) && buildingMatch && statusMatch;
    card.hidden = !match;
    if (match) shown++;
  });
  emptyState.hidden = shown !== 0;
  resultsText.textContent = 'Showing ' + shown + ' of ' + facilityCards.length + ' facilities and rooms';
}
searchBox.addEventListener('input', filterFacilities);
buildingSelect.addEventListener('change', filterFacilities);
availabilitySelect.addEventListener('change', filterFacilities);

const modal = document.getElementById('facilityModal');
document.querySelectorAll('.facility-detail-button').forEach(button => {
  button.addEventListener('click', () => {
    document.getElementById('modalTitle').textContent = button.dataset.name;
    document.getElementById('modalType').textContent = button.dataset.type;
    document.getElementById('modalDescription').textContent = button.dataset.description;
    document.getElementById('modalBuilding').textContent = button.dataset.building;
    document.getElementById('modalHours').textContent = button.dataset.hours;
    document.getElementById('modalStatus').textContent = button.dataset.status;
    document.getElementById('modalFeatures').textContent = button.dataset.features;
    const contactRow = document.getElementById('contactRow');
    contactRow.hidden = !button.dataset.contact;
    document.getElementById('modalContact').textContent = button.dataset.contact;
    modal.hidden = false;
  });
});
function closeFacilityModal() { modal.hidden = true; }
document.querySelectorAll('[data-close]').forEach(element => element.addEventListener('click', closeFacilityModal));
document.addEventListener('keydown', event => { if (event.key === 'Escape') closeFacilityModal(); });
filterFacilities();
</script>
</body>
</html>
