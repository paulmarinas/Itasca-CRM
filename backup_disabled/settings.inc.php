<?php
/* Backup to GoogleDrive example script
   Copyright (C) 2013 Matthew Hipkin <http://www.matthewhipkin.co.uk>

   settings.inc.php
   Settings required for script execution */

  // User home directory (absolute)
  $homedir = trim(shell_exec("cd ~ && pwd"))."/"; // If this doesn't work, you can provide the full path yourself
  // Site directory (relative)
  $sitedir = "www/"; 
  $sitedir = "/srv/users/itascaplastics/apps/itascaplastics/public/"; 
  // Base filename for backup file
  $fprefix = "sitebackup-";
  // Base filename for database file
  $dprefix = "dbbackup-";
  $dbhost = '127.0.0.1';
  $dbhost = 'localhost';

  // MySQL username
  $dbuser = "ead4460f81b1";
  // MySQL password
  $dbpass = "dbfe77a4bad2124d";
  // MySQL database
  $dbname = "itascaplastics";
  // Google Drive Client ID
  $clientId = "783669958366-7bnbicni87ashf7qg19v6f2h1adf183k.apps.googleusercontent.com"; // Get this from the Google APIs Console https://code.google.com/apis/console/
  // Google Drive Client Secret
  $clientSecret = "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"; // Get this from the Google APIs Console https://code.google.com/apis/console/
  // Google Drive authentication code
  $authCode = "4/0AbUR2VO3IKIwwjdal81_v25DEXDpIV_GaWDTVF21QleLoC_Z7kV2cclHp7Q9LZD737-F9Q"; // Needs to be set using getauthcode.php first!    
  // Request URI (Suggested by Sam http://goo.gl/tUw4wY )
  $requestURI = "urn:ietf:wg:oauth:2.0:oob";
  $requestURI = "https://program.itascaplastics.com/backuptogoogledrive/getauthcode.php";
?>