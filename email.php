<?php
/*
  ini_set('display_errors' , 'On');
  error_reporting(E_ALL);
  session_start();
  //Include API autoloader
*/
  /*
  require_once __DIR__ . '/vendor/autoload.php';
print_r(__DIR__);

  if (!file_exists("client_id.json")) exit("Client secret file not found");
  $client = new Google_Client();
  $client->setAuthConfig('client_id.json');
  $client->setRedirectUri('https://program.itascaplastics.com/email.php');
  $client->addScope('https://mail.google.com/');
  $client->setAccessType("offline");
  $client->setApprovalPrompt("force");

  if (file_exists("credentials.json")) {
    $access_token = (file_get_contents("credentials.json"));
    $client->setAccessToken($access_token);
    //Refresh the token if it's expired.
    if ($client->isAccessTokenExpired()) {
        $refreshTokenSaved = $client->getRefreshToken(); 
        $client->fetchAccessTokenWithRefreshToken($refreshTokenSaved);
        $accessTokenUpdated = $client->getAccessToken();
        $accessTokenUpdated['refresh_token'] = $refreshTokenSaved;
        file_put_contents("credentials.json", json_encode($accessTokenUpdated));

    }

    $gmail = new Google_Service_Gmail($client);

    $list = $gmail->users_messages->listUsersMessages('me',['maxResults'=> 5, 'labelIds'=> 'INBOX']);

    foreach ($list->getMessages() as $mlist) {

      echo $mlist->id.'<br>';
    }

  } else {
    $redirect_uri = 'https://' . $_SERVER['HTTP_HOST'] . '/oauth2callback.php';
    header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
  }
  
*/




?>