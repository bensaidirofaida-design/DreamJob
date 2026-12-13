<?php require "../config/config.php"; ?>
<?php require "../includes/header.php"; ?>

<?php 


    $select = $conn->query("SELECT * FROM users WHERE type='Worker'");
    $select->execute();

    $allWorkers = $select->fetchAll(PDO::FETCH_OBJ);
   


?>
   <!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('<?php echo APPURL; ?>/images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Candidates</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Candidates</strong></span>
            </div>
          </div>
        </div>
      </div>
</section>

<section class="site-section" style="" id="home-section">
      <div class="container">
        <div class="row">
            <?php foreach($allWorkers as $worker) : ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card w-100">
                    <img class="card-img-top" style="height:200px" src="<?php echo APPURL; ?>/images/company-placeholder.svg" alt="Candidate profile placeholder">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($worker->username, ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($worker->bio ?? '', 0, 50), ENT_QUOTES, 'UTF-8'); ?></p>
                        <a target="_blank" rel="noopener noreferrer" href="../users/public-profile.php?id=<?php echo (int) $worker->id; ?>" class="btn btn-primary">View profile</a>
                    </div>
                </div>
                <br>

            </div>
            <?php endforeach; ?>
        </div>
     </div>
</section>
<?php require "../includes/footer.php"; ?>
