<?php
  require_once __DIR__ . '/vendor/google-api/vendor/autoload.php';
  $client = new Google_Client();
  $client->setAuthConfigFile('client_secret.json');
  $client->setRedirectUri('https://' . $_SERVER['HTTP_HOST'] . '/oauth2callback.php');
  $client->addScope('https://mail.google.com/');
  $client->setAccessType("offline");
  $client->setApprovalPrompt("force");
  
  if (! isset($_GET['code'])) {
    $auth_url = $client->createAuthUrl();
    header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
  } else {
   $client->authenticate($_GET['code']);
   $access_token = $client->getAccessToken();
   file_put_contents("credentials.json", json_encode($access_token));

   $redirect_uri = 'https://' . $_SERVER['HTTP_HOST'] . '/';
   header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
  }
?>