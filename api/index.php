<?php
header("Content-Type: application/json; charset=UTF-8");

echo json_encode(array(
    "message" => "User CRUD API",
    "endpoints" => array(
        "GET_ALL_USERS" => "/api/users/read.php",
        "GET_SINGLE_USER" => "/api/users/read_one.php?id={id}",
        "CREATE_USER" => "/api/users/create.php",
        "UPDATE_USER" => "/api/users/update.php",
        "DELETE_USER" => "/api/users/delete.php"
    ),
    "methods" => array(
        "GET" => "Read data",
        "POST" => "Create data", 
        "PUT" => "Update data",
        "DELETE" => "Delete data"
    )
));
?>