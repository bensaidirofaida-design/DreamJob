<?php
/**
 * Local CLI utility to create or reset a DreamJob administrator account.
 * Run from the project root. Never expose this script through the web.
 */
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require __DIR__ . "/../config/config.php";

$email = trim((string) (getenv("DREAMJOB_ADMIN_EMAIL") ?: "admin001@dreamjob.example"));
$password = getenv("DREAMJOB_ADMIN_PASSWORD");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Invalid DREAMJOB_ADMIN_EMAIL.\n");
    exit(1);
}
if (!is_string($password) || strlen($password) < 12) {
    fwrite(STDERR, "Set DREAMJOB_ADMIN_PASSWORD to a password of at least 12 characters.\n");
    exit(1);
}

try {
    $conn->beginTransaction();

    $find = $conn->prepare("SELECT id FROM admins WHERE email = :email LIMIT 1");
    $find->execute([":email" => $email]);
    $admin = $find->fetch(PDO::FETCH_ASSOC);

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($admin) {
        $update = $conn->prepare(
            "UPDATE admins SET mypassword = :password WHERE id = :id"
        );
        $update->execute([":password" => $hash, ":id" => $admin["id"]]);
        $action = "updated";
    } else {
        $insert = $conn->prepare(
            "INSERT INTO admins (adminname, email, mypassword) VALUES (:name, :email, :password)"
        );
        $insert->execute([
            ":name" => "DreamJob Administrator",
            ":email" => $email,
            ":password" => $hash,
        ]);
        $action = "created";
    }

    $conn->commit();
    fwrite(STDOUT, "Administrator account {$action} successfully.\n");
    fwrite(STDOUT, "Login email: {$email}\n");
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("DreamJob admin password setup failed: " . $e->getMessage());
    fwrite(STDERR, "Admin setup failed. Check the database connection and admins table.\n");
    exit(1);
}
