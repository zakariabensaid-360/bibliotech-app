<?php 


$dsn = "mysql:host=localhost;dbname=database;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $db = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    ]);

} catch (\PDOException $e) {
    error_log($e->getMessage());
    exit("Database connection failed.");
}

?>