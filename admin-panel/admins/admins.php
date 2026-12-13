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

$admins = $conn->query("SELECT id, adminname, email FROM admins ORDER BY id")->fetchAll(PDO::FETCH_OBJ);

require_once "../layouts/header.php";
?>
<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4 d-inline">Admins</h5>
        <a href="<?php echo ADMINURL; ?>/admins/create-admins.php" class="btn btn-primary mb-4 text-center float-right">Create Admin</a>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr><th scope="col">#</th><th scope="col">Admin name</th><th scope="col">Email</th></tr>
            </thead>
            <tbody>
              <?php foreach ($admins as $admin) : ?>
                <tr>
                  <th scope="row"><?php echo (int) $admin->id; ?></th>
                  <td><?php echo htmlspecialchars($admin->adminname, ENT_QUOTES, "UTF-8"); ?></td>
                  <td><?php echo htmlspecialchars($admin->email, ENT_QUOTES, "UTF-8"); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once "../layouts/footer.php"; ?>
