<?php require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
$result = (new AuthController())->login();
extract($result);
require __DIR__ . '/../app/views/auth/login.php';