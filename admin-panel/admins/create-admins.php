<?php
require_once "../../config/config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
}
require_once "../../includes/helpers.php";

if (!defined("ADMINURL")) {
    define("ADMINURL", rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/"));
}

if (!isset($_SESSION["adminname"])) {
    header("Location: " . ADMINURL . "/admins/login-admins.php");
    exit;
}

$errorMessage = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    jobboard_require_csrf();

    $adminname = trim((string) ($_POST["adminname"] ?? ""));
    $email = strtolower(trim((string) ($_POST["email"] ?? "")));
    $password = (string) ($_POST["password"] ?? "");

    if ($adminname === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
        $errorMessage = "Enter a name, a valid email, and a password of at least 12 characters.";
    } else {
        $existing = $conn->prepare("SELECT 1 FROM admins WHERE email = :email LIMIT 1");
        $existing->execute([":email" => $email]);
        if ($existing->fetchColumn()) {
            $errorMessage = "An administrator with this email already exists.";
        } else {
            $insert = $conn->prepare(
                "INSERT INTO admins (adminname, email, mypassword) VALUES (:adminname, :email, :mypassword)"
            );
            $insert->execute([
                ":adminname" => $adminname,
                ":email" => $email,
                ":mypassword" => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header("Location: " . ADMINURL . "/admins/admins.php");
            exit;
        }
    }
}

require_once "../layouts/header.php";
?>
<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Create Admin</h5>
        <?php if ($errorMessage !== "") : ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></div>
        <?php endif; ?>
        <form method="POST" action="create-admins.php">
          <?php echo jobboard_csrf_field(); ?>
          <div class="form-outline mb-4">
            <label for="admin-name">Admin name</label>
            <input type="text" name="adminname" id="admin-name" class="form-control" required>
          </div>
          <div class="form-outline mb-4">
            <label for="admin-email">Email</label>
            <input type="email" name="email" id="admin-email" class="form-control" required>
          </div>
          <div class="form-outline mb-4">
            <label for="admin-password">Password (minimum 12 characters)</label>
            <input type="password" name="password" id="admin-password" class="form-control" minlength="12" required>
          </div>
          <button type="submit" name="submit" class="btn btn-primary mb-4">Create Admin</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once "../layouts/footer.php"; ?>
