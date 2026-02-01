<?php
session_start();
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";


if (AuthController::isAdmin()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verify_csrf($_POST['csrf_token'])) die("Invalid CSRF token");

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $error = "All fields are required";
    } else {
        if (AuthController::login($email, $password)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid login credentials";
        }
    }
}
?>

<?php require_once "../includes/header.php"; ?>

<div class="login-page">
    <h2>Admin Login</h2>

    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <a href="index.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Movie List
    </a>
</div>

<?php require_once "../includes/footer.php"; ?>