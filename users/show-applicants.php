<?php require "../config/config.php"; ?>
<?php require_once "../includes/helpers.php"; ?>
<?php 


if (!isset($_SESSION['type']) || $_SESSION['type'] !== "Company") {
    header("location: ".APPURL."");
    exit();
}

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(404);
        exit('Company not found.');
    }

    if ((int) $_SESSION['id'] !== $id) {
        header("location: ".APPURL."");
        exit();
    }

    $select = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $select->execute([':id' => $id]);
    $profile = $select->fetch(PDO::FETCH_OBJ);
    if (!$profile) {
        http_response_code(404);
        exit('Company not found.');
    }

    $getApplicants = $conn->prepare("
    SELECT 
    job_applications.*, 
    users.email AS user_email, 
    users.facebook AS user_facebook, 
    users.username AS user_name,
    users.tel AS user_tel
FROM job_applications 
JOIN users ON job_applications.worker_id = users.id 
WHERE job_applications.company_id = :company_id

");

    $getApplicants->execute([':company_id' => $id]);
    $getApplicant = $getApplicants->fetchAll(PDO::FETCH_OBJ);
} else {
    echo "404";
    exit();
}
?>
<?php require "../includes/header.php"; ?>


<section class="section-hero overlay inner-page bg-image" style="background-image: url('<?php echo APPURL; ?>/images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold"><?php echo htmlspecialchars($profile->username, ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong><?php echo htmlspecialchars($profile->username, ENT_QUOTES, 'UTF-8'); ?></strong></span>
            </div>
          </div>
        </div>
      </div>
</section>

<section class="site-section">
      <div class="container">
        <ul class="job-listings mb-5">
          <?php foreach($getApplicant as $jobApp) : ?>
            <li class="d-block d-sm-flex pb-3 pb-sm-0 align-items-center" style="margin-bottom: 3cm;">

                <div class="job-listing-logo">
                  
                  <a style="text-decoration: none;" target="_blank" class="" href="<?php echo APPURL; ?>/jobs/job-single.php?id=<?php echo (int) $jobApp->job_id; ?>">
                    <img style="width: 100px; height: 100px; object-fit: cover" src="<?php echo htmlspecialchars(jobboard_public_image_url($_SESSION['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="Company profile image" class="img-fluid">
                  </a>
                </div>

                  <div class="d-sm-flex custom-width w-100 justify-content-between mx-4">
                  <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                      <h5><?php echo htmlspecialchars($jobApp->job_title, ENT_QUOTES, 'UTF-8'); ?></h5>
                      <strong></strong>
                  </div>


                  <div class="job-listing-meta">
                      <a style="text-decoration: none;" target="_blank" class="" href="<?php echo APPURL; ?>/users/public-profile.php?id=<?php echo (int) $jobApp->worker_id; ?>"><h5><?php echo htmlspecialchars($jobApp->email, ENT_QUOTES, 'UTF-8'); ?></h5></a>
                  </div>

                  <div class="job-listing-meta">
    <!-- Button to show contact info -->
    <button class="btn btn-info text-white contact-worker-btn" type="button" data-toggle="collapse" data-target="#contact-<?php echo (int) $jobApp->id; ?>">
        Contact Candidate
    </button>

    <!-- Contact Info (hidden by default, with internal scroll if content is large) -->
    <div class="collapse mt-2 contact-info-box" id="contact-<?php echo (int) $jobApp->id; ?>">
        <p><strong>Email:</strong> <?php echo htmlspecialchars($jobApp->user_email); ?></p>

        <p><strong>Phone:</strong> 
            <?php 
            if (!empty($jobApp->user_tel)) {
                echo htmlspecialchars($jobApp->user_tel); 
            } else {
                echo "Not Provided";
            }
            ?>
        </p>

        <?php $facebookUrl = filter_var($jobApp->user_facebook, FILTER_VALIDATE_URL); ?>
        <?php if ($facebookUrl && in_array(strtolower(parse_url($facebookUrl, PHP_URL_SCHEME)), ['http', 'https'], true)) : ?>
            <p>
                <strong>Facebook:</strong> 
                <a href="<?php echo htmlspecialchars($facebookUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo htmlspecialchars($facebookUrl, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </p>
        <?php else : ?>
            <p><strong>Facebook:</strong> Not Provided</p>
        <?php endif; ?>

        <!-- Hide Button -->
        <button class="btn btn-sm btn-secondary mt-2" type="button" data-toggle="collapse" data-target="#contact-<?php echo (int) $jobApp->id; ?>">
            Hide Info
        </button>
    </div>
</div>

<!-- Add this CSS -->
<style>
.contact-info-box {
    max-height: 200px; /* You can adjust this height as you like */
    overflow-y: auto;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f8f9fa;
}
</style>


                </div>
                
            </li>

          <br>
          <?php endforeach; ?>
      </ul>
    </div>
</section>

<?php require "../includes/footer.php"; ?>
