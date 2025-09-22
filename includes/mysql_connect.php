<?php

//   if(strstr($_SERVER['SERVER_NAME'], 'localhost')) {

//     $dbserver = 'localhost';
//     $dbuser = 'root';
//     $dbpass = '';
//     $db = 'ip_quotes';

//     $conn = mysqli_connect($dbserver, $dbuser, $dbpass,$db)
//       or die ('Error connecting to mysql');
// //    mysql_select_db($db);

//   } elseif(strstr($_SERVER['SERVER_NAME'], 'beta')) {
//     $dbserver = '161.35.238.206';
//     $dbuser = '748113a9a07d';
//     $dbpass = '70d443f980b237d8';
//     $db = 'itascaplastics-beta';

//     $conn = mysqli_connect($dbserver, $dbuser, $dbpass,$db)
//       or die ('Error connecting to mysql');
//     mysqli_options($conn, MYSQLI_OPT_LOCAL_INFILE, true);
//     $q = "SET time_zone = '-05:00'";
//     $r = mysqli_query($conn,$q);
//   } else {
    $dbserver = 'localhost';
    $dbuser = 'itascaweb';
    $dbpass = '3n7D9R5f5I4BxH';
    $db = 'itascaweb';

    $conn = mysqli_connect($dbserver, $dbuser, $dbpass,$db)
      or die ('Error connecting to mysql');
    mysqli_options($conn, MYSQLI_OPT_LOCAL_INFILE, true);
    $q = "SET time_zone = 'America/Chicago'";
    $r = mysqli_query($conn,$q);

//    mysql_select_db($db);
  // }

?>