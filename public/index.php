
<?php

require_once __DIR__ . '/../app/Core/Router.php';

// Create the router
$router = new Router();

// Load application routes
require_once __DIR__ . '/../routes/web.php';

// Process the requested URL
$router->dispatch();
