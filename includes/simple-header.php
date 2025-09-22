<?php
include_once('./includes/mysql_connect.php');
include_once('./includes/functions.php');
$pdfhtml = '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Itasca Plastics</title>

    <link href="' . $GLOBALS['base_url'] . 'css/bootstrap-pdf.css?v=1.11" rel="stylesheet">
    <link href="' . $GLOBALS['base_url'] . 'css/style-pdf.css" rel="stylesheet">

  </head>

  <body>';