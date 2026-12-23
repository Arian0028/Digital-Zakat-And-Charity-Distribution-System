<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/User.php';
class AuthController
{
    private User $users;
    public function __construct()
    {
        $this->users = new User(db());
    }
    public function register(): array
    {
        $data = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            foreach ($data as $k => $_)
                $data[$k] = trim((string) ($_POST[$k] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['confirm_password'] ?? '');
            if (empty($data['name']) || strlen($data['name']) < 2)
                $errors[] = 'Name is required (at least 2 characters).';
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
                $errors[] = 'Enter a valid email address.';
            if (strlen($password) < 8 || !preg_match('/[0-9]/', $password))
                $errors[] = 'Password must be at least 8 characters and contain a number.';
            if ($password !== $confirm)
                $errors[] = 'Passwords do not match.';
            if ($this->users->findByEmail($data['email']))
                $errors[] = 'This email is already registered.';
            if (!$errors) {
                $id = $this->users->create($data + ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $id, 'name' => $data['name'], 'email' => $data['email']];
                setcookie('donor_name', $data['name'], ['expires' => time() + 60 * 60 * 24 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                redirect('dashboard.php');
            }
        }
        return compact('data', 'errors');
    }
    public function login(): array
    {
        $email = '';
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                $errors[] = 'Enter a valid email address.';
            if (empty($password) || strlen($password) < 8)
                $errors[] = 'Enter a valid password (minimum 8 characters).';
            if (!$errors) {
                $u = $this->users->findByEmail($email);
                if (!$u || !password_verify($password, $u['password_hash']))
                    $errors[] = 'Incorrect email or password.';
                else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = ['id' => (int) $u['id'], 'name' => $u['name'], 'email' => $u['email']];
                    setcookie('donor_name', $u['name'], ['expires' => time() + 60 * 60 * 24 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                    redirect('dashboard.php');
                }
            }
        }
        return compact('email', 'errors');
    }
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        setcookie('donor_name', '', time() - 3600, '/');
        session_destroy();
        redirect('index.php');
    }
}
