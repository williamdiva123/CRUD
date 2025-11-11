<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
    exit;
}

include_once '../../config/database.php';
include_once '../../models/User.php';
include_once '../../controllers/UserController.php';

$database = new Database();
$db = $database->getConnection();

$userController = new UserController($db);

if(isset($_GET['id'])) {
    $userController->getUser($_GET['id']);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "User ID is required."));
}
?>