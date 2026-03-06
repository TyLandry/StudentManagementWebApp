<?php
/*
 * Authentication Controller
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    /*
     * Handle user registration
     */
    public function register() {
        $error = "";
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validation
            if (empty($username) || empty($email) || empty($password)) {
                $error = "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif (strlen($password) < 6) {
                $error = "Password must be at least 6 characters.";
            } elseif ($password !== $confirm_password) {
                $error = "Passwords do not match.";
            } else {
                // Check if email already exists
                $this->user->email = $email;
                if ($this->user->emailExists()) {
                    $error = "Email already exists.";
                } else {
                    // Register user
                    $this->user->username = $username;
                    $this->user->password = $password;

                    if ($this->user->register()) {
                        $success = "Registration successful! You can now login.";
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }

        return ['error' => $error, 'success' => $success];
    }

    /*
     * Handle user login
     */
    public function login() {
        $error = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($email) || empty($password)) {
                $error = "All fields are required.";
            } else {
                $this->user->email = $email;
                $this->user->password = $password;

                if ($this->user->login()) {
                    // Set session variables
                    $_SESSION['user_id'] = $this->user->id;
                    $_SESSION['username'] = $this->user->username;
                    $_SESSION['email'] = $this->user->email;

                    // Redirect to dashboard
                    header("Location: /Assignment%201/views/students/index.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                }
            }
        }

        return ['error' => $error];
    }

    /*
     * Handle user logout
     */
    public function logout() {
        logout();
    }
}
?>
