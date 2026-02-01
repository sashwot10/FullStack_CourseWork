<?php
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/MovieController.php";

session_start();

if (!AuthController::isAdmin()) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$movie = MovieController::find($id);

if (!$movie) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    MovieController::destroy($id);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Movie</title>
</head>
<body>

<?php require_once "../includes/header.php"; ?>

<h2 class="movie-form-heading">Delete Movie</h2>
<form method="POST" class="movie-form delete-card">
<p>
    Are you sure you want to delete  
    <strong><?= htmlspecialchars($movie['title']) ?></strong>?
</p>


    <button type="submit" class="delete-btn">Yes, Delete</button>
    <a href="index.php" class="back-btn">Cancel</a>
</form>

<?php require_once "../includes/footer.php"; ?>

</body>
</html>