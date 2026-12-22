<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Campus Flow</title>
    <link rel="stylesheet" href="Assets/css/common.css">
    <link rel="stylesheet" href="Assets/css/facilities.css">
</head>

<body>
    <div class="facilities-layout">

        <header class="facilities-navbar">
            <span class="facilities-navbar-brand">Campus Flow</span>
            <span class="facilities-navbar-title"><?php echo $title; ?></span>
            <span class="facilities-navbar-user">Demo User</span>
        </header>

        <aside class="facilities-sidebar">
            <ul>
                <li><a href="#">Overview</a></li>
                <li><a href="index.php?page=buildings" <?php if ($active === "buildings") echo 'class="active"'; ?>>Buildings</a></li>
                <li><a href="index.php?page=rooms" <?php if ($active === "rooms") echo 'class="active"'; ?>>Rooms</a></li>
                <li><a href="index.php?page=facilities" <?php if ($active === "facilities") echo 'class="active"'; ?>>Facilities</a></li>
                <li><a href="index.php?page=reservations" <?php if ($active === "reservations") echo 'class="active"'; ?>>Reservations</a></li>
            </ul>
        </aside>
