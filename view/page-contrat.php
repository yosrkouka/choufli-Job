
<?php
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\sponsorController.php'; // Nom de fichier corrigé
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\contratController.php'; // Nom de fichier corrigé
require_once 'C:\xampp\htdocs\projet_git\groupeUn\model\contrat.php'; // Import de la classe contrat

if (isset($_GET['id']))
{
  $id=$_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create a new contrat object with form data
    $contrat = new Contrat(
        0, // Assuming id_contrat is auto-generated in the database// Assuming 'montant' is the name attribute in your HTML form for contrat montant
        $_POST['date_debut'], // Assuming 'date_debut' is the name attribute in your HTML form for contrat date_debut
        $_POST['date_fin'],
        $_POST['montant'], // Assuming 'date_fin' is the name attribute in your HTML form for contrat date_fin
        $_POST['desc_contrat'], // Assuming 'etat' is the name attribute in your HTML form for contrat etat
        $id
      );

    // Create a sponsorController instance
    $contratController = new contratController();

    // Call the addContrat method to add the contrat
    $contratController->addContrat($contrat);
  }

}
?>

<!doctype html>
<html lang="en">
  <head>
    <title>JobBoard &mdash; Website Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    
    <link rel="stylesheet" href="css/custom-bs.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="fonts/line-icons/style.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/quill.snow.css">
    

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">    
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
          <div class="site-logo col-6"><a href="index.html">ChoufliJob</a></div>

          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="index.html" class="nav-link active">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.html" class="active">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.html">Job Single</a></li>
                  <li><a href="search-sponsor.php" class="active">Post a Job</a></li>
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
              <li><a href="blog.php">Our sponsorship</a></li>
              <li><a href="contact.html">Contact</a></li>
              <li class="d-lg-none"><a href="search-sponsor.php"><span class="mr-2">+</span> Post a Job</a></li>
              <li class="d-lg-none"><a href="search-sponsor.php"><span class="mr-2">+</span> Search a Sponsor</a></li>

              <li class="d-lg-none"><a href="login.html">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
              <a href="search-sponsor.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Search Sponsor</a>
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
            <h1 class="text-white font-weight-bold">Search A sponsor</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <a href="blog.php">Our sponsorship</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Contrat Details </strong></span>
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

            <div class="border p-2 d-inline-block mr-3 rounded">
            <img src="../images/<?php echo $job->getFIMG(); ?>" alt="Job Image">
          </div>
          <div>
            <h2><?php echo $job->getTitle(); ?></h2>
            <div>
            <span class="ml-0 mr-2 mb-2"><span class="icon-briefcase mr-2"></span><?php echo $job->getIdCompany(); ?></span>
            <span class="m-2"><span class="icon-room mr-2"></span><?php echo $job->getLocation(); ?></span>
            <span class="m-2"><span class="icon-clock-o mr-2"></span><span class="text-primary"><?php echo $job->getType(); ?></span></span>
            </div>
          </div>

              <div>
                <h2>Contrat Details</h2>
              </div>

            </div>
          </div>
          <div class="col-lg-4">
            <div class="row">
              <div class="col-6">
                <a href="#" class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>Preview</a>
              </div>
              <div class="col-6">
                <a href="#" class="btn btn-block btn-primary btn-md">Save Contrat</a>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-lg-12">

            <form class="p-4 p-md-5 border rounded" method="post" onsubmit="return validateFormApply()">
              <h3 class="text-black mb-5 border-bottom pb-2"> Application Details</h3>
              
    
          
            
            <div class="form-group">
    <label for="choice">Why did you choose us?</label>
    <div class="editor" id="editor-1" contenteditable="true">
        <input type="text" id="description" name="choice">Write here!
        <br><span id="choice-error" class="text-danger"></span>

          <form class="p-4 p-md-5 border rounded" method="post" onsubmit="return validateForm()">
    <h3 class="text-black mb-5 border-bottom pb-2">Contrat Details</h3>
    <div class="form-group">
        <label for="company-name">Contract Price</label>
        <input type="number" class="form-control" name="montant" id="company-name" placeholder="e.g. DT">
        <span class="error" id="montant-error"></span>
    </div> 
    <div class="form-group">
        <label for="date-debut">Date Début</label>
        <input type="date" class="form-control" name="date_debut" id="date-debut" placeholder="Ex: 2024-04-01">
        <span class="error" id="date-debut-error"></span>

    </div>
    <div class="form-group">
        <label for="date-Fin">Date Fin</label>
        <input type="date" class="form-control" name="date_fin" id="date-Fin" placeholder="Ex: 2024-04-01">
        <span class="error" id="date-fin-error"></span>
    </div>
    <div class="form-group">
        <label for="job-description">Contrat Description (Optional)</label>
        <input type="text" class="form-control" name="desc_contrat" id="desc_contrat" placeholder="Description">
    </div>
    <button type="submit" class="btn btn-block btn-primary btn-md" name="save_contrat">Save contrat</button>
</form>
<style>
    .error {
        color: red;
    }
</style>


              <div class="form-group">
                <label for="job-type">Experience Level</label>
                <div>
              1: Poorly experienced<span name="max" style="margin-left:69%;">6: Highly experienced</span></div>
              <input type="range" class="form-control  custom-range" min="1" max="6"  steps="1" name="xpLevel">
              <br><span id="xpLevel-error" class="text-danger"></span>
            </div>

            <div class="form-group">
                <label for="company-website-tw d-block">Upload Cover Letter</label> <br>
                <label class="btn btn-primary btn-md btn-file">
                  Browse File<input type="file" name="coverLetter" hidden>
                </label>
                <br><span id="coverLetter-error" class="text-danger"></span>
              </div>
              <div class="form-group">
                <label for="company-website-tw d-block">Upload Resume</label> <br>
                <label class="btn btn-primary btn-md btn-file">
                  Browse File<input type="file" name="resume" hidden>
                </label>
                <br><span id="resume-error" class="text-danger"></span>
              </div>
        

            <script>
  function validateForm() {
    var montant = document.getElementById('company-name').value.trim();
    var dateDebut = document.getElementById('date-debut').value;
    var dateFin = document.getElementById('date-Fin').value;
    var montantError = document.getElementById('montant-error');
    var dateDebutError = document.getElementById('date-debut-error');
    var dateFinError = document.getElementById('date-fin-error');

    // Reset error messages
    montantError.innerHTML = '';
    dateDebutError.innerHTML = '';
    dateFinError.innerHTML = '';

    if (montant === '' || montant < 0) {
    montantError.innerHTML = 'Veuillez entrer un montant valide';
    return false; 
}
    if (dateDebut === '') {
        dateDebutError.innerHTML = 'Please enter Start Date';
        return false; 
    }


    if (dateFin === '') {
        dateFinError.innerHTML = 'Please enter End Date';
        return false; 
    }

    if (dateDebut > dateFin) {
        dateDebutError.innerHTML = 'Start date must be before end date';
        dateFinError.innerHTML = 'End date must be after start date';
        return false; 
    }

    return true;
}

</script>
          </div>

         
        </div>
        <div class="row align-items-center mb-5">
          
          <div class="col-lg-4 ml-auto">
            <div class="row">
              <div class="col-6">
                <a href="#" class="btn btn-block btn-light btn-md"><span class="icon-open_in_new mr-2"></span>Preview</a>
              </div>
              <div class="col-6">

                <button type="submit" class="btn btn-block btn-primary btn-md">Apply</button>

                <a href="#" class="btn btn-block btn-primary btn-md">Save Contrat </a>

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
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/stickyfill.min.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/quill.min.js"></script>
    
    
    <script src="js/bootstrap-select.min.js"></script>
    

    <script src="../js/custom.js"></script>
    <script src="../js/job-app.js"></script>
   <script>

function validateFormApply() {
    
alert("valideee");
   // var choice = document.getElementById("description").value.trim();
    //var xpLevel = parseInt(document.getElementsByName("xpLevel")[0].value);
    var coverLetterInput = document.getElementsByName("coverLetter")[0]; 
    var resumeInput = document.getElementsByName("resume")[0]; 


    if (!coverLetterInput.files.length) {
        document.getElementById("coverLetter-error").textContent = "Cover letter file is required.";
        return false;
    } else {
        document.getElementById("coverLetter-error").textContent = ""; // Clear validation message if cover letter file is selected
    }

    // Validate resume file upload
    if (!resumeInput.files.length) {
        document.getElementById("resume-error").textContent = "Resume file is required.";
        return false;
    } else {
        document.getElementById("resume-error").textContent = ""; // Clear validation message if resume file is selected
    }

    return true; 
}</script>

    <script src="js/custom.js"></script>
   
   

     
  </body>
</html>