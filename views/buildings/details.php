<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Building Details</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=buildings">Back to Buildings</a>
            </div>

            <div class="facilities-card">
                <?php if (!$building): ?>
                    <p>Building not found.</p>
                <?php else: ?>
                    <div class="facilities-image-placeholder">Building Image Placeholder</div>
                    <dl class="facilities-details">
                        <dt>Building ID</dt><dd><?php echo buildingCode($building["id"]); ?></dd>
                        <dt>Name</dt><dd><?php echo htmlspecialchars($building["name"]); ?></dd>
                        <dt>Location</dt><dd><?php echo htmlspecialchars($building["location"]); ?></dd>
                        <dt>Floors</dt><dd><?php echo $building["floors"]; ?></dd>
                        <dt>Status</dt><dd><span class="<?php echo statusClass($building["status"]); ?>"><?php echo $building["status"]; ?></span></dd>
                        <dt>Description</dt><dd><?php echo htmlspecialchars($building["description"] ?? ""); ?></dd>
                        <dt>Total Rooms</dt><dd><?php echo $building["total_rooms"]; ?></dd>
                    </dl>
                <?php endif; ?>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
