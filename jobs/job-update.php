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

$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if ($id === false || $id === null || $id < 1) {
    http_response_code(404);
    exit;
}

$select = $conn->prepare("SELECT * FROM jobs WHERE id = :id");
$select->execute(['id' => $id]);
$singleJob = $select->fetch(PDO::FETCH_OBJ);

if (!$singleJob) {
    http_response_code(404);
    exit;
}

if ((int) $_SESSION['id'] !== (int) $singleJob->company_id) {
    header("location: " . APPURL);
    exit;
}

$get_categories = $conn->query("SELECT * FROM categories");
$get_category = $get_categories->fetchAll(PDO::FETCH_OBJ);
$regionOptions = $conn->query("SELECT name FROM wilayas ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$jobTypeOptions = ['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Flexible'];
$experienceOptions = ['1-3 years', '3-6 years', '6-9 years'];
$salaryOptions = ['3,000,000 - 4,000,000 DZD', '4,000,000 - 5,000,000 DZD', '5,000,000 - 6,000,000 DZD', '6,000,000 - 7,000,000 DZD', '7,000,000 - 8,000,000 DZD', '8,000,000 - 9,000,000 DZD', '9,000,000 - 10,000,000 DZD', '10,000,000+ DZD'];
$genderOptions = ['Any', 'Female', 'Male'];

if ($singleJob->job_region !== '' && !in_array($singleJob->job_region, $regionOptions, true)) {
    array_unshift($regionOptions, $singleJob->job_region);
}
if ($singleJob->job_type !== '' && !in_array($singleJob->job_type, $jobTypeOptions, true)) {
    array_unshift($jobTypeOptions, $singleJob->job_type);
}
if ($singleJob->experience !== '' && !in_array($singleJob->experience, $experienceOptions, true)) {
    array_unshift($experienceOptions, $singleJob->experience);
}
if ($singleJob->salary !== '' && !in_array($singleJob->salary, $salaryOptions, true)) {
    array_unshift($salaryOptions, $singleJob->salary);
}
if ($singleJob->gender !== '' && !in_array($singleJob->gender, $genderOptions, true)) {
    array_unshift($genderOptions, $singleJob->gender);
}

if (isset($_POST['submit'])) {
    jobboard_require_csrf();
    if (
        empty($_POST['job_title']) || empty($_POST['job_region']) || empty($_POST['job_type']) ||
        empty($_POST['vacancy']) || empty($_POST['experience']) || empty($_POST['salary']) ||
        empty($_POST['gender']) || empty($_POST['application_deadline']) || empty($_POST['job_description']) ||
        empty($_POST['responsibilities']) || empty($_POST['education_experience']) ||
        empty($_POST['other_benifits']) || empty($_POST['job_category'])
    ) {
        echo "<script>alert('One or more inputs are empty')</script>";
    } else {
        $company_email = $_SESSION['email'] ?? '';
        $company_name = $_SESSION['username'];
        $company_id = (int) $_SESSION['id'];
        $company_image = $_SESSION['image'] ?? '';
        $jobImageColumn = jobboard_job_image_column($conn);

        $update = $conn->prepare("UPDATE jobs SET job_title = :job_title, job_region = :job_region, job_type = :job_type, vacancy = :vacancy,
         job_category = :job_category, experience = :experience, salary = :salary, gender = :gender, application_deadline = :application_deadline,
         job_description = :job_description, responsibilities = :responsibilities, education_experience = :education_experience, other_benifits = :other_benifits,
         company_email = :company_email, company_name = :company_name, {$jobImageColumn} = :company_image
         WHERE id = :id AND company_id = :company_id");

        $update->execute([
            ':job_title' => $_POST['job_title'],
            ':job_region' => $_POST['job_region'],
            ':job_type' => $_POST['job_type'],
            ':vacancy' => $_POST['vacancy'],
            ':job_category' => $_POST['job_category'],
            ':experience' => $_POST['experience'],
            ':salary' => $_POST['salary'],
            ':gender' => $_POST['gender'],
            ':application_deadline' => $_POST['application_deadline'],
            ':job_description' => $_POST['job_description'],
            ':responsibilities' => $_POST['responsibilities'],
            ':education_experience' => $_POST['education_experience'],
            ':other_benifits' => $_POST['other_benifits'],
            ':company_email' => $company_email,
            ':company_name' => $company_name,
            ':company_image' => $company_image,
            ':id' => $id,
            ':company_id' => $company_id
        ]);

        header("location: " . APPURL . "/jobs/job-update.php?id=" . $id);
        exit;
    }
}

require "../includes/header.php";
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Update a job</h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Update a Job</strong></span>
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
                <h2>Update a job</h2>
              </div>
            </div>
          </div>
         
        </div>
        <div class="row mb-5">
          <div class="col-lg-12">
            <form class="p-4 p-md-5 border rounded" action="job-update.php?id=<?php echo $id; ?>" method="post">
              <?php echo jobboard_csrf_field(); ?>
            
              <!--job details-->
            
              <div class="form-group">
                <label for="job-title">Job Title</label>
                <input type="text" value="<?php echo htmlspecialchars($singleJob->job_title, ENT_QUOTES, 'UTF-8'); ?>" name="job_title" class="form-control" id="job-title" placeholder="Product Designer">
              </div>
            

              <div class="form-group">
                <label for="job-region">Job Region</label>
                <select name="job_region" class="selectpicker border rounded" id="job-region" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Region">
                  <?php foreach ($regionOptions as $region) : ?>
                    <option value="<?php echo htmlspecialchars($region, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $region === $singleJob->job_region ? 'selected' : ''; ?>><?php echo htmlspecialchars($region, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="job-type">Job Type</label>
                <select name="job_type" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Employment Type">
                  <?php foreach ($jobTypeOptions as $jobType) : ?>
                    <option value="<?php echo htmlspecialchars($jobType, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $jobType === $singleJob->job_type ? 'selected' : ''; ?>><?php echo htmlspecialchars($jobType, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="job-location">Vacancy</label>
                <input name="vacancy" value="<?php echo htmlspecialchars($singleJob->vacancy, ENT_QUOTES, 'UTF-8'); ?>" type="text" class="form-control" id="job-location" placeholder="e.g. 3">
              </div>
              <div class="form-group">
                <label for="job-type">Job Category</label>
                <select name="job_category" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Category">
                 <?php foreach($get_category as $category) : ?>
                  <option value="<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $category->name === $singleJob->job_category ? 'selected' : ''; ?>><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="job-type">Experience</label>
                <select name="experience" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Years of Experience">
                  <?php foreach ($experienceOptions as $experience) : ?>
                    <option value="<?php echo htmlspecialchars($experience, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $experience === $singleJob->experience ? 'selected' : ''; ?>><?php echo htmlspecialchars($experience, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="job-type">Salary</label>
                <select name="salary" class="selectpicker border rounded" id="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Salary">
                  <?php foreach ($salaryOptions as $salary) : ?>
                    <option value="<?php echo htmlspecialchars($salary, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $salary === $singleJob->salary ? 'selected' : ''; ?>><?php echo htmlspecialchars($salary, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="job-type">Gender</label>
                <select name="gender" class="selectpicker border rounded" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Gender">
                  <?php foreach ($genderOptions as $gender) : ?>
                    <option value="<?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $gender === $singleJob->gender ? 'selected' : ''; ?>><?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="job-location">Application Deadline</label>
                <input value="<?php echo htmlspecialchars($singleJob->application_deadline, ENT_QUOTES, 'UTF-8'); ?>" name="application_deadline" type="text" class="form-control" id="" placeholder="e.g. 20-12-2022">
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Job Description</label> 
                  <textarea name="job_description" id="" cols="30" rows="7" class="form-control" placeholder="Write Job Description..."><?php echo htmlspecialchars($singleJob->job_description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Responsibilities</label> 
                  <textarea name="responsibilities" id="" cols="30" rows="7" class="form-control" placeholder="Write Responsibilities..."><?php echo htmlspecialchars($singleJob->responsibilities, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Education & Experience</label> 
                  <textarea name="education_experience" id="" cols="30" rows="7" class="form-control" placeholder="Write Education & Experience..."><?php echo htmlspecialchars($singleJob->education_experience, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="">Other Benefits</label>
                  <textarea name="other_benifits" id="" cols="30" rows="7" class="form-control" placeholder="Describe any additional benefits..."><?php echo htmlspecialchars($singleJob->other_benifits, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
              </div>
           
              <div class="col-lg-4 ml-auto">
                  <div class="row">  
                    <div class="col-6">
                      <input type="submit" name="submit" class="btn btn-block btn-primary btn-md" value="Update Job">
                    </div>
                  </div>
              </div>


            </form>
          </div>

         
        </div>
       
      </div>
    </section>

    
    
<?php require "../includes/footer.php"; ?>