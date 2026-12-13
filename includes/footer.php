<footer class="site-footer">

<a href="#top" class="smoothscroll scroll-top">
  <span class="icon-keyboard_arrow_up"></span>
</a>

<div class="container">
  <div class="row mb-5">
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Explore</h3>
      <ul class="list-unstyled">
        <li><a href="<?php echo APPURL; ?>/search.php">Browse jobs</a></li>
        <li><a href="<?php echo APPURL; ?>/gerneral/companies.php">Companies</a></li>
        <li><a href="<?php echo APPURL; ?>/gerneral/workers.php">Candidates</a></li>
      </ul>
    </div>
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Company</h3>
      <ul class="list-unstyled">
        <li><a href="<?php echo APPURL; ?>/about.php">About DreamJob</a></li>
        <li><a href="<?php echo APPURL; ?>/contact.php">Contact</a></li>
      </ul>
    </div>
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Support</h3>
      <ul class="list-unstyled">
        <li><a href="<?php echo APPURL; ?>/auth/register.php">Create an account</a></li>
        <li><a href="<?php echo APPURL; ?>/auth/login.php">Sign in</a></li>
      </ul>
    </div>
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>For employers</h3>
      <ul class="list-unstyled">
        <li><a href="<?php echo APPURL; ?>/jobs/post-job.php">Post a job</a></li>
        <li><a href="<?php echo APPURL; ?>/auth/login.php">Manage your account</a></li>
      </ul>
    </div>
  </div>

  <div class="row text-center">
    <div class="col-12">
      <p class="copyright"><small>
      &copy; <script>document.write(new Date().getFullYear());</script> DreamJob. Discover Opportunities. Build Your Future.
      </small></p>
    </div>
  </div>
</div>
</footer>

</div>

<!-- SCRIPTS -->
<script src="<?php echo APPURL; ?>/js/jquery.min.js"></script>
<script src="<?php echo APPURL; ?>/js/bootstrap.bundle.min.js"></script>

<!-- Your other plugins -->
<script src="<?php echo APPURL; ?>/js/isotope.pkgd.min.js"></script>
<script src="<?php echo APPURL; ?>/js/stickyfill.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.fancybox.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.easing.1.3.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.waypoints.min.js"></script>
<script src="<?php echo APPURL; ?>/js/jquery.animateNumber.min.js"></script>
<script src="<?php echo APPURL; ?>/js/owl.carousel.min.js"></script>
<script src="<?php echo APPURL; ?>/js/quill.min.js"></script>
<script src="<?php echo APPURL; ?>/js/bootstrap-select.min.js"></script>
<script src="<?php echo APPURL; ?>/js/custom.js"></script>

<!-- Hide Info collapse logic -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".hide-btn").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var targetId = btn.getAttribute("data-target");
        var target = document.querySelector(targetId);
        if (target) {
          $(target).collapse('hide');
        }
      });
    });
  });
</script>



</body>
</html>