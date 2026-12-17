<?php

require __DIR__ . "/vendor/autoload.php";

$url = getenv("MONGODB_URL");

if(!$url){
    throw new RuntimeException("MONGODB_URL is not configured.");
}

// Mongodb client
$client = new MongoDB\Client($url);

// select database
$db = $client->selectDatabase("vyro");

// collection
$orders = $db->selectCollection("orders");