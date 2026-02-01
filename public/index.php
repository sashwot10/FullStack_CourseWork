<?php
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/MovieController.php";

session_start();

// Handle filters from GET
$filters = [];
if (!empty($_GET['year'])) $filters['year'] = intval($_GET['year']);
if (!empty($_GET['rating'])) $filters['rating'] = floatval($_GET['rating']);
if (!empty($_GET['genre'])) $filters['genre'] = trim($_GET['genre']);

// Fetch movies using controller
$movies = MovieController::index($filters);
?>

<?php require_once "../includes/header.php"; ?>

<h1 class="page-title">Movie Database</h1>

<div class="content-wrapper">

   

    <!-- Filters -->
    <h2 class="filter-title">Filter Movies</h2>

<form id="filters-form" method="get">
    <div class="filter-group">
        <label>Year:</label>
        <input type="number" name="year" value="<?= e($_GET['year'] ?? '') ?>">
    </div>

    <div class="filter-group">
        <label>Rating ≥</label>
        <input type="number" step="0.1" name="rating" value="<?= e($_GET['rating'] ?? '') ?>">
    </div>

    <div class="filter-group">
        <label>Genre:</label>
        <input type="text" name="genre" value="<?= e($_GET['genre'] ?? '') ?>">
    </div>

    <button type="submit">Filter</button>
    <a href="index.php" class="reset-btn">Reset</a>
</form>

    <hr>

    <div class="movie-container">
        <?php if (!empty($movies)): ?>
            <?php foreach ($movies as $m): ?>
                <div class="movie-card" onclick="window.location.href='detail.php?id=<?= e($m['id']) ?>'">
                    <img src="../uploads/<?= e($m['image']) ?>" alt="<?= e($m['title']) ?>">
                    <strong><?= e($m['title']) ?></strong> (<?= e($m['year']) ?>)<br>
                    Rating: <?= e($m['rating']) ?><br>
                    Genre: <?= e($m['genre']) ?><br>
                    <p><?= e(strlen($m['description']) > 60 ? substr($m['description'],0,60)."..." : $m['description']) ?></p>

                    <?php if (AuthController::isAdmin()): ?>
                        <p>
                         <a href="edit.php?id=<?= e($m['id']) ?>" class="edit"><i class="fa-solid fa-pen"></i> Edit</a>
                         <a href="delete.php?id=<?= e($m['id']) ?>" class="delete"><i class="fa-solid fa-trash"></i> Delete</a>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No movies found</p>
        <?php endif; ?>
    </div>

</div>
<script src="../assets/main.js"></script>

<?php require_once "../includes/footer.php"; ?>