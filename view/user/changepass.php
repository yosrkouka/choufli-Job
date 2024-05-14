<?php 
require_once 'C:/xampp/htdocs/projet_git/groupeUn/controller/userc.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/config.php';
require_once 'C:/xampp/htdocs/projet_git/groupeUn/model/user.php';

// Initialize error messages
$currentPasswordError = $newPasswordError = $confirmPasswordError = '';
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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Retrieve the current password from the database for the logged-in user
    $db = config::getConnexion();
    $email = $admin->getEmail(); // Assuming this is the logged-in user's email
    $sql = "SELECT mdp FROM user WHERE email = :email";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $storedPassword = $result['mdp'];

    // Validate current password
    if ($currentPassword != $storedPassword) {
        $currentPasswordError = "Incorrect current password.";
    } else {
        // Validate new password and confirm password
        if ($newPassword != $confirmPassword) {
            $newPasswordError = "New password and confirm password do not match.";
            $confirmPasswordError = "New password and confirm password do not match.";
        } else {
            // Update password in the database
            $sqlUpdate = "UPDATE user SET mdp = :newPassword WHERE email = :email";
            $stmtUpdate = $db->prepare($sqlUpdate);
            $stmtUpdate->bindParam(':newPassword', $newPassword);
            $stmtUpdate->bindParam(':email', $email);
            $stmtUpdate->execute();
            echo "Password successfully updated.";
            header("Location: http://localhost/projet_git/groupeUn/view/admin.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Change password</title>
    
    <!-- CSS styles -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: red;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>
        <form id="changePasswordForm" method="post">
            <label for="current_email">Email:</label>
            <input type="text" id="current_email" name="current_email" value="majd.ayedi@esprit.tn" disabled>
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>
            <p class="error-message"><?php echo $currentPasswordError; ?></p>
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>
            <p class="error-message"><?php echo $newPasswordError; ?></p>
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <p class="error-message"><?php echo $confirmPasswordError; ?></p>
            <input type="submit" value="Change Password">
        </form>
    </div>
</body>
</html>
