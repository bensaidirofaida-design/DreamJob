<?php require "../config/config.php"; ?>
<?php require_once "../includes/helpers.php"; ?>

<?php 

if (!isset($_SESSION['type']) || $_SESSION['type'] !== "Worker") {
    if (session_status() === PHP_SESSION_NONE) {
        session_name("DREAMJOBSESSID");
        session_start();
    }
    header("location: ".APPURL."");
    exit();
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    if (!isset($_SESSION['id']) || $_SESSION['id'] != $id) {
        header("location: ".APPURL."");
        exit();
    }

    // Fetch user profile
    $select = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $select->execute(['id' => $id]);
    $profile = $select->fetch(PDO::FETCH_OBJ);

    // Fetch saved jobs
    $jobImageColumn = jobboard_job_image_column($conn);
    $saved_jobs = $conn->prepare("
        SELECT jobs.id AS id, jobs.{$jobImageColumn} AS company_image, jobs.company_name AS company_name,
               jobs.job_region AS job_region, jobs.job_type AS job_type, jobs.job_title AS job_title
        FROM jobs
        JOIN saved_jobs ON jobs.id = saved_jobs.job_id
        WHERE worker_id = :id
    ");
    $saved_jobs->execute(['id' => $id]);
    $jobs = $saved_jobs->fetchAll(PDO::FETCH_OBJ);
}

?>
<?php require "../includes/header.php"; ?>

<section class="section-hero overlay inner-page bg-image" style="background-image: url('<?php echo APPURL; ?>/images/dreamjob-hero.svg');" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">
                    <?php echo isset($profile->username) ? htmlspecialchars($profile->username) : 'Guest'; ?>
                </h1>

                <div class="custom-breadcrumbs">
                    <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
                    <span class="text-white"><strong>
                        <?php echo isset($profile->username) ? htmlspecialchars($profile->username) : 'Guest'; ?>
                    </strong></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-section">
    <div class="container">
        <div class="row mb-5 justify-content-center">
            <div class="col-md-7 text-center">
                <h2 class="section-title mb-2">Saved Jobs</h2>
            </div>
        </div>

        <?php if (!empty($jobs)) : ?>
            <ul class="job-listings mb-5">
                <?php foreach ($jobs as $oneJob) : ?>
                    <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                        <a href="<?php echo APPURL; ?>/jobs/job-single.php?id=<?php echo $oneJob->id; ?>"></a>
                        <div class="job-listing-logo">
                            <img src="<?php echo htmlspecialchars(jobboard_job_image_url($oneJob), ENT_QUOTES, 'UTF-8'); ?>" alt="Company logo" class="img-fluid">
                        </div>

                        <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                            <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                                <h2><?php echo htmlspecialchars($oneJob->job_title); ?></h2>
                                <strong><?php echo htmlspecialchars($oneJob->company_name); ?></strong>
                            </div>
                            <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                                <span class="icon-room"></span> <?php echo htmlspecialchars($oneJob->job_region); ?>
                            </div>
                            <div class="job-listing-meta">
                                <span class="badge badge-<?php echo ($oneJob->job_type == 'Part Time') ? 'danger' : 'success'; ?>">
                                    <?php echo htmlspecialchars($oneJob->job_type); ?>
                                </span>
                            </div>
                        </div>
                    </li>
                    <br>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="text-center">No saved jobs found.</p>
        <?php endif; ?>
    </div>
</section>

<?php require "../includes/footer.php"; ?>
