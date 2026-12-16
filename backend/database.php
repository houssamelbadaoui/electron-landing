<?php

require __DIR__ . "/vendor/autoload.php";

$url = getenv("MONGODB_URL");

if(!$url){
    throw new RuntimeException("MONGODB_URL is not configured.");
}

$client = new MongoDB\Client($url);

try {
    $client->selectDatabase("admin")->command(["ping" => 1]);

    echo "Successfully connected to MongoDB Atlas!";
} catch (Throwable $e) {
    echo "MongoDB connection failed: " . $e->getMessage();
}