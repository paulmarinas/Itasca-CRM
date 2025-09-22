<?php

function getToken() {
  $post = [
    'Username' => 'APIuser',
    'Password' => 'Pack2022',
    'Grant_Type'   => 'Password',
  ];

  $ch = curl_init('http://12.28.35.42/IdentityApi/api/v1/oauth/token');
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $post);

  $response = curl_exec($ch);

  curl_close($ch);
  $token = json_decode($response)->access_token;
//print_r(json_decode($response));
  return $token;
}

function sendBox($orderId, $length, $width, $height, $qty, $type="Order", $designId) {

  $token = getToken();
  $curl = curl_init();

  $post = array(
    array(
      'Type' => $type,
      'OrderId' => $orderId,
      'Length' => (float)$length,
      'Width' => (float)$width,
      'Height' => (float)$height,
      'DesignId' => $designId,
      'Quantity' => $qty,
      'ProductionGroupName' => "PG1"
    )
  );
//print_r(json_encode($post));
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://12.28.35.42/ImporterApi/api/v1/ImportData',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($post),
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json',
      'Authorization: Bearer '.$token
    ),
  ));

  $response = curl_exec($curl);


  $to = 'jg@jordangroth.com';
  $subject = 'IP - Boxes';
  $message = '<html>
    <head>
      <title>Boxes Sent</title>
    </head>
    <body>
      <table>
        <tr><td>Order</td><td>'.$orderId.'</td></tr>
        <tr><td>Type</td><td>'.$type.'</td></tr>
        <tr><td>Length</td><td>'.(float)$length.'</td></tr>
        <tr><td>Width</td><td>'.(float)$width.'</td></tr>
        <tr><td>Height</td><td>'.(float)$height.'</td></tr>
        <tr><td>Quantity</td><td>'.$qty.'</td></tr>
        <tr><td>DesignId</td><td>'.$designId.'</td></tr>
        <tr><td>JSON</td><td>'.json_encode($post).'</td></tr>
      </table>
    </body>
  </html>';

  $headers[] = 'MIME-Version: 1.0';
  $headers[] = 'Content-type: text/html; charset=iso-8859-1';
  $headers[] = 'From: Jordan Groth <jg@jordangroth.com>';

  //mail($to, $subject, $message, implode("\r\n", $headers));


  curl_close($curl);

//print_r($response);
  return $response;
}

// test call the function here
//echo sendBox('JG-test-8'.'_'.time(), 6.500, 6.000, 6.000, 1, "Order", $designId = '4100000');

?>