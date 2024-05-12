<?php $captcha = $_POST['g-recaptcha-response'];
$secretKey = '6LedLMopAAAAALiRbDY1CQJlmZHxvyVFbVTiBgcS';
$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$captcha");
$responseKeys = json_decode($response, true);
if ($responseKeys['success']) {
    // Proceed with form submission
} else {
    // Display an error message or take appropriate action
}
?>