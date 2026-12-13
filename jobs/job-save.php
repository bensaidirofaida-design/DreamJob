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

if (!isset($_SESSION['id'], $_SESSION['type']) || $_SESSION['type'] !== 'Worker') {
    http_response_code(403);
    exit('Only signed-in workers can save jobs.');
}

$jobId = filter_var($_POST['job_id'] ?? null, FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if (!$jobId || !in_array($status, ['save', 'delete'], true)) {
    http_response_code(400);
    exit('Invalid saved-job request.');
}

$workerId = (int) $_SESSION['id'];
$job = $conn->prepare("SELECT 1 FROM jobs WHERE id = :id AND status = 1");
$job->execute([':id' => $jobId]);
if (!$job->fetchColumn()) {
    http_response_code(404);
    exit('Job not found.');
}

if ($status === 'save') {
    $existing = $conn->prepare("SELECT 1 FROM saved_jobs WHERE job_id = :job_id AND worker_id = :worker_id");
    $existing->execute([':job_id' => $jobId, ':worker_id' => $workerId]);

    if (!$existing->fetchColumn()) {
        $insert = $conn->prepare("INSERT INTO saved_jobs (job_id, worker_id) VALUES (:job_id, :worker_id)");
        $insert->execute([':job_id' => $jobId, ':worker_id' => $workerId]);
    }
} else {
    $delete = $conn->prepare("DELETE FROM saved_jobs WHERE job_id = :job_id AND worker_id = :worker_id");
    $delete->execute([':job_id' => $jobId, ':worker_id' => $workerId]);
}

header("Location: " . APPURL . "/jobs/job-single.php?id=" . $jobId);
exit;
