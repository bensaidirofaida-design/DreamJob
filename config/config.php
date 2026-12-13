<?php

$host = getenv("DREAMJOB_DB_HOST") ?: "localhost";
$dbname = getenv("DREAMJOB_DB_NAME") ?: "jobboard";
$user = getenv("DREAMJOB_DB_USER") ?: "root";
$password = getenv("DREAMJOB_DB_PASSWORD");

if ($password === false) {
    $password = "";
}

try {
    $conn = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );
} catch (PDOException $e) {
    error_log("DreamJob database connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("DreamJob is temporarily unable to connect to the database.");
}




