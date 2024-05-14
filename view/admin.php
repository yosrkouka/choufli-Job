<?php
// Include necessary files and initialize userC object
require_once '../controller/userc.php';
require_once '../config.php';
require_once '../model/user.php';

session_start();
$user_id = $_SESSION['user_id'];
$db = config::getConnexion();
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
        $admin = new user(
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
        
  } else {
      die('User not found');
  }
$userC = new userC();
$userC->reload();
$list = $userC->userlist();

$db = config::getConnexion();
$sql = "SELECT role, COUNT(*) AS count FROM user GROUP BY role";

$labels1 = [];
$data1 = [];
$stmt1 = $db->query($sql);

// Process result set
if ($stmt1->rowCount() > 0) {
    while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
        // Store data in PHP arrays
        $labels1[] = $row['role'];
        $data1[] = $row['count'];
    }
}



// Close connection


// Convert PHP arrays to JSON for JavaScript
$labelsJSON1 = json_encode($labels1);
$dataJSON1 = json_encode($data1);

// --------------------chart 1-------------------
$sql = "SELECT region, COUNT(*) AS count FROM user GROUP BY region";

$labels = [];
$data = [];
$stmt = $db->query($sql);

// Process result set
if ($stmt->rowCount() > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Store data in PHP arrays
        $labels[] = $row['region'];
        $data[] = $row['count'];
    }
}
// ///////////////////////////-
$labelsJSON = json_encode($labels);
$dataJSON = json_encode($data);
if(isset($_POST['search'])) {
  $search_query = $_POST['search_query'];
  $list = $userC->searchUsers($search_query);
}
if(isset($_POST['sort'])) {
  $sortby = $_POST['sortby'];
  $list = $userC->sortUsers($sortby);
}


// Handle searching
 $_SESSION['user_id']=$user_id;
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <style>
    /* Example with 50% opacity (0.5 alpha value) */
tr.pending {
    background-color: rgba(255, 255, 0, 0.5); /* Yellow with 50% opacity */
}


  tr.accepted {
    background-color: rgba(144, 238, 144, 0.5); /* Light green with 50% opacity */
}



tr.rejected {
    background-color: rgba(255, 0, 0, 0.5); /* Red with 50% opacity */
}
tr.admin {
  background-color: rgba(0, 191, 255, 0.5); /* Light blue with 50% opacity */

}
.chart-container {
    display: flex;
    justify-content: space-between;
    width: 50%;
}

</style>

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
                  <p class="mb-1 text-black"><?php echo $admin->getName()." ".$admin->getSurname(); ?></p>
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
                <br><br>
            <h1>Welcome to Dashboard</h1>

            
            <form method="POST">
    
        <label for="sortby">Trier par:</label>
        
         <select id="sortby" name="sortby" >
           <option value="id">id</option>
           <option value="nom">Name</option>
           
         </select>
       <button type="submit" name="sort" class="btn btn-primary">Trier</button>

      </form>

    <br><br>

    <form method="POST">
  <label for="search_query">Rechercher par ID:</label>
  <input type="text" id="search_query" name="search_query" placeholder="Entrez l'ID...">
  <button type="submit" name="search" class="btn btn-primary"> Rechercher</button>
</form>


            
<div class="card">
      <div class="card-body">
     
        <h4 id="job" class="card-title">Users list</h4>
<table class="table table-hover ">
<p><a href="user/adduseradmin.php">+</a></p>
  <thead>
    <tr>
    <th>Id</th>
      <th>Name</th>
      <th>Family name</th>
      <th>Email</th>
      <th>Date of birth</th>
      <th>Domain</th>
      <th>Role</th>
      <th>Job type</th>
      <th>Skills</th>
      <th>Status</th>

      
      
      <th></th>
      
    </tr>
  </thead>
      <tbody>
      <?php
// Assuming $users is an array of User objects retrieved from your controller
foreach ($list as $user) { 
  $userStatus = '';
  $jobtype='';
  $decision ='';
  $url='';
  $statusColor = '';

  switch ($user->getStatus()) {
      case 'pending':
        $statusClass = 'pending'; // Yellow

          $userStatus = '<label class="badge badge-warning">Pending..</label>';
          $decision='<button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button>
          <button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Accept</button>';
       
          break;
      case 'accepted':
          $userStatus = '<label class="badge badge-success">Accepted</label>';
          $decision='<button type="button" class="btn btn-inverse-info btn-rounded btn-icon">Edit</button>';
          $statusClass = 'accepted';
          break;
      case 'banned':
          $userStatus = '<label class="badge badge-danger">Rejected</label>';
          $decision='<a href="#"><button type="button" class="btn btn-inverse-info btn-rounded btn-icon" >Edit</button></a>';
          $statusClass = 'rejected';
          break;
          case 'admin':
            $userStatus = '<label class="badge badge-danger">Rejected</label>';
            $decision='<a href="#"><button type="button" class="btn btn-inverse-info btn-rounded btn-icon" >Edit</button></a>';
            $statusClass = 'admin';
            break;
      default:
          $userStatus = '';
          $decision='';
          $statusColor = '';
          break;
  }
  
?>
    <tr class="<?php echo $statusClass; ?>">
        <td><?php echo $user->getId(); ?></td>
        <td><?php echo $user->getName(); ?></td>
        <td><?php echo $user->getSurname(); ?></td>
        <td><?php echo $user->getEmail(); ?></td>
        <td><?php echo $user->getDateOfBirth(); ?></td>
        <td><?php echo $user->getDomain(); ?></td>
        <td><?php echo $user->getRole(); ?></td>
        <td><?php echo $user->getJobType(); ?></td>
        <td><?php echo $user->getSkills(); ?></td>
        <td><?php echo $user->getStatus(); ?></td>


                             
        <?php  if($user->getStatus()=="pending"):?>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>?>&value=accepted"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Accept</button></a></td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=rejected"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button></a> </td>
        <?php endif;?>
        <?php  if($user->getStatus()=="banned"):?>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=accepted"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Unban</button></a> </td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=rejected"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button></a> </td>

        <?php endif;?>
        <?php  if($user->getStatus()=="accepted"):?>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=banned"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Ban</button></a> </td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=rejected"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button></a> </td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=admin"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">make admin</button></a> </td>

        <?php endif;?>
        <?php  if($user->getStatus()=="admin"):?>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=banned"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Ban</button></a> </td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=rejected"><button type="button" class="btn btn-inverse-danger btn-rounded btn-icon">Deny</button></a> </td>
        <td><a href="user\updateStatus.php?id=<?php echo $user->getId()?>>&value=user"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">make user</button></a> </td>

        <?php endif;?>
        
        
        
        <!--<td> <a href="user\updateUser.php?id=<?php echo $user->getId()?>"><button type="button" class="btn btn-inverse-success btn-rounded btn-icon">Update</button></a></td>-->
        
    </tr>
<?php } ?>
      </tbody>
</table>
    </div>
</div>


          </div>
          <div class="chart-container">
    <canvas id="userChart"></canvas>
    <canvas id="pieChart" width="100" height="100"></canvas>

</div>

        <script>
    // Retrieve data for the first chart
    var labels1 = <?php echo json_encode($labels1); ?>;
    var data1 = <?php echo json_encode($data1); ?>;

    var ctx1 = document.getElementById('pieChart').getContext('2d');
    var myPieChart = new Chart(ctx1, {
        type: 'pie',
        data: {
            labels: labels1,
            datasets: [{
                label: '',
                data: data1,
                backgroundColor: ['rgba(255, 99, 132, 0.5)', 'rgba(54, 162, 235, 0.5)', 'rgba(255, 206, 86, 0.5)'], // Change colors here
            borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)'], // Change border colors here
            borderWidth: 1
            }]
        },
        options: {
        scales: {
            xAxes: [{
                ticks: {
                    display: false  // Hide the ticks on the x-axis
                }
            }],
            yAxes: [{
                ticks: {
                    display: false  // Hide the ticks on the y-axis
                }
            }]
        }
    }
});

    // Retrieve data for the second chart
    var labels = <?php echo json_encode($labels); ?>;
    var data = <?php echo json_encode($data); ?>;

    var ctx2 = document.getElementById('userChart').getContext('2d');
    var myBarChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Regions',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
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
        tooltips: {
            enabled: false
        },
        plugins: {
            datalabels: {
                display: false
            }
        },
        // Adjust the bar width
        barPercentage: 0.5, // Adjust the width of the bars
        categoryPercentage: 0.8 // Adjust the space between the bars
    }
});
</script>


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
    <script>
    
</script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <!-- End custom js for this page -->
  </body>
</html>