<?php

require_once 'C:\xampp\htdocs\projet_git\groupeUn\controller\ReclamationController.php';
require_once 'C:\xampp\htdocs\projet_git\groupeUn\config.php';


$ComplaintController = new ComplaintController();
$Complaints = $ComplaintController->listComplaints();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create a new Complaint object with form data
    $complaint = new Complaint(
       '', // Assuming idComplaint is auto-generated in the database
        $_POST['userid'],
        $_POST['subject'],
        $_POST['description'],
        'in progress', // Initial status is 'open'
        $date = date("Y-m-d"), // Get current system date
        
    );

    // Create a ComplaintController instance
    $ComplaintController = new ComplaintController();

    // Call the addComplaint method to add the complaint
    $ComplaintController->addComplaint($complaint);
}

?>

<!-- Your existing HTML code for contact.php goes here -->


 
<!DOCTYPE html>
<html lang="en">
<head>
    <title>ChoufliJob &mdash; Website Template by Colorlib</title>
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
    <style>
        .error-message {
            color: red;
            font-size: 14px;
        }
    </style>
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
                <div class="site-logo col-6"><a href="indexFO.php">ChoufliJob</a></div>

                <nav class="mx-auto site-navigation">
                    <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
                        <li><a href="indexFO.php" class="nav-link">Home</a></li>
                        <li><a href="../job-app/post-job.php">About</a></li>
                        <li class="has-children">
                            <a href="job-listings.html">Job Listings</a>
                            <ul class="dropdown">
                                <li><a href="job-single.html">Job Single</a></li>
                                <li><a href="../search-sponsor.php">search sponsor</a></li>
                            </ul>
                        </li>
                        <li class="has-children">
                            <a href="services.html">Pages</a>
                            <ul class="dropdown">
                                <li><a href="../job-app/post-job.php">Services</a></li>
                                <li><a href="service-single.html">Service Single</a></li>
                                <li><a href="blog-single.html">Blog Single</a></li>
                                <li><a href="portfolio.html">Portfolio</a></li>
                                <li><a href="portfolio-single.html">Portfolio Single</a></li>
                                <li><a href="testimonials.html">Testimonials</a></li>
                                <li><a href="faq.html">Frequently Ask Questions</a></li>
                                <li><a href="gallery.html">Gallery</a></li>
                            </ul>
                        </li>
                        <li><a href="../blog.php">Our Sponsorship</a></li>
                        <li><a href="contact.php" class="active">Complaint</a></li>
                        <li class="d-lg-none"><a href="../search-sponsor.php"><span class="mr-2">+</span> Search Sponsor</a></li>
                        <li class="d-lg-none"><a href="login.html">Log In</a></li>
                    </ul>
                </nav>

                <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
                    <div class="ml-auto">
                        <a href="../search-sponsor.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>search sponsor</a>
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
                    <h1 class="text-white font-weight-bold">Post a Complaint</h1>
                    <div class="custom-breadcrumbs">
                        <a href="#">Home</a> <span class="mx-2 slash">/</span>
                        <span class="text-white"><strong>Complaint</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="site-section" id="next-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <form id="complaintForm" method='post' action="#" onsubmit="return validateForm()">
                        <!-- Complaint ID -->
                       

                        <!-- User ID -->
                        <div class="row form-group">
                            <div class="col-md-6">
                                <input type="text" id="userId" class="form-control" placeholder="User ID" name="userid">
                                <span id="userIdError" class="error-message"></span>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="row form-group">
                            <div class="col-md-12">
                                <input type="text" id="subject" name="subject" class="form-control" placeholder="Subject">
                                <span id="subjectError" class="error-message"></span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="row form-group">
                            <div class="col-md-12">
                                <textarea id="description" name="description" cols="30" rows="7" class="form-control" placeholder="Write your complaint here politely..."></textarea>
                                <span id="descriptionError" class="error-message"></span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="row form-group">
                            <div class="col-md-12">
                                <input type="text" id="status" name="status" value="In progress" readonly><br><br>
                            </div>
                        </div>

                        <!-- Date -->
                     

                        <!-- Form actions -->
                        <div class="row form-group">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary btn-md text-white">Submit Complaint</button>
                            </div>
                            <div class="col-md-6">
                            <button type="button" class="btn btn-primary btn-md text-white" data-toggle="modal" data-target="#complaintTableModal">View Complaints</button>

                            </div>
                        </div>
                    </form>
                </div>
                <!-- Other content of the page -->
            </div>
        </div>
    </section>
    
    <script>
    function validateForm() {
        const userId = document.getElementById('userId').value.trim();
        const subject = document.getElementById('subject').value.trim();
        const description = document.getElementById('description').value.trim();

       
        if (userId === '') {
            document.getElementById('userIdError').textContent = 'Please enter a User ID.';
            return false;
        } else {
            document.getElementById('userIdError').textContent = '';
        }

        if (subject === '') {
            document.getElementById('subjectError').textContent = 'Please enter a Subject.';
            return false;
        } else {
            document.getElementById('subjectError').textContent = '';
        }

        if (description === '') {
            document.getElementById('descriptionError').textContent = 'Please enter a Description.';
            return false;
        } else {
            document.getElementById('descriptionError').textContent = '';
        }

        // Check if the input date matches the desired format (dd/mm/yyyy)
        alert('Form is submitted :)');
        // You can uncomment the next line to submit the form programmatically
        // form.submit();
        return true;
    }
</script>

    <div class="modal fade" id="complaintTableModal" tabindex="-1" role="dialog" aria-labelledby="complaintTableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="complaintTableModalLabel">Complaints Table</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Complaint ID</th>
                            <th scope="col">User ID</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                // Assuming $complaints is an array of complaint objects retrieved from your controller
                foreach ($Complaints as $complaint) {
                    ?>
                    <tr>
                        <td><?php echo $complaint->getidRec(); ?></td>
                        <td><?php echo $complaint->getUserid(); ?></td>
                        <td><?php echo $complaint->getSubject(); ?></td>
                        <td><?php echo $complaint->getDescription(); ?></td>
                        <td><?php echo $complaint->getStatus(); ?></td>
                        <td><?php echo $complaint->getDate(); ?></td>
                        <td><a href="http://localhost/atelier5/groupeUn/view/reclamation/deleterecFO.php?id=<?php echo $complaint->getidRec()?>"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Delete</button></a></td>

                    </tr>
                        
                <?php } ?>>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


                </div>
                <div class="col-lg-5 ml-auto">
                    <div class="p-4 mb-3 bg-white">
                        <p class="mb-0 font-weight-bold">Address</p>
                        <p class="mb-4">Boulevard principal, les berges du lac. 1053 Tunis, Tunisia</p>

                        <p class="mb-0 font-weight-bold">Phone</p>
                        <p class="mb-4"><a href="#">+216 50408050</a></p>

                        <p class="mb-0 font-weight-bold">Email Address</p>
                        <p class="mb-0"><a href="#">choufJob@ch.com</a></p>

                    </div>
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
                            <p>&ldquo;“For every person I decide to reach out to, I look through simply-searchable, publicly available social media,” he explains in a recent post for SourceCon. “I do my best to make the most creative cold reach out they’ve ever had, and probably ever will have.”&rdquo;</p>
                        </blockquote>
                        <div class="block__91147 d-flex align-items-center">
                            <figure class="mr-4"><img src="../images/person_1.jpg" alt="Image" class="img-fluid"></figure>
                            <div>
                                <h3>Yosr Kouka</h3>
                                <span class="position">Creative Director</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="block__87154 bg-white rounded">
                        <blockquote>
                            <p>&ldquo;“It takes 20 years to build a reputation and five minutes to ruin it. If you think about that, you’ll do things differently.” &rdquo;</p>
                        </blockquote>
                        <div class="block__91147 d-flex align-items-center">
                            <figure class="mr-4"><img src="../images/person_2.jpg" alt="Image" class="img-fluid"></figure>
                            <div>
                                <h3>Ayoub Bouachir</h3>
                                <span class="position">Web Designer</span>
                            </div>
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

<!-- Modal -->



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
    const eventSource = new EventSource("notification.php");
    eventSource.onmessage = function(event) {
        alert(event.data); // Display the notification
    };
</script>


</body>
</html>
