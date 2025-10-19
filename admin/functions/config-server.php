<?php
// Database configuration
$host = "localhost";
$dbname   = "mostafaa_sindbad_site";         
$username = "mostafaa_marketing";            
$password = "sindbad20252024";              

try {
    // Create connection using PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set charset to utf8
    $conn->exec("SET NAMES utf8");
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}
?> 