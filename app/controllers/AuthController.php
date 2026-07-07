<?php
class AuthController {
    public function index() {
        if (is_logged_in()) {
            redirect('/' . strtolower(get_user_role()) . '/dashboard');
        }
        $this->login();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                
                flash_message('success', 'Successfully logged in.');
                redirect('/' . strtolower($user['role']) . '/dashboard');
            } else {
                $error = "Invalid credentials.";
                require 'app/views/auth/login.php';
                return;
            }
        }
        require 'app/views/auth/login.php';
    }

    public function register() {
        $setting = new Setting();
        if ($setting->getSetting('allow_registration') !== '1') {
            flash_message('error', 'Registration is currently disabled.');
            redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $name = sanitize($_POST['name']);
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            $role = $_POST['role'] === 'Instructor' ? 'Instructor' : 'Student'; // Only these two allowed
            
            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $error = "Email already in use.";
                require 'app/views/auth/register.php';
                return;
            }
            
            $userModel->create($name, $email, $password, $role);
            flash_message('success', 'Registration successful! Please login.');
            redirect('/login');
        }
        require 'app/views/auth/register.php';
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $email = sanitize($_POST['email']);
            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $token = bin2hex(random_bytes(32));
                $userModel->setResetToken($email, $token);
                // MVP: Just display the reset link in a flash message instead of actually emailing it
                $reset_link = url("/reset-password?token=" . $token);
                flash_message('success', 'Reset link generated (MVP demo): <a href="'.$reset_link.'">Click Here</a>');
            } else {
                flash_message('error', 'No user found with that email address.');
            }
            redirect('/forgot-password');
        }
        require 'app/views/auth/forgot_password.php';
    }

    public function resetPassword() {
        $token = sanitize($_GET['token'] ?? '');
        $userModel = new User();
        $user = $userModel->getUserByResetToken($token);
        
        if (!$user) {
            flash_message('error', 'Invalid or expired reset token.');
            redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf_token($_POST['csrf_token']);
            $password = $_POST['password'];
            $userModel->resetPassword($user['id'], $password);
            flash_message('success', 'Password reset successful. You can now login.');
            redirect('/login');
        }
        require 'app/views/auth/reset_password.php';
    }

    public function logout() {
        session_destroy();
        redirect('/login');
    }
}
