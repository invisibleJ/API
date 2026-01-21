<?php
require 'initialized.php';

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

$data = json_decode(file_get_contents("php://input"));

$firstname = $data->firstname;
$lastname = $data->lastname;
$username = $data->username;
$password = $data->password;
$confirm_password = $data->confirm_password;

if (empty($firstname)) {
    $error_message = "Firstname is required!";
} elseif (empty($lastname)) {
    $error_message = "Lastname is required!";
} elseif (empty($password)) {
    $error_message = "Password is required!";
} elseif (empty($username)) {
    $error_message = "Username is required!";
} elseif (empty($confirm_password)) {
    $error_message = "Confirm Password is required!";
} elseif ($confirm_password !== $password) {
    $error_message = "Password and confirm password not match!";
} else {
    $error_message = null;
}

if (!empty($error_message)) {

    echo json_encode([
        'success' => false,
        'message' => $error_message
    ]);
} else {

    $sql = "INSERT INTO user (firstname, lastname, username, password)
            VALUES ('$firstname', '$lastname', '$username', '$password')";

    if ($connection->query($sql) === TRUE) {

        echo json_encode([
            'success' => true,
            'message' => "Register Successfully!"
        ]);
    } else {
        die($connection->error);
    }
}
