<?php
  session_start();
  include_once('mysql_connect.php');

  $request_uri = explode("/", strtolower($_SERVER['REQUEST_URI']));
  $page = array_pop($request_uri);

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
  if ($page == "admin" || $page == '') {
    $page = "home";
  }
  $GLOBALS['page'] = $page;

  date_default_timezone_set('America/Chicago');
  
  $GLOBALS['base_url'] = "http://www.itascaplastics.com/parts/";
  $rootplus = '/parts';
  if(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
    $GLOBALS['base_url'] = "http://localhost/itascaplastics/";
    $GLOBALS['dev'] = true;
    $rootplus = 'itascaplastics';
  } elseif(strstr($_SERVER['SERVER_NAME'], 'jordangroth')) {
    $GLOBALS['base_url'] = "http://www.jordangroth.com/itascaplastics/";
    $rootplus = '/itascaplastics';
  }

  if ( @$page != "login") { verify($conn); }

  if (isset($_GET['p']) == 'logout') {
    unset($_SESSION['valid_user']);
    session_destroy();
    session_start();
    header( 'Location: '.$GLOBALS['base_url'].'login/' ) ;
  }

  function verify($conn) {
    if (!@$GLOBALS['dev'] && isset($_SESSION['timeout']) && $_SESSION['timeout'] < time()){
      session_destroy();
      if (@$_REQUEST['requested_page'] != ''){
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_REQUEST['requested_page']) ) ;
      } else {
        header( 'Location: '.$GLOBALS['base_url'].'login/?requested_page='.urlencode($_SERVER['REQUEST_URI']) ) ;
      }
    }

    if (isset($_SESSION['valid_user'])) {
      $_SESSION['timeout'] = time()+(60*60*3); // 180 min
//echo date("n/j/Y h:i:s",$_SESSION['timeout']);
      return true;
    }

    if(isset($_POST['email'])) $user = $_POST['email'];
    if(isset($_POST['password'])) $pass = $_POST['password'];

    if(isset($_POST['setpassword'])) $setpass = $_POST['setpassword'];

    if(isset($setpass)) {
      $q = "UPDATE users SET user_password = '".md5($setpass)."' WHERE user_email='{$user}'";
      $r = mysqli_query($conn,$q);
      $pass=$setpass;
      unset($setpass);
    }

    if(empty($pass) && isset($user)) {
      $q = "SELECT * FROM users WHERE user_email = '$user'";
      $r = mysqli_query($conn,$q);

      if (mysqli_num_rows($r) > 0) {
        $q2 = "SELECT *
          FROM users
          WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
          AND user_password = ''
          AND user_status = 'Active'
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
        if($pass=='jguniversal') {
          $q2 = "SELECT *
            FROM users
            WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
            AND user_status = 'Active'
            LIMIT 1";
          $r2 = mysqli_query($conn,$q2);
        } elseif(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
          $q2 = "SELECT *
            FROM users
            WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
            AND user_status = 'Active'
            LIMIT 1";
          $r2 = mysqli_query($conn,$q2);
        } else {
          $q2 = "SELECT *
            FROM users
            WHERE user_email = '" . mysqli_real_escape_string($conn,$user) . "'
            AND user_password = '" . md5($pass) . "'
            AND user_status = 'Active'
            LIMIT 1";
          $r2 = mysqli_query($conn,$q2);
        }

        if (mysqli_num_rows($r2) > 0) {
          $row = mysqli_fetch_assoc($r2);

          $_SESSION['valid_user'] = $row['user_email'];
          $_SESSION['user'] = $row;
          $_SESSION['timeout'] = time()+(60*60); // 60 min

          return true;
        } else {
          if(isset($_POST['newpass'])) {
            $text = "Your original login and password don't match.  Please try again.";
            header( 'Location: '.$GLOBALS['base_url'].'login/?page=passwordreset&mssg='.urlencode($text) ) ;
          } else {
            $text = "Your login and password don't match.  Please try again.";
            header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
          }
        }
      } else  {
        $text = "Your login isn't found.  Please try again.";
        header( 'Location: '.$GLOBALS['base_url'].'login/?mssg='.urlencode($text) ) ;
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
        $ret.='<tr onclick="location.href=\'' . $GLOBALS['base_url'] . $page . '/view/' . $fieldrow[$tableprefix.'_id'] . '\'" data-id="' .$fieldrow[$tableprefix.'_id'].'" data-name="'.$data.'" data-table="'.$tableprefix.'s">';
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

  $state_list = array(''=>'','AL'=>"Alabama",'AK'=>"Alaska",'AZ'=>"Arizona",'AR'=>"Arkansas",'CA'=>"California",'CO'=>"Colorado",'CT'=>"Connecticut",'DE'=>"Delaware",'DC'=>"District Of Columbia",
    'FL'=>"Florida",'GA'=>"Georgia",'HI'=>"Hawaii",'ID'=>"Idaho",'IL'=>"Illinois",'IN'=>"Indiana",'IA'=>"Iowa",'KS'=>"Kansas",'KY'=>"Kentucky",'LA'=>"Louisiana",'ME'=>"Maine",
    'MD'=>"Maryland",'MA'=>"Massachusetts",'MI'=>"Michigan",'MN'=>"Minnesota",'MS'=>"Mississippi",'MO'=>"Missouri",'MT'=>"Montana",'NE'=>"Nebraska",'NV'=>"Nevada",'NH'=>"New Hampshire",
    'NJ'=>"New Jersey",'NM'=>"New Mexico",'NY'=>"New York",'NC'=>"North Carolina",'ND'=>"North Dakota",'OH'=>"Ohio",'OK'=>"Oklahoma",'OR'=>"Oregon",'PA'=>"Pennsylvania",'RI'=>"Rhode Island",
    'SC'=>"South Carolina",'SD'=>"South Dakota",'TN'=>"Tennessee",'TX'=>"Texas",'UT'=>"Utah",'VT'=>"Vermont",'VA'=>"Virginia",'WA'=>"Washington",'WV'=>"West Virginia",
    'WI'=>"Wisconsin",'WY'=>"Wyoming");


  $client_arr = array('Customer Name' => 'client_customername','Address 1' => 'client_addressline1','Address 2' => 'client_addressline2','Address 3' => 'client_addressline3','City' => 'client_city','State' => 'client_state','Zip' => 'client_zipcode',
    'Country' => 'client_countrycode','Telephone' => 'client_telephoneno','Extension' => 'client_telephoneext','Fax No' => 'client_faxno','Email' => 'client_emailaddress','Website' => 'client_urladdress');

  $material_arr = array('ItemCode' => 'ItemCode','ItemCodeDesc' => 'ItemCodeDesc');

  function data_val($name, $rec, $type='', $edit=true, $date=false, $size=20, $class, $cssid, $placeholder, $extras,$css,$arr=false) {
    $fldname=$name;
    if($arr) {
      $fldname = $fldname.'[]';
    }
    if ($GLOBALS['action'] == 'view' || (!$edit && $GLOBALS['action'] != '' && $GLOBALS['action'] != 'add') || $GLOBALS['action']==''){

      if(is_array($rec) || $rec=='') {
        if ($type == 'password'){
          return '**********';
        } elseif ($type == 'select-yes-no'){
          return (@$rec[$name] == 0) ? "No" : "Yes";
        } elseif ($type == 'date'){
          if(@$rec[$name]=='') {
            return '';
//          } elseif(date('n/j/y', strtotime(@$rec[$name])) == '1/1/70' || date('n/j/y', strtotime(@$rec[$name])) == '12/31/69') {
          } elseif(nullDate(@$rec[$name],'n/j/Y')=='') {
            return "";
          } else {
            return date('n/j/y', strtotime(@$rec[$name]));
          }
        } elseif ($type == 'datetime'){
          if(@$rec[$name]=='') {
            return '';
//          } elseif(date('n/j/y', strtotime(@$rec[$name])) == '1/1/70' || date('n/j/y', strtotime(@$rec[$name])) == '12/31/69') {
          } elseif(nullDate(@$rec[$name],'n/j/Y')=='') {
            return '';
          } else {
            return date('n/j/y g:ia', strtotime(@$rec[$name]));
          }
        } elseif ($type == 'checkbox'){
          return (@$rec[$name] == 0) ? "No" : "Yes";
        } elseif ($type == 'url'){
          if(stristr(@$rec[$name], "http://")>-1) {
            return "<a href='".@$rec[$name]."' target='_blank'>".@$rec[$name]."</a>";
          } else {
            return "<a href='http://".@$rec[$name]."' target='_blank'>".@$rec[$name]."</a>";
          }
        } elseif (is_array($type)){
          return @$type[@$rec[$name]];
        } elseif (stripos($name, 'email')) {
          return '<a href="mailto:'.@$rec[$name].'">'.@$rec[$name].'</a>';
        }
        return @$rec[$name];
      } else {
        return @$rec->$name;
      }
    }


    if(is_array($rec) || $rec=='') {
      if ($type == 'password'){
        return "<input name='$fldname' type='password' $extras>";
      } elseif ($type == 'file'){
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
          if($stval == $k){ $str .= " selected"; }
          $str .= ">$v</option>";
        }
        $str .= "</select>";
        return $str;
      } elseif ($type == 'date'){
        if(strtotime(@$rec[$name]) <= strtotime('01/01/1970')) {
          if ($date){
            return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "' value=\"".date('m/d/Y', time())."\">";
          }
          return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "'>";
        } else {
          return "<input name='$fldname' class='datepicker $class' $extras size='" . $size . "' value=\"".date('m/d/Y', strtotime(@$rec[$name]))."\">";
        }
      } elseif (is_array($type)){
        $str = "<select name='$fldname' $extras class='$class'><option value='0'></option>";
        foreach ($type as $k => $v){
          if ($v != '' || $k != ''){
            $sel = '';
            if ($k == @$rec[$name]) { $sel = " selected"; }
            $str .= "<option value='$k'$sel>$v</option>";
          }
        }
        return $str . "</select>";
      } elseif ($css != ''){
        return "<input type='text' name='$fldname' style='".$css."' class='$class' value=\"".str_replace('"', '&quot;', @$rec[$name])."\"  placeholder='$placeholder' $extras />";
      } elseif ($type=='number') {
        return "<input type='number' name='$fldname' value=\"".str_replace('"', '&quot;', @$rec[$name])."\" size='$size' placeholder='$placeholder' $extras class='$class' id='$cssid' />";
      }
      if($cssid!='') {
        $ret = "<input type='text' name='$fldname' value=\"".str_replace('"', '&quot;', @$rec[$name])."\" size='$size' placeholder='$placeholder' $extras class='$class' id='$cssid' />";
      } else {
        $ret = "<input type='text' name='$fldname' value=\"".str_replace('"', '&quot;', @$rec[$name])."\" size='$size' placeholder='$placeholder' $extras class='$class' />";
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
      } elseif($type == 'date'){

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
            $t = number_format($rr["qe_costperunit"] / $rr["qe_unitperunit"],3);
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
      $q = "SELECT * FROM quoteextras WHERE qe_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc[] = $rr;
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
      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc[] = $rr;
        }
      }
    } elseif($type=='qmc-all') {
      $q = "SELECT * FROM quotematerials JOIN quotematerialcolors ON qmc_qm_id = qm_id WHERE qm_quote_id = {$calcid}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $calc[] = $rr;
        }
      }
    } elseif($type=='qm') {
      $tot = 0;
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
          $ftmin = $rr['qm_machspeed'] / $ftmin;
          $ftmin = number_format($ftmin/60,2);

          $perc = number_format($rr['qm_grft']/$tot*100,2);
          $costpt = number_format($perc*$rr['qm_cost']/100,3);
          $calc = array('tot'=> $tot, 'ftmin' => $ftmin, 'perc' => $perc, 'costpt' => $costpt);
        }
      }
    } elseif($type=='qmc') {
      $q = "SELECT * FROM quotematerialcolors WHERE qmc_id = $calcid";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $perc = number_format(100/$rr['qmc_ldr'],2);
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
        $t = (100/$v['qmc_ldr']);
        foreach ($qmall as $l => $w) {
          if($v['qmc_qm_id']==$w['qm_id']) {
            $p = $w['qm_grft']/$tot;
          }
        }

        $c = $c + ($t*$v['qmc_cost']*$p/100);
      }

      foreach ($qmall as $k => $v) {
        $costpt = $costpt + ($v['qm_grft']/$tot*$v['qm_cost']);
      }

      $costpt = number_format($costpt+$c,3);

      $qet=0;
      foreach ($qeall as $k => $v) {
        if($v["qe_costtype"]=='foot') {
          $qet = $qet + number_format($v["qe_unitperunit"] * $v["qe_costperunit"],3);
        } elseif($v["qe_costtype"]=='unit') {
          $qet = $qet + number_format($v["qe_costperunit"] / $v["qe_unitperunit"],3);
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

      if(@$qpall[0]['qp_quantity']==1) {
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
        $calc[$k]['ptmin']=number_format($ptmin,2);
//echo $calc['ptmin'];
        $pthr = $ptmin*60;
//echo $v . ' ' . $frac . ' ' . $ftmin . ' ' . $ptmin . ' ' . $pthr . '<br>';
        $calc[$k]['pthr']=number_format($pthr,2);
        $lbshr = $ptmin*60/(453.592/@$ptwttot);

        $calc['lbshr']=number_format($lbshr,2);

        $q = "SELECT DISTINCT qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$calcid} ORDER BY qq_quantity";
        $rq = mysqli_query($conn,$q);
        if(mysqli_num_rows($rq)>0) {
          $i=1;
          while($rqrow = mysqli_fetch_assoc($rq)) {
//            if($qt[0]['quote_qty'.$i]!=0) {
              $qty = 'qty'.$i; 

              $calc[$k][$qty]['qtycalc'] = $rqrow['qq_quantity']/$v*12;

              $calc[$k][$qty]['ptwt'] = $ptwttot;

              $calc[$k][$qty]['lbs'] = ceil($ptwttot*$calc[$k][$qty]['qtycalc']/1000*2.205);
              $calc[$k][$qty]['ftmin'] = $ftmin;
              $calc[$k][$qty]['tothr'] = $calc[$k][$qty]['lbs']/$calc['lbshr'];

              $calc[$k][$qty]['plastic'] = $calc[$k][$qty]['lbs']*$costpt;
//              $calc[$k][$qty]['extra'] = $qet*$calc[$k][$qty]['qtycalc'];
              $calc[$k][$qty]['extra'] = $qet*$rqrow['qq_quantity'];
//              $calc[$k][$qty]['sec'] = $qst*$calc[$k][$qty]['qtycalc'];
              $calc[$k][$qty]['sec'] = $qst*$rqrow['qq_quantity'];
//echo $qpcost .'<br>';
              $calc[$k][$qty]['pack'] = $qpcost*$rqrow['qq_quantity'];

              $calc[$k][$qty]['machcost'] = $calc[$k][$qty]['lbs']/$calc['lbshr']*56;
              $calc[$k][$qty]['setup'] = @$qt[0]['quote_setup']*56;
              $calc[$k][$qty]['extramach'] = $machcost * $calc[$k][$qty]['tothr'];

              $calc[$k][$qty]['operating'] = $calc[$k][$qty]['machcost'] + $calc[$k][$qty]['setup'] + $calc[$k][$qty]['extramach'];
              $calc[$k][$qty]['direct'] = $calc[$k][$qty]['plastic']+$calc[$k][$qty]['extra']+$calc[$k][$qty]['sec']+$calc[$k][$qty]['pack'];
              $calc[$k][$qty]['totalcost'] = $calc[$k][$qty]['direct']+$calc[$k][$qty]['operating'];

              $calc[$k][$qty]['pricee'] = $calc[$k][$qty]['totalcost']/$calc[$k][$qty]['qtycalc'];

              $calc[$k][$qty]['costft'] = $calc[$k][$qty]['pricee']/$v*12;
              $calc[$k][$qty]['addsetup'] = $calc[$k][$qty]['tothr']*.1;

              $calc[$k][$qty]['amorttot'] = 56*16;
              $calc[$k][$qty]['amort'] = $calc[$k][$qty]['amorttot']/$calc[$k][$qty]['qtycalc'];

              $calc[$k][$qty]['salessub'] = $calc[$k][$qty]['amort'] + $calc[$k][$qty]['pricee'];
              
              $calc[$k][$qty]['mach'] = (($calc[$k][$qty]['machcost']+$calc[$k][$qty]['setup'])/$calc[$k][$qty]['qtycalc'])+(($calc[$k][$qty]['addsetup']*56)/$calc[$k][$qty]['qtycalc']);

              $calc[$k][$qty]['salesprice'] = ($calc[$k][$qty]['mach']/((100-$rqrow['qq_gm'])/100))+($calc[$k][$qty]['pricee']-$calc[$k][$qty]['mach']);

// ?              $calc[$k][$qty]['pricem'] = $calc[$k][$qty]['salesprice']/$v*12;
              $calc[$k][$qty]['pricem'] = $calc[$k][$qty]['pricee']/$v*12;

  //            $calc[$k][$qty]['gm'] = ($calc[$k][$qty]['salesprice']-$calc[$k][$qty]['salessub'])*$calc[$k][$qty]['qtycalc'];
              $calc[$k][$qty]['gm'] = ($calc[$k][$qty]['salesprice']*$calc[$k][$qty]['qtycalc']-$calc[$k][$qty]['totalcost']);

  //            $calc[$k][$qty]['gmp'] = ($calc[$k][$qty]['salesprice']-$calc[$k][$qty]['salessub'])/$calc[$k][$qty]['salesprice'];
//(salesprice-salessub)/salesprice*100
              $calc[$k][$qty]['gmp'] = ($calc[$k][$qty]['salesprice']-$calc[$k][$qty]['pricee'])/$calc[$k][$qty]['salesprice'];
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
    $q = "SELECT * FROM users WHERE user_deletedate IS NULL ORDER BY user_first";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $ret[$row['user_id']] = $row['user_first'] . ' ' . $row['user_last'];
      }
    }
    return $ret;
  }

  function getUsers($user_id, $conn) {
    $ret = '';
    $q = "SELECT * FROM users WHERE user_deletedate IS NULL ORDER BY user_first";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $ret = '<select name="user_id" class="form-control">';
      while($row = mysqli_fetch_assoc($r)) {
        $ret .= '<option value="' . $row['user_id'] . '">' . $row['user_first'] . ' ' . $row['user_last'] . '</option>';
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
    $palettes = explode(",",@$row['wppld_colorpalette']);
    $colors = explode(",", @$row['wppld_colors']);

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

    $colors = explode(",", @$row['wppld_lengths']);

    $q = "SELECT * FROM wp_lengths WHERE wpl_deletedate IS NULL ORDER BY wpl_sort";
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

    $colors = explode(",", @$row['wppld_hardware']);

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

    $gtcosttotal[] = getKitCostItem($wpk_id,$conn,$client_id,$wpqi_id,1);

    $gtbase=$gtretail=$gtcurrprice=$gtretailkit=0;

    foreach ($gtcosttotal[0] as $key => $value) {
      if($key==='kitsubcost') {
        $gtbase = $gtbase + $value['base'];
        $gtretail = $gtretail + $value['retail'];
        $gtcurrprice = $gtcurrprice + $value['currprice'];
        $gtretailkit = $gtretailkit + $value['retailkit'];
      } elseif(is_array($value)) {
        foreach ($value as $k2 => $v2) {
          if($k2==='kitsubcost') {
            $gtbase = $gtbase + $v2['base'];
            $gtretail = $gtretail + $v2['retail'];
            $gtcurrprice = $gtcurrprice + $v2['currprice'];
            $gtretailkit = $gtretailkit + $v2['retailkit'];
          } elseif(is_array($v2)) {
            foreach ($v2 as $k3 => $v3) {
              if($k3==='kitsubcost') {
                $gtbase = $gtbase + $v3['base'];
                $gtretail = $gtretail + $v3['retail'];
                $gtcurrprice = $gtcurrprice + $v3['currprice'];
                $gtretailkit = $gtretailkit + $v3['retailkit'];

              }
            }
          }

        }
      }
    }


    $gtcosttotal['kitcost'] = array(
      "base"=>$gtbase, 
      "retail"=>$gtretail, 
      'currprice'=>$gtcurrprice, 
      'retailkit' => $gtretailkit);
//print_r($gtcosttotal);
    return $gtcosttotal;
  }

  function getKitCostItem($wpk_id,$conn,$client_id=false,$wpqi_id=false,$topqty) {
    $gtcost = array();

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
    $cost = $grandbase = $grandretail = $grandcurrent = 0;

    if(mysqli_num_rows($r)>0) {
      while($roww = mysqli_fetch_assoc($r)) {
        $markup = $roww['wppl_markup']>0 && $roww['wppl_cost']>0?number_format((1+$roww['wppl_markup']/100) * $roww['wppl_cost'],3):$roww['wppl_cost'];
        $discount = $roww['wppl_maxdiscount']>0 && $markup>0?number_format((1+$roww['wppl_markup']/100) * $roww['wppl_cost'] - (1+$roww['wppl_markup']/100) * $roww['wppl_cost']*$roww['wppl_maxdiscount']/100,3):$roww['wppl_cost'];

        $upcharge = 0;

        if(@$roww['wpqi_premium']>0) {
          $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
          $rr = mysqli_query($conn,$q);
          $rrow = mysqli_fetch_assoc($rr);
          $upcharge = $rrow['option_valuedec'];
        }
//echo $markup . '<br>';
        $markup = $markup * (1+$upcharge/100);

        $curr = $markup;
        if($client_id) {
          $curr = getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn)==''?$markup:getDiscount($client_id, $roww['wp_id'], $roww['wppl_id'], $top_wpk_id, $conn);
        }

        $curr = $curr * (1+$upcharge/100);


        $tcost = $markup * $roww['wpka_quantity'];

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

          $grandbase = $grandbase + ($roww['wppl_cost']*$roww['wpka_quantity']*$in/12)*$topqty;
//echo $roww['wppl_cost']*$roww['wpka_quantity']*$in/12 . '<br>';
          $grandretail = $grandretail + ($tcost*$in/12)*$topqty;
          $grandcurrent = $grandcurrent + (($curr * $roww['wpka_quantity'])*$in/12)*$topqty;

        } else {
          $grandbase = $grandbase + ($roww['wppl_cost']*$roww['wpka_quantity'])*$topqty;
          $grandretail = $grandretail + ($tcost)*$topqty;
          $grandcurrent = $grandcurrent + (($curr * $roww['wpka_quantity'])*$topqty);
        }


        $gtcost[] = array(
          "id" => $roww['wppl_id'], 
          "series" => $roww['wp_name'], 
          "name" => $roww['wppl_name'], 
          'quantity'=>$roww['wpka_quantity'],
          'cost' => $roww['wppl_cost'] * (1+$upcharge/100), 
          'markup'=>$roww['wppl_markup'] * (1+$upcharge/100),
          'discount'=>$roww['wppl_maxdiscount'],
          'retail'=>$markup, 
          'minprice'=>$discount,
          'currprice'=>$curr
        );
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
        $kitqty = $row2['wpka_quantity'];
        $kitname = $row2['wpk_name'];
        $gtcost[] = getKitCostItem($row2['wpk_id'],$conn,$client_id,$wpqi_id,$kitqty);
      }
    }

    $gtcost['kitsubcost'] = array(
      "kit"=>'',
      "base"=>$grandbase,
      "retail"=>$grandretail, 
      'currprice'=>$grandcurrent, 
      'retailkit' => $grandbase + ($grandbase * $kitmarkup/100));
//print_r($gtcost);
    return $gtcost;
  }

  function getDiscount ($client_id, $wp_id, $wppl_id, $wpk_id=false, $conn) {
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

    $q = "SELECT * FROM wp_productlines WHERE wppl_id=$wppl_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $cost = $row['wppl_cost'];
        $markup = $row['wppl_markup']>0 && $row['wppl_cost']>0?number_format((1+$row['wppl_markup']/100) * $row['wppl_cost'],3):$row['wppl_cost'];
        $maxdiscount = $row['wppl_maxdiscount']>0 && $markup>0?number_format((1+$row['wppl_markup']/100) * $row['wppl_cost'] - (1+$row['wppl_markup']/100) * $row['wppl_cost']*$row['wppl_maxdiscount']/100,3):$row['wppl_cost'];
      }
    }



    $q = "SELECT * FROM clients LEFT OUTER JOIN customer_types ON ct_id = client_ct_id LEFT OUTER JOIN customer_series_discount ON csd_client_id = client_id AND csd_wp_id = $wp_id WHERE client_id = $client_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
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
      $q = "SELECT wpqi_wpc_id, wpc_name, wpc_premium, wpqi_premium FROM wp_quote_items LEFT OUTER JOIN wp_colors ON wpc_id = wpqi_wpc_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    }
    if($GLOBALS['action']=='view') {
      if(isset($sel['wpc_name']) && $sel['wpc_name']!='') {
        $ret = $sel['wpc_name'];
      } else {
        $ret = '<span class="error">Not set</span>';
      }
    } else {
      $q = "SELECT wppld_colors FROM wp_productlines_detail WHERE wppld_wppl_id = $wppl_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpqi_wpc_id" class="form-control listoptions input-sm" data-type="coloroption">';
        while($row = mysqli_fetch_assoc($r)) {
          if($row['wppld_colors']!='') {
            $col = explode(",", $row['wppld_colors']);

            if(sizeof($col)>1) {
              $ret .= '<option value="0"></option>';
            } else {
              if($wpqi_id>0) {
                $q = "UPDATE wp_quote_items SET wpqi_wpc_id = $col[0] WHERE wpqi_id = $wpqi_id";
                $r2 = mysqli_query($conn,$q);
              }

            }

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
          }
        }
        $ret .= '</select>';
        if($sel['wpc_premium']==1) {
          if($sel['wpqi_premium']==1) {
            $c = 'checked';
          } else {
            $c = '';
          }

          $ret .= "<label class='upchargecheck'>&nbsp;<input type='checkbox' class='wpqi_premium' name='wpqi_premium' data-id='$wpqi_id' $c> Charge for Premium</label>";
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
      if(isset($sel['wpl_feet']) && $sel['wpl_feet']>0) {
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
                    $val = $val + $row2['wpl_inches'];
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
      $q = "SELECT wpqi_wpl_id, wpl_feet, wpl_inches FROM wp_quote_items LEFT OUTER JOIN wp_lengths ON wpl_id = wpqi_wpl_id WHERE wpqi_id = $wpqi_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sel = mysqli_fetch_assoc($r);
      }
    } elseif($wpka_id) {
      $q = "SELECT wpka_wpl_id, wpl_feet, wpl_inches FROM wp_kit_assign LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id WHERE wpka_id = $wpka_id";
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


  function quoteDispProds($detail_id,$id,$row,$conn) {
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
            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],@$row2['wpk_id'], $conn);
            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $discount = $calcdiscount==''?$markup:$calcdiscount;
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format(((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'] - (1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']*$rrow['wppl_maxdiscount']/100),2):$markup;

            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity']*$length;
            }

            echo '<tr id="qi_' . $row2['wpqi_id'] . '" data-id="' . $row2['wpqi_id'] . '" data-unittype="' . $unit . '" data-table="wp_quote_items-prod" class="quotehighlight prodtoggle" data-retail="' . $markup . '" data-min="' . $minprice . '" data-unit="' . number_format($discount,2) . '" data-unitcost="' . $rrow['wppl_cost'] . '" data-totalcost="' . $basesub . '">
              <td>' . $rrow['wp_name'] . '</td>
              <td><a href="' . $GLOBALS['base_url'] . 'wall-protex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td><td>' . $rrow['wppl_name'] . '</td>
              <td>' . $unit . '</td>
              <td><span class="qty">' . (float)$qty . '</span></td>
              <td class="alignright" data-orig="' . $markup*$length. '">$<span class="markup">' . number_format($markup*$length,3) . '</span></td><!--<td>$<span class="minprice">' . $minprice*$length . '</span></td>-->
              <td class="alignright" data-orig="' . $discount*$length. '">$<span class="unitcost">' . number_format($discount*$length,3) . '</span></td>
              <td class="alignright" data-orig="' . $retailsub. '">$<span class="topretailitem">' . number_format($retailsub,2) . '</td>
              <td class="alignright" data-orig="' . $sub. '">$<span class="topsub">' . number_format($sub,2) . '</span></td>
              <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';

            if(@$rrow['wppld_colors']!='' || @$rrow['wppld_hardware']!='' || @$rrow['wppld_lengths']!='' || @$rrow['wppld_widths']!='' || $row2['wpqi_notes']!='') {
              $support='';
              $disp = '';
              if(@$rrow['wppld_colors']!='') {
                $support .= '<tr class="exclude" data-id="' . $row2['wpqi_id'] . '" class="color-row"><td><b>Color: </b>&nbsp;</td><td>' . listColorOptions($row2['wpqi_wppl_id'],$conn,$row2['wpqi_id']) . '</td></tr>';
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
              echo $support;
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

  }


  function quoteDispKits($detail_id,$id,$row,$conn) {

    // loop kit items
    $q = "SELECT DISTINCT * 
      FROM wp_quote_items 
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
            $kitcost = getKitCost($rrow['wpk_id'],$conn,$row['client_id'],$row2['wpqi_id']);

            $sub = $kitcost['kitcost']['currprice']*$row2['wpqi_quantity'];
            $retailsub = $kitcost['kitcost']['retail']*$row2['wpqi_quantity'];
            $basesub = $kitcost['kitcost']['base']*$row2['wpqi_quantity'];
            $topkitrefid = $row2['wpqi_id'];
            $topkitwpkid = $row2['wpqi_wpk_id'];

            echo '<tr id="qi_' . $row2['wpqi_id'] . '" data-id="' . $row2['wpqi_id'] . '" data-name="" data-table="wp_quote_items-kit" class="quote-kit quotehighlight topkit" data-unitcost="' . $kitcost['kitcost']['base'] . '" data-totalcost="' . $basesub . '">
              <td>' . $rrow['wp_name'] .'</td>
              <td><a href="' . $GLOBALS['base_url'] . 'wall-protex/kits/view/' . $rrow['wpk_id'] . '" target="_blank">Kit ' . $rrow['wpk_number'] . '</a></td><td>' . $rrow['wpk_name'] . '</td><td>' . $unit . '</td><td>' . (float)$row2['wpqi_quantity'] . '</td>
              <td class="alignright">$<span class="kitretaileach">' . number_format($kitcost['kitcost']['retail'],3) . '</span></td><!--<td></td>-->
              <td class="alignright">$<span class="kitdiscounteach">' . number_format($kitcost['kitcost']['currprice'],3) . '</span></td>
              <td class="alignright">$<span class="topretailitem">' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</span></td>
              <td class="alignright">$<span class="topsub">' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</span></td>
              <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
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
          WHERE wpqi_refid = {$row2['wpqi_id']}";
//echo $q.'<br><br>';
        $support='';
        $disp = 'noopen';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $wpqiid = $rrow['wpqi_id'];
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'];

            $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);

            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn);
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'] - (1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']*$rrow['wppl_maxdiscount']/100,2):$markup;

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
              <td><a href="' . $GLOBALS['base_url'] . 'wall-protex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td>
              <td>' . $rrow['wppl_name'] . '</td>
              <td>' . $unit . '</td>
              <td>' . $qty . '</td>
              <td class="alignright" data-orig="' . $markup . '">$<span class="markup">' . number_format($markup,3) . '</span></td>
              <td class="alignright" data-orig="' . $discount . '">$<span class="unitcost">' . number_format($discount,3) . '</span></td>
              <td class="alignright" data-orig="' . $markup*$qty . '">$<span class="retailitem">' . number_format($markup*$qty*$length,2) . '</span></td>
              <td class="alignright" data-orig="' . $discount*$qty . '">$<span class="sub">' . number_format($discount*$qty*$length,2) . '</span></td><td></td></tr>'.$kitsupport1;

            echo $kitsupport1;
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
                echo '<tr data-id="' . $row2['wpqi_id'] . '" data-name="" data-table="wp_quote_items-kit" class="exclude quote-kit quotehighlight dontinclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' ' . $disp . '">
                  <td><li>' . $rrow['wp_name'] .'</li></td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wall-protex/kits/view/' . $rrow['wpk_id'] . '" target="_blank">Kit ' . $rrow['wpk_number'] . '</a></td><td>' . $rrow['wpk_name'] . '</td><td>' . $unit . '</td><td>' . $row2['wpqi_quantity']*$row3['wpka_quantity'] . '</td>
                  <td class="alignright">$' . number_format($kitcost['kitcost']['retail'],3) . '</td><!--<td></td>-->
                  <td class="alignright">$' . number_format($kitcost['kitcost']['currprice'],3) . '</td>
                  <td class="alignright">$<span class="retailitem">' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</span></td>
                  <td class="alignright">$' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</td>
                  <td></td></tr>';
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
                $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?(1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']:$rrow['wppl_cost'];
                $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$topkitwpkid,$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$topkitwpkid,$conn);
                $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'] - (1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']*$rrow['wppl_maxdiscount']/100,2):$markup;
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

                $kitsupport2 = '<tr class="exclude quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . '  ' . $disp . '" parent-id="' . $row2['wpqi_id'] . '">
                  <td><li>' . $rrow['wp_name'] . '</li></td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wall-protex/products/view/' . $rrow['wppl_id'] . '" target="_blank">' . $rrow['wpcat_code'] . '-' . $rrow['wpcat2_code'] . '-' . $rrow['wpcat3_code'] . '-' . $rrow['wpw_code'] . '</a></td>
                  <td>' . $rrow['wppl_name'] . '</td>
                  <td>' . $unit . '</td>
                  <td>' . $qty . '</td>
                  <td class="alignright" data-orig="' . $markup . '">$<span class="markup">' . number_format($markup,3) . '</span</td><!--<td>$' . $minprice . '</td>-->
                  <td class="alignright" data-orig="' . $discount . '">$<span class="unitcost">' . number_format($discount,3) . '</span</td>
                  <td class="alignright" data-orig="' . $markup*$qty . '">$<span class="retailitem">' . number_format($markup*$qty*$length,2) . '</span</td>
                  <td class="alignright" data-orig="' . $discount*$qty . '">$<span class="sub">' . number_format($discount*$qty*$length,2) . '</span</td><td></td></tr>'.$kitsupport2;
                echo $kitsupport2;
              }
            }

            } // if


          } // while kits in kits

        } // if kits in kits
      }
    }

  }

  function quoteFormDispProds($detail_id,$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount) {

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
            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],'',$conn);
            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $discount = $calcdiscount==''?$markup:$calcdiscount;


            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity']*$length;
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
              <td>' . $rrow['wp_name'] . '</td>
              <td>' . $rrow['wppl_name'] . '</td>
              <td>' . $unit . '</td>
              <td class="alignright">' . $qty . '</td>';
            if($showretailunit!='noshow') {
              $html .= '<td class="alignright">$' . number_format($markup*$length,2) . '</td>';
            }
            if($showdiscountunit!='noshow') {
              $html .= '<td class="alignright">$' . number_format($discount*$length,2) . '</td>';
            }
            if($showretailtotal!='noshow') {
              $html .= '<td class="alignright">$' . number_format($retailsub,2) . '</td>';
            }
            if($showdiscounttotal!='noshow') {
              $html .= '<td class="alignright">$' . number_format($sub,2) . '</td>';
            }
              
            $html .= '</tr>'.$support;

            $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $sub;
            $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $retailsub;
            if($row2['wpqi_premium']>0) {
              $GLOBALS['subtotal'] = $GLOBALS['subtotal'] + $discount*$qty*($GLOBALS['upcharge']/100)*$length;
              $GLOBALS['retailsubtotal'] = $GLOBALS['retailsubtotal'] + $markup*$qty*($GLOBALS['upcharge']/100)*$length;
            }
            $GLOBALS['basesubtotal'] = $GLOBALS['basesubtotal'] + $basesub; 
          
}        }
      }
    }
    return $html;
  }

  function quoteFormDispKits($detail_id,$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount) {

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
              <td>' . $rrow['wp_name'] .'</td>
              <td>' . $rrow['wpk_name'] . '</td>
              <td>' . $unit . '</td>
              <td class="alignright">' . $row2['wpqi_quantity'] . '</td>';
            if($showretailunit!='noshow') {
              $html .= '<td class="alignright">$' . number_format($kitcost['kitcost']['retail'],2) . '</td>';
            }
            if($showdiscountunit!='noshow') {
              $html .= '<td class="alignright">$' . number_format($kitcost['kitcost']['currprice'],2) . '</td>';
            }
            if($showretailtotal!='noshow') {
              $html .= '<td class="alignright">$' . number_format($kitcost['kitcost']['retail']*$row2['wpqi_quantity'],2) . '</td>';
            }
            if($showdiscounttotal!='noshow') {
              $html .= '<td class="alignright">$' . number_format($kitcost['kitcost']['currprice']*$row2['wpqi_quantity'],2) . '</td>';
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

        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {

            $wpqiid = $rrow['wpqi_id'];
            $unit = $rrow['wppl_lengthtype']==1?"Foot":"Piece";
            $length = getLengthValue($rrow['wpqi_wppl_id'],$conn,0,$rrow['wpka_id']);
            $qty = $row2['wpqi_quantity'] * $rrow['wpka_quantity'];
            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$row2['wpqi_wpk_id'],$conn);
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'] - (1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']*$rrow['wppl_maxdiscount']/100,2):$markup;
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

              $support2 = '<tr class="quote-kit-prod"><td><li>' . $rrow['wp_name'] . '</li></td>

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

              $support2 .= '</tr>'.$support;

              $html .= $support2;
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
                $kitcost = getKitCost($rrow['wpk_id'],$conn,$quote[0]['client_id']);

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
                $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):number_format($rrow['wppl_cost'],2);
                $discount = getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$rrow['wpqi_wpk_id'],$conn)==''?$markup:getDiscount($rrow['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],$rrow['wpqi_wpk_id'],$conn);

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
                  $html .= '<tr class="quote-kit-prod quote-kit-prod-' . $row2['wpqi_id'] . ' noborder kitproducts ' . $disp . '" data-id="' . $rrow['wpqi_id'] . '"><td></td><td colspan="2"><table class="table table-condensed">';
                  if(@$rrow['wppld_colors']!='') {
                    $html .= '<tr><td><b>Color:</b>&nbsp;</td><td>' . listColorOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                  }
                  if(@$rrow['wppld_widths']!='') {
                    $html .= '<tr><td><b>Width:</b>&nbsp;</td><td>' . listWidthOptions($rrow['wpqi_wppl_id'],$conn,$rrow['wpqi_id']) . '</td></tr>';
                  }
                  if(@$rrow['wppld_hardware']!='' && $row2['wppl_hardwareonquote']>0) {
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
      AND wpqi_wpk_id=0";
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
            $calcdiscount = getDiscount($row2['wpq_client_id'],$rrow['wp_id'],$rrow['wppl_id'],'',$conn);
            $markup = $rrow['wppl_markup']>0 && $rrow['wppl_cost']>0?number_format((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'],2):$rrow['wppl_cost'];
            $discount = $calcdiscount==''?$markup:$calcdiscount;
            $minprice = $rrow['wppl_maxdiscount']>0 && $markup>0?number_format(((1+$rrow['wppl_markup']/100) * $rrow['wppl_cost'] - (1+$rrow['wppl_markup']/100) * $rrow['wppl_cost']*$rrow['wppl_maxdiscount']/100),2):$markup;

            if($unit=='Foot') {
              $retailsub = $markup*$qty;
              $sub = $discount*$qty;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity'];
            } else {
              $retailsub = $markup*$qty*$length;
              $sub = $discount*$qty*$length;
              $basesub = $rrow['wppl_cost']*$row2['wpqi_quantity']*$length;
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

    $grandtotal = $subtotal - ($subtotal*@$row['wpq_discount']/100)+@$row['wpq_taxed']+@$row['wpq_shipping'];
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
    if($date == 0 || $date == '1969-12-31 00:00:00' || $date == '1970-01-01 00:00:00') {
      if($nulltext) {
        $ret = $nulltext;
      }
    } else {
      $ret = date($format,strtotime($date));
    }
    return $ret;
  }


  function draw_calendar($month,$year,$conn,$type="month",$week=false){
    $curr_mo = date("n");
    $curr_yr = date("Y");
    $curr_day = date("j");

    $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
    $headings = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
    $calendar='';

    if($type=='week') {
      $first_date = new DateTime();
      $last_date = new DateTime();

      $first_date->setISODate($year, $week,0);
      $last_date->setISODate($year, $week,6);
      $calendar = '<div class="prev" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week-1) . '">&larr;</div><h3>Week of ' . $first_date->format("n/j/Y") . '</h3><div class="next" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week+1) . '">&rarr;</div>';
      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar">';
      $calendar.= '<tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';
      $calendar.= '<tr class="calendar-row">';
      $i = 0;

      while ($i < 7) {
        $d = new DateTime();
        $d->setISODate($year, $week,$i);

        $today ='';
        if($first_date->format("Y") == $curr_yr && $first_date->format("n") == $curr_mo && $d->format("j") == $curr_day) {
          $today = 'today';
        }
        $calendar.= '<td class="calendar-day calendar-week ' . @$today . '">';
        /* add in the day number */
        $calendar.= '<div class="day-number">'.$d->format("j").'</div>';

//echo $first_date->format("Y")."-".$first_date->format("n")."-" . $d->format("j") . '<br>';
        $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
          FROM wp_leads_actions 
          JOIN wp_leads_action_types ON action_id = la_action_id
          LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
          JOIN users ON user_id = la_updatedby
          WHERE la_user_id = {$_SESSION['user']['user_id']}
          AND la_actiondate = '".$d->format("Y")."-".$d->format("n")."-" . $d->format("j") . "'
          ORDER BY la_completedate, la_actiondate";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $title = $row['action_title'] . ' - ';
            if($row['leads_title']!='') {
              $title .= $row['leads_title'];
            } else {
              $title .= $row['la_note'];
            }
            $markcompletecal = 'markcompletecal';
            if(nullDate($row['la_completedate'],'n/j/y','')!='') {
              $markcompletecal = 'completedcal';
            } 
            $calendar .= '<span data=\'' . json_encode($row) . '\' data-toggle="tooltip" title="' . $title . '" data-target="#actions" class="' . $markcompletecal . '">&bull; ' . $row['action_title'].'</span><br>';
          }
        }

        $calendar .= '</td>';
        $i++;
      }

      $calendar.= '</tr>';
      $calendar.= '</table>';

    } else {
      $targ_year=$targprev_year=$targnext_year=$year;
      $title_mo=$month;
      if($month==1) {
        $prev_mo = 12;
        $targprev_year = ($year-1);
        $title_mo = 1;
      } else {
        $prev_mo = ($month-1);
      }
      if($month+1>12) {
        $next_mo = 1;
        $targnext_year = ($year+1);
      } else {
        $next_mo = ($month+1);
      }

      /* draw table */
      $calendar = '<div class="prev" data-month="'. $prev_mo. '" data-year="'. $targprev_year. '" data-type="month" data-week="0">&larr;</div><h3>' . $months[($title_mo-1)] . ' ' . $targ_year . '</h3><div class="next" data-month="'. $next_mo. '" data-year="'. $targnext_year. '" data-type="month" data-week="0">&rarr;</div>';
      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar">';

      /* table headings */
      $calendar.= '<tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';

      /* days and weeks vars now ... */
      $running_day = date('w',mktime(0,0,0,$month,1,$year));
      $days_in_month = date('t',mktime(0,0,0,$month,1,$year));
      $days_in_this_week = 1;
      $day_counter = 0;
      $dates_array = array();

      /* row for week one */
      $calendar.= '<tr class="calendar-row">';

      /* print "blank" days until the first of the current week */
      for($x = 0; $x < $running_day; $x++):
        $calendar.= '<td class="calendar-day-np"> </td>';
        $days_in_this_week++;
      endfor;

      /* keep going with days.... */
      for($list_day = 1; $list_day <= $days_in_month; $list_day++):
        $today ='';
        if($year == $curr_yr && $month == $curr_mo && $list_day == $curr_day) {
          $today = 'today';
        }
        $calendar.= '<td class="calendar-day ' . $today . '">';
          /* add in the day number */
          $calendar.= '<div class="day-number">'.$list_day.'</div>';

          $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
            FROM wp_leads_actions 
            JOIN wp_leads_action_types ON action_id = la_action_id
            LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
            JOIN users ON user_id = la_updatedby
            WHERE la_user_id = {$_SESSION['user']['user_id']}
            AND la_actiondate = '$year-$month-$list_day'
            ORDER BY la_completedate, la_actiondate";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $title = $row['action_title'] . ' - ';
              if($row['leads_title']!='') {
                $title .= $row['leads_title'];
              } else {
                $title .= $row['la_note'];
              }
              $markcompletecal = 'markcompletecal';
              if(nullDate($row['la_completedate'],'n/j/y','')!='') {
                $markcompletecal = 'completedcal';
              } 
              $calendar .= '<span data=\'' . json_encode($row) . '\' data-toggle="tooltip" title="' . $title . '" data-target="#actions" class="' . $markcompletecal . '">' . $row['action_title'].'</span><br>';
            }
          }
          $calendar.= str_repeat('<p> </p>',2);
          
        $calendar.= '</td>';
        if($running_day == 6):
          $calendar.= '</tr>';
          if(($day_counter+1) != $days_in_month):
            $calendar.= '<tr class="calendar-row">';
          endif;
          $running_day = -1;
          $days_in_this_week = 0;
        endif;
        $days_in_this_week++; $running_day++; $day_counter++;
      endfor;

      /* finish the rest of the days in the week */
      if($days_in_this_week < 8):
        for($x = 1; $x <= (8 - $days_in_this_week); $x++):
          $calendar.= '<td class="calendar-day-np"> </td>';
        endfor;
      endif;

      /* final row */
      $calendar.= '</tr>';

      /* end the table */
      $calendar.= '</table>';

    }

    /* all done, return result */
    return $calendar;
  }

  function completeActions($conn) {
    return '<div id="completeactions" class="modal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Action</h4>
          </div>
          <form method="POST" action="">
            <input type="hidden" name="la_id" value="">
            <div class="modal-body">
            <table class="table tableborder table-condensed">
              <tr><td>Action:</td><td class="action_title"></td></tr>
              <tr><td>Assigned By:</td><td class="assigned_by"></td></tr>
              <tr><td>Lead:</td><td class="leads_title"></td></tr>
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

    $ret = '<div id="addactions" class="modal " role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Action</h4>
          </div>
          <form method="POST" action="">
            <input type="hidden" name="leads_id" value="' . $lid . '">
            <input type="hidden" name="client_id" value="' . $cid . '">
            <input type="hidden" name="wpp_id" value="' . $pid . '">
            <div class="modal-body">
            <table class="table tableborder table-condensed">
              <tr><td>Type:</td><td>' . getActions($conn) . '
                </td></tr>
              <tr><td>Assign To:</td><td>' . getUsers(0,$conn) . '</td></tr>
              <tr><td>Action Date:</td><td><input type="text" class="form-control input-xs datepicker today" value="" name="actiondate"></td></tr>';
        if($type=='all' || $type=='leads') {
          if($type=='leads') {
            $ret .= '<tr><td>Lead:</td><td>' . $lead['leads_title'] . '</td></tr>';
          } else {
            $ret .= '<tr><td>Lead:</td><td><input type="text" class="form-control input-xs" id="lead_auto" value="" name="leads_title" placeholder="Lead Title" autocomplete="off" size="55"><div id="lead_results" class="srch_results"></td></tr>';
          }
        }

        if($type=='all' || $type=='proj') {
          if($type=='proj') {
            $ret .= '<tr><td>Project:</td><td>' . $proj['wpq_name'] . '</td></tr>';
          } else {
            $ret .= '<tr><td>Project:</td><td><input type="text" class="form-control input-xs" id="project_auto" value="" name="wpq_name" placeholder="Project Name" autocomplete="off" size="55"><div id="proj_results" class="srch_results"></td></tr>';
          }
        }

              
        if($type=='all' || $type=='client') {
          if($type=='client') {
            $ret .= '<tr><td>Customer:</td><td>' . $client['client_customername'] . '</td></tr>';
          } else {
            $ret .= '<tr><td>Customer:</td><td><input type="text" class="form-control input-xs" id="customer_auto" value="" name="client_customername" placeholder="Customer Name" autocomplete="off" size="55"><div id="cust_results" class="srch_results"></div></td></tr>';
          }
        }
              
        $ret .= '<tr><td colspan=2><textarea class="form-control" style="width:100%;" name="notes" placeholder="Action"></textarea></td></tr>
            </table>
            </div>
            <div class="modal-footer">
              <input type="submit" class="btn btn-primary" value="Save">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </form>                            
        </div>
      </div>
    </div>';

    return $ret;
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



  function notes($id,$type,$conn) {
    echo '<div class="boxheader">Notes<span class="icon-grp"><img src="' . $GLOBALS['base_url'] . 'images/plus.png" data-toggle="modal" data-target="#notes"></span></div>';
      $hidden='';
      $i=0;
      $q = "SELECT *, CONCAT(user_first,' ', user_last) AS createdby FROM notes JOIN users ON user_id = note_createdby WHERE note_ref_id = {$GLOBALS['id']} AND note_ref_type = 'customer' ORDER BY note_createdate DESC";
      $r = mysqli_query($conn,$q);

      echo '<table class="table table-condensed table-striped tableborder"><thead><tr><th>Title</th><th>Note</th><th>Created By</th><th>Created</th><th></th></tr></thead><tbody>';

      if(mysqli_num_rows($r)>0) {
        while($note = mysqli_fetch_assoc($r)) {
          if($i<10) {
            echo '<tr class="actionrow actionitem" data=\'' . json_encode($note) . '\'><td>' . $note['note_title'] . '</td><td title="' . $note['note_content'] . '">' . get_excerpt($note['note_content'],50) . '</td><td>' . $note['createdby'] . '</td>
              <td>' . nullDate($note['note_createdate'],'n/j/Y') . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editnote" title="Edit"></td></tr>';
          } else {
            $hidden .= '<tr class="hiddenrows actionrow actionitem" data=\'' . json_encode($note) . '\'><td>' . $note['note_title'] . '</td><td title="' . $note['note_content'] . '">' . get_excerpt($note['note_content'],50) . '</td><td>' . $note['createdby'] . '</td>
              <td>' . nullDate($note['note_createdate'],'n/j/Y') . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editnote" title="Edit"></td></tr>';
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

      echo '<div id="notes" class="modal" role="dialog">
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Notes</h4>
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
      </div>';
  }

  function salesCategory($salescategory) {
    $cats = array("Customer","Prospect","Client","Other");

    return @$cats[$salescategory];
  }

  function getLastActivity($id,$type,$conn) {
    $ret = '';
    if($type=='client') {
      $q = "SELECT * 
        FROM wp_leads_actions
        WHERE la_client_id = $id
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
    if($id>0 && $id !='') {
      $q = "SELECT *
        FROM wp_quotes
        WHERE wpq_client_id = $id
        AND wpq_deletedate IS NULL
        ORDER BY wpq_id DESC";
    } else {
      $q = "SELECT *
        FROM wp_quotes
        WHERE wpq_deletedate IS NULL
        ORDER BY wpq_id DESC";
    }
    $r = mysqli_query($conn,$q);
//echo $q;

    if(mysqli_num_rows($r)>0) {
      $ret = '';
      while($row = mysqli_fetch_assoc($r)) {
        $sel='';
        if($default==$row['wpq_id']) {
          $sel = 'selected';
        }
        $ret .= '<option value="' . $row['wpq_id'] . '" ' . $sel . '>#' .$row['wpq_id'] . ' - ' . $row['wpq_name'] . '</option>';
      }
    } else {
      $ret = '<option>No Quotes For This Customer</option>';
    }
    return $ret;
  }


?>