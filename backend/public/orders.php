<?php

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'Smartwatch PHP backend is running!'
]);