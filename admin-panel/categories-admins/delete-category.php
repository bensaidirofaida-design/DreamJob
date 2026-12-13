<?php
session_name("DREAMJOBSESSID");
session_start();
require "../../config/config.php";
require_once "../../includes/helpers.php";

define("ADMINURL", rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/"));

if (!isset($_SESSION['adminname'])) {
    header("Location: " . ADMINURL . "/admins/login-admins.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

jobboard_require_csrf();

$categoryId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$categoryId || $categoryId < 1) {
    http_response_code(400);
    exit('Invalid category ID.');
}

$delete = $conn->prepare("DELETE FROM categories WHERE id = :id");
$delete->execute([':id' => $categoryId]);

header("Location: " . ADMINURL . "/categories-admins/show-categories.php");
exit;
