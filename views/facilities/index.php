<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Facilities</h1>
                <a class="facilities-button" href="index.php?page=manage-facilities">Manage Facilities</a>
            </div>

            <div class="facilities-card">
                <p class="facilities-note">Facilities shown are DEMO data, not official AIUB data.</p>

                <div class="facilities-toolbar">
                    <input type="text" id="facilitySearch" placeholder="Search by name or building"
                        aria-label="Search facilities">
                </div>

                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>Facility Name</th>
                                <th>Building</th>
                                <th>Opening Hours</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="facilitiesTableBody"></tbody>
                    </table>
                </div>
            </div>
        </main>

<script>var buildings = <?php echo json_encode($buildingList); ?>;</script>
<script src="Assets/js/facilities.js"></script>
<?php require "views/layout/footer.php"; ?>
