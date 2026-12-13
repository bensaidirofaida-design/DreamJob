<?php
require "../config/config.php";
require "../includes/header.php";
require_once "../includes/helpers.php";

$moreJobs = []; // ✅ Initialize to avoid undefined variable error

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $select = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $profile = $select->fetch(PDO::FETCH_OBJ);

    // Jobs created by this company
    $jobs = $conn->prepare("SELECT * FROM jobs WHERE company_id = :id AND status = 1 LIMIT 5");
    $jobs->bindParam(':id', $id, PDO::PARAM_INT);
    $jobs->execute();
    $moreJobs = $jobs->fetchAll(PDO::FETCH_OBJ);
} else {
    echo "404";
}
?>


   <!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('<?php echo APPURL; ?>/images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
          <h1 class="text-white font-weight-bold">
    <?php echo isset($profile->username) ? htmlspecialchars($profile->username) : 'Guest'; ?>
</h1>

            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>
    <?php echo isset($profile->username) ? htmlspecialchars($profile->username) : 'Guest'; ?>
</strong></span>

            </div>
          </div>
        </div>
      </div>
</section>

<section class="site-section" style="" id="home-section">
      <div class="container">
        <div class="row d-flex justify-content-center">
          <div class="col-md-7">
            <div class="card p-3 py-4">
                    
                    <div class="text-center">
                    <img src="<?php echo htmlspecialchars(jobboard_public_image_url($profile->img ?? ''), ENT_QUOTES, 'UTF-8'); ?>" width="100" class="rounded-circle" alt="<?php echo isset($profile->type) && $profile->type === 'Worker' ? 'Candidate profile image' : 'Company profile image'; ?>">

                    </div>
                    
                    <div class="text-center mt-3">
                    <?php if(isset($_SESSION['type']) && $_SESSION['type'] == 'Company' && isset($profile->type) && $profile->type == 'Worker' && !empty($profile->cv)) : ?>
                        <a class="btn btn-success text-white" href="<?php echo APPURL; ?>/users/download-cv.php?id=<?php echo (int) $profile->id; ?>" role="button">Download CV</a>
<?php endif; ?>

                        <h5 class="mt-2 mb-0">
    <?php echo isset($profile->username) ? htmlspecialchars($profile->username) : 'Guest'; ?>
</h5>


                        <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == 'Worker') :?>
                            <span><?php echo $profile->title; ?></span>
                        <?php endif; ?>

                        <div class="px-4 mt-1">
                        <p class="fonts">
    <?php echo isset($profile->bio) ? htmlspecialchars($profile->bio) : 'No bio available.'; ?>
</p>

                        
                        </div>
                        <div class="px-3">
    <?php if (!empty($profile->facebook)): ?>
        <a href="<?php echo htmlspecialchars($profile->facebook); ?>" target="_blank" class="pt-3 pb-3 pr-3 pl-0 underline-none">
            <span class="icon-facebook"></span>
        </a>
    <?php endif; ?>

    <?php if (!empty($profile->twitter)): ?>
        <a href="<?php echo htmlspecialchars($profile->twitter); ?>" target="_blank" class="pt-3 pb-3 pr-3 pl-0">
            <span class="icon-twitter"></span>
        </a>
    <?php endif; ?>

    <?php if (!empty($profile->linkedin)): ?>
        <a href="<?php echo htmlspecialchars($profile->linkedin); ?>" target="_blank" class="pt-3 pb-3 pr-3 pl-0">
            <span class="icon-linkedin"></span>
        </a>
    <?php endif; ?>
</div>

                        
                    
                        
                    </div>
                    
                
                    
                    
                </div>
            </div>
        </div>

        
      </div>
</section>

<section class="site-section">
      <div class="container">
        <!--  AND $_SESSION['id'] == $id -->
        <?php if(isset($_SESSION['type']) && $_SESSION['type'] == "Company" && isset($_SESSION['id']) && isset($id) && $_SESSION['id'] == $id) : ?> 

          <div class="row mb-5 justify-content-center">
            <div class="col-md-7 text-center">
              <h2 class="section-title mb-2">Jobs Posted by this Company</h2>
            </div>
          </div>
        <?php endif; ?>
        
        <ul class="job-listings mb-5">
    <?php if (!empty($moreJobs)) : ?>
        <?php foreach($moreJobs as $oneJob) : ?>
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
    <?php else : ?>
        <p>No jobs posted by this company.</p> <!-- ✅ Show a message if no jobs exist -->
    <?php endif; ?>
</ul>

   <div>
</section>

<?php require "../includes/footer.php"; ?>
