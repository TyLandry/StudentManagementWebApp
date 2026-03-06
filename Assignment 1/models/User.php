<?php
/*
 * User Model
 */
class User {
    private $conn;
    private $table = "users";

    public $id;
    public $username;
    public $email;
    public $password;

    /*
     * Constructor
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /*
     * Register a new user
     */
    public function register() {
        $query = "INSERT INTO " . $this->table . " 
                 (username, email, password) 
                 VALUES (:username, :email, :password)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /*
     * Login user
     */
    public function login() {
        $query = "SELECT id, username, email, password 
                 FROM " . $this->table . " 
                 WHERE email = :email 
                 LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            
            // Verify password
            if (password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                return true;
            }
        }
        return false;
    }

    /*
     * Check if email exists
     */
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . " 
                 WHERE email = :email 
                 LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>
