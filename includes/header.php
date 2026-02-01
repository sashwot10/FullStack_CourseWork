<?php
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/../app/controllers/AuthController.php";
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Movie Database</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Main CSS (WITHOUT header styles now) -->
    <link rel="stylesheet" href="../assets/style.css">


   
</head>

<body>

<header class="site-header">

    <!-- LEFT: Title -->
    <div class="header-left">
        <h1>Movie Database</h1>
    </div>

    <!-- CENTER: Search -->
    <div class="header-center">
        <form id="title-search-form" onsubmit="return false;">
            <input type="text" id="title-search" placeholder="Search movie by title...">
            
        </form>
    </div>

    <!-- RIGHT: Admin / Login -->
    <div class="header-right">
        <?php if (AuthController::isAdmin()): ?>
            <a href="add.php" class="btn add-movie">
                <i class="fa-solid fa-plus"></i> Add Movie
            </a>
            <a href="logout.php" class="btn logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        <?php else: ?>
            <a href="login.php" class="btn login">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </a>
        <?php endif; ?>
    </div>

</header>