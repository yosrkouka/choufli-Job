<?php
require_once 'C:\xampp\htdocs\projet\controller\sponsorController.php';
require_once 'C:\xampp\htdocs\projet\controller\contratController.php';

require_once 'C:\xampp\htdocs\projet\config.php';
require_once 'C:\xampp\htdocs\projet\model\sponsor.php';

// Fetch sponsor data from the database
$sponsorController = new sponsorController();
$sponsors = $sponsorController->listsponsor(); // Assuming this method retrieves all sponsors from the database
$contratController= new contratController();
$contrats=$contratController->listContrats();
?>
<!doctype html>
<html lang="en">
  <head>
    <title>ChoufliJob &mdash; Website Template by Colorlib</title>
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
              <li><a href="index.html" class="nav-link">Home</a></li>
              <li><a href="job-app/post-job.php">About</a></li>
              <li class="has-children">
                <a href="job-listings.html">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="job-single.html">Job Single</a></li>
                  <li><a href="search-sponsor.php">Search Sponsor</a></li>
                  <li><a href="search-sponsor.php">Sponsor</a></li>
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
              <li><a href="blog.php" class="active">Our Sponsorship</a></li>
              <li><a href="reclamation/contact.php">Contact</a></li>
                        <li class="d-lg-none"><a href="../search-sponsor.php"><span class="mr-2">+</span> Post Job</a></li>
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
                <h1 class="text-white font-weight-bold">Our Sponsorship</h1>
                <div class="custom-breadcrumbs">
                    <a href="#">Home</a> <span class="mx-2 slash">/</span>
                    <span class="text-white"><strong>About Us</strong></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-section">
    <div class="container">
        <!-- Formulaire de recherche pour les sponsors -->
        <form action="" method="GET" class="mb-4">
            <div class="form-group">
                <input type="text" name="search" class="form-control" placeholder="Search">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <div class="row mb-5">
    <?php
    
    // Récupérer le terme de recherche
    $searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

    // Filtrer les sponsors en fonction du terme de recherche
    $filteredSponsors = array_filter($sponsors, function($sponsor) use ($searchTerm) {
        return strpos(strtolower($sponsor->getnom()), strtolower($searchTerm)) !== false ||
               strpos(strtolower($sponsor->getdescrp()), strtolower($searchTerm)) !== false;
    });

    // Utiliser les sponsors filtrés dans la boucle foreach
    foreach ($filteredSponsors as $sponsor) {
   
    ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card">
            <img src="/projet/view/images/<?php echo $sponsor->getimg(); ?>" alt="Image" class="card-img-top">
            <div class="card-body">
                <h3 class="card-title"><?php echo $sponsor->getnom(); ?></h3>
<a href="#" class="btn btn-secondary showContrats" data-toggle="modal" data-target="#contratsModal" data-sponsor-id="<?php echo $sponsor->getid(); ?>">Contrat</a>
                <p class="card-text"><?php echo $sponsor->getdescrp(); ?></p>
                <a href="page-contrat.php?id=<?php echo $sponsor->getid(); ?>" class="btn btn-primary">Accept</a>
                <a href="updateSponsorFo.php?id=<?php echo $sponsor->getid(); ?>" class="btn btn-secondary">Update</a>
                <a href="deleteSponsorbo.php?id=<?php echo $sponsor->getid(); ?>" class="btn btn-danger">Delete</a>
                

            </div>
        </div>
    </div>
    <?php } ?>
</div>
<!-- Modal pour afficher les contrats -->
<div class="modal fade" id="contratsModal" tabindex="-1" aria-labelledby="contratsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contratsModalLabel">Contrats du Sponsor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Tableau pour afficher les contrats -->
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Contrat</th>
                            <th>Montant</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contrats as $contrat): ?>
                            <?php if ($contrat->getid_sponsor() == $sponsor->getid()): ?>
                                <tr>
                                    <td><?php echo $contrat->getid_contrat(); ?></td>
                                    <td><?php echo $contrat->getmontant(); ?></td>
                                    <td><?php echo $contrat->getdate_debut(); ?></td>
                                    <td><?php echo $contrat->getdate_fin(); ?></td>
                                    <td><?php echo $contrat->getdesc_contrat(); ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>


</section>


        <!-- Pagination and other content -->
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
    
    <script src="js/custom.js"></script>
   
   
     
  </body>
</html>
