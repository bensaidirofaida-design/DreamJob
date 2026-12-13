<?php
session_name("DREAMJOBSESSID");
session_start();
require "../config/config.php";
require_once "../includes/helpers.php";
define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

jobboard_require_csrf();

if (!isset($_SESSION['id'], $_SESSION['type']) || $_SESSION['type'] !== 'Company') {
    http_response_code(403);
    exit('Only signed-in companies can delete jobs.');
}

$jobId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$jobId || $jobId < 1) {
    http_response_code(400);
    exit('Invalid job ID.');
}

$companyId = (int) $_SESSION['id'];
$job = $conn->prepare("SELECT company_id FROM jobs WHERE id = :id");
$job->execute([':id' => $jobId]);
$ownerId = $job->fetchColumn();

if ($ownerId === false) {
    http_response_code(404);
    exit('Job not found.');
}

if ((int) $ownerId !== $companyId) {
    http_response_code(403);
    exit('You do not own this job.');
}

$delete = $conn->prepare("DELETE FROM jobs WHERE id = :id AND company_id = :company_id");
$delete->execute([':id' => $jobId, ':company_id' => $companyId]);

header("Location: " . APPURL);
exit;
