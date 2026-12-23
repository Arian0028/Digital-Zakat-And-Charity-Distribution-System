<?php require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Donation.php';
$user = (new User(db()))->findById((int) $_SESSION['user']['id']);
if (!$user) {
    redirect('logout.php');
}
$model = new Donation(db());
$count = $model->countForDonor((int) $user['id']);
$total = $model->totalForDonor((int) $user['id']);
require __DIR__ . '/../app/views/donor/dashboard.php';