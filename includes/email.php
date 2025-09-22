<?php

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\OAuth;

  use League\OAuth2\Client\Provider\Google;
  require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

  function sendEmail($to = array(), $from = array(), $subject = false, $message) {
    return; //email disabled

    //Create a new PHPMailer instance
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPSecure = 'tls';
    $mail->SMTPAuth = true;
    $mail->AuthType = 'XOAUTH2';

    $email = 'alert@itascaplastics.com';
    $clientId = '418633131791-ckj3q12f5tg2or6t4cc5mqnqbpou5oep.apps.googleusercontent.com';
    $clientSecret = 'Si5DdU3_dJVj-XKiCA7zpxes';
    $refreshToken = '1//06BVeFZV4Q8VrCgYIARAAGAYSNwF-L9IrJRie3ltKcLiYplHZnHQmxdSyna9M8pLApClGBLavg2VRFroQecVmhsk-wSpapGmslCg';

    $provider = new Google([
      'clientId' => $clientId,
      'clientSecret' => $clientSecret
    ]);

    $mail->setOAuth(
      new OAuth([
        'provider' => $provider,
        'clientId' => $clientId,
        'clientSecret' => $clientSecret,
        'refreshToken' => $refreshToken,
        'userName' => $email
      ])
    );

    $mail->setFrom($from[0],$from[1]);
    $mail->addAddress($to[0], $to[1]);
    //$mail->AddReplyTo($_REQUEST['email'],'Line Alerts');
    if($subject) {
      $mail->Subject = $subject;
    }
    $mail->CharSet = 'utf-8';
    $mail->msgHTML($message);

    if (!$mail->send()) {
      echo "Mailer Error: " . $mail->ErrorInfo;
      $mssg = 'error';
    }
    //exit;
  }

?>