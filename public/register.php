<?php require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
$result = (new AuthController())->register();
extract($result);
require __DIR__ . '/../app/views/auth/register.php';