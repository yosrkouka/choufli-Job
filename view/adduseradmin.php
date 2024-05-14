
<!DOCTYPE html>
<html lang="en">
<head>
    <title>choufli-job &mdash; Website Template by Colorlib</title>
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
<body>
    <div class="container-scroller">
      <!-- partial:../../partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="user/deconnexionadmin.php"><img src="assets/images/logo.svg" alt="logo" /></a>
          <a class="navbar-brand brand-logo-mini" href="../../index.html"><img src="assets/images/logo-mini.svg" alt="logo" /></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          <div class="search-field d-none d-xl-block">
            <form class="d-flex align-items-center h-100" action="#">
              <div class="input-group">
                <div class="input-group-prepend bg-transparent">
                  <i class="input-group-text border-0 mdi mdi-magnify"></i>
                </div>
                <input type="text" class="form-control bg-transparent border-0" placeholder="Search products">
              </div>
            </form>
          </div>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item  dropdown d-none d-md-block">
              <a class="nav-link dropdown-toggle" id="reportDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Reports </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="reportDropdown">
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-file-pdf mr-2"></i>PDF </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-file-excel mr-2"></i>Excel </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-file-word mr-2"></i>doc </a>
              </div>
            </li>
            <li class="nav-item  dropdown d-none d-md-block">
              <a class="nav-link dropdown-toggle" id="projectDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Projects </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="projectDropdown">
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-eye-outline mr-2"></i>View Project </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-pencil-outline mr-2"></i>Edit Project </a>
              </div>
            </li>
            <li class="nav-item nav-language dropdown d-none d-md-block">
              <a class="nav-link dropdown-toggle" id="languageDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <div class="nav-language-icon">
                  <i class="flag-icon flag-icon-us" title="us" id="us"></i>
                </div>
                <div class="nav-language-text">
                  <p class="mb-1 text-black">English</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="languageDropdown">
                <a class="dropdown-item" href="#">
                  <div class="nav-language-icon mr-2">
                    <i class="flag-icon flag-icon-ae" title="ae" id="ae"></i>
                  </div>
                  <div class="nav-language-text">
                    <p class="mb-1 text-black">Arabic</p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">
                  <div class="nav-language-icon mr-2">
                    <i class="flag-icon flag-icon-gb" title="GB" id="gb"></i>
                  </div>
                  <div class="nav-language-text">
                    <p class="mb-1 text-black">English</p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <div class="nav-profile-img">
                  <img src="assets/images/faces/face28.png" alt="image">
                </div>
                <div class="nav-profile-text">
                  <p class="mb-1 text-black">Majd Ayedi</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown dropdown-menu-right p-0 border-0 ../font/-size-sm" aria-labelledby="profileDropdown" data-x-placement="bottom-end">
                <div class="p-3 text-center bg-primary">
                  <img class="img-avatar img-avatar48 img-avatar-thumb" src="assets/images/faces/face28.png" alt="">
                </div>
                <div class="p-2">
                  <h5 class="dropdown-header text-uppercase pl-2 text-dark">User Options</h5>
                  
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="#">
                  <a  id="projectDropdown" href="user/changepass.php"> Projects </a>
                    <span class="p-0">
                      <i class="mdi mdi-account-outline ml-1"></i>
                    </span>
                  
                  
                </div>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <i class="mdi mdi-email-outline"></i>
                <span class="count-symbol bg-success"></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="messageDropdown">
                <h6 class="p-3 mb-0 bg-primary text-white py-4">Messages</h6>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face4.jpg" alt="image" class="profile-pic">
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ellipsis mb-1 ../font/-weight-normal">Mark send you a message</h6>
                    <p class="text-gray mb-0"> 1 Minutes ago </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face2.jpg" alt="image" class="profile-pic">
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ellipsis mb-1 ../font/-weight-normal">Cregh send you a message</h6>
                    <p class="text-gray mb-0"> 15 Minutes ago </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face3.jpg" alt="image" class="profile-pic">
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ellipsis mb-1 ../font/-weight-normal">Profile picture updated</h6>
                    <p class="text-gray mb-0"> 18 Minutes ago </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="p-3 mb-0 text-center">4 new messages</h6>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
                <i class="mdi mdi-bell-outline"></i>
                <span class="count-symbol bg-danger"></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                <h6 class="p-3 mb-0 bg-primary text-white py-4">Notifications</h6>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-success">
                      <i class="mdi mdi-calendar"></i>
                    </div>
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ../font/-weight-normal mb-1">Event today</h6>
                    <p class="text-gray ellipsis mb-0"> Just a reminder that you have an event today </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-warning">
                      <i class="mdi mdi-settings"></i>
                    </div>
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ../font/-weight-normal mb-1">Settings</h6>
                    <p class="text-gray ellipsis mb-0"> Update dashboard </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-info">
                      <i class="mdi mdi-link-variant"></i>
                    </div>
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ../font/-weight-normal mb-1">Launch Admin</h6>
                    <p class="text-gray ellipsis mb-0"> New admin wow! </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="p-3 mb-0 text-center">See all notifications</h6>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:../../partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
              <a class="nav-link" href="admin.html">
                <span class="icon-bg"><i class="mdi mdi-cube menu-icon"></i></span>
                <span class="menu-title">Admin Session</span>
              </a>
            </li>
            <li class="nav-item sidebar-user-actions">
              <div class="user-details">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div class="d-flex align-items-center">
                      <div class="sidebar-profile-img">
                        <img src="assets/images/faces/face28.png" alt="image">
                      </div>
                      <div class="sidebar-profile-text">
                        <p class="mb-1">Majd Ayedi</p>
                      </div>
                    </div>
                  </div>
                  <div class="badge badge-danger">3</div>
                </div>
              </div>
            </li>
            <li class="nav-item sidebar-user-actions">
              <div class="sidebar-user-menu">
                <a href="#" class="nav-link"><i class="mdi mdi-settings menu-icon"></i>
                  <span class="menu-title">Settings</span>
                </a>
              </div>
            </li>
            <li class="nav-item sidebar-user-actions">
              <div class="sidebar-user-menu">
                <a href="#" class="nav-link"><i class="mdi mdi-speedometer menu-icon"></i>
                  <span class="menu-title">Take Tour</span></a>
              </div>
            </li>
            <li class="nav-item sidebar-user-actions">
              <div class="sidebar-user-menu">
                <a href="#" class="nav-link"><i class="mdi mdi-logout menu-icon"></i>
                  <span class="menu-title"href="user/deconnexionadmin.php">Log Out</span></a>
              </div>
            </li>
          </ul>
          <li class="d-lg-none"><a href="deconnexion.php">Log out</a></li>

          
        </nav>
        

          

        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
          <div class="d-sm-flex justify-content-between align-items-center transaparent-tab-border {">
                  <ul class="nav nav-tabs tab-transparent" role="tablist">
                  <li class="nav-item">
                      <a class="nav-link" id="home-tab" data-toggle="tab" href="#user" role="tab" aria-selected="true">user</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="home-tab" data-toggle="tab" href="#job" role="tab" aria-selected="true">Jobs</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link active" id="business-tab" data-toggle="tab" href="#business-1" role="tab" aria-selected="false">Services</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="performance-tab" data-toggle="tab" href="#" role="tab" aria-selected="false">Performance</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="conversion-tab" data-toggle="tab" href="#" role="tab" aria-selected="false">Conversion</a>
                    </li>
                  </ul>
                  <div class="d-md-block d-none">
                    <a href="#" class="text-light p-1"><i class="mdi mdi-view-dashboard"></i></a>
                    <a href="#" class="text-light p-1"><i class="mdi mdi-dots-vertical"></i></a>
                  </div>
                </div>

    <section class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5">
                    <br><br>
    <form id="multiStepForm" action="mailing.php" method ="POST" >
        <!-- Step 1 --> 
        <div class="form-step" id="step1">
            <h3>Step 1</h3>
            <h2 class="mb-4">Enter your coordinates</h2>
            <div class="row form-group">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="nom">Name</label>
                    <input type="text" id="nom" name="nom" class="form-control" placeholder="Name" required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="prenom">Family Name</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" placeholder="Family Name" required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="datenaiss">Date of Birth</label>
                    <input type="date" id="datenaiss" name="datenaiss" class="form-control" required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" >
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                </div>
            </div>
            <div class="row form-group mb-4">
                <div class="col-md-12 mb-3">
                    <label class="text-black" for="rpassword">Re-Type Password</label>
                    <input type="password" id="rpassword" name="rpassword" class="form-control" placeholder="Re-type Password" required>
                </div>
            </div>
            <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
            <p>Already have an account ? <a href="login.php">Login here</a></p>
    
        </div>
    
        <!-- Step 2 -->
        <div class="form-step" id="step2" style="display: none;">
        <h3>Step 2</h3>
        <h3 class="text-black mb-5 border-bottom pb-2">Profile</h3>
        <<div class="row form-group">
        <div class="col-md-12 mb-3 mb-md-0">
            <label class="text-black" for="logo">Logo</label>
            <input type="file" id="logo" name="logo" class="form-control">
        </div>
    </div>
    
        
    
        <div class="form-group">
            <label for="job-location">Address</label>
            <input type="text" class="form-control" id="address" name="address" placeholder="e.g. New York">
        </div>
    
        <div class="form-group">
            <label for="job-region">Region</label>
            <select class="selectpicker border rounded" id="job-region" name="region" data-style="btn-black" data-width="100%" data-live-search="true" title="Select a region">
                <option>Fel 5erej</option>
                <option>Ariana</option>
                <option>Béja</option>
                <option>Ben Arous</option>
                <option>Bizerte</option>
                <option>Gabès</option>
                <option>Gafsa</option>
                <option>Jendouba</option>
                <option>Kairouan</option>
                <option>Kasserine</option>
                <option>Kébili</option>
                <option>Le Kef</option>
                <option>Mahdia</option>
                <option>La Manouba</option>
                <option>Médenine</option>
                <option>Monastir</option>
                <option>Nabeul</option>
                <option>Sfax</option>
                <option>Sidi Bouzid</option>
                <option>Siliana</option>
                <option>Sousse</option>
                <option>Tataouine</option>
                <option>Tozeur</option>
                <option>Tunis</option>
                <option>Zaghouan</option>
            </select>
        </div>

        <input type="radio" id="option1" name="role" value="job seeker" onclick="showContent()">
        <label for="option1">Job seeker</label><br>
        <input type="radio" id="option2" name="role" value="company" onclick="showContent()">
        <label for="option2">Company</label><br><br>

        <div id="content1" class="hidden">
            <div class="form-group">
                <label for="domain">Domain</label>
                <select class="selectpicker border rounded" id="domain" name="domain[]" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Fields" multiple>
                <option>Software Development</option>
        <option>Web Development</option>
        <option>Mobile App Development</option>
        <option>Data Science</option>
        <option>Artificial Intelligence</option>
        <option>Machine Learning</option>
        <option>UI/UX Design</option>
        <option>Graphic Design</option>
        <option>Content Writing</option>
        <option>Digital Marketing</option>
        <option>Social Media Marketing</option>
        <option>Search Engine Optimization (SEO)</option>
        <option>Project Management</option>
        <option>Finance</option>
        <option>Accounting</option>
        <option>Human Resources</option>
        <option>Customer Service</option>
        <option>Sales</option>
        <option>Business Development</option>
        <option>Consulting</option>
        <option>Legal</option>
        <option>Education</option>
        <option>Healthcare</option>
        <option>Engineering</option>
        <option>Construction</option>
        <option>Architecture</option>
        <option>Real Estate</option>
        <option>Hospitality</option>
        <option>Travel</option>
        <option>Transportation</option>
        <option>Logistics</option>
        <option>Manufacturing</option>
        <option>Retail</option>
        <option>Food Services</option>
        <option>Entertainment</option>
        <option>Media</option>
        <option>Nonprofit</option>
    </select>
            </div>
        
            <div class="form-group">
                <label for="user-skills">Skills</label>
                <select class="selectpicker border rounded" id="user-skills" name="skills[]" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Skills" multiple>
                <option>Creativity</option>
        <option>Communication</option>
        <option>Problem Solving</option>
        <option>Time Management</option>
        <option>Leadership</option>
        <option>Teamwork</option>
        <option>Adaptability</option>
        <option>Organization</option>
        <option>Programming</option>
        <option>Graphic Design</option>
        <option>Writing</option>
        <option>Digital Marketing</option>
        <option>E-commerce</option>
        <option>Translation</option>
        <option>Data Analysis</option>
        <option>Web Design</option>
        <option>System Administration</option>
        <option>Video Animation</option>
        <option>Photography</option>
        <option>SEO/SEM</option>
        <option>Finance</option>
        <option>Public Relations</option>
        <option>Customer Service</option>
    </select>
            </div>
        
            <div class="form-group">
                <label for="job-type">Job Type</label>
                <select class="selectpicker border rounded" id="job-type" name="job-type" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Job Type">
                <option>Part Time</option>
                  <option>Full Time</option>
                  <option>Freelance</option>
                  <option>Internship</option>
                </select>
            </div>
        
            <div class="form-group">
                <label for="job-experience">Work Experience</label>
                <select class="selectpicker border rounded" id="job-experience" name="experience" data-style="btn-black" data-width="100%" data-live-search="true" title="Select Experience Level">
                <option>no experience</option>
                  <option>less than one year</option>
                  <option>between 1 and 3 years </option>
                  <option>between 3 and 5 years </option>
                  <option>between 5 and 15 years </option>
                  <option>more than 15 years </option>

                </select>

            </div>
        
            <div class="form-group">
                <label for="about-you">About You</label>
                <textarea class="form-control" id="about-you" name="about" placeholder="Write about yourself..."></textarea>
            </div>
        </div>
        
        <div id="content2" class="hidden">
            <h3 class="text-black my-5 border-bottom pb-2">Company Details</h3>
            <div class="form-group">
                <label for="company-name">Company Name</label>
                <input type="text" class="form-control" id="company-name" name="company-name" placeholder="Company Name">
            </div>
        
            <div class="form-group">
                <label for="company-tagline">Tagline (Optional)</label>
                <input type="text" class="form-control" id="company-tagline" name="company-tagline" placeholder="Company Tagline">
            </div>
        
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" placeholder="Write about your company..."></textarea>
            </div>
        
            <div class="form-group">
                <label for="company-website">Website (Optional)</label>
                <input type="text" class="form-control" id="company-website" name="website" placeholder="https://companywebsite.com">
            </div>
        
            <div class="form-group">
                <label for="company-website-fb">Facebook Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-fb" name="facebook" placeholder="Facebook Username">
            </div>
        
            <div class="form-group">
                <label for="company-website-tw">Twitter Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-tw" name="twitter" placeholder="Twitter Username">
            </div>
        
            <div class="form-group">
                <label for="company-website-ln">LinkedIn Username (Optional)</label>
                <input type="text" class="form-control" id="company-website-ln" name="linkedin" placeholder="LinkedIn Username">
            </div>
        
            <div class="form-group">
                <label for="company-logo" class="d-block">Upload Logo</label> <br>
                <label class="btn btn-primary btn-md btn-file">
                    Browse File<input type="file" name="logo" hidden>
                </label>
            </div>
        </div>
        
        <div class="form-group">
            <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
            <button type="submit" class="btn btn-primary" onclick="verification()">Submit</button>
        </div>
        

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
            Copyright &copy;<script>document.write(new Date().getFullYear());</script>
            All rights reserved | This template is made with <i class="icon-heart text-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        </small></p>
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
    function showContent() {
        var option1 = document.getElementById('option1');
        var option2 = document.getElementById('option2');
        var content1 = document.getElementById('content1');
        var content2 = document.getElementById('content2');
        
        if (option1.checked) {
            content1.style.display = 'block';
            content2.style.display = 'none';
        } else if (option2.checked) {
            content1.style.display = 'none';
            content2.style.display = 'block';
        }
    }
</script>

<script>

    let currentStep = 0;
    const steps = document.querySelectorAll('.form-step');
// Define the verification function
// Define the verification function
// Define the verification function
function verif() {
// Get the form fields
var name = document.querySelector('#nom');
var surname = document.querySelector('#prenom');

var email = document.querySelector('#email');
var password = document.querySelector('#password');
var rePassword = document.querySelector('#rpassword');
var dateNaiss = document.querySelector('#datenaiss');

// Initialize a valid flag
var isValid = true;

// Clear any previous error messages
clearErrorMessages();

// Validate that name field is filled
// Regular expression to match only letters (uppercase and lowercase)
const lettersOnlyRegex = /^[A-Za-z]+$/;

if (!lettersOnlyRegex.test(name.value) || name.value === '') {
    showError(name, 'Name must not be empty and contain only letters.');
    isValid = false;
}
if (!lettersOnlyRegex.test(surname.value) || surname.value === '') {
    showError(surname, 'Family Name must not be empty and contain only letters.');
    isValid = false;
}




var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if (!emailPattern.test(email.value)) {
    showError(email, 'Please enter a valid email address.');
    isValid = false;
}

// Validate that passwords match and are filled
if (password.value === '') {
    showError(password, 'Password is required.');
    isValid = false;
}
if (rePassword.value === '') {
    showError(rePassword, 'Re-enter password.');
    isValid = false;
} else if (password.value !== rePassword.value) {
    showError(rePassword, 'Passwords do not match.');
    isValid = false;
}

// Validate age
if (dateNaiss && dateNaiss.value) {
    var dateNaissObj = new Date(dateNaiss.value);
    var today = new Date();
    var age = today.getFullYear() - dateNaissObj.getFullYear();
    var monthDifference = today.getMonth() - dateNaissObj.getMonth();
    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < dateNaissObj.getDate())) {
        age--;
    }
    if (age < 15) {
        showError(dateNaiss, 'You must be 15 years old or older to proceed.');
        isValid = false;
    }
}

// Return the validation status
return isValid;
}

// Function to clear any previous error messages
function clearErrorMessages() {
// Select all error message containers and remove them
document.querySelectorAll('.error-message').forEach(function(errorElement) {
    errorElement.remove();
});
}

// Function to show an error message under an input field
function showError(inputField, message) {
// Create an error message element
var errorElement = document.createElement('span');
errorElement.classList.add('error-message');
errorElement.style.color = 'red';
errorElement.textContent = message;

// Insert the error element after the input field
inputField.parentNode.insertBefore(errorElement, inputField.nextSibling);
}

// Add an event listener to the "Next" button



    function showStep(step) {
        steps.forEach((stepDiv, index) => {
            stepDiv.style.display = index === step ? 'block' : 'none';
        });
    }

    function nextStep() {
        content1.style.display = 'none';
        content2.style.display = 'none';
// Validate the current step
if (verif()) {
    // If validation passes, increment the current step
    currentStep++;
    
    // Check if the next step is within bounds
    if (currentStep < steps.length) {
        // Show the next step
        showStep(currentStep);
    }
}
}

// Add an event listener to the "Next" button
document.querySelector('button[onclick="nextStep()"]').addEventListener('click', function(event) {
// Prevent default form submission
event.preventDefault();

// Call the nextStep function
nextStep();
});


    function prevStep() {
        currentStep--;
        if (currentStep >= 0) {
            showStep(currentStep);
        }
    }

    // Initialize form to display the first step
    showStep(currentStep);
</script>
<script>
   function verification() {
    var content1 = document.getElementById('content1');
    var content2 = document.getElementById('content2');
    
    if (content1.style.display === 'none') {
        var companyName = document.getElementById('company-name').value;
        var description = document.getElementById('description').value;

        if (companyName.trim() === '') {
            showError(document.getElementById('company-name'), 'Company name is required.');
            return false;
        }

        if (description.trim() === '') {
            showError(document.getElementById('description'), 'Description is required.');
            return false;
        }
    } else if (content2.style.display === 'none') {
        var profession = document.getElementById('profession').value;
        var address = document.getElementById('address').value;
        var region = document.getElementById('job-region').value;
        var domain = document.getElementById('domain').value;
        var skills = document.getElementById('user-skills').value;
        var jobType = document.getElementById('job-type').value;
        var experience = document.getElementById('job-experience').value;
        var aboutYou = document.getElementById('about-you').value;

        if (profession.trim() === '' || address.trim() === '' || region.trim() === '' || domain === null || skills === null || jobType.trim() === '' || experience.trim() === '' || aboutYou.trim() === '') {
            showError(document.getElementById('profession'), 'All fields are required.');
            return false;
        }
    }
    else{
        return false;
    }

    return true; // Form is valid, allow submission
}

</script>
</body>

</html>


</html>
