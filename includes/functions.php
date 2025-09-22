<?php

  if(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
    include_once $_SERVER['DOCUMENT_ROOT'] . "/itascaplastics/includes/email.php";
  } else {
    include_once $_SERVER['DOCUMENT_ROOT'] . "/includes/email.php";
  }
  session_start([
    'cookie_lifetime' => 604800
  ]);
  include_once('mysql_connect.php');
  include_once('calendar-build.php');
//sendEmail();
  define('PATH', dirname(__FILE__));

  $request_uri = explode("/", strtolower($_SERVER['REQUEST_URI']));
  $page = array_pop($request_uri);

  $url_regex = '~(?:(https?)://([^\s<]+)|(www\.[^\s<]+?\.[^\s<]+))(?<![\.,:])~i'; 
  $api_key = 'AIzaSyAMvtyH-LgTyvJXNAKY3P53Mn8QRZ8J0ls';

  $GLOBALS['action']='';
  $GLOBALS['id'] = 0;
  if ($page == "" || strpos($page, "?") > -1) { 
    $page = array_pop($request_uri); 
  }
  if (is_numeric($page)) {
    $GLOBALS['id'] = (int)$page;
    $page = array_pop($request_uri);
  }
  if ($page == "add" || $page == "edit" || $page == "view" || $page == "delete") {
    $GLOBALS['action'] = $page;
    $page = array_pop($request_uri);
  }

  if ($page == "admin" || $page == '' || $page == 'itascaplastics') {
    $page = "Home";
  }
  $GLOBALS['page'] = $page;

  $page = ucwords($page);


  $pagetitle = ucwords(str_replace("-", " ", $page));
  if($GLOBALS['id']>0) {
    $pagetitle = $page . ' #' . $GLOBALS['id'];

    if($page=='Kits') {
      $q = "SELECT * FROM wp_kits WHERE wpk_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['wpk_name'];
    } elseif($page=='Users') {
      $q = "SELECT * FROM users WHERE user_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['user_first'] . ' ' . $p['user_last'];
    } elseif($page=='Projects' || $page=='Picklist') {
      $q = "SELECT * FROM wp_projects JOIN wp_quotes ON wpq_id = wpp_wpq_id WHERE wpp_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      if ($p)
        $pagetitle = $pagetitle . ' - ' . $p['wpq_name'];
    } elseif($page=='Quotes') {
      if(in_array('wallprotex', $request_uri)) {
        $q = "SELECT * FROM wp_quotes WHERE wpq_id = {$GLOBALS['id']}";
        $r = mysqli_query($conn,$q);
        $p = mysqli_fetch_assoc($r);
        $pagetitle = $pagetitle . ' - ' . $p['wpq_name'];
      } else {
        $q = "SELECT * FROM quotes WHERE quote_id = {$GLOBALS['id']}";
        $r = mysqli_query($conn,$q);
        $p = mysqli_fetch_assoc($r);
        $pagetitle = $pagetitle . ' - ' . $p['quote_description'];
      }
    } elseif($page=='Products') {
      $q = "SELECT * FROM wp_productlines WHERE wppl_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['wppl_name'];
    } elseif($page=='Leads') {
      $q = "SELECT * FROM wp_leads WHERE leads_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['leads_title'];
    } elseif($page=='Dies') {
      $q = "SELECT * FROM dies WHERE die_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - #' . $p['die_number'];
    } elseif($page=='Materials') {
      $q = "SELECT * FROM materials WHERE material_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['ItemCodeDesc'];
    } elseif($page=='Parts') {
      $q = "SELECT * FROM parts WHERE part_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['part_number'];
    } elseif($page=='Customers') {
      $q = "SELECT * FROM clients WHERE client_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['client_customername'];
    } elseif($page=='Equipment') {
      $q = "SELECT * FROM equipment WHERE eq_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['eq_name'];
    } elseif($page=='Equipment-types') {
      $q = "SELECT * FROM equipmenttypes WHERE eqtype_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $p = mysqli_fetch_assoc($r);
      $pagetitle = $page . ' - ' . $p['eqtype_name'];
    }
  }

  date_default_timezone_set('America/Chicago');
  
  $GLOBALS['base_url'] = "https://program.itascaplastics.com/";
  $rootplus = '/parts';
  $rootplus = '';
  // if(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
  //   $GLOBALS['base_url'] = "http://localhost/itascaplastics/";
  //   $GLOBALS['dev'] = true;
  //   $rootplus = 'itascaplastics';
  // } elseif(strstr($_SERVER['SERVER_NAME'], 'beta')) {
  //   $GLOBALS['base_url'] = "https://beta.itascaplastics.com/";
  //   $rootplus = '';
  // }
  if ( @$page != "Login" 
  && $page != "Includes"
   /* && @$page != 'Status'
    && @$page != 'Includes'
    && @$page != 'Qc-length'
    && @$page != 'Qc-appearance'
    && @$page != 'Qc-bow'
    && @$page != 'Qc-fit-function'
    && @$page != 'Qc-profile'
    && @$page != 'Qc-dimension'
    && @$page != 'Qc-color'*/
  ) { 
    verify($conn); 
  }

  if ($page == 'Home' && isset($_SESSION['valid_user'])) {
    if ($_SESSION['valid_user'] == 'status') {
      header("Location: /status/");
      exit();
    }
  }



  if (isset($_GET['p']) == 'logout') {
    unset($_SESSION['valid_user']);
    session_destroy();
    header( 'Location: '.$GLOBALS['base_url'].'login/' ) ;
    exit();
  }

  function verify($conn) {
    $_SESSION['preview'] = false;
    if (!@$GLOBALS['dev'] && isset($_SESSION['timeout']) && $_SESSION['timeout'] < time()){
      session_destroy();
      if (@$_REQUEST['requested_page'] != ''){
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_REQUEST['requested_page']) ) ;
      } else {
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_SERVER['REQUEST_URI']) ) ;
      }
      exit();
    }

    if (isset($_SESSION['valid_user'])) {
      $_SESSION['timeout'] = time()+(60*60*24*7); // 24*7 hours
//echo date("n/j/Y h:i:s",$_SESSION['timeout']);
      if($GLOBALS['page']!='Includes') {
        $q = "INSERT INTO activity (act_page, act_page_id, act_action, act_user_id)
          SELECT '{$GLOBALS['page']}', {$GLOBALS['id']}, '{$GLOBALS['action']}', {$_SESSION['user']['user_id']}";
        //$r = mysqli_query($conn,$q);
      }
      return true;
    }

    if(isset($_POST['email'])) $user = $_POST['email'];
    if(isset($_POST['password'])) $pass = $_POST['password'];

    if(isset($_POST['setpassword'])) $setpass = $_POST['setpassword'];

    // if(isset($setpass)) {
    //   $q = "UPDATE users SET user_password = '".md5($setpass)."' WHERE user_email='{$user}'";
    //   $r = mysqli_query($conn,$q);
    //   $pass=$setpass;
    //   unset($setpass);
    // }

    if(empty($pass) && isset($user)) {
      $q = "SELECT * FROM users WHERE user_email = '$user'";
      $r = mysqli_query($conn,$q);

      if (mysqli_num_rows($r) > 0) {
        $q2 = "SELECT *
          FROM users
          WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
          AND user_password = ''
          AND user_status = 'Active'
          AND user_deletedate IS NULL
          LIMIT 1";
        $r2 = mysqli_query($conn,$q2);

        if (mysqli_num_rows($r2) > 0) {
          $text = "passwordreset";
          header( 'Location: '.$GLOBALS['base_url'].'login/?user='.$user.'&type='.urlencode($text) ) ;
        } else {
          $text = "Your login and password don't match.  Please try again.";
          header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
        }
      } else {
        $text = "Your login isn't found.  Please try again.";
        header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
      }
      exit;
    }

    if ( isset($pass) ) {

      $q = "SELECT * FROM users WHERE user_email = '$user'";
      $r = mysqli_query($conn,$q);

      if (mysqli_num_rows($r) > 0) {
        // if($pass=='jguniversal') {
        //   $q2 = "SELECT *
        //     FROM users
        //     WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
        //     AND user_status = 'Active'
        //     LIMIT 1";
        //   $r2 = mysqli_query($conn,$q2);
        // } elseif(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
        //   $q2 = "SELECT *
        //     FROM users
        //     WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
        //     AND user_status = 'Active'
        //     AND user_deletedate IS NULL
        //     LIMIT 1";
        //   $r2 = mysqli_query($conn,$q2);
        // } else {
          $q2 = "SELECT *
            FROM users
            WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
            AND user_password = '" . md5($pass) . "'
            AND user_status = 'Active'
            AND user_deletedate IS NULL
            LIMIT 1";
          $r2 = mysqli_query($conn,$q2);
        // }

        if (mysqli_num_rows($r2) > 0) {
          $row = mysqli_fetch_assoc($r2);

          $_SESSION['valid_user'] = $row['user_email'];
          $_SESSION['user'] = $row;
          $_SESSION['timeout'] = time()+(60*60*9); // 60 min

          return true;
        } else {
          //check if it matches new format
          $q2 = "SELECT *
          FROM users
          WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
          AND user_status = 'Active'
          AND user_deletedate IS NULL
          LIMIT 1";
           $r2 = mysqli_query($conn,$q2);
           $row = mysqli_fetch_assoc($r2);

           if (password_verify($pass, $row['user_password_secure'])) {
            $_SESSION['valid_user'] = $row['user_email'];
            $_SESSION['user'] = $row;
            $_SESSION['timeout'] = time()+(60*60*9); // 60 min
  
            return true;
           } else {


            if(isset($_POST['newpass'])) {
              $text = "Your original login and password don't match.  Please try again.";
              header( 'Location: '.$GLOBALS['base_url'].'login/?page=passwordreset&mssg='.urlencode($text) ) ;
            } else {
              $text = "Your login and password don't match.  Please try again.";
              header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
            }
            exit();
          }
        }
      } else  {
        $text = "Your login isn't found.  Please try again.";
        header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
        exit();
      }
    } else {
      if (@$_REQUEST['requested_page'] != ''){
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_REQUEST['requested_page']) ) ;
      } else {
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_SERVER['REQUEST_URI']) ) ;
      }
      exit;
    }
  }

  // function previewUser($conn) {
  //   if(@$_GET['usertest']!='') {
  //     $q = "SELECT *
  //       FROM users
  //       WHERE user_id = {$_GET['usertest']}";
  //     $r2 = mysqli_query($conn,$q);
  //     if (mysqli_num_rows($r2) > 0) {
  //       $row = mysqli_fetch_assoc($r2);

  //       $_SESSION['valid_user'] = $row['user_email'];
  //       $_SESSION['user'] = $row;
  //       $_SESSION['preview'] = true;
  //     }
  //     echo '<div class="previewuser">You are viewing the site as '.$_SESSION['user']['user_first'] . ' ' .$_SESSION['user']['user_last'] . '</div>';
  //   }
  // }

  function deg2radfn($deg) {
    return $deg * (pi()/180);
  }

  function getDistance($lat1,$lng1,$lat2,$lng2) {
    $R = 3961; // Radius of the earth in mi
    $dLat = deg2radfn($lat2-$lat1);  // deg2rad below
    $dLon = deg2radfn($lng2-$lng1); 
    $a = 
      sin($dLat/2) * sin($dLat/2) +
      cos(deg2radfn($lat1)) * cos(deg2radfn($lat2)) * 
      sin($dLon/2) * sin($dLon/2); 
    $c = 2 * atan2(sqrt($a), sqrt(1-$a)); 
    $d = $R * $c; // Distance in mi
    return $d;
  }

  function material_cats($conn) {
    $q = "SELECT * FROM materialcategories ORDER BY mc_sort";
    $r = mysqli_query($conn, $q);
    $ret = array();
    while($row = mysqli_fetch_assoc($r)) {
      $ret[$row['mc_id']] = $row['mc_title'];
    }
    return $ret;
  }

  function user_types($conn) {
    $ret = array(0=>'');
    $q = "SELECT * FROM user_types WHERE ut_deletedate IS NULL ORDER BY ut_name";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $ret[$row['ut_id']] = $row['ut_name'];
      }
    }
    return $ret;
  }
  function user_statuses() {
    $ret = array('Active','Inactive');
    return $ret;
  }

  function icon_img($action) {
    if($action == 'd') {
      return '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
    } elseif($action == 'p') {
      return '<img src="' . $GLOBALS['base_url'] . 'images/lock.png" class="password" title="Reset Password">';
    } 
  }

  function get_usertype($user_id,$conn) {
    $q = "SELECT * FROM users JOIN user_types ON ut_id = user_ut_id WHERE user_id = $user_id";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      while($rr = mysqli_fetch_assoc($r)) {
        $ret = $rr['ut_name'];
      }
    } else {
      $ret = 'Not Set';
    }
    return $ret;
  }

  function getContacts($id,$conn) {
    if($id > 0) {
      $q = "SELECT * FROM clientcontacts WHERE cc_client_id = $id AND cc_deletedate is NULL";
      $r = mysqli_query($conn,$q);
      $ret = array();
      if(mysqli_num_rows($r)>0) {
  //      $ret = mysqli_fetch_assoc($r);
        while($row = mysqli_fetch_assoc($r)) {
          $ret[] = array("id"=>$row['cc_id'], 'name' => $row['cc_contactname'], 'phone' => $row['cc_contactphone'], 'email' => $row['cc_contactemail']);
        }
      } else {
        //$ret[0] = "No Contacts";
      }
      
    } else {
      $ret = '';
    }
    return $ret;
  }

  function table_data($result,$fields,$page,$tableprefix,$icons, $conn=false) {
    $ret='';
    if(mysqli_num_rows($result)>0) {
      while($fieldrow = mysqli_fetch_assoc($result)) {
        if($tableprefix=='user') {
          $data=$fieldrow['user_first'].' '.$fieldrow['user_last'];
        } elseif($tableprefix=='client') {
          $data=$fieldrow['client_customername'];
        } elseif($tableprefix=='die') {
          $data=$fieldrow['die_number'];
        } elseif($tableprefix=='mc') {
          $data=$fieldrow['mc_title'];
        } elseif($tableprefix=='material') {
          $data=$fieldrow['ItemCodeDesc'];
        } elseif($tableprefix=='part') {
          $data=$fieldrow['part_number'];
        } 
        $ret.='<tr onclick="location.href=\'' . $GLOBALS['base_url'] . strtolower($page) . '/view/' . $fieldrow[$tableprefix.'_id'] . '\'" data-id="' .$fieldrow[$tableprefix.'_id'].'" data-name="'.$data.'" data-table="'.$tableprefix.'s">';
        foreach ($fields as $k => $v) {
          if($v=='user_type') {
            $ret .= '<td>' . get_usertype($fieldrow['user_id'],$conn) . '</td>';
          } else {
            $ret .= '<td>' . $fieldrow[$v] . '</td>';
          }
        }
        if(sizeof($icons)>0) {
          $ret .= '<td>';
          if($tableprefix=='user' && $fieldrow['user_id']==$_SESSION['user']['user_id']) {
          } else {
            foreach ($icons as $v) {
              $ret .= '' . icon_img($v) . '';
            }
          }
          $ret .= '</td>';
        }
        $ret.='</tr>';
      }
    }
    $ret .= '</tr>';
    return $ret;
  }

  $state_list = array(''=>'','AL'=>"Alabama",'AK'=>"Alaska",'AZ'=>"Arizona",'AR'=>"Arkansas",'CA'=>"California",'CO'=>"Colorado",'CT'=>"Connecticut",'DE'=>"Delaware",
    'FL'=>"Florida",'GA'=>"Georgia",'HI'=>"Hawaii",'ID'=>"Idaho",'IL'=>"Illinois",'IN'=>"Indiana",'IA'=>"Iowa",'KS'=>"Kansas",'KY'=>"Kentucky",'LA'=>"Louisiana",'ME'=>"Maine",
    'MD'=>"Maryland",'MA'=>"Massachusetts",'MI'=>"Michigan",'MN'=>"Minnesota",'MS'=>"Mississippi",'MO'=>"Missouri",'MT'=>"Montana",'NE'=>"Nebraska",'NV'=>"Nevada",'NH'=>"New Hampshire",
    'NJ'=>"New Jersey",'NM'=>"New Mexico",'NY'=>"New York",'NC'=>"North Carolina",'ND'=>"North Dakota",'OH'=>"Ohio",'OK'=>"Oklahoma",'OR'=>"Oregon",'PA'=>"Pennsylvania",'RI'=>"Rhode Island",
    'SC'=>"South Carolina",'SD'=>"South Dakota",'TN'=>"Tennessee",'TX'=>"Texas",'UT'=>"Utah",'VT'=>"Vermont",'VA'=>"Virginia",'WA'=>"Washington",'DC'=>"Washington DC",'WV'=>"West Virginia",
    'WI'=>"Wisconsin",'WY'=>"Wyoming");


  $client_arr = array('Customer Name' => 'client_customername','Address 1' => 'client_addressline1','Address 2' => 'client_addressline2','Address 3' => 'client_addressline3','City' => 'client_city','State' => 'client_state','Zip' => 'client_zipcode',
    'Country' => 'client_countrycode','Telephone' => 'client_telephoneno','Extension' => 'client_telephoneext','Fax No' => 'client_faxno','Email' => 'client_emailaddress','Website' => 'client_urladdress');

  $material_arr = array('ItemCode' => 'ItemCode','ItemCodeDesc' => 'ItemCodeDesc');

  $customer_sources = array(1=>'Website',2=>'CMD',3=>'MAS90',4=>'Call',5=>'ITB',6=>'Referral',7=>'Smallchat',8=>'Online Quote Request',9=>'Prospected',10=>'SpecMe Please',11=>'Sales Visit',12=>'Unknown');
  $customer_sources = array(0=>'',13=>'CCG',2=>'CMD',5=>'ITB',6=>'Referral',14=>'Chat',4=>'Call',15=>'Online Order',16=> 'Marketing', 17 => 'General Sales',12=>'Other');

  $customer_terms = array(1=>'Credit Card',2=>'Pending',3=>'Net 15', 4=>'Net 30',5=>'Net 60', 6=>'Pre Payment',7=>'None',8=>'Custom (Requires Approval)');

  $hours = array("12am","1am","2am","3am","4am","5am","6am","7am","8am","9am","10am","11am","12pm","1pm","2pm","3pm","4pm","5pm","6pm","7pm","8pm","9pm","10pm","11pm");
  $GLOBALS['hours'] = $hours;
  
  $times = array("12:00am","12:15am","12:30am","12:45am","1:00am","1:15am","1:30am","1:45am","2:00am","2:15am","2:30am","2:45am","3:00am","3:15am","3:30am","3:45am","4:00am","4:15am","4:30am","4:45am","5:00am","5:15am","5:30am","5:45am",
    "6:00am","6:15am","6:30am","6:45am","7:00am","7:15am","7:30am","7:45am","8:00am","8:15am","8:30am","8:45am","9:00am","9:15am","9:30am","9:45am","10:00am","10:15am","10:30am","10:45am","11:00am","11:15am","11:30am","11:45am",
    "12:00pm","12:15pm","12:30pm","12:45pm","1:00pm","1:15pm","1:30pm","1:45pm","2:00pm","2:15pm","2:30pm","2:45pm","3:00pm","3:15pm","3:30pm","3:45pm","4:00pm","4:15pm","4:30pm","4:45pm","5:00pm","5:15pm","5:30pm","5:45pm",
    "6:00pm","6:15pm","6:30pm","6:45pm","7:00pm","7:15pm","7:30pm","7:45pm","8:00pm","8:15pm","8:30pm","8:45pm","9:00pm","9:15pm","9:30pm","9:45pm","10:00pm","10:15pm","10:30pm","10:45pm","11:00pm","11:15pm","11:30pm","11:45pm");
/*
  function calc_schedule_end($date,$hours) {
    $hrs = ceil($hours);

    $endtime = date("Y-m-d H:i:s", strtotime('+'.$hrs.' hours',strtotime($date)));
    // add 48 hours if it goes beyond 7a Saturday !

    $i=0;
    $sundayhrs = 0;
    while ($i < $hrs) {
      if(date("N", strtotime('+'.$i.' hours',strtotime($date))) == 6 && date("H", strtotime('+'.$i.' hours',strtotime($date))) >= 7) {
        $sundayhrs += 49;
        $i += 48;
        $hrs += 48;
      }
      $i++;
    }
    return date("Y-m-d H:i:s", strtotime('+'.$sundayhrs.' hours',strtotime($endtime)));
  }
*/
  function calc_schedule_end($date,$hrs,$sched_id=false,$conn=false) {
    if (!$conn)
      return;
    if($sched_id) {
      $q = "SELECT * 
        FROM schedule 
        JOIN orders ON sched_order_id = order_id 
        JOIN parts ON part_id = order_part_id
        JOIN quotes ON quote_id = part_quote_id 
        WHERE sched_id = $sched_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sched = mysqli_fetch_assoc($r);
      }

      $hrs = ceil($sched['sched_setup']>0?$sched['order_hours']+$sched['quote_setup']:$sched['order_hours']);
    } else {
      $hrs = ceil($hrs);
    }
    $endtime = date("Y-m-d H:i:s", strtotime('+'.$hrs.' hours',strtotime($date)));
    // add 48 hours if it goes beyond 7a Saturday !
//echo $date.'----('.$hrs.')-----'.$endtime;

    $i=0;
    $sundayhrs = 0;
    while ($i < $hrs) {
      if(date("N", strtotime('+'.$i.' hours',strtotime($date))) == 6 && date("H", strtotime('+'.$i.' hours',strtotime($date))) >= 7) {
//echo "in here";
        $sundayhrs += 49;
        $i += 48;
        $hrs += 48;
      }
      $i++;
    }
    return date("Y-m-d H:i:s", strtotime('+'.$sundayhrs.' hours',strtotime($endtime)));
  }



  function data_val($name, $rec, $type='', $edit=true, $date=false, $size=20, $class='', $cssid='', $placeholder='', $extras='',$css=false,$arr=false,$usertypes = false, $digits=false) {
    $fldname=$name;
    $action = $GLOBALS['action'];

    if($usertypes) { 
      if(!in_array($_SESSION['user']['user_ut_id'], $usertypes)) {
        $action = 'view';
      }
    }

    if($arr) {
      $fldname = $fldname.'[]';
    }
    if ($action == 'view' || (!$edit && $action != '' && $action != 'add') || $action==''){

      if(is_array($rec) || $rec=='') {
        if ($type == 'password'){
          return '**********';
        } elseif ($type == 'select-yes-no'){
          return (@$rec[$name] == 0) ? "No" : "Yes";
        } elseif ($type == 'currency'){
          if (isset($rec[$name]))
            return number_format(@$rec[$name],2);
          else
            return "";
        } elseif ($type == 'number'){
          $decimals = 0;
          if($digits) {
            $decimals = $digits;
          }
          $delineator = ',';
          if($extras == 'nocommas') {
            $delineator = '';
          }
          if (isset($rec[$name]))
            return number_format(@$rec[$name],$decimals,'.',$delineator);
          else
            return "";
        } elseif ($type == 'image'){
          return '<img class="'.$class.'" src="'.@$extras.@$rec[$name].'">';

        } elseif ($type == 'date'){
          if(@$rec[$name]=='') {
            return '';
          } elseif(nullDate(@$rec[$name],'n/j/Y')=='') {
            return "";
          } else {
            return date('n/j/y', strtotime(@$rec[$name]));
          }
        } elseif ($type == 'datetime'){
          if(@$rec[$name]=='') {
            return '';
          } elseif(nullDate(@$rec[$name],'n/j/Y')=='') {
            return '';
          } else {
            return date('n/j/y g:ia', strtotime(@$rec[$name]));
          }
        } elseif ($type == 'checkbox'){
          return (@$rec[$name] == 0) ? "No" : "Yes";
        } elseif ($type == 'url'){
          if (isset($rec[$name])) {
            if(stristr(@$rec[$name], "http")>-1) {
              return "<a href='".@$rec[$name]."' target='_blank'>".@$rec[$name]."</a>";
           } else {
              return "<a href='http://".@$rec[$name]."' target='_blank'>".@$rec[$name]."</a>";
           }
          } else {
            return "";
          }
        } elseif (is_array($type)){
          return @$type[@$rec[$name]];
        } elseif (stripos($name, 'email')) {
          return '<a href="mailto:'.@$rec[$name].'" target="_blank">'.@$rec[$name].'</a>';
        }
        return @$rec[$name];
      } else {
        return @$rec->$name;
      }
    }


    if(is_array($rec) || $rec=='') {
      if ($type == 'number'){
        $disabled='';
        if(!$edit) {
          $disabled='disabled';
        }
        $decimals = 0;
        if($digits) {
          $decimals = $digits;
        }
        $delineator = ',';
        if($extras == 'nocommas') {
          $delineator = '';
        }
        return "<input name='$fldname' type='number' class='$class' $extras $disabled value='".
          number_format(
            isset($rec[$name]) ? ((float)$rec[$name]??0) : 0,
            $decimals, 
            '.', 
            $delineator).
          "'>";
      } elseif ($type == 'password'){
        return "<input name='$fldname' type='password' $extras>";
      } elseif ($type == 'file' || $type == 'image'){
        return "<input name='$fldname' type='file'>";
      } elseif ($type == 'zip'){
        return "<input name='$fldname' class='zip' value=\"".str_replace('"', '&quot;', @$rec[$name])."\" placeholder='$placeholder' $extras>";
      } elseif ($type == 'textarea'){
        if($size!=20) {
          $tasize = $size;
        }
        return "<textarea name='$fldname' class='$class' style='width:" . @$tasize . "px;' $extras>".@$rec[$name]."</textarea>";
      } elseif ($type == 'select-yes-no'){
        $str = "<select name='$fldname' $extras><option value='0'";
        if (@$rec[$name] == 0){ $str .= " selected"; }
        $str .= ">No</option><option value='1'";
        if (@$rec[$name] == 1){ $str .= " selected"; }
        $str .= ">Yes</option></select>";
        return $str;
      } elseif ($type == 'checkbox'){
        $str = "<input type='checkbox' name='$fldname' $extras class='$class' ";
        if (@$rec[$name] == 1){ $str .= " checked"; }
        $str .= ">";
        return $str;
      } elseif ($type == 'select-state'){
        $stval = @$rec[$name]==''?'':@$rec[$name];
        $str = "<select name='$fldname' $extras class='form-control input-sm'>";
        foreach($GLOBALS['state_list'] as $k => $v) {
          $str .= "<option value=$k ";
          if($stval == $k || $stval == $v){ $str .= " selected"; }
          $str .= ">$v</option>";
        }
        $str .= "</select>";
        return $str;
      } elseif ($type == 'date'){
        if(strtotime($rec[$name]??0) <= strtotime('01/01/1970')) {
          if ($date){
            return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "' value=\"".date('m/d/Y', time())."\">";
          }
          return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "'>";
        } else {
          return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "' value=\"".date('m/d/Y', strtotime(@$rec[$name]))."\">";
        }
      } elseif (is_array($type)){
        $str = "<select name='$fldname' $extras class='$class'>
          <option value='0'></option>";
          foreach ($type as $k => $v){
            if ($v != '' || $k != ''){
              $sel = '';
              if ($k == @$rec[$name]) { $sel = " selected"; }
              $str .= "<option value='$k'$sel>$v</option>";
            }
          }
        return $str . "</select>";
      } elseif ($css != ''){
        return "<input type='text' name='$fldname' style='".$css."' class='$class' value=\"".str_replace('"', '&quot;', $rec[$name] ?? "")."\"  placeholder='$placeholder' $extras />";
      } elseif ($type=='number') {
        return "<input type='number' name='$fldname' value=\"".str_replace('"', '&quot;', $rec[$name] ?? "")."\" size='$size' placeholder='$placeholder' $extras class='$class' id='$cssid' />";
      }
      if($cssid!='') {
        $ret = "<input type='text' name='$fldname' value=\"".str_replace('"', '&quot;', $rec[$name] ?? "")."\" size='$size' placeholder='$placeholder' $extras class='$class' id='$cssid' />";
      } else {
        $ret = "<input type='text' name='$fldname' value=\"".str_replace('"', '&quot;', $rec[$name] ?? "")."\" size='$size' placeholder='$placeholder' $extras class='$class' />";
      }
    } else {
      if (is_array($type)){
        $str = "<select name='$fldname' $extras class='$class'>";
        foreach ($type as $k1 => $v1){
          if ($v1 != '' || $k1 != ''){
            $sel = '';
            if ($v1 == @$rec->$name) { $sel = " selected"; }
            $str .= "<option value='$v1' $sel>$v1</option>";
          }
        }
        $str .= "</select>";
        $ret = $str;
      } elseif($type=='text') {
        $ret = "<input name='$fldname' type='text' class='$class' $extras value='{$rec->$name}' placeholder='placeholder'>";
      } elseif($type=='textarea') {
        return "<textarea name='$fldname' class='$class' style='width:" . @$tasize . "px;' $extras>".@$rec->$name."</textarea>";
      }
    }
    return $ret;
  }


  function getCalcs($calcid, $type,$conn) {
    $calc = array();
    if($type=='qe') {
      $q = "SELECT * FROM quoteextras WHERE qe_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          if($rr["qe_costtype"]=='foot') {
            $t = number_format($rr["qe_unitperunit"] * $rr["qe_costperunit"],3);
            $calc = array("extra-sub"=>$t);
          } elseif($rr["qe_costtype"]=='unit') {
            if (isset($rr["qe_unitperunit"]) && $rr["qe_unitperunit"])
              $t = number_format($rr["qe_costperunit"] / $rr["qe_unitperunit"],3);
            else
              $t = 0;
            $calc = array("extra-sub"=>$t);
          } else {
            $t = number_format($rr["qe_unitperunit"] * $rr["qe_costperunit"],3);
            $calc = array("extra-sub"=>$t);
          }
        }
      }
    } elseif($type=='qs') {
      $q = "SELECT * FROM quotesecondaries WHERE qs_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          if($rr["qs_costtype"]=='foot') {
            $t = number_format($rr["qs_unitperunit"] * $rr["qs_costperunit"],3);
            $calc = array("sec-sub"=>$t);
          } elseif($rr["qs_costtype"]=='unit') {
            $t = number_format($rr["qs_costperunit"] / $rr["qs_unitperunit"],3);
            $calc = array("sec-sub"=>$t);
          } else {
            $t = number_format($rr["qs_unitperunit"] * $rr["qs_costperunit"],3);
            $calc = array("sec-sub"=>$t);
          }
        }
      }
    } elseif($type=='qp') {
      $ftmin=1000;
      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $ftm = getCalcs($row['qm_id'],'qm',$conn);
          
          if($ftm['ftmin']!='' && $ftm['ftmin'] > 0 && $ftm['ftmin']<$ftmin) {
            $ftmin = $ftm['ftmin'];
          }
        }
      }

      $q = "SELECT * FROM quotepackers WHERE qp_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc = array("qty"=>$rr['qp_quantity']);
          if($rr['qp_quantity']==1) {
            $calc = array("costft"=>0);
          } else {
            $calc = array("costft"=>(20*($rr['qp_quantity']-1))/60/$ftmin);
          }
        }
      }
    } elseif($type=='qp-all') {
      $q = "SELECT * FROM quotepackers WHERE qp_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc[] = $rr;
        }
      }
    } elseif($type=='qe-all') {
      if ($calcid) {
        $q = "SELECT * FROM quoteextras WHERE qe_quote_id = {$calcid}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $calc[] = $rr;
          }
        }
      }
    } elseif($type=='qs-all') {
      $q = "SELECT * FROM quotesecondaries WHERE qs_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc[] = $rr;
        }
      }
    } elseif($type=='qm-all') {
      if ($calcid) {
        $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$calcid}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $calc[] = $rr;
          }
        }
      }
    } elseif($type=='qmc-all') {
      if ($calcid) {
        $q = "SELECT * FROM quotematerials JOIN quotematerialcolors ON qmc_qm_id = qm_id WHERE qm_quote_id = {$calcid}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $calc[] = $rr;
          }
        }
      }
    } elseif($type=='qm') {
      $tot = 0;
      if ($calcid) {
        $q = "SELECT * FROM quotematerials WHERE qm_id = {$calcid}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $qid = $rr['qm_quote_id'];
          }
        }

        $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$qid}";

        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $tot = $tot + $rr['qm_grft'];
          }
        }

        $q = "SELECT * FROM quotematerials WHERE qm_id = $calcid";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $ftmin = $rr['qm_grft'] / 453.592;
            if ($ftmin != 0)
              $ftmin = $rr['qm_machspeed'] / $ftmin;
            else
              $ftmin = 0;
            $ftmin = number_format($ftmin/60,2);

            if ($tot != 0)
              $perc = number_format($rr['qm_grft']/$tot*100,2);
            else
              $perc = 0;
            $costpt = number_format($perc*$rr['qm_cost']/100,3);
            $calc = array('tot'=> $tot, 'ftmin' => $ftmin, 'perc' => $perc, 'costpt' => $costpt);
          }
        }
      }
    } elseif($type=='qmc') {
      $q = "SELECT * FROM quotematerialcolors WHERE qmc_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          if (($rr['qmc_ldr'] ?? 0) != 0) {
            $perc = number_format(100/$rr['qmc_ldr'],2);
          } else {
            $perc = '0.00';
          }
          $q = "SELECT * FROM quotematerials WHERE qm_id = {$rr['qmc_qm_id']}";
          $rrr = mysqli_query($conn,$q);
          if(mysqli_num_rows($rrr)>0) {
            while($rrrr = mysqli_fetch_assoc($rrr)) {
              $cost = $rrrr['qm_cost'];
              $qmid = $rrrr['qm_id'];
            }
          }
          $cc = getCalcs($qmid,'qm',$conn);
          $costpt = number_format($perc*$cc['perc']*$rr['qmc_cost']/10000,3);

          $calc = array('perc' => $perc, 'costpt' => $costpt);
        }
      }
    } else {
      $ptwt=$costpt=0;
      $ftmin=10000;
      $qmall = getCalcs($calcid,'qm-all',$conn);
      $qmcall = getCalcs($calcid,'qmc-all',$conn);
      $qeall = getCalcs($calcid,'qe-all',$conn);
      $qsall = getCalcs($calcid,'qs-all',$conn);
      $qpall = getCalcs($calcid,'qp-all',$conn);

      $qt = array();
      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $ptwt = $ptwt + $row['qm_grft'];
          $ftm = getCalcs($row['qm_id'],'qm',$conn);
          $qmid = $row['qm_id'];
          
          if($ftm['ftmin']!='' && $ftm['ftmin'] > 0 && $ftm['ftmin']<$ftmin) {
            $ftmin = $ftm['ftmin'];
          }
        }
      }
      

      $q = "SELECT * FROM quotes WHERE quote_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qt[] = $row;
        }
      }
      $tot=$costpt=$machcost=$t=$p=$c=0;

      foreach ($qmall as $k => $v) {
        $tot = $tot + $v['qm_grft'];
        $machcost = $machcost + $v['qm_machcost'];
      }

      foreach ($qmcall as $k => $v) {
        if($v['qmc_ldr']==0) {
          $v['qmc_ldr'] = 1;
        }
        $t = (100/$v['qmc_ldr']);
        foreach ($qmall as $l => $w) {
          if($v['qmc_qm_id']==$w['qm_id']) {
            $p = $w['qm_grft']/$tot;
          }
        }

        $c = $c + ($t*$v['qmc_cost']*$p/100);
      }

      foreach ($qmall as $k => $v) {
        if ($tot != 0)
          $costpt = $costpt + ($v['qm_grft']/$tot*$v['qm_cost']);
      }

      $costpt = $costpt+$c;

      $qet=0;
      foreach ($qeall as $k => $v) {
        if($v["qe_costtype"]=='foot') {
          $qet = $qet + number_format($v["qe_unitperunit"] * $v["qe_costperunit"],3);
        } elseif($v["qe_costtype"]=='unit') {
          if($v["qe_unitperunit"] > 0) {
            $qet = $qet + number_format($v["qe_costperunit"] / $v["qe_unitperunit"],3);
          }
        } else {
          $qet = $qet + number_format($v["qe_unitperunit"] * $v["qe_costperunit"],3);
        }
      }

      $qst=0;
      foreach ($qsall as $k => $v) {
        if($v["qs_costtype"]=='foot') {
          $qst = $qst + number_format($v["qs_unitperunit"] * $v["qs_costperunit"],3);
        } elseif($v["qs_costtype"]=='unit') {
          $qst = $qst + number_format($v["qs_costperunit"] / $v["qs_unitperunit"],3);
        } else {
          $qst = $qst + number_format($v["qs_unitperunit"] * $v["qs_costperunit"],3);
        }
      }

      if(@$qpall[0]['qp_quantity']<=1) {
        $qpcost=0;
      } else {
        $qpcost = (20*(@$qpall[0]['qp_quantity']-1)/60/$ftmin);
      }

      $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$calcid} AND ql_deletedate IS NULL ORDER BY ql_length";
      $rr = mysqli_query($conn,$q);

      if($GLOBALS['page']!='parts') {
        $lenary=array(12);
      } else {
        $lenary=array();
      }

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $lenary[]=$rrow['ql_length'];
        }
      }
//var_dump($lenary);

      $calcs = array();

      foreach ($lenary as $k => $v) {
        $v = (float)$v;

        $calc['ptwt']=$ptwt;
//echo $v;
        $ptwttot = $ptwt/12*$v;
        if($ptwttot==0) {
          $ptwttot=1;
        }
        $frac = 12 / $v;
        $calc['ftmin']=$ftmin;
        $ptmin = $ftmin*$frac;
//echo $calc['ptmin'];
        $pthr = $ptmin*60;
        $lbshr = $ptmin*60/(453.592/@$ptwttot);
//echo $v . ' ' . $frac . ' ' . $ftmin . ' ' . $ptmin . ' ' . $pthr . ' ' . $ptwt . ' ' . $ptwttot . ' ' . $lbshr . '<br>';

        $calc['lbshr']=number_format($lbshr,2);

        $calc['lengths']["$v"]['length'] = $v;
        $calc['lengths']["$v"]['ptwttot'] = $ptwttot;
        $calc['lengths']["$v"]['pthr']=number_format($pthr,2);
        $calc['lengths']["$v"]['ptmin']=$ptmin;
 
        $q = "SELECT DISTINCT qq_id, qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$calcid} ORDER BY qq_quantity";
        $rq = mysqli_query($conn,$q);
        if(mysqli_num_rows($rq)>0) {
          $i=0;
          while($rqrow = mysqli_fetch_assoc($rq)) {
//            if($qt[0]['quote_qty'.$i]!=0) {
            $qty = 'qty'.$i; 

            $calc['lengths']["$v"]['quantities'][$i]['qq_id'] = $rqrow['qq_id'];

            //$calc['lengths']["$v"]['quantities'][$i]['qq_id'] = $rqrow['qq_id'];
            $calc['lengths']["$v"]['quantities'][$i]['qtycalc'] = $rqrow['qq_quantity']/$v*12;

            $calc['lengths']["$v"]['quantities'][$i]['ptwt'] = $ptwttot;

            $calc['lengths']["$v"]['quantities'][$i]['lbs'] = $ptwttot*$calc['lengths']["$v"]['quantities'][$i]['qtycalc']/1000*2.20462;
            $calc['lengths']["$v"]['quantities'][$i]['ftmin'] = $ftmin;
            $calc['lengths']["$v"]['quantities'][$i]['tothr'] = (float)$calc['lengths']["$v"]['quantities'][$i]['lbs']/(float)$calc['lbshr'];

            $calc['lengths']["$v"]['quantities'][$i]['plastic'] = $calc['lengths']["$v"]['quantities'][$i]['lbs']*$costpt;
//              $calc['lengths']["$v"]['quantities'][$i]['extra'] = $qet*$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];
            $calc['lengths']["$v"]['quantities'][$i]['extra'] = $qet*$rqrow['qq_quantity'];
//              $calc['lengths']["$v"]['quantities'][$i]['sec'] = $qst*$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];
            $calc['lengths']["$v"]['quantities'][$i]['sec'] = $qst*$rqrow['qq_quantity'];
//echo $qpcost .'<br>';
            $calc['lengths']["$v"]['quantities'][$i]['pack'] = $qpcost*$rqrow['qq_quantity'];

            $calc['lengths']["$v"]['quantities'][$i]['machcost'] = (float)$calc['lengths']["$v"]['quantities'][$i]['lbs']/(float)$calc['lbshr']*$qt[0]['quote_directmachine'];
            $calc['lengths']["$v"]['quantities'][$i]['setup'] = @$qt[0]['quote_setup']*$qt[0]['quote_directmachine'];
            $calc['lengths']["$v"]['quantities'][$i]['extramach'] = $machcost * $calc['lengths']["$v"]['quantities'][$i]['tothr'];

            $calc['lengths']["$v"]['quantities'][$i]['operating'] = $calc['lengths']["$v"]['quantities'][$i]['machcost'] + $calc['lengths']["$v"]['quantities'][$i]['setup'] + $calc['lengths']["$v"]['quantities'][$i]['extramach'];
            $calc['lengths']["$v"]['quantities'][$i]['direct'] = $calc['lengths']["$v"]['quantities'][$i]['plastic']+$calc['lengths']["$v"]['quantities'][$i]['extra']+$calc['lengths']["$v"]['quantities'][$i]['sec']+$calc['lengths']["$v"]['quantities'][$i]['pack'];
            $calc['lengths']["$v"]['quantities'][$i]['totalcost'] = $calc['lengths']["$v"]['quantities'][$i]['direct']+$calc['lengths']["$v"]['quantities'][$i]['operating'];

            $calc['lengths']["$v"]['quantities'][$i]['pricee'] = $calc['lengths']["$v"]['quantities'][$i]['totalcost']/$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];

            $calc['lengths']["$v"]['quantities'][$i]['costft'] = $calc['lengths']["$v"]['quantities'][$i]['pricee']/$v*12;
            $calc['lengths']["$v"]['quantities'][$i]['addsetup'] = $calc['lengths']["$v"]['quantities'][$i]['tothr']*.1;

            $calc['lengths']["$v"]['quantities'][$i]['amorttot'] = $qt[0]['quote_directmachine']*16;
            $calc['lengths']["$v"]['quantities'][$i]['amort'] = $calc['lengths']["$v"]['quantities'][$i]['amorttot']/$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];

            $calc['lengths']["$v"]['quantities'][$i]['salessub'] = $calc['lengths']["$v"]['quantities'][$i]['amort'] + $calc['lengths']["$v"]['quantities'][$i]['pricee'];
            
            $calc['lengths']["$v"]['quantities'][$i]['mach'] = (($calc['lengths']["$v"]['quantities'][$i]['machcost']+$calc['lengths']["$v"]['quantities'][$i]['setup'])/$calc['lengths']["$v"]['quantities'][$i]['qtycalc'])+(($calc['lengths']["$v"]['quantities'][$i]['addsetup']*56)/$calc['lengths']["$v"]['quantities'][$i]['qtycalc']);

            $calc['lengths']["$v"]['quantities'][$i]['salesprice'] = ($calc['lengths']["$v"]['quantities'][$i]['mach']/((100-$rqrow['qq_gm'])/100))+($calc['lengths']["$v"]['quantities'][$i]['pricee']-$calc['lengths']["$v"]['quantities'][$i]['mach']);

            $operating_each = $calc['lengths']["$v"]['quantities'][$i]['operating']/$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];
            $direct_each = $calc['lengths']["$v"]['quantities'][$i]['direct']/$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];

            $calc['lengths']["$v"]['quantities'][$i]['salesprice'] = ($operating_each / ((100 - $rqrow['qq_gm'])/100) ) + $direct_each;

// ?              $calc['lengths']["$v"]['quantities'][$i]['pricem'] = $calc['lengths']["$v"]['quantities'][$i]['salesprice']/$v*12;
            $calc['lengths']["$v"]['quantities'][$i]['pricem'] = $calc['lengths']["$v"]['quantities'][$i]['pricee']/$v*12;

//            $calc['lengths']["$v"]['quantities'][$i]['gm'] = ($calc['lengths']["$v"]['quantities'][$i]['salesprice']-$calc['lengths']["$v"]['quantities'][$i]['salessub'])*$calc['lengths']["$v"]['quantities'][$i]['qtycalc'];
            $calc['lengths']["$v"]['quantities'][$i]['gm'] = ($calc['lengths']["$v"]['quantities'][$i]['salesprice']*$calc['lengths']["$v"]['quantities'][$i]['qtycalc']-$calc['lengths']["$v"]['quantities'][$i]['totalcost']);

//            $calc['lengths']["$v"]['quantities'][$i]['gmp'] = ($calc['lengths']["$v"]['quantities'][$i]['salesprice']-$calc['lengths']["$v"]['quantities'][$i]['salessub'])/$calc['lengths']["$v"]['quantities'][$i]['salesprice'];
//(salesprice-salessub)/salesprice*100
            $calc['lengths']["$v"]['quantities'][$i]['gmp'] = ($calc['lengths']["$v"]['quantities'][$i]['salesprice']-$calc['lengths']["$v"]['quantities'][$i]['pricee'])/$calc['lengths']["$v"]['quantities'][$i]['salesprice'];
//            }

            $i++;
          }


        }
      }
     
    }

    return $calc;
  }


  function listCategories($wppl_id,$conn,$type=false) {
    if($type=="array") {
      $q = "SELECT * FROM wp_category WHERE wpcat_deletedate IS NULL ORDER BY wpcat_sort";
      $rr = mysqli_query($conn,$q);
      $ret = array();
      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $ret[$rrow['wpcat_id']] = $rrow['wpcat_code'] . ' - ' . $rrow['wpcat_name'];
        }
      }
    } else {
      $ret = '<select data-id="' . $wppl_id . '" data-detail="category" name="wpcat_id" class="form-control"><option value="0"></option>';

      if($wppl_id > 0) {
        $q = "SELECT wppl_wpcat_id FROM wp_productlines WHERE wppl_id = $wppl_id";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }
      }

      $q = "SELECT * FROM wp_category WHERE wpcat_deletedate IS NULL ORDER BY wpcat_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wpcat_id']==@$row['wppl_wpcat_id']) {
            $checked = 'selected';
          }
          $ret .= '<option value="' . $rrow['wpcat_id'] . '" ' . $checked . '> ' . $rrow['wpcat_code'] . ' - ' . $rrow['wpcat_name'] . '</option>';
        }
      }
      $ret .= "</select>";    
    }
    return $ret;
  }

  function listCat2($wppl_id,$conn,$type=false) {
    if($type=="array") {
      $q = "SELECT * FROM wp_cat2 WHERE wpcat2_deletedate IS NULL ORDER BY wpcat2_sort";
      $rr = mysqli_query($conn,$q);
      $ret = array();
      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $ret[$rrow['wpcat2_id']] = $rrow['wpcat2_code'] . ' - ' . $rrow['wpcat2_name'];
        }
      }
    } else {

      $ret = '<select data-id="' . $wppl_id . '" data-detail="cat2" name="wpcat2_id" class="form-control"><option value="0"></option>';
      if($wppl_id>0) {
        $q = "SELECT wppl_wpcat2_id FROM wp_productlines WHERE wppl_id = $wppl_id";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }      
      }

      $q = "SELECT * FROM wp_cat2 WHERE wpcat2_deletedate IS NULL ORDER BY wpcat2_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wpcat2_id']==@$row['wppl_wpcat2_id']) {
            $checked = 'selected';
          }
          $ret .= '<option value="' . $rrow['wpcat2_id'] . '" ' . $checked . '> ' . $rrow['wpcat2_code'] . ' - ' . $rrow['wpcat2_name'] . '</option>';
        }
      }
      $ret .= "</select>";
    }
    return $ret;
  }

  function listCat3($wppl_id,$conn,$type=false) {
    if($type=="array") {
      $q = "SELECT * FROM wp_cat3 WHERE wpcat3_deletedate IS NULL ORDER BY wpcat3_sort";
      $rr = mysqli_query($conn,$q);
      $ret = array();
      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $ret[$rrow['wpcat3_id']] = $rrow['wpcat3_code'] . ' - ' . $rrow['wpcat3_name'];
        }
      }
    } else {
      $ret = '<select data-id="' . $wppl_id . '" data-detail="cat3" name="wpcat3_id" class="form-control"><option value="0"></option>';
      if($wppl_id>0) {
        $q = "SELECT wppl_wpcat3_id FROM wp_productlines WHERE wppl_id = $wppl_id";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }      
      }

      $q = "SELECT * FROM wp_cat3 WHERE wpcat3_deletedate IS NULL ORDER BY wpcat3_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wpcat3_id']==@$row['wppl_wpcat3_id']) {
            $checked = 'selected';
          }
          $ret .= '<option value="' . $rrow['wpcat3_id'] . '" ' . $checked . '> ' . $rrow['wpcat3_code'] . ' - ' . $rrow['wpcat3_name'] . '</option>';
        }
      }
      $ret .= "</select>";
    }
    return $ret;
  }

  function listUsers($user_id, $conn) {
    $ret = array();
    $q = "SELECT * FROM users WHERE user_deletedate IS NULL ORDER BY user_first, user_last";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $ret[$row['user_id']] = $row['user_first'] . ' ' . $row['user_last'];
      }
    }
    return $ret;
  }

  function getUserName($user_id, $conn) {
    $ret = '';
    if($user_id == 0) {
      return '';
    }
    $q = "SELECT * FROM users WHERE user_id = $user_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }
    return $row['user_first'].' '.$row['user_last'];

  }
  function getUsers($user_id, $conn) {
    $ret = '';
    $q = "SELECT * FROM users WHERE user_lists > 0 AND user_deletedate IS NULL ORDER BY user_first, user_last";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $ret = '<select name="user_id" class="form-control">';
      while($row = mysqli_fetch_assoc($r)) {
        $sel = $_SESSION['user']['user_id'] == $row['user_id'] ? 'selected' : '';
        $ret .= '<option value="' . $row['user_id'] . '" '.$sel.'>' . $row['user_first'] . ' ' . $row['user_last'] . '</option>';
      }
      $ret .= '</select>';
    }
    return $ret;
  }

  function getActions($conn) {
    $ret = '';
    $q = "SELECT * FROM wp_leads_action_types ORDER BY action_sort,action_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $ret = '<select name="action_id" class="form-control">';
      while($row = mysqli_fetch_assoc($r)) {
        $ret .= '<option value="' . $row['action_id'] . '">' . $row['action_title'] . '</option>';
      }
      $ret .= '</select>';
    }
    return $ret;
  }

  function getNoteTypes($conn) {
    $ret = '';
    $q = "SELECT * FROM wp_leads_note_types ORDER BY lnt_sort,lnt_title";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $ret = '<select name="lnt_id" class="form-control" class="notetype">';
      while($row = mysqli_fetch_assoc($r)) {
        $ret .= '<option value="' . $row['lnt_id'] . '">' . $row['lnt_title'] . '</option>';
      }
      $ret .= '</select>';
    }
    return $ret;
  }

  function updateQuoteValue($id,$conn) {
    $totals = getQuoteTotals($id,$conn);

    $val = 0;
    if (is_array($totals) && isset($totals['grandtotal'])) {
      $val = $totals['grandtotal'];
    }
    if (!is_numeric($val)) {
      $val = 0;
    }


    $q = "UPDATE wp_quotes SET wpq_value = $val WHERE wpq_id = $id";
    $rr = mysqli_query($conn,$q);
  }

  function listSeries($wppl_id,$conn,$type="product",$expanded=false,$navfilter=true) {
    if($type=="product") {
      $seriesfilter='';
      if($navfilter) {
        $seriesfilter = "seriesfilter";
      }
      $ret = '<select data-id="' . $wppl_id . '" data-detail="series" name="wp_id" class="form-control ' . $seriesfilter . '"><option value="0"></option>';
      if($wppl_id>0) {
        $q = "SELECT wppl_wp_id FROM wp_productlines WHERE wppl_id = $wppl_id";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }      
      }

      $q = "SELECT DISTINCT * FROM wp_series ORDER BY wp_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wp_id']==@$row['wppl_wp_id'] || (isset($_GET['series']) && $_GET['series']==$rrow['wp_id'])) {
            $checked = 'selected';
          }
          if($expanded) {
            $n = $rrow['wp_name'] .' - ' . $rrow['wp_description'];
          } else {
            $n = $rrow['wp_name'];
          }
          $ret .= '<option value="' . $rrow['wp_id'] . '" ' . $checked . '> ' . $n . '</option>';
        }
      }
      $ret .= "</select>";
    } else {
      $ret = '<select data-id="' . $wppl_id . '" data-detail="series" name="wp_id" class="form-control"><option value="0"></option>';
      if($wppl_id>0) {
        $q = "SELECT wpk_wp_id FROM wp_kits WHERE wpk_id = $wppl_id";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }      
      }

      $q = "SELECT DISTINCT * FROM wp_series ORDER BY wp_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wp_id']==@$row['wpk_wp_id']) {
            $checked = 'selected';
          }
          $ret .= '<option value="' . $rrow['wp_id'] . '" ' . $checked . '> ' . $rrow['wp_name'] .' - ' . $rrow['wp_description'] . '</option>';
        }
      }
      $ret .= "</select>";
    }
    return $ret;
  }


  function listColors($wppl_id,$conn) {
    $ret = '<ul class="detaillist" data-id="' . $wppl_id . '" data-detail="color">';

    $q = "SELECT wppld_colors, wppld_colorpalette FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }
    if (isset($row['wppld_colorpalette']))
      $palettes = explode(",",@$row['wppld_colorpalette']);
    else
      $palettes = [];

      if (isset($row['wppld_colors']))
    $colors = explode(",", @$row['wppld_colors']);
  else
  $colors = [];

    $q = "SELECT DISTINCT wpc_palette FROM wp_colors WHERE wpc_deletedate IS NULL ORDER BY wpc_palette";
    $r1 = mysqli_query($conn,$q);
    if(mysqli_num_rows($r1)>0) {
      while($roww = mysqli_fetch_assoc($r1)) {
        if($roww['wpc_palette']=='') {
          $palette = 'Unspecified';
        } else {
          $palette = $roww['wpc_palette'];
        }
        $ret .= '<li class="paletteheader"><span class="paletteheadertext">Palette ' . $palette . '</span>';
        if($GLOBALS['action']!='view') {
          if(in_array($palette, $palettes)) {
            $ret .= ' <span class="unselect-palette palette-selector" style="font-size:.7em;cursor:pointer" data-name="' . $palette . '" data-id="' . $wppl_id . '">(unlink palette)</span>';
          } else {
            $ret .= ' <span class="select-palette palette-selector" style="font-size:.7em;cursor:pointer" data-name="' . $palette . '" data-id="' . $wppl_id . '">(link palette)</span>';
          }
        }
        $ret .= '</li>';
        $q = "SELECT * FROM wp_colors WHERE wpc_palette = '{$roww['wpc_palette']}' AND wpc_deletedate IS NULL ORDER BY wpc_sort";
        $rr = mysqli_query($conn,$q);

        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $checked = '';
            $bold=array();
            if(in_array($rrow['wpc_id'], $colors)) {
              $checked = 'checked';
            }
            if($rrow['wpc_premium']==1) {
              $bold=array('<b>','</b>');
            }
            if($GLOBALS['action']=='view') {
              if($checked!='') {
                $ret .= '<li class="block">&bull; ' . @$bold[0] . $rrow['wpc_code'] . ' - ' . $rrow['wpc_name'] . @$bold[1] . '</li>';
              }
            } else {
              $ret .= '<li><label><input type="checkbox" data-palette="' . $palette . '" class="detail-upd" name="wpd_colors[]" value="' . $rrow['wpc_id'] . '" ' . $checked . '> ' . @$bold[0] . $rrow['wpc_code'] . ' - ' . $rrow['wpc_name'] . @$bold[1] . '</label></li>';
            }
          }
        }
        
      }
    }


    $ret .= "</ul>";
    echo $ret;
  }

  function listWidths($wppl_id,$conn,$type=false) {
    if($type=="array") {
      $q = "SELECT * FROM wp_widths WHERE wpw_deletedate IS NULL ORDER BY wpw_sort";
      $rr = mysqli_query($conn,$q);
      $ret = array();
      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $ret[$rrow['wpw_id']] = $rrow['wpw_code'] . ' - ' . $rrow['wpw_name'];
        }
      }
    } else {
      $ret = '<select data-id="' . $wppl_id . '" data-detail="widths" name="wpw_id" class="form-control"><option value="0"></option>';
      if($wppl_id>0) {
        $q = "SELECT wppl_wpw_id FROM wp_productlines WHERE wppl_id = $wppl_id";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
        }      
      }

      $q = "SELECT * FROM wp_widths WHERE wpw_deletedate IS NULL ORDER BY wpw_sort";
      $rr = mysqli_query($conn,$q);

      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          $checked = '';
          if($rrow['wpw_id']==@$row['wppl_wpw_id']) {
            $checked = 'selected';
          }
          $ret .= '<option value="' . $rrow['wpw_id'] . '" ' . $checked . '> ' . $rrow['wpw_code'] . ' - ' . $rrow['wpw_name'] .'</option>';
        }
      }
      $ret .= "</select>";
    }

    return $ret;
  }

  function listLengths($wppl_id,$conn) {
    $ret = '<ul class="detaillist" data-id="' . $wppl_id . '" data-detail="length">';
    $q = "SELECT wppld_lengths FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }

    if (isset($row['wppld_lengths']))
      $colors = explode(",", @$row['wppld_lengths']);
    else
      $colors = [];

    $q = "SELECT * FROM wp_lengths WHERE wpl_deletedate IS NULL ORDER BY wpl_feet, wpl_inches";
    $rr = mysqli_query($conn,$q);

    if(mysqli_num_rows($rr)>0) {
      while($rrow = mysqli_fetch_assoc($rr)) {
        $checked = '';
        if(in_array($rrow['wpl_id'], $colors)) {
          $checked = 'checked';
        }
        $len='';
        if($rrow['wpl_feet']>0) {
          $len .= (float)$rrow['wpl_feet'].' ft';
        }
        if($rrow['wpl_inches']>0) {
          $len .= ' '.(float)$rrow['wpl_inches'].' in';
        }
        if($rrow['wpl_inches']==0 && $rrow['wpl_feet']==0) {
          $len .= '0 ft 0 in';
        }

        if($GLOBALS['action']=='view') {
          if($checked!='') {
            $ret .= '<li class="block">&bull; ' . $len . '</li>';
          }
        } else {
          $ret .= '<li><label><input type="checkbox" class="detail-upd" name="wpd_lengths[]" value="' . $rrow['wpl_id'] . '" ' . $checked . '> ' . $len . '</label></li>';
        }
      }
    }
    $ret .= "</ul>";
    echo $ret;
  }

  function listHardware($wppl_id,$conn) {
    $ret = '<ul class="detaillist" data-id="' . $wppl_id . '" data-detail="hardware">';
    $q = "SELECT wppld_hardware FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }

    if (isset($row['wppld_hardware']))
    $colors = explode(",", @$row['wppld_hardware']);
  else
  $colors = [];

    $q = "SELECT * FROM wp_hardware WHERE wph_deletedate IS NULL ORDER BY wph_sort";
    $rr = mysqli_query($conn,$q);

    if(mysqli_num_rows($rr)>0) {
      while($rrow = mysqli_fetch_assoc($rr)) {
        $checked = '';
        if(in_array($rrow['wph_id'], $colors)) {
          $checked = 'checked';
        }
        if($GLOBALS['action']=='view') {
          if($checked!='') {
            $ret .= '<li class="block">&bull; ' . $rrow['wph_name'] . '</li>';
          }
        } else {
          $ret .= '<li><label><input type="checkbox" class="detail-upd" name="wpd_hardware[]" value="' . $rrow['wph_id'] . '" ' . $checked . '> ' . $rrow['wph_name'] . '</label></li>';
        }
      }
    }
    $ret .= "</ul>";
    echo $ret;
  }

  function listProductLines($wpk_id,$conn) {

    $ret = '<select data-id="' . $wpk_id . '" data-detail="productlines" name="wppl_id" class="form-control productselect"><option value="0">-- Products --</option>';

    $q = "SELECT * 
      FROM wp_productlines 
      LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
      LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
      LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
      LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
      LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
      WHERE wppl_deletedate IS NULL 
      ORDER BY wp_sort, wppl_sort";
    $rr = mysqli_query($conn,$q);

    if(mysqli_num_rows($rr)>0) {
      while($rrow = mysqli_fetch_assoc($rr)) {
        $ltype = $rrow['wppl_lengthtype']==1?'foot':'piece';
        $ret .= '<option value="' . $rrow['wppl_id'] . '" data-type="' . $ltype . '">' . $rrow['wp_name'] . '- ' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . ' - ' . $rrow['wppl_name'] .'</option>';
      }
    }

    $ret .= "</select>";

    return $ret;
  }

  function listKits($wpk_id,$conn) {

    $ret = '<select data-id="' . $wpk_id . '" data-detail="productkits" name="wpk_id-sel" class="form-control"><option value="0">-- Kits --</option>';

    $q = "SELECT * 
      FROM wp_kits
      WHERE wpk_deletedate IS NULL 
      AND wpk_id != $wpk_id
      AND NOT EXISTS (SELECT *
        FROM wp_kit_assign
        WHERE wpka_wpk_id2 = wpk_id
        AND wpka_wpk_id = $wpk_id)
      ORDER BY wpk_sort";
    $rr = mysqli_query($conn,$q);
//echo $q;
    if(mysqli_num_rows($rr)>0) {
      while($rrow = mysqli_fetch_assoc($rr)) {
        $ret .= '<option value="' . $rrow['wpk_id'] . '">' . $rrow['wpk_name'] . '</option>';
      }
    }

    $ret .= "</select>";

    return $ret;
  }

  function seriesArray($conn) {
    $q = "SELECT * FROM wp_series ORDER BY wp_sort";
    $rr = mysqli_query($conn,$q);

    $ret = array();

    if(mysqli_num_rows($rr)>0) {
      while($row = mysqli_fetch_assoc($rr)) {
        $ret[$row['wp_id']] = $row['wp_name'];
      }
    }
//var_dump($ret);
    return $ret;
  }


  function getKitCost($wpk_id,$conn,$client_id=false,$wpqi_id=false) {
    $gtcosttotal = array();

    $gtcosttotal[] = getKitCostItem($wpk_id,$conn,$client_id,@$wpqi_id,1);
//print_r($gtcosttotal);
    $gtbase=$gtretail=$gtcurrprice=$gtretailkit=$gtbaseorig=$gtretailorig=$gtcurrpriceorig=$gtretailkitorig=0;
    $i = 0;
    foreach ($gtcosttotal[0] as $key => $value) {
      if($key==='kitsubcost') {
        $gtbase = $gtbase + $value['base'];
        $gtretail = $gtretail + $value['retail'];
        $gtcurrprice = $gtcurrprice + $value['currprice'];
        $gtretailkit = $gtretailkit + $value['retailkit'];

        $gtbaseorig = $gtbase + $value['baseorig'];
        $gtretailorig = $gtretailorig + $value['retailorig'];
        $gtcurrpriceorig = $gtcurrpriceorig + $value['currpriceorig'];
        $gtretailkitorig = $gtretailkitorig + $value['retailkitorig'];
      } elseif(is_array($value)) {
        $i++;
        foreach ($value as $k2 => $v2) {
          if($k2==='kitsubcost') {
            $gtbase = $gtbase + $v2['base'];
            $gtretail = $gtretail + $v2['retail'];
            $gtcurrprice = $gtcurrprice + $v2['currprice'];
            $gtretailkit = $gtretailkit + $v2['retailkit'];

            $gtbaseorig = $gtbaseorig + $v2['baseorig'];
            $gtretailorig = $gtretailorig + $v2['retailorig'];
            $gtcurrpriceorig = $gtcurrpriceorig + $v2['currpriceorig'];
            $gtretailkitorig = $gtretailkitorig + $v2['retailkitorig'];
          } elseif(is_array($v2)) {
            foreach ($v2 as $k3 => $v3) {
              if($k3==='kitsubcost') {
                $gtbase = $gtbase + $v3['base'];
                $gtretail = $gtretail + $v3['retail'];
                $gtcurrprice = $gtcurrprice + $v3['currprice'];
                $gtretailkit = $gtretailkit + $v3['retailkit'];

                $gtbaseorig = $gtbaseorig + $v3['baseorig'];
                $gtretailorig = $gtretailorig + $v3['retailorig'];
                $gtcurrpriceorig = $gtcurrpriceorig + $v3['currpriceorig'];
                $gtretailkitorig = $gtretailkitorig + $v3['retailkitorig'];

              }
            }
          }

        }
      }
    }


    $gtcosttotal['kitcost'] = array(
      "items"=>$i, 
      "base"=>$gtbase, 
      "retail"=>$gtretail, 
      'currprice'=>$gtcurrprice, 
      'retailkit' => $gtretailkit,

      "baseorig"=>$gtbaseorig, 
      "retailorig"=>$gtretailorig, 
      'currpriceorig'=>$gtcurrpriceorig, 
      'retailkitorig' => $gtretailkitorig
    );
//print_r($gtcosttotal);
    return $gtcosttotal;
  }

  function getKitCostItem($wpk_id,$conn,$client_id=false,$wpqi_id=false,$topqty=0) {
    $gtcost = array();
//echo $topqty.'<br>';
    $q = "SELECT * FROM wp_kits WHERE wpk_id = $wpk_id";
    $r = mysqli_query($conn,$q);

    $row = mysqli_fetch_assoc($r);
    $kitmarkup = $row['wpk_markup'];
//echo $wpqi_id.',';

    $top_wpk_id = 0;
    if($wpqi_id) {
      $q = "SELECT * FROM wp_quote_items WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      $wpqirow = mysqli_fetch_assoc($r);
      $top_wpk_id = $wpqirow['wpqi_wpk_id'];
    }

    $q = "SELECT * 
      FROM wp_kits 
      JOIN wp_kit_assign ON wpka_wpk_id = wpk_id
      JOIN wp_productlines ON wppl_id = wpka_wppl_id
      LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
      LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
      LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
      LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
      LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
      LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id";
    if($wpqi_id) {
      $q .= " LEFT OUTER JOIN wp_quote_items ON wpqi_refid = $wpqi_id
        AND wpqi_wppl_id = wppl_id";
    }
    $q .= " WHERE wpk_id = {$wpk_id}";
    $r = mysqli_query($conn,$q);
//echo $q;
    $cost = $grandbase = $grandretail = $grandcurrent = $costorig = $grandbaseorig = $grandretailorig = $grandcurrentorig = 0;

    if(mysqli_num_rows($r)>0) {
      while($roww = mysqli_fetch_assoc($r)) {
        if($wpqi_id) {
//echo 'LOPP-' . $wpqi_id . '<br>';
          $cost = get_cost($roww['wpqi_cost'], $roww['wpcat2_code'], $roww['wppl_weight'],$conn);
          $markupamt = $roww['wpqi_markup'];

          $costorig = get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn);
          $markupamtorig = $roww['wppl_markup'];
        } else {
          $cost = get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn);
          $markupamt = $roww['wppl_markup'];

          $costorig = get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn);
          $markupamtorig = $roww['wppl_markup'];
        }
        $markup = $markupamt>0 && $cost>0?number_format((1+$markupamt/100) * $cost,3):$cost;
        $discount = $roww['wppl_maxdiscount']>0 && $markup>0?number_format((1+$markupamt/100) * $cost - (1+$markupamt/100) * $cost*$roww['wppl_maxdiscount']/100,3):$cost;

        $markuporig = $markupamtorig>0 && $costorig>0?number_format((1+$markupamtorig/100) * $costorig,3):$costorig;
        $discountorig = $roww['wppl_maxdiscount']>0 && $markuporig>0?number_format((1+$markupamtorig/100) * $costorig - (1+$markupamtorig/100) * $costorig*$roww['wppl_maxdiscount']/100,3):$costorig;

        $upcharge = 0;

        if(@$roww['wpqi_premium']>0) {
          $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
          $rr = mysqli_query($conn,$q);
          $rrow = mysqli_fetch_assoc($rr);
          $upcharge = $rrow['option_valuedec'];
        }
//echo $markup . '<br>';
        $markup = $markup * (1+$upcharge/100);
        $markuporig = $markuporig * (1+$upcharge/100);

        $curr = $markup;
        $currorig = $markuporig;
        if($client_id) {
          if($wpqi_id) {
            $curr = getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn, $roww['wpqi_id'])==''?$markup:getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn, $roww['wpqi_id']);
            $currorig = getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn)==''?$markuporig:getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn);
          } else {
            $curr = getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn)==''?$markup:getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn);
            $currorig = getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn)==''?$markuporig:getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn);
          }
        }

        $curr = $curr * (1+$upcharge/100);
        $currorig = $currorig * (1+$upcharge/100);


        $tcost = $markup * $roww['wpka_quantity'];
        $tcostorig = $markuporig * $roww['wpka_quantity'];

        $len = '';
        if($roww['wpka_wpl_id']!='' && $roww['wpka_wpl_id']>0) {
          $in = 0;

          if($roww['wpl_feet']==0 && $roww['wpl_inches']==0) {
            $in = 12;
          }

          if(@$roww['wpl_feet']>0) {
            $in = $roww['wpl_feet']*12;
            $len .= (float)$roww['wpl_feet'].' ft';
          }
          if(@$roww['wpl_inches']>0) {
            $in = $in + $roww['wpl_inches'];
            $len .= ' '.(float)$roww['wpl_inches'].' in';
          }

//echo $roww['wppl_cost']*$roww['wpka_quantity']*$in/12 . '<br>';
//echo $roww['wppl_name'].'-'.($roww['wpka_quantity'] * $topqty*$in/12).'<br>';
          $grandbase = $grandbase + ($cost*$roww['wpka_quantity']*$in/12)*$topqty;
          $grandretail = $grandretail + ($tcost*$in/12)*$topqty;
          $grandcurrent = $grandcurrent + (($curr * $roww['wpka_quantity'])*$in/12)*$topqty;

          $grandbaseorig = $grandbaseorig + ($costorig*$roww['wpka_quantity']*$in/12)*$topqty;
          $grandretailorig = $grandretailorig + ($tcostorig*$in/12)*$topqty;
          $grandcurrentorig = $grandcurrentorig + (($currorig * $roww['wpka_quantity'])*$in/12)*$topqty;

        } else {
          $grandbase = $grandbase + ($cost*$roww['wpka_quantity'])*$topqty;
          $grandretail = $grandretail + ($tcost)*$topqty;
          $grandcurrent = $grandcurrent + (($curr * $roww['wpka_quantity'])*$topqty);

          $grandbaseorig = $grandbaseorig + ($costorig*$roww['wpka_quantity'])*$topqty;
          $grandretailorig = $grandretailorig + ($tcostorig)*$topqty;
          $grandcurrentorig = $grandcurrentorig + (($currorig * $roww['wpka_quantity'])*$topqty);
        }
//echo 'SDF'.$cost;

        $gtcost[] = array(
          "id" => $roww['wppl_id'], 
          "series" => $roww['wp_name'], 
          "name" => $roww['wppl_name'], 
          'quantity'=>$roww['wpka_quantity'],
          'cost' => $cost * (1+$upcharge/100), 
          'markup'=>$markupamt * (1+$upcharge/100),
          'origcost'=>get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn),
          'origmarkup'=>$roww['wppl_markup'],
          'discount'=>$roww['wppl_maxdiscount'],
          'retail'=>$markup, 
          'minprice'=>$discount,
          'currprice'=>$curr,
          'wpqi_id'=>@$wpqi_id
        );
//print_r($gtcost);
      }
    }

    $q = "SELECT * 
      FROM wp_kits
      JOIN wp_kit_assign ON wpka_wpk_id2 = wpk_id
      WHERE wpka_wpk_id = $wpk_id";
    $r = mysqli_query($conn,$q);
    $kitqty = 1;
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM wp_quote_items WHERE wpqi_wpk_id = {$row2['wpk_id']}";
        if(@$wpqi_id) {
          $q .= " AND wpqi_refid = $wpqi_id";
        } 
//echo $q;
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($row3 = mysqli_fetch_assoc($rr)) {
            $newwpqi_id = $row3['wpqi_id'];
          }
        }
        $kitqty = $row2['wpka_quantity'];
        $kitname = $row2['wpk_name'];
        if($wpqi_id) {
          $gtcost[] = getKitCostItem($row2['wpk_id'],$conn,$client_id,@$newwpqi_id,$kitqty);
        } else {  // jg 20170918 - added to remove reference to wpqi_id when comparing costs.
          $gtcost[] = getKitCostItem($row2['wpk_id'],$conn,$client_id,false,$kitqty);
        }
      }
    }

    $gtcost['kitsubcost'] = array(
      "kit"=>@$kitname,
      "base"=>$grandbase,
      "retail"=>$grandretail, 
      'currprice'=>$grandcurrent, 
      'retailkit' => $grandbase + ($grandbase * $kitmarkup/100),

      "baseorig"=>$grandbaseorig,
      "retailorig"=>$grandretailorig, 
      'currpriceorig'=>$grandcurrentorig, 
      'retailkitorig' => $grandbaseorig + ($grandbaseorig * $kitmarkup/100)
    );
//print_r($gtcost);
    return $gtcost;
  }

  function getDiscount ($client_id, $wp_id, $wppl_id, $wpk_id=false, $conn=false, $wpqi_id = false) {
    $discount = 0;
    $custtype=0;
//echo $wpk_id;
    if($wpk_id) {
      $q = "SELECT * FROM wp_kits WHERE wpk_id = $wpk_id";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
      $wp_id = $row['wpk_wp_id'];
    } else {

    }
//echo $wpqi_id.'-';
    if($wpqi_id) {
      $q = "SELECT * 
        FROM wp_productlines 
        JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
        JOIN wp_quote_items ON wpqi_wppl_id = wppl_id 
        WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $cost = get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn);
          $markup = $row['wpqi_markup']>0 && get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn)>0?(1+$row['wpqi_markup']/100) * get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn):get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn);
          $maxdiscount = $row['wppl_maxdiscount']>0 && $markup>0?(1+$row['wpqi_markup']/100) * get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn) - (1+$row['wpqi_markup']/100) * get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn)*$row['wppl_maxdiscount']/100:get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn);
        }
      }      

    } else {
      $q = "SELECT * FROM wp_productlines LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id WHERE wppl_id=$wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $cost = $row['wppl_cost'];
          $markup = $row['wppl_markup']>0 && get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn)>0?(1+$row['wppl_markup']/100) * get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn):get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn);
          $maxdiscount = $row['wppl_maxdiscount']>0 && $markup>0?(1+$row['wppl_markup']/100) * get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn) - (1+$row['wppl_markup']/100) * get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn)*$row['wppl_maxdiscount']/100:get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn);
        }
      }      
    }




    $q = "SELECT * 
      FROM clients 
      LEFT OUTER JOIN customer_types ON ct_id = client_ct_id 
      LEFT OUTER JOIN customer_series_discount ON csd_client_id = client_id 
        AND csd_wp_id = $wp_id 
      LEFT OUTER JOIN customer_type_series_discount ON ctsd_ct_id = ct_id 
        AND ctsd_wp_id = $wp_id 
      WHERE client_id = $client_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        if($row['ctsd_discount']!='' && $row['ctsd_discount']>0) {
          $discount = $row['ctsd_discount'];
        }
        if($row['ct_discount']!='' && $row['ct_discount']>0) {
          $discount = $row['ct_discount'];
        }
        if($row['client_discount']!='' && $row['client_discount']>0) {
          if($row['client_discount']>$discount) {
            $discount = $row['client_discount'];
          }
        }
        if($row['csd_discount']!='' && $row['csd_discount']>0) {
          if($row['csd_discount']>$discount) {
            $discount = $row['csd_discount'];
          }
        }
      }
    }
    $discount = $markup - $markup*($discount/100);
    if($discount <= $maxdiscount) {
      return $maxdiscount;
    } else {
      return $discount;
    }
  }

  function listColorOptions($wppl_id,$conn,$wpqi_id=0) {
    $ret = '';
    $sel = array();
    if($wpqi_id>0) {
      $q = "SELECT wpqi_wpc_id, wpc_code, wpc_name, wpc_premium, wpqi_premium FROM wp_quote_items LEFT OUTER JOIN wp_colors ON wpc_id = wpqi_wpc_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }
    if($GLOBALS['action']=='view') {
      if(isset($sel['wpc_name']) && $sel['wpc_name']!='') {
        $ret = $sel['wpc_code'] . ' ' . $sel['wpc_name'];
      } else {
        $ret = '<span class="error">Not set</span>';
      }
    } else {
      $q = "SELECT wppld_colors FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpqi_wpc_id" class="form-control listoptions input-sm" data-type="coloroption" data-sel="' . $sel['wpqi_wpc_id'] . '">';
        while($row = mysqli_fetch_assoc($r)) {
          if($row['wppld_colors']!='') {
            $colarray = explode(",", $row['wppld_colors']);

            if(sizeof($colarray)>1) {
              $ret .= '<option value="0"></option>';
            } else {
              if($wpqi_id>0) {
                $q = "UPDATE wp_quote_items SET wpqi_wpc_id = $colarray[0] WHERE wpqi_id = $wpqi_id";
                $r2 = mysqli_query($conn,$q);
              }

            }

            $col = '';
            foreach ($colarray as $k => $v) {
              if($v!='') {
                $col .= "$v,";
              }
            }
            $col = substr($col, 0, strlen($col)-1);
//echo $sel['wpqi_wpc_id'].'<br>';

            $q = "SELECT * FROM wp_colors WHERE wpc_id IN ($col) ORDER BY wpc_name";
//echo $q.'<br>';
            $r2 = mysqli_query($conn,$q);
                if(mysqli_num_rows($r2)>0) {
                  while($row2 = mysqli_fetch_assoc($r2)) {
                    $selected = '';
                    $prem = 'no';
                    if(@$sel['wpqi_wpc_id']==$row2['wpc_id']) {
                      $selected = 'selected';
                    }
                    if($row2['wpc_premium']==1) {
                      $prem = 'yes';
                    }
                    $ret .= '<option data-premium="' . $prem . '" value="' . $row2['wpc_id'] . '" ' . $selected . '>' . $row2['wpc_code'] . ' ' .$row2['wpc_name'] . '</option>';
                  }
                }

/*
            foreach ($col as $k => $v) {
              if($v!='') {
                $q = "SELECT * FROM wp_colors WHERE wpc_id = $v";
                $r2 = mysqli_query($conn,$q);
                if(mysqli_num_rows($r2)>0) {
                  while($row2 = mysqli_fetch_assoc($r2)) {
                    $selected = '';
                    $prem = 'no';
                    if(@$sel['wpqi_wpc_id']==$row2['wpc_id']) {
                      $selected = 'selected';
                    }
                    if($row2['wpc_premium']==1) {
                      $prem = 'yes';
                    }
                    $ret .= '<option data-premium="' . $prem . '" value="' . $row2['wpc_id'] . '" ' . $selected . '>' . $row2['wpc_name'] . '</option>';
                  }
                }
              }
            }
*/
          }
        }
        $ret .= '</select>';
        if($sel['wpc_premium']==1) {
          if($sel['wpqi_premium']==1) {
            $c = 'checked';
          } else {
            $c = '';
          }

          //$ret .= "<label class='upchargecheck'>&nbsp;<input type='checkbox' class='wpqi_premium' name='wpqi_premium' data-id='$wpqi_id' $c> Charge for Premium</label>";
        }
      }
    }
    return $ret;
  }

  function listLengthOptions($wppl_id,$conn,$wpqi_id=0) {
    $ret = '';
    $sel = array();

    if($wpqi_id>0) {
      $q = "SELECT wpqi_wpl_id, wpl_feet, wpl_inches FROM wp_quote_items LEFT OUTER JOIN wp_lengths ON wpl_id = wpqi_wpl_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }
    if($GLOBALS['action']=='view') {
      if((isset($sel['wpl_feet']) && $sel['wpl_feet']>0) || (isset($sel['wpl_inches']) && $sel['wpl_inches']>0)) {
        $len='';
        if($sel['wpl_feet']>0) {
          $len .= (float)$sel['wpl_feet'].' ft';
        }
        if($sel['wpl_inches']>0) {
          $len .= ' '.(float)$sel['wpl_inches'].' in';
        }
        $ret = $len;
      } else {
        $ret = '<span class="error">Not set</span>';
      }
    } else {
      $q = "SELECT wppld_lengths FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpqi_wpl_id" class="form-control listoptions input-sm" data-type="lengthoption">';
        while($row = mysqli_fetch_assoc($r)) {
          if($row['wppld_lengths']!='') {
            $col = explode(",", $row['wppld_lengths']);

            if(sizeof($col)>1) {
              $ret .= '<option value="0"></option>';
            } else {
              if($wpqi_id>0) {
                $q = "UPDATE wp_quote_items SET wpqi_wpl_id = $col[0] WHERE wpqi_id = $wpqi_id";
                $r2 = mysqli_query($conn,$q);
              }
            }

            foreach ($col as $k => $v) {
              $q = "SELECT * FROM wp_lengths WHERE wpl_id = $v";
              $r2 = mysqli_query($conn,$q);
              if(mysqli_num_rows($r2)>0) {
                while($row2 = mysqli_fetch_assoc($r2)) {
                  $selected = '';
                  if(@$sel['wpqi_wpl_id']==$row2['wpl_id']) {
                    $selected = 'selected';
                  }
                  $len='';
                  $val='';
                  if($row2['wpl_feet']>0) {
                    $len .= (float)$row2['wpl_feet'].' ft';
                    $val = $row2['wpl_feet']*12;
                  }
                  if($row2['wpl_inches']>0) {
                    $len .= ' '.(float)$row2['wpl_inches'].' in';
                    $val = (float)$val + (float)$row2['wpl_inches'];
                  }
                  $ret .= '<option value="' . $row2['wpl_id'] . '" ' . $selected . ' data-inches="' . $val . '">' . $len . '</option>';
                }
              }
            }
          }
        }
        $ret .= '</select>';
      }
    }
    return $ret;
  }  

  function listHardwareOptions($wppl_id,$conn,$wpqi_id=0) {
    $ret = '';
    $sel = array();
    if($wpqi_id>0) {
      $q = "SELECT wpqi_wph_id, wph_name FROM wp_quote_items LEFT OUTER JOIN wp_hardware ON wph_id = wpqi_wph_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }
    if($GLOBALS['action']=='view') {
      if(isset($sel['wph_name']) && $sel['wph_name']!='') {
        $ret = $sel['wph_name'];
      } else {
        $ret = '<span class="error">Not set</span>';
      }
    } else {
      $q = "SELECT wppld_hardware FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpqi_wph_id" class="form-control listoptions input-sm" data-type="hardwareoption">';

        while($row = mysqli_fetch_assoc($r)) {
          if($row['wppld_hardware']!='') {
            $col = explode(",", $row['wppld_hardware']);

            if(sizeof($col)>1) {
              $ret .= '<option value="0"></option>';
            } else {
              if($wpqi_id>0) {
                $q = "UPDATE wp_quote_items SET wpqi_wph_id = $col[0] WHERE wpqi_id = $wpqi_id";
                $r2 = mysqli_query($conn,$q);
              }

            }
            foreach ($col as $k => $v) {
              $q = "SELECT * FROM wp_hardware WHERE wph_id = $v";
              $r2 = mysqli_query($conn,$q);
              if(mysqli_num_rows($r2)>0) {
                while($row2 = mysqli_fetch_assoc($r2)) {
                  $selected = '';
                  if(@$sel['wpqi_wph_id']==$row2['wph_id']) {
                    $selected = 'selected';
                  }
                  $ret .= '<option value="' . $row2['wph_id'] . '" ' . $selected . '>' . $row2['wph_name'] . '</option>';
                }
              }
            }
          }
        }
        $ret .= '</select>';
      }
    }
    return $ret;
  }

  function listWidthOptions($wppl_id,$conn,$wpqi_id=0) {
    $ret = '';
    $sel = array();
    if($wpqi_id>0) {
      $q = "SELECT wpqi_wpw_id, wpw_name FROM wp_quote_items LEFT OUTER JOIN wp_widths ON wpw_id = wpqi_wpw_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }
    if($GLOBALS['action']=='view') {
      if(isset($sel['wpw_name']) && $sel['wpw_name']!='') {
        $ret = $sel['wpw_name'];
      } else {
        $ret = '<span class="error">Not set</span>';
      }
    } else {
      $q = "SELECT wppld_widths FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpqi_wpw_id" class="form-control listoptions input-sm" data-type="widthoption"><option value="0"></option>';
        while($row = mysqli_fetch_assoc($r)) {
          if($row['wppld_widths']!='') {
            $col = explode(",", $row['wppld_widths']);
            foreach ($col as $k => $v) {
              if($v!='') {
                $q = "SELECT * FROM wp_widths WHERE wpw_id = $v";
                $r2 = mysqli_query($conn,$q);
                if(mysqli_num_rows($r2)>0) {
                  while($row2 = mysqli_fetch_assoc($r2)) {
                    $selected = '';
                    if(@$sel['wpqi_wpw_id']==$row2['wpw_id']) {
                      $selected = 'selected';
                    }
                    $ret .= '<option value="' . $row2['wpw_id'] . '" ' . $selected . '>' . $row2['wpw_name'] . '</option>';
                  }
                }
              }
            }
          } 
        }
        $ret .= '</select>';
      }
    }
    return $ret;
  }


  function getLengthValue($wppl_id,$conn,$wpqi_id=0,$wpka_id=0) {
    $ret = '';
    $sel = array();

    if($wpqi_id>0) {
      $q = "SELECT wpqi_wpl_id, wpl_feet, wpl_inches 
        FROM wp_quote_items 
        LEFT OUTER JOIN wp_lengths ON wpl_id = wpqi_wpl_id 
        WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
//print_r($sel);
      }
    }
    if(($wpka_id > 0 && $wpka_id!='') || (@$sel['wpqi_wpl_id']==0 && $wpqi_id>0) && $wpka_id > 0) {
      $q = "SELECT wpka_wpl_id, wpl_feet, wpl_inches FROM wp_kit_assign LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id WHERE wpka_id = $wpka_id";
//echo $q.'<br>';
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }

    if(isset($sel['wpl_feet']) && $sel['wpl_feet']>0) {
      $len=0;

      if($sel['wpl_feet']>0) {
        $len = $sel['wpl_feet']*12;
      }
      if($sel['wpl_inches']>0) {
        $len = $len + $sel['wpl_inches'];
      }
      $ret = $len/12;
    } else {
      $ret = 1;
    }

    return $ret;
  }  

  function getLengthsbyProduct($wppl_id,$conn) {
    $q = "SELECT DISTINCT wppld_lengths
      FROM wp_productlines_detail
      WHERE wppld_wppl_id = $wppl_id";
    $r = mysqli_query($conn,$q);
//echo $q;
    $ret = array();
    if(mysqli_num_rows($r)>0) {

      while($row = mysqli_fetch_assoc($r)) {
        $lengths = explode(",", $row['wppld_lengths']);

        foreach ($lengths as $k => $v) {
          if (empty($v))
            continue;
          $q = "SELECT * FROM wp_lengths WHERE wpl_id = $v";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $len='';
              if($row['wpl_feet']>0) {
                $len .= (float)$row['wpl_feet'].' ft';
              }
              if($row['wpl_inches']>0) {
                $len .= ' '.(float)$row['wpl_inches'].' in';
              }
              if($row['wpl_inches']==0 && $row['wpl_feet']==0) {
                $len .= '0 ft 0 in';
              }

              $ret[$row['wpl_id']] = $len;
              
            }
          }
        }
      }

    } else {

    }
    return $ret;
  }

  function getkitcostnew($wpq_id,$wpk_id,$conn,$qty=1) {
    $cost = 0;

    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $wpq_id";
    $r = mysqli_query($conn,$q);

    $quote = mysqli_fetch_assoc($r);

    $q = "SELECT * FROM wp_kit_assign WHERE wpka_wpk_id = $wpk_id AND wpka_wppl_id > 0 ";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
//        getDiscount ($quote['client_id'], $wp_id, $row['wpka_wppl_id'], $row['wpk_id'], $conn, $wpqi_id = false)
      }
    }
  }

  function buildKitArray($wpqi_wpk_id, $wpqi_id, $conn,$qty=1,$currqty=1,$wpp_id=false) {
    $q = "SELECT wpq_client_id, wpka_quantity, wp_quote_items.*, wp_kits.*, wp_series.*
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      JOIN wp_kits ON wpqi_wpk_id = wpk_id
      JOIN wp_series ON wp_id = wpk_wp_id 
      JOIN wp_kit_assign ON wpka_wpk_id = wpk_id
      WHERE wpqi_id = $wpqi_id";
//echo $q;
    $r2 = mysqli_query($conn,$q);
    if(mysqli_num_rows($r2)>0) {
      $row2 = mysqli_fetch_assoc($r2);
      $kc = getKitCost($wpqi_wpk_id,$conn);
      $row2['pricing'] = $kc['kitcost'];
//      $subkitqty = $row2['wpka_quantity'];
      $ret['kit_'.$wpqi_id] = $row2;

//echo $wpp_id;
      $query = '';
      if($wpp_id) {
        $query = " AND wpppl_wpp_id = $wpp_id";
      }


      $q = "SELECT CONCAT(wpcat_code,'-',wpcat2_code,'-',wpcat3_code,'-',wpw_code,'-',IFNULL(IFNULL(l1.wpl_code, l.wpl_code),'000000'),'-',wpc_code,'-',IFNULL(wph_code,'NF')) AS code,
          CASE WHEN wppl_lengthtype = 1 THEN 'Foot' ELSE 'Piece' END AS unit, wpq_client_id, wpc_name, wpw_name, wph_name, wpcat_code, wpcat2_code, wpcat3_code, wpw_code, wpc_code, wpc_palette,
          IFNULL(IFNULL(l1.wpl_code, l.wpl_code),'000000') AS length_code, IFNULL(wph_code,'NF') AS wph_code,
          wp_quote_items.*, wp_kit_assign.*, wp_productlines.*, wp_series.*, wp_project_picklist.*
        FROM wp_quote_items 
        LEFT OUTER JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id 
          AND wpka_wppl_id = wpqi_wppl_id
        LEFT OUTER JOIN wp_productlines ON wppl_id = wpqi_wppl_id
        JOIN wp_series ON wp_id = wppl_wp_id
        JOIN wp_quotes ON wpq_id = wpqi_wpq_id
        LEFT OUTER JOIN wp_project_picklist ON wpppl_wpqi_id = wpqi_id
        LEFT OUTER JOIN wp_colors ON wpc_id = wpqi_wpc_id 
        LEFT OUTER JOIN wp_lengths l1 ON l1.wpl_id = wpqi_wpl_id 
        LEFT OUTER JOIN wp_lengths l ON l.wpl_id = wpka_wpl_id 
        LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id 
        LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id 
        LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id 
        LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id 
        LEFT OUTER JOIN wp_hardware ON wph_id = wpqi_wph_id 
        WHERE wpqi_refid = {$wpqi_id}
        $query";
      $r3 = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r3)>0) {
        while($row3 = mysqli_fetch_assoc($r3)) {
          if($row3['wpqi_wppl_id']>0) {
            if($currqty==0) {
              $currqty = 1;
            }
            if($qty==0) {
              $qty = 1;
            }
            $row3['length'] = getLengthValue($row3['wppl_id'],$conn,$row3['wpqi_id'],$row3['wpka_id']);
            
            $row3['discount'] = (float)getDiscount(
                $row3['wpq_client_id'],
                $row3['wp_id'],
                $row3['wppl_id'],
                @$wpqi_wpk_id, 
                $conn
              ) *
              (float)$currqty *
              (float)$row3['length'];

            $row3['discounttotal'] = (float)$row3['discount']*(float)$row2['wpqi_quantity'];
            $row3['markup'] = (float)$row3['wpka_quantity'] * (float)getLengthValue($row3['wppl_id'],$conn,$row3['wpqi_id'],$row3['wpka_id']) * (1+(float)$row3['wppl_markup']/100) * (float)get_cost($row3['wppl_cost'], $row3['wpcat2_code'], $row3['wppl_weight'], $conn)*(float)$currqty*(float)$row3['length'];
            $row3['markuptotal'] = (float)$row3['markup'] * (float)$row2['wpqi_quantity'];
//echo $currqty.' '.$row3['discount'] . ' ' . @$row3['length'] . ' ' . $row3['wppl_name'].'<br>';
            if($qty!=1) {
//echo @$row3['wpka_quantity'] . ' ' . $row3['wppl_name'].'<br>';
              $row3['quote_quantity'] = (float)$qty * (float)$row3['wpka_quantity'];
            } else {
//echo $qty.' - '.$currqty.'<br>';
              $row3['quote_quantity'] = (float)$row3['wpka_quantity'];
              $row3['quote_quantity'] = (float)$row3['wpqi_quantity'];
            }

            $ret['kit_'.$wpqi_id]['items'][] = $row3;
            $row3['minimumcompare'] = $row3['quote_quantity'] * $row3['length'];
            $ret['picklist'][] = $row3;

          } else {
            $ret['kit_'.$wpqi_id]['items'][] = buildKitArray($row3['wpqi_wpk_id'], $row3['wpqi_id'], $conn,$qty,$wpp_id = $wpp_id);
          }
        }
      }
    }
    return $ret; 
  }


  function getQuoteArray($wpq_id,$conn, $wpp_id=false) {
    if (empty($wpq_id)) {
      return false;
    }

    $ret = array();
    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $wpq_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
      $ret = $row;
    }

    $query = '';
    if($wpp_id) {
      $query = " AND wpppl_wpp_id = $wpp_id";
    }

    $q = "SELECT CONCAT(wpcat_code,'-',wpcat2_code,'-',wpcat3_code,'-',wpw_code,'-',IFNULL(wpl_code,'000000'),'-',wpc_code,'-',IFNULL(wph_code,'NF')) AS code,
        CASE WHEN wppl_lengthtype = 1 THEN 'Foot' ELSE 'Piece' END AS unit, wpq_client_id, wpc_name, wpw_name, wph_name, wpcat_code, wpcat2_code, wpcat3_code, wpw_code, wpc_code, wpc_palette,
        IFNULL(wpl_code,'000000') AS length_code, IFNULL(wph_code,'NF') AS wph_code, wpqi_quantity AS quote_quantity,
        wp_quote_items.*, wp_productlines.*, wp_series.*, wp_project_picklist.*
      FROM wp_quote_items 
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      LEFT OUTER JOIN wp_project_picklist ON wpppl_wpqi_id = wpqi_id
      LEFT OUTER JOIN wp_productlines ON wppl_id = wpqi_wppl_id
      LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
      LEFT OUTER JOIN wp_colors ON wpc_id = wpqi_wpc_id 
      LEFT OUTER JOIN wp_lengths ON wpl_id = wpqi_wpl_id 
      LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id 
      LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id 
      LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id 
      LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id 
      LEFT OUTER JOIN wp_hardware ON wph_id = wpqi_wph_id 
      WHERE wpqi_wpq_id = $wpq_id
      $query
      ORDER BY wpqi_id,wpqi_sort";
//echo $q;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        // options:  stand alone product, top kit, product in kit, underkits, product in underkit, etc
        if($row['wpqi_wpk_id']==0 && $row['wpqi_wppl_id']>0) {  // stand alone product
          $row['length'] = getLengthValue($row['wppl_id'],$conn,$row['wpqi_id'],0);
          $row['discount'] = getDiscount($row['wpq_client_id'],$row['wp_id'],$row['wppl_id'],@$wpqi_wpk_id, $conn,$row['wpqi_id']);
          $row['discounttotal'] = $row['discount']*$row['wpqi_quantity'];
          $row['markup'] = getLengthValue($row['wppl_id'],$conn,$row['wpqi_id'],0) * (1+$row['wppl_markup']/100) * get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn);
          $row['markuptotal'] = $row['markup'] * $row['wpqi_quantity'];
          $row['minimumcompare'] = $row['wpqi_quantity'] * getLengthValue($row['wppl_id'],$conn,$row['wpqi_id'],0);
          $ret['wpqi'][] = $row;
          $ret['picklist'][] = $row;
        } elseif ($row['wpqi_wpk_id']==0 && $row['wpqi_wppl_id']==-1) { // custom item
          $row['length'] = 1;
          $row['discount'] = get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn);
          $row['discounttotal'] = get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn)*$row['wpqi_quantity'];
          $row['markup'] = get_cost($row['wpqi_cost'], $row['wpcat2_code'], $row['wppl_weight'],$conn) * $row['wpqi_markup'];
          $row['markuptotal'] = $row['markup']*$row['wpqi_quantity'];
          $ret['wpqi'][] = $row;
          $row['wppl_name'] = $row['wpqi_notes'];
          $ret['picklist'][] = $row;
        } elseif ($row['wpqi_wpk_id']>0 && $row['wpqi_refid']==0 && $row['wpqi_wppl_id']==0) { // top level kit

          $kitqty = $row['wpqi_quantity'];
          $kit = buildKitArray($row['wpqi_wpk_id'], $row['wpqi_id'], $conn, $kitqty, '', $wpp_id);
          if(@$kit['picklist']) {
            foreach ($kit['picklist'] as $k => $v) {
              $ret['picklist'][] = $v;
            }
          }
          unset($kit['picklist']);
          $ret['wpqi'] = $kit;
        } elseif ($row['wpqi_wpk_id']>0 && $row['wpqi_refid']>0 && $row['wpqi_wppl_id']==0) { // underkit(s)
          // $row['wpqi_wpk_id'] = new kit (can get new kit wpka_quantity)
          $q = "SELECT DISTINCT wp_kit_assign.* 
            FROM wp_quote_items 
            JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id
            WHERE wpqi_id = {$row['wpqi_refid']}
            AND wpka_wpk_id2 = {$row['wpqi_wpk_id']}";
          $rr = mysqli_query($conn,$q);
          $underqty = 1;
          if(mysqli_num_rows($rr)>0) {
            $underqty = mysqli_fetch_assoc($rr);
            $underqty = $underqty['wpka_quantity'];
          }

          $subkitqty = $underqty * $kitqty;

//          $kit = buildKitArray($row['wpqi_wpk_id'], $row['wpqi_id'], $conn,$subkitqty,$underqty['wpka_quantity']);
//print_r($subkitqty).'<br>';
          /* JG - removed the underkit quantity because it was doubling some quantities...  keep eye on 2016-11-15 */
          $kit = buildKitArray($row['wpqi_wpk_id'], $row['wpqi_id'], $conn,$subkitqty,1, $wpp_id);
//print_r($kit);
          foreach ($kit['picklist'] as $k => $v) {
            $ret['picklist'][] = $v;
          }
          unset($kit['picklist']);
          $ret['wpqi']['kit_'.$row['wpqi_refid']]['items'][] = $kit;
        }
      }
    }
    return $ret;
  }



  function getQuoteDistinctItems($picklist, &$ret=array()) {
    foreach ($picklist as $k => $v) {
//print_r($ret);
      $mark=0;
      foreach ($ret as $kk => $vv) {
        if($v['wppl_id'] == $vv['wppl_id'] && $v['wpqi_wpc_id']==$vv['wpqi_wpc_id'] && $v['wph_code']==$vv['wph_code'] && $v['length'] == $vv['length'] && $v['wpqi_wppl_id'] > -1) {
          $mark = 1;
          $match = $vv;
          unset($ret[$kk]);
        }         
      }
      if($mark==0) {
        $ret[] = $v;
      } else {
//print_r($v);
        //$v['discount'] = $v['discount'] + $match['discount'];
        //$v['discounttotal'] = $v['discounttotal'] + $match['discounttotal'];
        //$v['markup'] = $v['markup'] + $match['markup'];
        //$v['markuptotal'] = $v['markuptotal'] + $match['markuptotal'];
        $v['quote_quantity'] = $v['quote_quantity'] + $match['quote_quantity'];
        $v['minimumcompare'] = $v['minimumcompare'] + $match['minimumcompare'];
        
        $ret[] = $v;
      }
    }

    return $ret;
  }

  function quoteDispCustom($detail_id,$id,$row,$conn,$display=true) {

    // get all product-only items
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wpk_id=0
      AND wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {

        $qty = $row2['wpqi_quantity'];
        $markup = $row2['wpqi_markup'] == 0 ? 100 : $row2['wpqi_markup'];
        $retailsub = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100;
        $sub = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100;
        $basesub = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$row2['wpqi_quantity'];

        $retailsuborig = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100;
        $suborig = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100;
        $basesuborig = get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$row2['wpqi_quantity'];

        $return = '<tr id="qi_' . $row2['wpqi_id'] . '" data-id="' . $row2['wpqi_id'] . '" data-unittype="" data-table="wp_quote_items-custom" class="quotehighlight prodtoggle ' . @$c . '" data-retail="" data-min="" data-unit="" data-unitcost="' . get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn) . '" data-totalcost="' . $basesub . '">
          <td></td>
          <td></td><td>' . $row2['wpqi_notes'] . '</td>
          <td></td>
          <td><span class="qty">' . (float)$qty . '</span></td>
          <td class="alignright" data-orig="' . (get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn) * $markup / 100) . '">$<span class="markup">' . number_format(get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn) * $markup / 100,3) . '</span></td>
          <td class="alignright" data-orig="' . get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$markup/100 . '">$<span class="unitcost">' . number_format(get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$markup/100,3) . '</span></td>
          <td class="alignright" data-orig="' . (get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100). '">$<span class="topretailitem">' . number_format(get_cost($row2['wpqi_cost'], @$row2['wpcat2_code'], @$row2['wppl_weight'],$conn)*$qty*$markup/100,2) . '</td>
          <td class="alignright" data-orig="' . $sub. '">$<span class="topsub">' . number_format($sub,2) . '</span></td>
          <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="editqty" title="Edit Quantity"></td></tr>';

        if($display) {
          echo $return;
        }


        $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;
        $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;

        $GLOBALS['subtotalorig'] = $GLOBALS['subtotalorig'] + $suborig;
        $GLOBALS['retailsubtotalorig'] = $GLOBALS['retailsubtotalorig'] + $retailsuborig;

        $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub; 
        $GLOBALS['basesubtotalorig'] = $GLOBALS['basesubtotalorig'] + $basesuborig; 

      }
    }

  }

  function quoteDispProds($detail_id,$id,$row,$conn,$display=true) {
    // get all product-only items
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wpk_id=0
      AND wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM wp_productlines 
          LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id
          LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
          LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
          LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
          LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
          LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
          WHERE wppl_id = {$row2['wpqi_wppl_id']}";

        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {

            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $qty = $row2['wpqi_quantity'];

            $length = getLengthValue($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']);
            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],@$row2['wpk_id'], $conn, $row2['wpqi_id']);
//            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $markup = $row2['wpqi_markup']>0 && get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)>0?number_format((1+$row2['wpqi_markup']/100) * get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn),2):get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn);
            $discount = $calcdiscount==''?$markup:$calcdiscount;

//echo $calcdiscount;
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format(((1+$row2['wpqi_markup']/100) * get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn) - (1+$row2['wpqi_markup']/100) * get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$rrow['wppl_maxdiscount']/100),2):$markup;


            $calcdiscountorig = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],@$row2['wpk_id'], $conn);
            $markuporig = $rrow['wppl_markup']>0 && get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)>0?number_format((1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn),2):get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn);
            $discountorig = $calcdiscountorig==''?$markup:$calcdiscountorig;


//echo $calcdiscount.','.$markup.','.$discount.'<br>';
            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub = get_cost(@$row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$row2['wpqi_quantity'];

              $retailsuborig = $markuporig*$qty;
              $suborig = $discountorig*$qty;
              $basesuborig = get_cost(@$rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = get_cost(@$row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$row2['wpqi_quantity']*$length;

              $retailsuborig = $markuporig*$qty*$length;
              $suborig = $discountorig*$qty*$length;
              $basesuborig = get_cost(@$rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$row2['wpqi_quantity']*$length;
            }

            $cl ='';
            if($row2['wpqi_cost'] != $rrow['wppl_cost']) {
              $cl = 'pricediff';
            } 

            $return =  '<tr id="qi_' . $row2['wpqi_id'] . '" data-id="' . $row2['wpqi_id'] . '" data-unittype="' . $unit . '" data-table="wp_quote_items-prod" class="quotehighlight prodtoggle ' . @$cl . '" data-retail="' . $markup . '" data-min="' . $minprice . '" data-unit="' . number_format($discount,2) . '" data-unitcost="' . get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn) . '" data-totalcost="' . $basesub . '">
              <td>' . $rrow['wp_name'] . '</td>
              <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td><td>' . $rrow['wppl_name'] . '</td>
              <td>' . $unit . '</td>
              <td><span class="qty">' . (float)$qty . '</span></td>
              <td class="alignright" data-orig="' . $markup*$length. '">$<span class="markup">' . number_format($markup*$length,3) . '</span></td><!--<td>$<span class="minprice">' . $minprice*$length . '</span></td>-->
              <td class="alignright" data-orig="' . $discount*$length . '">$<span class="unitcost">' . number_format($discount*$length,3) . '</span></td>
              <td class="alignright" data-orig="' . $retailsub. '">$<span class="topretailitem">' . number_format($retailsub,2) . '</td>
              <td class="alignright" data-orig="' . $sub. '">$<span class="topsub">' . number_format($sub,2) . '</span></td>
              <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="editqty" title="Edit Quantity"></td></tr>';

            if($display) {
              echo $return;
            }

            if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || $row2['wpqi_notes']!='') {
              $support='';
              $disp = '';
              if(@$rrow['wppld_colors']!='') {
                $support .= '<tr class="exclude color-row" data-id="' . $row2['wpqi_id'] . '" class="color-row"><td><b>Color: </b>&nbsp;</td><td>' . listColorOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
                if($row2['wpqi_wpc_id']==0) {
                  $disp = 'forceopen';
                }
              }
              if(@$rrow['wppld_lengths']!='' && $rrow['wppl_lengthonquote']>0) {
                $support .= '<tr class="exclude" data-id="' . $row2['wpqi_id'] . '"><td><b>Length:</b>&nbsp;</td><td>' . listLengthOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
                if($row2['wpqi_wpl_id']==0) {
                  $disp = 'forceopen';
                }
              }
              if(@$rrow['wppld_widths']!='') {
                $support .= '<tr class="exclude" data-id="' . $row2['wpqi_id'] . '"><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
                if($row2['wpqi_wpw_id']==0) {
                  $disp = 'forceopen';
                }
              }
              if(@$rrow['wppld_hardware']!='' && $rrow['wppl_hardwareonquote']>0) {
                $support .= '<tr class="exclude" data-id="' . $row2['wpqi_id'] . '"><td><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . ' </td></tr>';
                if($row2['wpqi_wph_id']==0) {
                  $disp = 'forceopen';
                }
              }
              if(@$row2['wpqi_notes']!='' || $GLOBALS['action']!='view') {
                $support .= '<tr class="exclude" data-id="' . $row2['wpqi_id'] . '"><td><b>Notes:</b>&nbsp;</td><td>' . data_val('wpqi_notes',@$row2,'',true,'',60,$class='form-control input-sm quoteitemnotes',$cssid='',$placeholder='Notes',$extras='','') . ' </td></tr>';
              }

              if($row2['wpqi_premium']>0) {
                $support .= '</table></td>
                  <td class="alignright aligntop">$<span class="re_upcharge">' . number_format($markup*($GLOBALS['upcharge']/100)*$length,3) . '</span></td>
                  <td class="alignright aligntop">$<span class="de_upcharge">' . number_format($discount*($GLOBALS['upcharge']/100)*$length,3) . '</span></td>
                  <td class="alignright aligntop">$<span class="rt_upcharge topretailitem">' . number_format($markup*$qty*($GLOBALS['upcharge']/100)*$length,2) . '</span></td>
                  <td class="alignright aligntop">$<span class="dt_upcharge topsub">' . number_format($discount*$qty*($GLOBALS['upcharge']/100)*$length,2) . '</span></td>
                  </tr>';
              } else {
                $support .= '</table></td>
                  <td class="alignright aligntop"><span class="re_upcharge"></span></td>
                  <td class="alignright aligntop"><span class="de_upcharge"></span></td>
                  <td class="alignright aligntop"><span class="rt_upcharge topretailitem"></span></td>
                  <td class="alignright aligntop"><span class="dt_upcharge topsub"></span></td>
                  </tr>';
              }

              $support = '<tr data-id="' . $row2['wpqi_id'] . '" class="noborder prodtoggle-item exclude prodtoggle-item_' . $row2['wpqi_id'] . ' ' . $disp . '"><td></td><td colspan="4"><table class="prod-only" data-upcharge="' . $GLOBALS['upcharge'] . '">' . $support;

              if($display) {
                echo $support;
              }

            }

            $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;
            $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;

            $GLOBALS['subtotalorig'] = $GLOBALS['subtotalorig'] + $suborig;
            $GLOBALS['retailsubtotalorig'] = $GLOBALS['retailsubtotalorig'] + $retailsuborig;

            if($row2['wpqi_premium']>0) {
              $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $discount*$qty*($GLOBALS['upcharge']/100)*$length;
              $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $markup*$qty*($GLOBALS['upcharge']/100)*$length;

              $GLOBALS['subtotalorig'] = $GLOBALS['subtotalorig'] + $discountorig*$qty*($GLOBALS['upcharge']/100)*$length;
              $GLOBALS['retailsubtotalorig'] = $GLOBALS['retailsubtotalorig'] + $markuporig*$qty*($GLOBALS['upcharge']/100)*$length;
            }

            $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub; 
            $GLOBALS['basesubtotalorig'] = $GLOBALS['basesubtotalorig'] + $basesuborig; 

          }
        }
      }
    }

  }


  function quoteDispKits($detail_id,$id,$row,$conn,$display=true) {
    $GLOBALS['kitcheck'] = '';
    // loop kit items
    $q = "SELECT DISTINCT *, (SELECT COUNT(wpqi_id) FROM wp_quote_items WHERE wpqi_refid = qi.wpqi_id ) AS count
      FROM wp_quote_items qi
      WHERE qi.wpqi_wpq_id = $id 
      AND qi.wpqi_wppl_id=0 
      AND qi.wpqi_refid = 0
      AND qi.wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
//echo $q;
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM wp_kits 
          LEFT OUTER JOIN wp_series ON wp_id = wpk_wp_id 
          WHERE wpk_id = {$row2['wpqi_wpk_id']}";
//echo $q;
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $unit = $rrow['wpk_qtytype']==1?"Foot":"Piece";
            $kitcost = getKitCost($rrow['wpk_id'],$conn,$row['client_id'],$row2['wpqi_id']);
            $kitcostkit = getKitCost($rrow['wpk_id'],$conn,$row['client_id']);

//print_r($kitcost);
//echo 'here';
//print_r($kitcost).'<br>';
//print_r($kitcostkit).'<br>';

            $sub = $kitcost['kitcost']['currprice']*$row2['wpqi_quantity'];
            $retailsub = $kitcost['kitcost']['retail']*$row2['wpqi_quantity'];
            $basesub = $kitcost['kitcost']['base']*$row2['wpqi_quantity'];

            $suborig = $kitcost['kitcost']['currpriceorig']*$row2['wpqi_quantity'];
            $retailsuborig = $kitcost['kitcost']['retailorig']*$row2['wpqi_quantity'];
            $basesuborig = $kitcost['kitcost']['baseorig']*$row2['wpqi_quantity'];

            $cl ='';
            if($kitcost['kitcost']['base']!=$kitcostkit['kitcost']['base'] || 
                $kitcost['kitcost']['items']!=$row2['count']) {
              $cl = 'pricediff';

              $GLOBALS['kitcheck'] .= $rrow['wpk_id'].',';
            } 
//echo $q;

            $topkitrefid = $row2['wpqi_id'];
            $topkitwpkid = $row2['wpqi_wpk_id'];

            $return = '<tr id="qi_' . $row2['wpqi_id'] . '" data-id="' . $row2['wpqi_id'] . '" data-name="" data-table="wp_quote_items-kit" class="quote-kit quotehighlight topkit ' . $cl . '" data-unitcost="' . $kitcost['kitcost']['base'] . '" data-totalcost="' . $basesub . '">
              <td>' . $rrow['wp_name'] .'</td>
              <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $rrow['wpk_id'] . '" target="_blank">Kit ' . $rrow['wpk_number'] . '</a></td><td>' . $rrow['wpk_name'] . '</td><td>' . $unit . '</td><td>' . (float)$row2['wpqi_quantity'] . '</td>
              <td class="alignright">$<span class="kitretaileach">' . number_format($kitcost['kitcost']['retail'],3) . '</span></td><!--<td></td>-->
              <td class="alignright">$<span class="kitdiscounteach">' . number_format($kitcost['kitcost']['currprice'],3) . '</span></td>
              <td class="alignright">$<span class="topretailitem">' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</span></td>
              <td class="alignright">$<span class="topsub">' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</span></td>
              <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">
                <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="editqty" title="Edit Quantity" data-qty="' . (float)$row2['wpqi_quantity'] . '">';
            if($cl!='') {
              $return .= '<i class="fa fa-question-circle-o"></i>';
            }
            $return .= '</td></tr>';

            if($display) {
              echo $return;
            }

            $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;      
            $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;  
            $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub;  

            $GLOBALS['subtotalorig'] = $GLOBALS['subtotalorig'] + $suborig;
            $GLOBALS['retailsubtotalorig'] = $GLOBALS['retailsubtotalorig'] + $retailsuborig;
            $GLOBALS['basesubtotalorig'] = $GLOBALS['basesubtotalorig'] + $basesuborig;
          }
        }

        // get products in the kit
        $q = "SELECT * 
          FROM wp_quote_items
          JOIN wp_productlines ON wppl_id = wpqi_wppl_id
          JOIN wp_quotes ON wpq_id = wpqi_wpq_id
          LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id
          LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
          LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
          LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
          LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
          LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
          LEFT OUTER JOIN wp_kit_assign ON wpka_wpk_id = {$row2['wpqi_wpk_id']}
            AND wpka_wppl_id = wppl_id
          LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
          WHERE wpqi_refid = {$row2['wpqi_id']}";
//echo '<br>'.$q.'<br><br>';
        $support='';
        $disp = 'noopen';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $wpqiid = $rrow['wpqi_id'];
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'];
            //$qty = round(ceil($qty)); // jg round qty up to whole number

            $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);
//echo $length.'<br>';
            $markup = $rrow['wpqi_markup']>0 && get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)>0?number_format((1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn),2):get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn);
            $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn, $rrow['wpqi_id'])==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn, $rrow['wpqi_id']);
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn) - (1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$rrow['wppl_maxdiscount']/100,2):$markup;

            $kitsupport1 = '';
            if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || @$rrow['wpqi_notes']!='') {
              if(@$rrow['wppld_colors']!='') {
                if($rrow['wpqi_wpc_id']==0) {
                  $disp = 'forceopen';
                }
                $kitsupport1 .= '<tr class="color-row exclude"><td><b>Color:</b>&nbsp;</td><td>' . listColorOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_widths']!='') {
                if($rrow['wpqi_wpw_id']==0) {
                  $disp = 'forceopen';
                }
                $kitsupport1 .= '<tr class="exclude"><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_hardware']!='' && $rrow['wppl_hardwareonquote']>0) {
                if($rrow['wpqi_wph_id']==0) {
                  $disp = 'forceopen';
                }
                $kitsupport1 .= '<tr class="exclude"><td><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . ' </td></tr>';

              }

              if(@$rrow['wpqi_notes']!='' || $GLOBALS['action']!='view') {
                $kitsupport1 .= '<tr data-id="' . $rrow['wpqi_id'] . '" class="exclude"><td><b>Notes:</b>&nbsp;</td><td>' . data_val('wpqi_notes',@$rrow,'',true,'',60,$class='form-control input-sm quoteitemnotes',$cssid='',$placeholder='Notes',$extras='','') . ' </td></tr>';
              }

              if($rrow['wpqi_premium']>0) {
                $kitsupport1 .= '</table></td>
                  <td class="alignright aligntop">$<span class="re_upcharge">' . number_format($markup*($GLOBALS['upcharge']/100),3) . '</span></td>
                  <td class="alignright aligntop">$<span class="de_upcharge">' . number_format($discount*($GLOBALS['upcharge']/100),3) . '</span></td>
                  <td class="alignright aligntop">$<span class="rt_upcharge">' . number_format($markup*$qty*($GLOBALS['upcharge']/100),2) . '</span></td>
                  <td class="alignright aligntop">$<span class="dt_upcharge">' . number_format($discount*$qty*($GLOBALS['upcharge']/100),2) . '</span></td>
                  </tr>';
              } else {
                $kitsupport1 .= '</table></td>
                  <td class="alignright aligntop"><span class="re_upcharge"></span></td>
                  <td class="alignright aligntop"><span class="de_upcharge"></span></td>
                  <td class="alignright aligntop"><span class="rt_upcharge"></span></td>
                  <td class="alignright aligntop"><span class="dt_upcharge"></span></td>
                  </tr>';
              }
              $kitsupport1 = '<tr class="quote-kit-prod exclude quote-kit-prod-' . $row2['wpqi_id'] . ' noborder kitproducts  ' . $disp . '" data-id="' . $rrow['wpqi_id'] . '"><td></td><td colspan="4"><table data-upcharge="' . $GLOBALS['upcharge'] . '">' . $kitsupport1;
            }

            $kitsupport1 = '<tr class="exclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' ' . $disp . '" parent-id="' . $row2['wpqi_id'] . '">
              <td><li>' . $rrow['wp_name'] . '</li></td>
              <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td>
              <td>' . $rrow['wppl_name'] . '</td>
              <td>' . $unit . '</td>
              <td>' . $qty . '</td>
              <td class="alignright" data-orig="' . $markup . '">$<span class="markup">' . number_format($markup,3) . '</span></td>
              <td class="alignright" data-orig="' . $discount . '">$<span class="unitcost">' . number_format($discount,3) . '</span></td>
              <td class="alignright" data-orig="' . $markup*$qty . '">$<span class="retailitem">' . number_format($markup*$qty*$length,2) . '</span></td>
              <td class="alignright" data-orig="' . $discount*$qty . '">$<span class="sub">' . number_format($discount*$qty*$length,2) . '</span></td><td></td></tr>'.$kitsupport1;

            if($display) {
              echo $kitsupport1;
            }
          }
        }

        // get kits in the kit
        // take wpk_id and see if there is anything 
        $q = "SELECT * 
          FROM wp_kit_assign 
          JOIN wp_quote_items ON wpqi_wpk_id = wpka_wpk_id 
          WHERE wpka_wpk_id = {$row2['wpqi_wpk_id']}
          AND wpka_wppl_id=0 
          AND wpka_wpk_id2 > 0
          AND wpqi_id = $topkitrefid";
//echo $q.'<br>';
        $r3 = mysqli_query($conn,$q);
        if(mysqli_num_rows($r3)>0) {
          while($row3 = mysqli_fetch_assoc($r3)) {

            $underkitid = $row3['wpqi_id'];
            $q = "SELECT * 
              FROM wp_kits 
              JOIN wp_quote_items ON wpqi_wpk_id = wpk_id 
              LEFT OUTER JOIN wp_series ON wp_id = wpk_wp_id 
              WHERE wpk_id = {$row3['wpka_wpk_id2']} 
              AND wpqi_wppl_id = 0 
              AND wpqi_wpq_id = $id 
              AND wpqi_refid = $underkitid";
//echo $q;
            $rr = mysqli_query($conn,$q);
            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $thisid = $rrow['wpqi_id'];
                $unit = $rrow['wpk_qtytype']==1?"Foot":"Piece";
                $kitcost = getKitCost($rrow['wpk_id'],$conn,$row['client_id'],$topkitrefid);
//                        $sub = $kitcost['kitcost']['currprice']*$row2['wpqi_quantity'];
//                        $retailsub = $kitcost['kitcost']['retail']*$row2['wpqi_quantity'];
                $return = '<tr data-id="' . $row2['wpqi_id'] . '" data-name="" data-table="wp_quote_items-kit" class="exclude quote-kit quotehighlight dontinclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' ' . $disp . '">
                  <td><li>' . $rrow['wp_name'] .'</li></td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $rrow['wpk_id'] . '" target="_blank">Kit ' . $rrow['wpk_number'] . '</a></td><td>' . $rrow['wpk_name'] . '</td><td>' . $unit . '</td><td>' . $row2['wpqi_quantity']*$row3['wpka_quantity'] . '</td>
                  <td class="alignright">$' . number_format($kitcost['kitcost']['retail'],3) . '</td><!--<td></td>-->
                  <td class="alignright">$' . number_format($kitcost['kitcost']['currprice'],3) . '</td>
                  <td class="alignright">$<span class="retailitem">' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</span></td>
                  <td class="alignright">$' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</td>
                  <td></td></tr>';
                if($display) {
                  echo $return;
                }
              }

            // get products in the kit
            $q = "SELECT DISTINCT * 
              FROM wp_quote_items 
              JOIN wp_productlines ON wppl_id = wpqi_wppl_id 
              JOIN wp_quotes ON wpq_id = wpqi_wpq_id 
              LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id 
              LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id 
              LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id 
              LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id 
              LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id 
              LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id 
              LEFT OUTER JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id 
                AND wpka_wppl_id = wpqi_wppl_id
              LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
              WHERE wpqi_refid = $thisid";
//echo $q;
            $rr = mysqli_query($conn,$q);
            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
                $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'] * $row3['wpka_quantity'];
                $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);
                $markup = $rrow['wpqi_markup']>0 && get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)>0?(1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn):get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn);
                $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$topkitwpkid,$conn, $rrow['wpqi_id'])==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$topkitwpkid,$conn, $rrow['wpqi_id']);
                $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn) - (1+$rrow['wpqi_markup']/100) * get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$rrow['wppl_maxdiscount']/100,2):$markup;
                $kitsupport2='';
                if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || $rrow['wpqi_notes']!='') {
                  $kitsupport2 .= '<tr class="exclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' noborder kitproducts ' . $disp . '" data-id="' . $rrow['wpqi_id'] . '"><td></td><td colspan="4"><table data-upcharge="' . $GLOBALS['upcharge'] . '">';
                  if(@$rrow['wppld_colors']!='') {
                    $kitsupport2 .= '<tr class="color-row exclude"><td><b>Color:</b>&nbsp;</td><td>' . listColorOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                    if($rrow['wpqi_wpc_id']==0) {
                      $disp = 'forceopen';
                    }
                  }
                  if(@$rrow['wppld_widths']!='') {
                    $kitsupport2 .= '<tr class="exclude"><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                    if($rrow['wpqi_wpc_id']==0) {
                      $disp = 'forceopen';
                    }
                  }
                  if(@$rrow['wppld_hardware']!='' && $rrow['wppl_hardwareonquote']>0) {
                    $kitsupport2 .= '<tr class="exclude"><td><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . ' </td></tr>';
                    if($rrow['wpqi_wpc_id']==0) {
                      $disp = 'forceopen';
                    }
                  }
                  if(@$rrow['wpqi_notes']!='' || $GLOBALS['action']!='view') {
                    $kitsupport2 .= '<tr data-id="' . $rrow['wpqi_id'] . '" class="exclude"><td><b>Notes:</b>&nbsp;</td><td>' . data_val('wpqi_notes',@$rrow,'',true,'',60,$class='form-control input-sm quoteitemnotes',$cssid='',$placeholder='Notes',$extras='','') . ' </td></tr>';
                  }

                  if($rrow['wpqi_premium']>0) {
                    $kitsupport2 .= '</table></td>
                      <td class="alignright aligntop">$<span class="re_upcharge">' . number_format($markup*($GLOBALS['upcharge']/100),3) . '</span></td>
                      <td class="alignright aligntop">$<span class="de_upcharge">' . number_format($discount*($GLOBALS['upcharge']/100),3) . '</span></td>
                      <td class="alignright aligntop">$<span class="rt_upcharge">' . number_format($markup*$qty*($GLOBALS['upcharge']/100),2) . '</span></td>
                      <td class="alignright aligntop">$<span class="dt_upcharge">' . number_format($discount*$qty*($GLOBALS['upcharge']/100),2) . '</span></td>
                      </tr>';
                  } else {                        
                    $kitsupport2 .= '</table></td>
                      <td class="alignright aligntop"><span class="re_upcharge"></span></td>
                      <td class="alignright aligntop"><span class="de_upcharge"></span></td>
                      <td class="alignright aligntop"><span class="rt_upcharge"></span></td>
                      <td class="alignright aligntop"><span class="dt_upcharge"></span></td>
                      </tr>';
                  }
                }

                $kitsupport2 = '<tr class="exclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . '  ' . @$disp . '" parent-id="' . $row2['wpqi_id'] . '">
                  <td><li>' . $rrow['wp_name'] . '</li></td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td>
                  <td>' . $rrow['wppl_name'] . '</td>
                  <td>' . $unit . '</td>
                  <td>' . $qty . '</td>
                  <td class="alignright" data-orig="' . $markup . '">$<span class="markup">' . number_format($markup,3) . '</span</td><!--<td>$' . $minprice . '</td>-->
                  <td class="alignright" data-orig="' . $discount . '">$<span class="unitcost">' . number_format($discount,3) . '</span</td>
                  <td class="alignright" data-orig="' . $markup*$qty . '">$<span class="retailitem">' . number_format($markup*$qty*$length,2) . '</span</td>
                  <td class="alignright" data-orig="' . $discount*$qty . '">$<span class="sub">' . number_format($discount*$qty*$length,2) . '</span</td><td></td></tr>'.$kitsupport2;
                if($display) {
                  echo $kitsupport2;
                }
              }
            }

            } // if


          } // while kits in kits

        } // if kits in kits
      }
    }

  }


  function quoteFormDispCustom($detail_id,$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount) {
    // get all product-only items
    $html = '';
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wpk_id=0
      AND wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {

        $qty = $row2['wpqi_quantity'];
        $markuprate = $row2['wpqi_markup']==0?100:$row2['wpqi_markup'];

        $retailsub = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$qty*$markuprate/100;
        $sub = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$qty*$markuprate/100;
        $basesub = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$row2['wpqi_quantity'];

        $retailsuborig = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$qty;
        $suborig = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$qty;
        $basesuborig = get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$row2['wpqi_quantity'];

        $html .= '<tr class="quotehighlight">
          <td style="border-top:1px solid #ddd;"></td>
          <td style="border-top:1px solid #ddd;">' . $row2['wpqi_notes'] . '</td>
          <td style="border-top:1px solid #ddd;"></td>
          <td class="alignright" style="border-top:1px solid #ddd;">' . (float)$qty . '</td>';
        if($showretailunit!='noshow') {
          $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format( get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn),2) . '</td>';
        }
        if($showdiscountunit!='noshow') {
          $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format( get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)*$markuprate/100,2) . '</td>';
        }
        if($showretailtotal!='noshow') {
          $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($retailsub,2) . '</td>';
        }
        if($showdiscounttotal!='noshow') {
          $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($sub,2) . '</td>';
        }
          
        $html .= '</tr>';

        $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;
        $GLOBALS['retailsubtotal'] = @$GLOBALS['retailsubtotal'] + $retailsub;

        $GLOBALS['subtotalorig'] = @$GLOBALS['subtotalorig'] + $suborig;
        $GLOBALS['retailsubtotalorig'] = @$GLOBALS['retailsubtotalorig'] + $retailsuborig;

        $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub; 
        $GLOBALS['basesubtotalorig'] = @$GLOBALS['basesubtotalorig'] + $basesuborig; 

      }
    }
    return $html;
  }

  function quoteFormDispProds($detail_id,$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount,$expanded=false, $expandedformsproducts=false) {
    // get all product-only items
    $html = '';
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wpk_id=0
      AND wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM wp_productlines 
          LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id
          LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
          LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
          LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
          LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
          LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
          WHERE wppl_id = {$row2['wpqi_wppl_id']}";

        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $qty = $row2['wpqi_quantity'];
            $length = getLengthValue($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']);
            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],'',$conn, $row2['wpqi_id']);
            $markup = $row2['wpqi_markup']>0 && get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn)>0?number_format((1+$row2['wpqi_markup']/100) * get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn),2):get_cost($row2['wpqi_cost'], $row2['wpcat2_code'], $row2['wppl_weight'],$conn);
            $discount = $calcdiscount==''?$markup:$calcdiscount;


            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub =get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = get_cost($rrow['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)*$row2['wpqi_quantity']*$length;
            }

            $support='';
            if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || @$row2['wpqi_notes']!='') {
              if(@$rrow['wppld_colors']!='' && $rrow['wppl_coloronquote']>0) {
                $support .= '<tr data-id="' . $row2['wpqi_id'] . '"><td width="80"><b>Color: </b>&nbsp;</td><td>' . listColorOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_lengths']!='' && $rrow['wppl_lengthonquote']>0) {
                $support .= '<tr data-id="' . $row2['wpqi_id'] . '"><td><b>Length:</b>&nbsp;</td><td>' . listLengthOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_widths']!='') {
                $support .= '<tr data-id="' . $row2['wpqi_id'] . '"><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_hardware']!='' && $rrow['wppl_hardwareonquote']>0) {
                $support .= '<tr data-id="' . $row2['wpqi_id'] . '"><td><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . ' </td></tr>';
              }
              if(@$row2['wpqi_notes']!='') {
                $support .= '<tr><td><b>Notes:</b>&nbsp;</td><td>' . $row2['wpqi_notes'] . ' </td></tr>';
              }

              if($row2['wpqi_premium']>0) {
                $support .= '</table></td>';
                if($showretailunit!='noshow') {
                  $support .= '<td class="alignright aligntop">$<span class="re_upcharge">' . number_format($markup*($GLOBALS['upcharge']/100)*$length,3) . '</span></td>';
                }
                if($showdiscountunit!='noshow') {
                  $support .= '<td class="alignright aligntop">$<span class="de_upcharge">' . number_format($discount*($GLOBALS['upcharge']/100)*$length,3) . '</span></td>';
                }
                if($showretailtotal!='noshow') {
                  $support .= '<td class="alignright aligntop">$<span class="rt_upcharge topretailitem">' . number_format($markup*$qty*($GLOBALS['upcharge']/100)*$length,2) . '</span></td>';
                }
                if($showdiscounttotal!='noshow') {
                  $support .= '<td class="alignright aligntop">$<span class="dt_upcharge topsub">' . number_format($discount*$qty*($GLOBALS['upcharge']/100)*$length,2) . '</span></td>';
                }
                  
                $support .= '</tr>';
              } else {
                $support .= '</table></td>';
                if($showretailunit!='noshow') {
                  $support .= '<td class="alignright aligntop"><span class="re_upcharge"></span></td>';
                }
                if($showdiscountunit!='noshow') {
                  $support .= '<td class="alignright aligntop"><span class="de_upcharge"></span></td>';
                }
                if($showretailtotal!='noshow') {
                  $support .= '<td class="alignright aligntop"><span class="rt_upcharge topretailitem"></span></td>';
                }
                if($showdiscounttotal!='noshow') {
                  $support .= '<td class="alignright aligntop"><span class="dt_upcharge topsub"></span></td>';
                }

                $support .= '</tr>';
              }

              $support = '<tr class="noborder"><td></td><td colspan="3"><table class="table table-condensed">' . $support;
            }
            
            $html .= '<tr class="quotehighlight">
              <td style="border-top:1px solid #ddd;">' . $rrow['wp_name'] . '</td>
              <td style="border-top:1px solid #ddd;">' . $rrow['wppl_name'] . '</td>
              <td style="border-top:1px solid #ddd;">' . $unit . '</td>
              <td class="alignright" style="border-top:1px solid #ddd;">' . (float)$qty . '</td>';
            if($showretailunit!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($markup*$length,2) . '</td>';
            }
            if($showdiscountunit!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($discount*$length,2) . '</td>';
            }
            if($showretailtotal!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($retailsub,2) . '</td>';
            }
            if($showdiscounttotal!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($sub,2) . '</td>';
            }
              
            $html .= '</tr>';
            if($expandedformsproducts) {
              $html .= $support;
            }

            $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;
            $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;
            if($row2['wpqi_premium']>0) {
              $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $discount*$qty*($GLOBALS['upcharge']/100)*$length;
              $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $markup*$qty*($GLOBALS['upcharge']/100)*$length;
            }
            $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub; 
          
          }        
        }
      }
    }
    return $html;
  }

  function quoteFormDispKits($detail_id,$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount,$expanded, $expandedformsproducts) {
    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    $quote = mysqli_fetch_assoc($r);
    $html = '';

   // loop kit items
    $q = "SELECT DISTINCT * 
      FROM wp_quote_items 
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wppl_id=0 
      AND wpqi_refid = 0
      AND wpqi_id = $detail_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {

        $q = "SELECT * 
          FROM wp_kits 
          LEFT OUTER JOIN wp_series ON wp_id = wpk_wp_id 
          WHERE wpk_id = {$row2['wpqi_wpk_id']}";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $unit = $rrow['wpk_qtytype']==1?"Foot":"Piece";
            $kitcost = getKitCost($rrow['wpk_id'],$conn,$row2['wpq_client_id'], $row2['wpqi_id']);

            $sub = $kitcost['kitcost']['currprice']*$row2['wpqi_quantity'];
            $retailsub = $kitcost['kitcost']['retail']*$row2['wpqi_quantity'];
            $basesub = $kitcost['kitcost']['base']*$row2['wpqi_quantity'];
            $topkitrefid = $row2['wpqi_id'];

            $html .= '<tr class="quote-kit quotehighlight">
              <td style="border-top:1px solid #ddd;">' . $rrow['wp_name'] .'</td>
              <td style="border-top:1px solid #ddd;">' . $rrow['wpk_name'] . '</td>
              <td style="border-top:1px solid #ddd;">' . $unit . '</td>
              <td class="alignright" style="border-top:1px solid #ddd;">' . (float)$row2['wpqi_quantity'] . '</td>';
            if($showretailunit!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($kitcost['kitcost']['retail'],2) . '</td>';
            }
            if($showdiscountunit!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($kitcost['kitcost']['currprice'],2) . '</td>';
            }
            if($showretailtotal!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</td>';
            }
            if($showdiscounttotal!='noshow') {
              $html .= '<td class="alignright" style="border-top:1px solid #ddd;">$' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</td>';
            }

            $html .= '</tr>';

            $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;      
            $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;  
            $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub;  
          }
        }


        // get products in the kit
        $q = "SELECT * 
          FROM wp_quote_items
          JOIN wp_productlines ON wppl_id = wpqi_wppl_id
          JOIN wp_quotes ON wpq_id = wpqi_wpq_id
          LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id
          LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
          LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
          LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
          LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
          LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
          LEFT OUTER JOIN wp_kit_assign ON wpka_wpk_id = {$row2['wpqi_wpk_id']}
            AND wpka_wppl_id = wppl_id
          LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
          WHERE wpqi_refid = {$row2['wpqi_id']}
          AND wpka_display = 1";
//echo $q.'<br>';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {

            $wpqiid = $rrow['wpqi_id'];
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);
            $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'];
            $markup = $rrow['wppl_markup']>0 && get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)>0?number_format((1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn),2):get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn);
            $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn);
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn) - (1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$rrow['wppl_maxdiscount']/100,2):$markup;

            $support = $support2 = '';

            if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || @$row2['wpqi_notes']!='') {
              if(@$rrow['wppld_colors']!='') {
                $support .= '<tr><td width="80"><b>Color: </b>&nbsp;</td><td>' . listColorOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_widths']!='') {
                $support .= '<tr><td width="80"><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
              }
              if(@$rrow['wppld_hardware']!='' && $rrow['wppl_hardwareonquote']>0) {
                $support .= '<tr><td width="80"><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . ' </td></tr>';
              }
              if(@$rrow['wpqi_notes']!='') {
                $support .= '<tr><td><b>Notes:</b>&nbsp;</td><td>' . $rrow['wpqi_notes'] . ' </td></tr>';
              }

              $support .= '</table></td></tr>';

              $support = '<tr class="quote-kit-prod noborder kitproducts"><td></td><td colspan="2"><table class="table table-condensed">' . $support;

              $support2 = '<tr class="quote-kit-prod"><td><ul style="padding-left: 30px;"><li>' . $rrow['wp_name'] . '</li></ul></td>

                <td>' . $rrow['wppl_name'] . '</td>
                <td>' . $unit . '</td>
                <td></td>';
              if($showretailunit!='noshow') {
                $support2 .= '<td class="alignright"></td>';
              }
              if($showdiscountunit!='noshow') {
                $support2 .= '<td class="alignright"></td>';
              }
              if($showretailtotal!='noshow') {
                $support2 .= '<td class="alignright"></td>';
              }
              if($showdiscounttotal!='noshow') {
                $support2 .= '<td class="alignright"></td>';
              }

              $support2 .= '</tr>';
              if($expandedformsproducts) {
                $support2 .= $support;
              }

              if($expanded) {
                $html .= $support2;
              } else {

              }
            }
      
          }
        }


        // get kits in the kit
        // take wpk_id and see if there is anything 
        $q = "SELECT * 
          FROM wp_kit_assign 
          JOIN wp_quote_items ON wpqi_wpk_id = wpka_wpk_id 
          WHERE wpka_wpk_id = {$row2['wpqi_wpk_id']} 
          AND wpka_wppl_id = 0 
          AND wpka_wpk_id2 > 0 
          AND wpka_display = 1
          AND wpqi_id = $topkitrefid";
//echo $q;
//print_r($quote);
        $r3 = mysqli_query($conn,$q);
        if(mysqli_num_rows($r3)>0) {
          while($row3 = mysqli_fetch_assoc($r3)) {
            $underkitid = $row3['wpqi_id'];
            $q = "SELECT * 
              FROM wp_kits 
              JOIN wp_quote_items ON wpqi_wpk_id = wpk_id 
              LEFT OUTER JOIN wp_series ON wp_id = wpk_wp_id 
              WHERE wpk_id = {$row3['wpka_wpk_id2']} 
              AND wpqi_wppl_id = 0 
              AND wpqi_wpq_id = {$GLOBALS['id']} 
              AND wpqi_refid = $underkitid";
            $rr = mysqli_query($conn,$q);

            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $thisid = $rrow['wpqi_id'];
                $unit = $rrow['wpk_qtytype']==1?"Foot":"Piece";
                $kitcost = getKitCost($rrow['wpk_id'],$conn,$quote['wpq_client_id']);

                if($expanded) {
                  $html .= '<tr class="quote-kit quotehighlight dontinclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . '">
                      <td><li>' . $rrow['wp_name'] .'</li></td>
                      <td>' . $rrow['wpk_name'] . '</td>
                      <td>' . $unit . '</td>
                      <td class="alignright">' . $row2['wpqi_quantity']*$row3['wpka_quantity'] . '</td>';
                  if($showretailunit!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showdiscountunit!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showretailtotal!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showdiscounttotal!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  $html .= '</tr>';
                }
              }
            }


            // get products in the kit
            $q = "SELECT DISTINCT * 
              FROM wp_quote_items 
              JOIN wp_productlines ON wppl_id = wpqi_wppl_id 
              JOIN wp_quotes ON wpq_id = wpqi_wpq_id 
              LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id 
              LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id 
              LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id 
              LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id 
              LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id 
              LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id 
              LEFT OUTER JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id 
                AND wpka_wppl_id = wpqi_wppl_id
              LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
              WHERE wpqi_refid = $thisid
              AND wpka_display=1";
//echo $q;

            $rr = mysqli_query($conn,$q);
            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
                $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);
                $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'] * $row3['wpka_quantity'];
                $markup = $rrow['wppl_markup']>0 && get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)>0?number_format((1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn),2):number_format(get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn),2);
                $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$rrow['wpqi_wpk_id'],$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$rrow['wpqi_wpk_id'],$conn);

                if($expandedformsproducts) {
                  $html .= '<tr class="quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . '"><td><li>' . $rrow['wp_name'] . '</li></td>
                    <td>' . $rrow['wppl_name'] . '</td>
                    <td>' . $unit . '</td>
                    <td></td>';


                  if($showretailunit!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showdiscountunit!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showretailtotal!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  if($showdiscounttotal!='noshow') {
                    $html .= '<td class="alignright"></td>';
                  }
                  $html .= '</tr>';

                  if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || @$row2['wpqi_notes']!='') {
                    $html .= '<tr class="quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' noborder kitproducts ' . @$disp . '" data-id="' . $rrow['wpqi_id'] . '"><td></td><td colspan="2"><table class="table table-condensed">';
                    if(@$rrow['wppld_colors']!='') {
                      $html .= '<tr><td><b>Color:</b>&nbsp;</td><td>' . listColorOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                    }
                    if(@$rrow['wppld_widths']!='') {
                      $html .= '<tr><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                    }
                    if(@$rrow['wppld_hardware']!='' && @$row2['wppl_hardwareonquote']>0) {
                      $html .= '<tr><td><b>Hardware:</b>&nbsp;</td><td>' . listHardwareOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . ' </td></tr>';
                    }
                    if(@$rrow['wpqi_notes']!='') {
                      $support .= '<tr><td><b>Notes:</b>&nbsp;</td><td>' . $rrow['wpqi_notes'] . ' </td></tr>';
                    }

                    $html .= '</table></td></tr>';
                  }
                }
        
              }
            }
          }
        }


      }
    }
    return $html;
  }

  function getQuoteTotals($wpq_id,$conn) {
    if($wpq_id==0) {
      return 0;
    }
    $subtotal = $retailsubtotal = $basesubtotal = 0;

    $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
    $r = mysqli_query($conn,$q);
    $upcharge = mysqli_fetch_assoc($r);
    $upcharge = $upcharge['option_valuedec'];

    $q = "SELECT * FROM wp_quotes JOIN clients ON client_id = wpq_client_id WHERE wpq_id = $wpq_id";
    $r = mysqli_query($conn,$q);
    $row = mysqli_fetch_assoc($r);

    // get all product-only items
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $wpq_id
      AND wpqi_wpk_id = 0
      AND wpqi_wppl_id > 0";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM wp_productlines 
          LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id
          LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
          LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
          LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
          LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
          LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
          WHERE wppl_id = {$row2['wpqi_wppl_id']}";

        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $qty = $row2['wpqi_quantity'];
            $length = getLengthValue($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']);

//            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],'',$conn);

            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],@$row2['wpk_id'], $conn, $row2['wpqi_id']);

            $markup = $row2['wpqi_markup']>0 && get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn)>0?number_format((1+$row2['wpqi_markup']/100) * get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn),2):get_cost($row2['wpqi_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'],$conn);

            $discount = $calcdiscount==''?$markup:$calcdiscount;
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format(((1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn) - (1+$rrow['wppl_markup']/100) * get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$rrow['wppl_maxdiscount']/100),2):$markup;

            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub = get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = get_cost($rrow['wppl_cost'], $rrow['wpcat2_code'], $rrow['wppl_weight'], $conn)*$row2['wpqi_quantity']*$length;
            }

            $subtotal = $subtotal + $sub;
            $retailsubtotal = $retailsubtotal + $retailsub;
            if($row2['wpqi_premium']>0) {
              $subtotal = $subtotal + $discount*$qty*($upcharge/100)*$length;
              $retailsubtotal = $retailsubtotal + $markup*$qty*($upcharge/100)*$length;
            }
            $basesubtotal = $basesubtotal + $basesub; 
          }
        }
      }
    }

    // get all custom items
    $q = "SELECT * 
      FROM wp_quote_items
      JOIN wp_quotes ON wpq_id = wpqi_wpq_id
      WHERE wpqi_wpq_id = $wpq_id
      AND wpqi_wpk_id=0
      AND wpqi_wppl_id < 0";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {

        $unit = "Piece";
        $qty = $row2['wpqi_quantity'];
        $length = 1;
        $calcdiscount = '';
        $markup = $row2['wpqi_cost'];
        $discount = $row2['wpqi_cost'];
        $minprice = $row2['wpqi_cost'];

        $retailsub = $markup*$qty*$length;
        $sub = $discount*$qty*$length;
        $basesub = $row2['wpqi_cost']*$row2['wpqi_quantity']*$length;

        $subtotal = $subtotal + $sub;
        $retailsubtotal = $retailsubtotal + $retailsub;

        $basesubtotal = $basesubtotal + $basesub; 
      }
    }

    // loop kit items
    $q = "SELECT DISTINCT * 
      FROM wp_quote_items 
      WHERE wpqi_wpq_id = $wpq_id 
      AND wpqi_wppl_id=0 
      AND wpqi_refid = 0";
    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      while($row2 = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM wp_kits 
          LEFT OUTER JOIN wp_series ON wp_id = wpk_wp_id 
          WHERE wpk_id = {$row2['wpqi_wpk_id']}";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $unit = $rrow['wpk_qtytype']==1?"Foot":"Piece";
            $kitcost = getKitCost($rrow['wpk_id'],$conn,$row['client_id'],$row2['wpqi_id']);

            $sub = $kitcost['kitcost']['currprice']*$row2['wpqi_quantity'];
            $retailsub = $kitcost['kitcost']['retail']*$row2['wpqi_quantity'];
            $basesub = $kitcost['kitcost']['base']*$row2['wpqi_quantity'];
            $topkitrefid = $row2['wpqi_id'];

            $subtotal = $subtotal + $sub;      
            $retailsubtotal = $retailsubtotal + $retailsub;  
            $basesubtotal = $basesubtotal + $basesub;  
          }
        }

      }
    }

    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $wpq_id";
    $r = mysqli_query($conn,$q);
    $row = mysqli_fetch_assoc($r);

    // get picklist for minimum charge calc
    $min = 0;
    $picklist = @getQuoteArray($wpq_id,$conn)['picklist'];

    $pl = @getQuoteDistinctItems($picklist);
    $weight = 0;
            
    // loop the array to combine all like wppl_id & color
    foreach (@$pl as $k => $v) {
      foreach (@$pl as $kk => $vv) {              
        if($v['wppl_id'] == $vv['wppl_id'] && $v['wpc_code'] == $vv['wpc_code'] && $v['code'] != $vv['code']) {
          $pl[$kk]['minimumcompare'] = $vv['minimumcompare']+$v['minimumcompare'];
          unset($pl[$k]);
        }
      }
    }
    $minimum = array();
    foreach (@$pl as $k => $v) {
      if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
        $min = $min + ($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2;
      }
    }

    $grandtotal = $subtotal - ($subtotal*@$row['wpq_discount']/100)+@$row['wpq_taxed']+@$row['wpq_shipping']+@$row['wpq_additionalshipping']+@$row['wpq_freight']+@$row['wpq_labor']+@$row['wpq_handling_ah_amt']+@$row['wpq_handling_lp_amt']+@$row['wpq_handling_lp_res_amt'];

    if(@$row['wpq_chargeminimum']>0) {
      $grandtotal = $grandtotal + $min;
    }

    return array("grandtotal"=>$grandtotal, "subtotal"=>$subtotal,"retailsubtotal"=>$retailsubtotal,"basesubtotal"=>$basesubtotal);

  }

  function getAddress($client_id,$args,$conn) {
    $q = "SELECT * FROM clients WHERE client_id = $client_id";
    $rcust = mysqli_query($conn,$q);
    $address='';
    if(mysqli_num_rows($rcust)>0) {
      while($cust = mysqli_fetch_assoc($rcust)) {
        if($cust['client_addressline1']!='') {
          $address .= $cust['client_addressline1'];
        }
        if($cust['client_addressline2']!='') {
          $address .= '<br>'.$cust['client_addressline2'];
        }
        if($cust['client_city']!='') {
          $address .= '<br>'.$cust['client_city'];
        }
        if($cust['client_state']!='') {
          $address .= ', '.$cust['client_state'];
        }
        if($cust['client_zipcode']!='') {
          $address .= ' '.$cust['client_zipcode'];
        }
        if(in_array("client_telephoneno", $args) && $cust['client_telephoneno']!='') {
          $address .= '<br>'.$cust['client_telephoneno'];
        }
      }
    }
    return $address;
  }

  function get_excerpt($str, $len){
    return (strlen($str) < $len) ? $str : substr($str, 0, $len)."<span class='hiddenstr'>" . substr($str, $len) . '</span><span class="readmore"> [Read More]</span>';
  }

  function getLeadsStage($leads_id,$conn) {
    $ret = '';
    $q = "SELECT * FROM wp_leads JOIN wp_leads_stages ON stage_id = leads_stage_id WHERE leads_id = $leads_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $stage = mysqli_fetch_assoc($r);
    }
    if(@$GLOBALS['action']=='edit') {
      $q = "SELECT * FROM wp_leads_stages ORDER BY stage_sort,stage_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="stage_id" class="form-control input-sm">';
        while($row = mysqli_fetch_assoc($r)) {
          $sel = $row['stage_id']==$stage['stage_id']?'selected':'';
          $ret .= '<option value="' . $row['stage_id'] . '" ' . $sel . '>' . $row['stage_title'] . '</option>';
        }
        $ret .= '</select>';
      }

    } else {
      $ret = $stage['stage_title'];      
    }
    return $ret;
  }

  function nullDate($date,$format,$nulltext=false) {
    $ret = '';
    if($date == 0 || $date == '1969-12-31 00:00:00' || $date == '1970-01-01 00:00:00' || $date < '1971-01-01 00:00:00') {
      if($nulltext) {
        $ret = $nulltext;
      }
    } else {
      $ret = date($format,strtotime($date));
    }
    return $ret;
  }

  function getOrderStatus($order_id,$sched_id, $conn) {

    if ($sched_id) {
      $q = "SELECT * FROM schedule JOIN orders ON order_id = $order_id WHERE sched_id = $sched_id";
      $r = mysqli_query($conn,$q);
    }
    if($sched_id && @mysqli_num_rows($r)>0) {
      $d = date('Y-m-d H:i:s');
      while($row = mysqli_fetch_assoc($r)) {
        if($row['order_isshipped'] > 0) {
          return 'Shipped';
        } elseif($row['sched_starttime'] > $d) {
          return 'Scheduled - ' . date("n/j/Y g:ia",strtotime($row['sched_starttime']));
        //} elseif($row['sched_endtime'] < $d) {
        } elseif($row['sched_complete'] > 0) {
          return 'Completed - ' . date("n/j/Y g:ia",strtotime($row['sched_endtime']));
        } else {
          return 'Running - ' . date("n/j/Y g:ia",strtotime($row['sched_endtime']));
        }
      }
    } else {
      $q = "SELECT * FROM schedule JOIN orders ON order_id = $order_id WHERE sched_order_id = $order_id AND sched_endtime > NOW()";
      $r = mysqli_query($conn,$q);
      if(@mysqli_num_rows($r)>0) {
        $d = date('Y-m-d H:i:s');
        while($row = mysqli_fetch_assoc($r)) {
          if($row['order_isshipped'] > 0) {
            return 'Shipped';
          } elseif($row['sched_starttime'] > $d) {
            return 'Scheduled - ' . date("n/j/Y g:ia",strtotime($row['sched_starttime']));
          //} elseif($row['sched_endtime'] < $d) {
          } elseif($row['sched_complete'] > 0) {
            return 'Completed - ' . date("n/j/Y g:ia",strtotime($row['sched_endtime']));
          } else {
            return 'Running - ' . date("n/j/Y g:ia",strtotime($row['sched_endtime']));
          }
        }
      } else {
        $q = "SELECT * FROM orders JOIN parts ON part_id = order_part_id JOIN quotes ON quote_id = part_quote_id JOIN dies ON die_id = quote_die_id WHERE order_id = $order_id";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            if(@$row['order_isshipped']>0) {
              return 'Shipped';
            } elseif(@$row['die_profile']!='') {
              return '<a href="'.$GLOBALS['base_url'].'schedule/">Unscheduled</a>';
            } else {
              return 'Unscheduled - <strong><a href="'.$GLOBALS['base_url'].'dies/view/'.$row['die_id'].'">No Die Profile Set</a></strong>';
            }
          }
        }

      }


    }
  }


  $GLOBALS['linecolors'] = array("#AEC6CF","#CFCFC4", "#E7F3F1", "#FFC8C8", "#EEEECE", "#F0DCD5", "#FFE2C8", "#C0F7FE", "#DBEADC", "#E1E1FF", "#E9D0B6", "#DCEDEA");
  $GLOBALS['linecolors'] = array("#e0f3db","#d9ebc0","#ccebc5","#a8ddb5","#7bccc4","#4eb3d3","#2b8cbe","#0868ac","#084081","#0d68d1", "#9a03e7", "#d903e7", "#e70377");
  $GLOBALS['linecolors'] = array("#9BAFD9ff","#91A6D3ff","#879ECDff","#7D95C7ff","#738DC0ff","#6984BAff","#5F7CB4ff","#5673AEff","#4C6AA8ff","#4262A2ff", "#38599Cff", "#2E5195ff", "#24488Fff", "#1A4089ff", "#103783ff");

  $GLOBALS['linecolors'] = array("#9AC1D9ff",
  "#90B8D3ff",
  "#86AFCDff",
  "#7CA6C6ff",
  "#739DC0ff",
  "#6994BAff",
  "#5F8BB4ff",
  "#5582AEff",
  "#4B79A7ff",
  "#4170A1ff",
  "#37679Bff",
  "#2E5E95ff",
  "#24558Eff",
  "#1A4C88ff",
  "#104382ff",);


  function completeActions($conn) {
    return '<div><div id="completeactions" class="modal" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Action</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <form method="POST" action="">
            <input type="hidden" name="la_id" value="">
            <div class="modal-body">
            <table class="table">
              <tr><td>Action:</td><td class="action_title"></td></tr>
              <tr><td>Assigned By:</td><td class="assigned_by"></td></tr>
              <tr><td>Lead:</td><td class="leads_title"></td></tr>
              <tr><td>Complete Date:</td><td><input type="text" class="form-control la_completedate datepicker today" name="la_completedate" placeholder="Complete Date"></td></tr>
              <tr><td colspan=2><textarea class="form-control la_response" style="width:100%;" name="response" placeholder="Response"></textarea></td></tr>
            </table>
            </div>
            <div class="modal-footer">
              <input type="submit" class="btn btn-primary" value="Save">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </form>                            
        </div>
      </div>
      </div>
    </div>';
  }

  function addActions($conn,$type="all",$id=false) {
    $cid = 0;
    $lid = 0;
    $pid = 0;
    if($id) {
      if($type=='client') {
        $q = "SELECT * FROM clients WHERE client_id = $id";
        $r = mysqli_query($conn,$q);
        $client = mysqli_fetch_assoc($r);
        $cid = $id;
      } elseif($type=='leads') {
        $q = "SELECT * FROM wp_leads WHERE leads_id = $id";
        $r = mysqli_query($conn,$q);
        $lead = mysqli_fetch_assoc($r);
        $lid = $id;
      } elseif($type=='proj') {
        $q = "SELECT * FROM wp_projects JOIN wp_quotes ON wpq_id = wpp_wpq_id WHERE wpp_id = $id";
        $r = mysqli_query($conn,$q);
        $proj = mysqli_fetch_assoc($r);
        $pid = $id;
      }
    }

    $ret = '<div><div id="addactions" tabindex="-1" class="modal" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Action</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="">
              <input type="hidden" name="leads_id" value="' . $lid . '">
              <input type="hidden" name="client_id" value="' . $cid . '">
              <input type="hidden" name="la_wpp_id" value="' . $pid . '">

              <div class="container">
                <div class="row py-1">
                  <div class="col-3">Type:</div><div class="col-9">' . getActions($conn) . '</div>
                </div>
                <div class="row py-1">
                  <div class="col-3">Completed:</div><div class="col-9">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="markcomplete" name="markcomplete">
                      <label class="form-check-label" for="markcomplete">Mark Completed</label>
                    </div>
                  </div>
                </div>
                <div class="row py-1">
                  <div class="col-3">Assign To:</div><div class="col-9">' . getUsers(0,$conn) . '</div>
                </div>
                <div class="row py-1">
                  <div class="col-3">Action Date:</div><div class="col-9"><input type="text" class="form-control input-xs datepicker today" value="" name="actiondate"></div>
                </div>';
            if($type=='all' || $type=='leads') {
              if($type=='leads') {
                $ret .= '<div class="row py-1">
                  <div class="col-3">Lead:</div><div class="col-9">' . $lead['leads_title'] . '</div>
                  </div>';
              } else {
                $ret .= '<div class="row py-1">
                  <div class="col-3">Lead:</div><div class="col-9">
                  <input type="text" class="form-control input-xs" id="lead_auto" value="" name="leads_title" placeholder="Lead Title" autocomplete="off" size="55">
                  <div id="lead_results" class="srch_results"></div></div>
                  </div>';
              }
            }

            if($type=='all' || $type=='proj') {
              if($type=='proj') {
                $ret .= '<div class="row py-1"><div class="col-3">Project:</div><div class="col-9">' . $proj['wpq_name'] . '</div></div>';
              } else {
                $ret .= '<div class="row py-1"><div class="col-3">Project:</div><div class="col-9"><input type="text" class="form-control input-xs" id="project_auto" value="" name="wpq_name" placeholder="Project Name" autocomplete="off" size="55">
                <div id="proj_results" class="srch_results"></div></div></div>';
              }
            }

            if($type=='all' || $type=='client') {
              if($type=='client') {
                $ret .= '<div class="row py-1"><div class="col-3">Customer:</div><div class="col-9">' . $client['client_customername'] . '</div></div>';
              } else {
                $ret .= '<div class="row py-1"><div class="col-3">Customer:</div><div class="col-9"><input type="text" class="form-control input-xs" id="customer_auto" value="" name="client_customername" placeholder="Customer Name" autocomplete="off" size="55">
                <div id="cust_results" class="srch_results"></div></div></div>';
              }
            }
                  
            $ret .= '<div class="row py-1">
                <div class="col-12"><textarea class="form-control" style="width:100%;" name="notes" placeholder="Action"></textarea></div>
              </div>
              </div>
              </div>
              <div class="modal-footer">
                <input type="submit" class="btn btn-primary" value="Save">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </form>                            
          </div>
        </div>
      </div>
      </div>
    </div>';

    return $ret;
  }

  function NotifyAction($id,$conn) {

//echo $_SERVER['DOCUMENT_ROOT/'];
    $q = "SELECT *, CONCAT(u2.user_first,' ', u2.user_last) AS assignedby, CONCAT(u1.user_first,' ', u1.user_last) AS assignedto, u1.user_email AS email 
        FROM wp_leads_actions 
        JOIN users u1 ON u1.user_id = la_user_id 
        JOIN users u2 ON u2.user_id = la_updatedby 
        JOIN wp_leads_action_types ON action_id = la_action_id
        LEFT OUTER JOIN clients ON client_id = la_client_id
        LEFT OUTER JOIN wp_projects ON wpp_id = la_wpp_id
        LEFT OUTER JOIN wp_quotes ON wpq_id = wpp_wpq_id
        LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
        WHERE la_id = $id
        AND IFNULL(la_completedate, '1999-01-01') < '2000-01-01'";
//echo $q;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $toname = $row['assignedto'];
        $toemail = $row['email'];
        $message = 'There was a new action assigned to you by '.$row['assignedby'] . '.<br><br>
          Type: '.$row['action_title'] . '<br>';

        if($row['client_customername']!='') {
          $message .= 'Customer: <a href="http://www.itascaplastics.com/parts/customers/view/' . $row['client_id'] . '">'.$row['client_customername'].'</a><br>';
        }
        if($row['wpp_id']!='') {
          $message .= 'Project: <a href="http://www.itascaplastics.com/parts/wallprotex/projects/view/' . $row['wpp_id'] . '">#'.$row['wpp_id'].' - ' . $row['wpq_name'] . '</a><br>';
        }
        if($row['leads_id']!='') {
          $message .= 'Lead: <a href="http://www.itascaplastics.com/parts/wallprotex/leads/view/' . $row['leads_id'] . '">'.$row['leads_title'].'</a><br>';
        }

        $message .= 'Action: '.$row['la_note'].'<br>
          Due: '.date("n/j/Y",strtotime($row['la_actiondate'])).'<br><br>
          <a href="http://www.itascaplastics.com/parts/">Click here to view more details.</a>';
      }
    }

    $subject = 'New Action Assigned';

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    // More headers
    $headers .= 'From: Itasca Plastics <hr@itascaplastics.com>' . "\r\n";
    if(@$message!='') {
      //sendEmail(array($toemail, $toname), array('alerts@itascaplastics.com', 'Itasca Plastics'), $subject, $message);
    }
  }



  function getContactFieldTypes() {
    $ret = '<select name="fieldtypes">';
    $types = array("text","textarea","date","file");
    foreach ($types as $key => $value) {
      $ret .= '<option value="' . $value . '">' . ucfirst($value) . '</option>';
    }
    $ret .= '</select>';
    return $ret;
  }

  function do_documentcenter($type,$id,$parenttype,$conn) {
    /*
      1  dies
      2  parts
      3  quotes
      4  customers
      5  WP projects
      6  WP quotes
      7  leads
      8  WP products
      9  WP kits
      10 materials
    */
    if($GLOBALS['id']==0 || $GLOBALS['id']=='') {

    } else {
  ?>
      <div class="boxheader">Document Center</div>
      <form action="<?php echo $GLOBALS['base_url'];?>includes/ajax.php?action=docs&type=<?=$type;?>&id=<?=$id?>" class="dropzone" id="docsup">
<?php
      // get doc categories

      $q = "SELECT DISTINCT * FROM doc_center_categories WHERE dc_cat_name <> ''";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $cats = [];
        while($row = mysqli_fetch_assoc($r)) {
          $cats[] = array("id" => $row['dc_cat_id'], "name" => $row['dc_cat_name']);
        }
      }
//print_r($cats);


      // get doc types
      $q = "SELECT DISTINCT *, (SELECT COUNT(*) FROM documents WHERE doc_parenttype = doctype_doc_parenttype AND doc_parent_id = $id AND doc_type = doctype_id) AS total
        FROM document_types WHERE doctype_doc_parenttype = $parenttype";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $types = [];
        while($row = mysqli_fetch_assoc($r)) {
          $types[] = array("id" => $row['doctype_id'], "name" => $row['doctype_name'], "total" => $row['total'], "limit" => $row['doctype_max']);
        }
      }
//print_r($types);

      $q = "SELECT * 
        FROM documents 
        LEFT OUTER JOIN users ON user_id = doc_createdby 
        LEFT OUTER JOIN document_types ON doctype_id = doc_type 
        LEFT OUTER JOIN doc_center_categories ON dc_cat_id = doc_category 
        WHERE doc_parent_id = {$GLOBALS['id']} 
        AND doc_parenttype = $parenttype 
        AND doc_deletedate IS NULL 
        ORDER BY doc_type DESC";
      $r = mysqli_query($conn,$q);
      echo '<table class="table table-striped tableborder table-condensed doc-table sort-table">
        <thead>
          <tr>
            <th align="left" style="text-align:left;">Filename</th>
            <th>Type</th>
            <th>Category</th>
            <th>Date</th>
            <th>User</th>
            <th></th>
          </tr>
          </thead>
          <tbody>';
      if(mysqli_num_rows($r)>0) {
        while($dd = mysqli_fetch_assoc($r)) {
          echo '<tr data-id="' . $dd['doc_id'] . '" data-table="documents">
            <td align="left"><a href="' . $GLOBALS['base_url'] . 'docs/' . str_replace('#', '%23', $dd['doc_filename']) . '" target="_blank">' . str_replace('-'.$dd['doc_id'],'',$dd['doc_filename']) . '</a></td>

            <td><div class="doc-editing">';
              echo '<select class="form-control" data-id="'.$dd['doc_id'].'" name="doc_type">
                <option value="NULL"></option>';
              foreach ($types as $k => $v) {
                $disabled = '';
                $selected = '';
                $limit = $v['limit']==''?0:$v['limit'];

                if($v['total'] >= $limit && $limit > 0) {
                  $disabled = 'disabled';
                }
                if($dd['doc_type'] == $v['id']) {
                  $selected = 'selected';
                }
                echo '<option value="'.$v['id'].'" '.$selected . ' '.$disabled.'>'.$v['name'].'</option>';
              }
              echo '</select>';
              echo '</div>
                <div class="doc-viewing doc-type-value">'.$dd['doctype_name'].'</div>
            </td>

            <td><div class="doc-editing">';
              echo '<select class="form-control" data-id="'.$dd['doc_id'].'" name="doc_cat">
                <option value="NULL"></option>';
              foreach ($cats as $k => $v) {
                $selected = '';
                if($dd['doc_category'] == $v['id']) {
                  $selected = 'selected';
                }
                echo '<option value="'.$v['id'].'" '.$selected . '>'.$v['name'].'</option>';
              }
              echo '</select>';
              echo '</div>
                <div class="doc-viewing doc-cat-value">'.$dd['dc_cat_name'].'</div>
            </td>
            <td>' . date("n/j/Y g:ia",strtotime($dd['doc_createdate'])) . '</td>
            <td>' . @$dd['user_first'] . '</td>
            <td>
              <a href="' . $GLOBALS['base_url'] . 'docs/' . str_replace('#', '%23', $dd['doc_filename']) . '" download><i class="far fa-download"></i></a>
              <i class="far fa-trash delete"></i>
              <i class="far fa-pen doc-edit doc-viewing"></i>
              <i class="far fa-save doc-editing save-doc" title="Save" data-doc-id="'.$dd['doc_id'].'"></i>
            </td>
          </tr>';
        }          
      }
      echo '<tr data-table="documents" style="display:none;" class="add-row editing">
        <td align="left" class="file-name"></td>
        <td><div class="doc-editing">';
          echo '<select class="form-control" data-id="" name="doc_type">
            <option value="NULL"></option>';
          foreach ($types as $k => $v) {
            $disabled = '';
            $limit = $v['limit']==''?0:$v['limit'];

            if($v['total'] >= $limit && $limit > 0) {
              $disabled = 'disabled';
            }
            echo '<option value="'.$v['id'].'" '.$disabled.'>'.$v['name'].'</option>';
          }
          echo '</select>';
          echo '</div>
            <div class="doc-viewing doc-type-value"></div>
        </td>

        <td><div class="doc-editing">';
          echo '<select class="form-control" data-id="" name="doc_cat">
            <option value="NULL"></option>';
          foreach ($cats as $k => $v) {
            echo '<option value="'.$v['id'].'">'.$v['name'].'</option>';
          }
          echo '</select>';
          echo '</div>
            <div class="doc-viewing doc-cat-value"></div>
        </td>
        <td class="date"></td>
        <td class="user"></td>
        <td></td>
        <td>
          <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">
          <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="doc-edit doc-viewing" title="Edit">
          <i class="fal fa-save doc-editing save-doc" title="Save" data-doc-id=""></i>
        </td>
      </tr>';
      echo '<tr><td colspan="7">';
?>
        </td></tr>
      </tbody>
    </table>
      <div id="" class="dropzone-mssg">
        <div class="dz-default"><img src="<?= $GLOBALS['base_url'];?>images/upload.png"><br>Drag Files Or Click</div>
      </div>
    </form>
  <?php
    }
  }

  function handleUploads($file, $target, $maxsize = 20971520, $types = array('jpg', 'png', 'bmp', 'jpeg', 'gif', 'svg')) {
    //$target = $_SERVER['DOCUMENT_ROOT']."/itascaplastics/uploads/"; /* local */
    //$target = $_SERVER['DOCUMENT_ROOT']."/uploads/";   /* live */

    $filename = basename($file["name"]);
    $target_file = $target . $filename;
    if(@$file['newname']!='') {
      $filename = $file['newname'];
      $target_file = $target . $file['newname'];
    }
    $uploadOk = 1;
    //$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    if (file_exists($target_file)) {
      $name = substr(basename($file["name"]), 0, strrpos( basename($file["name"]), '.') );
      $suffix = substr(basename($file["name"]), strrpos( basename($file["name"]), '.') );
      $filename = $name.'-'.time().$suffix;
      $target_file = $target . $filename;
    }

    // Check file size
    if ($file["size"] > $maxsize) {
      $ret = "Sorry, your file is too large.";
      $uploadOk = 0;
    }
/*    
    // Allow certain file formats
    if(!in_array($imageFileType, $types)) {
      $ret = ' Sorry, that file type not permitted.';
      $uploadOk = 0;
    }
*/
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $ret =  "error";
        return $ret;
    // if everything is ok, try to upload file
    } else {
      if (move_uploaded_file($file["tmp_name"], $target_file)) {
        $ret = 'Success';
        return $filename;
      }
    }
  }


  function notes($id,$type,$conn,$display_action='view') {
    echo '<div class="boxheader">Notes<span class="icon-grp">';
    if($display_action!='edit') {
      echo '<img src="' . $GLOBALS['base_url'] . 'images/plus.png" data-toggle="modal" data-target="#notes">';
    }

    echo '</span></div>';
      $hidden='';
      $i=0;
      $q = "SELECT *, CONCAT(user_first,' ', user_last) AS createdby FROM notes JOIN users ON user_id = note_createdby WHERE note_ref_id = {$GLOBALS['id']} AND note_ref_type = 'customer' AND note_deletedate IS NULL ORDER BY note_createdate DESC";
      $r = mysqli_query($conn,$q);
      if($_SESSION['user']['user_ut_id']==1) {
        $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
      }

      echo '<table class="table table-condensed table-striped tableborder"><thead><tr><th>Title</th><th>Note</th><th>Created By</th><th>Created</th><th></th></tr></thead><tbody>';

      if(mysqli_num_rows($r)>0) {
        while($note = mysqli_fetch_assoc($r)) {
          $url_regex = '~(?:(https?)://([^\s<]+)|(www\.[^\s<]+?\.[^\s<]+))(?<![\.,:])~i'; 
          $text = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $note['note_content']);
          if($i<10) {
            echo '<tr class="actionrow actionitem" data=\'' . json_encode($note) . '\' data-id="' . $note['note_id'] . '" data-name="" data-table="notes"><td>' . $note['note_title'] . '</td>
              <td title="' . $note['note_content'] . '"><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
              <td>' . $note['createdby'] . '</td>
              <td>' . nullDate($note['note_createdate'],'n/j/Y') . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editnote" title="Edit">' . @$del . '</td></tr>';
          } else {
            $hidden .= '<tr class="hiddenrows actionrow actionitem" data=\'' . json_encode($note) . '\' data-id="' . $note['note_id'] . '" data-name="" data-table="notes"><td>' . $note['note_title'] . '</td>
              <td title="' . $note['note_content'] . '"><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
              <td>' . $note['createdby'] . '</td>
              <td>' . nullDate($note['note_createdate'],'n/j/Y') . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editnote" title="Edit">' . @$del . '</td></tr>';
          }
          $i++;
        }
        if($hidden!='') {
          echo $hidden;
          echo '<tr><td colspan=6 align=center class="viewall">View All &#9660;</td></tr>';
        }
        echo '</tbody></table>';
      } else {
        echo '<tr><td colspan="5" align="center">No Notes</td></tr>';
      }
      echo '</table>';

      echo '<div><div id="notes" class="modal" role="dialog">
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Notes</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
              <input type="hidden" name="note_ref_type" value="' . $type . '">
              <input type="hidden" name="note_ref_id" value="' . $id . '">
              <input type="hidden" name="note_id" value="0">
              <div class="modal-body">
              <table class="table tableborder table-condensed">
                <tr><td><input type="text" class="form-control input-xs note_title" value="" name="note_title" style="width:100%;" placeholder="Title" autocomplete="off"></td></tr>
                <tr><td><textarea class="form-control note_content" style="width:100%;" name="note_content" placeholder="Note Content"></textarea></td></tr>
              </table>
              </div>
              <div class="modal-footer">
                <input type="submit" class="btn btn-primary" value="Save">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </form>                            
          </div>
        </div>
        </div>
      </div>';
  }

  function salesCategory($salescategory) {
    $cats = array("Customer","Prospect","Client","Other");

    return @$cats[$salescategory];
  }

  function getLastActivity($id,$type,$conn, $date = false) {
    $ret = '';
    if($type=='client') {
      $query = '';
      if($date && $date != '') {
        $query = " AND la_completedate <= '$date' ";
      }
      $q = "SELECT * 
        FROM wp_leads_actions
        WHERE la_client_id = $id
        $query
        ORDER BY la_completedate DESC
        LIMIT 1";
    } elseif($type=='leads') {
      $q = "SELECT * 
        FROM wp_leads_actions
        WHERE la_leads_id = $id
        ORDER BY la_completedate DESC
        LIMIT 1";
    }

    $r = mysqli_query($conn,$q);

    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $ret = nullDate($row['la_completedate'],"n/j/Y","No Activity");
      }
    } else {
      $ret = 'No Activity';
    }

    return $ret;
  }

  function getQuotesByType($id,$default,$conn) {
    $default = $default == '' ? 0 : $default;
    if($id>0 && $id !='') {
      $q = "SELECT *
        FROM wp_quotes
        WHERE wpq_client_id = $id
        AND wpq_deletedate IS NULL
        ORDER BY wpq_id DESC";
    } else {
      $q = "SELECT *
        FROM wp_quotes
        JOIN clients ON client_id = wpq_client_id
        WHERE wpq_deletedate IS NULL
        order by case when wpq_id=$default then 1000000 else wpq_id end DESC
        LIMIT 1000";
    }
    $r = mysqli_query($conn,$q);
//echo $q;

    if(mysqli_num_rows($r)>0) {
      $ret = '';
      while($row = mysqli_fetch_assoc($r)) {
          $sel='';
          if($default==$row['wpq_id']) {
            $sel = 'checked';
          }
        /*
          if(strlen($row['wpq_name'])>40) {
            $name = substr($row['wpq_name'],0,40).'...';
          } else {
            $name = $row['wpq_name'];
          }
          $ret .= '<option value="' . $row['wpq_id'] . '" ' . $sel . '>#' .$row['wpq_id'] . ' - ' . $name . '</option>';
        */
        echo '<li class="bb-light py-1"><label><input type="radio" name="linkedquote[]" value="'.$row['wpq_id'].'" data-name="'.$row['wpq_name'].'" class="form-control mr-2 align-middle" '.$sel.'>'.$row['wpq_id'].' - '.substr($row['wpq_name'],0,40).' <small>('.$row['client_customername'].')</small></label> <a href="'.$GLOBALS['base_url'].'/wallprotex/quotes/view/'.$row['wpq_id'].'" target="_blank"><small><i class="fal fa-external-link ml-1"></i></small></a></li>';
      }
    } else {
      $ret = '<li>No Quotes For This Customer</li>';
    }
    return $ret;
  }



  function equipfind($eq_id, $order_id, $datetime, $enddatetime, $return, $conn) {
    $q = "SELECT * 
      FROM orders 
      JOIN parts ON part_id = order_part_id 
      JOIN quotes ON quote_id = part_quote_id 
      LEFT OUTER JOIN schedule ON sched_order_id = order_id
      WHERE order_id = $order_id";
//echo $q;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $sched = $row;
      }
    }

// get from schedule any jobs that overlap current job
// get eqlist from 

    $q = "SELECT * FROM equipment WHERE eq_deletedate IS NULL";
    if($eq_id>0) {
      $q .= " AND eq_id = $eq_id";
    }
    $r = mysqli_query($conn,$q);

    $eqlist = array();
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $eqlist[] = $row;
      }
    }
  //echo $datetime;

    $s_date = date("n/j/Y H:i",strtotime($datetime));
    if($sched['sched_endtime']=='') {
      $e_date = $s_date;
      $hoursmax = 1;
    } else {
      $e_date = date("n/j/Y H:i",strtotime($sched['sched_endtime']));
      $hoursmax = 24;
    }

    $datediff = strtotime($e_date) - strtotime($s_date);
    $daydiff = floor($datediff / (60 * 60 * 24));

    $i = 0;
    while ($i <= $daydiff) {
      $h = 0;
      while ($h < $hoursmax) {
        $c_date = date("n/j/Y h:ia", strtotime("+".$i." day +".$h." hour",strtotime($s_date)));
  //echo $c_date.'<br>';
        foreach ($eqlist as $k => $v) {
          $used = 0;
          $q = "SELECT * 
            FROM schedule 
            JOIN orders ON order_id = sched_order_id
            JOIN parts ON part_id = order_part_id
            JOIN quotes ON quote_id = part_quote_id
            WHERE '".date("Y-m-d H:00:00",strtotime($c_date)) . "' BETWEEN sched_starttime AND sched_endtime 
            AND sched_equip LIKE ('%".$v['eq_id']."%') 
            AND quote_die_id <> {$sched['quote_die_id']}
            AND order_id <> $order_id"; // check if in use for the hour in question  
          $r = mysqli_query($conn,$q);
//echo $q.'<br>';
          if(mysqli_num_rows($r)>0) {
            while($s = mysqli_fetch_assoc($r)) {
              $eq_used = json_decode($s['sched_equip']);
              foreach ($eq_used as $kk => $vv) {

                if($vv->value == $v['eq_id']) {
                  $used = 1;
                  break;
                }
              }
            }
          }

          $use_date = '';
          if($used<1) { // not currently in use
            $q = "SELECT * FROM schedule WHERE sched_starttime > '".date("Y-m-d H:00:00",strtotime($c_date)) . "' AND sched_equip LIKE ('%".$v['eq_id']."%') ORDER BY sched_starttime AND sched_order_id <> $order_id";  // cycle through all future jobs
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($s = mysqli_fetch_assoc($r)) {
                $eq_used = json_decode($s['sched_equip']);
                foreach ($eq_used as $kk => $vv) {
                  if($vv->value == $v['eq_id']) {
                    $use_date = date("n/j/Y h:ia",strtotime($s['sched_starttime']));
                    break;
                  }
                }
              }
            }
          }
          if(@$use_date=='') {
            $use_date = 'indefinitely';
            $hrs = 100000;
          } else {
            $hrs = round((strtotime($use_date) - strtotime($c_date))/3600, 1);
          }

          if($used < 1) {
            //echo '&nbsp;&bull;&nbsp;'.$v['eq_name'] . ' (id ' . $v['eq_id'] . ') - available until ' . $use_date.' - (' . $hrs . ' hours)<br>';
          } else {
            $hrs = 0;
  //          echo $v['eq_name'] . ' (id ' . $v['eq_id'] . ') - IN USE!<br>';
          }
        }
        $h++;
      }
      $i++;
    }

  //echo 'end: ' . date("h:i:sa");
    if($eq_id>0) {
      return @$hrs;
    }
  }

  function eraseAvailability($conn) {
    //table doesn't exist? removed lines on 6-24-24
    // $q = "DELETE FROM scheduleavailable";
    // $r = mysqli_query($conn,$q);
  }


  function checkEquipOverlap($profile, $schedresults, $conn) {
    $linestr = $eq = '';
    foreach ($profile as $k => $v) {
      if($v->type=='lines') {
        if(@$v->allow!='') {
          $allow = explode(",", $v->allow->val);
          foreach ($allow as $key => $value) {
            if($value == $schedresults['sched_line_id']) {
              $linestr .= 'Line: '.$value.', ';
            }
          }

        }

      } else {
        // search schedule for equipment being used.
        if(@$v->allow!='') {
          $allow = explode(",", $v->allow->val);
          $schedusage = json_decode($schedresults['sched_equip']);
//print_r($schedusage);
          foreach ($allow as $key => $value) {
            foreach ($schedusage as $kk => $vv) {
              if($vv->value == $value) {
                $q = "SELECT * FROM equipment WHERE eq_id = $value";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  $eqrow = mysqli_fetch_assoc($r);
                  $eq .= $eqrow['eq_name'] . ', ';
                }
              }
            }
          }

        }
      }
    }

    return $linestr . $eq;
  }



  function scrape_page($url, $params) {
    $headers = array();
    $headers[] = 'Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept';
    $headers[] = 'Access-Control-Allow-Methods: POST';
    $headers[] = 'Access-Control-Allow-Origin: *';
    $headers[] = 'Content-Type: application/json';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 45);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
    $response = curl_exec($ch);
  //print_r($response);
    // CHECK TO SEE IF WE GOT AN ERROR  
    // IF SO, FORMAT IT LIKE THIS   ::28::Operation timed out afterseconds  
    if ((curl_errno($ch)) && (curl_errno($ch) != 0)) {
        $response = "::".curl_errno($ch)."::".curl_error($ch);
    }

    // SEND THE RESPONSE BACK TO THE SCRIPT
    return $response;
  }


function array_sort($array, $on, $order=SORT_ASC){

    $new_array = array();
    $sortable_array = array();

    if (count($array) > 0) {
        foreach ($array as $k => $v) {
            if (is_array($v)) {
                foreach ($v as $k2 => $v2) {
                    if ($k2 == $on) {
                        $sortable_array[$k] = $v2;
                    }
                }
            } else {
                $sortable_array[$k] = $v;
            }
        }

        switch ($order) {
            case SORT_ASC:
                asort($sortable_array);
                break;
            case SORT_DESC:
                arsort($sortable_array);
                break;
        }

        foreach ($sortable_array as $k => $v) {
            $new_array[$k] = $array[$k];
        }
    }

    return $new_array;
}

function clientTierSort($id,$tier,$conn) {
  $q = "SELECT DISTINCT c1.client_id, c1.client_customername, c1.client_ct_id, c1.client_salescategory, c1.client_tier, c1.client_user_id
    FROM clients c1
    JOIN clients c2 ON c2.client_user_id = c1.client_user_id
    WHERE c2.client_ct_id = c1.client_ct_id
    AND c2.client_salescategory = c1.client_salescategory
    AND c1.client_id <> c2.client_id
    AND c1.client_tier >= c2.client_tier
    AND c2.client_id = $id
    ORDER BY c1.client_tier";
  $r = mysqli_query($conn,$q);

  if(mysqli_num_rows($r)>0) {
    $i = $_POST['client_tier']+1;
    while($rr = mysqli_fetch_assoc($r)) {
      $q = "UPDATE clients SET client_tier = $i WHERE client_id = {$rr['client_id']}";
      $r2 = mysqli_query($conn,$q);

      $i++;
    }
  }
}

function getUnscheduledOrders($conn,$die_id = false,$sched_id=false) {

    $q = "SELECT * FROM extrusionlines ORDER BY line_name";
    $r = mysqli_query($conn,$q);
    $lin_ary = array();
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $lin_ary[$row['line_id']] = $row['line_name'];
      }
    }


    $disp = '';
    $query = '';
    if($die_id) {
      $query = " AND die_id = $die_id ";
    }
    $q = "SELECT DISTINCT quote_die_id, die_number, die_profile
      FROM orders 
      JOIN parts ON part_id = order_part_id
      JOIN quotes ON quote_id = part_quote_id
      JOIN dies ON die_id = quote_die_id
      WHERE NOT EXISTS (SELECT *
        FROM schedule WHERE sched_order_id = order_id)
      $query
      -- ORDER BY order_status ASC, order_createdate DESC
      ";

    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * 
          FROM orders 
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies on die_id = quote_die_id
          JOIN clients ON client_id = quote_client_id
          WHERE quote_die_id = {$row['quote_die_id']}
          AND NOT EXISTS (SELECT * FROM schedule WHERE sched_order_id = order_id)
          ORDER BY order_deliverydate ASC";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          if(mysqli_num_rows($rr)>1) {
            $disp .= '<div class="diegroup">';
          }
          if ($row['die_profile'])
          $profile = json_decode($row['die_profile']);
        else
        $profile = [];

          $class = '';
          $linestr = '';
          $datalines = '';
          if(@sizeof($profile)>0) {

            foreach ($profile as $k => $v) {
              if($v->type=='lines') {
                if(@$v->allow!='') {
                  $allow = explode(",", $v->allow->val);
                  $linestr = 'Lines: ';
                  $i = 0;
                  foreach ($allow as $key => $value) {
                    if($value!='') {
                      $i++;
                      $datalines .= $value.',';
                      $class .= 'order-unsched_'.$value . ' ';
                      $linestr .= $lin_ary[$value].', ';
                    }
                  }

                  $linestr = substr($linestr, 0, strlen($linestr)-2);
                }
              }
            }
          }

          $i=0;
          $time = 0;
          $orders = array();
          $wo = '';
          while($row2 = mysqli_fetch_assoc($rr)) {
            $orders[] = $row2;
          }
          foreach ($orders as $k => $order) {
              $addclass='';
              $quote_calcs = getCalcs($order['quote_id'],'',$conn);
              $ptwt = $quote_calcs['ptwt'];

              $totft = $order['part_length'] / 12 * $order['order_quantity'];
              if($ptwt) {
                $ptwtot = $ptwt * $order['part_length'] / 12;
                $totlbs = ceil($ptwtot*$order['order_quantity']/1000*2.205);
                $tothr = $totlbs / $quote_calcs['lbshr'];
                //$hours = round($tothr+$order['quote_setup'],2);
                $time = $time + round($tothr,2);
              } else {
                $time = $time + $tothr = number_format($order['order_hours']);
              }
              $wo .= $order['order_wonumber'].', ';
//echo $order['order_id'].'^'.$time.'--';
          }

          $wo = substr($wo, 0, strlen($wo)-2);

          foreach ($orders as $k => $order) {
            // only deal with the first order on a die
            if($i == 0) {

              if($linestr=='') {
                $linestr = '<strong>No Die Profile Set!</strong>';
              }

              $deliverydate = new DateTime($order['order_deliverydate']);
              $deliverydate->sub(new DateInterval('PT'.ceil($time).'H'));

              if(strtotime($order['order_deliverydate']) < time()) {
                $addclass .= ' order-overdue ';
              }
              if($deliverydate->getTimestamp() < time()) {
                $addclass .= ' order-startsoon ';
              }
              if(@sizeof($profile)==0) {
                $addclass .= ' order-noprofile';
              }
              if($order['order_status'] == 'On Hold') {
                $addclass .= ' order-onhold';
              }
              if($order['client_customername'] == 'Wallprotex') {
                $addclass .= ' order-wallprotex';
              }
              $disp .= '<div class="order-unsched '.$class.@$addclass.'" data-orderid="' . $order['order_id'] . '" data-hours="' . $time . '" data-lines="' . $datalines . '">
                <a href="' . $GLOBALS['base_url'] . 'orders/view/' . $order['order_id'] . '">
                <center><strong>Die ' . $row['die_number'] . '</strong></center>'.$time.' hrs (' . round(str_replace(',', '', $time) / 24,2) . ' days)
                <center>WO ' . $wo . '</center>';
              $disp .= '' . $order['client_customername'].'</a>';
              $disp .= '<br>' . $linestr;
              $disp .= '<br>begin by: '.$deliverydate->format("n/j/Y g:ia");
              //$disp .= '<div class="collapse unsched-collapse" id="collapse_'.$order['order_id'].'" data-btn="collapsebtn_'.$order['order_id'].'">Part: ' . $order['part_number'] . ' - ' . nullDate($order['order_deliverydate'],"n/j/Y");

              if($sched_id) {
                $disp .= '<br><a href="#" sched-id="'.@$sched_id.'" order-id="' . $order['order_id'] . '" data-hours="' . ($time-$order['quote_setup']) . '" class="sched-next">Schedule Next</a>';
              }

              //$disp .='</div>';
              //$disp .= '<a data-toggle="collapse" href="#collapse_'.$order['order_id'].'" role="button" aria-expanded="false" aria-controls="collapse_'.$order['order_id'].'" id="collapsebtn_'.$order['order_id'].'" class="d-block mt-1">View More +</a>';


              $disp .= '</div>';
              $i++;

            }
          }
          if(mysqli_num_rows($rr)>1) {
            $disp .= '</div>';
          }

        }
      }
    }
    if($disp == '') {
      $disp = 'No Unscheduled Orders';
      if($die_id) {
        $disp .= ' for This Die';
      }
    }
    return $disp;
}



function updateOrderCompletion($completed,$totalboxes,$conn,$sched_id,$notes) {
  // calc percent complete
  $perc = $completed / $totalboxes * 100;

  // insert linelog record 
  $q = "INSERT INTO linelog (ll_sched_id, ll_type, ll_value, ll_description, ll_updatedby, ll_stampdate) 
    SELECT $sched_id, 'progress', $perc, '".mysqli_escape_string($conn,$notes)."', {$_SESSION['user']['user_id']}, NOW()";
  $r = mysqli_query($conn,$q);

  // calc new end time
  $q = "SELECT DISTINCT * 
    FROM schedule 
    JOIN orders ON order_id = sched_order_id 
    JOIN parts ON part_id = order_part_id
    JOIN quotes ON quote_id = part_quote_id
    WHERE sched_id = $sched_id";
  $r = mysqli_query($conn,$q);
  $sched = mysqli_fetch_assoc($r);

  $end = strtotime($sched['sched_endtime']);
  $start = strtotime($sched['sched_starttime']);

  //$hours = ($sched['order_hours']-$sched['quote_setup'])*3600;  // total hours in seconds

  // don't need to remove hours, because order_hours doesn't include those.
  $hours = $sched['order_hours']*3600;  // total hours in seconds

//echo '<br>total hours: '.$hours/3600;
  $newend = time();

  // get remaining time
  $hours = $hours * (1 - $perc/100);
//echo '<br>remaining hours: '.$hours / 3600;
  // add remaining time to now
  $newend = $newend + $hours;
//echo '<br>new end: '.date("Y-m-d H:00:00",$newend);

  // add in set up hours in seconds
  $newend = $newend + ($sched['quote_setup'] * 3600);

  // round up to nearest hour
  $newend = $newend - ($newend % 3600);
  $newend = $newend + 3600;

  // update order record
  $q = "UPDATE orders SET order_boxescomplete = $completed WHERE order_id = {$sched['order_id']}";
  $r = mysqli_query($conn,$q);

  // update schedule record
  $q = "UPDATE schedule SET sched_endtime = '".date("Y-m-d H:00:00",$newend)."' WHERE sched_id = $sched_id";
  $r = mysqli_query($conn,$q);

  $hoursdiff = ($newend - $end)/60/60;
//echo $hoursdiff.'<br>';

  // only adjust the upcoming jobs if they are getting pushed back
  if($hoursdiff > 0) {    
    // cycle through all other jobs after this one on same line and adjust 
    $q = "SELECT * 
      FROM schedule 
      WHERE sched_line_id = {$sched['sched_line_id']} 
      AND sched_starttime >= '{$sched['sched_starttime']}'
      AND sched_id <> {$sched['sched_id']}
      ORDER BY sched_starttime";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $prev_e = $newend;
      while($future = mysqli_fetch_assoc($r)) {
  //echo $future['sched_id'].'<br>';
        if(strtotime($future['sched_starttime']) < $prev_e) {
          $new_s = strtotime($future['sched_starttime']) + $newend - $end;
          $new_e = strtotime($future['sched_endtime']) + $newend - $end;

          $q = "UPDATE schedule SET sched_starttime = '".date("Y-m-d H:00:00",$new_s)."', sched_endtime = '".date("Y-m-d H:00:00",$new_e)."' WHERE sched_id = {$future['sched_id']}";
          $r2 = mysqli_query($conn,$q);
  //echo $q;
          $prev_e = $new_e;
        }
      }
    }
  }

  if($r) {
    return '';
  } else {
    return "Looks like there was an issue with the database...";
  }

}



/* PHILIPS HUE */

  function getTokens($conn) {
    $q = "SELECT * FROM tokens";
    $r = mysqli_query($conn, $q);
    if(mysqli_num_rows($r)>0) {
      $tokens = mysqli_fetch_assoc($r);
    }
    return $tokens;
  }

  function getAccess($conn) {
    $tokens = getTokens($conn);

    $url = 'https://api.meethue.com/v2/oauth2/token';

    $post_data = array(
      "refresh_token" => $tokens['refresh'],
      "grant_type" => 'refresh_token'
    );

    $data_json = http_build_query($post_data);
    $ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Authorization: Basic '.base64_encode('OecbCrsv5sU9AL5bSq8JIIYAmFfLv1Sl:BdvEKIcK8Pg5Qb4z'),
      'Content-Type: application/x-www-form-urlencoded'
    ));       
    $response  = curl_exec($ch);
    curl_close($ch);
    $ret = json_decode($response);

    if ($ret && isset($ret->access_token) && isset($ret->refresh_token)) {
      $q = "UPDATE tokens SET access = '".$ret->access_token."', refresh = '".$ret->refresh_token."'";
      $r = mysqli_query($conn, $q);
    }
  }

  function getLights($username, $conn) {
    $tokens = getTokens($conn);

    $url = 'https://api.meethue.com/route/clip/v2/resource/light';

    $ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Authorization: Bearer '.$tokens['access'],
      'Content-Type: application/x-www-form-urlencoded',
      'hue-application-key: ' . $username
    ));       
    $response  = curl_exec($ch);

    curl_close($ch);
    $ret = json_decode($response);

    if($ret->error == 'invalid_token') {
      getAccess($conn);
    } else {
      return $ret;
    }
  }


  function getLight($username, $light, $conn) {
    $all_lights = getLights($username, $conn);


    $real_light_id = 0;
    foreach($all_lights->data as $light_obj) {
      if ($light_obj->id_v1 == '/lights/' . $light) {

        return $light_obj;
        break;
      }
    }


    return false;
  }


  function controlLights($username,$light,$state,$hue,$brightness, $conn) {
    if(!strstr($_SERVER['SERVER_NAME'], 'beta')) {
      //get all lights
      $all_lights = getLights($username, $conn);

      $real_light_id = 0;
      foreach($all_lights->data as $light_obj) {
        if ($light_obj->id_v1 == '/lights/' . $light) {
          $real_light_id = $light_obj->id;
          break;
        }
      }

      $tokens = getTokens($conn);
      $url = 'https://api.meethue.com/route/clip/v2/resource/light/'.$real_light_id;

      $post_data = array(
        'on' => [
          'on' => $state ? true : false,
        ],
        'color' => [
          'xy' => [
            'x' => $hue[0],
            'y' => $hue[1]
          ]
          ],
        "dimming" => [
          'brightness' => $brightness / 255 * 100
        ]
      );
      $data_json = json_encode($post_data);
  //print_r($data_json);
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
      curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
      curl_setopt($ch, CURLOPT_TIMEOUT, 10);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer '.$tokens['access'],
        'Content-Type: application/json',
        'hue-application-key: ' . $username
      ));

      $response  = curl_exec($ch);
 
      if(curl_errno($ch))
         echo 'Curl error: '.curl_error($ch);
      curl_close($ch);
      $ret = json_decode($response);
  //print_r($ret);

       if($ret->error == 'invalid_token') {
        getAccess($conn);
        controlLights($username,$light,$state,$hue,$brightness, $conn);
      } else {

      }
    }

  }

/*
  function convertXYtoRGB($x,$y) {
    if($x == '0.3227' && $y =='0.3290') {
      return '#fff';
    } elseif($x == '' && $y =='') {
      return '#';
    }
  }
*/
    function convertXYtoRGB($x,$y,$bri) {
      if ($bri == 0)
        return '#000000';
      $z = 1.0 - $x - $y;
      $Y = $bri / 255.0;
      $X = ($Y / $y) * $x;
      $Z = ($Y / $y) * $z;

      $r = $X * 1.612 - $Y * 0.203 - $Z * 0.302;
      $g = ($X * -1) * 0.509 + $Y * 1.412 + $Z * 0.066;
      $b = $X * 0.026 - $Y * 0.072 + $Z * 0.962;

      $r = $r <= 0.0031308 ? 12.92 * $r : (1.0 + 0.055) * pow($r, (1.0 / 2.4)) - 0.055;
      $g = $g <= 0.0031308 ? 12.92 * $g : (1.0 + 0.055) * pow($g, (1.0 / 2.4)) - 0.055;
      $b = $b <= 0.0031308 ? 12.92 * $b : (1.0 + 0.055) * pow($b, (1.0 / 2.4)) - 0.055;

      $maxValue = max( $r , $g, $b );

      $r = $r / $maxValue;
      $g = $g / $maxValue;
      $b = $b / $maxValue;

      $r = $r * 255; if ($r < 0) $r = 255;
      $g = $g * 255; if ($g < 0) $g = 255;
      $b = $b * 255; if ($b < 0) $b = 255;

      $r = dechex(round($r));
      $g = dechex(round($g));
      $b = dechex(round($b));

      if (strlen($r) < 2)     $r = "0" . ($r);
      if (strlen($g) < 2)     $g = "0" . ($g);
      if (strlen($b) < 2)     $b = "0" . ($b);

      return "#".$r.$g.$b;
    }

    function setQCInterval($type, $sched_id, $interval,$conn) {
      $time = date("Y-m-d",time() + $interval*60);
      $q = "UPDATE schedule SET sched_qctimeout = '$time' WHERE sched_id = $sched_id";
      $r = mysqli_query($conn,$q);
    }

    function displayQCInterval($sched_id, $conn) {
      if (!$sched_id)
        return "";
      $q = "SELECT * FROM schedule JOIN extrusionlines ON line_id = sched_line_id WHERE sched_id = $sched_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          if(nullDate($row['sched_qctimeout'],"n/j/y",'')=='') {
            $ret = 'No QC interval set.';
          } elseif(time() > strtotime($row['sched_qctimeout'])) {
            $ret = '<span class="text-danger font-weight-bold">Please run QC checks</span>';
            // set light to blue
            controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',$row['line_hue'],true,array(0.1384,0.0956),225, $conn);
          } else {
            $ret = 'QC check needed at '.date("g:ia",strtotime($row['sched_qctimeout']));
          }
        }
        
      } else {
        $ret = 'No QC interval set.';
      }
      return $ret;
    }



    function notifyOperator($line, $color, $conn) {
      if(!strstr($_SERVER['SERVER_NAME'], 'beta')) {
        $operators = [];
        $q = "SELECT DISTINCT operators.*, line_id, GROUP_CONCAT(DISTINCT opn_status
            ORDER BY opn_status ASC
            SEPARATOR ', ') AS status
          FROM operator_notify 
          JOIN operators ON op_id = opn_op_id
          JOIN extrusionlines ON line_id = opn_line_id
          WHERE line_id = $line
          GROUP by op_id";
        $rrr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rrr)>0) {
          while($op = mysqli_fetch_assoc($rrr)) {
            $operators[] = $op;
          }
        }

        // see if we need to text anyone
        foreach ($operators as $k => $v) {
          if(strpos($v['status'], $color)>-1) {
            switch (trim($v['op_carrier'])) {
              case 'ATT':
                $suffix = 'txt.att.net';
              break;
              case 'T-Mobile':
                $suffix = 'tmomail.net';
              break;
              default:
                $suffix = 'msg.fi.google.com';
              break;
            }
            $to = trim($v['op_phone']).'@'.$suffix;
            //$to = '7605213790@msg.fi.google.com';
            $line_name = $line==11?'Material Station':'Line '.$line;

            $message = 'Check '.$line_name.' - The light has turned '.$color;
//echo $v['op_first'].'<br>';
//echo $message;
            $q = "UPDATE operator_notify SET opn_last_notify = NOW() WHERE opn_op_id = {$v['op_id']} AND opn_line_id = {$v['line_id']}";
            $rrr = mysqli_query($conn,$q);

            sendEmail(array($to,''), array('alerts@itascaplastics.com', 'Itasca Plastics'), $subject = false, $message);
          }
        }
        exit;
      }
    }


    function calcDe($l1, $a1, $b1, $l2, $a2, $b2) {
      $l2 = (float)$l2;
      $l1 = (float)$l1;
      $a1 = (float)$a1;
      $a2 = (float)$a2;
      $b1 = (float)$b1;
      $b2 = (float)$b2;

      return sqrt( pow(($l2 - $l1),2) + pow(($a2 - $a1),2) + pow(($b2 - $b1),2) );
    }

    function calcdeCMC($l1, $a1, $b1, $l2, $a2, $b2, $wt_l=2, $wt_c=1) {
      $l1 = (float)$l1;
      $a1 = (float)$a1;
      $b1 = (float)$b1;
      $l2 = (float)$l2;
      $a2 = (float)$a2;
      $b2 = (float)$b2;
      $wt_l = (float)$wt_l;
      $wt_c = (float)$wt_c;
      $xC1 = sqrt( ( pow($a1,2) ) + ( pow($b1,2) ) );
      $xC2 = sqrt( ( pow($a2,2) ) + ( pow($b2,2) ) );
      $xff = sqrt( ( pow($xC1,4) ) / ( ( pow($xC1,4) ) + 1900 ) );
      $xH1 = CieLab2Hue( $a1, $b1 );

      if ( $xH1 < 164 || $xH1 > 345 ) {
        $xTT = 0.36 + abs( 0.4 * cos( deg2rad(  35 + $xH1 ) ) );
      } else {
        $xTT = 0.56 + abs( 0.2 * cos( deg2rad( 168 + $xH1 ) ) );
      }
      if ( $l1 < 16 ) {
        $xSL = 0.511;
      } else {
        $xSL = ( 0.040975 * $l1 ) / ( 1 + ( 0.01765 * $l1 ) );
      }

      $xSC = ( ( 0.0638 * $xC1 ) / ( 1 + ( 0.0131 * $xC1 ) ) ) + 0.638;
      $xSH = ( ( $xff * $xTT ) + 1 - $xff ) * $xSC;
      $xDH = sqrt( pow(( $a2 - $a1 ),2) + pow(( $b2 - $b1 ),2) - pow(( $xC2 - $xC1 ),2) );
      $xSL = ( $l2 - $l1 ) / ( $wt_l * $xSL );
      $xSC = ( $xC2 - $xC1 ) / ( $wt_c * $xSC );
      $xSH = $xDH / $xSH;

      return sqrt( pow($xSL,2) + pow($xSC,2) + pow($xSH,2) );
    }

    function CieLab2Hue( $var_a, $var_b ) {         //Function returns CIE-H° value
      $var_bias = 0;
      if ( $var_a >= 0 && $var_b == 0 ) {
        return 0;
      }
      if ( $var_a <  0 && $var_b == 0 ) {
        return 180;
      }
      if ( $var_a == 0 && $var_b >  0 ) {
        return 90;
      }
      if ( $var_a == 0 && $var_b <  0 ) {
        return 270;
      }
      if ( $var_a >  0 && $var_b >  0 ) {
        $var_bias = 0;
      }
      if ( $var_a <  0 ) {
        $var_bias = 180;
      }
      if ( $var_a >  0 && $var_b <  0 ) {
        $var_bias = 360;
      }

      return ( rad2deg( atan( $var_b / $var_a ) ) + $var_bias );
    }


    function get_latest_doc($id, $cat, $section, $number, $conn) {
      $q = "SELECT * 
        FROM doc_center 
        WHERE dc_cat_id = '$cat'
        AND dc_section = '$section'
        AND dc_doc_number = '$number'
        ORDER BY dc_revision DESC
        LIMIT 1";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $doc = mysqli_fetch_assoc($r);
      } else {
        $doc = '';
      }
      return $doc;
    }

    function count_documents($page, $id, $conn) {
      $q = "SELECT * FROM procedures WHERE proc_page = '$page' AND proc_ref_id = $id AND proc_deletedate IS NULL";
      $rrr = mysqli_query($conn,$q);
      $ret = 0;
      if(mysqli_num_rows($rrr) > 0) {
        $ret = mysqli_num_rows($rrr);
      }

      return $ret;
    }

    function get_documents($page, $id, $conn) {
      $ret = '<tr><td colspan="5">No Documents Found</td></tr>';

      $q = "SELECT * FROM procedures LEFT OUTER JOIN doc_center ON dc_id = proc_dc_id WHERE proc_page = '$page' AND proc_ref_id = $id AND proc_deletedate IS NULL ORDER BY proc_order";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '';
        while($row = mysqli_fetch_assoc($r)) {
//print_r($row);
          if($row['proc_dc_id']!='') {
            $doc = get_latest_doc($row['dc_id'], $row['dc_cat_id'], $row['dc_section'], $row['dc_doc_number'], $conn);
          }
//print_r($doc);
          $link = $GLOBALS['base_url'].'/uploads/doc_center/';
          $ms_array = array('.xls', '.csv','.doc','.docx');
          foreach ($ms_array as $v) {
            if(is_array($doc) && strpos($doc['dc_filename'], $v)>-1) {
              $link = 'https://view.officeapps.live.com/op/view.aspx?src='.$link;
              break;
            }
          }

          $type = $row['proc_url'] != '' ? 'link' : 'doc';
          $name = is_array($doc) && $doc['dc_id']!=''?$doc['dc_filename']:$row['proc_name'];
          $url = is_array($doc) && $doc['dc_id']!=''?$link.$doc['dc_filename']:$row['proc_url'];
          $linkname = is_array($doc) && $doc['dc_id']!=''?$doc['dc_filename']:$row['proc_url'];
          $ret .= '<tr id="proc_'.$row['proc_id'].'" data-type="'.$type.'" data-id="'.$row['proc_id'].'" data-doc="'.$row['proc_dc_id'].'" data-name="'.$row['proc_name'].'" data-url="'.$row['proc_url'].'" data-description="'.$row['proc_description'].'">
            <td class="text-nowrap">'.$name.'</td>
            <td><a href="'.$url.'" target="_blank">'.$linkname.'</a></td>
            <td>'.$row['proc_description'].'</td>
            <td class="handle"><i class="fal fa-sort px-3"></i></td>
            <td><a href="#" class="edit-proc">Edit</a></td>
          </tr>';

        }
      }

      return $ret;
    }

    function display_schedule_details($id,$conn,$order_hours,$action='view',$new=0) {

      if ($id) {
        $q = "SELECT * 
          FROM schedule
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          LEFT OUTER JOIN extrusionlines ON line_id = sched_line_id
          WHERE sched_id = $id";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $sched = mysqli_fetch_assoc($r);
          $profile = json_decode($sched['die_profile']);
          $sched_equip = json_decode($sched['sched_equip']);
        } else {
          return;
        }
        eraseAvailability($conn);
      } else {
        return;
      }
        $GLOBALS['action'] = $action;

    ?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Scheduled Item - Part <?= $sched['part_number'];?><span class="icon-grp small"><input type="button" class="btn btn-danger btn-sm unschedjob" value="Unschedule" data-id="<?=$id;?>"><a href="<?php echo $GLOBALS['base_url'];?>orders/view/<?php echo $sched['order_id'];?>" class="btn btn-primary btn-sm small ml-3" target="_blank">View Order</a></span></div>
          <div class="col-12">
            <form>
              <input type="hidden" name="id" value="<?=$id;?>">
              <input type="hidden" name="order_id" value="<?=$sched['order_id'];?>">
              <input type="hidden" name="hours" value="<?=$sched['order_hours'];?>">
              <input type="hidden" name="setup" value="<?=$sched['quote_setup'];?>">
              <input type="hidden" name="new" value="<?=$new;?>">
              <table class="table table-striped tableborder">
                <tr><th>Item</th><th>Selected</th><th>Also Available</th></tr>

                <?php
                  $equip = array();
                  $q = "SELECT * 
                    FROM schedule
                    WHERE ((sched_starttime >= '{$sched['sched_starttime']}'
                      AND sched_endtime <= '{$sched['sched_endtime']}')

                    OR (sched_starttime < '{$sched['sched_starttime']}'
                      AND sched_endtime > '{$sched['sched_starttime']}')

                    OR (sched_starttime < '{$sched['sched_endtime']}' 
                      AND sched_endtime > '{$sched['sched_endtime']}'))

                    AND sched_id <> {$sched['sched_id']}";
    //echo $q;
                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      if ($row['sched_equip'])
                      $eqlist = json_decode($row['sched_equip']);
                      else
                      $eqlist = [];
                      if(@sizeof($eqlist)>0) {
                        foreach ($eqlist as $k => $v) {
                          $equip[] = $v->value;
                        }
                      }

                    }
                  }
    //print_r($equip);
                  $i = -1;
                  foreach ($profile as $k => $v) {
                    if($v->type=='lines') {
                      $linestr = '';
                      echo '<tr><td>Line</td>';
                      echo '<td>' . $sched['line_name'] . '</td>';
                      if(@$v->allow!='') {
                        $allow = explode(",", $v->allow->val);
                        foreach ($allow as $key => $value) {
                          if($value!='' && $value != $sched['line_id']) {
                            $linestr .= $value.', ';
                          }
                        }

                        $linestr = substr($linestr, 0, strlen($linestr)-2);
                        echo '<td>' . $linestr . '</td></tr>';
                      }
                    } else {
                      // search schedule for equipment being used.
                      if(@$v->allow!='') {
                        $q = "SELECT * FROM equipmenttypes WHERE eqtype_id = {$v->type}";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          $eqtype = mysqli_fetch_assoc($r);
                        }
                        echo '<tr><td>' . $eqtype['eqtype_name'] . '</td>';

                        $allow = explode(",", $v->allow->val);
                        if($action=='edit') {
                          echo '<td><select class="form-control required eqselect" name="eq_' . $v->type . '" data-type="' . $v->type . '"><option></option>';
                          foreach ($allow as $key => $value) {

                            if($value!='') {
                              $q = "SELECT * FROM equipment WHERE eq_id = $value";
                              $r = mysqli_query($conn,$q);
                              if(mysqli_num_rows($r)>0) {
                                $eq = mysqli_fetch_assoc($r);
                              }

                              $disabled=$selected='';
                              if(in_array($value, $equip)) {
                                $disabled = 'disabled';
                              }

                              $sel = @$sched_equip[$i]->value;
                              if($sel == $value) {
                                $selected = 'selected';
                              }
                              echo '<option '.@$disabled . ' ' . $selected . ' value="' . $value .'">' . $eq['eq_name'] . '</option>';
                            }
                          }
                          echo '</select></td><td></td>';
                          
                        } else {
                          echo '<td>';
                          $option = '';
                          $disabled=$selected='';
                          foreach ($allow as $key => $value) {
                            if($value!='') {
                              $q = "SELECT * 
                                FROM equipment 
                                WHERE eq_id = $value";
                              $r = mysqli_query($conn,$q);
                              if(mysqli_num_rows($r)>0) {
                                $eq = mysqli_fetch_assoc($r);
                              }

                              $disabled=$selected='';
                              if(in_array($value, $equip)) {
                                $disabled = 'disabled';
                              }

                              $sel = @$sched_equip[$i]->value;
                              if($sel == $value) {
                                $selected = $eq['eq_name'];
                              } else {
                                $option .= '<span class="' . $disabled . '">' . $eq['eq_name'].'</span>, ';
                              }
                            }
                          }
                          echo $selected;
                          $option = substr($option, 0, strlen($option)-2);
                          echo '</td><td>' .$option . '</td>';

                        }

                        echo '</tr>';
                      }
                    }
                    $i++;
                  }
                  ?>
                  <?php

                  if($action=="edit") {
                  echo '<tr><td>Start Time</td>
                      <td>'. data_val('sched_starttime',@$sched,'date',true,'',10,$class='form-control input-sm datepicker',$cssid='',$placeholder='',$extras='required','').'</td>
                      <td>
                        <select name="start_time" class="form-control">';
                          foreach ($GLOBALS['hours'] as $k => $v) {
                            $sel = '';
                            if(date("H",strtotime($sched["sched_starttime"]))==$k) {
                              $sel = 'selected';
                            }
                            echo '<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
                          }
                    echo '</select>
                      </td>
                    </tr>';
                  $checked = '';
                  if($sched['sched_setup']>0) {
                    $checked = 'checked';
                  }
                  echo '<tr><td>Include Set up Time? ('.$sched['quote_setup'].' hrs)</td><td colspan="2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" value="1" id="sched_setup" name="sched_setup" '.$checked.'>
                      <label class="custom-control-label align-self-center" for="sched_setup">Yes</label>
                    </div>';

                  $q = "SELECT * 
                    FROM orders 
                    JOIN parts ON part_id = order_part_id
                    JOIN quotes ON quote_id = part_quote_id
                    JOIN dies ON die_id = quote_die_id                
                    WHERE die_id = {$sched['die_id']}
                    AND NOT EXISTS (SELECT *
                      FROM schedule 
                      WHERE sched_order_id = order_id)";
                  $rrr = mysqli_query($conn,$q);
                  if(mysqli_num_rows($rrr)>0) {
                    echo '<tr><td>Also Schedule:</td><td colspan="2">';
                    while($others = mysqli_fetch_assoc($rrr)) {
                      echo '<div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input other-orders" value="'.$others['order_id'].'" id="other_'.$others['order_id'].'" name="others[]" checked>
                        <label class="custom-control-label align-self-center" for="other_'.$others['order_id'].'">Part '.$others['part_number'].' ('.$others['order_wonumber'].') - '.$sched['quote_description'].'<br>Delivery Date '.date("n/j/y", strtotime($others['order_deliverydate'])).'</label>
                      </div>';
                    }
                    echo '</td></tr>';
                  }

                  echo '</td></tr>';
                  //echo '<tr><td colspan=3><input type="button" class="btn btn-primary saveschedequip" value="Save">&nbsp;<input class="btn btn-primary" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'schedule/view/' . $GLOBALS['id'] . '\'"></td></tr></tr>';
                  } else {
                    echo '<tr><td colspan=3><input class="btn btn-primary" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'schedule/edit/' . $GLOBALS['id'] . '\'"></td></tr></tr>';
                  }
                ?>
              </table>
            </form>
          </div>
          <div class="col-12">
            <table class="table table-striped tableborder">
              <tr><td>Part:</td><td><a href="<?=$GLOBALS['base_url'];?>part/view/<?=$sched['part_id'];?>" target="_blank"><?=$sched['part_number'];?></a></td></tr>
              <tr><td>Die:</td><td><a href="<?=$GLOBALS['base_url'];?>dies/view/<?=$sched['die_id'];?>" target="_blank"><?=$sched['die_number'];?></a></td></tr>
              <tr><td>Quote:</td><td><a href="<?=$GLOBALS['base_url'];?>quotes/view/<?=$sched['quote_id'];?>" target="_blank"><?=$sched['quote_description'];?></a></td></tr>
              <tr><td>Order:</td><td><a href="<?=$GLOBALS['base_url'];?>orders/view/<?=$sched['order_id'];?>" target="_blank"><?=$sched['order_id'];?></a></td></tr>
              <tr><td>Start Date:</td><td><?=nullDate($sched['sched_starttime'],"n/j/Y g:ia");?></td></tr>
              <tr><td>End Date:</td><td><?=nullDate($sched['sched_endtime'],"n/j/Y g:ia");?></td></tr>
              <tr><td>Total Runtime:</td><td><?=$sched['order_hours'];?> hours</td></tr>
            </table>
          </div>


        </div>
      </div>
    <?php      
    }

    function get_cost($cost=0,$type='',$weight=1,$conn=false) {
      if($type && $type === 'AR') {
        $q = "SELECT * FROM costs WHERE cost_item = 'Aluminum'";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $cost = number_format($row['cost_cost'] * $weight, 2);
          }
        }
      }
      return $cost;
    }
?>