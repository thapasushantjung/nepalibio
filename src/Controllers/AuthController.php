<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Validator;

class AuthController
{
    private App $app;
    private Auth $auth;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->auth = new Auth($app->session(), $app->db());
    }

    public function showLogin(): void
    {
        $this->app->render('auth/login', [], 'auth');
    }

    public function login(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token. Please try again.');
            $this->app->redirect('/login');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $this->app->session()->flash('error', 'Please fill in all fields.');
            $this->app->session()->flashInput(['email' => $email]);
            $this->app->redirect('/login');
            return;
        }

        if ($this->auth->attempt($email, $password)) {
            $this->app->session()->flash('success', greeting() . '! Welcome back.');
            $redirect = $_GET['redirect'] ?? '/dashboard';
            if (!str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
                $redirect = '/dashboard';
            }
            $this->app->redirect($redirect);
        } else {
            $this->app->session()->flash('error', 'Invalid email or password.');
            $this->app->session()->flashInput(['email' => $email]);
            $this->app->redirect('/login');
        }
    }

    public function showRegister(): void
    {
        $this->app->render('auth/register', [], 'auth');
    }

    public function register(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/register');
            return;
        }

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'username'  => strtolower(trim($_POST['username'] ?? '')),
            'email'     => strtolower(trim($_POST['email'] ?? '')),
            'password'  => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? '',
        ];

        $reservedUsernames = ['admin', 'api', 'www', 'dashboard', 'support', 'root', 'help', 'billing', 'login', 'register', 'mail', 'system'];
        if (in_array($data['username'], $reservedUsernames)) {
            $this->app->session()->flash('error', 'The requested username is reserved and cannot be registered.');
            $this->app->session()->flashInput($data);
            $this->app->redirect('/register');
            return;
        }

        $validator = new Validator($this->app->db());
        $isValid = $validator->validate($data, [
            'full_name' => 'required|max:100',
            'username'  => 'required|min:3|max:30|alpha_dash|unique:users,username',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|min:6|confirmed',
        ]);

        if (!$isValid) {
            $this->app->session()->flash('error', 'Please fix the errors below.');
            $this->app->session()->flashInput($data);
            $this->app->session()->set('_validation_errors', $validator->errors());
            $this->app->redirect('/register');
            return;
        }

        // Create user
        $this->app->db()->execute(
            "INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)",
            [$data['username'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]), $data['full_name']]
        );

        $userId = $this->app->db()->lastInsertId();

        // Create empty portfolio
        $this->app->db()->execute(
            "INSERT INTO portfolios (user_id) VALUES (?)",
            [$userId]
        );

        // Auto login
        $user = $this->app->db()->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        $this->auth->login($user);

        $this->app->session()->flash('success', 'Welcome! Your account has been created. 🎉');
        $this->app->redirect('/dashboard');
    }

    public function logout(): void
    {
        $this->auth->logout();
        session_start();
        \App\Core\App::getInstance()?->session()->flash('success', 'You have been logged out.');
        header('Location: /login');
        exit;
    }
}
