
<?php 

  if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
  }

  if (!defined("ADMINURL")) {
    define("ADMINURL", rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/"));
  }
  require_once __DIR__ . "/../../includes/helpers.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- This file has been downloaded from Bootsnipp.com. Enjoy! -->
    <title>DreamJob Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?php echo ADMINURL; ?>/../css/custom-bs.css" rel="stylesheet">
    <link href="<?php echo ADMINURL; ?>/styles/style.css" rel="stylesheet">
    <script src="<?php echo ADMINURL; ?>/../js/jquery.min.js"></script>
    <script src="<?php echo ADMINURL; ?>/../js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div id="wrapper">
    <nav class="navbar header-top fixed-top navbar-expand-lg  navbar-dark bg-dark">
      <div class="container">
      <a class="navbar-brand" href="index.php">
  <img src="<?php echo ADMINURL; ?>/../images/dreamjob-mark.svg" alt="" aria-hidden="true" style="height: 40px; margin-right: 10px;">
  DreamJob
</a>




      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    <?php if(isset($_SESSION['adminname'])) : ?>
      <div class="collapse navbar-collapse" id="navbarText">
        <ul class="navbar-nav side-nav" >
          <li class="nav-item">
            <a class="nav-link text-white" style="margin-left: 20px;" href="<?php echo ADMINURL; ?>">Home
              <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/admins/admins.php" style="margin-left: 20px;">Admins</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/categories-admins/show-categories.php" style="margin-left: 20px;">Categories</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/jobs-admins/show-jobs.php" style="margin-left: 20px;">Jobs</a>
          </li> 
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/FAQ/messages.php" style="margin-left: 20px;">FAQ messages</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/Company_logo/Company images.php" style="margin-left: 20px;">Companies helped</a>
          </li>
          <?php endif; ?>
        
        </ul>
        <ul class="navbar-nav ml-md-auto d-md-flex">
          <?php if(isset($_SESSION['adminname'])) : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>">Home
              <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <?php echo htmlspecialchars($_SESSION['adminname'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <form method="post" action="<?php echo ADMINURL; ?>/admins/logout-admins.php">
                <?php echo jobboard_csrf_field(); ?>
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </div> 
          </li>
          <?php else : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ADMINURL; ?>/admins/login-admins.php">login
              <span class="sr-only">(current)</span>
            </a>
          </li>
          <?php endif; ?>
         
                          
          
        </ul>
      </div>
    </div>
    </nav>
    <div class="container">