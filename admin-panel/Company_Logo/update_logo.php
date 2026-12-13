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

$logoId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$logoId || $logoId < 1) {
    http_response_code(404);
    exit("Invalid company logo ID.");
}

$select = $conn->prepare("SELECT id, company_name, logo FROM company_logo WHERE id = :id");
$select->execute([':id' => $logoId]);
$company = $select->fetch(PDO::FETCH_OBJ);
if (!$company) {
    http_response_code(404);
    exit("Company logo not found.");
}

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    jobboard_require_csrf();
    $companyName = trim($_POST['company_name'] ?? '');
    $logoUpload = jobboard_validate_upload($_FILES['logo'] ?? [], [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
        'image/webp' => ['webp']
    ], 5 * 1024 * 1024);

    if ($companyName === '') {
        $errorMessage = "Company name is required.";
    } elseif ($logoUpload['error'] !== null) {
        $errorMessage = $logoUpload['error'];
    } else {
        $logoPath = $company->logo;
        $newLogoPath = null;
        if ($logoUpload['has_file']) {
            $newLogoName = jobboard_new_upload_name($logoUpload['extension']);
            $newLogoPath = "company-logos/" . $newLogoName;
            if (!move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . "/" . $newLogoPath)) {
                $errorMessage = "The logo could not be saved.";
            } else {
                $logoPath = $newLogoPath;
            }
        }

        if ($errorMessage === '') {
            $update = $conn->prepare("UPDATE company_logo SET company_name = :company_name, logo = :logo WHERE id = :id");
            $update->execute([
                ':company_name' => $companyName,
                ':logo' => $logoPath,
                ':id' => $logoId
            ]);

            if ($newLogoPath !== null) {
                $logoDirectory = realpath(__DIR__ . "/company-logos");
                $oldLogoPath = realpath(__DIR__ . "/" . $company->logo);
                if ($logoDirectory && $oldLogoPath &&
                    strpos($oldLogoPath, $logoDirectory . DIRECTORY_SEPARATOR) === 0 &&
                    is_file($oldLogoPath)) {
                    unlink($oldLogoPath);
                }
            }

            header("Location: " . ADMINURL . "/Company_Logo/Company%20images.php");
            exit;
        }
    }
}

require "../layouts/header.php";
?>

<div class="row">
  <div class="col">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Update Company Logo</h5>
        <?php if ($errorMessage !== '') : ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form action="update_logo.php?id=<?php echo (int) $logoId; ?>" method="POST" enctype="multipart/form-data">
          <?php echo jobboard_csrf_field(); ?>
          <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" id="company_name" class="form-control" value="<?php echo htmlspecialchars($company->company_name, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="form-group">
            <label for="logo">Replace Logo (optional)</label>
            <input type="file" name="logo" id="logo" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
          </div>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require "../layouts/footer.php"; ?>
