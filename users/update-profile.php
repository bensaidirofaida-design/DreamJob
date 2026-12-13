<?php 
require "../config/config.php"; 
require_once "../includes/helpers.php";

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: " . APPURL);
    exit();
}

// Validate 'upd_id' in URL
if (!isset($_GET['upd_id']) || empty($_GET['upd_id'])) {
    die("Error: Missing or invalid user ID.");
}

$id = (int) $_GET['upd_id'];  // Convert to integer for proper comparison

// Ensure logged-in user can only update their own profile
if ((int) $_SESSION['id'] !== $id) {
    header("Location: " . APPURL);
    exit();
}

// Fetch user data
$select = $conn->prepare("SELECT * FROM users WHERE id = :id");
$select->execute([':id' => $id]);
$row = $select->fetch(PDO::FETCH_OBJ);

if (!$row) {
    die("Error: User not found.");
}

// Handle profile update
$uploadError = '';
if (isset($_POST['submit'])) {
    jobboard_require_csrf();
    if (empty($_POST['username']) || empty($_POST['email'])) {
        echo "<script>alert('Username or email cannot be empty');</script>";
    } else {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $tel = $_POST['tel'] ?? '';
        $title = $_POST['title'] ?? 'NULL';
        $bio = $_POST['bio'] ?? '';
        $facebook = $_POST['facebook'] ?? '';
        $twitter = $_POST['twitter'] ?? '';
        $linkedin = $_POST['linkedin'] ?? '';

        $imageTypes = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif'],
            'image/webp' => ['webp']
        ];
        $cvTypes = [
            'application/pdf' => ['pdf'],
            'application/msword' => ['doc'],
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx']
        ];
        $imageUpload = jobboard_validate_upload($_FILES['img'] ?? [], $imageTypes, 5 * 1024 * 1024);
        $cvUpload = $_SESSION['type'] === "Worker"
            ? jobboard_validate_upload($_FILES['cv'] ?? [], $cvTypes, 10 * 1024 * 1024)
            : ['error' => null, 'extension' => null, 'has_file' => false];

        if ($imageUpload['error'] !== null || $cvUpload['error'] !== null) {
            $uploadError = $imageUpload['error'] ?: $cvUpload['error'];
        } else {
            $img = $row->img;
            $cv = $row->cv;

            if ($imageUpload['has_file']) {
                $img = jobboard_new_upload_name($imageUpload['extension']);
                if (!move_uploaded_file($_FILES['img']['tmp_name'], __DIR__ . "/user-images/" . $img)) {
                    $uploadError = "The profile image could not be saved.";
                }
            }

            if ($uploadError === '' && $cvUpload['has_file']) {
                $cv = jobboard_new_upload_name($cvUpload['extension']);
                if (!move_uploaded_file($_FILES['cv']['tmp_name'], __DIR__ . "/user-cvs/" . $cv)) {
                    $uploadError = "The CV could not be saved.";
                }
            }
        }

        if ($uploadError === '') {
            $update = $conn->prepare("UPDATE users SET 
        username = :username, 
        email = :email, 
        tel = :tel,
        title = :title, 
        bio = :bio, 
        facebook = :facebook, 
        twitter = :twitter, 
        linkedin = :linkedin, 
        img = :img, 
        cv = :cv 
    WHERE id = :id");
    
            $update->execute([
                ':username' => $username,
                ':email' => $email,
                ':tel' => $tel,
                ':title' => $title,
                ':bio' => $bio,
                ':facebook' => $facebook,
                ':twitter' => $twitter,
                ':linkedin' => $linkedin,
                ':img' => $img,
                ':cv' => $cv,
                ':id' => $id
            ]);

            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['image'] = $img;
            $_SESSION['cv'] = $cv;

            echo "<script>
alert('DATA UPDATED SUCCESSFULLY');
window.location.href='" . APPURL . "';
</script>";
            exit();
        }

    }
}
?>
<?php require "../includes/header.php"; ?>

<section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/dreamjob-hero.svg');" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Update Profile</h1>
                <div class="custom-breadcrumbs">
                    <a href="<?php echo APPURL; ?>">Home</a> <span class="mx-2 slash">/</span>
                    <span class="text-white"><strong>Update Profile</strong></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-section" id="next-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <form action="update-profile.php?upd_id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                    <?php echo jobboard_csrf_field(); ?>
                    <?php if ($uploadError !== '') : ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($uploadError, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <div class="row form-group">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="text-black">Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($row->username, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="text-black">Email</label>
                            <input type="text" name="email" value="<?php echo htmlspecialchars($row->email, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                          <label class="text-black">Phone Number</label>
                        <input type="text" name="tel" value="<?php echo htmlspecialchars($row->tel, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                   </div>

                    <?php if ($_SESSION['type'] == "Worker") : ?>
                        <div class="row form-group">
                            <div class="col-md-12">
                                <label class="text-black">Title</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <label class="text-black">Bio</label>
                            <textarea name="bio" cols="30" rows="5" class="form-control"><?php echo htmlspecialchars($row->bio, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <label class="text-black">Facebook</label>
                            <input type="text" name="facebook" value="<?php echo htmlspecialchars($row->facebook, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <label class="text-black">Twitter</label>
                            <input type="text" name="twitter" value="<?php echo htmlspecialchars($row->twitter, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <label class="text-black">LinkedIn</label>
                            <input type="text" name="linkedin" value="<?php echo htmlspecialchars($row->linkedin, ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <label class="text-black">Profile Image</label>
                            <input type="file" name="img" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>
                    </div>

                    <?php if ($_SESSION['type'] == "Worker") : ?>
                        <div class="row form-group">
                            <div class="col-md-12">
                                <label class="text-black">CV</label>
                                <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row form-group">
                        <div class="col-md-12">
                            <input type="submit" name="submit" value="Update" class="btn btn-primary btn-md text-white">
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<?php require "../includes/footer.php"; ?>  
