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

$logoId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$logoId || $logoId < 1) {
    http_response_code(400);
    exit('Invalid logo ID.');
}

$select = $conn->prepare("SELECT logo FROM company_logo WHERE id = :id");
$select->execute([':id' => $logoId]);
$company = $select->fetch(PDO::FETCH_OBJ);
if (!$company) {
    http_response_code(404);
    exit('Company logo not found.');
}

$delete = $conn->prepare("DELETE FROM company_logo WHERE id = :id");
$delete->execute([':id' => $logoId]);

$logoDirectory = realpath(__DIR__ . '/company-logos');
$logoPath = realpath(__DIR__ . '/' . $company->logo);
if ($logoDirectory && $logoPath &&
    strpos($logoPath, $logoDirectory . DIRECTORY_SEPARATOR) === 0 &&
    is_file($logoPath)) {
    unlink($logoPath);
}

header("Location: " . ADMINURL . "/Company_Logo/Company%20images.php");
exit;
