<?php
session_start();

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new CSVDatabase();
        $this->initializeAdminUser();
    }
    
    private function initializeAdminUser() {
        $users = $this->db->read('users.csv');
        if (empty($users)) {
            // Create default admin user
            $adminUser = [
                'id' => 1,
                'username' => 'admin',
                'email' => 'admin@ethnicnx.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $headers = ['id', 'username', 'email', 'password', 'role', 'status', 'created_at', 'updated_at'];
            $this->db->write('users.csv', [$adminUser], $headers);
        }
    }
    
    public function login($username, $password) {
        $users = $this->db->read('users.csv');
        
        foreach ($users as $user) {
            if (($user['username'] === $username || $user['email'] === $username) && 
                password_verify($password, $user['password']) && 
                $user['status'] === 'active') {
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                return true;
            }
        }
        return false;
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'admin';
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public function requireAdmin() {
        if (!$this->isAdmin()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $users = $this->db->read('users.csv');
        foreach ($users as $user) {
            if ($user['id'] == $_SESSION['user_id']) {
                return $user;
            }
        }
        return null;
    }
}
?>
