<!--home call back  mail-->
<?php
//if($_SERVER['REQUEST_METHOD']=="POST" && $_REQUEST["submit"]=="Send")
//{
		$message='<center>
<table cellpadding="0" cellspacing="0" width="50%" border="0" style="background-color:#ffeeac;">
		<tr height="40" style="background-color:#FFCC00; color:#000;">
		<td><h3 style="padding:6px 25px 6px; font-weight:bold;">User  Enquiry  Details </h3></td>
		</tr>
				
		<tr height="30">
		<td style="padding:10px 30px 5px;"> <b>Name :</b> '.$_REQUEST['name'].'</td>
		</tr>
	
		<tr height="30">
		<td style="padding:10px 30px 5px;"> <b>Contact Number :</b> '.$_REQUEST['phone'].'</td>
		</tr>
		<tr height="30">
		<td style="padding:10px 30px 5px;"> <b>Email ID :</b> '.$_REQUEST['email'].'</td>
		</tr>
							
		<tr height="30">
		<td style="padding:10px 30px 5px;"> <b>Message  :</b> '.$_REQUEST['msg'].'</td>
		</tr>
		
		
	 			
		</table></center>';

    require "mail/phpmailer/class.phpmailer.php"; //include phpmailer class
      
    // Instantiate Class  
    $mail = new PHPMailer();  
      
   // Set up SMTP  
    $mail->IsSMTP();                // Sets up a SMTP connection  
    $mail->SMTPAuth = true;         // Connection with the SMTP does require authorization    
    $mail->SMTPSecure = "ssl";      // Connect using a TLS connection  
    $mail->Host = "";  //Gmail SMTP server address
    $mail->Port = 465;  //Gmail SMTP port
      
   // Authentication  
    $mail->Username   = ""; // Your full Gmail address
    $mail->Password   = ""; // Your Gmail password
      
    // Compose
	$mail->SetFrom('', $_REQUEST['name']);
	//$mail->AddReplyTo($_POST['emailid'], $_POST['fullname']);  // Reply here)  
    $mail->Subject = "Recieve New Enquiry From The Dial4trip"; // Subject (which isn't required)  
    $mail->MsgHTML($message);
	/*$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
    $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name  */
 
    // Send To  
   $mail->addAddress('dial4trip@outlook.com');               // Name is optional
		if (!empty($recipientArr)) {                          //have mutiple recepients
			foreach ($recipientArr AS $eachAddress) {
				$mail->addAddress($eachAddress);
			}
		}   
   $mail->addCC('webtest.wc@gmail.com');
  /* $mail->addBCC('bcc@example.com');*/
    $result = $mail->Send();		// Send!  
	$message = $result ? 'We have receive your request, we will contact very soon' : 'Sending Failed!';      
	unset($mail);

//}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="refresh" content="5; url=index.php" />
<title>Thank You</title>
</head>

<body>

                   
<h1 style="text-align:center; padding-bottom:13px; color:#090909;"><?php if(!empty($message)) echo $message; ?>  </h1>
                 
				  
</body>
</html>