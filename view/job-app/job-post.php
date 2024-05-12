<?php

require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\jobController.php';
require_once  'C:\xampp\htdocs\projet_git\groupeUn\config.php';
$extracted_text = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
  // Create a new Job object with form data
  $job = new Job(
    0, // Assuming idJob is auto-generated in the database
      $_POST['fIMG'],
      $_POST['email'],
      $_POST['title'],

      intval($_POST['salary']),

      floatval($_POST['salary']),

      $_POST['location'],
      $_POST['domaine'],
      $_POST['type'],
      $_POST['description'],
      123456789,
      "pending" ,
      date("Y-m-d"),
      $_POST['deadline']
  );
  

  // Create a JobController instance
  $jobController = new JobController();

  // Call the addJob method to add the job
  $jobController->addJob($job);
}
 if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fIMG"])) {
    // Define the file path of the image to be uploaded
    $file_path = $_FILES["fIMG"]["tmp_name"];

    // Imagga API credentials
    $api_credentials = array(
        'key' => 'acc_b072e1b5bf5f1c4',
        'secret' => 'cb1c14051434a405d5fb4f57140a4953'
    );

    // Initialize cURL session
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, "https://api.imagga.com/v2/text");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_USERPWD, $api_credentials['key'].':'.$api_credentials['secret']);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, 1);

    // Set the POST fields (image file)
    $fields = [
      'image' => new \CurlFile($file_path, 'image/jpeg', 'image.jpg')
  ];
  curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

  // Execute the cURL request
  $response = curl_exec($ch);

  // Close cURL session
  curl_close($ch);

  // Decode the JSON response
  $json_response = json_decode($response);

  // Display the text data extracted from the image
  if (isset($json_response->result->text[0]->data)) {
      $extracted_text= $json_response->result->text[0]->data;
  } else {
      echo "<p>No text found in the uploaded image.</p>";
  }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="../css/style.css">  
    <style>
    /* Styles for the modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
      background-color: #fefefe;
      margin: 10% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 50%;
      text-align: center; /* Center the buttons */
    }

    .modal-buttons {
      display: flex;
      justify-content: center; /* Center the buttons horizontally */
      margin-top: 20px;
    }

    .modal-buttons button {
      padding: 10px 20px;
      margin: 0 10px; /* Add margin between buttons */
    }
  </style>
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script> 
    <script src="https://www.google.com/recaptcha/enterprise.js?render=6LfrLcopAAAAAJd1pgrbafglbSEzjO3p7xW8NmBV"></script>

<script src="https://www.google.com/recaptcha/enterprise.js?render=6LfrLcopAAAAAJd1pgrbafglbSEzjO3p7xW8NmBV"></script>
<script>  function handleFormSubmission(event) {
      event.preventDefault();
        const recaptchaResponse = grecaptcha.getResponse();
        if (recaptchaResponse === "") {
            alert("You can't proceed without completing reCAPTCHA!");
        } else {
            // Set the reCAPTCHA response in the hidden input field
            document.getElementById('g-recaptcha-response').value = recaptchaResponse;
            // Submit the form programmatically
            document.getElementById('my-form').submit();
        }
    }</script>
         
 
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
                <a href="myjobsScript.php"  class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>My jobs</a>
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

            <form class="p-4 p-md-5 border rounded" method="post" onsubmit="return validate()">

          <div class="form-group">
              <form id="upload-form" method="post" enctype="multipart/form-data">
        
        <label for="company-website-tw d-block">Upload Featured Image *</label> <br>
                <label class="">
                  Browse File<input type="file" id="fIMG" name="fIMG" accept="image/*" > <button type="button" onclick="uploadImage()">Upload</button>
                </label><div id="extracted-text">
    <h3>Text Extracted from Image:</h3>
    <p><?php echo $extracted_text; ?></p>
</div>
                <span id="file-error" class="text-danger"></span>
   
              </form>
              </div>
            <form class="p-4 p-md-5 border rounded" method="post" onsubmit="return validateForm()" id="my-form">

              <h3 class="text-black mb-5 border-bottom pb-2">Job Details</h3>
              
            

              <div class="form-group">
                <label for="email">Email *</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="you@yourdomain.com">
                <br><span id="email-error" class="text-danger"></span>
              </div>
              <div class="form-group">
                <label for="job-title">Job Title *</label>
                <input type="text" class="form-control" id="job-title" name="title" placeholder="e.g Product Designer">
                <br><span id="title-error" class="text-danger"></span>
              </div>
              <div class="form-group">
                <label for="job-location">Location *</label>
                <input type="text" class="form-control" id="job-location" name="location" placeholder="e.g. New York">
                <br><span id="location-error" class="text-danger"></span>
              </div>

              <div class="form-group">
                <label for="job-region">Domaine *</label>
                <select class="selectpicker border rounded" id="domaine" name="domaine" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Domaine">
    <option>IT</option>
    <option>Healthcare</option>
    <option>Finance</option>
    <option>Education</option>
    <option>Engineering</option>
    <option>Marketing</option>
    <option>Human Resources</option>
    <option>Design</option>
   
   
    <option>Legal</option>
  
 
    <option>Media and Communication</option>
    <option>Food Services</option>
  
    <option>Transportation</option>
    
    <option>Other</option>
</select>
                    <br><span id="domaine-error" class="text-danger"></span>
              </div>

              <div class="form-group">
                <label for="job-type">Job Type *</label>
                <select class="selectpicker border rounded" id="job-type" name="type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Type">
                  <option>Part Time</option>
                  <option>Full Time</option>
                </select>
                <br><span id="type-error" class="text-danger"></span>
              </div>
              <div class="form-group">
                <label for="job-type">Salary (per hour) *</label>
                <input type="number" class="form-control" id="job-salary" name="salary" placeholder="e.g. 20$/hour">
                <br><span id="salary-error" class="text-danger"></span>
              </div>


              <div class="form-group">
    <label for="choice">Why did you choose us?</label>
    <div class="" id="" contenteditable="true">
    <textarea name="description" id="description" class="form-control" cols="20" rows="10"> Write here!</textarea>   

        <br><span id="description-error" class="text-danger"></span>
    </div>

      <div class="form-group">
    <label for="job-description">Job Description *</label>
 
      <input type="" name="description" id="description">

    <br>
    <span id="description-error" class="text-danger"></span>
</div>

              <div class="form-group">
                <label for="job-deadline">Deadline to apply *</label>
                <input type="date" class="form-control" id="job-deadline" name="deadline" >
                <br><span id="deadline-error" class="text-danger"></span>
              </div>


              <!-- PHP  -->
              

<div class="form-group">
              <div class="g-recaptcha " data-sitekey="6LfrLcopAAAAAJd1pgrbafglbSEzjO3p7xW8NmBV"></div>
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
       
        </div>       
              <button type="submit" class="btn btn-block btn-primary btn-md" name="save_job" onclick="return valid()">Save Job</button>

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
      <div id="myModal" class="modal">
  <div class="modal-content">
  <i class="fas fa-warning" style="color: red;"></i><br>

    <p>Security Alert <br>
    Suspicious Activity Detected.. Do you want to reload the page?</p>
    <div class="modal-buttons">
  
      <button id="reloadBtn" class="btn btn-primary">Reload</button>
      <button id="skipBtn" class="btn">Skip</button>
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
    function validate() {
        var isValid = true;

        // Reset error messages
        var errorMessages = document.getElementsByClassName("text-danger");
        for (var i = 0; i < errorMessages.length; i++) {
            errorMessages[i].innerHTML = "";
        }

        // Validate email
        var email = document.getElementById("email").value;
        if (email === "") {
            document.getElementById("email-error").innerHTML = "Email is required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }
        var description = document.getElementById("description").value;
        if (description === "") {
            document.getElementById("description-error").innerHTML = "Description is required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }

        // Validate title
        var title = document.getElementById("job-title").value;
        if (title === "") {
            document.getElementById("title-error").innerHTML = "Job title is required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }

        // Validate location
        var location = document.getElementById("job-location").value;
        if (location === "") {
            document.getElementById("location-error").innerHTML = "Location is required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }
         // Validate location
         var domaine = document.getElementById("domaine").value;
        if (domaine==="") {
            document.getElementById("domaine-error").innerHTML = "Required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }
        var type = document.getElementById("job-type").value;
        if (type==="") {
            document.getElementById("type-error").innerHTML = "Required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }
         var salary = document.getElementById("job-salary").value;
        if (salary <=0) {
            document.getElementById("salary-error").innerHTML = "Required";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }

        // Validate deadline
        var deadline = document.getElementById("job-deadline").value;
        var today = new Date().toISOString().split('T')[0];
        if (deadline < today) {
            document.getElementById("deadline-error").innerHTML = "Deadline must be a future date";
            isValid = false;
            return isValid; // Return immediately if there's an error
        }

        // Validate other fields...

        return isValid;
    }
</script>

   
     

    <script>
        $(document).ready(function() {
            const fieldTimers = {};
            let backspacePresses = 0;

            function startTimer(event) {
                const fieldId = event.target.id;
                backspacePresses = 0; // Reset backspace count when a new field gains focus
                fieldTimers[fieldId] = Date.now();
            }

            function endTimer(event) {
                const fieldId = event.target.id;
                const startTime = fieldTimers[fieldId];
                if (startTime) {
                    const endTime = Date.now();
                    const timeSpent = endTime - startTime;
                    $('#timeSpent').text(timeSpent);
                    // You can send this data to your server for analysis
                    if (backspacePresses > 5 || timeSpent > 5000) {
                        $('#error-message').css('display', 'block');
                        $('input').prop('disabled', true); 
                        $('textarea').prop('disabled', true);
                        $('select').prop('disabled', true);
                        $('button[type="submit"]').prop('disabled', true);

                        modal.style.display = 'block';
                        return false; // Prevent form submission
                    }
                }
            }

            $('input[type="text"], input[type="number"], textarea, select').on('focus', startTimer);
            $('input[type="text"], input[type="number"], textarea, select').on('blur', endTimer);

            const forbiddenWords = ['bad', 'inappropriate', 'offensive','fuck','pute','putain']; // Example forbidden words

            function checkForForbiddenWords(inputValue) {
                const lowerCaseInput = inputValue.toLowerCase();
                for (const word of forbiddenWords) {
                    if (lowerCaseInput.includes(word)) {
                        return true; // Forbidden word found
                    }
                }
                return false; // No forbidden words
            }

            function validateForm() {
                // Your existing validation logic ...
              
                const input1Value = $('#email').val();
                const input2Value = $('#location').val();
                const input3Value = $('#description').val();
                const input4Value = $('#job-title').val();

                if (checkForForbiddenWords(input1Value) || checkForForbiddenWords(input2Value) ||
            checkForForbiddenWords(input3Value) || checkForForbiddenWords(input4Value)) {
            const confirmation = confirm("Security problem detected. Do you want to reload the page?");
            if (confirmation) {
                window.location.reload(); // Reload the page
            } else {
                return false; // Stay on the same page
            }
        }

                // Other form validation checks ...

                return true; // Allow form submission
            }

            $('input[type="text"], textarea').on('input', function(event) {
                const inputValue = $(this).val();
                if (checkForForbiddenWords(inputValue)) {
                    $(this).val(''); // Clear input
                    $(this).prop('disabled', true); // Disable input 
                    $('button[type="submit"]').prop('disabled', true);

                    modal.style.display = 'block';
                    $('#error-message').css('display', 'block');
                }
            });
        });

        const modal = document.getElementById('myModal');
  const reloadBtn = document.getElementById('reloadBtn');
  const skipBtn = document.getElementById('skipBtn');


        reloadBtn.addEventListener('click', function() {
    location.reload();
  });

  // Close the modal and stay on the same page when skip button is clicked
  skipBtn.addEventListener('click', function() {
    modal.style.display = 'none';
  });

  // Close the modal if user clicks outside of it
  window.addEventListener('click', function(event) {
    if (event.target == modal) {
      modal.style.display = 'none';
    }
  });
    </script>
    <script>
      function valid() {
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
  var imgInput = document.getElementsByName("fIMG")[0]; 


if (!imhInput.files.length) {
    document.getElementById("file-error").textContent = " file is required.";
    return false;
} else {
    document.getElementById("file-error").textContent = ""; // Clear validation message if cover letter file is selected
}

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

var deadline = document.getElementById("job-deadline").value;
    var today = new Date().toISOString().slice(0, 10); // Get today's date in yyyy-mm-dd format

    if (deadline === "") {
        document.getElementById("deadline-error").textContent = "Deadline is required.";
        return false;
    } else if (deadline <= today) {
        document.getElementById("deadline-error").textContent = "Deadline must be greater than today's date.";
        return false;
    } else {
        document.getElementById("deadline-error").textContent = ""; // Clear validation message if deadline is valid
        
    }

return true;}
    </script>
     <script>
  
document.getElementById('my-form').addEventListener('submit', handleFormSubmission);
</script> 
<?php
    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
        // Define the file path of the image to be uploaded
        $file_path = $_FILES["FIMG"]["tmp_name"];

        // Imagga API credentials
        $api_credentials = array(
            'key' => 'acc_b072e1b5bf5f1c4',
            'secret' => 'cb1c14051434a405d5fb4f57140a4953'
        );

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, "https://api.imagga.com/v2/text");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_USERPWD, $api_credentials['key'].':'.$api_credentials['secret']);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, 1);

        // Set the POST fields (image file)
        $fields = [
          'image' => new \CurlFile($file_path, 'image/jpeg', 'image.jpg')
      ];
      curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

      // Execute the cURL request
      $response = curl_exec($ch);

      // Close cURL session
      curl_close($ch);

      // Decode the JSON response
      $json_response = json_decode($response);

      // Display the text data extracted from the image
      if (isset($json_response->result->text[0]->data)) {
          echo "<h3>Text Extracted from Image:</h3>";
          echo "<p>" . $json_response->result->text[0]->data . "</p>";
          $extracted_text= $json_response->result->text[0]->data;
      } else {
          echo "<p>No text found in the uploaded image.</p>";
      }
  }
  ?>

<script>
        function uploadImage() {
            document.getElementById('upload-form').submit();
        }
    </script>

  </body>
</html>