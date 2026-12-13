<?php
require "../../config/config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
}
require_once "../../includes/helpers.php";
if (!defined("ADMINURL")) {
    define("ADMINURL", rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/"));
}
if (!isset($_SESSION['adminname'])) {
    header("Location: " . ADMINURL . "/admins/login-admins.php");
    exit;
}

$company_logos = $conn->query("SELECT * FROM company_logo")->fetchAll(PDO::FETCH_OBJ);
require "../layouts/header.php";
?>

<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4 d-inline">Company Logos</h5>
        
        <!-- Button to Add a New Company -->
        <a href="create_logo.php" class="btn btn-primary mb-4 text-center float-right">Add Company</a>
        
        <!-- Table for displaying company logos -->
        <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Company Name</th>
              <th scope="col">Logo</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($company_logos as $company_logo) : ?>
              <tr>
                <th scope="row"><?php echo $company_logo->id; ?></th>
                <td><?php echo htmlspecialchars($company_logo->company_name, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><img src="<?php echo htmlspecialchars($company_logo->logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($company_logo->company_name, ENT_QUOTES, 'UTF-8'); ?>" style="width: 50px; height: 50px;"></td>
                <td>
                  <!-- Update button that redirects to the update form for the selected company -->
                  <a href="update_logo.php?id=<?php echo $company_logo->id; ?>" class="btn btn-warning text-white text-center">Update</a>

                  <!-- Delete button to remove the company logo -->
                  <form method="post" action="delete_logo.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this logo?')">
                    <?php echo jobboard_csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $company_logo->id; ?>">
                    <button type="submit" class="btn btn-danger text-center">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table> 
      </div>
    </div>
  </div>
</div>

<?php require "../layouts/footer.php"; ?>             
