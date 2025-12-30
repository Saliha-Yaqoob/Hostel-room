<?php
require 'vendor/autoload.php';

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->hostel_management; 
    
    // Collections
    $usersCollection = $db->users;
    $requestsCollection = $db->requests;
    $messagesCollection = $db->messages; // Nayi collection contact messages ke liye
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>