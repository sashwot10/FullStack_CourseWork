<?php
require_once "../includes/functions.php";
require_once "../app/controllers/AuthController.php";

session_start();

if (AuthController::check()) {
    AuthController::logout();
}

header("Location: login.php");
exit;