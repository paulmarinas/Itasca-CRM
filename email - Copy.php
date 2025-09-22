<?php
  ini_set('display_errors' , 'On');
  error_reporting(E_ALL);
  session_start();
  //Include API autoloader
  require_once __DIR__ . '/vendor/autoload.php';

  $credentialsFile = __DIR__ . '/credentials.json';

  // Create Google Client
  $client = new Google_Client();
  //$client->setClientId('1081167076758-g8qsjkkskcbhnpt7cjtnbl58bank3r78.apps.googleusercontent.com');
  //$client->setClientSecret('nXpRe7XIaNxSFWl7HyoNkosY');
  $client->setAuthConfig($credentialsFile);
  $client->setRedirectUri('https://program.itascaplastics.com/email.php');
  $client->addScope('https://mail.google.com/');
  $client->setAccessType("offline");
  $client->setApprovalPrompt("force");

  //Create Google Service
  $gmail = new Google_Service_Gmail($client);

  // Check if there is an auth token 
  if(isset($_GET['code'])) {
    $client->authenticate($_GET['code']);
    //$_SESSION['access_token'] = $client->getAccessToken();
    $url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF'];
    header('Location: ' . filter_var($url, FILTER_VALIDATE_URL));
  }

  if ($client->isAccessTokenExpired()) {
      $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
      $newAccessToken = $client->getAccessToken();
      $accessToken = array_merge($accessToken, $newAccessToken);
      file_put_contents($credentialsPath, json_encode($accessToken));
  }



    if ($client->isAccessTokenExpired()) {              
    //  $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
      //$client->setAccessToken($client->getAccessToken()); 
      //$_SESSION['access_token'] = $client->getAccessToken();              
    }



    $loginUrl = $client->createAuthUrl();
    echo 'Click <a href="' . $loginUrl . '">here</a> to login';
  }



  // Check if we have an access token ready for API Call
  try {

    if(isset($_SESSION['access_token']) && $client->getAccessToken()) {
      $list = $gmail->users_messages->listUsersMessages('me',['maxResults'=> 5, 'labelIds'=> 'INBOX']);

          foreach ($list->getMessages() as $mlist) {

            $message_id = $mlist->id;
            $optParamsGet2['format'] = 'full';
            $single_message = $gmail->users_messages->get('me', $message_id, $optParamsGet2);
            $payload = $single_message->getPayload();
            $parts = $payload->getParts();
            // With no attachment, the payload might be directly in the body, encoded.
            $body = $payload->getBody();
            $FOUND_BODY = FALSE;
            // If we didn't find a body, let's look for the parts
            if(!$FOUND_BODY) {
              foreach ($parts  as $part) {
                if($part['parts'] && !$FOUND_BODY) {
                  foreach ($part['parts'] as $p) {
                    if($p['parts'] && count($p['parts']) > 0){
                      foreach ($p['parts'] as $y) {
                        if(($y['mimeType'] === 'text/html') && $y['body']) {
                          $FOUND_BODY = decodeBody($y['body']->data);
                          break;
                        }
                      }
                    } else if(($p['mimeType'] === 'text/html') && $p['body']) {
                      $FOUND_BODY = decodeBody($p['body']->data);
                      break;
                    }
                  }
                }
                if($FOUND_BODY) {
                  break;
                }
              }
            }
            // let's save all the images linked to the mail's body:
            if($FOUND_BODY && count($parts) > 1){
              $images_linked = array();
              foreach ($parts  as $part) {
                if($part['filename']){
                  array_push($images_linked, $part);
                } else{
                  if($part['parts']) {
                    foreach ($part['parts'] as $p) {
                      if($p['parts'] && count($p['parts']) > 0){
                        foreach ($p['parts'] as $y) {
                          if(($y['mimeType'] === 'text/html') && $y['body']) {
                            array_push($images_linked, $y);
                          }
                        }
                      } else if(($p['mimeType'] !== 'text/html') && $p['body']) {
                        array_push($images_linked, $p);
                      }
                    }
                  }
                }
              }
              // special case for the wdcid...
              preg_match_all('/wdcid(.*)"/Uims', $FOUND_BODY, $wdmatches);
              if(count($wdmatches)) {
                $z = 0;
                foreach($wdmatches[0] as $match) {
                  $z++;
                  if($z > 9){
                    $FOUND_BODY = str_replace($match, 'image0' . $z . '@', $FOUND_BODY);
                  } else {
                    $FOUND_BODY = str_replace($match, 'image00' . $z . '@', $FOUND_BODY);
                  }
                }
              }
              preg_match_all('/src="cid:(.*)"/Uims', $FOUND_BODY, $matches);
              if(count($matches)) {
                $search = array();
                $replace = array();
                // let's trasnform the CIDs as base64 attachements 
                foreach($matches[1] as $match) {
                  foreach($images_linked as $img_linked) {
                    foreach($img_linked['headers'] as $img_lnk) { echo 'here';
                      if( $img_lnk['name'] === 'Content-ID' || $img_lnk['name'] === 'Content-Id' || $img_lnk['name'] === 'X-Attachment-Id'){
                        if ($match === str_replace('>', '', str_replace('<', '', $img_lnk->value)) 
                            || explode("@", $match)[0] === explode(".", $img_linked->filename)[0]
                            || explode("@", $match)[0] === $img_linked->filename){
                          $search = "src=\"cid:$match\"";
                          $mimetype = $img_linked->mimeType;
                          $attachment = $gmail->users_messages_attachments->get('me', $mlist->id, $img_linked['body']->attachmentId);
                          $data64 = strtr($attachment->getData(), array('-' => '+', '_' => '/'));
                          $replace = "src=\"data:" . $mimetype . ";base64," . $data64 . "\"";
                          $FOUND_BODY = str_replace($search, $replace, $FOUND_BODY);
                        }
                      }
                    }
                  }
                }
              }
            }
            // If we didn't find the body in the last parts, 
            // let's loop for the first parts (text-html only)
            if(!$FOUND_BODY) {
              foreach ($parts  as $part) {
                if($part['body'] && $part['mimeType'] === 'text/html') {
                  $FOUND_BODY = decodeBody($part['body']->data);
                  break;
                }
              }
            }
            // With no attachment, the payload might be directly in the body, encoded.
            if(!$FOUND_BODY) {
              $FOUND_BODY = decodeBody($body['data']);
            }
            // Last try: if we didn't find the body in the last parts, 
            // let's loop for the first parts (text-plain only)
            if(!$FOUND_BODY) {
              foreach ($parts  as $part) {
                if($part['body']) {
                  $FOUND_BODY = decodeBody($part['body']->data);
                  break;
                }
              }
            }
            if(!$FOUND_BODY) {
                $FOUND_BODY = '(No message)';
            }
            $headers = $single_message->getPayload()->getHeaders();
//print_r($headers);
            $fromemail = getHeader($headers,'Reply-To')==''?getHeader($headers,'Return-Path'):getHeader($headers,'Reply-To');

            echo '<strong>Subject:</strong> ' .getHeader($headers, 'Subject');
            echo '<br><strong>Date:</strong> ' .date("n/j/Y g:ia",strtotime(getHeader($headers, 'Date')));
            echo '<br><strong>To:</strong> ' .getHeader($headers, 'To');
            echo '<br><strong>From:</strong> ' .getHeader($headers, 'From') . ' - <a href="mailto:'.$fromemail.'" target="_blank">' . $fromemail.'</a>';
            echo '<br><strong>Snippet:</strong> ' .$single_message->snippet;
            echo '<br><strong>Message ID:</strong> ' .$single_message->getId();
            echo '<br><strong>Body:</strong> ' .$FOUND_BODY;
            echo '<hr>';
          }

        /*  if ($list->getNextPageToken() != null) {
            $pageToken = $list->getNextPageToken();
            $list = $gmail->users_messages->listUsersMessages('me',['maxResults'=> 2, 'labelIds'=> 'INBOX']);
          } else {
            break;
          }
      } catch (Exception $e) {
        echo $e->getMessage();
      }

        }*/
    }

  }
  catch (Google_Auth_Exception $e) {
    echo 'Looks like you dont have an access token or its expired';
  }

  function decodeBody($body) {
    $rawData = $body;
    $sanitizedData = strtr($rawData,'-_', '+/');
    $decodedMessage = base64_decode($sanitizedData);
    if(!$decodedMessage){
      $decodedMessage = FALSE;
    }
    return $decodedMessage;
  }
  function getHeader($headers, $name) {
    foreach($headers as $header) {
      if($header['name'] == $name) {
        return $header['value'];
      }
    }
  }
  //include_once('./includes/footer.php');
?>