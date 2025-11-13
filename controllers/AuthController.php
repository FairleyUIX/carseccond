<?php
/**
 * Auth Controller
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Handle user login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($email) || empty($password)) {
                return $this->jsonResponse(false, 'Email dan password harus diisi');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->jsonResponse(false, 'Format email tidak valid');
            }

            // Get user by email
            $user = $this->userModel->getByEmail($email);
            
            if (!$user) {
                return $this->jsonResponse(false, 'Email atau password salah');
            }

            // Verify password
            if (!$this->userModel->verifyPassword($password, $user['password'])) {
                return $this->jsonResponse(false, 'Email atau password salah');
            }

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['phone'] = $user['phone'];

            return $this->jsonResponse(true, 'Login berhasil', [
                'redirect' => $this->getRedirectUrl($user['role'])
            ]);
        }

        // Show login form
        include 'views/auth/login.php';
    }

    /**
     * Handle user registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $role = $_POST['role'] ?? 'buyer';

            // Validation
            $errors = [];

            if (empty($username)) {
                $errors[] = 'Username harus diisi';
            } elseif (strlen($username) < 3) {
                $errors[] = 'Username minimal 3 karakter';
            } elseif ($this->userModel->usernameExists($username)) {
                $errors[] = 'Username sudah digunakan';
            }

            if (empty($email)) {
                $errors[] = 'Email harus diisi';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid';
            } elseif ($this->userModel->emailExists($email)) {
                $errors[] = 'Email sudah digunakan';
            }

            if (empty($password)) {
                $errors[] = 'Password harus diisi';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Konfirmasi password tidak sama';
            }

            if (empty($fullName)) {
                $errors[] = 'Nama lengkap harus diisi';
            }

            if (empty($phone)) {
                $errors[] = 'Nomor telepon harus diisi';
            }

            if (!in_array($role, ['buyer', 'seller'])) {
                $errors[] = 'Role tidak valid';
            }

            if (!empty($errors)) {
                return $this->jsonResponse(false, implode(', ', $errors));
            }

            // Create user
            $this->userModel->username = $username;
            $this->userModel->email = $email;
            $this->userModel->password = $password;
            $this->userModel->full_name = $fullName;
            $this->userModel->phone = $phone;
            $this->userModel->role = $role;

            try {
                $this->userModel->create();
                return $this->jsonResponse(true, 'Registrasi berhasil. Silakan login.');
            } catch (Throwable $e) {
                // Provide more helpful feedback for common unique key violations
                $msg = $e->getMessage();
                if (stripos($msg, 'Duplicate') !== false && stripos($msg, 'username') !== false) {
                    return $this->jsonResponse(false, 'Username sudah digunakan');
                }
                if (stripos($msg, 'Duplicate') !== false && stripos($msg, 'email') !== false) {
                    return $this->jsonResponse(false, 'Email sudah digunakan');
                }
                return $this->jsonResponse(false, 'Registrasi gagal: ' . $e->getMessage());
            }
        }

        // Show registration form
        include 'views/auth/register.php';
    }

    /**
     * Handle user logout
     */
    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($role) {
        return $this->isLoggedIn() && $_SESSION['role'] === $role;
    }

    /**
     * Require login
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    /**
     * Require specific role
     */
    public function requireRole($role) {
        $this->requireLogin();
        if (!in_array($_SESSION['role'], (array)$role)) {
            header('Location: index.php');
            exit;
        }
    }

    /**
     * Get redirect URL based on role
     */
    private function getRedirectUrl($role) {
        switch ($role) {
            case 'admin':
                return 'index.php?page=admin/dashboard';
            case 'seller':
                return 'index.php?page=seller/dashboard';
            case 'buyer':
            default:
                return 'index.php';
        }
    }

    /**
     * JSON response helper
     */
    private function jsonResponse($success, $message, $data = null) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => $success,
                'message' => $message,
                'data' => $data
            ]);
            exit;
        }

        if ($success) {
            $_SESSION['success_message'] = $message;
        } else {
            $_SESSION['error_message'] = $message;
        }

        if ($data && isset($data['redirect'])) {
            header('Location: ' . $data['redirect']);
            exit;
        }
    }
}
?>

