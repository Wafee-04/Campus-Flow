<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Buildings</h1>
                <a class="facilities-button" href="index.php?page=manage-buildings">Manage Buildings</a>
            </div>

            <div class="facilities-card">
                <form method="GET" class="facilities-toolbar">
                    <input type="hidden" name="page" value="buildings">
                    <label for="searchInput" class="facilities-note">Search:</label>
                    <input type="text" id="searchInput" name="search" placeholder="Search by ID, name or location"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="facilities-button facilities-button-small">Search</button>
                </form>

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
                                <th>Action</th>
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
                                    <td><a class="facilities-button facilities-button-small" href="index.php?page=building-details&id=<?php echo $b["id"]; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
