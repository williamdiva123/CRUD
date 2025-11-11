<?php
class UserController {
    private $user;
    
    public function __construct($db) {
        $this->user = new User($db);
    }

    public function getAllUsers() {
        $stmt = $this->user->read();
        $num = $stmt->rowCount();
        
        if ($num > 0) {
            $users_arr = array();
            $users_arr["data"] = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $user_item = array(
                    "id" => $id,
                    "username" => $username,
                    "email" => $email,
                    "created_at" => $created_at
                );
                array_push($users_arr["data"], $user_item);
            }
            
            http_response_code(200);
            echo json_encode($users_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "No users found."));
        }
    }

    public function getUser($id) {
        $this->user->id = $id;
        $this->user->readOne();

        if (!empty($this->user->username)) {
            $user_arr = array(
                "id" => $this->user->id,
                "username" => $this->user->username,
                "email" => $this->user->email,
                "created_at" => $this->user->created_at
            );
            
            http_response_code(200);
            echo json_encode($user_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "User not found."));
        }
    }

    public function createUser($data) {
        if (
            !empty($data->username) &&
            !empty($data->email) &&
            !empty($data->password)
        ) {
            $this->user->username = $data->username;
            $this->user->email = $data->email;
            $this->user->password = $data->password;
            
            if ($this->user->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "User created successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create user."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Incomplete data."));
        }
    }

    public function updateUser($data) {
        // Pastikan ada ID
        if (empty($data->id)) {
            http_response_code(400);
            echo json_encode(["message" => "User ID is required."]);
            return;
        }

        // Set ID dan ambil data lama
        $this->user->id = $data->id;
        $this->user->readOne();

        // Jika user tidak ditemukan
        if (empty($this->user->username)) {
            http_response_code(404);
            echo json_encode(["message" => "User not found."]);
            return;
        }

        // Jika field baru tidak dikirim, gunakan data lama
        $this->user->username = isset($data->username) ? $data->username : $this->user->username;
        $this->user->email    = isset($data->email) ? $data->email : $this->user->email;
        $this->user->password = isset($data->password) ? $data->password : $this->user->password;

        // Jalankan proses update
        if ($this->user->update()) {
            http_response_code(200);
            echo json_encode(["message" => "User updated successfully."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to update user."]);
        }
    }

    public function deleteUser($data) {
        if (!empty($data->id)) {
            $this->user->id = $data->id;
            
            if ($this->user->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "User deleted successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete user."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "User ID is required."));
        }
    }
}
?>
