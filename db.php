<?php
$host = "localhost";
$dbname = "musanav1_skillhub123";
$username = "musanav1_skillhubproject";
$password = "skillhub@1234";

try {
    $con = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
