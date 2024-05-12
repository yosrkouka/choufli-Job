<?php
require_once '../model/sponsor.php';
require_once '../model/contrat.php';
require_once '../controller/sponsorController.php';
require_once '../controller/contratController.php';
require_once '../config.php';

require_once '../controller/jobController.php';
require_once '../controller/appController.php';
 $jobController = new JobController();
 $jobs = $jobController->listJobs();
 $jobController1 = new JobController();

// Get the job count per domain
$jobsPerDomain = $jobController1->getJobsPerDomain();

// Convert the associative array to JSON format for use in JavaScript
$jobsPerDomainJSON = json_encode($jobsPerDomain);
$appController = new AppController();

// Retrieve the count of applications per domain
$applicationsPerDomain = $appController->getApplicationsPerDomain();



$sponsorController = new sponsorController();
$sponsors = $sponsorController->listsponsor();

$contratController = new contratController();
$contrats = $contratController->listContrats();

 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Connect Plus</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="assets/images/favicon.png" />
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="index.html"><img src="assets/images/logo.svg" alt="logo" /></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="assets/images/logo-mini.svg" alt="logo" /></a>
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
                  <p class="mb-1 text-black">Ayoub Bouachir</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown dropdown-menu-right p-0 border-0 font-size-sm" aria-labelledby="profileDropdown" data-x-placement="bottom-end">
                <div class="p-3 text-center bg-primary">
                  <img class="img-avatar img-avatar48 img-avatar-thumb" src="assets/images/faces/face28.png" alt="">
                </div>
                <div class="p-2">
                  <h5 class="dropdown-header text-uppercase pl-2 text-dark">User Options</h5>
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="#">
                    <span>Inbox</span>
                    <span class="p-0">
                      <span class="badge badge-primary">3</span>
                      <i class="mdi mdi-email-open-outline ml-1"></i>
                    </span>
                  </a>
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="#">
                    <span>Profile</span>
                    <span class="p-0">
                      <span class="badge badge-success">1</span>
                      <i class="mdi mdi-account-outline ml-1"></i>
                    </span>
                  </a>
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="javascript:void(0)">
                    <span>Settings</span>
                    <i class="mdi mdi-settings"></i>
                  </a>
                  <div role="separator" class="dropdown-divider"></div>
                  <h5 class="dropdown-header text-uppercase  pl-2 text-dark mt-2">Actions</h5>
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="#">
                    <span>Lock Account</span>
                    <i class="mdi mdi-lock ml-1"></i>
                  </a>
                  <a class="dropdown-item py-1 d-flex align-items-center justify-content-between" href="#">
                    <span>Log Out</span>
                    <i class="mdi mdi-logout ml-1"></i>
                  </a>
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
                    <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Mark send you a message</h6>
                    <p class="text-gray mb-0"> 1 Minutes ago </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face2.jpg" alt="image" class="profile-pic">
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Cregh send you a message</h6>
                    <p class="text-gray mb-0"> 15 Minutes ago </p>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="assets/images/faces/face3.jpg" alt="image" class="profile-pic">
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Profile picture updated</h6>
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
                    <h6 class="preview-subject font-weight-normal mb-1">Event today</h6>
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
                    <h6 class="preview-subject font-weight-normal mb-1">Settings</h6>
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
                    <h6 class="preview-subject font-weight-normal mb-1">Launch Admin</h6>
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
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
              <a class="nav-link" href="index.html">
                <span class="icon-bg"><i class="mdi mdi-cube menu-icon"></i></span>
                <span class="menu-title">Dashboard</span>
              </a>
            </li>
            <!--
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <span class="icon-bg"><i class="mdi mdi-crosshairs-gps menu-icon"></i></span>
                <span class="menu-title">UI Elements</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="pages/ui-features/buttons.html">Buttons</a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/ui-features/dropdowns.html">Dropdowns</a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/ui-features/typography.html">Typography</a></li>
                </ul>
              </div>
            </li>
            -->
            <!--
            <li class="nav-item">
              <a class="nav-link" href="pages/icons/mdi.html">
                <span class="icon-bg"><i class="mdi mdi-contacts menu-icon"></i></span>
                <span class="menu-title">Icons</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/forms/basic_elements.html">
                <span class="icon-bg"><i class="mdi mdi-format-list-bulleted menu-icon"></i></span>
                <span class="menu-title">Forms</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/charts/chartjs.html">
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Charts</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/tables/basic-table.html">
                <span class="icon-bg"><i class="mdi mdi-table-large menu-icon"></i></span>
                <span class="menu-title">Tables</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <span class="icon-bg"><i class="mdi mdi-lock menu-icon"></i></span>
                <span class="menu-title">User Pages</span>
                <i class="menu-arrow"></i>
              </a>
            -->
              <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="pages/samples/blank-page.html"> Blank Page </a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/samples/login.html"> Login </a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/samples/register.html"> Register </a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/samples/error-404.html"> 404 </a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/samples/error-500.html"> 500 </a></li>
                </ul>
              </div>
              <!--
            </li>
            <li class="nav-item documentation-link">
              <a class="nav-link" href="http://www.bootstrapdash.com/demo/connect-plus-free/jquery/documentation/documentation.html" target="_blank">
                <span class="icon-bg">
                  <i class="mdi mdi-file-document-box menu-icon"></i>
                </span>
                <span class="menu-title">Documentation</span>
              </a>
            </li>
             -->
            <li class="nav-item sidebar-user-actions">
              <div class="user-details">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div class="d-flex align-items-center">
                      <div class="sidebar-profile-img">
                        <img src="assets/images/faces/face28.png" alt="image">
                      </div>
                      <div class="sidebar-profile-text">
                        <p class="mb-1">Ayoub Bouashit</p>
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
                  <span class="menu-title">Log Out</span></a>
              </div>
            </li>
          </ul>
        </nav>
        <!-- partial -->

        <div class="main-panel">
          <div class="content-wrapper">
          <div class="d-sm-flex justify-content-between align-items-center transaparent-tab-border {">
                  <ul class="nav nav-tabs tab-transparent" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="home-tab" data-toggle="tab" href="#job" role="tab" aria-selected="true">Jobs</a>
                    </li>
                    <li class="nav-item">

                      <a class="nav-link active" id="business-tab"  href="adminrec.php" aria-selected="false">Services</a>

                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="performance-tab" data-toggle="tab" href="#" role="tab" aria-selected="true">Performance</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="conversion-tab" data-toggle="tab" href="#" role="tab" aria-selected="true">Conversion</a>
                    </li>
                  </ul>
                  <div class="d-md-block d-none">
                    <a href="#" class="text-light p-1"><i class="mdi mdi-view-dashboard"></i></a>
                    <a href="#" class="text-light p-1"><i class="mdi mdi-dots-vertical"></i></a>
                  </div>
                </div>
                <br><br>
            <h1>Welcome to Dashboard</h1>

            <div class="tab-content tab-transparent-content">
              
                  <div class="tab-pane fade show active" id="job" role="tabpanel" aria-labelledby="job-tab">
                    <div class="row">
                   
                      <div class="card">
                  <div class="card-body" >
                 
                    <h4  class="card-title">Job listing</h4>
            <table class="table table-hover ">
              <thead>

        
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableaux Sponsor et Contrat</title>
    <!-- Ajoutez vos liens vers les fichiers CSS ici -->
    <link rel="stylesheet" href="chemin/vers/votre/style.css">
</head>
<body>
<div class="row">
<div class="card">
    <div class="card-body">
        <h1 id="sponsor" class="card-title">Sponsor listing</h1>

        <!-- Sélecteur déroulant pour le tri -->
        <div class="mb-3">
            <label for="sortSelect" class="form-label">Trier par :</label>
            <select id="sortSelect" class="form-select">
                <option value="nom">Nom</option>
                <option value="id">ID</option>
            </select>
        </div>

        <!-- Champ de recherche séquentielle -->
        <div class="mb-3">
            <label for="searchInput" class="form-label">Recherche :</label>
            <input type="text" id="searchInput" class="form-control" placeholder="Entrez le terme de recherche">
        </div>
        
        <table id="sponsorTable" class="table table-hover">
            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Image</th>
                    <th>delete</th>
                    <th>update</th>
                    <th>contrats</th>
                </tr>

              </thead>
                  <tbody>
                      <?php
                      // Assuming $jobs is an array of Job objects retrieved from your controller
                      foreach ($jobs as $job) {
                          // Determine the status badge based on job status
                          $statusBadge = '';
                          $jobtype='';
                          $decision ='';
                          $url='';
                          switch ($job->getStatus()) {
                              case 'pending':
                                  $statusBadge = '<label class="badge badge-warning">Pending..</label>';
                                  $decision='<button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button>
                                  <button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Accept</button>';
                               
                                  break;
                              case 'accepted':
                                  $statusBadge = '<label class="badge badge-success">Accepted</label>';
                                  $decision='<button type="button" class="btn btn-inverse-info btn-rounded btn-icon">Edit</button>';
                            
                                  break;
                              case 'rejected':
                                  $statusBadge = '<label class="badge badge-danger">Rejected</label>';
                                  $decision='<a href="#"><button type="button" class="btn btn-inverse-info btn-rounded btn-icon" >Edit</button></a>';
                                  break;
                              default:
                                  $statusBadge = '';
                                  $decision='';
                                  break;
                          }
                          switch($job->getType()) {
                            case 'Part Time':
                              $jobtype = '<span class="text-danger">Part Time</span>';
                              break;
                            case 'Full Time':
                              $jobtype = '<span class="text-success">Full Time</span>';
                              break;
                            default:
                              $jobtype = '';
                              break;
                          }
                          
                        
                          ?>
         
                          <tr> 
                          <td><?php echo $statusBadge; ?></td>
                              <td><?php echo $job->getPublish();?></td>
                              <td><?php echo $job->getEmail(); ?></td>
                              <td><?php echo $job->getTitle(); ?></td>
                              <td><?php echo $job->getSalary(); ?></td>
                              <td><?php echo $job->getLocation(); ?></td>
                              <td><?php echo $job->getDomaine(); ?></td>
                              <td><?php echo $jobtype; ?></td>
                              <td><?php echo $job->getDeadline();?></td>
                              <td><?php echo $job->getDescription(); ?></td>
                              <?php  if($job->getStatus()=="accepted"):?>
                              <td> <a href="job-app\deleteJob.php?id=<?php echo $job->getIdJob()?>"><button type="button" class="btn btn-inverse-info btn-rounded btn-icon" >Delete</button></a></td> 
                              <td> <a href="job-app\listApplicationsBO.php?id=<?php echo $job->getIdJob()?>"><button type="button" class="btn btn-inverse-warning btn-rounded btn-icon" >Apps</button></a></td> 
                              <?php endif;?>
                              <?php  if($job->getStatus()=="rejected"):?>
                              <td> <a href="job-app\deleteJob.php?id=<?php echo $job->getIdJob()?>"><button type="button" class="btn btn-inverse-info btn-rounded btn-icon" >Delete</button></a></td> 
                              <?php endif;?>
                              <?php  if($job->getStatus()=="pending"):?>
                              <td> <a href="job-app\updateJob.php?id=<?php echo $job->getIdJob()?>&value=accepted"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Accept</button></a></td>
                              <td><a href="job-app\updateJob.php?id=<?php echo $job->getIdJob()?>&value=rejected"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button></a> </td>
                              <?php endif;?>
                          </tr>
                          <?php } ?>
                  </tbody>
            </table>

            </thead>
            <tbody>
                <?php foreach ($sponsors as $sponsor) { ?>
                    <tr>
                        <td><?php echo $sponsor->getid(); ?></td>
                        <td><?php echo $sponsor->getnom(); ?></td>
                        <td><?php echo $sponsor->getdescrp(); ?></td>
                        <td><?php echo $sponsor->gettype(); ?></td>
                        <td><img src="/projet/view/images/<?php echo $sponsor->getimg(); ?>" alt="<?php echo $sponsor->getnom(); ?>" style="max-width: 100px;"></td>
                        <td><a href="deleteSponsor.php?id=<?php echo $sponsor->getid()?>"><button class="btn btn-inverse-danger btn-rounded btn-icon">delete</button></a></td>
                        <td><a href="updatesp.php?id=<?php echo $sponsor->getid();?>"><button class="btn btn-inverse-warning btn-rounded btn-icon">update</button></a></td>
                        <td><button class="btn btn-inverse-info btn-rounded btn-icon showContrats" data-id="<?php echo $sponsor->getid(); ?>">Contrats</button></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<form method="POST" action="generate_pdf.php">
                     <input type="hidden" name="type" value="pdf">
                       <button type="submit" class="btn btn-success m-2">Generate PDF</button>
                  </form>

                  <<?php foreach ($sponsors as $sponsor): ?>
    <?php $hasContrats = false; ?>
    <?php foreach ($contrats as $contrat): ?>
        <?php if ($contrat->getid_sponsor() == $sponsor->getid()): ?>
            <?php $hasContrats = true; ?>
            <?php break; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if ($hasContrats): ?>
        <div class="card contratsTable" id="contratsTable-<?php echo $sponsor->getid(); ?>" style="display: none;">
            <div class="card-body">
                <h1 id="contrat" class="card-title">Contrat listing</h1>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID Contrat</th>
                                <th>Montant</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Description</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contrats as $contrat): ?>
                                <?php if ($contrat->getid_sponsor() == $sponsor->getid()): ?>
                                    <tr>
                                        <td><?= $contrat->getid_contrat(); ?></td>
                                        <td><?= $contrat->getmontant(); ?></td>
                                        <td><?= $contrat->getdate_debut(); ?></td>
                                        <td><?= $contrat->getdate_fin(); ?></td>
                                        <td><?= $contrat->getdesc_contrat(); ?></td>
                                        <td>
                                            <a href="deleteContrat.php?id=<?= $contrat->getid_contrat()?>">
                                                <button class="btn btn-danger btn-sm">Delete</button>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
               


            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>



          </div><br>
          <div class="row">
          <div class="col-lg-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Applications Per Domain</h4>
                    <canvas id="doughnutChart" style="height:250px"></canvas>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Jobs Per Domain</h4>
                    <canvas id="barChart" style="height:230px"></canvas>
                  </div>
                </div>
              </div></div>
          </div>
          <!--end tab job-->
          <div class="tab-pane fade active" id="business" role="tabpanel" aria-labelledby="job-tab">
             <div class="row">
                <div class="card">
                  <div class="card-body" >
                 
                    <h4  class="card-title">App listings</h4>

                  </div>
                </div>
             </div>
          </div>
          <!--end tab business-->
          <div class="tab-pane fade active" id="hajaokhra" role="tabpanel" aria-labelledby="job-tab">
             <div class="row">
                <div class="card">
                  <div class="card-body" >
                 
                    <h4  class="card-title">App listings</h4>

                  </div>
                </div>
             </div>
          </div>
        
             


                  <!-- end tab -->
            </div>
          </div>

          



            </table>
        </div>
    </div>
</div>
<!-- Ajoutez vos liens vers les fichiers JavaScript ici -->
<script>
    document.getElementById('sortSelect').addEventListener('change', function() {
        var sortBy = this.value;
        var rows = document.querySelectorAll('#sponsorTable tbody tr');
        rows.forEach(function(row) {
            var idValue = parseInt(row.querySelector('td:nth-child(1)').textContent);
            var nameValue = row.querySelector('td:nth-child(2)').textContent;
            row.setAttribute('data-id', idValue);
            row.setAttribute('data-name', nameValue);
        });
        rows = Array.from(rows);
        rows.sort(function(a, b) {
            if (sortBy === 'id') {
                return parseInt(a.getAttribute('data-id')) - parseInt(b.getAttribute('data-id'));
            } else {
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            }
        });
        var tbody = document.querySelector('#sponsorTable tbody');
        rows.forEach(function(row) {
            tbody.appendChild(row);
        });
    });

    document.getElementById('searchInput').addEventListener('input', function() {
        var searchTerm = this.value.trim().toLowerCase();
        var rows = document.querySelectorAll('#sponsorTable tbody tr');
        rows.forEach(function(row) {
            var shouldShow = false;
            row.querySelectorAll('td').forEach(function(cell) {
                if (cell.textContent.toLowerCase().indexOf(searchTerm) !== -1) {
                    shouldShow = true;
                }
            });
            if (shouldShow) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    var showContratsButtons = document.querySelectorAll('.showContrats');
    showContratsButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var sponsorId = this.getAttribute('data-id');
            var contratsTable = document.getElementById('contratsTable-' + sponsorId);
            if (contratsTable.style.display === 'none') {
                contratsTable.style.display = 'block';
            } else {
                contratsTable.style.display = 'none';
            }
        });
    });
</script>
</body>

        

                        </div>
<!-- Ajoutez vos liens vers les fichiers JavaScript ici -->
<script>
    var showContratsButtons = document.querySelectorAll('.showContrats');
    showContratsButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var sponsorId = this.getAttribute('data-id');
            var contratsTable = document.getElementById('contratsTable-' + sponsorId);
            if (contratsTable.style.display === 'none') {
                contratsTable.style.display = 'block';
            } else {
                contratsTable.style.display = 'none';
            }
        });
    });
</script>
</body>
</html>





<!-- Ajoutez vos liens vers les fichiers JavaScript ici -->
<script>
    document.getElementById('sortSelect').addEventListener('change', function() {
        var sortBy = this.value;
        var rows = Array.from(document.querySelectorAll('#sponsorTable tbody tr'));
        rows.sort(function(a, b) {
            var aValue, bValue;
            if (sortBy === 'id') {
                aValue = parseInt(a.querySelector('td:nth-child(1)').textContent);
                bValue = parseInt(b.querySelector('td:nth-child(1)').textContent);
            } else {
                aValue = a.querySelector('td:nth-child(2)').textContent;
                bValue = b.querySelector('td:nth-child(2)').textContent;
            }
            return aValue.localeCompare(bValue);
        });
        var tbody = document.querySelector('#sponsorTable tbody');
        rows.forEach(function(row) {
            tbody.appendChild(row);
        });
    });

    var showContratsButtons = document.querySelectorAll('.showContrats');
    showContratsButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var sponsorId = this.getAttribute('data-id');
            var contratsTable = document.getElementById('contratsTable-' + sponsorId);
            if (contratsTable.style.display === 'none') {
                contratsTable.style.display = 'block';
            } else {
                contratsTable.style.display = 'none';
            }
        });
    });
</script>


</body>
</html>

</div>

          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="footer-inner-wraper">
              <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © bootstrapdash.com 2020</span>
                <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard templates</a> from Bootstrapdash.com</span>
              </div>
            </div>
          </footer>
          <!-- partial -->
        </div>
       
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <!-- End custom js for this page -->
     
    <script src="assets/vendors/chart.js/Chart.min.js"></script>
    <!-- End plugin js for this page -->
   <script >

$(function() {
  /* ChartJS
   * -------
   * Data and config for chartjs
   */
  var jobsPerDomainData = <?php echo $jobsPerDomainJSON; ?>;

  // Extract domain names and job counts from the data
  var jobDomains = Object.keys(jobsPerDomainData);
  var jobCounts = Object.values(jobsPerDomainData);
  var applicationsPerDomainData = <?php echo json_encode($applicationsPerDomain); ?>;

// Extract domain names and application counts from the data
var appDomains = Object.keys(applicationsPerDomainData);
var applicationCounts = Object.values(applicationsPerDomainData);
  'use strict';
  var data = {
    labels:jobDomains,
    datasets: [{
      label:' Number of Applications',
      data: jobCounts,
      backgroundColor: [
        'rgba(255, 99, 132, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(255, 206, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(255, 159, 64, 0.2)'
      ],
      borderColor: [
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
      ],
      borderWidth: 1,
      fill: false
    }]
  };
  var multiLineData = {
    labels: ["Red", "Blue", "Yellow", "Green", "Connect Plus", "Orange"],
    datasets: [{
        label: 'Dataset 1',
        data: [12, 19, 3, 5, 2, 3],
        borderColor: [
          '#587ce4'
        ],
        borderWidth: 2,
        fill: false
      },
      {
        label: 'Dataset 2',
        data: [5, 23, 7, 12, 42, 23],
        borderColor: [
          '#ede190'
        ],
        borderWidth: 2,
        fill: false
      },
      {
        label: 'Dataset 3',
        data: [15, 10, 21, 32, 12, 33],
        borderColor: [
          '#f44252'
        ],
        borderWidth: 2,
        fill: false
      }
    ]
  };
  var options = {
    scales: {
      yAxes: [{
        ticks: {
          beginAtZero: true
        }
      }]
    },
    legend: {
      display: false
    },
    elements: {
      point: {
        radius: 0
      }
    }

  };
  var doughnutPieData = {
    datasets: [{
      data: applicationCounts,
      backgroundColor: [
        'rgba(255, 99, 132, 0.5)',
        'rgba(54, 162, 235, 0.5)',
        'rgba(255, 206, 86, 0.5)',
        'rgba(75, 192, 192, 0.5)',
        'rgba(153, 102, 255, 0.5)',
        'rgba(255, 159, 64, 0.5)'
      ],
      borderColor: [
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
      ],
    }],

    // These labels appear in the legend and in the tooltips when hovering different arcs
    labels:appDomains
    
  };
  var doughnutPieOptions = {
    responsive: true,
    animation: {
      animateScale: true,
      animateRotate: true
    }
  };
  

 
  // Get context with jQuery - using jQuery's .get() method.
  if ($("#barChart").length) {
    var barChartCanvas = $("#barChart").get(0).getContext("2d");
    // This will get the first returned node in the jQuery collection.
    var barChart = new Chart(barChartCanvas, {
      type: 'bar',
      data: data,
      options: options
    });
  }



  if ($("#doughnutChart").length) {
    var doughnutChartCanvas = $("#doughnutChart").get(0).getContext("2d");
    var doughnutChart = new Chart(doughnutChartCanvas, {
      type: 'doughnut',
      data: doughnutPieData,
      options: doughnutPieOptions
    });
  }


});
   </script>
    <!-- Custom js for this page -->
  
    <!-- End custom js for this page -->
  </body>
</html>
