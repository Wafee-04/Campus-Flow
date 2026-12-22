<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Facility Details</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=facilities">Back to Facilities</a>
            </div>

            <div class="facilities-card" id="facilityDetails"></div>
        </main>

<script>var buildings = <?php echo json_encode($buildingList); ?>;</script>
<script src="Assets/js/facilities.js"></script>
<?php require "views/layout/footer.php"; ?>
