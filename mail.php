<?php
include './PHPMailer-master/src/PHPMailer.php';
include './PHPMailer-master/src/SMTP.php';
include './PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendMail($smtp_mail, $smtp_password, $subject, $txt)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_mail;
        $mail->Password = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($smtp_mail, 'Contact Form');
        $mail->addAddress($smtp_mail);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br($txt);
        $mail->AltBody = '';

        $mail->send();
        return ['status' => 200, 'message' => 'success'];
    } catch (Exception $e) {
        return ['status' => 400, 'message' => $e];
    }
}

//get data from form info@leadingedgemediaa.com  
//johannithish.mistsolutions@gmail.com
$smtp_mail = "nxtlogicss@gmail.com";
$smtp_password = "taxdosqgripbxfbq";

// $smtp_mail = "info@nxtlogic.com";

$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$mobile = htmlspecialchars($_POST['mobile']);
$mobile = htmlspecialchars($_POST['college']);
$mobile = htmlspecialchars($_POST['department']);
$message = htmlspecialchars($_POST['comment']);
$subject = "Nxtproject - New Contact Form Submission";
$txt = "
    <strong>Name:</strong> $name<br>
    <strong>Email:</strong> $email<br>
    <strong>Mobile No:</strong> $mobile<br>
    <strong>College Name:</strong> $mobile<br>
    <strong>Department:</strong> $mobile<br>
    <strong>Message:</strong> $message
";
// $headers = "From: info@leadingedgemediaa.com";


$headers = "From:  info@nxtlogic.com\n" . "Nxtlogic Software Solutions";

if (!empty($email)) {
    $result = sendMail($smtp_mail, $smtp_password, $subject, $txt);
    if ($result['status'] === 200) {
        echo json_encode([
            'status' => 200,
            'message' => "Your submission has been received. One of our team members will be in touch with you soon—lets grow our business together!"
        ]);
    } else {
        echo json_encode([
            'status' => 400,
            'message' => $result
        ]);
    }
}
