
<?php
require_once '../model/Job.php';
require_once '../config.php';
require_once '../controller/jobController.php';
require_once '../controller/ReclamationController.php';
require_once '../controller/ReturnController.php'; // Include the ReturnController file
require_once "C:\\xampp\\htdocs\\atelier5\\groupeUn\\view\\sms.php";


$jobController = new JobController();
$jobs = $jobController->listJobs();
$ComplaintController = new ComplaintController();
$Complaints = $ComplaintController->listComplaints();

// Using the ReturnsController to fetch returns data
$ReturnsController = new ReturnsController(); // Update class name to match the file name and convention
$Returns = $ReturnsController->listReturns(); // Update variable name to match the convention

// Rest of your code...



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
  // Create a new Returns object with form data
  $return = new Returns(
      '', // Assuming idRep is auto-generated
      $_POST['userIdR'], // Corrected field name
      $_POST['statusR'], // Corrected field name
      $_POST['descriptionR'], // Corrected field name
      $_POST['dateR'], // Corrected field name
      $_POST['rep'], // Corrected field name
      '' // Assuming idRec is not required for adding a new entry
  );

  // Call the addReturns method to add the return
  $ReturnsController->addReturns($return); // Corrected variable name
  if(!empty($_POST['rep'])){

    $phone = '+21658036944';
    $message = $_POST['rep'];
    $attempt = sendSMS($message, $phone);
    dump($attempt);
    alert('soumis');
  }else{alert('moush soumis');}
}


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
      <!-- partial:../../partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="../../index.html"><img src="assets/images/logo.svg" alt="logo" /></a>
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
                  <p class="mb-1 text-black">imen cherif</p>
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
                        <p class="mb-1">imen cherif</p>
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
                      <a class="nav-link" id="home-tab" data-toggle="tab" href="#job" role="tab" aria-selected="true">Jobs</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link active" id="business-tab" data-toggle="tab" href="#adminrec.php" role="tab" aria-selected="false">Services</a>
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
                <br><br>
            <h1>Welcome to Dashboard</h1>
<!-- Error message element -->
<div id="rep-error" class="error-message" style="color: red; display: none;"></div>

<div id="google_translate_element"></div>

            <div class="card">
    <div class="card-body">
        <h4 id="complaints" class="card-title">complaints list</h4>
        <div class="mb-3">
            <label for="searchInput" class="form-label">Recherche :</label>
            <input type="text" id="searchInput" class="form-control" placeholder="Entrez le terme de recherche">
        </div>
        <div id="rep-error" class="error-message" style="color: red; display: none;"></div> <!-- Error message element -->

        <button id="sort-user-id" class="btn btn-primary">Trier par ID utilisateur</button>
        <table id="complaints-table" class="table table-hover">
                <thead>
                    <tr>
                        <th>Complaint id</th>
                        <th>user id</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($Complaints as $complaint) { ?>
                        <tr data-toggle="collapse" data-target="#complaint-details-<?php echo $complaint->getidRec(); ?>" aria-expanded="false" aria-controls="complaint-details-<?php echo $complaint->getidRec(); ?>">
                            <td><?php echo $complaint->getidRec(); ?></td>
                            <td><?php echo $complaint->getUserid(); ?></td>
                            <td><?php echo $complaint->getSubject(); ?></td>
                            <td><?php echo $complaint->getDescription(); ?></td>
                            <td><?php echo $complaint->getStatus(); ?></td>
                            <td><?php echo $complaint->getDate(); ?></td>
                            <td>
                                <a href="reclamation/deleterec.php?id=<?php echo $complaint->getidRec()?>"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Delete</button></a>
                               
                               <td> <form action="reclamation/submitReturn.php?idRec=<?php echo $complaint->getidRec()?>" method="post" onsubmit="return validateForm();">
    <input type="text" id="rep" name="rep">
    <button type="submit" class="btn btn-inverse-primary btn-rounded btn-icon">Submit</button>
</form></td>
                  
                        <tr>
                          
                            <td colspan="7" class="collapse" id="complaint-details-<?php echo $complaint->getidRec(); ?>">
                                <!-- Returns associated with the complaint -->
                                <h5>Returns for Complaint <?php echo $complaint->getidRec(); ?></h5>
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Return ID</th>
                                            <th>User ID</th>
                                            <th>Status</th>
                                            <th>Description</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Assuming $returns is an array of return objects retrieved from your controller
                                        foreach ($Returns as $return) {
                                            if ($return->getidRec() == $complaint->getidRec()) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $return->getIdRep(); ?></td>
                                                    <td><?php echo $return->getUserId(); ?></td>
                                                    <td><?php echo $return->getStatusR(); ?></td>
                                                    <td><?php echo $return->getDescriptionR(); ?></td>
                                                    <td><?php echo $return->getDateR(); ?></td>
                                                    <td>
                                                        <a href="reclamation/deleterep.php?id=<?php echo $return->getIdRep()?>"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Delete</button></a>
                                                        <a href="reclamation/updaterep.php?id=<?php echo $return->getIdRep()?>"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Update</button></a>
                                                    </td>
                                                </tr>
                                            <?php }
                                        } ?>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
    </div>
</div>

<script>
    document.getElementById('sort-user-id').addEventListener('click', function() {
        // Récupérer la table
        var table = document.getElementById('complaints-table');

        // Récupérer les lignes de la table sauf la première (l'en-tête)
        var rows = table.getElementsByTagName('tr');
        var rowData = [];

        // Boucle pour obtenir les données de chaque ligne
        for (var i = 1; i < rows.length; i++) {
            var cells = rows[i].getElementsByTagName('td');
            var rowDataItem = [];
            // Boucle pour obtenir les données de chaque cellule dans la ligne
            for (var j = 0; j < cells.length; j++) {
                rowDataItem.push(cells[j].innerText);
            }
            rowData.push(rowDataItem);
        }

        // Trier les données par la colonne 1 (Identifiant de l'utilisateur)
        rowData.sort(function(a, b) {
            return a[1] - b[1];
        });

        // Réinsérer les données triées dans le tableau
        for (var i = 0; i < rowData.length; i++) {
            for (var j = 0; j < rowData[i].length; j++) {
                rows[i + 1].getElementsByTagName('td')[j].innerText = rowData[i][j];
            }
        }
    });
</script>
<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        var searchTerm = this.value.trim().toLowerCase();
        var rows = document.querySelectorAll('#complaints-table tbody tr');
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
</script>
<script>
    document.getElementById('searchInput1').addEventListener('input', function() {
        var searchTerm = this.value.trim().toLowerCase();
        var rows = document.querySelectorAll('#returns tbody tr');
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
</script>
<?php  
require_once '../config.php';
require_once '../controller/jobController.php';
require_once '../controller/ReclamationController.php';
require_once '../controller/ReturnController.php'; // Include the ReturnController file
 $pdo = config::getConnexion(); // Get database connection
 
 $query = "SELECT status, count(*) as number FROM complaint GROUP BY status"; // SQL query to fetch data
 $stmt = $pdo->query($query);
 $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
 ?>
 
 <!DOCTYPE html>
 <html>
 <head>
    <title>Response Analysis</title>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {
            'packages': ['corechart']
        });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['complaint', 'Number'],
                <?php
              foreach ($data as $row) {
                echo "['" . $row["status"] . "', " . $row["number"] . "],";
            }
                ?>
            ]);
            var options = {
                title: 'Percentage of Administrative Decisions',
                //is3D:true,
                pieHole: 0.4
            };
            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
            print_r($data);
        }
    </script>
    <style>
        #chartContainer {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body>
    <br /><br />
    <div id="chartContainer" style="width: 900px;">
        <h3 align="center">Response Analysis</h3>
        <br />
        <div id="piechart" style="width: 100%; height: 400px;"></div>
    </div>
</body>

</html>
      
    </section>
          <!-- content-wrapper ends -->
          <!-- partial:../../partials/_footer.html -->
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
    
<script src="script.js"></script>
      <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement(
                {pageLanguage: 'en'},
                'google_translate_element'
            );
        } 
  </script>
  <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
  </body>
</html>