<?php require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/controllers/DonorController.php';
extract((new DonorController())->profile());
require __DIR__ . '/../app/views/donor/profile.php';