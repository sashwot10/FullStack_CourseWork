<?php
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/MovieController.php";

session_start();

if (!AuthController::isAdmin()) {
    header("Location: login.php");
    exit;
}

if (empty($_GET['id'])) {
    die("Movie ID missing");
}

$id = intval($_GET['id']);
$movie = MovieController::find($id);

if (!$movie) {
    die("Movie not found");
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $title = trim($_POST['title']);
    $year = intval($_POST['year']);
    $rating = floatval($_POST['rating']);
    $genre = trim($_POST['genre']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);

    // --- Validation ---
    if (!$title || !$year || !$genre || !$image || !$description) {
        $error = "All fields are required";
    } elseif (strlen($title) > 100) {
        $error = "Title cannot exceed 100 characters";
    } if ($rating < 0 || $rating > 9.9) {
        $error = "Rating must be between 0 and 9.9";
    } elseif (strlen($description) > 1000) {
        $error = "Description cannot exceed 1000 characters";
    } elseif (!preg_match("/^\d{4}$/", $year) || $year < 1900 || $year > intval(date("Y")) + 1) {
        $error = "Enter a valid year";
    } else {
        $allowed_ext = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext)) {
            $error = "Image must be one of: jpg, jpeg, png, gif";
        }
    }

    if (!$error) {
        $updated = MovieController::update($id, [
            'title' => $title,
            'year' => $year,
            'rating' => $rating,
            'genre' => $genre,
            'image' => $image,
            'description' => $description
        ]);

        if ($updated) {
            $success = "Movie updated successfully!";
            $movie = MovieController::find($id);
        } else {
            $error = "Failed to update movie. Check database constraints.";
        }
    }
}
?>

<?php require_once "../includes/header.php"; ?>

<h2 class="movie-form-heading">Edit Movie</h2>

<form method="post" class="movie-form">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <?php if ($error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green"><?= e($success) ?></p>
    <?php endif; ?>

    <label for="title">Title:</label>
    <input type="text" id="title" name="title" value="<?= e($movie['title']) ?>" required maxlength="100">

    <label for="year">Year:</label>
    <input type="number" id="year" name="year" value="<?= e($movie['year']) ?>" required min="1900" max="<?= date("Y")+1 ?>">

    <label for="rating">Rating:</label>
    <input type="number" id="rating" step="0.1" min="0" max="9.9" name="rating" value="<?= e($movie['rating']) ?>" required>

    <label for="genre">Genre:</label>
    <input type="text" id="genre" name="genre" value="<?= e($movie['genre']) ?>" required maxlength="50">

    <label for="image">Image URL:</label>
    <input type="text" id="image" name="image" value="<?= e($movie['image']) ?>" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" rows="6" required maxlength="1000"><?= e($movie['description']) ?></textarea>

   <button type="submit" class="update-btn">Update Movie</button>
<button type="button" onclick="location.href='index.php'" class="back-btn">
    <i class="fa-solid fa-arrow-left"></i> Back to Movie List
</button>
</form>

<?php require_once "../includes/footer.php"; ?>