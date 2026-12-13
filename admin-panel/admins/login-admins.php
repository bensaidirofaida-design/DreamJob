<?php
session_name("DREAMJOBSESSID");
session_start();
require "../../config/config.php";
require_once "../../includes/helpers.php";
if (!defined("ADMINURL")) {
    define("ADMINURL", rtrim(getenv("DREAMJOB_ADMIN_URL") ?: "http://localhost/jobboard/admin-panel", "/"));
}
?>
<?php 

    if(isset($_SESSION['adminname'])) {

      header("location: ".ADMINURL."");
      exit;
    }

    if(isset($_POST['submit'])) {
        jobboard_require_csrf();

        if(empty($_POST['email']) OR empty($_POST['password'])) {
        echo "<script>alert('some inputs are empty')</script>";
        } else {

            //checked fot the form submission
            //we need to grap the data
            //do the query with the email only 
            //we are going to execute and then fetch the data
            //check for the rowcount
            //check for the password


            
            $email = strtolower(trim((string) $_POST['email']));
            $password = (string) $_POST['password'];

            $login = $conn->prepare("SELECT * FROM admins WHERE email = :email");
            $login->execute([':email' => $email]);

            $select = $login->fetch(PDO::FETCH_ASSOC);

            if($select) {
                if(password_verify($password, $select['mypassword'])) {
                  session_regenerate_id(true);
                  unset($_SESSION['csrf_token']);
                  $_SESSION['adminname'] = $select['adminname'];
                 
                  $_SESSION['email'] = $select['email'];
                  
                  header("location: ".ADMINURL."");
                  exit;
                  
                  //echo "<script>alert('logged in')</script>";

                } else {
                    echo "<script>alert('invalid user')</script>";

                }
            } else {
                echo "<script>alert('invalid user')</script>";

            }

        }
    }



?>        
<?php require "../layouts/header.php"; ?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mt-5">Sign in to DreamJob Admin</h5>
              <form method="POST" class="p-auto" action="login-admins.php">
                  <?php echo jobboard_csrf_field(); ?>
                  <!-- Email input -->
                  <div class="form-outline mb-4">
                    <label class="sr-only" for="admin-email">Email</label>
                    <input type="email" name="email" id="admin-email" class="form-control" placeholder="Email" required />
                   
                  </div>

                  
                  <!-- Password input -->
                  <div class="form-outline mb-4">
                    <label class="sr-only" for="admin-password">Password</label>
                    <input type="password" name="password" id="admin-password" placeholder="Password" class="form-control" required />
                    
                  </div>



                  <!-- Submit button -->
                  <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">Login</button>

                 
                </form>

            </div>
       </div>
     </div>
</div>
<?php require "../layouts/footer.php"; ?>           
