<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    private $filename = 'users.csv';
    
    public function __construct() {
        $this->db = new CSVDatabase();
    }
    
    public function getAll() {
        return $this->db->read($this->filename);
    }
    
    public function getActive() {
        $users = $this->getAll();
        return array_filter($users, function($user) {
            return $user['status'] === 'active';
        });
    }
    
    public function getById($id) {
        $users = $this->getAll();
        foreach ($users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        return null;
    }
    
    public function getByUsername($username) {
        $users = $this->getAll();
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }
        return null;
    }
    
    public function getByEmail($email) {
        $users = $this->getAll();
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
    
    public function create($data) {
        $users = $this->getAll();
        
        // Check if username already exists
        foreach ($users as $user) {
            if ($user['username'] === $data['username']) {
                return ['success' => false, 'message' => 'Username already exists'];
            }
        }
        
        // Check if email already exists
        foreach ($users as $user) {
            if ($user['email'] === $data['email']) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
        }
        
        $newUser = [
            'id' => $this->db->generateId($this->filename),
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'user',
            'status' => $data['status'] ?? 'active',
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'company' => $data['company'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $users[] = $newUser;
        
        if ($this->db->write($this->filename, $users)) {
            return ['success' => true, 'message' => 'User created successfully', 'data' => $newUser];
        }
        
        return ['success' => false, 'message' => 'Failed to create user'];
    }
    
    public function update($id, $data) {
        $users = $this->getAll();
        $updated = false;
        
        foreach ($users as &$user) {
            if ($user['id'] == $id) {
                // Check if username already exists (excluding current user)
                foreach ($users as $checkUser) {
                    if ($checkUser['id'] != $id && $checkUser['username'] === $data['username']) {
                        return ['success' => false, 'message' => 'Username already exists'];
                    }
                }
                
                // Check if email already exists (excluding current user)
                foreach ($users as $checkUser) {
                    if ($checkUser['id'] != $id && $checkUser['email'] === $data['email']) {
                        return ['success' => false, 'message' => 'Email already exists'];
                    }
                }
                
                $user['username'] = $data['username'];
                $user['email'] = $data['email'];
                if (!empty($data['password'])) {
                    $user['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                }
                $user['role'] = $data['role'] ?? $user['role'];
                $user['status'] = $data['status'] ?? $user['status'];
                $user['first_name'] = $data['first_name'] ?? $user['first_name'];
                $user['last_name'] = $data['last_name'] ?? $user['last_name'];
                $user['phone'] = $data['phone'] ?? $user['phone'];
                $user['company'] = $data['company'] ?? $user['company'];
                $user['updated_at'] = date('Y-m-d H:i:s');
                $updated = true;
                break;
            }
        }
        
        if ($updated && $this->db->write($this->filename, $users)) {
            return ['success' => true, 'message' => 'User updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update user'];
    }
    
    public function delete($id) {
        // Don't allow deleting the main admin user
        $user = $this->getById($id);
        if ($user && $user['username'] === 'admin' && $user['role'] === 'admin') {
            return ['success' => false, 'message' => 'Cannot delete main admin user'];
        }
        
        $users = $this->getAll();
        $filteredUsers = array_filter($users, function($user) use ($id) {
            return $user['id'] != $id;
        });
        
        if (count($filteredUsers) < count($users)) {
            if ($this->db->write($this->filename, array_values($filteredUsers))) {
                return ['success' => true, 'message' => 'User deleted successfully'];
            }
        }
        
        return ['success' => false, 'message' => 'Failed to delete user'];
    }
    
    public function changePassword($id, $newPassword) {
        $users = $this->getAll();
        $updated = false;
        
        foreach ($users as &$user) {
            if ($user['id'] == $id) {
                $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $user['updated_at'] = date('Y-m-d H:i:s');
                $updated = true;
                break;
            }
        }
        
        if ($updated && $this->db->write($this->filename, $users)) {
            return ['success' => true, 'message' => 'Password updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update password'];
    }
}
?>
