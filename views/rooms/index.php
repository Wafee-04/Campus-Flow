<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Rooms</h1>
                <a class="facilities-button" href="index.php?page=manage-rooms">Manage Rooms</a>
            </div>

            <div class="facilities-card">
                <form method="get" class="facilities-toolbar">
                    <input type="hidden" name="page" value="rooms">
                    <input type="text" name="search" placeholder="Search by room number or building"
                        aria-label="Search rooms" value="<?php echo htmlspecialchars($search); ?>">
                    <select name="type" aria-label="Filter by type">
                        <option value="">All Types</option>
                        <?php foreach ($roomTypes as $t) { ?>
                            <option <?php if ($type === $t) echo "selected"; ?>><?php echo $t; ?></option>
                        <?php } ?>
                    </select>
                    <select name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $st) { ?>
                            <option <?php if ($status === $st) echo "selected"; ?>><?php echo $st; ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit" class="facilities-button">Search</button>
                </form>

                <div class="facilities-table-wrapper">
                    <table class="facilities-table">
                        <thead>
                            <tr>
                                <th>Room Number</th>
                                <th>Building</th>
                                <th>Floor</th>
                                <th>Type</th>
                                <th>Estimated Capacity</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($rooms) === 0) { ?>
                                <tr><td colspan="7">No rooms found.</td></tr>
                            <?php } ?>
                            <?php foreach ($rooms as $row) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["room_number"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["building_name"]); ?></td>
                                    <td><?php echo $row["floor"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["type"]); ?></td>
                                    <td><?php echo $row["capacity"]; ?></td>
                                    <td><span class="<?php echo statusClass($row["status"]); ?>"><?php echo $row["status"]; ?></span></td>
                                    <td><a class="facilities-button" href="index.php?page=room-details&id=<?php echo $row["id"]; ?>">View</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
