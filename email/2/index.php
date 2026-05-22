<?php
// download fpdf class (http://fpdf.org)
 require("fpdf.php");
// fpdf object
$pdf = new FPDF();
// generate a simple PDF (for more info, see http://fpdf.org/en/tutorial/)
$pdf->AddPage();
$pdf->SetFont("Arial","B",14);
$pdf->Cell(40,10, "this is a pdf example");
// email stuff (change data below)
$to = "harishassanaptech@gmail.com"; 
$from = "info@efsol.com.au"; 
$user_name = "haris hassan";
$applicationid = "123456";
$subject = "$applicationid: Property Search Advice"; 
$message = "<p>Assalam-o-Alaikum - The Peace be with you

Dear <b>$user_name</b>,

Congratulations you have completed all the necessary steps towards your EasyHome Finance. We are glad to inform you that now you can start searching the property from the date mentioned in the attached letter.

We will send you the Musharakah agreement shortly to sign electronically. 

If you have any questions please do not hesitate to call 1800 183 133 or you can write us an email at clientservice@efsol.com.au.

We will be glad to solve all your inquiries.

Thank you

Client Service - EFSOL

Toll Free: 1800 183 133
E: clientservice@efsol.com.au
W: www.efsol.com.au

Level 23, 
52 Martin Place 
Sydney, NSW 2000

EFSOL: Fairer, Simpler, Better.</p>";
// a random hash will be necessary to send mixed content
$separator = md5(time());
// carriage return type (we use a PHP end of line constant)
$eol = PHP_EOL;
// attachment name
//$filenameget = "a.pdf";
$filename = "./a.pdf";
// encode data (puts attachment in proper format)
$pdfdoc = $pdf->Output("", "S");
$attachment = chunk_split(base64_encode($pdfdoc));
// main header (multipart mandatory)
$headers  = "From: ".$from.$eol;
$headers .= "MIME-Version: 1.0".$eol; 
$headers .= "Content-Type: multipart/mixed; boundary=\"".$separator."\"".$eol.$eol; 
$headers .= "Content-Transfer-Encoding: 7bit".$eol;
$headers .= "This is a MIME encoded message.".$eol.$eol;
// message
$headers .= "--".$separator.$eol;
$headers .= "Content-Type: text/html; charset=\"iso-8859-1\"".$eol;
$headers .= "Content-Transfer-Encoding: 8bit".$eol.$eol;
$headers .= $message.$eol.$eol;
// attachment
$headers .= "--".$separator.$eol;
$headers .= "Content-Type: application/octet-stream; name=\"".$filename."\"".$eol; 
$headers .= "Content-Transfer-Encoding: base64".$eol;
$headers .= "Content-Disposition: attachment".$eol.$eol;
$headers .= $attachment.$eol.$eol;
$headers .= "--".$separator."--";
// send message
mail($to, $subject, "", $headers);
?>