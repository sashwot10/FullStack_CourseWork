<?php
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/MovieController.php";

session_start();

$id = intval($_GET['id'] ?? 0);
$movie = MovieController::find($id);

if (!$movie) {
    echo "Movie not found.";
    exit;
}
?>

<?php require_once "../includes/header.php"; ?>

<div class="detail-wrapper">

    <div class="detail-card">
        <img src="../uploads/<?= e($movie['image']) ?>" alt="<?= e($movie['title']) ?>">

        <div class="detail-info">
            <h2><?= e($movie['title']) ?> <span>(<?= e($movie['year']) ?>)</span></h2>

            <p><strong>Rating:</strong> <?= e($movie['rating']) ?></p>
            <p><strong>Genre:</strong> <?= e($movie['genre']) ?></p>

            <p class="detail-description">
                <?= e($movie['description']) ?>
            </p>

            <?php if (AuthController::isAdmin()): ?>
                <div class="detail-actions">
                    <a href="edit.php?id=<?= e($movie['id']) ?>" class="edit">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="delete.php?id=<?= e($movie['id']) ?>" class="delete">
                        <i class="fa-solid fa-trash"></i> Delete
                    </a>
                </div>
            <?php endif; ?>

             <a href="index.php" class="back-link">
                 <i class="fa-solid fa-arrow-left"></i> Back to movie list
            </a>
        </div>
    </div>

</div>

<?php require_once "../includes/footer.php"; ?>