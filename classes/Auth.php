<?php
class Auth
{
    private User $user;
    private Validator $validator;

    public function __construct()
    {
        $this->user = new User();
        $this->validator = new Validator();
    }

    public function register(array $data): array
    {
        if (!$this->validator->validate([
            'username' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'full_name' => 'required|min:2'
        ], $data)) {
            return ['success' => false, 'errors' => $this->validator->getErrors()];
        }
        if ($this->user->findByEmail($data['email'])) {
            return ['success' => false, 'errors' => ['email' => 'Ky email ekziston.']];
        }
        if ($this->user->findByUsername($data['username'])) {
            return ['success' => false, 'errors' => ['username' => 'Ky emer perdoruesi ekziston.']];
        }
        $this->user->create($data);
        return ['success' => true];
    }

    public function login(string $email, string $password): array
    {
        if (!$this->validator->validate(['email' => 'required|email', 'password' => 'required'], compact('email', 'password'))) {
            return ['success' => false, 'errors' => $this->validator->getErrors()];
        }
        $user = $this->user->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'errors' => ['login' => 'Email ose fjalekalim i gabuar.']];
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role_type'];
        return ['success' => true, 'role' => $user['role_type']];
    }

    public function logout(): void
    {
        session_destroy();
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin(): bool
    {
        return ($_SESSION['role'] ?? '') === 'admin';
    }

    public function requireAdmin(): void
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            header('Location: index.php');
            exit;
        }
    }
}
