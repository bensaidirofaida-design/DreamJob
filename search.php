<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
}

require "config/config.php";
require_once "includes/helpers.php";

if (!defined("APPURL")) {
    define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));
}

$searchRes = [];
$searchTerm = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    jobboard_require_csrf();

    $jobTitle = trim($_POST['job-title'] ?? '');
    $jobRegion = trim($_POST['job-region'] ?? '');
    $jobType = trim($_POST['job-type'] ?? '');

    if ($jobTitle === '' && $jobRegion === '' && $jobType === '') {
        header("Location: " . APPURL);
        exit;
    }

    $searchTerm = $jobTitle !== '' ? $jobTitle : ($jobRegion !== '' ? $jobRegion : $jobType);
    $insert = $conn->prepare("INSERT INTO searches (keyword) VALUES (:keyword)");
    $insert->execute([':keyword' => $searchTerm]);

    $search = $conn->prepare(
        "SELECT * FROM jobs
         WHERE job_title LIKE :job_title
           AND job_region LIKE :job_region
           AND job_type LIKE :job_type
           AND status = 1"
    );
    $search->execute([
        ':job_title' => '%' . $jobTitle . '%',
        ':job_region' => '%' . $jobRegion . '%',
        ':job_type' => '%' . $jobType . '%'
    ]);
    $searchRes = $search->fetchAll(PDO::FETCH_OBJ);
}

require "includes/header.php";
?>
<section class="section-hero overlay inner-page bg-image" style="background-image: url('<?php echo APPURL; ?>/images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Search results</h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Search</strong></span>
            </div>
          </div>
        </div>
      </div>
</section>

<section class="site-section">
      <div class="container">
      
        
        <ul class="job-listings mb-5">
            <?php if(count($searchRes) > 0) : ?>
                <?php foreach($searchRes as $oneJob) : ?>
                <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                    <a href="<?php echo APPURL; ?>/jobs/job-single.php?id=<?php echo $oneJob->id; ?>"></a>
                    <div class="job-listing-logo">
                    <img src="<?php echo htmlspecialchars(jobboard_job_image_url($oneJob), ENT_QUOTES, 'UTF-8'); ?>" alt="Company logo" class="img-fluid">
                    </div>

                    <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                    <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                        <h2><?php echo htmlspecialchars($oneJob->job_title, ENT_QUOTES, 'UTF-8'); ?></h2>
                        <strong><?php echo htmlspecialchars($oneJob->company_name, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>
                    <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                        <span class="icon-room"></span> <?php echo htmlspecialchars($oneJob->job_region, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="job-listing-meta">
                        <span class="badge badge-<?php if($oneJob->job_type == 'Part Time') { echo 'danger'; } else { echo 'success'; } ?>"><?php echo htmlspecialchars($oneJob->job_type, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    </div>
                    
                </li>
                <br>
                <?php endforeach; ?>
            <?php else : ?>
                 <div class="alert alert-info">
                   <?php echo $_SERVER['REQUEST_METHOD'] === 'POST'
                       ? 'No jobs matched your search. Try adjusting your filters.'
                       : 'Use the homepage search form to discover current opportunities.'; ?>
                 </div>
            <?php endif; ?>
      </ul>
   <div>
</section>
<?php require "includes/footer.php"; ?>
