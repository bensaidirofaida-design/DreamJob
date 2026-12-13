<?php
require "config/config.php";
define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));
?>
<!doctype html>
<html lang="en">
  <head>
    <title>About DreamJob | Built for better careers</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Learn how DreamJob connects candidates and employers through a simpler job search and hiring experience." />
    <meta name="keywords" content="" />
    <meta name="author" content="Benhafsa Mehadji Kaddour" />
    <link rel="icon" type="image/svg+xml" href="images/dreamjob-mark.svg">
    
    <link rel="stylesheet" href="css/custom-bs.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="fonts/line-icons/style.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/quill.snow.css">
    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/design-system.css">
  </head>
  <body id="top">

  <div id="overlayer"></div>
  <div class="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>
    

<div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div> <!-- .site-mobile-menu -->
    

    <!-- NAVBAR -->
    <header class="site-navbar mt-3">
      <div class="container-fluid">
        <div class="row align-items-center">
        <a class="site-logo col-6" href="index.php">
  <img src="images/dreamjob-mark.svg" alt="" aria-hidden="true">
  <span>DreamJob</span>
</a>


          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="index.php" class="nav-link">Home</a></li>
              <li><a href="about.php" class="active">About</a></li>
              
            
              <li><a href="contact.php">Contact</a></li>
              <li class="d-lg-none"><a href="jobs/post-job.php"><span class="mr-2">+</span> Post a Job</a></li>
              <li class="d-lg-none"><a href="auth/login.php">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex align-items-center col-6">

            <div class="ml-auto">
              <a href="jobs/post-job.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Post a Job</a>
              <a href="auth/login.php" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>
    </header>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">About Us</h1>
            <div class="custom-breadcrumbs">
              <a href="index.php">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>About Us</strong></span>
            </div>
          </div>
        </div>
      </div>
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
                <p class="lead text-white">A clear view of the candidates, employers, and opportunities on the platform.</p>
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

    
<section class="site-section pb-0">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <img src="images/dreamjob-hero.svg" alt="Abstract illustration of a rising path toward career opportunities" class="dreamjob-illustration">
      </div>
   
 

          <div class="col-lg-5 ml-auto">
            <h2 class="section-title mb-3">A better way to find the right fit</h2>
            <p class="lead">DreamJob helps candidates discover relevant roles and gives employers a practical way to reach qualified talent.</p>
            <p>Employers can publish opportunities and review applications. Candidates can explore listings, build a profile, and manage their applications in one place.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section pt-0">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            <img src="images/dreamjob-hero.svg" alt="Abstract illustration representing professional growth" class="dreamjob-illustration">
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Designed for candidates and employers</h2>
            <p class="lead">Whether you are searching for your next role or building a team, DreamJob keeps the essential steps easy to find.</p>
            <p>Candidates can search and save jobs, apply to openings, and maintain their profile. Employers can manage job posts and review candidate applications.</p>
          </div>
        </div>
      </div>
    </section>

   
    <section class="site-section bg-light">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-lg-8">
            <h2 class="section-title">A better way to find the right fit</h2>
            <p class="lead">DreamJob brings employers and candidates together in one clear, easy-to-use platform.</p>
            <p>Discover Opportunities. Build Your Future. DreamJob is an independent portfolio project created by Benhafsa Mehadji Kaddour.</p>
          </div>
        </div>
      </div>
    </section>

    <?php require "includes/footer.php"; ?>