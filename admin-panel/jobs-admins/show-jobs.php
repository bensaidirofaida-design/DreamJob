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

$jobs = $conn->query("SELECT * FROM jobs")->fetchAll(PDO::FETCH_OBJ);
require "../layouts/header.php";
?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">Jobs</h5>
            
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">job title</th>
                    <th scope="col">category</th>
                    <th scope="col">company</th>
                    <th scope="col">status</th>
                    <th scope="col">delete</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($jobs as $job) : ?>
                  <tr>
                    <th scope="row"><?php echo $job->id; ?></th>
                    <td><?php echo htmlspecialchars($job->job_title, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($job->job_category, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($job->company_name, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                      <form method="post" action="<?php echo ADMINURL; ?>/jobs-admins/status-jobs.php">
                        <?php echo jobboard_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int) $job->id; ?>">
                        <input type="hidden" name="status" value="<?php echo (int) $job->status; ?>">
                        <?php if($job->status == 1) : ?>
                          <button type="submit" class="btn btn-danger text-center">unverfied</button>
                        <?php else : ?>
                          <button type="submit" class="btn btn-success text-center">verfied</button>
                        <?php endif; ?>
                      </form>
                    </td>
                    <td>
                      <form method="post" action="<?php echo ADMINURL; ?>/jobs-admins/delete-jobs.php" onsubmit="return confirm('Delete this job?');">
                        <?php echo jobboard_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int) $job->id; ?>">
                        <button type="submit" class="btn btn-danger text-center">delete</button>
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
