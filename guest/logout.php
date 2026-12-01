<?php

session_start();

$_SESSION = [];

session_destroy();

setcookie('user_id', '', [
    'expires' => time() - 3600,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

header("Location: ../index.php");
exit;