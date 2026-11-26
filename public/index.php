<?php

// Require the class loader to enable automatic loading of classes
require __DIR__ . '/../Framework/ClassLoader.php';

use App\Support\SessionCookie;
use Framework\Core\App;

// Príznaky session cookie (HttpOnly, SameSite) podľa režimu zvoleného v ukážke „Session hijacking“
SessionCookie::configure();

try {
    // Create an instance of the App class
    $app = new App();

    // Run the application
    $app->run();
} catch (Exception $e) {
    // Handle any exceptions that occur during the application run
    die('An error occurred: ' . $e->getMessage());
}
