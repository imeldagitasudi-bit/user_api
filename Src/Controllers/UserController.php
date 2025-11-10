<?php
namespace Src\Controllers;

use Src\Models\User;

class UserController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

   public function handleRequest($method, $id = null) {
    $result = null;

    switch ($method) {
        case 'GET':
            if ($id) {
                $result = $this->user->getById($id);
            } else {
                $result = $this->user->getAll();
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            $this->user->create($input['username'], $input['email'], $input['password']);
            $result = ["message" => "User created successfully!"];
            break;

        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            $this->user->update($id, $input['username'], $input['email'], $input['password']);
            $result = ["message" => "User updated successfully!"];
            break;

        case 'DELETE':
            $this->user->delete($id);
            $result = ["message" => "User deleted successfully!"];
            break;

        default:
            http_response_code(405);
            $result = ["message" => "Method not allowed"];
            break;
    }

    echo json_encode($result);
}

        }