<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\appController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\jobController.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';

$appController = new appController();

// Default behavior: list all jobs
if (isset($_GET['id'])) {
    $jobId = $_GET['id'];
    $jobController = new JobController();
    $job = $jobController->getJobById($jobId);
  } else {
    echo "No job ID provided in the URL.";
  }
 $appController = new appController();
 $apps = $appController->listApplications($jobId);
 

?>


<!-- Your HTML code for displaying jobs goes here -->

<!doctype html>
<html lang="en">
  <head>
    <title>JobBoard &mdash; Website Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    
    <link rel="stylesheet" href="../css/custom-bs.css">
    <link rel="stylesheet" href="../css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="../css/bootstrap-select.min.css">
    <link rel="stylesheet" href="../fonts/icomoon/style.css">
    <link rel="stylesheet" href="../fonts/line-icons/style.css">
    <link rel="stylesheet" href="../css/owl.carousel.min.css">
    <link rel="stylesheet" href="../css/animate.min.css">
    <link rel="stylesheet" href="../css/quill.snow.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="../css/style.css">    
  </head>
  <body id="top">

  <div id="overlayer"></div>
  <div class="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>
    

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
          <div class="site-logo col-6"><a href="indexFO.php">JobBoard</a></div>

          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="indexFO.php" class="nav-link">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.php" class="active">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.php">Job Single</a></li>
                  <li><a href="job-single.php">Post a Job</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a href="services.html">Pages</a>
                <ul class="dropdown">
                  <li><a href="services.html">Services</a></li>
                  <li><a href="service-single.html">Service Single</a></li>
                  <li><a href="blog-single.html">Blog Single</a></li>
                  <li><a href="portfolio.html">Portfolio</a></li>
                  <li><a href="portfolio-single.html">Portfolio Single</a></li>
                  <li><a href="testimonials.html">Testimonials</a></li>
                  <li><a href="faq.html">Frequently Ask Questions</a></li>
                  <li><a href="gallery.html">Gallery</a></li>
                </ul>
              </li>
              <li><a href="blog.html">Blog</a></li>
              <li><a href="contact.html">Contact</a></li>
              <li class="d-lg-none"><a href="job-single.php"><span class="mr-2">+</span> Post a Job</a></li>
              <li class="d-lg-none"><a href="login.html">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
              <a href="job-single.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Post a Job</a>
              <a href="login.html" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>
    </header>

    <!-- HOME -->
  <section class="section-hero home-section overlay inner-page bg-image" style="background-image: url('../images/hero_1.jpg');" id="home-section">

   

      <a href="#next" class="scroll-button smoothscroll">
        <span class=" icon-keyboard_arrow_down"></span>
      </a>
    </section>

    
    <section class="site-section" id="next">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <h1>Applications for: <span class="text-info"><?php echo $job->getTitle()?></span></h1>
        </div>
   

<table class="table ">
    <thead>
        <tr>
            <th></th>
            <th>Status</th>
            <th>Submitted on</th>
            <th>Cover Letter</th>
            <th>Resume</th>
            <th>Experience Level</th>
            <th>Job ID</th>
            <th>Evaluation</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Assuming $apps is an array of Application objects retrieved from your controller
        foreach ($apps as $app) {
            // Determine the status badge based on application status
            $statusBadge = '';
            $decision ='';
            switch ($app->getAppStatus()) {
                case 'pending':
                    $statusBadge = '<label class="badge badge-warning">Pending..</label>';
                    break;
                case 'accepted':
                    $statusBadge = '<label class="badge badge-success">Accepted</label>';
    
                    break;
                case 'rejected':
                    $statusBadge = '<label class="badge badge-danger">Rejected</label>';
                  
                    break;
                default:
                    $statusBadge = '';
                    $decision='';
                    break;
            }
            ?>
            <tr>
                <td py-1><img src="pic-2.png" alt=""></td>
                <td><?php echo $statusBadge; ?></td>
                <td><?php echo $app->getSubDate(); ?></td>
                <td><?php echo $app->getCoverLetter(); ?></td>
                <td><?php echo $app->getResume(); ?></td>
                <td><?php echo $app->getXpLevel(); ?></td>
                <td><?php echo $app->getJobId(); ?></td>
                <td><?php echo $app->getEvaluation(); ?></td>
                <?php  if($app->getAppStatus()=="accepted"):?>
                              <td> <a href="deleteApp.php?id=<?php echo $app->getIdApp()?>&job=<?php echo $app->getJobId(); ?>"><button type="button" class="btn btn-danger btn-rounded btn-icon" >Delete</button></a></td> 
                             
                              <?php endif;?>
                              <?php  if($app->getAppStatus()=="rejected"):?>
                              <td> <a href="deleteApp.php?id=<?php echo $app->getIdApp()?>&job=<?php echo $app->getJobId(); ?>"><button type="button" class="btn btn-info btn-rounded btn-icon" >Delete</button></a></td> 
                              <?php endif;?>
                              <?php  if($app->getAppStatus()=="pending"):?>
                              <td> <a href="updateApp.php?id=<?php echo $app->getIdApp()?>&value=accepted&job=<?php echo $app->getJobId(); ?>"><button type="button" class="btn btn-success btn-rounded btn-icon">Accept</button></a></td>
                              <td><a href="updateApp.php?id=<?php echo $app->getIdApp()?>&value=rejected&job=<?php echo $app->getJobId(); ?>"><button type="button" class="btn btn-danger btn-rounded btn-icon">Deny</button></a> </td>
                              <?php endif;?>
             
            </tr>
        <?php } ?>
    </tbody>
</table>

        <div class="row pagination-wrap">
          <div class="col-md-6 text-center text-md-left mb-4 mb-md-0">
            <span>Showing 1-7 Of 43,167 Jobs</span>
          </div>
          <div class="col-md-6 text-center text-md-right">
            <div class="custom-pagination ml-auto">
              <a href="#" class="prev">Prev</a>
              <div class="d-inline-block">
              <a href="#" class="active">1</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">4</a>
              </div>
              <a href="#" class="next">Next</a>
            </div>
          </div>
        </div>

      </div>
    </section>

    <section class="py-5 bg-image overlay-primary fixed overlay" style="background-image: url('../images/hero_1.jpg');">
      <div class="container">
       
      </div>
    </section>

    
    
    <footer class="site-footer">

      <a href="#top" class="smoothscroll scroll-top">
        <span class="icon-keyboard_arrow_up"></span>
      </a>

      <div class="container">
        <div class="row mb-5">
          <div class="col-6 col-md-3 mb-4 mb-md-0">
            <h3>Search Trending</h3>
            <ul class="list-unstyled">
              <li><a href="#">Web Design</a></li>
              <li><a href="#">Graphic Design</a></li>
              <li><a href="#">Web Developers</a></li>
              <li><a href="#">Python</a></li>
              <li><a href="#">HTML5</a></li>
              <li><a href="#">CSS3</a></li>
            </ul>
          </div>
          <div class="col-6 col-md-3 mb-4 mb-md-0">
            <h3>Company</h3>
            <ul class="list-unstyled">
              <li><a href="#">About Us</a></li>
              <li><a href="#">Career</a></li>
              <li><a href="#">Blog</a></li>
              <li><a href="#">Resources</a></li>
            </ul>
          </div>
          <div class="col-6 col-md-3 mb-4 mb-md-0">
            <h3>Support</h3>
            <ul class="list-unstyled">
              <li><a href="#">Support</a></li>
              <li><a href="#">Privacy</a></li>
              <li><a href="#">Terms of Service</a></li>
            </ul>
          </div>
          <div class="col-6 col-md-3 mb-4 mb-md-0">
            <h3>Contact Us</h3>
            <div class="footer-social">
              <a href="#"><span class="icon-facebook"></span></a>
              <a href="#"><span class="icon-twitter"></span></a>
              <a href="#"><span class="icon-instagram"></span></a>
              <a href="#"><span class="icon-linkedin"></span></a>
            </div>
          </div>
        </div>

        <div class="row text-center">
          <div class="col-12">
            <p class="copyright"><small>
              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
            Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart text-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></small></p>
          </div>
        </div>
      </div>
    </footer>
  
  </div>

    <!-- SCRIPTS -->
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/isotope.pkgd.min.js"></script>
    <script src="../js/stickyfill.min.js"></script>
    <script src="../js/jquery.fancybox.min.js"></script>
    <script src="../js/jquery.easing.1.3.js"></script>
    
    <script src="../js/jquery.waypoints.min.js"></script>
    <script src="../js/jquery.animateNumber.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/quill.min.js"></script>
    
    
    <script src="../js/bootstrap-select.min.js"></script>
    
    <script src="../js/custom.js"></script>
   
   
     
  </body>
</html>