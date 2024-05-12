
<?php

require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\jobController.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
if (isset($_GET['id'])) {
    $jobId = $_GET['id'];
    $jobController = new JobController();
    $jobToUpdate = $jobController->getJobById($jobId);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update the job with the submitted data
    $job = new Job(
        $jobToUpdate->getIdJob(), // Assuming idJob is provided from the form
        $_POST['fIMG'],
        $_POST['email'],
        $_POST['title'],
        floatval($_POST['salary']),
        $_POST['location'],
        $_POST['domaine'],
        $_POST['type'],
        $_POST['description'],
        $jobToUpdate->getIdCompany(), // Assuming idCompany is the method to get company ID
        $jobToUpdate->getStatus(), // Assuming getStatus() method returns job status
        $jobToUpdate->getPublish(), // Assuming getPublish() method returns job publish status
        $_POST['deadline']
    );

    // Create a JobController instance
    $jobController = new JobController();

    // Call the updateJob method to update the job
    $jobController->updateJob($job,$jobId);
    header("Location: http://localhost/projet_git/groupeUn/view/job-app/myJobsScript.php");
    exit();
}

?>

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

          <div class="site-logo col-6"><a href="index.html">JobBoard</a></div>

          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="index.html" class="nav-link">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.html">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.html">Job Single</a></li>
                  <li><a href="post-job.html">Post a Job</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a href="services.html" class="active">Pages</a>

          <div class="site-logo col-6"><a href="indexFO.php">JobBoard</a></div>

          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="indexFO.php" class="nav-link active">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.php" class="active">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.php">Job Single</a></li>
                  <li><a href="post-job.php" class="active">Post a Job</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a href="services.html">Pages</a>

                <ul class="dropdown">
                  <li><a href="services.html">Services</a></li>
                  <li><a href="service-single.html">Service Single</a></li>
                  <li><a href="blog-single.html">Blog Single</a></li>
                  <li><a href="portfolio.html">Portfolio</a></li>

                  <li><a href="portfolio-single.html" class="active">Portfolio Single</a></li>
                  <li><a href="portfolio-single.html">Portfolio Single</a></li>

                  <li><a href="testimonials.html">Testimonials</a></li>
                  <li><a href="faq.html">Frequently Ask Questions</a></li>
                  <li><a href="gallery.html">Gallery</a></li>
                </ul>
              </li>
              <li><a href="blog.html">Blog</a></li>
              <li><a href="contact.html">Contact</a></li>

              <li class="d-lg-none"><a href="post-job.html"><span class="mr-2">+</span> Post a Job</a></li>

              <li class="d-lg-none"><a href="job-single.php"><span class="mr-2">+</span> Post a Job</a></li>

              <li class="d-lg-none"><a href="login.html">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">

              <a href="post-job.html" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Post a Job</a>

              <a href="job-single.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Post a Job</a>

              <a href="login.html" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>
    </header>

    <!-- HOME -->

    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Portfolio Single (Extra Pages)</h1>
            <div class="custom-breadcrumbs">
              <a href="index.html">Home</a> <span class="mx-2 slash">/</span>
              <a href="portfolio.html">Portfolio</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Portfolio Single</strong></span>

    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Post A Job</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <a href="#">Job</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Post a Job</strong></span>

            </div>
          </div>
        </div>
      </div>
    </section>


    <section class="site-section pb-0 portfolio-single" id="next-section">

      <div class="container">
        
        <div class="row mb-5 mt-5">

          <div class="col-lg-8">
            <figure>
              <a href="images/sq_img_6.jpg" data-fancybox="gallery"><img src="images/sq_img_6.jpg" alt="Image" class="img-fluid"></a>
            </figure>
            <figure>
              <a href="images/sq_img_2.jpg" data-fancybox="gallery"><img src="images/sq_img_2.jpg" alt="Image" class="img-fluid"></a>
            </figure>
            <figure>
              <a href="images/sq_img_7.jpg" data-fancybox="gallery"><img src="images/sq_img_7.jpg" alt="Image" class="img-fluid"></a>
            </figure>
            <figure class="mb-0">
              <a href="images/sq_img_8.jpg" data-fancybox="gallery"><img src="images/sq_img_8.jpg" alt="Image" class="img-fluid"></a>
            </figure>
          </div>

          <div class="col-lg-4 ml-auto h-100 jm-sticky-top">
           

            <div class="mb-4">
              <h3 class="mb-4 h4 border-bottom">Project Description</h3>
              
              <p class="mb-0">Nostrum iure atque enim quisquam minima distinctio omnis consequatur aliquam suscipit quidem esse aspernatur Libero excepturi animi repellendus porro impedit</p>
            </div>

            <div class="row mb-4">

              <div class="col-sm-12 col-md-12 mb-4 col-lg-12">
                <strong class="d-block text-black">Client</strong>
                Google, Inc.
              </div>
              <div class="col-sm-12 col-md-12 mb-4 col-lg-12">
                <strong class="d-block text-black">Role</strong>
                Design, Front-End and Back-End (WordPress)
              </div>
              <div class="col-sm-12 col-md-12 mb-4 col-lg-12">
                <strong class="d-block text-black">Year Started</strong>
                2019
              </div>
              <div class="col-sm-12 col-md-12 mb-4 col-lg-12">
                <strong class="d-block text-black mb-3">Website URL</strong>
                <a href="#" class="btn btn-outline-primary border-width-2">Visit Website</a>
              </div>
            </div>

            <div class="block__87154 mb-0">
                
                <blockquote>
                  <p>Ipsum harum assumenda in eum vel eveniet numquam, cumque vero vitae enim cupiditate deserunt eligendi officia modi consectetur. Expedita tempora quos nobis earum hic ex asperiores quisquam optio nostrum sit</p>
                </blockquote>
                <div class="block__91147 d-flex align-items-center">
                  <figure class="mr-4"><img src="images/person_2.jpg" alt="Image" class="img-fluid"></figure>
                  <div>
                    <h3>Chris Peter</h3>
                    <span class="position">Web Designer</span>
                  </div>
                </div>
              </div>

          </div>
        </div>

        

        
      </div>
    </section>
    <section class=" py-3 site-section mb-5">
      <div class="container">
        <div class="row">
          <div class="col-md-4 text-center">
            <a href="#" class="btn btn-md btn-outline-primary border-width-2 d-block">Previous Project</a>
          </div>
          <div class="col-md-4 text-center">
            <a href="#" class="btn btn-md btn-primary border-width-2 d-block">All Projects</a>
          </div>
          <div class="col-md-4 text-center">
            <a href="#" class="btn btn-md btn-outline-primary border-width-2 d-block">Next Project</a>
          </div>
        </div>
      </div>
    </section>


    <section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Happy Candidates Says</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6">
            <div class="block__87154 bg-white rounded">
              <blockquote>
                <p>Ipsum harum assumenda in eum vel eveniet numquam cumque vero vitae enim cupiditate deserunt eligendi officia modi consectetur. Expedita tempora quos nobis earum hic ex asperiores quisquam optio nostrum sit</p>
              </blockquote>
              <div class="block__91147 d-flex align-items-center">
                <figure class="mr-4"><img src="images/person_1.jpg" alt="Image" class="img-fluid"></figure>
                <div>
                  <h3>Elisabeth Smith</h3>
                  <span class="position">Creative Director</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="block__87154 bg-white rounded">
              <blockquote>
                <p>Ipsum harum assumenda in eum vel eveniet numquam, cumque vero vitae enim cupiditate deserunt eligendi officia modi consectetur. Expedita tempora quos nobis earum hic ex asperiores quisquam optio nostrum sit</p>
              </blockquote>
              <div class="block__91147 d-flex align-items-center">
                <figure class="mr-4"><img src="images/person_2.jpg" alt="Image" class="img-fluid"></figure>
                <div>
                  <h3>Chris Peter</h3>
                  <span class="position">Web Designer</span>
                </div>
              </div>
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
          <div class="col-lg-4">
            <div class="row">
              <div class="col-6 "style="margin-left: 50%;">
                <a href="myapplications.php?id=<?php echo $jobId;?>"  class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>My apps</a>
              </div>
              <div class="col-6">
              <form action="" method="post"> <!-- action set to empty for submitting on the same page -->
               
            </form>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-lg-12">
          <form class="p-4 p-md-5 border rounded" method="post" onsubmit="return validateForm()">
    <h3 class="text-black mb-5 border-bottom pb-2">Job Details</h3>
    
    <div class="form-group">
        <label for="company-website-tw d-block">Upload Featured Image *</label> <br>
        <label class="btn btn-primary btn-md btn-file">
            Browse File<input type="file" name="fIMG" hidden>
        </label>
        <span id="file-error" class="text-danger"></span>
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="text" class="form-control" id="email" name="email" placeholder="you@yourdomain.com" value="<?php echo isset($jobToUpdate) ? $jobToUpdate->getEmail() : ''; ?>">
        <br><span id="email-error" class="text-danger"></span>
    </div>
    
    <div class="form-group">
        <label for="job-title">Job Title *</label>
        <input type="text" class="form-control" id="job-title" name="title" placeholder="e.g Product Designer" value="<?php echo isset($jobToUpdate) ? $jobToUpdate->getTitle() : ''; ?>">
        <br><span id="title-error" class="text-danger"></span>
    </div>
    
    <div class="form-group">
        <label for="job-location">Location *</label>
        <input type="text" class="form-control" id="job-location" name="location" placeholder="e.g. New York" value="<?php echo isset($jobToUpdate) ? $jobToUpdate->getLocation() : ''; ?>">
        <br><span id="location-error" class="text-danger"></span>
    </div>

    <div class="form-group">
        <label for="job-region">Domaine *</label>
        <select class="selectpicker border rounded" id="domaine" name="domaine" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Region">
        <option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'IT') ? 'selected' : ''; ?>>IT</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Healthcare') ? 'selected' : ''; ?>>Healthcare</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Finance') ? 'selected' : ''; ?>>Finance</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Education') ? 'selected' : ''; ?>>Education</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Marketing') ? 'selected' : ''; ?>>Marketing</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Human Resources') ? 'selected' : ''; ?>>Human Resources</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Design') ? 'selected' : ''; ?>>Design</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Legal') ? 'selected' : ''; ?>>Legal</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Media and Communication') ? 'selected' : ''; ?>>Media and Communication</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Food Services') ? 'selected' : ''; ?>>Food Services</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Transportation') ? 'selected' : ''; ?>>Transportation</option>
<option <?php echo (isset($jobToUpdate) && $jobToUpdate->getDomaine() === 'Other') ? 'selected' : ''; ?>>Other</option>

        </select>
        <br><span id="domaine-error" class="text-danger"></span>
    </div>

    <div class="form-group">
        <label for="job-type">Job Type *</label>
        <select class="selectpicker border rounded" id="job-type" name="type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Type">
            <option <?php echo (isset($jobToUpdate) && $jobToUpdate->getType() === 'Part Time') ? 'selected' : ''; ?>>Part Time</option>
            <option <?php echo (isset($jobToUpdate) && $jobToUpdate->getType() === 'Full Time') ? 'selected' : ''; ?>>Full Time</option>
        </select>
        <br><span id="type-error" class="text-danger"></span>
    </div>
    
    <div class="form-group">
        <label for="job-type">Salary (per hour) *</label>
        <input type="number" class="form-control" id="job-salary" name="salary" placeholder="e.g. 20$/hour" value="<?php echo isset($jobToUpdate) ? $jobToUpdate->getSalary() : ''; ?>">
        <br><span id="salary-error" class="text-danger"></span>
    </div>
    <div class="form-group">
        <label for="job-description">Job Description *</label>
        <textarea class="form-control" id="job-description" name="description" placeholder="Enter job description"><?php echo isset($jobToUpdate) ? $jobToUpdate->getDescription() : ''; ?></textarea>
        <br><span id="description-error" class="text-danger"></span>
    </div>

    <div class="form-group">
        <label for="job-deadline">Deadline to apply *</label>
        <input type="date" class="form-control" id="job-deadline" name="deadline" value="<?php echo isset($jobToUpdate) ? $jobToUpdate->getDeadline() : ''; ?>">
        <br><span id="deadline-error" class="text-danger"></span>
    </div>

    <!-- PHP to handle form submission -->
    <!-- (You can add PHP code to process form submission here) -->

    <button type="submit" class="btn btn-block btn-primary btn-md" name="save_job">Save Job</button>
</form>

          </div>

         
        </div>
        <div class="row align-items-center mb-5">
          
          <div class="col-lg-4 ml-auto">
            <div class="row">
              <div class="col-6">
                <a href="#" class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>My jobs</a>
              </div>
              <div class="col-6">
                <a href="#" class="btn btn-block btn-primary btn-md">Save Job</a>
              </div>
            </div>
          </div>
        </div>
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

   

    <script src="../js/job-app.js"></script>
   <script>
    function validateForm()
{
    var email = document.getElementById("email").value.trim();
    var title = document.getElementById("job-title").value.trim();
    var location = document.getElementById("job-location").value.trim();
    var domaine = document.getElementById("domaine").value.trim();
    var type = document.getElementById("job-type").value.trim();
    var salary = (document.getElementById("job-salary").value.trim()); // Parse salary as float
    var description = document.getElementById("description").value.trim();
    var deadline = document.getElementById("job-deadline").value.trim();

    // Validate each field individually
      // Validate email format
      if (email === "") {
        document.getElementById("email-error").textContent = "Email is required.";
        return false;
    } else {
        document.getElementById("email-error").textContent = ""; // Clear validation message if email is valid
    }

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById("email-error").textContent = "Please enter a valid email address.";
        return false;
    } else {
        document.getElementById("email-error").textContent = ""; // Clear validation message if email format is valid
    }

    // Validate title
    if (title === "") {
        document.getElementById("title-error").textContent = "Job title is required.";
        return false;
    } else {
        document.getElementById("title-error").textContent = ""; // Clear validation message if title is valid
    }

    // Validate location
    if (location === "") {
        document.getElementById("location-error").textContent = "Location is required.";
        return false;
    } else {
        document.getElementById("location-error").textContent = ""; // Clear validation message if location is valid
    }

    // Validate domaine
    if (domaine === "") {
        document.getElementById("domaine-error").textContent = "Domaine is required.";
        return false;
    } else {
        document.getElementById("domaine-error").textContent = ""; // Clear validation message if domaine is valid
    }

    // Validate type
    if (type === "") {
        document.getElementById("type-error").textContent = "Job type is required.";
        return false;
    } else {
        document.getElementById("type-error").textContent = ""; // Clear validation message if type is valid
    }
    if (isNaN(salary) || salary <= 0) {
        document.getElementById("salary-error").textContent = "Salary must be a positive number.";
        return false;
    } else {
        document.getElementById("salary-error").textContent = ""; // Clear validation message if salary is valid
    }
    // Validate description
    if (description === "") {
        document.getElementById("description-error").textContent = "Job description is required.";
        return false;
    } else {
        document.getElementById("description-error").textContent = ""; // Clear validation message if description is valid
    }
  
    // Validate deadline
   
    if ((deadline === "" ))  {
        document.getElementById("deadline-error").textContent = "Deadline is required.";
        return false;
    } else {
        document.getElementById("deadline-error").textContent = ""; // Clear validation message if deadline is valid
    }

    // Validate job salary
  
    return true; // Form will be submitted if all validations pass

}
   </script>

   
     
  </body>
</html>