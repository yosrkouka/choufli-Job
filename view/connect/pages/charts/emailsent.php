<?PHP
	//include "reclamationC(crud).php";
	use PHPMailer\PHPMailer\PHPMailer;
	include_once "C:/xampp/htdocs/PROJET/config.php";
	include_once "C:/xampp/htdocs/PROJET/controlle/phpmailer/Exception.php";
	//require_once 'phpmailer/Exception.php';
	include_once "C:/xampp/htdocs/PROJET/controlle/phpmailer/PHPMailer.php";
	include_once "C:/xampp/htdocs/PROJET/controlle/phpmailer/SMTP.php";

	$mail = new PHPMailer(true);
	$alert = '';

	if (isset($_GET["id"])){
		try{

			$mail->isSMTP();
			$mail->Host = 'smtp.gmail.com';
			$mail->SMTPAuth = true;
			$mail->Username = 'p8490466@gmail.com'; // Gmail address which you want to use as SMTP server
			$mail->Password = 'cxifeavvuhksltvr'; // Gmail address Password
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->Port = '587';
		  
			$mail->setFrom('p8490466@gmail.com'); // Gmail address which you used as SMTP server
		  
		  
			$mail->addAddress($_GET["email"]); // Email address where you want to receive emails (you can use any of your gmail address including the gmail address which you used as SMTP server)
			 
			$mail->isHTML(true);
			//$mail->Subject = $mes;
			$mail->Body = "
			<div style='font-size: 25px; color:black;'><h3>Hello <br>Ton reclamation sur notre site va etre traité bienot " .$_GET["tlf"]." merci.<br><a href='http://localhost/ghazi-SM/front/Orders.php'></a><br>Admin.</h3></div>";
		  
			$mail->send();
			$alert = '<div id="hideMe" class="alert-success">
						 <span>Message envoyé! Merci de nous contacter.</span>
						</div>';
		  } catch (Exception $e){
			$alert = '<div id="hideMe" class="alert-error">
						<span>'.$e->getMessage().'</span>
					  </div>';
		  }
		  echo "<script>window.location.href = 'test.php';</script>";
	}



?>