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

$jobId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$currentStatus = filter_var($_POST['status'] ?? null, FILTER_VALIDATE_INT);
if (!$jobId || $jobId < 1 || !in_array($currentStatus, [0, 1], true)) {
    http_response_code(400);
    exit('Invalid job status request.');
}

$newStatus = $currentStatus === 1 ? 0 : 1;
$update = $conn->prepare("UPDATE jobs SET status = :status WHERE id = :id");
$update->execute([':status' => $newStatus, ':id' => $jobId]);

header("Location: " . ADMINURL . "/jobs-admins/show-jobs.php");
exit;
