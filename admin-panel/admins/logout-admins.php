<?php
session_name("DREAMJOBSESSID");
session_start();
require_once "../../includes/helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

jobboard_require_csrf();
$_SESSION = [];
session_regenerate_id(true);
session_destroy();

header("Location: " . rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/") . "/admins/login-admins.php");
exit;