<?php require "../config/config.php"; ?>
<?php require "../includes/header.php"; ?>
<?php require_once "../includes/helpers.php"; ?>

<?php 

  $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

  if($id !== false && $id !== null && $id > 0) {
    //getting single job info
    $select = $conn->prepare("SELECT * FROM jobs WHERE id = :id");
    $select->execute(['id' => $id]);
    $row = $select->fetch(PDO::FETCH_OBJ);

    if (!$row) {
      http_response_code(404);
      echo '<main class="site-section"><div class="container"><h1>Job not found</h1><p>This job listing is no longer available.</p></div></main>';
      require "../includes/footer.php";
      exit;
    }
   
    //getting related jobs
   $related_jobs = $conn->prepare("SELECT * FROM jobs WHERE job_category = :category AND status = 1 AND id != :id");
   $related_jobs->execute(['category' => $row->job_category, 'id' => $id]);

   $related_job = $related_jobs->fetchAll(PDO::FETCH_OBJ);



   //getting the count of related jobs 
   $job_count = $conn->prepare("SELECT COUNT(*) as job_count FROM jobs WHERE job_category = :category AND status = 1 AND id != :id");
   $job_count->execute(['category' => $row->job_category, 'id' => $id]);

   $job_num = $job_count->fetch(PDO::FETCH_OBJ);

   
    
   

 
  } else {
    http_response_code(404);
    echo '<main class="site-section"><div class="container"><h1>Job not found</h1><p>This job listing is no longer available.</p></div></main>';
    require "../includes/footer.php";
    exit;
  }


  //submitting applications
  if(isset($_POST['submit_application'])) {
    jobboard_require_csrf();

    if (!isset($_SESSION['id'], $_SESSION['type']) || $_SESSION['type'] !== "Worker") {
      http_response_code(403);
      exit('Only signed-in workers can apply for jobs.');
    }

    $worker_id = (int) $_SESSION['id'];
    $existingApplication = $conn->prepare("SELECT 1 FROM job_applications WHERE worker_id = :worker_id AND job_id = :job_id");
    $existingApplication->execute([':worker_id' => $worker_id, ':job_id' => $id]);

    if (!$existingApplication->fetchColumn()) {
      $insert = $conn->prepare("INSERT INTO job_applications (username, email, cv, worker_id,
       job_id, job_title, company_id) VALUES (:username, :email, :cv, :worker_id, :job_id, :job_title, :company_id)");

      $insert->execute([
        ':username' => $_SESSION['username'],
        ':email' => $_SESSION['email'] ?? '',
        ':cv' => $_SESSION['cv'] ?? '',
        ':worker_id' => $worker_id,
        ':job_id' => $id,
        ':job_title' => $row->job_title,
        ':company_id' => $row->company_id
      ]);

      echo "<script>alert('Application sent successfully');</script>";
    }
  }

  //saving jobs 

 


  if(isset($_SESSION['id'])) {
    //checking for worker application 

    $checking_for_application = $conn->prepare("SELECT 1 FROM job_applications WHERE worker_id = :worker_id AND job_id = :job_id");
    $checking_for_application->execute([':worker_id' => (int) $_SESSION['id'], ':job_id' => $id]);


    //checking for saved jobs 

    $checking_for_saved_jobs = $conn->prepare("SELECT 1 FROM saved_jobs WHERE worker_id = :worker_id AND job_id = :job_id");
    $checking_for_saved_jobs->execute([':worker_id' => (int) $_SESSION['id'], ':job_id' => $id]);
  
  }
 

  

  //getting categories 

   $categories = $conn->query("SELECT * FROM categories");
   $categories->execute();

   $allCategories = $categories->fetchAll(PDO::FETCH_OBJ);



?>
    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold"><?php echo htmlspecialchars($row->job_title, ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong><?php echo htmlspecialchars($row->job_title, ENT_QUOTES, 'UTF-8'); ?></strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    
    <section class="site-section">
      <div class="container">
        <div class="row align-items-center mb-5">
          <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="d-flex align-items-center">
              <div class="border p-2 d-inline-block mr-3 rounded">
              <img style="width: 100px; height:100px; margin-bottom:10px" src="<?php echo htmlspecialchars(jobboard_job_image_url($row), ENT_QUOTES, 'UTF-8'); ?>" alt="Company logo">


              </div>
              <div>
                <h2><?php echo htmlspecialchars($row->job_title, ENT_QUOTES, 'UTF-8'); ?></h2>
                <div>
                  <span class="ml-0 mr-2 mb-2"><span class="icon-briefcase mr-2"></span><?php echo htmlspecialchars($row->company_name, ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="m-2"><span class="icon-room mr-2"></span><?php echo htmlspecialchars($row->job_region, ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="m-2"><span class="icon-clock-o mr-2"></span><span class="text-primary"><?php echo htmlspecialchars($row->job_type, ENT_QUOTES, 'UTF-8'); ?></span></span>
                </div>
              </div>
            </div>
          </div>
        </div>
    
        <div class="row">
          <div class="col-lg-8">
            <div class="mb-5">
            <figure class="mb-5">
              <img src="../images/dreamjob-hero.svg" alt="Abstract illustration representing career growth and opportunity" class="img-fluid rounded">
            </figure>

              <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span class="icon-align-left mr-3"></span>Job Description</h3>
              <p><?php echo nl2br(htmlspecialchars($row->job_description, ENT_QUOTES, 'UTF-8')); ?></p>
             
            </div>
            <div class="mb-5">
              <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span class="icon-rocket mr-3"></span>Responsibilities</h3>
              <ul class="list-unstyled m-0 p-0">
                <li class="d-flex align-items-start mb-2"><span class="icon-check_circle mr-2 text-muted"></span><span><?php echo nl2br(htmlspecialchars($row->responsibilities, ENT_QUOTES, 'UTF-8')); ?></span></li>
               
              </ul>
            </div>

            <div class="mb-5">
              <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span class="icon-book mr-3"></span>Education + Experience</h3>
              <ul class="list-unstyled m-0 p-0">
                <li class="d-flex align-items-start mb-2"><span class="icon-check_circle mr-2 text-muted"></span><span><?php echo nl2br(htmlspecialchars($row->education_experience, ENT_QUOTES, 'UTF-8')); ?></span></li>
               
              </ul>
            </div>

            <div class="mb-5">
              <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span class="icon-turned_in mr-3"></span>Other Benefits</h3>
              <ul class="list-unstyled m-0 p-0">
                <li class="d-flex align-items-start mb-2"><span class="icon-check_circle mr-2 text-muted"></span><span><?php echo nl2br(htmlspecialchars($row->other_benifits, ENT_QUOTES, 'UTF-8')); ?></span></li>
                
              </ul>
            </div>

            <?php if(isset($_SESSION['username'])) : ?>
              <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == "Worker") : ?>
                <div class="row">


                    <?php if(  $checking_for_saved_jobs->rowCount() == 0) : ?>
                      <div class="col-md-6">
                        <form action="job-save.php" method="post">
                          <?php echo jobboard_csrf_field(); ?>
                          <input type="hidden" name="job_id" value="<?php echo $id; ?>">
                          <input type="hidden" name="status" value="save">
                          <button type="submit" class="btn btn-block btn-light btn-md"><i class="icon-heart"></i>Save Job</button>
                        </form>
                      </div>
                    <?php else : ?>
                      <div class="col-md-6">
                        <form action="job-save.php" method="post">
                          <?php echo jobboard_csrf_field(); ?>
                          <input type="hidden" name="job_id" value="<?php echo $id; ?>">
                          <input type="hidden" name="status" value="delete">
                          <button type="submit" class="btn btn-block btn-light btn-md"><i class="icon-heart text-danger"></i>Saved Job</button>
                        </form>
                      </div>
                    <?php endif; ?>
                 

                  

                  <?php if($checking_for_application->rowCount() == 0) : ?>

                    <form action="job-single.php?id=<?php echo $id; ?>" method="post">
                      <?php echo jobboard_csrf_field(); ?>
                      
                      <!--job details-->
                      <div class="col-12 col-md-6">
                        <button name="submit_application" type="submit" class="btn btn-block btn-primary btn-md">Apply</button>
                      </div>
                    </form>

                   <?php else: ?> 
                      <div class="col-6">
                        <h4 class="d-inline">You have applied for this job.</h4>
                      </div>
                   <?php endif; ?>

                 
                </div>
                <?php endif; ?>
            <?php else : ?>
              <h2>Sign in to apply for this position.</h2>
            <?php endif; ?>  


            <?php if(isset($_SESSION['username'])) : ?>
              <?php if(isset($_SESSION['type']) AND $_SESSION['type'] == "Company") : ?>
                <?php if(isset($_SESSION['id']) AND $_SESSION['id'] == $row->company_id) : ?>

                  <div class="row mb-5">
  <div class="col-6">
    <a href="<?php echo APPURL; ?>/jobs/job-update.php?id=<?php echo $row->id; ?>" class="btn btn-block btn-light btn-md">Update</a>
  </div>
  <div class="col-6">
    <form action="<?php echo APPURL; ?>/jobs/job-delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete this job?');">
      <?php echo jobboard_csrf_field(); ?>
      <input type="hidden" name="id" value="<?php echo (int) $row->id; ?>">
      <button type="submit" class="btn btn-block btn-danger btn-md">Delete</button>
    </form>
  </div>
</div>


                  
                <?php endif; ?>
              <?php endif; ?>
            <?php endif; ?>

          </div>
          <div class="col-lg-4">
            <div class="bg-light p-3 border rounded mb-4">
              <h3 class="text-primary  mt-3 h5 pl-3 mb-3 ">Job Summary</h3>
              <ul class="list-unstyled pl-3 mb-0">
                <li class="mb-2"><strong class="text-black">Published on:</strong> <?php echo date('M', strtotime($row->created_at))  . ',' .  date('d', strtotime($row->created_at)) . ' ' . date('Y', strtotime($row->created_at)); ?></li>
                <li class="mb-2"><strong class="text-black">Vacancy:</strong> <?php echo htmlspecialchars($row->vacancy, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Employment Status:</strong><?php echo htmlspecialchars($row->job_type, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Experience:</strong><?php echo htmlspecialchars($row->experience, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Job Location:</strong> <?php echo htmlspecialchars($row->job_region, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Salary:</strong><?php echo htmlspecialchars($row->salary, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Gender:</strong><?php echo htmlspecialchars($row->gender, ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Application Deadline:</strong> <?php echo htmlspecialchars(date('M', strtotime($row->application_deadline)) . ',' . date('d', strtotime($row->application_deadline)) . ' ' . date('Y', strtotime($row->application_deadline)), ENT_QUOTES, 'UTF-8'); ?></li>
                <li class="mb-2"><strong class="text-black">Job Category: </strong> <?php echo htmlspecialchars(ucfirst($row->job_category), ENT_QUOTES, 'UTF-8'); ?></li>
              </ul>
            </div>

            <div class="bg-light p-3 border rounded">
              <h3 class="text-primary  mt-3 h5 pl-3 mb-3 ">Share</h3>
              <div class="px-3">
                <a href="<?php echo htmlspecialchars('https://www.facebook.com/sharer/sharer.php?' . http_build_query(['u' => APPURL . '/jobs/job-single.php?id=' . $id, 'quote' => $row->job_title]), ENT_QUOTES, 'UTF-8'); ?>" class="pt-3 pb-3 pr-3 pl-0"><span class="icon-facebook"></span></a>
                <a href="<?php echo htmlspecialchars('https://twitter.com/intent/tweet?' . http_build_query(['text' => $row->job_title, 'url' => APPURL . '/jobs/job-single.php?id=' . $id]), ENT_QUOTES, 'UTF-8'); ?>" class="pt-3 pb-3 pr-3 pl-0"><span class="icon-twitter"></span></a>
                <a href="<?php echo htmlspecialchars('https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode(APPURL . '/jobs/job-single.php?id=' . $id), ENT_QUOTES, 'UTF-8'); ?>" class="pt-3 pb-3 pr-3 pl-0"><span class="icon-linkedin"></span></a>
                
              </div>
            </div>


            <div class="bg-light p-3 border rounded mb-4 mt-4">
              <h3 class="text-primary  mt-3 h5 pl-3 mb-3 ">Categories</h3>
              <ul class="list-unstyled pl-3 mb-0">
                <?php foreach( $allCategories as $category) : ?>
                  <li class="mb-2"><a target="_blank" style="text-decoration: none" href="<?php echo APPURL; ?>/categories/show-jobs.php?name=<?php echo rawurlencode($category->name); ?>"><strong class="text-black"><?php echo htmlspecialchars(ucfirst($category->name), ENT_QUOTES, 'UTF-8'); ?></strong></a></li>
                <?php endforeach; ?>
              </ul>
            </div>

            

          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="next">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2"><?php echo $job_num->job_count; ?> Related Jobs</h2>
          </div>
        </div>
        
        <ul class="job-listings mb-5">
          <?php foreach($related_job as $job) :?>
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
