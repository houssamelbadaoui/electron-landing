<?php

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../database.php";


// validate its a post request 
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

$firstName = trim($_POST["firstName"] ?? "");
$lastName = trim($_POST["lastName"] ?? "" );
$email = trim($_POST["email"] ?? "");

if($firstName === "" || $lastName === "" || $email === ""){
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please fill in all required fields."
    ]);
}

try{
    // insert the data to the orders collection
    $result = $orders->insertOne([
        "firstName" => $firstName,
        "lastName" => $lastName,
        "email" => $email
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Order was created succefully"
    ]);
}catch(Throwable $e){
    error_log("Order submission failed: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success"=> false,
        "message"=> "We could not save your order."
    ]);
}