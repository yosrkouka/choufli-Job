<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';

// Start the session
session_start();

// Check if the form data is being submitted
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Collect data from form inputs
    $user_id = $_SESSION['user_id'];

    // Retrieve other parameters from the GET data
    $name = $_GET['nom'];
    $surname = $_GET['prenom'];
    $dateOfBirth = $_GET['datenaiss'];
    $email = $_GET['email'];
    $password = $_GET['password'];
    $role = $_GET['role'];
    $domain = $_GET['domain'];
    $region = $_GET['region'];
    $skills = $_GET['skills'];
    $jobType = $_GET['job-type'];
    $experience = $_GET['experience'];
    $about = $_GET['about'];
    $address = $_GET['address'];
    $companyName = $_GET['company-name'];
    $description = $_GET['description'];
    $website = $_GET['website'];
    $facebook = $_GET['facebook'];
    $twitter = $_GET['twitter'];
    $linkedin = $_GET['linkedin'];

    // Create a new User object with the collected data
    $user = new user(
        $id, $name, $surname, $email, $dateOfBirth, $password, $role,
        $domain, $region, $skills, $jobType, $experience, $about,
        $address, $companyName, $description, $website, $facebook,
        $twitter, $linkedin, 'logo', 'portfolio'
    );

    // Create a userc instance and update the user
    $userc = new userc();
    $userc->updateUser($user);
} else {
    // Redirect or display an error message if the form wasn't submitted
    // For example:
    // header("Location: error.php");
    // exit;
    echo "Form submission error: The form data was not submitted.";
}
?>
