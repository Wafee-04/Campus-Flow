<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Manage Facilities</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=facilities">Back to Facilities</a>
            </div>

            <div class="facilities-card">
                <h2 id="facilityFormTitle">Add Facility</h2>
                <p class="facilities-note">Demo only. Changes are lost when the page is refreshed.</p>
                <div id="facilityMessage"></div>

                <form id="facilityForm" class="facilities-form" novalidate>
                    <div class="facilities-form-group">
                        <label for="facilityId">Facility ID</label>
                        <input type="text" id="facilityId" placeholder="Created automatically" readonly>
                    </div>

                    <div class="facilities-form-group">
                        <label for="facilityName">Facility Name</label>
                        <input type="text" id="facilityName">
                    </div>

                    <div class="facilities-form-group">
                        <label for="facilityBuilding">Building</label>
                        <select id="facilityBuilding">
                            <option value="">Select building</option>
                        </select>
                    </div>

                    <div class="facilities-form-group">
                        <label for="facilityHours">Opening Hours</label>
                        <input type="text" id="facilityHours" placeholder="09:00 - 17:00">
                    </div>

                    <div class="facilities-form-group">
                        <label for="facilityStatus">Status</label>
                        <select id="facilityStatus"></select>
                    </div>

                    <div class="facilities-form-group">
                        <label for="facilityReservable">Reservable</label>
                        <select id="facilityReservable">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="facilities-form-group full-width">
                        <label for="facilityDescription">Description</label>
                        <textarea id="facilityDescription"></textarea>
                    </div>

                    <div class="facilities-form-actions">
                        <button type="submit" class="facilities-button">Save Facility</button>
                        <button type="button" id="facilityCancelButton"
                            class="facilities-button facilities-button-secondary">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="facilities-card">
                <h2>All Facilities</h2>
                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Facility Name</th>
                                <th>Building</th>
                                <th>Opening Hours</th>
                                <th>Reservable</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="facilityManageTableBody"></tbody>
                    </table>
                </div>
            </div>
        </main>

<script>var buildings = <?php echo json_encode($buildingList); ?>;</script>
<script src="Assets/js/facilities.js"></script>
<?php require "views/layout/footer.php"; ?>
