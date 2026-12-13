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

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Invalid category ID.');
}

$select = $conn->prepare("SELECT * FROM categories WHERE id = :id");
$select->execute([':id' => $id]);
$category = $select->fetch(PDO::FETCH_OBJ);
if (!$category) {
    http_response_code(404);
    exit('Category not found.');
}

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    jobboard_require_csrf();
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $errorMessage = "A category name is required.";
    } else {
        $update = $conn->prepare("UPDATE categories SET name = :name WHERE id = :id");
        $update->execute([':name' => $name, ':id' => $id]);
        header("Location: " . ADMINURL . "/categories-admins/show-categories.php");
        exit;
    }
}
require "../layouts/header.php";
?>
       <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Update Categories</h5>
              <?php if ($errorMessage !== '') : ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
              <?php endif; ?>
          <form method="POST" action="update-category.php?id=<?php echo $id; ?>">
                <?php echo jobboard_csrf_field(); ?>
                <!-- Email input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" value="<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>" name="name" id="form2Example1" class="form-control" placeholder="name" />
                 
                </div>

      
                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
<?php require "../layouts/footer.php"; ?>           
