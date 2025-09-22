<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  date_default_timezone_set('America/Chicago');

  //commented out because mysql_connect happens in functions
  //include_once('./includes/mysql_connect.php');
  include('./includes/functions.php');

  $uts = array(1,3,4,5,6);
  // admin, cust svc mgr, sales, sales mgr, estimating

  //*************very insecure - admin actions are hidden with css****************

  if(!in_array(@$_SESSION['user']['user_ut_id'], $uts)) {
    echo '<style>.limitedaccess { display:none; }</style>';
  }


  if(isset($_POST['proc_name']) && isset($_POST['dc_id'])) {
    if($_POST['proc_id']!='') {
      $q = "UPDATE procedures 
        SET proc_name = '".mysqli_escape_string($conn,$_POST['proc_name'])."', 
          proc_description = '".mysqli_escape_string($conn,$_POST['proc_description'])."', 
          proc_url ='".mysqli_escape_string($conn,$_POST['proc_url'])."',
          proc_dc_id = '{$_POST['dc_id']}'
        WHERE proc_id = {$_POST['proc_id']}";
    } else {
      $q = "INSERT INTO procedures (proc_ref_id, proc_ref_type, proc_page, proc_name, proc_dc_id, proc_description, proc_url, proc_order, proc_stampby, proc_stampdate) 
        SELECT $id, '', '$page', '".mysqli_escape_string($conn,$_POST['proc_name'])."', '{$_POST['dc_id']}', '".mysqli_escape_string($conn,$_POST['proc_description'])."', '".mysqli_escape_string($conn,$_POST['proc_url'])."', 1000, {$_SESSION['user']['user_id']}, NOW()";
    }
//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = window.location.href;</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?=@$pagetitle;?></title>

    <link rel="shortcut icon" href="<?=$GLOBALS['base_url'];?>images/icon.png" />

    <link href="<?=$GLOBALS['base_url'];?>css/jquery-ui.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
<!-- 
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.14.0/css/duotone.css" integrity="sha384-QRFqAT1IRNAzMGALiXfanFtQEBoLDPPh1vnrMbxHa+UeJkCTHO3TpYXHQ+GK1pKg" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.2.0/css/light.css" integrity="sha384-pcDR01P1wNxsYZiEYdROCAYhU2u8VHOctLrYRonRFtkf/TGEQFWt0rqFbPGWlyn4" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.2.0/css/fontawesome.css" integrity="sha384-4eP+1rYQmuI3hxrmyE+GT/EIiNbF4R85ciN3jMpmIh+bU5Hz2IU7AdcVe+JS+AJz" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>
 -->
    <link href="<?=$GLOBALS['base_url'];?>css/font-awesome/css/all.min.css" rel="stylesheet">
    <link href="<?=$GLOBALS['base_url'];?>css/dropzone.css" rel="stylesheet">

    <link href="<?=$GLOBALS['base_url'];?>css/style.css?v=1.63" rel="stylesheet">
    <link href="<?=$GLOBALS['base_url'];?>js/fancybox/jquery.fancybox.css" rel="stylesheet">

    <script src="<?=$GLOBALS['base_url'];?>js/jquery-3.1.1.min.js"></script>
    <script src="<?=$GLOBALS['base_url'];?>js/jquery-ui.min.js"></script>
    <script src="<?=$GLOBALS['base_url'];?>js/jquery.tablesorter.min.js"></script>
    
    <script src="<?=$GLOBALS['base_url'];?>js/jquery.ui.touch-punch.min.js"></script>
<?php
    echo '<script type="text/javascript">var base_url="' . $GLOBALS["base_url"] . '", global_id=' . $GLOBALS["id"] . ', session_id="' . session_id() . '";</script>';

    //previewUser($conn);
?>
  </head>

<body>

  <div class="overlay">
    <div class="confirmbox">
      <div class="confirmtext"></div>
      <div class="confirmbtn"><input type="button" class="btn btn-primary btn-small confirm-yes" value="Yes"> <input type="button" class="btn btn-primary btn-small confirm-cancel" value="No"></div>
    </div>
  </div>
    


  <nav class="navbar navbar-expand-lg navbar-light px-1">
  <div class="container">
    <div class="mssgbox">Message</div>
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header row no-gutters w-100">
      <a class="navbar-brand mr-1 col-2" href="<?=$GLOBALS['base_url'];?>"><img src="<?=$GLOBALS['base_url'];?>images/logo.png" alt=""><img src="<?=$GLOBALS['base_url'];?>images/wplogo.png" alt=""></a>
      <input type="text" class="form-control top-search d-block d-lg-none col-7 px-2" placeholder="Search" id="srch_box">
      <!-- <img id="srch_loading" class="d-block d-md-none" src="<?= $GLOBALS['base_url'];?>images/spinner.gif" alt=""> -->
      <div class="col-2 ml-auto d-lg-none text-right">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>


      <div class="collapse navbar-collapse col-12 col-lg-9" id="navbarSupportedContent">
          <?php
            if(isset($_SESSION['valid_user']) && $_SESSION['valid_user'] != 'status') {
          ?>

          <ul class="navbar-nav mr-auto">
            <li class="nav-item dropdown <?= $page=='Customers'?'active':'';?>">
              <a href="<?=$GLOBALS['base_url'];?>customers/" class="nav-link dropdown-toggle" data-toggle="dropdown">Customers</a>
              <ul class="dropdown-menu" role="menu">
                <a href="<?=$GLOBALS['base_url'];?>customers/" class="dropdown-item">Customers</a>
                <a href="<?=$GLOBALS['base_url'];?>my-customers/" class="dropdown-item">My Customers</a>
              </ul>
            </li>
            <li class="nav-item dropdown <?= $page=='Itasca Plastics'?'active':'';?>">
              <a href="<?=$GLOBALS['base_url'];?>quotes" class="nav-link dropdown-toggle" data-toggle="dropdown">Itasca Plastics</a>
              <ul class="dropdown-menu" role="menu">
                <a href="<?=$GLOBALS['base_url'];?>dies/" class="dropdown-item">Dies</a>
                <a href="<?=$GLOBALS['base_url'];?>quotes/" class="dropdown-item">Quotes</a>
                <a href="<?=$GLOBALS['base_url'];?>materials/" class="dropdown-item">Materials</a>
                <a href="<?=$GLOBALS['base_url'];?>part/" class="dropdown-item">Parts</a>
              </ul>
            </li>

            <li class="nav-item dropdown <?= $page=='Wallprotex'?'active':'';?>">
              <a href="<?=$GLOBALS['base_url'];?>wallprotex/components/?t=product" class="nav-link dropdown-toggle" data-toggle="dropdown">Wallprotex</a>
              <ul class="dropdown-menu" role="menu">
                <a href="<?=$GLOBALS['base_url'];?>wallprotex/projects/" class="dropdown-item">Projects</a>
                <a href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/" class="dropdown-item">Quotes</a>
                <a href="<?=$GLOBALS['base_url'];?>wallprotex/products/" class="dropdown-item">Products</a>
                <a href="<?=$GLOBALS['base_url'];?>wallprotex/kits/" class="dropdown-item">Kits</a>
                <a href="<?=$GLOBALS['base_url'];?>wallprotex/components/?t=product" class="dropdown-item">Components</a>
                <a href="https://program2.itascaplastics.com/wallprotex-leads/" class="dropdown-item">Leads</a>
              </ul>
            </li>

            <?php if($_SESSION['user']['user_ut_id']==1) { ?>
            <li class="dropdown <?= $page=='Scheduling'?'active':'';?>">
              <a href="<?=$GLOBALS['base_url'];?>scheduling/" class="nav-link dropdown-toggle" data-toggle="dropdown">Scheduling</a>
              <ul class="dropdown-menu" role="menu">
                <a href="<?=$GLOBALS['base_url'];?>schedule/" class="dropdown-item">Schedule</a>
                <a href="<?=$GLOBALS['base_url'];?>orders/" class="dropdown-item">Orders</a>
                <a href="<?=$GLOBALS['base_url'];?>equipment/" class="dropdown-item">Equipment</a>
                <a href="<?=$GLOBALS['base_url'];?>equipment-types/" class="dropdown-item">Equipment Types</a>
                <a href="<?=$GLOBALS['base_url'];?>lines/" class="dropdown-item">Lines</a>
                <a href="<?=$GLOBALS['base_url'];?>status/" class="dropdown-item">Status</a>
                <?php /* <a href="<?=$GLOBALS['base_url'];?>line-schedule/" class="dropdown-item">Line Schedule</a> */ ?>
              </ul>
            </li>
            <?php } ?>

            <li class="nav-item dropdown <?= $page=='Reports'?'active':'';?>">
              <a href="<?=$GLOBALS['base_url'];?>reports/" class="nav-link dropdown-toggle" data-toggle="dropdown">Reports</a>
              <ul class="dropdown-menu" role="menu">
                <a href="<?=$GLOBALS['base_url'];?>reports/sales-reports/" class="dropdown-item">Sales Reports</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/activity-reports/" class="dropdown-item">Activity Reports</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/leads-reports/" class="dropdown-item">Leads Reports</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/picklist-report/" class="dropdown-item">Picklist Report</a>
                <a href="<?=$GLOBALS['base_url'];?>parts-search/" class="dropdown-item">Parts Search</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/full-activity/" class="dropdown-item">Full Activity Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/user-quotes/" class="dropdown-item">User Quotes Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/line-status/" class="dropdown-item">Line Status Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/material-schedule/" class="dropdown-item">Material Schedule Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/quality-control/" class="dropdown-item">Quality Control Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/line-revenue/" class="dropdown-item">Line Revenue Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/die-run/" class="dropdown-item">Die Run Report</a>
                <a href="<?=$GLOBALS['base_url'];?>reports/on-time-delivery/" class="dropdown-item">On-Time Delivery</a>
                <?php
                  if(in_array($_SESSION['user']['user_id'], [1,4,8,18,21]) ) { ?>
                    <a href="<?=$GLOBALS['base_url'];?>reports/sales-commission-reports/" class="dropdown-item">Sales Commission Report</a>
                <?php
                  }
                ?>
              </ul>
            </li>
            <?php if($_SESSION['user']['user_ut_id']==1) { ?>
              <li class="nav-item dropdown <?= $page=='users'?'active':'';?>">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Admin</a>
                <ul class="dropdown-menu" role="menu">
                  <a href="<?=$GLOBALS['base_url'];?>users/" class="dropdown-item">Users</a>
                  <a href="<?=$GLOBALS['base_url'];?>import/" class="dropdown-item">Import</a>
                  <a href="<?=$GLOBALS['base_url'];?>material-categories/" class="dropdown-item">Material Categories</a>
                  <a href="<?=$GLOBALS['base_url'];?>user-types/" class="dropdown-item">User Types</a>
                  <a href="<?=$GLOBALS['base_url'];?>customer-types/" class="dropdown-item">Customer Types</a>
                  <a href="<?=$GLOBALS['base_url'];?>project-types/" class="dropdown-item">Project Types</a>
                  <a href="<?=$GLOBALS['base_url'];?>admin-settings/" class="dropdown-item">Admin Settings</a>
                  <a href="<?=$GLOBALS['base_url'];?>sales-regions/" class="dropdown-item">Sales Regions</a>
                </ul>
              </li>
            <?php } ?>
            <li class="nav-item">
              <a href="<?=$GLOBALS['base_url'];?>document-center/" class="nav-link">Documents</a>
            </li>
            <li class="nav-item">
              <a href="<?=$GLOBALS['base_url'];?>?p=logout" class="nav-link">Log Out</a>
            </li>

          </ul>
          <ul class="navbar-nav ml-auto float-right d-none d-lg-block">
            <li class="nav-item">
              <input type="text" class="form-control top-search" placeholder="Search" id="srch_box">
              <img id="srch_loading" src="<?= $GLOBALS['base_url'];?>images/spinner.gif" alt="">
            </li>

            </ul>

          <?php
            } else {
          ?>
          <ul class="nav navbar-nav">
          </ul>

          <?php
            }
          ?>
        </div><!-- /.navbar-collapse -->


    </div>


    

  </div><!-- /.container-fluid -->
</nav>

<div class="container-fluid srch_holder p-0 collapse">
  <div class="row no-gutters">
    <div class="col-12 p-0">
      <a href="" class="close-btn">&times;</a>
      <div id="srch_results" class="srch_results row no-gutters p-0"></div>
    </div>
  </div>  
</div>


<div class="container m-top pt-4">
  <div class="row">
    <div class="col-12 col-md-9">
      <a href="<?= $GLOBALS['base_url'];?>">Home</a>
      <?php
        if(isset($page_set)) {
          $p_array = explode(".", $page_set);
          $url='';
          echo ' > ';
          foreach ($p_array as $k => $v) {
            if($v == 'wall-protex' || $v == 'wallprotex') {
              $url .= 'Wallprotex > ';
            } else {
              if($k>0) {
                $url .= '<a href="' . $GLOBALS['base_url'] . $p_array[$k-1] . '/' . $v . '/">' . ucfirst($v) . '</a> > ';
              } else {
                $url .= '<a href="' . $GLOBALS['base_url'] . $v . '/">' . ucfirst($v) . '</a> > ';
              }
            }
          }
          $url = substr($url, 0, strlen($url)-3);
          echo $url;
        } else {
          if(isset($page) && $page != 'itascaplastics' && $page != 'Home') {
            echo ' > <a href="' . $GLOBALS['base_url'] . strtolower($page) . '/">' . ucwords(str_replace('-', ' ', $page)) . '</a>';
          }
        }
        if($id) {
          if($page=='customers') {
            $q = "SELECT * FROM clients WHERE client_id = $id";
            $r = mysqli_query($conn,$q);
            $GLOBALS['page'] = mysqli_fetch_assoc($r);
            $recname = $GLOBALS['page']['client_customername'];
          } elseif ($page=='dies') {
            $q = "SELECT * FROM dies WHERE die_id = $id";
            $r = mysqli_query($conn,$q);
            $GLOBALS['page'] = mysqli_fetch_assoc($r);
            $recname = $GLOBALS['page']['die_number'];
          } elseif ($page=='parts') {
            $q = "SELECT * FROM parts WHERE part_id = $id";
            $r = mysqli_query($conn,$q);
            $GLOBALS['page'] = mysqli_fetch_assoc($r);
            $recname = $GLOBALS['page']['part_number'];
          } elseif ($page=='materials') {
            $q = "SELECT * FROM materials WHERE material_id = $id";
            $r = mysqli_query($conn,$q);
            $GLOBALS['page'] = mysqli_fetch_assoc($r);
            $recname = $GLOBALS['page']['ItemCode'];
          } elseif ($page=='users') {
            $q = "SELECT * FROM users WHERE user_id = $id";
            $r = mysqli_query($conn,$q);
            $GLOBALS['page'] = mysqli_fetch_assoc($r);
            $recname = $GLOBALS['page']['user_first'] . ' ' .$GLOBALS['page']['user_last'];
          } elseif ($page=='my-customers') {
            $recname = 'My Customers';
          } else {
            $recname = $id;
          }
          echo ' > ' . ucfirst($GLOBALS['action']) . ' ' . ucfirst($recname) . '';
        }

      ?>
      </div>
      <div class="col-3 d-none d-md-block">
        <div id="date"></div>
      </div>
    </div>
  </div>


<div class="container p-relative">