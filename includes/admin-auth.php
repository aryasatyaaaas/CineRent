<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../guest/login.php");
    exit;
}

if (($_SESSION["role"] ?? '') !== 'Admin') {
    header("Location: ../guest/login.php");
    exit;
}