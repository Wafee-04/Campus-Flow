<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Manage Rooms</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=rooms">Back to Rooms</a>
            </div>

            <div class="facilities-card">
                <h2><?php echo $room["id"] ? "Edit Room" : "Add Room"; ?></h2>
                <p class="facilities-note"><?php echo $message; ?></p>

                <form method="post" action="index.php?page=manage-rooms" class="facilities-form">
                    <input type="hidden" name="id" value="<?php echo $room["id"]; ?>">
                    <div class="facilities-form-group">
                        <label for="roomId">Room ID</label>
                        <input type="text" id="roomId" placeholder="Created automatically" readonly
                            value="<?php echo $room["id"] ? roomCode($room["id"]) : ""; ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomNumber">Room Number</label>
                        <input type="text" id="roomNumber" name="room_number" required value="<?php echo htmlspecialchars($room["room_number"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomBuilding">Building</label>
                        <select id="roomBuilding" name="building_id" required>
                            <option value="">Select building</option>
                            <?php foreach ($buildings as $b) { ?>
                                <option value="<?php echo $b["id"]; ?>" <?php if ($room["building_id"] == $b["id"]) echo "selected"; ?>><?php echo htmlspecialchars($b["name"]); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomFloor">Floor</label>
                        <input type="number" id="roomFloor" name="floor" min="1" required value="<?php echo htmlspecialchars($room["floor"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomType">Type</label>
                        <select id="roomType" name="type" required>
                            <option value="">Select type</option>
                            <?php foreach ($roomTypes as $t) { ?>
                                <option <?php if ($room["type"] === $t) echo "selected"; ?>><?php echo $t; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomCapacity">Estimated Capacity</label>
                        <input type="number" id="roomCapacity" name="capacity" min="1" required value="<?php echo htmlspecialchars($room["capacity"]); ?>">
                    </div>

                    <div class="facilities-form-group">
                        <label for="roomStatus">Status</label>
                        <select id="roomStatus" name="status">
                            <?php foreach ($statuses as $st) { ?>
                                <option <?php if ($room["status"] === $st) echo "selected"; ?>><?php echo $st; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="facilities-form-group full-width">
                        <label for="roomDescription">Description</label>
                        <textarea id="roomDescription" name="description"><?php echo htmlspecialchars($room["description"]); ?></textarea>
                    </div>

                    <div class="facilities-form-actions">
                        <button type="submit" class="facilities-button">Save Room</button>
                        <a class="facilities-button facilities-button-secondary" href="index.php?page=manage-rooms">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="facilities-card">
                <h2>All Rooms</h2>
                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Room Number</th>
                                <th>Building</th>
                                <th>Floor</th>
                                <th>Type</th>
                                <th>Estimated Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rooms as $row) { ?>
                                <tr>
                                    <td><?php echo roomCode($row["id"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["room_number"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["building_name"]); ?></td>
                                    <td><?php echo $row["floor"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["type"]); ?></td>
                                    <td><?php echo $row["capacity"]; ?></td>
                                    <td><span class="<?php echo statusClass($row["status"]); ?>"><?php echo $row["status"]; ?></span></td>
                                    <td>
                                        <a class="facilities-button" href="index.php?page=manage-rooms&edit=<?php echo $row["id"]; ?>">Edit</a>
                                        <form method="post" action="index.php?page=manage-rooms" onsubmit="return confirm('Delete this room?')">
                                            <button type="submit" name="delete" value="<?php echo $row["id"]; ?>" class="facilities-button facilities-button-secondary">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
