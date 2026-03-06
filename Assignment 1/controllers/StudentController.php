<?php
/*
 * Student Controller
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Student.php';

class StudentController {
    private $db;
    private $student;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->student = new Student($this->db);
    }

    /*
     * Get all students
     */
    public function index() {
        $stmt = $this->student->read();
        $students = [];

        while ($row = $stmt->fetch()) {
            $students[] = $row;
        }

        return $students;
    }

    /*
     * Create a new student
     */
    public function create() {
        $error = "";
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $student_name = trim($_POST['student_name'] ?? '');
            $student_id = trim($_POST['student_id'] ?? '');
            $email = trim($_POST['email'] ?? '');

            // Validation
            if (empty($student_name) || empty($student_id) || empty($email)) {
                $error = "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } else {
                // Check if student ID already exists
                $this->student->student_id = $student_id;
                if ($this->student->studentIdExists()) {
                    $error = "Student ID already exists.";
                } else {
                    // Create student
                    $this->student->student_name = $student_name;
                    $this->student->email = $email;

                    if ($this->student->create()) {
                        $success = "Student created successfully!";
                        // Redirect to students page
                        header("Location: /Assignment%201/views/students/index.php?message=Student created successfully");
                        exit();
                    } else {
                        $error = "Failed to create student. Please try again.";
                    }
                }
            }
        }

        return ['error' => $error, 'success' => $success];
    }

    /*
     * Delete a student
     */
    public function delete($id) {
        $this->student->id = $id;
        
        if ($this->student->delete()) {
            header("Location: /Assignment%201/views/students/index.php?message=Student deleted successfully");
            exit();
        } else {
            header("Location: /Assignment%201/views/students/index.php?error=Failed to delete student");
            exit();
        }
    }
}
?>
