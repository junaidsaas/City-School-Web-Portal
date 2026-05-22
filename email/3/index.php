<?php
 /* phpinfo();
  exit();
  */
    require_once('PHPMailer_v5.1/class.phpmailer.php'); 
$msg  = "<!DOCTYPE html>
            <html>
            <head>
                <title>email template</title>
                <link href='https://fonts.googleapis.com/css?family=Lato' rel='stylesheet'>
                <style>
                @import url(https://fonts.googleapis.com/css?family=Lato);

            p {
            font-family:'Lato';
            font-size:16px;
            color:rgba(0, 0, 0, 0.58);
            }
            li{
            font-family:'Lato';
            font-size:16px;
            }
            h2{
            font-family:'Lato';
            }
            a{
            color: #4285f4;
            }
            </style>
            </head>
            <body>

            <img src='$companyLogo' style='margin-left: 160px'>
            <hr style='width:60%'>
                

            <div style='margin-left: 20%'>
            <p>
            Assalam-o-Alaikum - The Peace be with you<br><br>
            Dear <br><br>

            Thank you for showing interest in purchasing a home through the EFSOL EasyHome Program.<br><br>

            Please find attached a copy of your letter which is approving your EasyHome, pending some further information which we require from you.<br><br>
            
            Further details are provided in the letter.<br><br>

            If you have any other questions please feel free to contact us at clientservice@efsol.com.au.<br><br>

            We will be glad to solve all your inquiries.<br><br>

            Thank you<br><br>
            
            	<center>
			<a href='http://osaf.efsol.com.au/config/Integrapay/Integrapayform.php?product_id=$product_id&singlepaymentdate1=$singlepaymentdate1&singlepaymentdate2=$singlepaymentdate2&singlepaymentdate3=$singlepaymentdate3&singlepaymentdate4=$singlepaymentdate4&singlepaymentyear1=$singlepaymentyear1&singlepaymentyear2=$singlepaymentyear2&singledebitamount=$singledebitamount&recurringpaymentdate1=$recurringpaymentdate1&recurringpaymentdate2=$recurringpaymentdate2&recurringpaymentmonth3=$recurringpaymentmonth3&recurringpaymentmonth4=$recurringpaymentmonth4&recurringpaymentyear5=$recurringpaymentyear5&recurringpaymentyear6=$recurringpaymentyear6&recurringdebitamount=$recurringdebitamount&specificperiod=$specificperiod&specificpaymentterm=$specificpaymentterm&paymenttermdebitamount1=$paymenttermdebitamount1&paymenttermdebitamount2=$paymenttermdebitamount2&user_id=$user_id' style='border:1px solid #15c;border-radius:5px;display:block;width:26%;height:30px;line-height:30px;text-align:center;text-decoration:none;background:linear-gradient(#15c, #15c);color:#fff'>
				<b>Integrapay Form</b>
			</a>
	</center>

            Client Service - EFSOL<br>

            Toll Free: 1800 183 133<br>
            clientservice@efsol.com.au<br>
            www.efsol.com.au<br>

            Level 23<br>
            52 Martin Place<br>
            Sydney NSW 2000<br>

            EFSOL: Fairer, Simpler, Better.

            </p>
            <br>
            </div>
              <hr style='width:60%'>
            <br>
            <center>
<a href='https://www.facebook.com/efsol/?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature' target='_blank'><img src='$facebook'></a>&nbsp;&nbsp;<a href='https://twitter.com/efsol_?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature' target='_blank'><img src='$twitter'></a>&nbsp;&nbsp;<a href='https://www.youtube.com/channel/UC0c2_z5bBh8pFTvzq70g1UA?utm_source=WiseStamp&utm_medium=email&utm_term=&utm_content=&utm_campaign=signature' target='_blank'><img src='$youtube'></a>
            </center>
            </body>
            </html>";
$productName = 'EASYHOME'; 
    $subj = 'IntegraPay, Direct Debit Form for '.$productName;
   // $to   = 'haris@efsol.com.au';
    //$to   = 'farzan@efsol.com.au';
    //$to   = 'farzanhanif123@gmail.com';
    //$to   = 'kashiffazal99@gmail.com';
    //$to   = 'kashif@efsol.com.au';
    
    $to = 'affan@efsol.com.au';
    $from = 'info@pafiantrack.com';
    $name = 'My Name';

    echo smtpmailer($to,$from, $name ,$subj, $msg);
    
    function smtpmailer($to, $from, $from_name = 'efsowuit', $subject, $body, $is_gmail = true)
    {
        global $error;
        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true; 
        $mail->SMTPSecure = "ssl"; 
        $mail->Host = "mail.pafiantrack.com";
        $mail->Port = 465;  
        $mail->Username = 'pafiantr';  
        $mail->Password = '~bFMQZn^%$@6';   
        $mail->IsHTML(true);
        $mail->From="info@pafiantrack.com";
        $mail->FromName="EFSOL Client Services.";
        $mail->Sender=$from; // indicates ReturnPath header
        $mail->AddReplyTo($from, $from_name); // 
        //$mail->AddBCC("harishassanaptech@gmail.com");
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AddAddress($to);

        if(!$mail->Send())
        {
            $error = 'Mail error: '.$mail->ErrorInfo;
            return $error;
        }
        else
        {
            $error = 'Message sent!';
            return $error;
        }
    }

?>