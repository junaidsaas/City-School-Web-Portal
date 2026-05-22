<?php
			$subject = "Verify your email address."; 
	$email = "harishasssanaptech@gmail.com";
   echo  $message = "<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel='stylesheet' type='text/css' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'>
	<meta name='viewport' content='width=device-width, initial-scale=1.0'>
</head>
<body style='background:#f4f4f6;font-size:14px;font-family: Open Sans'>
<div class='col-md-3 col-sm-3 col-lg-3'>
	
</div>

<div class='col-md-6 col-sm-6 col-lg-6' style='padding-left:4%'>
	<a href='https://efsol.com.au/'>
		<img src='http://res.cloudinary.com/dxk0bmtei/image/upload/v1469518501/logo_g4ermh.png' width='200px'>
	</a>
	<div style='background-color:white;padding:2%; margin:20px; margin-left:-9px;'>
		<span style='font-size:16px; font-family:arial; color:#464646;line-height: 1.75;'>
			Assalam-o-Alaikum, <b>$fname $lname</b> ,
	</span>
	<br><br>
	<p style='font-size:16px; font-family:arial; color:#464646;line-height: 1.75;'>Welcome to EFSOL! Just verify your email to get started. We do this as a security precaution to verify your credentials.
	</p>
	<br>
	<center>
			<a href='http://osaf.efsol.com.au/login/formDevelopmentIncludes/thankyou_verify.php?code=$verification_code' style='border:1px solid #15c;border-radius:5px;display:block;width:26%;height:30px;line-height:30px;text-align:center;text-decoration:none;background:linear-gradient(#15c, #15c);color:#fff'>
				<b>Verify Email</b>
			</a>
	</center>
	<br>
	<span style='font-size:16px; font-family:arial; color:#464646;line-height: 1.75;'>
		Kind Regards,
	</span>
	<br>
	<span style='font-size:16px; font-family:arial; color:#464646;line-height: 1.75;'>
		The EFSOL team
	</span>
	</div>
	

	<span style='font-size:11px;font-family: arial'>
	
		<hr style='height:1px;border:none;color:#333;background-color:#333;'/>
		<div style='font-size: 11px;'><b>Australia | Singapore | UAE </b></div><br>
		<table border='0' width='100%'>
			<tr>
				<th width='20%' align='left'>Email:</th>
				<td width='80%'><a href='info@efsol.com.au'>info@efsol.com.au</a></td>
			</tr>
			<tr>
				<th align='left'>Website:</th>
				<td ><a href='www.efsol.com.au'>www.efsol.com.au</a></td>
			</tr>
			<tr>
				<th align='left' valign='top'>Address:</th>
				<td >HQ: Level 23,52 Martin Place, Sydney NSW 2000 Australia</td>
			</tr>
			<tr>
				<th align='left'>Fax:</th>
				<td><a href=''>+61 2 8088 6128</a></td>
			</tr>
			<tr>
				<th align='left'>Office:</th>
				<td >1800 183 133</td>
			</tr>
		</table>
		<br>
			<a href='https://www.facebook.com/efsol/?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/fb.png'></a>
			<a href='https://twitter.com/efsol_?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/tw.png'></a>
			<a href='https://www.youtube.com/c/EfsolAu?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/you.png'></a>
			
			<br><br>

				<a href='https://twitter.com/efsol_?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/followt.png'></a>

				<a href='https://www.facebook.com/efsol/?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/followfb.png'></a>

				<a href='https://www.youtube.com/channel/UC0c2_z5bBh8pFTvzq70g1UA?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature'><img src='https://osaf.efsol.com.au/img/followyou.png'></a>


			<hr style='height:1px;border:none;color:#333;background-color:#333;'/>
			<p style='font-size: 11px;'>&copy; Copyright 2016 EFSOL All rights reserved.</p>
			<br>
	</span>

</div>

<div class='col-md-3 col-sm-3 col-lg-3'>
	
</div>

</body>
</html>
				";

			
			// Always set content-type when sending HTML email
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= 'From: <principal@pafiantrack.com>' . "\r\n";

				   
                                    

			if(mail($email,$subject,$message,$headers)){
				//echo "Email could not sent";
			};

			
			//exit();	

	//End registration_submit condtion
?>