<?php require "views/layout/header.php"; ?>
        <main class="facilities-content">
            <div class="facilities-page-header">
                <h1>Room Details</h1>
                <a class="facilities-button facilities-button-secondary" href="index.php?page=rooms">Back to Rooms</a>
            </div>

            <div class="facilities-card">
                <?php if ($room) { ?>
                    <h2><?php echo htmlspecialchars($room["room_number"]); ?></h2>
                    <p><strong>Room ID:</strong> <?php echo roomCode($room["id"]); ?></p>
                    <p><strong>Building:</strong> <?php echo htmlspecialchars($room["building_name"]); ?></p>
                    <p><strong>Floor:</strong> <?php echo $room["floor"]; ?></p>
                    <p><strong>Type:</strong> <?php echo htmlspecialchars($room["type"]); ?></p>
                    <p><strong>Estimated Capacity:</strong> <?php echo $room["capacity"]; ?></p>
                    <p><strong>Status:</strong> <span class="<?php echo statusClass($room["status"]); ?>"><?php echo $room["status"]; ?></span></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($room["description"]); ?></p>
                <?php } else { ?>
                    <p>Room not found.</p>
                <?php } ?>
            </div>
        </main>
<?php require "views/layout/footer.php"; ?>
