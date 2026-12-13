<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
}

require "../config/config.php";

if (!isset($_SESSION['type']) || $_SESSION['type'] !== "Company") {
    http_response_code(403);
    exit("Only signed-in employers can download candidate CVs.");
}

$candidateId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$candidateId || $candidateId < 1) {
    http_response_code(400);
    exit("Invalid candidate ID.");
}

$candidateQuery = $conn->prepare("SELECT cv FROM users WHERE id = :id AND type = 'Worker'");
$candidateQuery->execute([':id' => $candidateId]);
$cvName = $candidateQuery->fetchColumn();

if (!is_string($cvName) || $cvName === '') {
    http_response_code(404);
    exit("CV not found.");
}

$uploadDirectory = realpath(__DIR__ . "/user-cvs");
$cvPath = realpath(__DIR__ . "/user-cvs/" . basename($cvName));
if (!$uploadDirectory || !$cvPath ||
    strpos($cvPath, $uploadDirectory . DIRECTORY_SEPARATOR) !== 0 ||
    !is_file($cvPath)) {
    http_response_code(404);
    exit("CV not found.");
}

$allowedTypes = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];
$extension = strtolower(pathinfo($cvPath, PATHINFO_EXTENSION));
$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($cvPath);
if (!isset($allowedTypes[$extension]) || $mimeType !== $allowedTypes[$extension]) {
    http_response_code(404);
    exit("CV not found.");
}

header("Content-Type: " . $mimeType);
header("Content-Length: " . filesize($cvPath));
header('Content-Disposition: attachment; filename="candidate-cv.' . $extension . '"');
header("Cache-Control: private, no-store");
header("X-Content-Type-Options: nosniff");
readfile($cvPath);
exit;
