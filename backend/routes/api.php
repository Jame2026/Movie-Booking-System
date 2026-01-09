<?php
require __DIR__ . '/../Http/Controllers/MovieController.php';
require __DIR__ . '/../Http/Controllers/BookingController.php';
require __DIR__ . '/../Http/Middleware/AuthMiddleware.php';

// Example: instantiate controller
$movieController = new MovieController($database);

// Example route
if ($_GET['entity'] === 'movie' && $_GET['action'] === 'list') {
    $movieController->listMovies();
}
