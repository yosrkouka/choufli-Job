<?php
require  'C:\\xampp\\htdocs\\projet_git\\groupeUn\\view\\vendor\\autoload.php';

use Twilio\Rest\Client;
//if you don't have a twilio account, sign up using my referral link:
// https://www.twilio.com/referral/pnDYsm
//keep these keys private
$sid = "AC057f1d8a80f36c1105f8e7fa6bb645f0";
$token = "5fbd6cec81a9ae7ec939fb9cb0ec57f5";
$twilioPhone = "+16016214497";


if (!function_exists("sendSMS")) {
  //if you don't specify a from number, it will use the default twilio number
  function sendSMS($message, $to, $from = "")
  {
    global $sid, $token, $twilioPhone;
    $response = [];

    if ($from == "") {
      $from = $twilioPhone;
    }


    $client = new Client($sid, $token);

    try {
      $client->messages->create(
        $to,
        array(
          'from' => $from,
          'body' => $message,
        )
      );
      $response['success'] = true;
      $status = "Success";
      $response['message'] = $status;
    } catch (\Exception $e) {
      $status = "Failed:" . $e->getMessage();
      $response['success'] = false;
      $response['message'] = $status;
    }
    return $response;
  }
}

//preformatted var_dump function
if (!function_exists('dump')) {
  function dump($var, $adminOnly = false, $localhostOnly = false)
  {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
  }
}

//preformatted dump and die function
if (!function_exists('dnd')) {
  function dnd($var)
  {
    dump($var);
    die();
  }
}