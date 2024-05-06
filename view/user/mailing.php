<?php
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require 'C:/xampp/htdocs/projet_git/groupeUn/PHPMailer-master/src/PHPMailer.php';
require 'C:/xampp/htdocs/projet_git/groupeUn/PHPMailer-master/src/SMTP.php';
require 'C:/xampp/htdocs/projet_git/groupeUn/PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_start();
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = 0; // Assuming ID is auto-generated in the database
    $name = isset($_POST['nom']) ? $_POST['nom'] : '';
    $surname = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $dateOfBirth = isset($_POST['datenaiss']) ? $_POST['datenaiss'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';; // Assuming a default role
  
  
  $region = isset($_POST['region']) ? $_POST['region'] : '';
  
  
  $domain = isset($_POST['domain']) && is_array($_POST['domain']) ? implode(', ', $_POST['domain']) : '';
  $skills = isset($_POST['skills']) && is_array($_POST['skills']) ? implode(', ', $_POST['skills']) : '';
  
    $jobType = isset($_POST['job-type']) ? $_POST['job-type'] : '';
    $experience = isset($_POST['experience']) ? $_POST['experience'] : '';
    $about = isset($_POST['about']) ? $_POST['about'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $companyName = isset($_POST['company-name']) ? $_POST['company-name'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $website = isset($_POST['website']) ? $_POST['website'] : '';
    $facebook = isset($_POST['facebook']) ? $_POST['facebook'] : '';
    $twitter = isset($_POST['twitter']) ? $_POST['twitter'] : '';
    $linkedin = isset($_POST['linkedin']) ? $_POST['linkedin'] : '';
    
    // Create user object
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
      // Process file upload
      $uploadDir = 'C:/xampp/htdocs/projet_git/groupeUn/view/images/';
      $logoFileName = $_FILES['logo']['name'];
      $logoFilePath = $uploadDir . $logoFileName;
  
      // Move the uploaded file to the destination directory
      if (move_uploaded_file($_FILES['logo']['tmp_name'], $logoFilePath)) {
          // File uploaded successfully, now assign the file path to the logo property
          $logo = $logoFilePath;
      } else {
          // Error occurred while moving the file
          // Handle the error as needed
      }
  } else {
      // No file uploaded or an error occurred during upload
      // Handle the case where no logo is uploaded
      $logo = ''; // Set to empty string or handle differently based on your requirement
  }
  
  // Create user object with the logo property
  $user = new user(
      $id, $name, $surname, $email, $dateOfBirth, $password, $role,
      $domain, $region, $skills, $jobType, $experience, $about,
      $address, $companyName, $description, $website, $facebook,
      $twitter, $linkedin, $logo, 'portfolio', 'unverified'
  );
  $userc = new userc();
  $userc->addUser($user); 

try {
$mail = new PHPMailer(true);
// Configure PHPMailer with SMTP settings
$mail->isSMTP();
$mail->Host = 'live.smtp.mailtrap.io'; // SMTP server
$mail->SMTPAuth = true;
$mail->Username = 'api'; // SMTP username
$mail->Password = 'e1205835d00a9fc2f87826393ec9595e'; // SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Encryption method
$mail->Port = 587; // SMTP port

// Set the sender and recipient
$mail->setFrom('mailtrap@demomailtrap.com', 'choufli job border');
$mail->addAddress($user->getEmail()); // Recipient email

// Generate verification code
$verificationCode = rand(100000, 999999);
$verificationCodeStr = (string)$verificationCode;

// Set the email subject and body
$mail->Subject = "Authentification Email";
$mail->Body = "Your verification code is: $verificationCodeStr";
$mail->AltBody = $verificationCodeStr;

// Send the email
$mail->send();
echo "Welcome email sent successfully!";
$_SESSION['verification_code'] = $verificationCodeStr;

header("location: auth.php");

} catch (Exception $e) {
// Handle email sending error
echo "Failed to send welcome email: " . $mail->ErrorInfo;
}
}
?>