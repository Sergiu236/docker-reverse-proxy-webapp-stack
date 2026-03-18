<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/items');
        }
        $this->view('auth/login');
    }

    public function login(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password =      $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->view('auth/login', ['error' => 'All fields are required.']);
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', ['error' => 'Invalid credentials.']);
            return;
        }

        if (!$user['is_verified']) {
            $this->view('auth/login', ['error' => 'Please verify your email first.']);
            return;
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $this->redirect('/items');
    }

    public function showRegister(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/items');
        }
        $this->view('auth/register');
    }

    public function register(): void
    {
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password =      $_POST['password'] ?? '';
        $confirm  =      $_POST['confirm']  ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $this->view('auth/register', ['error' => 'All fields are required.']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/register', ['error' => 'Invalid email address.']);
            return;
        }

        if (strlen($password) < 8) {
            $this->view('auth/register', ['error' => 'Password must be at least 8 characters.']);
            return;
        }

        if ($password !== $confirm) {
            $this->view('auth/register', ['error' => 'Passwords do not match.']);
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Email already registered.']);
            return;
        }

        $token = bin2hex(random_bytes(32));
        $hash  = password_hash($password, PASSWORD_BCRYPT);

        $this->userModel->create([
            'name'               => $name,
            'email'              => $email,
            'password'           => $hash,
            'verification_token' => $token,
            'is_verified'        => 0,
        ]);

        $appUrl = rtrim($_ENV['APP_URL'] ?? 'https://webapp.local:8443', '/');
        $verifyUrl = "{$appUrl}/verify?token={$token}";

        Mailer::send(
            $email,
            'Confirm your registration',
            "<p>Hello {$name},</p>
             <p>Click the link below to verify your account:</p>
             <p><a href=\"{$verifyUrl}\">{$verifyUrl}</a></p>"
        );

        $this->view('auth/register', ['success' => 'Registration successful! Please check your email to verify your account.']);
    }

    public function verify(): void
    {
        $token = trim($_GET['token'] ?? '');

        if (empty($token)) {
            $this->view('auth/login', ['error' => 'Invalid verification link.']);
            return;
        }

        $user = $this->userModel->findByToken($token);

        if (!$user) {
            $this->view('auth/login', ['error' => 'Invalid or expired token.']);
            return;
        }

        $this->userModel->verify((int) $user['id']);
        $this->view('auth/login', ['success' => 'Email verified! You can now log in.']);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }
}
