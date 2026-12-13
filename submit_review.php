<?php
require "config/config.php"; // Ensure this path is correct
session_name("DREAMJOBSESSID");
session_start();
require_once "includes/helpers.php";

if (!isset($_SESSION['username'])) {
    die("Unauthorized access.");
}

// Check if $conn is set
if (!isset($conn)) {
    die("Database connection not established.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    jobboard_require_csrf();
    $username = $_SESSION['username'];
    $review = trim($_POST['review']);

    if (!empty($review)) {
        try {
            $stmt = $conn->prepare("INSERT INTO reviews (username, review) VALUES (:username, :review_text)");
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":review_text", $review, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                echo "Review submitted successfully.";
            } else {
                echo "Error submitting review.";
            }
        } catch (PDOException $e) {
            echo "Database error: " . $e->getMessage();
        }
    } else {
        echo "Review cannot be empty.";
    }
}
?>
