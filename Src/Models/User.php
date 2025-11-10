<?php
namespace Src\Models;

use Src\Config\Database;
use PDO;
use Exception;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // 🩷 GET semua data user
    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM users");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Jika tidak ada data
            if (empty($data)) {
                return ["message" => "No users found"];
            }

            return $data;
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    // 💜 GET user berdasarkan ID
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return $data ?: ["message" => "User not found"];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    // 💙 CREATE user baru
    public function create($username, $email, $password) {
        try {
            $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $result = $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            return $result ? ["message" => "User created successfully"] : ["error" => "Failed to create user"];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    // 💛 UPDATE data user
    public function update($id, $username, $email, $password) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
            $result = $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
            return $result ? ["message" => "User updated successfully"] : ["error" => "Failed to update user"];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    // 💚 DELETE user
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            $result = $stmt->execute([$id]);
            return $result ? ["message" => "User deleted successfully"] : ["error" => "Failed to delete user"];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }
}
