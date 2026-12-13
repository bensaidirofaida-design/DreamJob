<?php require "config/config.php"; ?>
<?php require "includes/header.php"; ?>
<?php require_once "includes/helpers.php"; ?>
<?php

// Fetch all company logos from the database
$selectLogos = $conn->query("SELECT * FROM company_logo");
$selectLogos->execute();
$logos = $selectLogos->fetchAll(PDO::FETCH_OBJ);

?>

<?php 

  $select = $conn->query("SELECT * FROM jobs  WHERE status = 1 ORDER BY created_at DESC LIMIT 5");
  $select->execute();
  $jobs = $select->fetchAll(PDO::FETCH_OBJ);

  $searches = $conn->query("SELECT COUNT(keyword) AS count, keyword FROM searches GROUP BY keyword ORDER BY count DESC LIMIT 4");
  $searches->execute();
  $allSearches = $searches->fetchAll(PDO::FETCH_OBJ);

  $jobTypes = $conn->query("SELECT DISTINCT job_type FROM jobs WHERE status = 1 ORDER BY job_type")->fetchAll(PDO::FETCH_COLUMN);

  // Fetch community feedback
  
  $stmt = $conn->prepare("SELECT reviews.review
  FROM reviews 
  JOIN users ON reviews.username = users.username 
  ORDER BY reviews.created_at DESC");

$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_OBJ);



  $isLoggedIn = isset($_SESSION['username']);
  
  

?>
    <!-- HOME -->
    <section class="home-section section-hero overlay bg-image" style="background-image: url('images/dreamjob-hero.svg');" id="home-section">

      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-12">
            <div class="mb-5 text-center">
              <h1 class="text-white font-weight-bold">Discover Opportunities.<br>Build Your Future.</h1>
              <p>DreamJob brings job seekers and employers together with clear opportunities, useful tools, and a simpler path from search to hire.</p>
            </div>
            <form method="post" action="search.php" class="search-jobs-form">
              <?php echo jobboard_csrf_field(); ?>
              <div class="row mb-5">
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <input name="job-title" type="text" class="form-control form-control-lg" placeholder="Job title">
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
  <select name="job-region" class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Any location">
    <option value="">Any location</option>

    <?php
    // Assuming you already connected to DB with $conn
    $wilayas = $conn->query("SELECT * FROM wilayas ORDER BY id ASC");
    $wilayas->execute();
    $allWilayas = $wilayas->fetchAll(PDO::FETCH_OBJ);

    foreach ($allWilayas as $wilaya) {
        echo '<option value="' . htmlspecialchars($wilaya->name) . '">' . htmlspecialchars($wilaya->name) . '</option>';
    }
    ?>
  </select>
</div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select name="job-type" class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Any job type">
                    <option value="">Any job type</option>
                    <?php foreach ($jobTypes as $jobType) : ?>
                      <option value="<?php echo htmlspecialchars($jobType, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($jobType, ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                  </select>
</div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block text-white btn-search"><span class="icon-search icon mr-2"></span>Search Job</button>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 popular-keywords">
                  <h3>Trending Keywords:</h3>
                  <ul class="keywords list-unstyled m-0 p-0">
                    <?php foreach($allSearches as $search) : ?>
                      <li><a href="#" class=""><?php echo htmlspecialchars($search->keyword, ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <a href="#next" class="scroll-button smoothscroll">
        <span class=" icon-keyboard_arrow_down"></span>
      </a>

    </section>
    
    <?php


// Fetch number of candidates
$candidates_query = "SELECT COUNT(*) AS total FROM users WHERE LOWER(type) = 'worker'";
$stmt = $conn->prepare($candidates_query);
$stmt->execute();
$candidates = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch number of jobs posted
$jobs_query = "SELECT COUNT(*) AS total FROM jobs";
$stmt = $conn->prepare($jobs_query);
$stmt->execute();
$jobs_posted = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch number of jobs filled
$jobs_filled_query = "SELECT COUNT(*) AS total FROM job_applications";
$stmt = $conn->prepare($jobs_filled_query);
$stmt->execute();
$jobs_filled = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch number of companies
$companies_query = "SELECT COUNT(*) AS total FROM users WHERE LOWER(type) = 'company'";
$stmt = $conn->prepare($companies_query);
$stmt->execute();
$companies = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<section class="py-5 bg-image overlay-primary fixed overlay" id="next" style="background-image: url('images/dreamjob-hero.svg');">
    <div class="container">
        <div class="row mb-5 justify-content-center">
            <div class="col-md-7 text-center">
                <h2 class="section-title mb-2 text-white">DreamJob at a glance</h2>
                <p class="lead text-white">Explore a growing community of candidates, employers, and opportunities.</p>
            </div>
        </div>
        <div class="row pb-0 block__19738 section-counter">
            <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <strong class="number" data-number="<?php echo $candidates; ?>">0</strong>
                </div>
                <span class="caption">Candidates</span>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <strong class="number" data-number="<?php echo $jobs_posted; ?>">0</strong>
                </div>
                <span class="caption">Jobs Posted</span>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <strong class="number" data-number="<?php echo $jobs_filled; ?>">0</strong>
                </div>
                <span class="caption">Applications</span>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <strong class="number" data-number="<?php echo $companies; ?>">0</strong>
                </div>
                <span class="caption">Companies</span>
            </div>
        </div>
    </div>
</section>

    

    <section class="site-section">
      <div class="container">
<!-- button review -->
  


<style>
    #reviewButton {
        position: fixed;
        left: 0;
        top: 50%;
        transform: translateY(-50%) rotate(-90deg);
        background:rgb(2, 224, 213);
        color: white;
        border: none;
        padding: 10px 15px;
        font-size: 10px;
        cursor: pointer;
        border-radius: 5px 5px 0 0;
    }

    #reviewForm {
        position: fixed;
        top: 50%;
        left: 10px;
        transform: translateY(-50%);
        background: rgb(2, 224, 213);
        padding: 15px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        display: none;
        width: 250px;
        border-radius: 5px;
    }
</style>

<script>
    function openReviewForm() {
        <?php if (!$isLoggedIn): ?>
            alert('Login to write a review.');
            return;
        <?php endif; ?>
        document.getElementById('reviewForm').style.display = 'block';
    }
    function closeReviewForm() {
        document.getElementById('reviewForm').style.display = 'none';
    }
</script>

<button id="reviewButton" onclick="openReviewForm()">Write A Review</button>

<div id="reviewForm">
    <form action="submit_review.php" method="POST">
        <?php echo jobboard_csrf_field(); ?>
        <textarea name="review" placeholder="Write your review here..." required style="width:100%; height:80px;"></textarea>
        <button type="submit">Submit</button>
        <button type="button" onclick="closeReviewForm()">Close</button>
    </form>
</div>




        <!-- <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2">43,167 Job Listed</h2>
          </div>
        </div> -->
        
        <ul class="job-listings mb-5">
          <?php foreach($jobs as $job) : ?>
            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
              <a href="jobs/job-single.php?id=<?php echo $job->id; ?>"></a>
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

    <section class="py-5 bg-image overlay-primary fixed overlay" style="background-image: url('images/dreamjob-hero.svg');">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h2 class="text-white">Ready for your next opportunity?</h2>
            <p class="mb-0 text-white lead">Explore current openings and take the next step in your career.</p>
          </div>
          <div class="col-md-3 ml-auto">
            <a href="auth/register.php" class="btn btn-warning btn-block btn-lg">Sign Up</a>
          </div>
        </div>
      </div>
    </section>

    
    <section class="site-section py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-12 text-center mt-4 mb-5">
        <div class="row justify-content-center">
          <div class="col-md-7">
            <h2 class="section-title mb-2">Companies on DreamJob</h2>
            <p class="lead">Discover organizations sharing opportunities and connecting with candidates through DreamJob.</p>
          </div>
        </div>
      </div>

      <!-- Display company logos if available, or show a message -->
      <?php if (empty($logos)): ?>
        <div class="col-12 text-center">
          <p>Company logos will appear here as employers add their profiles.</p>
        </div>
      <?php else: ?>
        <?php foreach($logos as $logo): ?>
          <div class="col-6 col-lg-3 col-md-6 text-center">
  <?php
  $path = "admin-panel/Company_Logo/" . $logo->logo;
  ?>
  <img src="<?php echo $path; ?>" alt="Logo" class="img-fluid">
</div>

        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>


    <?php if (!empty($reviews)) : ?>
    <section class="bg-light pt-5 testimony-full text-center">
    <div class="owl-carousel single-carousel">
        <?php foreach ($reviews as $row) { ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="font-weight-bold">Community feedback</h2>
                    
                    <blockquote class="blockquote">
                        <p class="mb-4">&ldquo;<?php echo htmlspecialchars($row->review); ?>&rdquo;</p>
                    </blockquote>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
    <?php endif; ?>

    <section class="pt-5 bg-image overlay-primary">
      <div class="container">
        <div class="row justify-content-center text-center py-5">
          <div class="col-lg-8">
            <h2 class="text-white">Take the next step in your career</h2>
            <p class="mb-4 lead text-white">Explore current openings or create an account to connect with employers and manage your applications.</p>
            <a href="search.php" class="btn btn-light mr-2">Explore jobs</a>
            <a href="auth/register.php" class="btn btn-primary">Create an account</a>
          </div>
        </div>
      </div>
    </section>
    
<?php require "includes/footer.php"; ?>