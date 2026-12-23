<?php
require_once __DIR__ . '/helpers.php';
if (empty($_SESSION['user']['id'])) {
    flash('error', 'Please log in to access the donor area.');
    redirect('login.php');
}
