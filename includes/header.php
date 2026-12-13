<?php 

  if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
  }

  if (!defined("APPURL")) {
    define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));
  }
  require_once __DIR__ . "/helpers.php";

?>
<!doctype html>
<html lang="en">
  <head>
    <title>DreamJob | Discover Opportunities. Build Your Future.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Discover career opportunities, connect with employers, and manage your job search with DreamJob." />
    <meta name="keywords" content="" />
    <meta name="author" content="Benhafsa Mehadji Kaddour" />
    <link rel="icon" type="image/svg+xml" href="<?php echo APPURL; ?>/images/dreamjob-mark.svg">
    
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/custom-bs.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/fonts/icomoon/style.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/fonts/line-icons/style.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/animate.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/quill.snow.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/design-system.css">
  </head>
  <body id="top">

  <!-- <div id="overlayer"></div>
  <div class="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div> -->
    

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
        <div class="site-logo col-6">
  <a href="<?php echo APPURL; ?>">
  <img src="<?php echo APPURL; ?>/images/dreamjob-mark.svg" alt="" aria-hidden="true">
    <span>DreamJob</span>
  </a>
</div>


          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-inline d-xl-block ml-0 pl-0">
              <li><a href="<?php echo APPURL; ?>"  class="nav-link active">Home</a></li>
              <li><a href="<?php echo APPURL; ?>/about.php">About</a></li>
              <li><a href="<?php echo APPURL; ?>/contact.php">Contact</a></li>
              <li><a href="<?php echo APPURL; ?>/gerneral/workers.php">Candidates</a></li>
              <li><a href="<?php echo APPURL; ?>/gerneral/companies.php">Companies</a></li>


              <?php if(isset($_SESSION['username'])) : ?>
                  <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == "Company") : ?>
                    <li class="d-lg-inline"><a href="<?php echo APPURL; ?>/jobs/post-job.php"><span class="mr-2">+</span> Post a Job</a></li>
                  <?php endif; ?>
                  <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                  </a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="<?php echo APPURL; ?>/users/public-profile.php?id=<?php echo $_SESSION['id']; ?>">Public profile</a>
                    <a class="dropdown-item" href="<?php echo APPURL; ?>/users/update-profile.php?upd_id=<?php echo $_SESSION['id']; ?>">Update profile</a>
                    <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == "Worker") : ?>
                      <a class="dropdown-item" href="<?php echo APPURL; ?>/users/saved_jobs.php?id=<?php echo $_SESSION['id']; ?>">Saved Jobs</a>
                    <?php endif; ?>
                    <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == "Company") : ?>
                      <a class="dropdown-item" href="<?php echo APPURL; ?>/users/show-applicants.php?id=<?php echo $_SESSION['id']; ?>">Show Applicants</a>
                    <?php endif; ?>
                    <div class="dropdown-divider"></div>
                    <form method="post" action="<?php echo APPURL; ?>/auth/logout.php">
                      <?php echo jobboard_csrf_field(); ?>
                      <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                  </div>
                </li>

              <?php else: ?>  

            
             
                <li class="d-lg-inline"><a href="<?php echo APPURL; ?>/auth/login.php">Log In</a></li>
                <li class="d-lg-inline"><a href="<?php echo APPURL; ?>/auth/register.php">Register</a></li>
              <?php endif; ?>
            </ul>
          </nav>
          <div class="right-cta-menu d-flex align-items-center">
            <button type="button" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none" aria-label="Toggle navigation" aria-expanded="false">
              <span class="icon-menu h3" aria-hidden="true"></span>
            </button>
          </div>
      
        </div>
      </div>
    </header>