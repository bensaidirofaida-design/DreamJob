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

  // Initialize variables for error messages
  $errorMessage = '';
  $successMessage = '';

  // Check if the form is submitted
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    jobboard_require_csrf();
    $company_name = trim($_POST['company_name'] ?? '');
    $logoUpload = jobboard_validate_upload($_FILES['logo'] ?? [], [
      'image/jpeg' => ['jpg', 'jpeg'],
      'image/png' => ['png'],
      'image/gif' => ['gif'],
      'image/webp' => ['webp']
    ], 5 * 1024 * 1024);

    if ($company_name === '') {
      $errorMessage = "Company name is required.";
    } elseif ($logoUpload['error'] !== null) {
      $errorMessage = $logoUpload['error'];
    } elseif (!$logoUpload['has_file']) {
      $errorMessage = "Please upload a logo for the company.";
    } else {
      $logo = jobboard_new_upload_name($logoUpload['extension']);
      $logo_path = 'company-logos/' . $logo;

      if (move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/' . $logo_path)) {
        // Insert the company name and logo into the database
        $insert = $conn->prepare("INSERT INTO company_logo (company_name, logo) VALUES (?, ?)");
        if ($insert->execute([$company_name, $logo_path])) {
          $successMessage = "Company and logo have been added successfully!";
        } else {
          $errorMessage = "There was an error adding the company. Please try again.";
        }
      } else {
        $errorMessage = "The logo could not be saved.";
      }
    }
  }
require "../layouts/header.php";
?>

<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Add Company Logo</h5>

        <?php if ($errorMessage) : ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($successMessage) : ?>
          <div class="alert alert-success"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <!-- Form to Add Company and Logo -->
        <form action="" method="POST" enctype="multipart/form-data">
          <?php echo jobboard_csrf_field(); ?>
          <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" id="company_name" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label for="logo">Logo</label>
            <input type="file" name="logo" id="logo" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" required>
          </div>
          
          <button type="submit" class="btn btn-primary">Add Company</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require "../layouts/footer.php"; ?>
