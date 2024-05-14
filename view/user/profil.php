<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php'; // Database configuration file
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php'; // User controller file


require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php'; // Database configuration file
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php'; // User controller file

session_start();
$user_id = $_SESSION['user_id'];

try {
    // Establish a database connection
    $db = config::getConnexion();
    
    // Define the SQL query
    $sql = "SELECT * FROM user WHERE id = :id";
    
    // Prepare and execute the query
    $query = $db->prepare($sql);
    $query->execute([':id' => $user_id]);
    
    // Fetch user data
    $user_row = $query->fetch(PDO::FETCH_ASSOC);

if ($user_row) {
    // Explode the domain and skills strings into arrays
   $domain = isset($user_row['domain']) ? explode(', ', $user_row['domain']) : array();
   $skills = isset($user_row['skills']) ? explode(', ', $user_row['skills']) : array();

        
        // If domain and skills are not arrays after unserialization, set them to empty arrays
     

        // Create the user object
        $user = new user(
            $user_row['id'],
            $user_row['nom'],
            $user_row['prenom'],
            $user_row['email'],
            $user_row['dateN'],
            $user_row['mdp'],
            $user_row['role'],
            $user_row['domain'],
            $user_row['region'],
            $user_row['skills'],
            $user_row['job_type'],
            $user_row['experience'],
            $user_row['about'],
            $user_row['adresse'],
            $user_row['company_name'],
            $user_row['description'],
            $user_row['site'],
            $user_row['facebook'],
            $user_row['twitter'],
            $user_row['linkedin'],
            '',
            $user_row['logo'],
            $user_row['status']
        );
        echo $user->getRole();
  } else {
      die('User not found');
  }
  
  
} catch (PDOException $e) {
    die('Error: ' . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Collect data from form inputs
  $id = $user_id;
  
  // Retrieve other parameters from the POST data
  $name = $_POST['name'] ?? $user->getName();
  $surname = $_POST['surname'] ?? $user->getSurname();
  $dateOfBirth = $_POST['date_of_birth'] ?? $user->getDateOfBirth();
  $email = $_POST['email'] ?? $user->getEmail();
  $password = $_POST['password'] ?? $user->getPassword();
  $role = $_POST['role'] ?? $user->getRole();
  $region = $_POST['region'] ?? $user->getRegion();
  $domain = isset($_POST['domain']) && is_array($_POST['domain']) ? implode(', ', $_POST['domain']) : '';
  $skills = isset($_POST['skills']) && is_array($_POST['skills']) ? implode(', ', $_POST['skills']) : '';
    $jobType = $_POST['job_type'] ?? $user->getJobType();
  $experience = $_POST['experience'] ?? $user->getExperience();
  $about = $_POST['about'] ?? $user->getAbout();
  $address = $_POST['address'] ?? $user->getAddress();
  $companyName = $_POST['company_name'] ?? $user->getCompanyName();
  $description = $_POST['description'] ?? $user->getDescription();
  $website = $_POST['website'] ?? $user->getWebsite();
  $facebook = $_POST['facebook'] ?? $user->getFacebook();
  $twitter = $_POST['twitter'] ?? $user->getTwitter();
  $linkedin = $_POST['linkedin'] ?? $user->getLinkedin();
  $logo = $_POST['logo'] ?? $user->getLogo();
  

 
  // Create a new User object with the collected data
  $user1 = new user(
      $id, $name, $surname, $email, $dateOfBirth, $password, $role,
      $domain, $region, $skills, $jobType, $experience, $about,
      $address, $companyName, $description, $website, $facebook,
      $twitter, $linkedin,$logo, 'portfolio', $user_row['status']
  );
  
  // Create a userc instance and update the user
  $userc = new userc();
  $userc->updateUser($user1);
  
  // Redirect to the profile page
  header("Location: http://localhost/projet_git/groupeUn/view/user/profil2.php?id=".$user_id);
  exit; // Ensure script execution stops after redirection
} else {
  // Redirect or display an error message if the form wasn't submitted
  // For example:
  // header("Location: error.php");
  // exit;
  echo "Form submission error: The form data was not submitted.";
}

?>



<!doctype html>
<html lang="en">
  <head>
    <title>choufli-job &mdash; Website Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    
    <link rel="stylesheet" href="../css/custom-bs.css">
    <link rel="stylesheet" href="../css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="../css/bootstrap-select.min.css">
    <link rel="stylesheet" href="http://localhost/projet_git/groupeUn/view/fonts/icomoon/style.css">
    <link rel="stylesheet" href="http://localhost/projet_git/groupeUn/view/fonts/line-icons/style.css">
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
          <div class="site-logo col-6"><a href="index.php">choufli-job</a></div>

          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="index.php" class="nav-link active">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.html" class="active">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.html">Job Single</a></li>
                  <li><a href="GET-job.php" class="active">GET a Job</a></li>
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
              <li class="d-lg-none"><a href="GET-job.php"><span class="mr-2">+</span> GET a Job</a></li>
              <li class="d-lg-none"><a href="login.php">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
              <a href="GET-job.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>GET a Job</a>
              <a href="login.php i" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
    </header>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('../images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white ../font/-weight-bold">Profile Update</h1>
            <!--<div class="custom-breadcrumbs">
            <span class="text-white"><strong>Step 1 ></strong></span>
              <span class="mx-2 slash"><strong>Step 2 ></strong></span>
              <span class="text-white"><strong>Step 3 ></strong></span>
              <span class="text-white"><strong>Step 4 ></strong></span>
            
            </div>-->
          </div>
        </div>
      </div>
    </section>

    
    <section class="site-section">
    <div class="container">
  
  
</div>
      <div class="container">

        
        <div class="row mb-5">
          <div class="col-lg-12">
            <form class="p-4 p-md-5 border rounded"  method="post">
              
              <div class="form-group">
                <label for="company-website-tw d-block">Upload your work!</label> <br>
                <label class="btn btn-primary btn-md btn-file">
                  Browse File<input type="file" hidden>
                </label>
              </div>

              
              

              <div class="form-group">
                <label for="job-location">Adress</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo $user->getAddress();?>">
              </div>

              <div class="form-group">
    <label for="job-region">Region:</label>
    <select class="selectpicker border rounded" id="region" name="region" data-style="btn-black" data-width="100%" data-live-search="true">
        <?php
        // Define available region options
        $regionOptions = array(
            "Fel 5erej", "Ariana", "Béja", "Ben Arous", "Bizerte",
            "Gabès", "Gafsa", "Jendouba", "Kairouan", "Kasserine",
            "Kébili", "Le Kef", "Mahdia", "La Manouba", "Médenine",
            "Monastir", "Nabeul", "Sfax", "Sidi Bouzid", "Siliana",
            "Sousse", "Tataouine", "Tozeur", "Tunis", "Zaghouan"
        );

        // Loop through region options and mark selected option
        foreach ($regionOptions as $option) {
            // Check if the option matches the user's region
            $selected = $option === $user->getRegion() ? 'selected' : '';
            // Output the option with the selected attribute if applicable
            echo "<option $selected>$option</option>";
        }
        ?>
    </select>
</div>

<div id="content1" class="hidden">
<div class="form-group">
    <label for="domain">Domain:</label>
    <select class="selectpicker border rounded" id="domain" name="domain[]" data-style="btn-black" data-width="100%" data-live-search="true" multiple>
        <?php
        // Define available domain options
        $domainOptions = array(
            "Software Development", "Web Development", "Mobile App Development",
            "Data Science", "Artificial Intelligence", "Machine Learning",
            "UI/UX Design", "Graphic Design", "Content Writing",
            "Digital Marketing", "Social Media Marketing", "Search Engine Optimization (SEO)",
            "Project Management", "Finance", "Accounting", "Human Resources",
            "Customer Service", "Sales", "Business Development", "Consulting",
            "Legal", "Education", "Healthcare", "Engineering", "Construction",
            "Architecture", "Real Estate", "Hospitality", "Travel", "Transportation",
            "Logistics", "Manufacturing", "Retail", "Food Services", "Entertainment",
            "Media", "Nonprofit"
        );

        // Loop through domain options and mark selected options
        foreach ($domainOptions as $option) {
            // Check if the option exists in the user's domain array
            $selected = in_array($option, $domain) ? 'selected' : '';
            // Output the option with the selected attribute if applicable
            echo "<option value='$option' $selected>$option</option>";
        }
        ?>
    </select>
</div>
<div class="form-group">
    <label for="skills">Skills:</label>
    <select class="selectpicker border rounded" id="skills" name="skills[]" data-style="btn-black" data-width="100%" data-live-search="true" multiple>
        <?php
        $skillsOptions = array(
            "Creativity", "Communication", "Problem Solving", "Time Management", "Leadership",
            "Teamwork", "Adaptability", "Organization", "Programming", "Graphic Design", "Writing",
            "Digital Marketing", "E-commerce", "Translation", "Data Analysis", "Web Design",
            "System Administration", "Video Animation", "Photography", "SEO/SEM", "Finance",
            "Public Relations", "Customer Service"
        );
        // Use implode to join the selected skills array into a string
        $selectedSkills = implode(', ', $skills);
        // Echo the options with the 'selected' attribute if they are in the selected skills array
        foreach ($skillsOptions as $option) {
            $selected = strpos($selectedSkills, $option) !== false ? 'selected' : '';
            echo "<option value='$option' $selected>$option</option>";
        }
        ?>
    </select>
</div>




<div class="form-group">
    <label for="job-type">Job Type:</label>
    <select class="selectpicker border rounded" id="job-type" name="job-type" data-style="btn-black" data-width="100%" data-live-search="true">
        <?php
        // Define available job type options
        $jobTypeOptions = array("Part Time", "Full Time", "Freelance", "Internship");

        // Loop through job type options and mark selected option
        foreach ($jobTypeOptions as $option) {
            // Check if the option matches the user's job type
            $selected = $option === $user->getJobType() ? 'selected' : '';
            // Output the option with the selected attribute if applicable
            echo "<option $selected>$option</option>";
        }
        ?>
    </select>
</div>

              <div class="form-group">
    <label for="experience">Experience:</label>
    <select class="selectpicker border rounded" id="experience" name="experience" data-style="btn-black" data-width="100%" data-live-search="true">
        <?php
        // Define available experience options
        $experienceOptions = array(
            "no experience", "less than one year", "between 1 and 3 years",
            "between 3 and 5 years", "between 5 and 15 years", "more than 15 years"
        );

        // Loop through experience options and mark selected option
        foreach ($experienceOptions as $option) {
            // Check if the option matches the user's experience
            $selected = $option === $user->getExperience() ? 'selected' : '';
            // Output the option with the selected attribute if applicable
            echo "<option $selected>$option</option>";
        }
        ?>
    </select>
</div>
              <div class="form-group">
    <label for="about">About you</label>
    <textarea class="form-control" id="about" name="about" rows="4"><?php echo $user->getAbout(); ?></textarea>
</div>


</div>

<div id="content2" class="hidden">
<h3 class="text-black my-5 border-bottom pb-2">Company Details</h3>
              <div class="form-group">
                <label for="company-name">Company Name</label>
                <input type="text" class="form-control" id="company-name" name="company-name" value="<?php echo $user->getCompanyName();?>">
              </div>

              

              <div class="form-group">
                <<div class="form-group">
                <label for="job-description">Company Description </label>
    <textarea class="form-control" id="description" name="description" rows="4"><?php echo $user->getAbout(); ?></textarea>
</div>

              </div>
              
              <div class="form-group">
                <label for="company-website">Website (Optional)</label>
                <input type="text" class="form-control" id="company-website" name="website" value="<?php echo $user->getWebsite();?>">
              </div>

              <div class="form-group">
                <label for="company-website-fb">Facebook Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-fb" name="facebook" value="<?php echo $user->getFacebook();?>">
              </div>

              <div class="form-group">
                <label for="company-website-tw">Twitter Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-tw" name="twitter" value="<?php echo $user->getTwitter();?>">
              </div>
              <div class="form-group">
                <label for="company-website-tw">Linkedin Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-tw" name="linkedin" value="<?php echo $user->getLinkedIn();?>">
              </div>

              <div class="form-group">
                <label for="company-website-tw d-block">Upload Logo</label> <br>
                <label class="btn btn-primary btn-md btn-file">
                  Browse File<input type="file" hidden>
                </label>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
</div>
              
                    
                </div>
            </div>
            <button type="submit"  class="btn btn-block btn-primary btn-md">Save profile</button>
            </form>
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
   
    <script> 
    var role = <?php echo json_encode($user->getRole()); ?>;
    var content1 = document.getElementById('content1');
    var content2 = document.getElementById('content2');
    
    if (role == 'job seeker') {
        content1.style.display = 'block';
        content2.style.display = 'none';
        
    } else if (role == 'company') {
        content1.style.display = 'none';
        content2.style.display = 'block';
        
    }
</script>


  </body>
</html>