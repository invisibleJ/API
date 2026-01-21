<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require 'initialized.php';

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;
$password = $data->password;

$sql = "SELECT * FROM user 
        WHERE username = '$username' 
        AND password = '$password'";

$result = $connection->query($sql);
$row = mysqli_fetch_assoc($result);

if ($result->num_rows > 0) {

    echo json_encode([
        'success' => true,
        'message' => "Successfully Login!"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => "Login failed. Check your username or password"
    ]);
}
