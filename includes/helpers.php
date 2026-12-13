<?php

function jobboard_csrf_token()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name("DREAMJOBSESSID");
        session_start();
    }

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) ||
        strlen($_SESSION['csrf_token']) !== 64) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function jobboard_csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(jobboard_csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function jobboard_verify_csrf_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) || !is_string($_POST['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function jobboard_require_csrf()
{
    if (!jobboard_verify_csrf_token()) {
        http_response_code(400);
        exit('Invalid or missing request token.');
    }
}

function jobboard_validate_upload($file, $allowedTypes, $maxBytes)
{
    if (!is_array($file) || !isset($file['error'], $file['name'], $file['tmp_name']) ||
        !is_int($file['error']) || !is_string($file['name']) || !is_string($file['tmp_name'])) {
        return ['error' => 'The uploaded file is invalid.', 'extension' => null, 'has_file' => false];
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => null, 'extension' => null, 'has_file' => false];
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['error' => 'The uploaded file could not be verified.', 'extension' => null, 'has_file' => true];
    }

    $size = filesize($file['tmp_name']);
    if ($size === false || $size > $maxBytes) {
        return ['error' => 'The uploaded file exceeds the allowed size.', 'extension' => null, 'has_file' => true];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mimeType === false || !isset($allowedTypes[$mimeType]) ||
        !in_array($extension, $allowedTypes[$mimeType], true)) {
        return ['error' => 'The uploaded file type is not allowed.', 'extension' => null, 'has_file' => true];
    }

    if (strpos($mimeType, 'image/') === 0 && getimagesize($file['tmp_name']) === false) {
        return ['error' => 'The uploaded image is invalid.', 'extension' => null, 'has_file' => true];
    }

    return [
        'error' => null,
        'extension' => $allowedTypes[$mimeType][0],
        'has_file' => true
    ];
}

function jobboard_new_upload_name($extension)
{
    return bin2hex(random_bytes(16)) . '.' . $extension;
}

function jobboard_public_image_url($filename)
{
    $filename = basename((string) $filename);
    $imagePath = __DIR__ . "/../users/user-images/" . $filename;

    if ($filename === "" || !is_file($imagePath)) {
        return APPURL . "/images/company-placeholder.svg";
    }

    return APPURL . "/users/user-images/" . rawurlencode($filename);
}

function jobboard_job_image_url($job)
{
    return jobboard_public_image_url($job->company_image ?? $job->jobimg ?? "");
}

function jobboard_job_image_column($conn)
{
    $columns = $conn->query("SHOW COLUMNS FROM jobs")->fetchAll(PDO::FETCH_COLUMN);

    if (in_array("company_image", $columns, true)) {
        return "company_image";
    }

    if (in_array("jobimg", $columns, true)) {
        return "jobimg";
    }

    throw new RuntimeException("The jobs table has no supported company image column.");
}
