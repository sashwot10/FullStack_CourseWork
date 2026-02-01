<?php
require_once "../includes/functions.php";
require_once "../app/controllers/MovieController.php";

header('Content-Type: application/json');

$term = trim($_GET['q'] ?? '');
if ($term === '') {
    echo json_encode([]);
    exit;
}

// Fetch movies filtered by title
$movies = MovieController::index(['title' => $term]);

echo json_encode($movies);