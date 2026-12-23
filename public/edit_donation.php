<?php require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/controllers/DonationController.php';
extract((new DonationController())->edit());
$data = $record;
require __DIR__ . '/../app/views/donor/edit_donation.php';