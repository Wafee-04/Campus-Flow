<?php

$loginPage = '../../app/Views/auth/login.php';

if (session_status() === PHP_SESSION_NONE) {
    if (!isset($_COOKIE[session_name()])) {
        header('Location: ' . $loginPage);
        exit();
    }
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header('Location: ' . $loginPage);
    exit();
}

date_default_timezone_set('Asia/Dhaka');

require_once __DIR__ . '/../../Config/database.php';
$conn->set_charset('utf8mb4');

spl_autoload_register(function ($className) {
    foreach (['Models', 'Controllers'] as $folder) {
        $file = __DIR__ . '/' . $folder . '/' . $className . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$getRoutes = [
    'dashboard'        => ['DashboardController', 'index'],
    'announcements'    => ['AnnouncementController', 'index'],
    'clubs'            => ['ClubController', 'index'],
    'events'           => ['EventController', 'index'],
    'facilities-rooms' => ['FacilityController', 'index'],
    'reservations'     => ['ReservationController', 'index'],
    'complaints'       => ['ComplaintController', 'index'],
    'lost-found'       => ['LostFoundController', 'index'],
    'profile'          => ['ProfileController', 'index'],
];

$postRoutes = [
    'clubs/join'          => ['ClubController', 'join'],
    'events/register'     => ['EventController', 'register'],
    'events/cancel'       => ['EventController', 'cancel'],
    'reservations/create' => ['ReservationController', 'create'],
    'reservations/cancel' => ['ReservationController', 'cancel'],
    'complaints/submit'   => ['ComplaintController', 'submit'],
    'lost-found/report'   => ['LostFoundController', 'report'],
    'profile/update'      => ['ProfileController', 'update'],
];

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? '';
$route = null;

if (is_string($page) && is_string($action)) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $route = $postRoutes[$page . '/' . $action] ?? null;
    } else {
        $route = $getRoutes[$page] ?? null;
    }
}

if ($route === null) {
    http_response_code(404);
    echo 'Page not found. <a href="index.php">Go to the dashboard</a>';
    exit();
}

[$controllerName, $method] = $route;
$controller = new $controllerName($conn);
$controller->$method();
