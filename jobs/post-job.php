<?php

require "../config/config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_name("DREAMJOBSESSID");
    session_start();
}
require_once "../includes/helpers.php";
if (!defined("APPURL")) {
    define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));
}

if (!isset($_SESSION['id'], $_SESSION['type']) || $_SESSION['type'] !== "Company") {
    header("Location: " . APPURL);
    exit;
}

$wilayas_stmt = $conn->prepare("SELECT * FROM wilayas ORDER BY name ASC");
$wilayas_stmt->execute();
$wilayas = $wilayas_stmt->fetchAll(PDO::FETCH_ASSOC);

$get_categories = $conn->query("SELECT * FROM categories");
$get_categories->execute();
$get_category = $get_categories->fetchAll(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    jobboard_require_csrf();
    if(empty($_POST['job_title']) OR empty($_POST['job_region']) OR empty($_POST['job_type']) OR empty($_POST['vacancy']) OR empty($_POST['experience'])
    OR empty($_POST['salary']) OR empty($_POST['gender']) OR empty($_POST['application_deadline']) OR empty($_POST['job_description']) OR empty($_POST['responsibilities'])
    OR empty($_POST['education_experience']) OR empty($_POST['other_benifits'])
    OR empty($_POST['job_category'])) {
        echo "<script>alert('One or more inputs are empty')</script>";
    } else {
        $job_title = $_POST['job_title'];
        $job_region = $_POST['job_region'];
        $job_type = $_POST['job_type'];
        $vacancy = $_POST['vacancy'];
        $job_category = $_POST['job_category'];
        $experience = $_POST['experience'];
        $salary = $_POST['salary'];
        $gender = $_POST['gender'];
        $application_deadline = $_POST['application_deadline'];
        $job_description = $_POST['job_description'];
        $responsibilities = $_POST['responsibilities'];
        $education_experience = $_POST['education_experience'];
        $other_benifits = $_POST['other_benifits'];
        $company_email = $_SESSION['email'] ?? '';
        $company_name = $_SESSION['username'];
        $company_id = (int) $_SESSION['id'];
        $company_image = $_SESSION['image'] ?? '';
        $jobImageColumn = jobboard_job_image_column($conn);

        $insert = $conn->prepare("INSERT INTO jobs (job_title, job_region, job_type, vacancy, job_category, experience, salary, gender, application_deadline,
         job_description, responsibilities, education_experience, other_benifits, company_email, company_name, company_id, {$jobImageColumn}) VALUES(
          :job_title, :job_region, :job_type, :vacancy, :job_category, :experience, :salary, :gender, :application_deadline,
          :job_description, :responsibilities, :education_experience, :other_benifits,  :company_email, :company_name, :company_id, :company_image
         )");

        $insert->execute([
            ':job_title' => $job_title,
            ':job_region' => $job_region,
            ':job_type' => $job_type,
            ':vacancy' => $vacancy,
            ':job_category' => $job_category,
            ':experience' => $experience,
            ':salary' => $salary,
            ':gender' => $gender,
            ':application_deadline' => $application_deadline,
            ':job_description' => $job_description,
            ':responsibilities' => $responsibilities,
            ':education_experience' => $education_experience,
            ':other_benifits' => $other_benifits,
            ':company_email' => $company_email,
            ':company_name' => $company_name,
            ':company_id' => $company_id,
            ':company_image' => $company_image
        ]);

        $_SESSION['success_message'] = "Data saved successfully!"; // Set success message
        header("location: ".APPURL."/jobs/post-job.php");
        exit; // Ensure no further code is executed after the redirect
    }
}

require "../includes/header.php";
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Post a job</h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Post a job</strong></span>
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
              <div>
                <h2>Post A Job</h2>
              </div>
            </div>
          </div>
         
        </div>
        <div class="row mb-5">
          <div class="col-lg-12">
            <form class="p-4 p-md-5 border rounded" action="post-job.php" method="post">
              <?php echo jobboard_csrf_field(); ?>
            
              <!--job details-->
            
              <div class="form-group">
                <label for="job-title">Job Title</label>
                <input type="text" name="job_title" class="form-control" id="job-title" placeholder="Product Designer">
              </div>
            

              <div class="form-group">
                <label for="job-region">Region</label>
                <select name="job_region" class="selectpicker border rounded" id="job-region" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Location">
  <?php foreach ($wilayas as $wilaya): ?>
    <option value="<?= htmlspecialchars($wilaya['name']) ?>">
      <?= htmlspecialchars($wilaya['name']) ?>
    </option>
  <?php endforeach; ?>
</select>

              </div>

              <div class="form-group">
  <label for="job-type">Job Type</label>
  <select name="job_type" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Employment Type">
    <option>Full Time</option>
    <option>Part Time</option>
    <option>Contract</option>
    <option>Temporary</option>
    <option>Internship</option>
    <option>Flexible</option>
  </select>
</div>

              <div class="form-group">
                <label for="job-location">Vacancy</label>
                <input name="vacancy" type="text" class="form-control" id="job-location" placeholder="e.g. 3">
              </div>
              <div class="form-group">
                <label for="job-type">Job Category</label>
                <select name="job_category" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Category">
                 <?php foreach($get_category as $category) : ?>
                  <option><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="job-type">Experience</label>
                <select name="experience" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Years of Experience">
                  <option>1-3 years</option>
                  <option>3-6 years</option>
                  <option>6-9 years</option>
                </select>
              </div>
              <div class="form-group">
  <label for="job-type">Salary (DZD)</label>
  <select name="salary" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Salary">
    <option>3,000,000 - 4,000,000 DZD</option>
    <option>4,000,000 - 5,000,000 DZD</option>
    <option>5,000,000 - 6,000,000 DZD</option>
    <option>6,000,000 - 7,000,000 DZD</option>
    <option>7,000,000 - 8,000,000 DZD</option>
    <option>8,000,000 - 9,000,000 DZD</option>
    <option>9,000,000 - 10,000,000 DZD</option>
    <option>10,000,000+ DZD</option>
  </select>
</div>


              <div class="form-group">
                <label for="job-type">Gender</label>
                <select name="gender" class="selectpicker border rounded" id="" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Gender">
                  <option>Male</option>
                  <option>Female</option>
                  <option>Any</option>
                </select>
              </div>

              <div class="form-group">
                <label for="job-location">Application Deadline</label>
                <input name="application_deadline" type="text" class="form-control" id="" placeholder="e.g. 20-12-2022">
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Job Description</label> 
                  <textarea name="job_description" id="" cols="30" rows="7" class="form-control" placeholder="Write Job Description..."></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Responsibilities</label> 
                  <textarea name="responsibilities" id="" cols="30" rows="7" class="form-control" placeholder="Write Responsibilities..."></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Education & Experience</label> 
                  <textarea name="education_experience" id="" cols="30" rows="7" class="form-control" placeholder="Write Education & Experience..."></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Other Benefits</label>
                  <textarea name="other_benifits" id="" cols="30" rows="7" class="form-control" placeholder="Describe any additional benefits..."></textarea>
                </div>
              </div>
           
              <div class="col-lg-4 ml-auto">
                  <div class="row">  
                    <div class="col-6">
                      <input type="submit" name="submit" class="btn btn-block btn-primary btn-md" value="Save Job">
                    </div>
                  </div>
              </div>


            </form>
          </div>

         
        </div>
       
      </div>
    </section>

    
    
<?php require "../includes/footer.php"; ?>