<?php
class User {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function register($username, $email, $password, $confirmPassword) {
        if ($password !== $confirmPassword) {
            die("Passwords do not match.");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->db->error);
        }

        $stmt->bind_param("s", $email);
        if (!$stmt->execute()) {
            die("Error executing SELECT statement: " . $stmt->error);
        }

        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            die("Email is already used.");
        }
        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $created_at = date('Y-m-d H:i:s');

        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            die("Prepare failed: " . $this->db->error);
        }

        $stmt->bind_param('ssss', $username, $email, $hashedPassword, $created_at);
        if (!$stmt->execute()) {
            die("Error executing INSERT statement: " . $stmt->error);
        }

        $_SESSION["id"] = $stmt->insert_id;
        $_SESSION["username"] = $username;
        $_SESSION["email"] = $email;

        $stmt->close();
        header("location: homepage.php");
        exit;
    }

    public function login($username, $password) {
        // Përgatit deklaratën SQL për të marrë të dhënat e përdoruesit
        $stmt = $this->db->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->db->error);
        }
    
        // Lidh parametra
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
    
        if ($stmt->num_rows === 0) {
            die("Invalid username or password."); // Nëse username nuk ekziston
        }
    
        // Lidh rezultatet dhe merr të dhënat
        $stmt->bind_result($id, $usernameFromDB, $hashedPassword, $role);
        $stmt->fetch();
    
        // Verifiko fjalëkalimin
        if (!password_verify($password, $hashedPassword)) {
            die("Invalid username or password."); // Nëse fjalëkalimi nuk përputhet
        }
    
        // Ruaj të dhënat në sesion
        SessionManager::setSession("id", $id);
        SessionManager::setSession("username", $usernameFromDB);
        SessionManager::setSession("role", $role);
    
        // Ridrejto bazuar në rolin
        if ($role === 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($role === 'client') {
            header("Location: ../Index/homepage.php");
        } else {
            die("Invalid user role.");
        }
    
        exit;
    }
    
}
?>