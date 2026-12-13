<?php require "../config/config.php"; ?>
<?php require "../includes/header.php"; ?>
<?php require_once "../includes/helpers.php"; ?>

<?php 

    if(isset($_GET['name']) && is_string($_GET['name'])) {
        $name = $_GET['name'];

        $getJobs = $conn->prepare("SELECT * FROM jobs WHERE job_category = :name AND status = 1");
        $getJobs->execute([':name' => $name]);
        $getAllJobs = $getJobs->fetchAll(PDO::FETCH_OBJ);
    } else {
        $name = '';
        $getAllJobs = [];
    }


?>


<section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Jobs in <?php echo htmlspecialchars(ucfirst($name), ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong><?php echo htmlspecialchars(ucfirst($name), ENT_QUOTES, 'UTF-8'); ?></strong></span>
            </div>
          </div>
        </div>
      </div>
</section>

<section class="site-section" id="next">
      <div class="container">

       
        <ul class="job-listings mb-5">
          <?php foreach($getAllJobs as $job) :?>
          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="<?php echo APPURL; ?>/jobs/job-single.php?id=<?php echo $job->id; ?>"></a>
            <div class="job-listing-logo">
              <img src="<?php echo htmlspecialchars(jobboard_job_image_url($job), ENT_QUOTES, 'UTF-8'); ?>" alt="Company logo" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2><?php echo htmlspecialchars($job->job_title, ENT_QUOTES, 'UTF-8'); ?></h2>
                <strong><?php echo htmlspecialchars($job->company_name, ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> <?php echo htmlspecialchars($job->job_region, ENT_QUOTES, 'UTF-8'); ?>
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-<?php if($job->job_type == 'Part Time') { echo 'danger'; } else { echo 'success'; } ?>"><?php echo htmlspecialchars($job->job_type, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            </div>
            
          </li>
          <br>
          <?php endforeach; ?>
       

          

          
        </ul>

     

      </div>
</section>
    

<?php require "../includes/footer.php"; ?>
