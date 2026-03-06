<?php
/*
 * Student Model
 */
class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $student_name;
    public $student_id;
    public $email;
    public $created_at;

    /*
     * Constructor
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /*
     * Get all students
     */
    public function read() {
        $query = "SELECT id, student_name, student_id, email, created_at 
                 FROM " . $this->table . " 
                 ORDER BY student_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    /*
     * Create a new student
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 (student_name, student_id, email) 
                 VALUES (:student_name, :student_id, :email)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->student_name = htmlspecialchars(strip_tags($this->student_name));
        $this->student_id = htmlspecialchars(strip_tags($this->student_id));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Bind values
        $stmt->bindParam(":student_name", $this->student_name);
        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->bindParam(":email", $this->email);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /*
     * Delete a student
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /*
     * Check if student ID exists
     */
    public function studentIdExists() {
        $query = "SELECT id FROM " . $this->table . " 
                 WHERE student_id = :student_id 
                 LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>
