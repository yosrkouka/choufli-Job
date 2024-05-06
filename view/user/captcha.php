<?php
session_start();

// Generate a random captcha code
$captcha = substr(md5(mt_rand()), 0, 6); // Adjust the length as needed

// Store the captcha code in a session variable
$_SESSION['captcha'] = $captcha;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user-entered captcha code
    $userCaptcha = $_POST['captcha'];

    // Get the captcha code stored in the session
    $storedCaptcha = $_SESSION['captcha'];

    // Compare user-entered captcha with the stored captcha
    if ($userCaptcha === $storedCaptcha) {
        // Captcha verification successful
        // Proceed with processing the form data
        echo "Captcha verification successful. Form data can be processed.";
    } else {
        // Captcha verification failed
        echo "Captcha verification failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offline CAPTCHA Example</title>
</head>
<body>
    <h2>Offline CAPTCHA Example</h2>
    <form action="#" method="post">
        <label for="captcha">Enter the code shown below:</label><br>
        <!-- Display the captcha code from the session -->
        <input type="text" id="captcha" name="captcha" required><br><br>
        <!-- Display the captcha code as text for the user to read -->
        <strong><?php echo $captcha; ?></strong><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
