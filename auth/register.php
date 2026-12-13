<?php require "../config/config.php"; ?>
<?php
session_name("DREAMJOBSESSID");
session_start();
require_once "../includes/helpers.php";
if (!defined("APPURL")) {
    define("APPURL", rtrim(getenv("DREAMJOB_APP_URL") ?: "http://localhost/jobboard", "/"));
}
?>
<?php 
$emailError = $emailError ?? '';
$passwordError = $passwordError ?? '';
$typeError = $typeError ?? '';
$email = $username = $password = $repassword = $type = '';  // Initialize variables to avoid warnings

if (isset($_SESSION['username'])) {
    header("location: ".APPURL."");
    exit();
}

if (isset($_POST['submit'])) {
    jobboard_require_csrf();
    // Assign POST values to variables only when the form is submitted
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $password = $_POST['password'] ?? '';
    $repassword = $_POST['re-password'] ?? '';
    $type = $_POST['type'] ?? '';
    $img = '';

    if (empty($username) || empty($email) || empty($password) || empty($repassword)) {
        echo "<script>alert('Some inputs are empty')</script>";
    } else {
        // Email validation
        $domain = substr(strrchr($email, "@"), 1);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Invalid email format.";
        } elseif (!checkdnsrr($domain, "MX")) {
            $emailError = "Email domain does not exist.";
        }

        if (!in_array($type, ['Worker', 'Company'], true)) {
            $typeError = "Select a valid account type.";
        }

        // Password validation
        if ($password != $repassword) {
            echo "<script>alert('Passwords do not match')</script>";
        } elseif (!empty($passwordError)) {
            echo "<script>alert('$passwordError')</script>";
        } else {
            $passwordError = '';

            if (!preg_match('/[A-Z]/', $password)) {
                $passwordError = "Password must contain at least one uppercase letter.";
            } elseif (!preg_match('/[a-z]/', $password)) {
                $passwordError = "Password must contain at least one lowercase letter.";
            } elseif (!preg_match('/[0-9]/', $password)) {
                $passwordError = "Password must contain at least one digit.";
            } elseif (!preg_match('/[\W_]/', $password)) {
                $passwordError = "Password must contain at least one special character.";
            } elseif (strlen($password) < 8) {
                $passwordError = "Password must be at least 8 characters long.";
            }

            // Username and email length validation
            if (strlen($email) > 60 || strlen($username) > 60) {
                echo "<script>alert('Email or username is too big')</script>";
            } else {
                // Checking username and email availability
                $validate = $conn->prepare("SELECT * FROM users WHERE email = :email OR username = :username");
                $validate->execute([':email' => $email, ':username' => $username]);

                if ($validate->rowCount() > 0) {
                    $emailError = "Email or username is already taken";
                } elseif (empty($emailError) && empty($passwordError) && empty($typeError)) {
                    // Everything is fine, insert the user
                    $insert = $conn->prepare("INSERT INTO users (username, email, tel, mypassword, img, type) 
VALUES (:username, :email, :tel, :mypassword, :img, :type)");


$insert->execute([
  ':username' => $username,
  ':email' => $email,
  ':tel' => $tel,
  ':mypassword' => password_hash($password, PASSWORD_DEFAULT),
  ':img' => $img,
  ':type' => $type,
]);



                    header("Location: login.php");
                    exit();
                }
            }
        }
    }
}
?>
<?php require "../includes/header.php"; ?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Create your DreamJob account</h1>
            <div class="custom-breadcrumbs">
              <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Register</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-5">
            <form action="register.php" class="p-4 border rounded" method="POST">
            <?php echo jobboard_csrf_field(); ?>
            <?php $emailError = $emailError ?? ''; ?>
            <?php $passwordError = $passwordError ?? ''; ?>


              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="text-black" for="username">Username</label>
                  <input type="text" id="username" class="form-control" placeholder="Username" name="username" required>
                </div>
              </div>
              <div class="row form-group">
  <div class="col-md-12 mb-3 mb-md-0">
    <label class="text-black" for="email">Email</label>
    <input type="email" id="email" class="form-control" placeholder="Email address" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
    <?php if (!empty($emailError)): ?>
      <small class="text-danger"><?php echo htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8'); ?></small>
    <?php endif; ?>
  </div>
</div>

<div class="row form-group">
  <div class="col-md-12 mb-3 mb-md-0">
    <label class="text-black" for="tel">Phone Number</label>
    <input type="text" id="tel" name="tel" class="form-control" placeholder="Phone Number" value="<?php echo isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : ''; ?>">
  </div>
</div>


              <div class="form-group">
                <label for="user-type">User Type</label>
                <select name="type" class="selectpicker border rounded" id="user-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select User Type" required>
                  <option>Worker</option>
                  <option>Company</option>
                </select>
                <?php if (!empty($typeError)): ?>
                  <small class="text-danger"><?php echo htmlspecialchars($typeError, ENT_QUOTES, 'UTF-8'); ?></small>
                <?php endif; ?>
              </div>
              <label for="password">Password</label>
              <div class="input-group mb-3">
                   <input type="password" id="password" class="form-control" placeholder="Password" name="password" required>
                      <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                        <i class="icon-eye" id="eyeIcon"></i>
                        </span>
                        
                        </div>
                            </div>
                            <?php if (!empty($passwordError)): ?>
                              <small class="text-danger"><?php echo htmlspecialchars($passwordError, ENT_QUOTES, 'UTF-8'); ?></small>
                               <?php endif; ?>
                              <div class="row form-group mb-4">
  <div class="col-md-12 mb-3 mb-md-0">
    <label class="text-black" for="re-password">Re-Type Password</label>
    <div class="input-group">
      <input type="password" id="re-password" class="form-control" placeholder="Re-type Password" name="re-password" required>
      <div class="input-group-append">
        <span class="input-group-text" onclick="toggleRePassword()" style="cursor: pointer;">
          <i class="icon-eye" id="eyeIconRe"></i>
        </span>
      </div>
    </div>
  </div>
</div>


              <div class="row form-group">
  <div class="col-md-12">
    <input type="submit" name="submit" value="Sign Up" class="btn px-4 btn-primary text-white">
  </div>
</div>

<div class="row form-group mt-2">
  <div class="col-md-12">
    <p>Already have an account? <a href="login.php">Log In</a></p>
  </div>
</div>


            </form>
          </div>
      
        </div>
      </div>
    </section>
    
<?php require "../includes/footer.php"; ?>
   

<script>
  function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      eyeIcon.classList.remove("icon-eye");
      eyeIcon.classList.add("icon-eye-slash");
    } else {
      passwordInput.type = "password";
      eyeIcon.classList.remove("icon-eye-slash");
      eyeIcon.classList.add("icon-eye");
    }
  }
</script>




<script>
  function toggleRePassword() {
    const rePassInput = document.getElementById("re-password");
    const eyeIconRe = document.getElementById("eyeIconRe");

    if (rePassInput.type === "password") {
      rePassInput.type = "text";
      eyeIconRe.classList.remove("icon-eye");
      eyeIconRe.classList.add("icon-eye-slash");
    } else {
      rePassInput.type = "password";
      eyeIconRe.classList.remove("icon-eye-slash");
      eyeIconRe.classList.add("icon-eye");
    }
  }
</script>
