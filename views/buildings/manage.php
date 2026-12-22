<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Manage Buildings</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=buildings">Back to Buildings</a>
            </div>

            <div class="facilities-card">
                <h2><?php echo $isEditing ? "Edit Building" : "Add Building"; ?></h2>

                <?php if ($message): ?>
                    <div class="facilities-message facilities-message-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?page=manage-buildings" class="facilities-form" novalidate>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($form["id"]); ?>">

                    <div class="facilities-form-group">
                        <label for="buildingId">Building ID</label>
                        <input type="text" id="buildingId" placeholder="Created automatically" readonly
                            value="<?php echo $isEditing ? buildingCode($form["id"]) : ""; ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingName">Building Name</label>
                        <input type="text" id="buildingName" name="name"
                            value="<?php echo htmlspecialchars($form["name"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingLocation">Location</label>
                        <input type="text" id="buildingLocation" name="location"
                            value="<?php echo htmlspecialchars($form["location"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingFloors">Floors</label>
                        <input type="number" id="buildingFloors" name="floors" min="1"
                            value="<?php echo htmlspecialchars($form["floors"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingTotalRooms">Total Rooms</label>
                        <input type="number" id="buildingTotalRooms" name="total_rooms" min="0"
                            value="<?php echo htmlspecialchars($form["total_rooms"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="buildingStatus">Status</label>
                        <select id="buildingStatus" name="status">
                            <option value="Active" <?php if ($form["status"] === "Active") echo "selected"; ?>>Active</option>
                            <option value="Inactive" <?php if ($form["status"] === "Inactive") echo "selected"; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="facilities-form-group full-width">
                        <label for="buildingDescription">Description</label>
                        <textarea id="buildingDescription" name="description"><?php echo htmlspecialchars($form["description"]); ?></textarea>
                    </div>

                    <div class="facilities-form-actions">
                        <button type="submit" class="facilities-button">Save Building</button>
                        <a href="index.php?page=manage-buildings" class="facilities-button facilities-button-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="facilities-card">
                <h2>All Buildings</h2>
                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Building Name</th>
                                <th>Location</th>
                                <th>Floors</th>
                                <th>Total Rooms</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($buildings) === 0): ?>
                                <tr><td colspan="7" class="facilities-empty">No buildings found.</td></tr>
                            <?php endif; ?>

                            <?php foreach ($buildings as $b): ?>
                                <tr>
                                    <td><?php echo buildingCode($b["id"]); ?></td>
                                    <td><?php echo htmlspecialchars($b["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($b["location"]); ?></td>
                                    <td><?php echo $b["floors"]; ?></td>
                                    <td><?php echo $b["total_rooms"]; ?></td>
                                    <td><span class="<?php echo statusClass($b["status"]); ?>"><?php echo $b["status"]; ?></span></td>
                                    <td>
                                        <div class="facilities-actions">
                                            <a class="facilities-button facilities-button-small"
                                                href="index.php?page=manage-buildings&edit=<?php echo $b["id"]; ?>">Edit</a>

                                            <form method="POST" action="index.php?page=manage-buildings"
                                                onsubmit="return confirm('Delete building <?php echo buildingCode($b["id"]); ?>?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $b["id"]; ?>">
                                                <button type="submit" class="facilities-button facilities-button-danger facilities-button-small">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
