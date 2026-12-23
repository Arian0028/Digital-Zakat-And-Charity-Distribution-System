<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/User.php';
class DonorController
{
    private User $users;
    public function __construct()
    {
        $this->users = new User(db());
    }
    public function profile(): array
    {
        $user = $this->users->findById((int) $_SESSION['user']['id']);
        $errors = [];
        if (!$user) {
            $_SESSION = [];
            session_destroy();
            redirect('login.php');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $d = ['name' => trim((string) ($_POST['name'] ?? '')), 'phone' => trim((string) ($_POST['phone'] ?? '')), 'address' => trim((string) ($_POST['address'] ?? ''))];
            if (strlen($d['name']) < 2)
                $errors[] = 'Name must contain at least 2 characters.';
            if (!$errors) {
                $this->users->update((int) $user['id'], $d);
                $_SESSION['user']['name'] = $d['name'];
                flash('success', 'Profile updated.');
                redirect('profile.php');
            }
            $user = array_merge($user, $d);
        }
        return compact('user', 'errors');
    }
}
