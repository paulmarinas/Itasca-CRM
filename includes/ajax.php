<?php

  date_default_timezone_set('America/Chicago');
  if(isset($_REQUEST['action']) && $_REQUEST['action'] =='line-status') {  // allow unlogged in users to still update stats without redirecting to login page

    require "email.php";
    require "box_connection.php";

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

    function convertXYtoRGB($x,$y,$bri) {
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

      if (strlen($r) < 2)     $r = "0" + $r;
      if (strlen($g) < 2)     $g = "0" + $g;
      if (strlen($b) < 2)     $b = "0" + $b;

      return "#".$r.$g.$b;
    }

    function notifyOperator($line, $color, $conn) {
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
          $q = "UPDATE operator_notify SET opn_last_notify = NOW() WHERE opn_op_id = {$v['op_id']} AND opn_line_id = {$v['line_id']}";
          $rrr = mysqli_query($conn,$q);

          sendEmail(array($to,''), array('alerts@itascaplastics.com', 'Itasca Plastics'), $subject = false, $message);
        }
      }
      //exit;
    }



  } else {
    include("functions.php");
  }
  include("mysql_connect.php");
  
  ini_set('memory_limit', '-1');
  ini_set('max_execution_time', '1800');
  set_time_limit(1800);

  if(isset($_REQUEST['id']) && isset($_REQUEST['action'])) {
    if($_REQUEST['action']=='delete') {
      if($_GET['target']=='users') {
        $q = "UPDATE users SET user_deletedate = NOW() WHERE user_id = ".$_REQUEST['id'];
        $msg = 'User successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='dies') {
        $q = "UPDATE dies SET die_deletedate = NOW() WHERE die_id = ".$_REQUEST['id'];
        $msg = 'Die successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='procedure') {
        $q = "UPDATE procedures SET proc_deletedate = NOW(), proc_deletedby = {$_SESSION['user']['user_id']} WHERE proc_id = ".$_REQUEST['id'];
        $msg = 'Procedure successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='customers') {
        $q = "UPDATE clients SET client_deletedate = NOW() WHERE client_id = ".$_REQUEST['id'];
        $msg = 'Customer successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='clientcontacts') {
        $q = "UPDATE clientcontacts SET cc_deletedate = NOW() WHERE cc_id = ".$_REQUEST['id'];
        $msg = 'Contact successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='documents') {
        $q = "UPDATE documents SET doc_deletedate = NOW() WHERE doc_id = ".$_REQUEST['id'];
        $msg = 'Document successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='doc_center') {
        $q = "UPDATE doc_center SET dc_deletedate = NOW() WHERE dc_id = ".$_REQUEST['id'];
        $msg = 'Document successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='custcolor') {
        $q = "UPDATE customer_colors SET custcol_deletedate = NOW() WHERE custcol_id = ".$_REQUEST['id'];
        $msg = 'Color successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_color_observations') {
        $q = "UPDATE qc_color_observations SET qc_c_obs_deletedate = NOW() WHERE qc_c_obs_id = ".$_REQUEST['id'];
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_dimensions_observations') {
        $thisid = explode("_", $_REQUEST['id']);
        $q = "UPDATE qc_dimensions_observations SET qc_dim_obs_deletedate = NOW() WHERE qc_dim_obs_order_id = ".$thisid[0]." AND qc_dim_obs_stampdate = '".$thisid[1]."'";
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_profile_observations') {
        $q = "UPDATE qc_profile_observations SET qc_p_obs_deletedate = NOW() WHERE qc_p_obs_id = ".$_REQUEST['id'];
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_fitfunction_observations') {
        $q = "UPDATE qc_fitfunction_observations SET qc_ff_obs_deletedate = NOW() WHERE qc_ff_obs_id = ".$_REQUEST['id'];
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_bow_observations') {
        $q = "UPDATE qc_bow_observations SET qc_b_obs_deletedate = NOW() WHERE qc_b_obs_id = ".$_REQUEST['id'];
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_length_observations') {
        $q = "UPDATE qc_length_observations SET qc_l_obs_deletedate = NOW() WHERE qc_l_obs_id = ".$_REQUEST['id'];
        $msg = 'Reading successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_projecttypes') {
        $q = "UPDATE wp_projecttypes SET projecttype_deletedate = NOW() WHERE projecttype_id = ".$_REQUEST['id'];
        $msg = 'Project Type successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='clientlocations') {
        $q = "UPDATE clientlocations SET cl_deletedate = NOW() WHERE cl_id = ".$_REQUEST['id'];
        $msg = 'Location successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='parts') {
        $q = "UPDATE parts SET part_deletedate = NOW() WHERE part_id = ".$_REQUEST['id'];
        $msg = 'Part successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='dieimg') {
        $q = "UPDATE dies SET die_image = '' WHERE die_id = ".$_REQUEST['id'];
        $msg = 'Image successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='customer_types') {
        $q = "UPDATE customer_types SET ct_deletedate = NOW() WHERE ct_id = ".$_REQUEST['id'];
        $msg = 'Customer type successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='notes') {
        $q = "UPDATE notes SET note_deletedate = NOW() WHERE note_id = ".$_REQUEST['id'];
        $msg = 'Note successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_leads_notes') {
        $q = "UPDATE wp_leads_notes SET ln_deletedate = NOW() WHERE ln_id = ".$_REQUEST['id'];
        $msg = 'Note successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_leads_actions') {
        $q = "UPDATE wp_leads_actions SET la_deletedate = NOW() WHERE la_id = ".$_REQUEST['id'];
        $msg = 'Action successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='user_types') {
        $q = "UPDATE user_types SET ut_deletedate = NOW() WHERE ut_id = ".$_REQUEST['id'];
        $msg = 'User type successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_category') {
        $q = "UPDATE wp_category SET wpcat_deletedate = NOW() WHERE wpcat_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_cat2') {
        $q = "UPDATE wp_cat2 SET wpcat2_deletedate = NOW() WHERE wpcat2_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_cat3') {
        $q = "UPDATE wp_cat3 SET wpcat3_deletedate = NOW() WHERE wpcat3_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_series') {
        $q = "UPDATE wp_series SET wp_deletedate = NOW() WHERE wp_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_widths') {
        $q = "UPDATE wp_widths SET wpw_deletedate = NOW() WHERE wpw_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_lengths') {
        $q = "UPDATE wp_lengths SET wpl_deletedate = NOW() WHERE wpl_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_colors') {
        $q = "UPDATE wp_colors SET wpc_deletedate = NOW() WHERE wpc_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }      
      } elseif($_GET['target']=='wp_hardware') {
        $q = "UPDATE wp_hardware SET wph_deletedate = NOW() WHERE wph_id = ".$_REQUEST['id'];
        $msg = 'Option successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_productlines') {
        $q = "UPDATE wp_productlines SET wppl_deletedate = NOW() WHERE wppl_id = ".$_REQUEST['id'];
        $msg = 'Product successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_quotes') {
        $q = "UPDATE wp_quotes SET wpq_deletedate = NOW() WHERE wpq_id = ".$_REQUEST['id'];
        $msg = 'Quote successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='quotequantities') {
        $q = "DELETE FROM quotequantities WHERE qq_id IN (".$_REQUEST['id'].")";
        $msg = 'Price Break successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='quotematerials') {
        $q = "DELETE FROM quotematerials WHERE qm_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);
        $q = "DELETE FROM quotematerialcolors WHERE qmc_qm_id = {$_REQUEST['id']}";
        $msg = 'Material successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='orders' || $_GET['target']=='orders-ind') {
        $q = "DELETE FROM orders WHERE order_id  = ".$_REQUEST['id'];
        $msg = 'Order successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='equipmenttype') {
        $q = "SELECT * FROM equipment WHERE eq_eqtype_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $q = "UPDATE equipmenttype SET eqtype_deletedate = NOW() WHERE eqtype_id = ".$_REQUEST['id'];
        } else {
          $q = "DELETE FROM equipmenttype WHERE eqtype_id = ".$_REQUEST['id'];
        }
        $msg = 'Equipment type successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='equipment') {
        $q = "UPDATE equipment SET eq_deletedate = NOW(), eq_deletedby = {$_SESSION['user']['user_id']} WHERE eq_id = ".$_REQUEST['id'];
        $msg = 'Equipment successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_projects') {
        $q = "UPDATE wp_projects SET wpp_deletedate = NOW() WHERE wpp_id = ".$_REQUEST['id'];
        $msg = 'Project successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_kits') {
        $q = "UPDATE wp_kits SET wpk_deletedate = NOW() WHERE wpk_id = ".$_REQUEST['id'];
        $msg = 'Kit successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_leads') {
        $q = "UPDATE wp_leads SET leads_deletedate = NOW() WHERE leads_id = ".$_REQUEST['id'];
        $msg = 'Lead successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_kit_assign') {
        $q = "DELETE FROM wp_kit_assign WHERE wpka_id = ".$_REQUEST['id'];
        $msg = 'Product successfully removed from kit.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_bow') {
        $q = "UPDATE {$_GET['target']} SET {$_GET['field']} = '' WHERE qc_b_id = ".$_REQUEST['id'];
        $msg = 'Image successfully removed.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_ff') {
        $q = "UPDATE qc_fitfunction SET ff_deletedate = NOW() WHERE qc_ff_id = ".$_REQUEST['id'];
        $msg = 'Delete successful.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_dimensions') {
        $q = "DELETE FROM qc_dimensions WHERE qc_dim_id = ".$_REQUEST['id'];
        $msg = 'Dimension successfully removed.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_waiver') {
        $q = "DELETE FROM qc_waiver WHERE qc_waiver_id = ".$_REQUEST['id'];
        $msg = 'Waiver successfully removed.';
        $r = mysqli_query($conn,$q);

        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_profile') {
        $cap = str_replace('REF', 'CAP', $_GET['field']);
        $q = "UPDATE {$_GET['target']} SET {$_GET['field']} = '', $cap = '' WHERE qc_p_id = ".$_REQUEST['id'];
        $msg = 'Image successfully removed.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='qc_fitfunction_images') {
        $q = "UPDATE {$_GET['target']} SET {$_GET['field']} = '', {$_GET['field']}N = '' WHERE qc_ff_img_id = ".$_REQUEST['id'];
        $msg = 'Image successfully removed.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='customer_series_discount') {
        $q = "DELETE FROM customer_series_discount WHERE csd_id = ".$_REQUEST['id'];
        $msg = 'Discount successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='customer_type_series_discount') {
        $q = "DELETE FROM customer_type_series_discount WHERE ctsd_id = ".$_REQUEST['id'];
        $msg = 'Discount successfully deleted.';
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_quote_items-prod') {
        $q = "DELETE FROM wp_quote_items WHERE wpqi_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);

        $q = "DELETE FROM wp_project_picklist WHERE wpppl_wpqi_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);

        updateQuoteValue($_REQUEST['id'],$conn);

        $msg = 'Product successfully deleted.';
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_quote_items-custom') {
        $q = "DELETE FROM wp_quote_items WHERE wpqi_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);

        $q = "DELETE FROM wp_project_picklist WHERE wpppl_wpqi_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);

        updateQuoteValue($_REQUEST['id'],$conn);

        $msg = 'Item successfully deleted.';
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='wp_quote_items-kit') {

        $q = "DELETE wp_project_picklist
          FROM wp_project_picklist
          JOIN wp_quote_items ON wpqi_id = wpppl_wpqi_id
          WHERE wpqi_refid = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);

        $q = "DELETE wp_project_picklist
          FROM wp_project_picklist
          JOIN wp_quote_items ON wpqi_id = wpppl_wpqi_id
          WHERE wpqi_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);

        $q = "SELECT * FROM wp_quote_items WHERE wpqi_refid = {$_REQUEST['id']} AND wpqi_wppl_id = 0";
        $r2 = mysqli_query($conn,$q);
        if(mysqli_num_rows($r2)>0) {
          while($rr = mysqli_fetch_assoc($r2)) {
            $q = "DELETE FROM wp_quote_items WHERE wpqi_refid = ".$rr['wpqi_id'];
            $r = mysqli_query($conn,$q);          


          }
        }

        $q = "DELETE FROM wp_quote_items WHERE wpqi_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);
//echo $q;
        $q = "DELETE FROM wp_quote_items WHERE wpqi_refid = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);
//echo $q;

        updateQuoteValue($_REQUEST['id'],$conn);

        $msg = 'Kit successfully deleted.';
        if($r===true) {
          echo $msg;
        } else {
          echo 'error';
        }
      } elseif($_GET['target']=='length') {
        $q = "UPDATE quotelengths SET ql_deletedate = NOW() WHERE ql_id = ".$_REQUEST['id'];
        $msg = 'Length successfully deleted.';
        $r = mysqli_query($conn,$q);

        $q = "SELECT * FROM quotelengths WHERE ql_id = ".$_REQUEST['id'];
        $r = mysqli_query($conn,$q);
        $row = mysqli_fetch_assoc($r);
        $iid = $row['ql_quote_id'];
//echo $q;
        if($iid) {
          echo $iid;
        } else {
          echo 'error';
        }
      } // delete
    } elseif ($_REQUEST['action']=='schedule') {
      if(isset($_REQUEST) && $_REQUEST!='') {
        if(isset($_REQUEST['del'])) {
          $q = "DELETE FROM lineschedule WHERE lsched_id = {$_REQUEST['del']}";
          $r = mysqli_query($conn,$q);
        }

        $time = new DateTime($_REQUEST['date'].' 07:00');
        $ret = array();
        foreach($_REQUEST['id'] AS $k => $v) {
          $timein = $time->format("Y-m-d H:i");
          $time = $time->add(new DateInterval('PT' . ($_REQUEST['length'][$k]*60) . 'M'));

          if($_REQUEST['lsched_id'][$k]!='') {
            $q = "UPDATE lineschedule 
              SET lsched_timein = '{$timein}', 
                lsched_timeout = '{$time->format('Y-m-d H:i')}', 
                lsched_line_id = {$_REQUEST['line']},
                lsched_position = {$_REQUEST['position']},
                lsched_stampdate = NOW(), 
                lsched_stampby = {$_SESSION['user']['user_id']}
              WHERE lsched_id = {$_REQUEST['lsched_id'][$k]}";
            $r = mysqli_query($conn,$q);
            $ret[] = array($k,$_REQUEST['lsched_id'][$k]);
          } else {
            $q = "INSERT INTO lineschedule (lsched_line_id, lsched_type_id, lsched_op_id, lsched_position, lsched_timein, lsched_timeout, lsched_stampdate, lsched_stampby)
              SELECT {$_REQUEST['line']}, 0, $v, {$_REQUEST['position']}, '{$timein}', '{$time->format('Y-m-d H:i')}', NOW(), {$_SESSION['user']['user_id']}";
            $r = mysqli_query($conn,$q);
            if($r===true) {
              $ret[] = array($k,mysqli_insert_id($conn));
            }
          }
//echo $q;
        }
        echo json_encode($ret);
      }


    } elseif ($_REQUEST['action']=='quote_exclude') {
      $q = "UPDATE wp_quotes SET wpq_excluded = {$_REQUEST['val']} WHERE wpq_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      $msg = 'Quote excluded';
      if($r===true) {
        //echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='proj_exclude') {
      $q = "UPDATE wp_projects SET wpp_excluded = {$_REQUEST['val']} WHERE wpp_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      $msg = 'Project excluded';
      if($r===true) {
        //echo $msg;
      } else {
        echo 'error';
      }

    } elseif ($_REQUEST['action']=='unschedule') {
      $q = "DELETE FROM schedule WHERE sched_id = ".$_REQUEST['id'];
      $msg = 'Job deleted.';
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        eraseAvailability($conn);
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='checkdocumentname') {
      $q = "SELECT * FROM doc_center WHERE dc_cat_id = {$_REQUEST['category']} AND CAST(dc_section AS SIGNED) = '{$_REQUEST['section']}' AND dc_doc_number = '{$_REQUEST['number']}' AND dc_revision = '{$_REQUEST['revision']}'";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        echo 'duplicate';
      }

    } elseif ($_REQUEST['action']=='complete') {
      $end = date("Y-m-d H:00:00",time());
      $q = "INSERT INTO linelog (ll_sched_id, ll_type, ll_description, ll_stampdate) SELECT {$_REQUEST['id']}, 'complete', '', NOW()";
      $r = mysqli_query($conn,$q);
      $q = "UPDATE schedule SET sched_complete = 1, sched_endtime = '$end' WHERE sched_id = ".$_REQUEST['id'];
      $r = mysqli_query($conn,$q);
      $msg = 'Job marked complete.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='qcinterval_check') {

      //$q = "SELECT * FROM schedule JOIN extrusionlines ON line_id = sched_line_id WHERE sched_id = {$_REQUEST['id']}";
      $q = "SELECT DISTINCT schedule.*, order_id, line_id, line_hue, die_qcinterval,
        (SELECT qc_a_id FROM qc_appearance WHERE qc_a_part_id = part_id OR qc_a_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_a_id, 
        (SELECT qc_a_obs_stampdate FROM qc_appearance_observations WHERE qc_a_obs_order_id = order_id AND qc_a_obs_deletedate IS NULL ORDER BY qc_a_obs_stampdate DESC LIMIT 1) AS qc_a_obs_stampdate, 
        (SELECT qc_b_id FROM qc_bow WHERE qc_b_part_id = part_id OR qc_b_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_b_id, 
        (SELECT qc_b_obs_stampdate FROM qc_bow_observations WHERE qc_b_obs_order_id = order_id AND qc_b_obs_deletedate IS NULL ORDER BY qc_b_obs_stampdate DESC LIMIT 1) AS qc_b_obs_stampdate, 
        (SELECT qc_ff_id FROM qc_fitfunction WHERE qc_ff_part_id = part_id OR qc_ff_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_ff_id, 
        (SELECT qc_ff_obs_stampdate FROM qc_fitfunction_observations WHERE qc_ff_obs_order_id = order_id AND qc_ff_obs_deletedate IS NULL ORDER BY qc_ff_obs_stampdate DESC LIMIT 1) AS qc_ff_obs_stampdate, 
        (SELECT qc_l_id FROM qc_length WHERE qc_l_part_id = part_id OR qc_l_die_id = die_id LIMIT 1) AS qc_l_id, 
        (SELECT qc_l_obs_stampdate FROM qc_length_observations WHERE qc_l_obs_order_id = order_id AND qc_l_obs_deletedate IS NULL ORDER BY qc_l_obs_stampdate DESC LIMIT 1) AS qc_l_obs_stampdate, 
        (SELECT qc_p_id FROM qc_profile WHERE qc_p_part_id = part_id OR qc_p_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_p_id, 
        (SELECT qc_p_obs_stampdate FROM qc_profile_observations WHERE qc_p_obs_order_id = order_id AND qc_p_obs_deletedate IS NULL ORDER BY qc_p_obs_stampdate DESC LIMIT 1) AS qc_p_obs_stampdate, 
        (SELECT qc_dim_id FROM qc_dimensions WHERE qc_dim_part_id = part_id OR qc_dim_die_id = die_id LIMIT 1) AS qc_dim_id,
        (SELECT qc_dim_obs_stampdate FROM qc_dimensions_observations WHERE qc_dim_obs_order_id = order_id AND qc_dim_obs_deletedate IS NULL ORDER BY qc_dim_obs_stampdate DESC LIMIT 1) AS qc_dim_obs_stampdate,
        (SELECT qc_c_id FROM qc_color WHERE qc_c_part_id = part_id LIMIT 1) AS qc_c_id,
        (SELECT qc_c_obs_stampdate FROM qc_color_observations WHERE qc_c_obs_order_id = order_id AND qc_c_obs_deletedate IS NULL ORDER BY qc_c_obs_stampdate DESC LIMIT 1) AS qc_c_obs_stampdate
      FROM schedule 
      JOIN extrusionlines ON line_id = sched_line_id
      JOIN orders ON order_id = sched_order_id 
      JOIN parts ON part_id = order_part_id 
      JOIN quotes ON quote_id = part_quote_id 
      JOIN dies ON die_id = quote_die_id
      WHERE sched_id = {$_REQUEST['id']}";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $row = mysqli_fetch_assoc($r);
        $light = getLight('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B', $row['line_hue'], $conn);
//print_r($light);
        if ($light)
          $curr_x = $light->color->xy->x;
        else
          $curr_x = 0;
        //$light->state->xy[0]

        if(nullDate($row['sched_qctimeout'],"n/j/y",'')=='') {
          $ret = 'No QC interval set.';
        } elseif(time() > strtotime($row['sched_qctimeout'])) {
          $ret = '<span class="text-danger font-weight-bold">Please run QC checks</span>';

          $blue = false;
          $last_check = strtotime('2000-01-01');
          // check all QC obs and compare against timeout?
//echo $blue;
          if($row['qc_a_id']!='') {
            if(strtotime($row['qc_a_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_a_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_a_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_a_obs_stampdate'];
          if($row['qc_b_id']!='') {
            if(strtotime($row['qc_b_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_b_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_b_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_b_obs_stampdate'];
          if($row['qc_l_id']!='') {
            if(strtotime($row['qc_l_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_l_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_l_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_l_obs_stampdate'];
          if($row['qc_p_id']!='') {
            if(strtotime($row['qc_p_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_p_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_p_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_p_obs_stampdate'];
          if($row['qc_ff_id']!='') {
            if(strtotime($row['qc_ff_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_ff_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_ff_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_ff_obs_stampdate'];
          if($row['qc_dim_id']!='') {
            if(strtotime($row['qc_dim_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_dim_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_dim_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_dim_obs_stampdate'];
          if($row['qc_c_id']!='') {
            if(strtotime($row['qc_c_obs_stampdate'])>strtotime($row['sched_qctimeout']) - $row['die_qcinterval']*60) {
              if(strtotime($row['qc_c_obs_stampdate']) > $last_check) {
                $last_check = strtotime($row['qc_c_obs_stampdate']);
              }
            } else {
              $blue = true;
            }
          }
//echo '<br>'.$blue.'-'.$row['qc_dim_obs_stampdate'];

          // if no, set blue
          if($blue) {
            // set light to blue
            $color = 'Blue';
            $notify = $curr_x==0.1384||$curr_x==0.1544?false:true;


            if($notify) {
              controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',$row['line_hue'],true,array(0.1384,0.0956),225, $conn);

              // add line status for QC check to track blue light time
              $q = "SELECT * FROM linestatus WHERE ls_line_id = '{$row['line_id']}' AND ls_sched_id = '{$_REQUEST['id']}' ORDER BY ls_id DESC LIMIT 1";
              $rr = mysqli_query($conn,$q) or die(mysqli_error($conn));
              $curr = mysqli_fetch_assoc($r);
              if(@$curr['ls_status'] != 'QC Needed') {
                $q = "INSERT INTO linestatus (ls_line_id, ls_sched_id, ls_status, ls_stampdate) SELECT '{$row['line_id']}', '{$_REQUEST['id']}', 'QC Needed', NOW()";
                $rr = mysqli_query($conn,$q) or die(mysqli_error($conn));
              }

            }
          } else {
            // if yes, reset timer?  set light color?
            //$timeout = date("Y-m-d H:i:00",time() + $row['die_qcinterval']*60);
            $timeout = date("Y-m-d H:i:00",$last_check + $row['die_qcinterval']*60);
            $q = "UPDATE schedule SET sched_qctimeout = '$timeout' WHERE sched_id = {$_REQUEST['id']}";
            $rr = mysqli_query($conn,$q);

            $q = "SELECT * FROM linestatus WHERE ls_line_id = {$row['line_id']} ORDER BY ls_id DESC LIMIT 1";
            $rrr = mysqli_query($conn,$q);
            $status = array();
            if(mysqli_num_rows($rrr)>0) {
              while($ls = mysqli_fetch_assoc($rrr)) {
                $status = $ls;
              }
            }
            // get light color base on status
            if(@$status['ls_status'] == 'Set Up' || @$status['ls_status'] == 'Tear Down') {
              $hue = array(0.3227,0.3290); // WHITE
              $bri = 250;
              $state = true;
              $color = 'White';
              $notify = $curr_x==0.3227?false:true;
            } elseif(@$status['ls_status'] == 'Start Up/Restart' || @$status['ls_status'] == 'Shutdown') {
              $hue = array(0.6162,0.3708);  // ORANGE
              $bri = 250;
              $state = true;
              $color = 'Orange';
              $notify = $curr_x==0.6162?false:true;
            } elseif(@$status['ls_status'] == 'Saving-Yellow') {
              $hue = array(0.4748,0.4906);  // YELLOW
              $bri = 207;
              $state = true;
              $color = 'Yellow';
              $notify = $curr_x==0.4748?false:true;
            } elseif(@$status['ls_status'] == 'Not Saving') {
              $hue = array(0.6920,0.3066);  // RED
              $bri = 175;
              $state = true;
              $color = 'Red';
              $notify = $curr_x==0.6920?false:true;
            } elseif(@$status['ls_status'] == 'Off') {
              $hue = array(0,0);
              $bri = 0;
              $state = false;
              $color = '';
              $notify = $curr_x==0?false:true;
            } else {
              // saving - green
              $hue = array(0.1724,0.7467);  // GREEN
              $bri = 175;
              $state = true;
              $color = 'Green';
              $notify = $curr_x==0.1724?false:true;
            }

            controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',$row['line_hue'],$state,$hue,$bri, $conn);
          }

          // how to know we've already sent the text??
          if($notify) {
            notifyOperator($row['line_id'], $color, $conn);
          }
//echo @$status['ls_status'];
        } else {
          $ret = 'QC check needed at '.date("g:ia",strtotime($row['sched_qctimeout']));
        }
      } else {
        $ret = 'No QC interval set.';
      }
      echo $ret;
    } elseif ($_REQUEST['action']=='line-status') {

      $cur_line_id = $_REQUEST['id'];

      // if ($cur_line_id == 11) {
      //   $cur_line_id = 14;
      // } else 
       if ($cur_line_id == 14) {
         $cur_line_id = 11;
       }


      $schedid = $_REQUEST['sched_id'] == '' ? 0 : $_REQUEST['sched_id'];
      $q = "SELECT * FROM linestatus WHERE ls_line_id = '{$cur_line_id}' AND ls_sched_id = $schedid ORDER BY ls_id DESC LIMIT 1";
      $r = mysqli_query($conn,$q) or die(mysqli_error($conn));
      $curr = mysqli_fetch_assoc($r);
      if($curr['ls_status'] != $_REQUEST['status']) {
        $q = "INSERT INTO linestatus (ls_line_id, ls_sched_id, ls_status, ls_stampdate) SELECT '{$cur_line_id}', $schedid, '{$_REQUEST['status']}', NOW()";
        $r = mysqli_query($conn,$q) or die(mysqli_error($conn));

        $to = 'jg@jordangroth.com';
        $message = "Line {$cur_line_id} was just updating to {$_REQUEST['status']}";
        //sendEmail(array($to,''), array('alerts@itascaplastics.com', 'Itasca Plastics'), $subject = 'Line Status Change', $message);

      } else {
        $to = 'jg@jordangroth.com';
        $message = "A duplicate line status was just sent for line {$cur_line_id} ({$_REQUEST['status']}).  The existing status was set at ".date('n/j/Y g:ia', strtotime($curr['ls_stampdate'])). ".";
        //sendEmail(array($to,''), array('alerts@itascaplastics.com', 'Itasca Plastics'), $subject = 'Duplicate Status', $message);
      }

      $hue = explode(",", $_REQUEST['hue']);
      $state = $_REQUEST['state']=="false"?false:true;
      controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',$_REQUEST['hue_id'],$state,array((float)$hue[0],(float)$hue[1]),(float)$hue[2], $conn);
//echo $_REQUEST['status'];
      if(($_REQUEST['status'] == 'Saving' || $_REQUEST['status'] == 'Saving-Yellow') && $_REQUEST['sched_id'] != '') {
        // update the QC timeout
        $q = "SELECT die_qcinterval 
          FROM schedule 
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          JOIN extrusionlines ON line_id = sched_line_id 
          WHERE sched_id = {$_REQUEST['sched_id']}
          LIMIT 1";
//echo $q;
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $row = mysqli_fetch_assoc($r);
          if($row['die_qcinterval']!='') {
            $time = date("Y-m-d H:i:00",time() + $row['die_qcinterval']*60);
            $q = "UPDATE schedule SET sched_qctimeout = '$time' WHERE sched_id = {$_REQUEST['sched_id']}";
//echo $q;
            $r = mysqli_query($conn,$q);
          }
        }
      } else {
        if (isset($_REQUEST['sched_id']) && $_REQUEST['sched_id']) {
          $q = "UPDATE schedule SET sched_qctimeout = NULL WHERE sched_id = {$_REQUEST['sched_id']}";
          $r = mysqli_query($conn,$q);
        }
      }


      notifyOperator($cur_line_id, $_REQUEST['color'], $conn);
      $msg = 'Status Updated.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }

      // END LINE STATUS
    } elseif ($_REQUEST['action']=='activeJob') {
      // inactivate other active jobs on same line
      $q = "UPDATE schedule SET sched_status = '0' WHERE sched_line_id = {$_REQUEST['line']} AND sched_status = '1'";
      $r = mysqli_query($conn,$q);

      // set current job active
      $q = "UPDATE schedule SET sched_status = '1' WHERE sched_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;

      $msg = 'Job Activated.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
      
    } elseif ($_REQUEST['action']=='needBoxes') {
      $q = "UPDATE schedule SET sched_material = 1 WHERE sched_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      // set Material Station
      controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',9,true,array(0.6920,0.3066),200, $conn);
      notifyOperator(11, 'Red', $conn);

      $msg = 'Boxes Requested.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='cancelBoxes') {
      $q = "UPDATE schedule SET sched_material = NULL WHERE sched_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;

      $q = "SELECT * FROM schedule WHERE sched_material > 0";
      $rr = mysqli_query($conn,$q);
      if(mysqli_num_rows($rr)>0) {
        // do nothing - light stays on
      } else {  
        // set Material Station
        controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',9,false,array(0.6920,0.3066),200, $conn);
      }

      $msg = 'Box Request Canceled.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='line-operator') {
      $q = "UPDATE extrusionlines SET line_op_id = {$_REQUEST['op_id']} WHERE line_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      $msg = 'Operator Updated.';
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='clearBoxes') {
      require "box_connection.php";
      $q = "SELECT *, 
          (SELECT CONCAT(ItemCode,' - ', ItemCodeDesc) FROM partdetails JOIN materials ON material_id = pd_mat_id WHERE pd_part_id = part_id AND pd_type = 3 AND ItemCodeDesc LIKE '%box%') AS part_box,
          (SELECT pd_box_length FROM partdetails WHERE pd_part_id = part_id AND pd_type = 3 AND pd_box = 1) AS box_length,
          (SELECT pd_box_width FROM partdetails WHERE pd_part_id = part_id AND pd_type = 3 AND pd_box = 1) AS box_width,
          (SELECT pd_box_height FROM partdetails WHERE pd_part_id = part_id AND pd_type = 3 AND pd_box = 1) AS box_height,
          (SELECT pd_box_design FROM partdetails WHERE pd_part_id = part_id AND pd_type = 3 AND pd_box = 1) AS box_design
        FROM schedule
        JOIN extrusionlines ON line_id = sched_line_id
        JOIN orders ON order_id = sched_order_id
        JOIN parts ON part_id = order_part_id
        WHERE sched_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $box = mysqli_fetch_assoc($r);
      }

      $q = "UPDATE schedule SET sched_material = NULL WHERE sched_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
      sendBox($box['order_id'].'_'.time(), (float)$box['box_length'], (float)$box['box_width'], (float)$box['box_height'], (float)$box['order_boxlotsize'], 'Order', $designId = $box['box_design']);

      $q = "SELECT * FROM schedule WHERE sched_material > 0";
      $rr = mysqli_query($conn,$q);
      if(mysqli_num_rows($rr)>0) {
        // do nothing - light stays on
      } else {  
        // set Material Station
        controlLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',9,false,array(0.6920,0.3066),200, $conn);
      }

    } elseif ($_REQUEST['action']=='dismiss') {
      if($_REQUEST['id'] == 'all') {
        $q = "UPDATE wp_leads_actions SET la_dismissdate = NOW() WHERE la_updatedby = {$_SESSION['user']['user_id']}";
      } else {
        $q = "UPDATE wp_leads_actions SET la_dismissdate = NOW() WHERE la_id = ".$_REQUEST['id'];
      }
      $msg = 'Action dismissed.';
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='passwordreset') {
      $q = "UPDATE users SET user_password = '' WHERE user_id = ".$_REQUEST['id'];
      $msg = 'Password successfully reset.';
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }
    } elseif ($_REQUEST['action']=='duplicate') {
      $newid = $_REQUEST['target'];
      $oldid = $_REQUEST['id'];
//echo $newid;

      $q = "UPDATE wp_quotes q1, wp_quotes q2
        SET q2.wpq_refid = q1.wpq_refid, 
          q2.wpq_name = q1.wpq_name, 
          q2.wpq_number = q1.wpq_number, 
          q2.wpq_description = q1.wpq_description, 
          q2.wpq_notes = q1.wpq_notes, 
          q2.wpq_address =q1.wpq_address,
          q2.wpq_city = q1.wpq_city, 
          q2.wpq_state = q1.wpq_state, 
          q2.wpq_zip = q1.wpq_zip, 
          q2.wpq_country = q1.wpq_country, 
          q2.wpq_projecttype_id = q1.wpq_projecttype_id, 
          q2.wpq_deliverydate = q1.wpq_deliverydate, 
          q2.wpq_user_id = q1.wpq_user_id, 
          q2.wpq_cc_id = q1.wpq_cc_id,
          q2.wpq_taxed = q1.wpq_taxed, 
          q2.wpq_shipping = q1.wpq_shipping,
          q2.wpq_shippingtype = q1.wpq_shippingtype,
          q2.wpq_additionalshipping = q1.wpq_additionalshipping,
          q2.wpq_freight = q1.wpq_freight,
          q2.wpq_additionalshippingtype = q1.wpq_additionalshippingtype,
          q2.wpq_handling_ah = q1.wpq_handling_ah,
          q2.wpq_handling_ah_amt = q1.wpq_handling_ah_amt,
          q2.wpq_handling_lp = q1.wpq_handling_lp,
          q2.wpq_handling_lp_amt = q1.wpq_handling_lp_amt,
          q2.wpq_handling_lp_res = q1.wpq_handling_lp_res,
          q2.wpq_handling_lp_res_amt = q1.wpq_handling_lp_res_amt,
          q2.wpq_discount = q1.wpq_discount, 
          q2.wpq_labor = q1.wpq_labor, 
          q2.wpq_itemize = q1.wpq_itemize, 
          q2.wpq_retaileach = q1.wpq_retaileach, 
          q2.wpq_discounteach = q1.wpq_discounteach, 
          q2.wpq_retailtotal = q1.wpq_retailtotal, 
          q2.wpq_discounttotal = q1.wpq_discounttotal, 
          q2.wpq_additionaldiscount = q1.wpq_additionaldiscount, 
          q2.wpq_showlabor = q1.wpq_showlabor, 
          q2.wpq_showlaboramount = q1.wpq_showlaboramount, 
          q2.wpq_displayminimum = q1.wpq_displayminimum, 
          q2.wpq_chargeminimum = q1.wpq_chargeminimum, 
          q2.wpq_shippingarray = q1.wpq_shippingarray,  
          q2.wpq_value = q1.wpq_value,
          q2.wpq_excluded = q1.wpq_excluded,
          q2.wpq_quotedate = q1.wpq_quotedate, 
          q2.wpq_createdate = NOW(), 
          q2.wpq_createdby = {$_SESSION['user']['user_id']}
        WHERE q1.wpq_id = $oldid
        AND q2.wpq_id = $newid";
      $r = mysqli_query($conn,$q);
//echo $q;




      $q = "SELECT * FROM wp_quote_items WHERE wpqi_wpq_id = $oldid";
      $r = mysqli_query($conn,$q);
      $remap = array();
      while($row = mysqli_fetch_assoc($r)) {
        $refid = 0;
        $q = "SELECT * FROM wp_quote_items WHERE wpqi_refid = {$row['wpqi_id']}";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          $refid = $row['wpqi_id'];
        }

        $q = "INSERT INTO wp_quote_items 
          (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
          SELECT $newid, {$row['wpqi_wppl_id']}, {$row['wpqi_wpk_id']}, {$row['wpqi_refid']}, {$row['wpqi_quantity']}, {$row['wpqi_wpc_id']}, {$row['wpqi_premium']}, {$row['wpqi_wpl_id']}, {$row['wpqi_wpw_id']}, {$row['wpqi_wph_id']}, {$row['wpqi_sort']}, {$row['wpqi_cost']}, {$row['wpqi_markup']}, '".mysqli_real_escape_string($conn,$row['wpqi_notes'])."'";
        $rr = mysqli_query($conn,$q);
//echo $q . '<br>';
//echo mysqli_insert_id($conn);
        if($refid > 0) {
          $id = mysqli_insert_id($conn);
          $remap[$id] = $refid;
        }
      }

      foreach ($remap as $k => $v) {
        $q = "UPDATE wp_quote_items SET wpqi_refid = $k WHERE wpqi_refid = $v AND wpqi_wpq_id = $newid";
        $rr = mysqli_query($conn,$q);
      }

//print_r($remap);

        updateQuoteValue($newid,$conn);
      $msg = 'Quote successfully duplicated.';
// reload page here      
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo $msg;
      } else {
        echo 'error';
      }


    }

  }


  if(isset($_FILES['file'])) {
    if(@$_REQUEST['action']=='docs') {
      if($_REQUEST['type']=="customer") {
        $tid = 4;
      } elseif($_REQUEST['type']=="project") {
        $tid = 5;
      } elseif($_REQUEST['type']=="wpquotes") {
        $tid = 6;
      } elseif($_REQUEST['type']=="wpleads") {
        $tid = 7;
      } elseif($_REQUEST['type']=="products") {
        $tid = 8;
      } elseif($_REQUEST['type']=="kits") {
        $tid = 9;
      } elseif($_REQUEST['type']=="quote") {
        $tid = 3;
      } elseif($_REQUEST['type']=='part') {
        $tid = 2;
      } else {
        $tid = 1;
      }
//echo $tid;
      $q = "INSERT INTO documents (doc_parent_id, doc_parenttype, doc_filename, doc_createdby, doc_createdate) 
        VALUES ({$_REQUEST['id']},$tid,'','".@$_SESSION['user']['user_id']."',NOW())";
      $r = mysqli_query($conn,$q);
      $iid = mysqli_insert_id($conn);
//echo $q;
      $target_path = "../docs/";

      $dot = strrpos($_FILES['file']['name'], ".");
      $filename = substr($_FILES['file']['name'], 0, $dot);
      $suffix = substr($_FILES['file']['name'], $dot+1);

      $f = $filename."-".$iid.".".$suffix;

      $target_path = $target_path . $f; 

      if(move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
        $q = "UPDATE documents SET doc_filename = '$f' WHERE doc_id = $iid";
        $r = mysqli_query($conn,$q);
      } else {
        echo '<br>'.$_FILES['file']['error'];
      }

      $json['filename'] = $f;
      $json['id'] = $iid;
      $json['user'] = @$_SESSION['user']['user_first'];
      $json['date'] = date("n/j/Y g:ia");

      echo json_encode($json);

    } else {
      $materials_fields = array("ItemCode","ItemType","ItemCodeDesc","ExtendedDescriptionKey","UseInAR","UseInSO","UseInPO","UseInBM","CalculateCommission","DropShip","EBMEnabled","PriceCode","PrintReceiptLabels","AllocateLandedCost","WarrantyCode","SalesUnitOfMeasure","PurchaseUnitOfMeasure","StandardUnitOfMeasure","PostToGLByDivision","SalesAcctKey","CostOfGoodsSoldAcctKey","InventoryAcctKey","PurchaseAcctKey","ManufacturingCostAcctKey","TaxClass","PurchasesTaxClass","ProductLine","ProductType","Valuation","DefaultWarehouseCode","PrimaryAPDivisionNo","PrimaryVendorNo","ImageFile","Category1","Category2","Category3","Category4","ExplodeKitItems","ShipWeight","RestockingMethod","StandardUnitCost","StandardUnitPrice","CommissionRate","BaseCommAmt","PurchaseUMConvFctr","SalesUMConvFctr","Volume","RestockingCharge","ProcurementType","DateCreated","TimeCreated","UserCreatedKey","DateUpdated","TimeUpdated","UserUpdatedKey","UDF_STD_COST_DATE","AllowBackOrders","AllowReturns","AllowTradeDiscount","InactiveItem","ConfirmCostIncrInRcptOfGoods","LastSoldDate","LastReceiptDate","SalesPromotionCode","SaleStartingDate","SaleEndingDate","SaleMethod","NextLotSerialNo","InventoryCycle","RoutingNo","PlannerCode","BuyerCode","LowLevelCode","PlannedByMRP","VendorItemCode","SetupCharge","AttachmentFileName","ItemImageWidthInPixels","ItemImageHeightInPixels","LastTotalUnitCost","AverageUnitCost","SalesPromotionPrice","SuggestedRetailPrice","SalesPromotionDiscountPercent","TotalQuantityOnHand","AverageBackOrderFillDays","LastAllocatedUnitCost","TotalInventoryValue","CommentText");

      $client_fields = array("ARDivisionNo","CustomerNo","CustomerName","AddressLine1","AddressLine2","AddressLine3","City","State","ZipCode","CountryCode","TelephoneNo","TelephoneExt","FaxNo","EmailAddress","URLAddress","DefaultCreditCardPmtType","ContactCode","ShipMethod","TaxSchedule","TaxExemptNo","TermsCode","SalespersonDivisionNo","SalespersonNo","Comment","SortField","DateEstablished","AvgDaysPaymentInvoice");

      $leads_fields = array("PROJECT NUMBER","TITLE","ADDRESS LINE 1","CITY","STATE","ZIP","HIGH VALUE(S)","OWNER: COMPANY NAME","OWNER: ADDRESS","OWNER: CITY","OWNER: STATE","OWNER: ZIP","OWNER: PHONE","OWNER: FAX","OWNER: E-MAIL","OWNER: CONTACT NAME","ARCHITECT: COMPANY NAME","ARCHITECT: ADDRESS","ARCHITECT: CITY","ARCHITECT: STATE","ARCHITECT: ZIP","ARCHITECT: PHONE","ARCHITECT: FAX","ARCHITECT: E-MAIL","ARCHITECT: CONTACT NAME","GC: COMPANY NAME","GC: ADDRESS","GC: CITY","GC: STATE","GC: ZIP","GC: PHONE","GC: FAX","GC: E-MAIL","GC: CONTACT NAME");

      $leads_fields2 = array("Project ID","Project Title","Architect Company Name","Architect Contact Name","Architect Email","Architect Phone Number","Architect Role","Architect Company Id","Architect Contact First Name","Architect Fax Number","Architect State/Province","Architect City","Architect Address","Architect Contact Last Name","General Contractor Company Name","General Contractor Contact Name","General Contractor Email","General Contractor Phone Number","General Contractor Role","General Contractor Company Id","General Contractor Contact First Name","General Contractor Fax Number","General Contractor State/Province","General Contractor City","General Contractor Address","General Contractor Contact Last Name","Matching Documents","Stage","Bid Date","Subcategory","Start Date","Project Value","Street","City","State/Province","Postal Code","Update Date","Update Status","Matching Search Tags", "Notes");

      $inventory_fields = array("PartNumber","ItemDescription","SumOfWeight","UnitOfMeasure");

      $target_path = "../uploads/";
      $target_path = $target_path . basename( $_FILES['file']['name']); 

      if(!move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
        echo '<br>'.$_FILES['file']['error'];
      }

//      $path = './uploads/'.basename( $_FILES['file']['name']);

      $handle = fopen($target_path,"r"); 
      $csv_fields = fgetcsv($handle,0,",",'"');
      $csv_fields = array_filter($csv_fields);

      // evaluate which file we're dealing with and check the header row for mismatches.
      if(trim(strtoupper($csv_fields[0]))=='PROJECT NUMBER') {
        $table = 'leads';
        $tbl_fields = array_intersect($leads_fields,$csv_fields);
        if(count($csv_fields) != count($leads_fields)) {
          echo 'It looks like the number of fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
        if(count($csv_fields) != count($tbl_fields)) {
          echo 'It looks like the header row fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
      } elseif(trim(strtoupper($csv_fields[0]))=='ARDIVISIONNO') {
        $table = 'clients';
        $tbl_fields = array_intersect($client_fields,$csv_fields);
        if(count($csv_fields) != count($client_fields)) {
          echo 'It looks like the fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
        if(count($csv_fields) != count($tbl_fields)) {
          echo 'It looks like the header row fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
      } elseif(trim(strtoupper($csv_fields[0]))=='PROJECT ID') {
        $table = 'leads2';
        $tbl_fields = array_intersect($leads_fields2,$csv_fields);

        if(count($csv_fields) != count($leads_fields2)) {
          echo 'It looks like the fields in the file don\'t match the fields we\'re expecting.  Please check the export process. (csv: '.count($csv_fields).' fields / expected: '.count($leads_fields2).' fields)';
          //print_r($csv_fields);
          exit;
        }
        if(count($csv_fields) != count($tbl_fields)) {
          echo 'It looks like the header row fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
      } elseif(trim(strtoupper($csv_fields[0]))=='PARTNUMBER') {
        $table = 'parts_inventory';
        $tbl_fields = array_intersect($inventory_fields,$csv_fields);

        if(count($csv_fields) != count($inventory_fields)) {
          echo 'It looks like the fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
        if(count($csv_fields) != count($tbl_fields)) {
          echo 'It looks like the header row fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
      } elseif(trim(strtoupper($csv_fields[0]))=='ITEMCODE') {
        $table = 'materials';
        $tbl_fields = array_intersect($materials_fields,$csv_fields);
        if(count($csv_fields) != count($materials_fields)) {
          echo 'It looks like the fields in the file don\'t match the fields we\'re expecting.  Please check the export process. '.count($csv_fields).' in file, ' . count($materials_fields) . ' in expected array.'; 
          fclose($handle);
          exit;
        }
        if(count($csv_fields) != count($tbl_fields)) {
          echo 'It looks like the header row fields in the file don\'t match the fields we\'re expecting.  Please check the export process.';
          exit;
        }
      }


      // import file into temp table
      if($table=='materials') {
        $q = "TRUNCATE TABLE materials_temp";
        $r = mysqli_query($conn,$q);

echo 'load materials file'.date("g:i:sa").'<br>';
        mysqli_query($conn, 'LOAD DATA LOCAL INFILE "'.$target_path.'"
            INTO TABLE materials_temp
            character set latin1
            FIELDS TERMINATED by ","
            OPTIONALLY ENCLOSED BY "\""
            LINES TERMINATED BY "\n"
            IGNORE 1 LINES');
      } elseif($table=='leads') {
        $q = "TRUNCATE TABLE wp_leads_temp";
        $r = mysqli_query($conn,$q);

        $q = 'LOAD DATA LOCAL INFILE "'.$target_path.'"
            INTO TABLE wp_leads_temp
            FIELDS TERMINATED by ","
            OPTIONALLY ENCLOSED BY "\""
            LINES TERMINATED BY "\n"
            IGNORE 1 LINES';
        $r = mysqli_query($conn,$q) or die(mysqli_error($conn));
      } elseif($table=='parts_inventory') {
        $q = "TRUNCATE TABLE parts_inventory";
        $r = mysqli_query($conn,$q);

        $url = $target_path;
        $fp = fopen($url, 'r');
        $csvArray = array();

        while ($row = fgetcsv($fp)) {
          $csvArray[] = $row;
        }

        fclose($fp);

        set_time_limit(0);
        if ( ! $csvArray) {
          return false;
        }

        foreach ($csvArray as $key => $this_location) {
          if($this_location[0] != 'PartNumber' ) {
            $q = "INSERT INTO parts_inventory (PartNumber, ItemDescription, SumOfWeight, UnitOfMeasure, UpdateDate)
              SELECT '".mysqli_escape_string($conn,$this_location[0])."', '".mysqli_escape_string($conn,str_replace("–", "-", $this_location[1]))."', '{$this_location[2]}', '{$this_location[3]}', NOW()";
            $r = mysqli_query($conn,$q);
          }
        }

        $q = 'LOAD DATA LOCAL INFILE "'.$target_path.'"
            INTO TABLE parts_inventory
            CHARACTER SET latin1
            FIELDS TERMINATED by ","
            OPTIONALLY ENCLOSED BY "\""
            LINES TERMINATED BY "\n"
            IGNORE 1 LINES';
//        $r = mysqli_query($conn,$q) or die(mysqli_error($conn));
        $q = "UPDATE parts_inventory SET UpdateDate = NOW()";
//        $r = mysqli_query($conn,$q) or die(mysqli_error($conn));

      } elseif($table=='leads2') {
        $q = "TRUNCATE TABLE wp_leads_temp2";
        $r = mysqli_query($conn,$q);

        $url = $target_path;
        $fp = fopen($url, 'r');
        $csvArray = array();

        while ($row = fgetcsv($fp)) {
          $csvArray[] = $row;
        }

        fclose($fp);

        set_time_limit(0);
        if ( ! $csvArray) {
          return false;
        }

        foreach ($csvArray as $key => $this_location) {
          if($this_location[0] != 'Project ID' && $this_location[0] != '') {
            $q = "INSERT INTO wp_leads_temp2 (project_id, project_title, architect_company_name, architect_contact_name, architect_email, architect_phone_number, architect_role, architect_company_id, architect_contact_first_name, architect_fax_number, architect_state_province, architect_city, architect_address, architect_contact_last_name, general_contractor_company_name, general_contractor_contact_name, general_contractor_email, general_contractor_phone_number, general_contractor_role, general_contractor_company_id, general_contractor_contact_first_name, general_contractor_fax_number, general_contractor_state_province, general_contractor_city, general_contractor_address, general_contractor_contact_last_name, matching_document, stage, bid_date, subcategory, start_date, project_value, street, city, state_province, postal_code, update_date, update_status, matching_search_tags, notes)
              SELECT '".mysqli_escape_string($conn,$this_location[0])."',
                '".mysqli_escape_string($conn,$this_location[1])."',
                '".mysqli_escape_string($conn,$this_location[2])."',
                '".mysqli_escape_string($conn,$this_location[3])."',
                '".mysqli_escape_string($conn,$this_location[4])."',
                '".mysqli_escape_string($conn,$this_location[5])."',
                '".mysqli_escape_string($conn,$this_location[6])."',
                '".mysqli_escape_string($conn,$this_location[7])."',
                '".mysqli_escape_string($conn,$this_location[8])."',
                '".mysqli_escape_string($conn,$this_location[9])."',
                '".mysqli_escape_string($conn,$this_location[10])."',
                '".mysqli_escape_string($conn,$this_location[11])."',
                '".mysqli_escape_string($conn,$this_location[12])."',
                '".mysqli_escape_string($conn,$this_location[13])."',
                '".mysqli_escape_string($conn,$this_location[14])."',
                '".mysqli_escape_string($conn,$this_location[15])."',
                '".mysqli_escape_string($conn,$this_location[16])."',
                '".mysqli_escape_string($conn,$this_location[17])."',
                '".mysqli_escape_string($conn,$this_location[18])."',
                '".mysqli_escape_string($conn,$this_location[19])."',
                '".mysqli_escape_string($conn,$this_location[20])."',
                '".mysqli_escape_string($conn,$this_location[21])."',
                '".mysqli_escape_string($conn,$this_location[22])."',
                '".mysqli_escape_string($conn,$this_location[23])."',
                '".mysqli_escape_string($conn,$this_location[24])."',
                '".mysqli_escape_string($conn,$this_location[25])."',
                '".mysqli_escape_string($conn,$this_location[26])."',
                '".mysqli_escape_string($conn,$this_location[27])."',
                '".mysqli_escape_string($conn,$this_location[28])."',
                '".mysqli_escape_string($conn,$this_location[29])."',
                '".mysqli_escape_string($conn,$this_location[30])."',
                '".mysqli_escape_string($conn,$this_location[31])."',
                '".mysqli_escape_string($conn,$this_location[32])."',
                '".mysqli_escape_string($conn,$this_location[33])."',
                '".mysqli_escape_string($conn,$this_location[34])."',
                '".mysqli_escape_string($conn,$this_location[35])."',
                '".mysqli_escape_string($conn,$this_location[36])."',
                '".mysqli_escape_string($conn,$this_location[37])."',
                '".mysqli_escape_string($conn,$this_location[38])."',
                '".mysqli_escape_string($conn,$this_location[39])."'";
//echo $q;
            $r = mysqli_query($conn,$q) or die(mysqli_error($conn));
          }
        }

  






        $q = 'LOAD DATA LOCAL INFILE "'.$target_path.'"
            INTO TABLE wp_leads_temp2
            FIELDS TERMINATED by ","
            OPTIONALLY ENCLOSED BY "\""
            LINES TERMINATED BY "\n"
            IGNORE 1 LINES';
        //$r = mysqli_query($conn,$q) or die(mysqli_error($conn));

      } elseif($table=='clients') {
        $q = "TRUNCATE TABLE clients_temp";
        $r = mysqli_query($conn,$q);

        mysqli_query($conn, 'LOAD DATA LOCAL INFILE "'.$target_path.'"
            INTO TABLE clients_temp
            FIELDS TERMINATED by ","
            OPTIONALLY ENCLOSED BY "\""
            LINES TERMINATED BY "\n"
            IGNORE 1 LINES');
      }

      fclose($handle);

      if($table=='leads') {
        $q = "UPDATE wp_leads_temp
          SET project_number = REPLACE(project_number,\"'\",'')";
        $r = mysqli_query($conn,$q);


        foreach ($state_list as $k => $v) {
          $q = "UPDATE wp_leads_temp SET state = '$k' WHERE state = '$v'";
          $r = mysqli_query($conn,$q);
        }


        $q = "UPDATE wp_leads l
          JOIN wp_leads_temp lt ON lt.project_number = l.leads_project_number
          SET leads_updatedate = NOW(), l.leads_updatedby = 0";
        $r = mysqli_query($conn,$q);

        $q = "DELETE FROM wp_leads_temp
          USING wp_leads, wp_leads_temp
          WHERE wp_leads_temp.project_number = wp_leads.leads_project_number";
        $r = mysqli_query($conn,$q);

        $q = "INSERT INTO wp_leads (leads_project_number, leads_title,leads_address,leads_city,leads_state,leads_zip,leads_highvalue,leads_updatedate,leads_updatedby, leads_user_id)
          SELECT REPLACE(project_number,\"'\",''), title,address1,city,state,REPLACE(zip,\"'\",''),highvalue,NOW(),10000, {$_SESSION['user']['user_id']}
          FROM wp_leads_temp lt
          WHERE NOT EXISTS (SELECT *
            FROM wp_leads
            WHERE wp_leads.leads_project_number = lt.project_number
            AND wp_leads.leads_updatedby = 'import')
          AND lt.title <> ''";
        $r = mysqli_query($conn,$q);

        $q = "SELECT * 
          FROM wp_leads_temp
          JOIN wp_leads ON wp_leads.leads_project_number = wp_leads_temp.project_number
          AND wp_leads.leads_updatedby = 10000";
        $r = mysqli_query($conn,$q);

        $newleads = $newarch = $newowner = $newgc = 0;
        if(mysqli_num_rows($r)>0) {
          $newleads = mysqli_num_rows($r);
          while($row = mysqli_fetch_assoc($r)) {
            if($row['owner_companyname']!='N/A') {
              $q = "SELECT * FROM clients WHERE client_customername = '" . mysqli_escape_string($conn,$row['owner_companyname']) . "' AND client_city = '" . mysqli_escape_string($conn,$row['owner_city']) . "'";
              $rr = mysqli_query($conn,$q);

              if(mysqli_num_rows($rr)>0) {
                $c = mysqli_fetch_assoc($rr);
                $client_id = $c['client_id'];
              } else {
                $newowner++;
                $q = "INSERT INTO clients (client_customername, client_ct_id, client_addressline1, client_city, client_state, client_zipcode, client_telephoneno, client_updatedate, client_updatedby)
                  SELECT '".mysqli_escape_string($conn,$row['owner_companyname'])."', 9, '".mysqli_escape_string($conn,$row['owner_address'])."', '".mysqli_escape_string($conn,$row['owner_city'])."', 
                    '".mysqli_escape_string($conn,$row['owner_state'])."', '".mysqli_escape_string($conn,str_replace("'", "", $row['owner_zip']))."', '".$row['owner_phone']."', NOW(), 0";
                $rr = mysqli_query($conn,$q);
                $client_id = mysqli_insert_id($conn);
              }

              if($row['owner_contact']!='N/A') {
                $q = "SELECT * FROM clientcontacts WHERE cc_contactname = '" . mysqli_escape_string($conn,$row['owner_contact']) . "' AND cc_client_id = $client_id";
                $rr = mysqli_query($conn,$q);

                if(mysqli_num_rows($rr)<=0) {
                  $q = "INSERT INTO clientcontacts (cc_client_id, cc_contactname, cc_contactphone, cc_contactemail, cc_updatedby, cc_updatedate)
                    SELECT $client_id, '".mysqli_escape_string($conn,$row['owner_contact'])."', '".$row['owner_phone']."', '".$row['owner_email']."', 0, NOW()";
                  $rr = mysqli_query($conn,$q);
                }
              }
              $q = "UPDATE wp_leads SET leads_owner_id = $client_id WHERE leads_id = {$row['leads_id']}";
              $rr = mysqli_query($conn,$q);
            }

            if($row['arch_companyname']!='N/A') {
              $q = "SELECT * FROM clients WHERE client_customername = '" . mysqli_escape_string($conn,$row['arch_companyname']) . "' AND client_city = '" . mysqli_escape_string($conn,$row['arch_city']) . "'";
              $rr = mysqli_query($conn,$q);

              if(mysqli_num_rows($rr)>0) {
                $c = mysqli_fetch_assoc($rr);
                $client_id = $c['client_id'];
              } else {
                $newarch++;
                $q = "INSERT INTO clients (client_customername, client_ct_id, client_addressline1, client_city, client_state, client_zipcode, client_telephoneno, client_updatedate, client_updatedby)
                  SELECT '".mysqli_escape_string($conn,$row['arch_companyname'])."', 10, '".mysqli_escape_string($conn,$row['arch_address'])."', '".mysqli_escape_string($conn,$row['arch_city'])."', 
                    '".$row['arch_state']."', '".mysqli_escape_string($conn,str_replace("'", "", $row['arch_zip']))."', '".$row['arch_phone']."', NOW(), 0";
                $rr = mysqli_query($conn,$q);
                $client_id = mysqli_insert_id($conn);
              }

              if($row['arch_contact']!='N/A') {
                $q = "SELECT * FROM clientcontacts WHERE cc_contactname = '" . mysqli_escape_string($conn,$row['arch_contact']) . "' AND cc_client_id = $client_id";
                $rr = mysqli_query($conn,$q);

                if(mysqli_num_rows($rr)<=0) {
                  $q = "INSERT INTO clientcontacts (cc_client_id, cc_contactname, cc_contactphone, cc_contactemail, cc_updatedby, cc_updatedate)
                    SELECT $client_id, '".mysqli_escape_string($conn,$row['arch_contact'])."', '".$row['arch_phone']."', '".$row['arch_email']."', 0, NOW()";
                  $rr = mysqli_query($conn,$q);
                }
              }
              $q = "UPDATE wp_leads SET leads_arch_id = $client_id WHERE leads_id = {$row['leads_id']}";
              $rr = mysqli_query($conn,$q);
            }

            if($row['gc_companyname']!='N/A') {
              $q = "SELECT * FROM clients WHERE client_customername = '" . mysqli_escape_string($conn,$row['gc_companyname']) . "' AND client_city = '" . mysqli_escape_string($conn,$row['gc_city']) . "'";
              $rr = mysqli_query($conn,$q);

              if(mysqli_num_rows($rr)>0) {
                $c = mysqli_fetch_assoc($rr);
                $client_id = $c['client_id'];
              } else {
                $newgc++;
                $q = "INSERT INTO clients (client_customername, client_ct_id, client_addressline1, client_city, client_state, client_zipcode, client_telephoneno, client_updatedate, client_updatedby)
                  SELECT '".mysqli_escape_string($conn,$row['gc_companyname'])."', 11, '".mysqli_escape_string($conn,$row['gc_address'])."', '".mysqli_escape_string($conn,$row['gc_city'])."', 
                    '".$row['gc_state']."', '".mysqli_escape_string($conn,str_replace("'", "", $row['gc_zip']))."', '".$row['gc_phone']."', NOW(), 0";
                $rr = mysqli_query($conn,$q);
                $client_id = mysqli_insert_id($conn);
              }

              if($row['gc_contact']!='N/A') {
                $q = "SELECT * FROM clientcontacts WHERE cc_contactname = '" . mysqli_escape_string($conn,$row['gc_contact']) . "' AND cc_client_id = $client_id";
                $rr = mysqli_query($conn,$q);

                if(mysqli_num_rows($rr)<=0) {
                  $q = "INSERT INTO clientcontacts (cc_client_id, cc_contactname, cc_contactphone, cc_contactemail, cc_updatedby, cc_updatedate)
                    SELECT $client_id, '".mysqli_escape_string($conn,$row['gc_contact'])."', '".$row['gc_phone']."',  '".$row['gc_email']."', 0, NOW()";
                  $rr = mysqli_query($conn,$q);
                }
              }
              $q = "UPDATE wp_leads SET leads_gc_id = $client_id WHERE leads_id = {$row['leads_id']}";
              $rr = mysqli_query($conn,$q);
            }
          }
          echo $newleads.' new leads added.<br>'.$newowner. ' new owners added.<br>'.$newarch. ' new architects added.<br>'.$newgc. ' new general contractors added.';
        } else {
          echo 'No new leads in this file.';
        }

        $q = "DELETE FROM wp_leads_temp
          USING wp_leads, wp_leads_temp
          WHERE (wp_leads_temp.title = wp_leads.leads_title
            AND wp_leads.leads_updatedby = 10000)
          OR wp_leads_temp.title = ''";
        $r = mysqli_query($conn,$q);

        $q = "UPDATE wp_leads SET leads_updatedby = 0 WHERE leads_updatedby = 10000";
        $r = mysqli_query($conn,$q);


      } elseif($table=='leads2') {
        // $q = "UPDATE wp_leads_temp2
        //   SET project_number = REPLACE(project_number,\"'\",'')";
        // $r = mysqli_query($conn,$q);

        $q = "UPDATE wp_leads l
          JOIN wp_leads_temp2 lt ON lt.project_id = l.leads_project_number
          SET leads_updatedate = NOW(), l.leads_updatedby = 0";
        $r = mysqli_query($conn,$q);

        $q = "DELETE FROM wp_leads_temp2
          USING wp_leads, wp_leads_temp2
          WHERE wp_leads_temp2.project_id = wp_leads.leads_project_number";
        $r = mysqli_query($conn,$q);

        $q = "INSERT INTO wp_leads (leads_project_number, leads_title,leads_address,leads_city,leads_state,leads_zip,leads_highvalue,leads_biddate,leads_updatedate,leads_updatedby, leads_user_id, leads_source)
          SELECT REPLACE(project_id,\"'\",''), project_title,street,city,state_province,REPLACE(postal_code,\"'\",''),project_value,STR_TO_DATE(bid_date, '%Y-%m-%d'),NOW(),10000, {$_SESSION['user']['user_id']}, 'CMD'
          FROM wp_leads_temp2 lt
          WHERE NOT EXISTS (SELECT *
            FROM wp_leads
            WHERE wp_leads.leads_project_number = lt.project_id
            AND wp_leads.leads_updatedby <> 10000)
          AND lt.project_title <> ''";
        $r = mysqli_query($conn,$q);
        $leadid = mysqli_insert_id($conn);
//echo $q;

        $q = "INSERT INTO wp_leads_notes (ln_leads_id, ln_lnt_id, ln_note, ln_notedate, ln_updatedby, ln_updatedate)
          SELECT leads_id, 2, notes, NOW(), {$_SESSION['user']['user_id']}, NOW()
          FROM wp_leads
          JOIN wp_leads_temp2 ON project_id = leads_project_number
          WHERE notes <> ''";
        $r = mysqli_query($conn,$q);
//echo $q;

        $q = "SELECT * 
          FROM wp_leads_temp2
          JOIN wp_leads ON wp_leads.leads_project_number = wp_leads_temp2.project_id
          AND wp_leads.leads_updatedby = 10000";
        $r = mysqli_query($conn,$q);

        $newleads = $newarch = $newowner = $newgc = 0;
        if(mysqli_num_rows($r)>0) {
          $newleads = mysqli_num_rows($r);
          while($row = mysqli_fetch_assoc($r)) {
            if($row['architect_company_name']!='N/A') {
              $q = "SELECT * FROM clients WHERE client_customername = '" . mysqli_escape_string($conn,$row['architect_company_name']) . "' AND client_city = '" . mysqli_escape_string($conn,$row['architect_city']) . "'";
              $rr = mysqli_query($conn,$q);

              if(mysqli_num_rows($rr)>0) {
                $c = mysqli_fetch_assoc($rr);
                $client_id = $c['client_id'];
              } else {
                $newarch++;
                $q = "INSERT INTO clients (client_customername, client_ct_id, client_addressline1, client_city, client_state, client_telephoneno, client_faxno, client_updatedate, client_updatedby)
                  SELECT '".mysqli_escape_string($conn,$row['architect_company_name'])."', 10, '".mysqli_escape_string($conn,$row['architect_address'])."', '".mysqli_escape_string($conn,$row['architect_city'])."', '".$row['architect_state_province']."', '".$row['architect_phone_number']."', '".$row['architect_fax_number']."', NOW(), 0";
                $rr = mysqli_query($conn,$q);
                $client_id = mysqli_insert_id($conn);
              }

              if($row['architect_contact_name']!='N/A') {
                $q = "SELECT * FROM clientcontacts WHERE cc_contactname = '" . mysqli_escape_string($conn,$row['architect_contact_name']) . "' AND cc_client_id = $client_id";
                $rr = mysqli_query($conn,$q);

                if(mysqli_num_rows($rr)<=0) {
                  $q = "INSERT INTO clientcontacts (cc_client_id, cc_contactname, cc_contactphone, cc_contactemail, cc_updatedby, cc_updatedate)
                    SELECT $client_id, '" . mysqli_escape_string($conn,$row['architect_contact_name']) . "', '".$row['architect_phone_number']."', '".$row['architect_email']."', 0, NOW()";
                  $rr = mysqli_query($conn,$q);
                }
              }
              $q = "UPDATE wp_leads SET leads_arch_id = $client_id WHERE leads_id = {$row['leads_id']}";
              $rr = mysqli_query($conn,$q);
            }

            if($row['general_contractor_company_name']!='N/A') {
              $q = "SELECT * FROM clients WHERE client_customername = '" . mysqli_escape_string($conn,$row['general_contractor_company_name']) . "' AND client_city = '" . mysqli_escape_string($conn,$row['general_contractor_city']) . "'";
              $rr = mysqli_query($conn,$q);

              if(mysqli_num_rows($rr)>0) {
                $c = mysqli_fetch_assoc($rr);
                $client_id = $c['client_id'];
              } else {
                $newgc++;
                $q = "INSERT INTO clients (client_customername, client_ct_id, client_addressline1, client_city, client_state, client_telephoneno, client_faxno, client_updatedate, client_updatedby)
                  SELECT '".mysqli_escape_string($conn,$row['general_contractor_company_name'])."', 11, '".mysqli_escape_string($conn,$row['general_contractor_address'])."', '".mysqli_escape_string($conn,$row['general_contractor_city'])."', '".$row['general_contractor_state_province']."', '".$row['general_contractor_phone_number']."', '".$row['general_contractor_fax_number']."', NOW(), 0";
                $rr = mysqli_query($conn,$q);
                $client_id = mysqli_insert_id($conn);
              }

              if($row['general_contractor_contact_name']!='N/A') {
                $q = "SELECT * FROM clientcontacts WHERE cc_contactname = '" . mysqli_escape_string($conn,$row['general_contractor_contact_name']) . "' AND cc_client_id = $client_id";
                $rr = mysqli_query($conn,$q);

                if(mysqli_num_rows($rr)<=0) {
                  $q = "INSERT INTO clientcontacts (cc_client_id, cc_contactname, cc_contactphone, cc_contactemail, cc_updatedby, cc_updatedate)
                    SELECT $client_id, '".mysqli_escape_string($conn,$row['general_contractor_contact_name'])."', '".$row['general_contractor_phone_number']."',  '".$row['general_contractor_email']."', 0, NOW()";
                  $rr = mysqli_query($conn,$q);
                }
              }
              $q = "UPDATE wp_leads SET leads_gc_id = $client_id WHERE leads_id = {$row['leads_id']}";
              $rr = mysqli_query($conn,$q);
            }
          }
          echo $newleads.' new leads added.<br>'.$newarch. ' new architects added.<br>'.$newgc. ' new general contractors added.';
        } else {
          echo 'No new leads in this file.';
        }

        $q = "DELETE FROM wp_leads_temp2
          USING wp_leads, wp_leads_temp2
          WHERE (wp_leads_temp2.project_title = wp_leads.leads_title
            AND wp_leads.leads_updatedby = 10000)
          OR wp_leads_temp2.project_title = ''";
        $r = mysqli_query($conn,$q);

        /* get sales agent from region table */
        $q = "SELECT * FROM wp_leads WHERE leads_updatedby = 10000";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $state = $row['leads_state'];
            $abbrev = array_search($row['leads_state'], $state_list);

            $q = "SELECT * FROM salesregions WHERE sr_states LIKE '%$abbrev%' LIMIT 1";
            $rr = mysqli_query($conn,$q);
            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $userid = $rrow['sr_user_id'];
              }
              $q = "UPDATE wp_leads SET leads_user_id = $userid WHERE leads_id = {$row['leads_id']}";
              $rrr = mysqli_query($conn,$q);
            }

          }
        }
        

        $q = "UPDATE wp_leads SET leads_updatedby = 0 WHERE leads_updatedby = 10000";
        $r = mysqli_query($conn,$q);

      } elseif($table=='materials') {
echo 'materials'.date("g:i:sa").'<br>';
        $q = "UPDATE materials m
          JOIN materials_temp mt ON mt.ItemCode = m.ItemCode
            AND mt.ItemCodeDesc = m.ItemCodeDesc
          SET material_updatedate = NOW(), m.material_updatedby = 0";
        $r = mysqli_query($conn,$q);
echo 'updated materials'.date("g:i:sa").'<br>';

        $q = "DELETE FROM materials_temp
          WHERE ItemCode = ''";
        $r = mysqli_query($conn,$q);
echo 'deleted materials temp empties '.date("g:i:sa").'<br>';

        $q = "DELETE FROM materials_temp
          USING materials, materials_temp
          WHERE materials_temp.ItemCode = materials.ItemCode
          AND materials_temp.ItemCodeDesc = materials.ItemCodeDesc";
        $r = mysqli_query($conn,$q);
echo 'deleted materials temp '.date("g:i:sa").'<br>';

        $q = "INSERT INTO materials (ItemCode, ItemType, ItemCodeDesc, ExtendedDescriptionKey, UseInAR, UseInSO, UseInPO, UseInBM, CalculateCommission, DropShip, EBMEnabled, PriceCode, PrintReceiptLabels,
            AllocateLandedCost, WarrantyCode, SalesUnitOfMeasure, PurchaseUnitOfMeasure, StandardUnitOfMeasure, PostToGLByDivision, SalesAcctKey, CostOfGoodsSoldAcctKey, InventoryAcctKey, PurchaseAcctKey, ManufacturingCostAcctKey,
            TaxClass, PurchasesTaxClass, ProductLine, ProductType, Valuation, DefaultWarehouseCode, PrimaryAPDivisionNo, PrimaryVendorNo, ImageFile, Category1, Category2, Category3, Category4, ExplodeKitItems, ShipWeight,
            RestockingMethod, StandardUnitCost, StandardUnitPrice, CommissionRate, BaseCommAmt, PurchaseUMConvFctr, SalesUMConvFctr, Volume, RestockingCharge, ProcurementType, DateCreated, TimeCreated, UserCreatedKey,
            DateUpdated, TimeUpdated, UserUpdatedKey, UDF_STD_COST_DATE, AllowBackOrders, AllowReturns, AllowTradeDiscount, InactiveItem, ConfirmCostIncrInRcptOfGoods, LastSoldDate, LastReceiptDate, SalesPromotionCode,
            SaleStartingDate, SaleEndingDate, SaleMethod, NextLotSerialNo, InventoryCycle, RoutingNo, PlannerCode, BuyerCode, LowLevelCode, PlannedByMRP, VendorItemCode, SetupCharge, AttachmentFileName, ItemImageWidthInPixels,
            ItemImageHeightInPixels, LastTotalUnitCost, AverageUnitCost, SalesPromotionPrice, SuggestedRetailPrice, SalesPromotionDiscountPercent, TotalQuantityOnHand, AverageBackOrderFillDays, LastAllocatedUnitCost, TotalInventoryValue,
            CommentText,material_updatedate,material_updatedby, material_status)
          SELECT ItemCode, ItemType, ItemCodeDesc, ExtendedDescriptionKey, UseInAR, UseInSO, UseInPO, UseInBM, CalculateCommission, DropShip, EBMEnabled, PriceCode, PrintReceiptLabels,
            AllocateLandedCost, WarrantyCode, SalesUnitOfMeasure, PurchaseUnitOfMeasure, StandardUnitOfMeasure, PostToGLByDivision, SalesAcctKey, CostOfGoodsSoldAcctKey, InventoryAcctKey, PurchaseAcctKey, ManufacturingCostAcctKey,
            TaxClass, PurchasesTaxClass, ProductLine, ProductType, Valuation, DefaultWarehouseCode, PrimaryAPDivisionNo, PrimaryVendorNo, ImageFile, Category1, Category2, Category3, Category4, ExplodeKitItems, ShipWeight,
            RestockingMethod, StandardUnitCost, StandardUnitPrice, CommissionRate, BaseCommAmt, PurchaseUMConvFctr, SalesUMConvFctr, Volume, RestockingCharge, ProcurementType, DateCreated, TimeCreated, UserCreatedKey,
            DateUpdated, TimeUpdated, UserUpdatedKey, UDF_STD_COST_DATE, AllowBackOrders, AllowReturns, AllowTradeDiscount, InactiveItem, ConfirmCostIncrInRcptOfGoods, LastSoldDate, LastReceiptDate, SalesPromotionCode,
            SaleStartingDate, SaleEndingDate, SaleMethod, NextLotSerialNo, InventoryCycle, RoutingNo, PlannerCode, BuyerCode, LowLevelCode, PlannedByMRP, VendorItemCode, SetupCharge, AttachmentFileName, ItemImageWidthInPixels,
            ItemImageHeightInPixels, LastTotalUnitCost, AverageUnitCost, SalesPromotionPrice, SuggestedRetailPrice, SalesPromotionDiscountPercent, TotalQuantityOnHand, AverageBackOrderFillDays, LastAllocatedUnitCost, TotalInventoryValue,
            CommentText,NOW(),10000, 1
          FROM materials_temp mt";
        $r = mysqli_query($conn,$q);
//echo $q;
echo 'insert complete'.date("g:i:sa").'<br>';

        $q = "DELETE FROM materials_temp
          USING materials, materials_temp
          WHERE materials_temp.ItemCode = materials.ItemCode
          AND materials_temp.ItemCodeDesc = materials.ItemCodeDesc
          AND materials.material_updatedby = 10000";
        $r = mysqli_query($conn,$q);

        $q = "UPDATE materials SET material_updatedby = 0 WHERE material_updatedby = 10000";
        $r = mysqli_query($conn,$q);
echo 'update complete'.date("g:i:sa").'<br>';

      } elseif($table=='clients') {
        $q = "SELECT * FROM clients_temp";
        $r = mysqli_query($conn,$q);
        while($row = mysqli_fetch_assoc($r)) {
          $q = "SELECT * FROM clients WHERE client_customerno = {$row['client_customerno']}";
          $rr = mysqli_query($conn,$q);
          if(mysqli_num_rows($rr)>0) {
            $rrr=mysqli_fetch_assoc($rr);
            $break=0;
            foreach ($client_arr as $k => $v) {
              if($row[$v]!=$rrr[$v]) {
                $break=1;
                break;
              }
            }
            if($break==0) {
              $q = "UPDATE clients SET client_updatedate = NOW() WHERE client_customerno = {$row['client_customerno']}";
              $rrr = mysqli_query($conn,$q);
              $q = "DELETE FROM clients_temp WHERE client_customerno = {$row['client_customerno']}";
              $rrr = mysqli_query($conn,$q);
            }
          } else {
            $q = "INSERT INTO clients (client_ardivisionno, client_customerno,client_customername, client_addressline1, client_addressline2, client_addressline3, client_city, client_state, client_zipcode,
              client_countrycode, client_telephoneno, client_telephoneext, client_faxno, client_emailaddress, client_urladdress,
              client_defaultcreditcardpmttype, client_contactcode, client_shipmethod, client_taxschedule, client_taxexemptno, client_termscode,
              client_salespersondivisionno, client_salespersonno, client_comment, client_sortfield, client_dateestablished, client_avgdayspaymentinvoice,client_updatedate,client_updatedby) 
                VALUES ('{$row['client_ardivisionno']}','{$row['client_customerno']}','".addslashes($row['client_customername'])."','".addslashes($row['client_addressline1'])."','".addslashes($row['client_addressline2'])."',
                  '".addslashes($row['client_addressline3'])."','".addslashes($row['client_city'])."','{$row['client_state']}','{$row['client_zipcode']}','{$row['client_countrycode']}','{$row['client_telephoneno']}',
                  '{$row['client_telephoneext']}','{$row['client_faxno']}','".addslashes($row['client_emailaddress'])."','{$row['client_urladdress']}','{$row['client_defaultcreditcardpmttype']}',
                  '{$row['client_contactcode']}','{$row['client_shipmethod']}','{$row['client_taxschedule']}','{$row['client_taxexemptno']}','{$row['client_termscode']}','{$row['client_salespersondivisionno']}',
                  '{$row['client_salespersonno']}','{$row['client_comment']}','{$row['client_sortfield']}','{$row['client_dateestablished']}','{$row['client_avgdayspaymentinvoice']}',NOW(),0);";
//echo $q;
            $rrr = mysqli_query($conn,$q);
            if(!$rrr) {

            }
          }
        }
      }

      // show update info
      // on import, update date if no change

      // do audit of whatever is left in temp tables
      if($table == 'clients') {
        $q = "SELECT * FROM clients_temp";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $table = 'File uploaded. Please evaluated these discrepencies:<br>';
          $table .= '<br><a href="?do=accept&table=clients">Accept All</a>';
          while($row = mysqli_fetch_assoc($r)) {
            $table .= '';
            $q = "SELECT * FROM clients LEFT OUTER JOIN users ON user_id = client_updatedby WHERE client_customerno = {$row['client_customerno']} ";
            $rr = mysqli_query($conn,$q);
            while($row2 = mysqli_fetch_assoc($rr)) {
            $table .= '<table class="table table-striped tableborder table-condensed audittable">
              <tr><th style="width:150px;"></th><th style="width:380px;">From Database</th><th>From Import</th></tr>
                <tr><td>Customer No</td><td>' . $row2['client_customerno'] . '</td><td>' . $row['client_customerno'] . '</td>
                  </tr>
                <tr><td>Customer Name</td><td>' . $row2['client_customername'] . '</td><td>' . $row['client_customername'] . '</td></tr>';
            $r1 = '';
              foreach ($client_arr as $k => $v) {
                if($row[$v]!=$row2[$v]) {
                  if($v!='client_customername') {
                    $r1 .= '<tr><td>' . $k . '</td><td>' . $row2[$v] . '</td><td>' . $row[$v] . '</td></tr>';
                  }
                }
              }
              $up = $row2['user_first']==''?'Previous Import':$row2['user_first'] . ' ' . $row2['user_last'];
              $date = $row2['client_updatedate']==''?'':date("n/j/Y g:ia", strtotime($row2['client_updatedate']));
              $r1 .= '<tr><td>Updated By</td><td>' . $up . '</td><td></td></tr>';
              $r1 .= '<tr><td>Updated</td><td>' . $date . '</td><td></td></tr>';
              $r1 .= '<tr><td>Action</td><td><a href="#" class="acceptrec" data-table="clients" data-id="' . $row['client_customerno'] . '">Accept</a></td>
                <td><a href="#" class="acceptrec" data-table="clients_temp" data-id="' . $row['client_customerno'] . '">Accept</a></td>
                </tr>';
              $table .= $r1;
              $table .= '';
            } // while row2

          } // while $row
          $r1 .= '</td>';
          $table .= '</tr></table>';
          echo $table;
        } else {
          echo 'All Records Imported. No changes.';
        }
      } elseif($table == 'materials') {
echo 'second materials'.date("g:i:sa").'<br>';

        $q = "SELECT * FROM materials_temp";
        $r = mysqli_query($conn,$q);

if (!$r)
    echo(mysqli_error($conn));

        if(mysqli_num_rows($r)>0) {
echo 'rows!'.date("g:i:sa").'<br>';
          $table = 'File uploaded. Please evaluated these discrepencies:<br>';
          $table .= '<br><a href="?do=accept&table=materials">Accept All</a>';
          while($row = mysqli_fetch_assoc($r)) {
            $table .= '';
            $q = "SELECT * FROM materials LEFT OUTER JOIN users ON user_id = material_updatedby WHERE ItemCode = '" . mysqli_escape_string($conn, $row['ItemCode']) . "' ";
            $rr = mysqli_query($conn,$q);
            $r1 = '';
            while($row2 = mysqli_fetch_assoc($rr)) {
              $table .= '<table class="table table-striped tableborder table-condensed audittable">
                <tr><th style="width:150px;"></th><th style="width:380px;">From Database</th><th>From Import</th></tr>
                  <tr><td>Item Code</td><td>' . $row2['ItemCode'] . '</td><td>' . $row['ItemCode'] . '</td>
                    </tr>
                  <tr><td>Description</td><td>' . $row2['ItemCodeDesc'] . '</td><td>' . $row['ItemCodeDesc'] . '</td></tr>';
              $r1 = '';

              $up = $row2['user_first']==''?'Previous Import':$row2['user_first'] . ' ' . $row2['user_last'];
              $date = $row2['material_updatedate']==''?'':date("n/j/Y g:ia", strtotime($row2['material_updatedate']));
              $r1 .= '<tr><td>Updated By</td><td>' . $up . '</td><td></td></tr>';
              $r1 .= '<tr><td>Updated</td><td>' . $date . '</td><td></td></tr>';
              $r1 .= '<tr><td>Action</td><td><a href="#" class="acceptrec" data-table="materials" data-id="' . $row['ItemCode'] . '">Accept</a></td>
                <td><a href="#" class="acceptrec" data-table="materials_temp" data-id="' . $row['ItemCode'] . '">Accept</a></td>
                </tr>';
              $table .= $r1;
              $table .= '';
            } // while row2

          } // while $row
          $r1 .= '</td>';
          $table .= '</tr></table>';
          echo $table;
        } else {
echo 'no rows!'.date("g:i:sa").'<br>';
          echo 'All Records Imported. No changes.';
        }
      }
    }
  }





  if(isset($_REQUEST['action']) && $_REQUEST['action']=='audit') {
    if($_REQUEST['source']=='clients') {
      $q = "DELETE FROM clients_temp WHERE client_customerno = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
    } elseif($_REQUEST['source']=='clients_temp') {
      $q = "UPDATE clients c
        JOIN clients_temp ct on ct.client_customerno = c.client_customerno
        SET 
          c.client_ardivisionno = ct.client_ardivisionno, 
          c.client_customername = ct.client_customername, 
          c.client_addressline1 = ct.client_addressline1, 
          c.client_addressline2 = ct.client_addressline2, 
          c.client_addressline3 = ct.client_addressline3, 
          c.client_city = ct.client_city, 
          c.client_state = ct.client_state, 
          c.client_zipcode = ct.client_zipcode,
          c.client_countrycode = ct.client_countrycode, 
          c.client_telephoneno = ct.client_telephoneno, 
          c.client_telephoneext = ct.client_telephoneext, 
          c.client_faxno = ct.client_faxno, 
          c.client_emailaddress = ct.client_emailaddress, 
          c.client_urladdress = ct.client_urladdress,
          c.client_defaultcreditcardpmttype = ct.client_defaultcreditcardpmttype, 
          c.client_contactcode = ct.client_contactcode, 
          c.client_shipmethod = ct.client_shipmethod, 
          c.client_taxschedule = ct.client_taxschedule, 
          c.client_taxexemptno = ct.client_taxexemptno, 
          c.client_termscode = ct.client_termscode,
          c.client_salespersondivisionno = ct.client_salespersondivisionno, 
          c.client_salespersonno = ct.client_salespersonno, 
          c.client_comment = ct.client_comment, 
          c.client_sortfield = ct.client_sortfield, 
          c.client_dateestablished = ct.client_dateestablished, 
          c.client_avgdayspaymentinvoice = ct.client_avgdayspaymentinvoice,
          c.client_updatedate = NOW(),
          c.client_updatedby = 0
      WHERE ct.client_customerno = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
      $q = "DELETE FROM clients_temp WHERE client_customerno = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
    } elseif($_REQUEST['source']=='materials') {
      $q = "DELETE FROM materials_temp WHERE ItemCode = '{$_REQUEST['id']}'";
      $r = mysqli_query($conn,$q);
    } elseif($_REQUEST['source']=='materials_temp') {
      $q = "UPDATE materials c
        JOIN materials_temp ct on ct.ItemCode = c.ItemCode
        SET 
          c.ItemCode = ct.ItemCode, c.ItemType = ct.ItemType, c.ItemCodeDesc = ct.ItemCodeDesc, c.ExtendedDescriptionKey = ct.ExtendedDescriptionKey, c.UseInAR = ct.UseInAR, 
          c.UseInSO = ct.UseInSO, c.UseInPO = ct.UseInPO, c.UseInBM = ct.UseInBM, c.CalculateCommission = ct.CalculateCommission, c.DropShip = ct.DropShip, c.EBMEnabled = ct.EBMEnabled, c.PriceCode = ct.PriceCode, 
          c.PrintReceiptLabels = ct.PrintReceiptLabels, c.AllocateLandedCost = ct.AllocateLandedCost, c.WarrantyCode = ct.WarrantyCode, c.SalesUnitOfMeasure = ct.SalesUnitOfMeasure, c.PurchaseUnitOfMeasure = ct.PurchaseUnitOfMeasure, 
          c.StandardUnitOfMeasure = ct.StandardUnitOfMeasure, c.PostToGLByDivision = ct.PostToGLByDivision, c.SalesAcctKey = ct.SalesAcctKey, c.CostOfGoodsSoldAcctKey = ct.CostOfGoodsSoldAcctKey, 
          c.InventoryAcctKey = ct.InventoryAcctKey, c.PurchaseAcctKey = ct.PurchaseAcctKey, c.ManufacturingCostAcctKey = ct.ManufacturingCostAcctKey, c.TaxClass = ct.TaxClass, c.PurchasesTaxClass = ct.PurchasesTaxClass, 
          c.ProductLine = ct.ProductLine, c.ProductType = ct.ProductType, c.Valuation = ct.Valuation, c.DefaultWarehouseCode = ct.DefaultWarehouseCode, c.PrimaryAPDivisionNo = ct.PrimaryAPDivisionNo, 
          c.PrimaryVendorNo = ct.PrimaryVendorNo, c.ImageFile = ct.ImageFile, c.Category1 = ct.Category1, c.Category2 = ct.Category2, c.Category3 = ct.Category3, c.Category4 = ct.Category4, 
          c.ExplodeKitItems = ct.ExplodeKitItems, c.ShipWeight = ct.ShipWeight, c.RestockingMethod = ct.RestockingMethod, c.StandardUnitCost = ct.StandardUnitCost, c.StandardUnitPrice = ct.StandardUnitPrice, 
          c.CommissionRate = ct.CommissionRate, c.BaseCommAmt = ct.BaseCommAmt, c.PurchaseUMConvFctr = ct.PurchaseUMConvFctr, c.SalesUMConvFctr = ct.SalesUMConvFctr, c.Volume = ct.Volume, c.RestockingCharge = ct.RestockingCharge, 
          c.ProcurementType = ct.ProcurementType, c.DateCreated = ct.DateCreated, c.TimeCreated = ct.TimeCreated, c.UserCreatedKey = ct.UserCreatedKey, c.DateUpdated = ct.DateUpdated, c.TimeUpdated = ct.TimeUpdated, 
          c.UserUpdatedKey = ct.UserUpdatedKey, c.UDF_STD_COST_DATE = ct.UDF_STD_COST_DATE, c.AllowBackOrders = ct.AllowBackOrders, c.AllowReturns = ct.AllowReturns, c.AllowTradeDiscount = ct.AllowTradeDiscount, 
          c.InactiveItem = ct.InactiveItem, c.ConfirmCostIncrInRcptOfGoods = ct.ConfirmCostIncrInRcptOfGoods, c.LastSoldDate = ct.LastSoldDate, c.LastReceiptDate = ct.LastReceiptDate, c.SalesPromotionCode = ct.SalesPromotionCode, 
          c.SaleStartingDate = ct.SaleStartingDate, c.SaleEndingDate = ct.SaleEndingDate, c.SaleMethod = ct.SaleMethod, c.NextLotSerialNo = ct.NextLotSerialNo, c.InventoryCycle = ct.InventoryCycle, c.RoutingNo = ct.RoutingNo, 
          c.PlannerCode = ct.PlannerCode, c.BuyerCode = ct.BuyerCode, c.LowLevelCode = ct.LowLevelCode, c.PlannedByMRP = ct.PlannedByMRP, c.VendorItemCode = ct.VendorItemCode, c.SetupCharge = ct.SetupCharge, 
          c.AttachmentFileName = ct.AttachmentFileName, c.ItemImageWidthInPixels = ct.ItemImageWidthInPixels, c.ItemImageHeightInPixels = ct.ItemImageHeightInPixels, c.LastTotalUnitCost = ct.LastTotalUnitCost, 
          c.AverageUnitCost = ct.AverageUnitCost, c.SalesPromotionPrice = ct.SalesPromotionPrice, c.SuggestedRetailPrice = ct.SuggestedRetailPrice, c.SalesPromotionDiscountPercent = ct.SalesPromotionDiscountPercent, 
          c.TotalQuantityOnHand = ct.TotalQuantityOnHand, c.AverageBackOrderFillDays = ct.AverageBackOrderFillDays, c.LastAllocatedUnitCost = ct.LastAllocatedUnitCost, c.TotalInventoryValue = ct.TotalInventoryValue, c.CommentText = ct.CommentText, 
          c.material_updatedate = NOW(),
          c.material_updatedby = 0
      WHERE ct.ItemCode = '{$_REQUEST['id']}'";
      $r = mysqli_query($conn,$q);
      $q = "DELETE FROM materials_temp WHERE ItemCode = '{$_REQUEST['id']}'";
      $r = mysqli_query($conn,$q);
    }
  }





  if(isset($_REQUEST['action']) && $_REQUEST['action']=='save') {
    if(isset($_REQUEST['type']) && $_REQUEST['type']=='checkpartnumber') {
      $q = "SELECT * FROM parts WHERE part_number = '{$_REQUEST['part_number']}' AND part_id <> {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r)>0) {
        echo "duplicate";
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='doctype') {
      $q = "UPDATE documents SET doc_type = {$_REQUEST['type_id']}, doc_category = {$_REQUEST['cat_id']} WHERE doc_id = {$_REQUEST['doc_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo "Document Updated";
      } else {
        echo 'There was a problem with the update';
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='orderdetail') {
      $q = "UPDATE orders SET {$_REQUEST['field']} = '{$_REQUEST['value']}' WHERE order_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo "Order Updated";
      } else {
        echo 'There was a problem with the update';
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quote') {
      $revno=0;
      $parent=0;

      // get parent/revision numbers from existing quote
      if(@$_POST['quote_id']!='' && @$_POST['quote_id']>0) {
        $q = "SELECT MAX(q2.quote_revno) AS maxrev, q2.quote_parent_id AS parent, q2.quote_client_id AS origclient
          FROM quotes q
          JOIN quotes q2 ON q2.quote_parent_id = q.quote_parent_id
          WHERE q.quote_id = {$_POST['quote_id']}";
        $r = mysqli_query($conn,$q);
//echo $q;
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $rr[] = $row;
          }
          $revno = $rr[0]['maxrev']+1;
          $parent = $rr[0]['parent'];

          if($rr[0]['origclient'] != $_POST['client_id']) {
            $q = "UPDATE quotes SET quote_client_id = {$_POST['client_id']} WHERE quote_parent_id = $parent OR quote_id = $parent";
            $rr = mysqli_query($conn,$q);
          }

        }
      }

      // clean up integer data for insert
      if($_POST['quote_die_id']=='') {
        $_POST['quote_die_id'] = 0;
      }
      if($_POST['quote_setup']=='') {
        $_POST['quote_setup'] = 0;
      }
      if($_POST['quote_tooling']=='') {
        $_POST['quote_tooling'] = 0;
      }

      // insert new quote info
      $q = "INSERT INTO quotes (quote_client_id, quote_parent_id, quote_die_id, quote_revno, quote_description, quote_custrefno, quote_partlength, quote_setup, quote_tooling, quote_leadtime, quote_prodorders, quote_directmachine, quote_notes,
          quote_createdby, quote_created) 
        VALUES ({$_POST['client_id']}, $parent, '{$_POST['quote_die_id']}',$revno, '".mysqli_real_escape_string($conn,$_POST['quote_description']) . "', '".mysqli_real_escape_string($conn,$_POST['quote_custrefno']) . "', 
          {$_POST['quote_partlength']}, '{$_POST['quote_setup']}', '{$_POST['quote_tooling']}', '".mysqli_real_escape_string($conn,$_POST['quote_leadtime']) . "', '".mysqli_real_escape_string($conn,$_POST['quote_prodorders']) . "', '{$_POST['quote_directmachine']}', '".mysqli_real_escape_string($conn,$_POST['quote_notes']) . "', 
          {$_SESSION['user']['user_id']}, NOW())";
//echo $q;
      $r = mysqli_query($conn,$q);

      // get new quote_id
      $qid = mysqli_insert_id($conn);

      // loop the quote quantities and insert under new quote_id
      $quantities = array_unique($_POST['qq_quantity']);
//print_r($_POST);
      foreach ($quantities as $k => $v) {
        if($v!='') {
          $q = "INSERT INTO quotequantities (qq_quote_id, qq_quantity, qq_gm)
            VALUES ($qid, $v, '{$_POST['qq_gm'][$k]}'); ";
//echo $q;
          $r = mysqli_query($conn,$q);
        }

      }


      if(@$_POST['quote_id']!='' && @$_POST['quote_id']==0) {
        $q = "UPDATE quotes SET quote_parent_id = $qid WHERE quote_id = $qid";
        $r = mysqli_query($conn,$q);
      }

      // move all lengths over
      $q = "INSERT INTO quotelengths (ql_quote_id, ql_length) 
        SELECT $qid, ql_length 
        FROM quotelengths 
        WHERE ql_quote_id = {$_POST['quote_id']}
        AND ql_deletedate IS NULL";
      $r = mysqli_query($conn,$q);

      // move all documents over
      $q = "INSERT INTO documents (doc_parent_id, doc_parenttype, doc_type,  doc_filename, doc_createdby, doc_createdate) 
        SELECT $qid, doc_parenttype, doc_type, doc_filename, doc_createdby, doc_createdate
        FROM documents
        WHERE doc_parent_id = {$_POST['quote_id']}
        AND doc_deletedate IS NULL";
      $r = mysqli_query($conn,$q);


      // deal with the quote materials and moving them over
      $i=0;
      $j = sizeof($_POST['qm_description']);

      while($i<$j) {
        if(trim($_POST['qm_description'][$i])=='' && trim($_POST['qm_cost'][$i])=='' && trim($_POST['qm_grft'][$i])=='' && trim($_POST['qm_machcost'][$i])=='' && trim($_POST['qm_machspeed'][$i])=='') {
        } else {

          if($_POST['qm_machcost'][$i]=='') {
            $_POST['qm_machcost'][$i] = 0;
          }
          $q = "INSERT INTO quotematerials (qm_quote_id, qm_description, qm_cost, qm_grft, qm_machcost, qm_machspeed) 
            VALUES ";
          $q .= "({$qid}, 
            '{$_POST['qm_description'][$i]}', 
            '{$_POST['qm_cost'][$i]}', 
            '{$_POST['qm_grft'][$i]}', 
            '{$_POST['qm_machcost'][$i]}', 
            '{$_POST['qm_machspeed'][$i]}')";
//echo $q.'<br>';
          $r = mysqli_query($conn,$q);
          $qmid = mysqli_insert_id($conn);
        }

        if($_POST['qmc_description'][$i]!='') {
          $q = "INSERT INTO quotematerialcolors (qmc_qm_id, qmc_description, qmc_cost, qmc_ldr) 
            VALUES ";
          $q .= "({$qmid}, '{$_POST['qmc_description'][$i]}', '{$_POST['qmc_cost'][$i]}', '{$_POST['qmc_ldr'][$i]}')";
          $r = mysqli_query($conn,$q);
        }
//echo $q.'<br>';
        $i++;
      }

      // deal with quote extras and move them over
      $q = "INSERT INTO quoteextras (qe_quote_id, qe_description, qe_costtype, qe_unitperunit, qe_costperunit) 
        VALUES ";
      $i=0;
      $j = sizeof($_POST['qe_description']);
      $c=0;

      while($i<$j) {
        if($_POST['qe_description'][$i]!='') {
          $q .= "({$qid}, '{$_POST['qe_description'][$i]}', '{$_POST['qe_costtype'][$i]}', '{$_POST['qe_unitperunit'][$i]}', '{$_POST['qe_costperunit'][$i]}'),";
          $c++;
        }
        $i++;
      }
      $q = substr($q, 0, strlen($q)-1);
      if($c>0) {
        $r = mysqli_query($conn,$q);
      }
//echo $q;

      // deal with quote packers and move them over
      if($qid!='' && $qid>0) {
        $q = "INSERT INTO quotepackers (qp_quote_id, qp_quantity) 
          VALUES ";
          $q .= "({$qid}, '{$_POST['qp_quantity']}')";
        $r = mysqli_query($conn,$q);
      }


      // deal with quote secondary costs and move them over
      $q = "INSERT INTO quotesecondaries (qs_quote_id, qs_description, qs_costtype, qs_unitperunit, qs_costperunit) 
        VALUES ";
      $i=0;
      $j = sizeof($_POST['qs_description']);
      $c=0;

      while($i<$j) {
        if($_POST['qs_description'][$i]!='') {
          $q .= "({$qid}, '{$_POST['qs_description'][$i]}', '{$_POST['qs_costtype'][$i]}', '{$_POST['qs_unitperunit'][$i]}', '{$_POST['qs_costperunit'][$i]}'),";
          $c++;
        }
        $i++;
      }
      $q = substr($q, 0, strlen($q)-1);
      if($c>0) {
        $r = mysqli_query($conn,$q);
      }
//echo $q;




/*
      // delete partdetails where qd_type = 1 or 2
      $q = "DELETE FROM partdetails 
        JOIN parts ON part_id = pd_part_id
        WHERE part_quote_id = $qid";
      $r = mysqli_query($conn,$q);


      // cycle through quotematerials and update partdetails

      // find any in quotematerials that are not in partdetails

      // find any in partdetails that are not in quotematerials


      // insert them back in from new quote
      // 1 = mat, 2 = matcolor, 3 = extras
      $v='';
      $qq = "INSERT INTO partdetails (pd_part_id, pd_qd_id, pd_type) 
        VALUES ";

      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$_REQUEST['quote_id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $v .= "($pid, {$row['qm_id']}, 1),";

          $q = "SELECT * FROM quotematerialcolors WHERE qmc_qm_id = {$row['qm_id']}";
          $rr = mysqli_query($conn,$q);

          if(mysqli_num_rows($rr)>0) {
            while($rrow = mysqli_fetch_assoc($rr)) {
              $v .= "($pid, {$rrow['qmc_id']}, 2),";
            }
          }
        }
      }

      $q = "SELECT * FROM quoteextras WHERE qe_quote_id = {$_REQUEST['quote_id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $v .= "($pid, {$row['qe_id']}, 3),";
        }
      }

      // run insert into partsdetail
      $qq = $qq . substr($v, 0, strlen($v)-1);
      $r = mysqli_query($conn,$qq);
*/


      $q = "UPDATE parts SET part_quote_id = $qid WHERE part_quote_id = {$_POST['quote_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;      

      // return quote_id for redirect URL
      echo $qid;





    } elseif (isset($_REQUEST['type']) && $_REQUEST['type']=='createpart') {
      $q = "INSERT INTO parts (part_quote_id, part_length, part_createdby, part_createdate) 
        VALUES ({$_REQUEST['id']}, {$_REQUEST['length']}, '{$_SESSION['user']['user_id']}', NOW() )";
      $r = mysqli_query($conn,$q);
      $pid = mysqli_insert_id($conn);
//echo $q;

      // 1 = mat, 2 = matcolor, 3 = extras
      $v='';
      $qq = "INSERT INTO partdetails (pd_part_id, pd_qd_id, pd_type) 
        VALUES ";

      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $v .= "($pid, {$row['qm_id']}, 1),";

          $q = "SELECT * FROM quotematerialcolors WHERE qmc_qm_id = {$row['qm_id']}";
          $rr = mysqli_query($conn,$q);

          if(mysqli_num_rows($rr)>0) {
            while($rrow = mysqli_fetch_assoc($rr)) {
              $v .= "($pid, {$rrow['qmc_id']}, 2),";
            }
          }
        }
      }

      $q = "SELECT * FROM quoteextras WHERE qe_quote_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $v .= "($pid, {$row['qe_id']}, 3),";
        }
      }

      $qq = $qq . substr($v, 0, strlen($v)-1);
      $r = mysqli_query($conn,$qq);

//echo $qq;
      if($r==true) {
        echo $pid;
      } else {
        echo 'There was an error entering this part.';
      }


//echo $qq;
    } elseif (isset($_REQUEST['type']) && $_REQUEST['type']=='savepart') {
      $qq = '';
      if($_REQUEST['approval-prev']!=@$_REQUEST['part_approvedby']) {
        if(@$_REQUEST['part_approvedby']>0) {
          $qq = ", part_approvedby = '{$_REQUEST['part_approvedby']}', part_approvedate = NOW() ";
        } else {
          $qq = ", part_approvedby = NULL, part_approvedate = NULL ";
        }
      }
//echo $qq;
      $q = "UPDATE parts 
        SET part_number = '" . mysqli_escape_string($conn,$_POST['part_number']) . "', 
          part_custdrawingno = '" . mysqli_escape_string($conn,$_POST['part_custdrawingno']) . "', 
          part_custpartno = '" . mysqli_escape_string($conn,$_POST['part_custpartno']) . "' 
        $qq
        WHERE part_id = {$_POST['part_id']}";
      $r = mysqli_query($conn,$q);

      $i=0;
      $j = sizeof($_POST['pd_id']);
//print_r($_REQUEST);
      while($i<$j) {
        if($_POST['mat_id'][$i]!='') {
          $box = '';
          if($_POST['mat_id'][$i] == $_POST['pd_box']) {
            $l = $_POST['pd_box_length'][$i] != '' ? $_POST['pd_box_length'][$i] : 0;
            $w = $_POST['pd_box_width'][$i] != '' ? $_POST['pd_box_width'][$i] : 0;
            $h = $_POST['pd_box_height'][$i] != '' ? $_POST['pd_box_height'][$i] : 0;
            $d = $_POST['pd_box_design'][$i] != '' ? $_POST['pd_box_design'][$i] : 0;
            $x1 = $_POST['pd_box_x1'][$i] != '' ? $_POST['pd_box_x1'][$i] : 0;
            $box = ", pd_box = 1, pd_box_length = $l, pd_box_width = $w, pd_box_height = $h, pd_box_design = $d, pd_box_x1 = $x1";
          }

          $q = "UPDATE partdetails SET pd_mat_id = {$_POST['mat_id'][$i]}, pd_price = {$_POST['cost'][$i]}, pd_notes = '{$_POST['description'][$i]}', 
            pd_createdate = NOW() $box
            WHERE pd_id = {$_POST['pd_id'][$i]}";
          $r = mysqli_query($conn,$q);
//echo $q;
        }
        $i++;
      }
      if($r==true) {
        echo $_POST['part_id'];
      } else {
        echo 'There was an error entering this part.';
      }


    } elseif (isset($_REQUEST['type']) && $_REQUEST['type']=='customer') {
      $value_set = false;
      if($_POST['client_id']==0) {
        $q = "INSERT INTO clients (";
        $q2 = " VALUES (";
          foreach ($_POST as $k => $v) {
            if($k!="client_id" && $k!="wpq_id" && $k != 'wpq_cc_id' && $k != 'wpq_name' && $k != 'wpq_number' && $k != 'wpq_address'
            && $k != 'wpq_city' && $k != 'wpq_state' && $k != 'wpq_zip' && $k != 'wpq_country' && $k != 'wpq_notes' && $k != 'wpq_user_id'
            && $k != 'wpq_deliverydate' && $k != 'wpq_quotedate') {
              $q .= "$k,";
              $q2 .="'" . mysqli_escape_string($conn,$v) . "',";
              $value_set = true;
            }
          }
        $q = substr($q, 0, strlen($q)-1);
        $q2 = substr($q2, 0, strlen($q2)-1) . ")";
        $q .= $q2;
//echo $q;
        $client_id = mysqli_insert_id($conn);
      } else {
        $q = "UPDATE clients SET ";
          foreach ($_POST as $k => $v) {
            if($k!="client_id" && $k!="wpq_id" && $k != 'wpq_cc_id' && $k != 'wpq_name' && $k != 'wpq_number' && $k != 'wpq_address'
            && $k != 'wpq_city' && $k != 'wpq_state' && $k != 'wpq_zip' && $k != 'wpq_country' && $k != 'wpq_notes' && $k != 'wpq_user_id'
            && $k != 'wpq_deliverydate' && $k != 'wpq_quotedate') {

              $v = mysqli_real_escape_string($conn, $v);

              $q .= "$k='$v',";
              $value_set = true;
            }
          }
        $q = substr($q, 0, strlen($q)-1) . " WHERE client_id = {$_POST['client_id']}";

        $client_id = $_POST['client_id'];
      }
      if ($value_set) {
        $r = mysqli_query($conn, $q);
      }

      if($_POST['wpq_id']==0) {
        if($_POST['wpq_cc_id']=='') {
          $_POST['wpq_cc_id']=0;
        }
        $q = "INSERT INTO wp_quotes (wpq_client_id,wpq_createdate,wpq_createdby, wpq_name, wpq_number, wpq_notes, wpq_address, wpq_city, wpq_state, wpq_zip, wpq_country, wpq_cc_id, wpq_deliverydate, wpq_quotedate, wpq_user_id) 
          SELECT $client_id,NOW(),{$_SESSION['user']['user_id']}, '" . mysqli_escape_string($conn,$_POST['wpq_name'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_number'] ?? '') . "', 
            '" . mysqli_escape_string($conn,$_POST['wpq_notes'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_address'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_city'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_state'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_zip'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_country'] ?? '') . "',
            '" . mysqli_escape_string($conn,$_POST['wpq_cc_id'] ?? '') . "',
            '" . date("Y-m-d",strtotime($_POST['wpq_deliverydate'] ?? null)) . "',
            '" . date("Y-m-d",strtotime($_POST['wpq_quotedate'] ?? null)) . "',
            {$_POST['wpq_user_id']}";
        $r = mysqli_query($conn, $q);
//echo $q;
        $wpq_id = mysqli_insert_id($conn);
        updateQuoteValue($wpq_id,$conn);
      } else {
        if (!isset($_POST['wpq_user_id'])) {
          $_POST['wpq_user_id'] = 0;
        }
        if (isset($_POST['wpq_name'])) {
        $q = "UPDATE wp_quotes 
          SET wpq_client_id = $client_id, 
            wpq_name = '" . mysqli_escape_string($conn,$_POST['wpq_name'] ?? '') . "', 
            wpq_number = '" . mysqli_escape_string($conn,$_POST['wpq_number'] ?? '') . "',
            wpq_address = '" . mysqli_escape_string($conn,$_POST['wpq_address'] ?? '') . "', 
            wpq_city = '" . mysqli_escape_string($conn,$_POST['wpq_city'] ?? '') . "', 
            wpq_state = '" . mysqli_escape_string($conn,$_POST['wpq_state'] ?? '') . "', 
            wpq_zip = '" . mysqli_escape_string($conn,$_POST['wpq_zip'] ?? '') . "', 
            wpq_country = '" . mysqli_escape_string($conn,$_POST['wpq_country'] ?? '') . "', 
            wpq_notes = '" . mysqli_escape_string($conn,$_POST['wpq_notes'] ?? '') . "', 
            wpq_deliverydate = '" . date("Y-m-d",strtotime($_POST['wpq_deliverydate'] ?? null)) . "', 
            wpq_quotedate = '" . date("Y-m-d",strtotime($_POST['wpq_quotedate']) ?? null) . "', 
            wpq_user_id = {$_POST['wpq_user_id']} 
          WHERE wpq_id = {$_POST['wpq_id']}";
        $r = mysqli_query($conn, $q);
        }

        $wpq_id = $_POST['wpq_id'];
        updateQuoteValue($wpq_id,$conn);
      }
//echo $q;
      if($r==true) {
        echo $wpq_id;
      } else {
        echo 'There was an error entering this quote.';
      }

    } elseif (isset($_REQUEST['type']) && $_REQUEST['type']=='wallprotex') {
      if($_POST['id']==0) {
        if($_POST['wptable']=='wp_category') {
          $q = "INSERT INTO wp_category (wpcat_name, wpcat_code, wpcat_sort,wpcat_createdate,wpcat_createdby) SELECT '{$_POST['wpcat_name']}', '{$_POST['wpcat_code']}', (SELECT wpcat_sort+1 FROM wp_category ORDER BY wpcat_sort DESC LIMIT 1), NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'categories';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_cat2') {
          $q = "INSERT INTO wp_cat2 (wpcat2_name, wpcat2_code, wpcat2_sort,wpcat2_createdate,wpcat2_createdby) 
            SELECT '" . mysqli_escape_string($conn,$_POST['wpcat2_name']) . "', '" . mysqli_escape_string($conn,$_POST['wpcat2_code']) . "', 
            (SELECT wpcat2_sort+1 FROM wp_cat2 ORDER BY wpcat2_sort DESC LIMIT 1), NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'category2';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_cat3') {
          $q = "INSERT INTO wp_cat3 (wpcat3_name, wpcat3_code, wpcat3_sort,wpcat3_createdate,wpcat3_createdby) 
            SELECT '" . mysqli_escape_string($conn,$_POST['wpcat3_name']) . "', '" . mysqli_escape_string($conn,$_POST['wpcat3_code']) . "', 
            (SELECT wpcat3_sort+1 FROM wp_cat3 ORDER BY wpcat3_sort DESC LIMIT 1), NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'category3';
          } else {
            echo $q;
          }
          
        } elseif($_POST['wptable']=='wp_series') {
          $q = "INSERT INTO wp_series (wp_name, wp_sort, wp_description, wp_variant, wp_createdate,wp_createdby) 
            SELECT '{$_POST['wp_name']}', (SELECT wp_sort+1 FROM wp_series ORDER BY wp_sort DESC LIMIT 1), '{$_POST['wp_description']}', '{$_POST['wp_variant']}', 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'series';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_widths') {
          $q = "INSERT INTO wp_widths (wpw_code, wpw_name, wpw_altname, wpw_sort, wpw_createdate,wpw_createdby) 
            SELECT '".mysqli_real_escape_string($conn,$_POST['wpw_code'])."',
              '".mysqli_real_escape_string($conn,$_POST['wpw_name'])."',
              '".mysqli_real_escape_string($conn,$_POST['wpw_altname'])."',
               (SELECT (wpw_sort+1) FROM wp_widths ORDER BY wpw_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'size';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_lengths') {
          $q = "INSERT INTO wp_lengths (wpl_code, wpl_feet, wpl_inches, wpl_sort, wpl_createdate,wpl_createdby) 
            SELECT '".mysqli_real_escape_string($conn,$_POST['wpl_code'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wpl_feet'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wpl_inches'])."', 
              (SELECT wpl_sort+1 FROM wp_lengths ORDER BY wpl_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'lengths';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_colors') {
          if(@$_POST['wpc_premium']!='on') {
            $_POST['wpc_premium']=0;
          } else {
            $_POST['wpc_premium']=1;
          }

          $file = '';
          if($_FILES['wpc_swatch']['size']>0) {
            $target_path = "../uploads/swatches/";

            $target_path = $target_path . $_FILES['wpc_swatch']['name']; 

            if(move_uploaded_file($_FILES['wpc_swatch']['tmp_name'], $target_path)) {
              $file = $_FILES['wpc_swatch']['name'];
            } else {
              echo '<br>'.$_FILES['wpc_swatch']['error'];
            }

          }
          $q = "INSERT INTO wp_colors (wpc_code, wpc_hex, wpc_swatch, wpc_name, wpc_premium, wpc_palette, wpc_notes, wpc_sort, wpc_createdate,wpc_createdby) 
            SELECT '".mysqli_real_escape_string($conn,$_POST['wpc_code'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wpc_hex'])."', 
              '$file', 
              '".mysqli_real_escape_string($conn,$_POST['wpc_name'])."', 
              '{$_POST['wpc_premium']}', 
              '".mysqli_real_escape_string($conn,$_POST['wpc_palette'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wpc_notes'])."', 
              (SELECT wpc_sort+1 FROM wp_colors ORDER BY wpc_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
          $iid = mysqli_insert_id($conn);
//echo $q;
          if($_POST['wpc_palette']!='') {
            $q = "SELECT * FROM wp_productlines_detail WHERE wppld_colorpalette LIKE '%" . $_POST['wpc_palette'] . "%'";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $palettes = explode(",",$row['wppld_colorpalette']);
                if(in_array($_POST['wpc_palette'], $palettes)) {
                  $q = "UPDATE wp_productlines_detail SET wppld_colors = CONCAT(wppld_colors,',',$iid) WHERE wppld_id = {$row['wppld_id']}";
                  $r2 = mysqli_query($conn,$q);
                }
              }
            }
          }
          if($r==true) {
            echo 'colors';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_hardware') {
          $q = "INSERT INTO wp_hardware (wph_code, wph_name, wph_sort, wph_createdate,wph_createdby) 
            SELECT '".mysqli_real_escape_string($conn,$_POST['wph_code'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wph_name'])."', 
              (SELECT wph_sort+1 FROM wp_hardware ORDER BY wph_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'hardware';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_kits') {
          $q = "INSERT INTO wp_kits (wpk_wp_id, wpk_name, wpk_sort, wpk_createdate, wpk_createdby) 
            SELECT {$_POST['wp_id']}, 
              '".mysqli_real_escape_string($conn,$_POST['wpk_name'])."', 
              (SELECT wpk_sort+1 FROM wp_kits ORDER BY wpk_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'kits';
          } else {
            echo $q;
          }
          
        } elseif($_POST['wptable']=='wp_productlines') {
          $q = "INSERT INTO wp_productlines (wppl_wp_id, wppl_wpcat_id, wppl_wpcat2_id, wppl_wpcat3_id,wppl_wpw_id, wppl_name, wppl_description, wppl_cost, wppl_sort, wppl_createdate,wppl_createdby) 
            SELECT '{$_POST['wp_id']}', '{$_POST['wpcat_id']}', '{$_POST['wpcat2_id']}', '{$_POST['wpcat3_id']}', '{$_POST['wpw_id']}', 
              '".mysqli_real_escape_string($conn,$_POST['wppl_name'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wppl_description'])."', 
              '".mysqli_real_escape_string($conn,$_POST['wppl_cost'])."', 
              (SELECT wppl_sort+1 FROM wp_productlines ORDER BY wppl_sort DESC LIMIT 1), 
            NOW(), {$_SESSION['user']['user_id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'productlines';
          } else {
            echo $q;
          }
          
        }
      } else {
        if($_POST['wptable']=='wp_category') {
          $q = "UPDATE wp_category SET wpcat_name = '" . mysqli_real_escape_string($conn,$_POST['wpcat_name']) . "', wpcat_code = '" . mysqli_real_escape_string($conn,$_POST['wpcat_code']) . "' WHERE wpcat_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'categories';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_cat2') {
          $q = "UPDATE wp_cat2 SET wpcat2_name = '" . mysqli_real_escape_string($conn,$_POST['wpcat2_name']) . "', 
            wpcat2_code = '" . mysqli_real_escape_string($conn,$_POST['wpcat2_code']) . "' WHERE wpcat2_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'category2';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_cat3') {
          $q = "UPDATE wp_cat3 SET wpcat3_name = '" . mysqli_real_escape_string($conn,$_POST['wpcat3_name']) . "', 
            wpcat3_code = '" . mysqli_real_escape_string($conn,$_POST['wpcat3_code']) . "' WHERE wpcat3_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'category3';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_series') {
          $q = "UPDATE wp_series SET wp_name = '" . mysqli_real_escape_string($conn,$_POST['wp_name']) . "', wp_description = '" . mysqli_real_escape_string($conn,$_POST['wp_description']) . "',
            wp_variant = '" . mysqli_real_escape_string($conn,$_POST['wp_variant']) . "' WHERE wp_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'series';
          } else {
            echo $q;
          }
          
        } elseif($_POST['wptable']=='wp_widths') {
          $q = "UPDATE wp_widths SET wpw_code = '" . mysqli_real_escape_string($conn,$_POST['wpw_code']) . "', wpw_name = '" . mysqli_real_escape_string($conn,$_POST['wpw_name']) . "',
            wpw_altname = '" . mysqli_real_escape_string($conn,$_POST['wpw_altname']) . "' WHERE wpw_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'series';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_lengths') {
          $q = "UPDATE wp_lengths SET wpl_code = '" . mysqli_real_escape_string($conn,$_POST['wpl_code']) . "', wpl_feet = '" . mysqli_real_escape_string($conn,$_POST['wpl_feet']) . "', wpl_inches = '" . mysqli_real_escape_string($conn,$_POST['wpl_inches']) . "' WHERE wpl_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'lengths';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_colors') {
//var_dump($_POST);
          if(@$_POST['wpc_premium']!="on") {
            $_POST['wpc_premium'] = 0;
          } else {
            $_POST['wpc_premium'] = 1;
          }

          $file = '';

          if($_FILES['wpc_swatch']['size']>0) {
            $target_path = "../uploads/swatches/";

            $target_path = $target_path . $_FILES['wpc_swatch']['name']; 

            if(move_uploaded_file($_FILES['wpc_swatch']['tmp_name'], $target_path)) {
              $file = $_FILES['wpc_swatch']['name'];
            } else {
              echo '<br>'.$_FILES['wpc_swatch']['error'];
            }
          }
          $hex = $_POST['wpc_hex'];
          if(@$file!='') {
            $hex = '';
          }
          if($_POST['wpc_hex']!='') {
            $file = '';
          }

          $q = "UPDATE wp_colors 
            SET wpc_code = '" . mysqli_real_escape_string($conn,$_POST['wpc_code']) . "', 
              wpc_hex = '$hex', 
              wpc_swatch = '$file', 
              wpc_name = '" . mysqli_real_escape_string($conn,$_POST['wpc_name']) . "', 
              wpc_premium = '" . mysqli_real_escape_string($conn,$_POST['wpc_premium']) . "', 
              wpc_palette = '" . mysqli_real_escape_string($conn,$_POST['wpc_palette']) . "',
              wpc_notes = '" . mysqli_real_escape_string($conn,$_POST['wpc_notes']) . "' 
            WHERE wpc_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
          $iid = mysqli_insert_id($conn);
//echo $q;
          if($_POST['wpc_palette']!='') {
            $q = "SELECT * FROM wp_productlines_detail WHERE wppld_colorpalette LIKE '%" . $_POST['wpc_palette'] . "%'";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $palettes = explode(",",$row['wppld_colorpalette']);
                if(in_array($_POST['wpc_palette'], $palettes)) {
                  $q = "UPDATE wp_productlines_detail SET wppld_colors = CONCAT(wppld_colors,',',{$_POST['id']}) WHERE wppld_id = {$row['wppld_id']}";
                  $r2 = mysqli_query($conn,$q);
                }
              }
            }
          }
          if($r==true) {
            echo 'colors';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_hardware') {
          $q = "UPDATE wp_hardware SET wph_code = '" . mysqli_real_escape_string($conn,$_POST['wph_code']) . "', wph_name = '" . mysqli_real_escape_string($conn,$_POST['wph_name']) . "' WHERE wph_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'hardware';
          } else {
            echo $q;
          }
        } elseif($_POST['wptable']=='wp_kits') {
          $q = "UPDATE wp_kits SET wpk_name = '" . mysqli_real_escape_string($conn,$_POST['wpk_name']) . "' WHERE wpk_id = {$_POST['id']}";
          $r = mysqli_query($conn, $q);
//echo $q;
          if($r===true) {
            echo 'kits';
          } else {
            echo $q;
          }
          
        }
      }      
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='wp-series-color') {
        $val = '';
        foreach ($_POST['wpd_colors'] as $k => $v) {
          $val .= $v.',';
        }
        $val = substr($val, 0, strlen($val)-1);

        $q = "SELECT * FROM wp_productlines_detail WHERE wppld_wppl_id = {$_GET['id']}";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $q = "UPDATE wp_productlines_detail SET wppld_colors = '$val' WHERE wppld_wppl_id = {$_GET['id']}";
        } else {
          $q = "INSERT INTO wp_productlines_detail (wppld_colors,wppld_wppl_id) SELECT '$val', {$_GET['id']}";
        }
//echo $q;
        $r2 = mysqli_query($conn,$q);
        if($r2===true) {
          echo 'Color';
        }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='wp-series-width') {
        $val = '';
        foreach ($_POST['wpd_widths'] as $k => $v) {
          $val .= $v.',';
        }
        $val = substr($val, 0, strlen($val)-1);

        $q = "SELECT * FROM wp_series_detail WHERE wpd_wp_id = {$_GET['id']}";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $q = "UPDATE wp_series_detail SET wpd_widths = '$val' WHERE wpd_wp_id = {$_GET['id']}";
        } else {
          $q = "INSERT INTO wp_series_detail (wpd_widths,wpd_wp_id) SELECT '$val', {$_GET['id']}";
        }
        $r = mysqli_query($conn,$q);
        if($r===true) {
          echo 'Width';
        }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='wp-series-length') {
      $val = '';
      foreach ($_POST['wpd_lengths'] as $k => $v) {
        $val .= $v.',';
      }
      $val = substr($val, 0, strlen($val)-1);

      $q = "SELECT * FROM wp_productlines_detail WHERE wppld_wppl_id = {$_GET['id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $q = "UPDATE wp_productlines_detail SET wppld_lengths = '$val' WHERE wppld_wppl_id = {$_GET['id']}";
      } else {
        $q = "INSERT INTO wp_productlines_detail (wppld_lengths,wppld_wppl_id) SELECT '$val', {$_GET['id']}";
      }
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo 'Length';
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='wp-series-hardware') {
      $val = '';
      foreach ($_POST['wpd_hardware'] as $k => $v) {
        $val .= $v.',';
      }
      $val = substr($val, 0, strlen($val)-1);

      $q = "SELECT * FROM wp_productlines_detail WHERE wppld_wppl_id = {$_GET['id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $q = "UPDATE wp_productlines_detail SET wppld_hardware = '$val' WHERE wppld_wppl_id = {$_GET['id']}";
      } else {
        $q = "INSERT INTO wp_productlines_detail (wppld_hardware,wppld_wppl_id) SELECT '$val', {$_GET['id']}";
      }
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo 'Hardware';
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='wp-quote-item') {
      $topqty = isset($_POST['wpqi_quantity'])?$_POST['wpqi_quantity']:1;
      $proj = 0;
      $q = "SELECT * FROM wp_projects WHERE wpp_wpq_id = {$_POST['wpq_id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $row = mysqli_fetch_assoc($r);
        $proj = $row['wpp_id'];
      }

      $q = "SELECT wpqi_sort FROM wp_quote_items WHERE wpqi_wpq_id = {$_POST['wpq_id']} ORDER BY wpqi_sort DESC LIMIT 1";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $row = mysqli_fetch_assoc($r);
        $sort = $row['wpqi_sort'];
      } else {
        $sort = 0;
      }

      if($_POST['item-type'][0]=="kits") {
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_quantity, wpqi_sort) SELECT {$_POST['wpq_id']}, 0, {$_POST['wpk_id']}, $topqty, $sort";
        $r = mysqli_query($conn,$q);
        $wpqiid = mysqli_insert_id($conn);
//echo $q;
        if($proj >0) {
          $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) SELECT $proj, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_id = $wpqiid";
          $r = mysqli_query($conn,$q);
        }

        $q = "SELECT * FROM wp_kit_assign LEFT OUTER JOIN wp_productlines ON wppl_id = wpka_wppl_id WHERE wpka_wpk_id = {$_POST['wpk_id']}";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            if($row['wpka_wppl_id']>0) {
              $qty = $topqty*$row['wpka_quantity'];
              $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_cost, wpqi_markup, wpqi_sort) SELECT {$_POST['wpq_id']}, {$row['wpka_wppl_id']}, {$_POST['wpk_id']}, $wpqiid, $qty, {$row['wppl_cost']}, {$row['wppl_markup']}, $sort";
              $r2 = mysqli_query($conn,$q);
              $iid = mysqli_insert_id($conn);

              if($proj >0) {
                $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) SELECT $proj, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_id = $iid";
                $rr = mysqli_query($conn,$q);
              }

            } elseif($row['wpka_wpk_id2']>0) {
//              $qty = $qty*$row['wpka_quantity'];
              $qty = 0;
              $q = "SELECT * FROM wp_kit_assign JOIN wp_productlines ON wppl_id = wpka_wppl_id WHERE wpka_wpk_id = {$row['wpka_wpk_id2']} AND wpka_wppl_id > 0";
              $r3 = mysqli_query($conn,$q);
//echo $row['wpka_wpk_id2'].' - '.$q.'<br>';

              $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_sort) SELECT {$_POST['wpq_id']}, 0, {$row['wpka_wpk_id2']}, $wpqiid, $qty, $sort";
              $r5 = mysqli_query($conn,$q);
              $wpqiid2 = mysqli_insert_id($conn);
              if($proj >0) {
                $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) SELECT $proj, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_id = $wpqiid2";
                $rr = mysqli_query($conn,$q);
              }


              if(mysqli_num_rows($r3)>0) {
                while($row2 = mysqli_fetch_assoc($r3)) {
                  $qty = $topqty*$row2['wpka_quantity'];
                  $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_cost, wpqi_markup, wpqi_sort) 
                    SELECT {$_POST['wpq_id']}, {$row2['wpka_wppl_id']}, {$row['wpka_wpk_id2']}, $wpqiid2, $qty, {$row2['wppl_cost']}, {$row2['wppl_markup']}, $sort";
                  $r4 = mysqli_query($conn,$q);
                  $iid = mysqli_insert_id($conn);

                  if($proj >0) {
                    $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) SELECT $proj, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_id = $iid";
                    $rr = mysqli_query($conn,$q);
                  }

                }
              }
            }
          }
        }
        updateQuoteValue($_POST['wpq_id'],$conn);

        if($r2===true) {
          echo 1;
        }

      } elseif($_POST['item-type'][0]=="prod") {
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_quantity, wpqi_cost, wpqi_markup, wpqi_sort) 
          SELECT {$_POST['wpq_id']}, {$_POST['wppl_id']}, 0, $topqty, wppl_cost, wppl_markup, $sort
          FROM wp_productlines
          WHERE wppl_id = {$_POST['wppl_id']}";
        $r = mysqli_query($conn,$q);
        $wpqiid = mysqli_insert_id($conn);
//echo $q;
        if($proj >0) {
          $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) SELECT $proj, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_id = $wpqiid";
          $r = mysqli_query($conn,$q);
        }

        if($r===true) {
          echo 1;
        }
        updateQuoteValue($_POST['wpq_id'],$conn);
      } elseif($_POST['item-type'][0]=="custom") {
        $markup = $_POST['custom-sales-price'] / $_POST['custom-cost'] * 100;
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_quantity, wpqi_cost, wpqi_markup, wpqi_sort, wpqi_notes) 
          SELECT {$_POST['wpq_id']}, -1, 0, $topqty, {$_POST['custom-cost']}, $markup, $sort, '{$_POST['custom-name']}'";
        $r = mysqli_query($conn,$q);
        $wpqiid = mysqli_insert_id($conn);

        if($proj >0) {
          $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) 
            SELECT $proj, wpqi_wppl_id, wpqi_id 
            FROM wp_quote_items 
            WHERE wpqi_id = $wpqiid";
//echo $q;
          $r = mysqli_query($conn,$q);
        }

        updateQuoteValue($_POST['wpq_id'],$conn);
        if($r===true) {
          echo 1;
        }
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='coloroption') {
      $q = "UPDATE wp_quote_items SET wpqi_wpc_id = {$_POST['val']} WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='lengthoption') {
      $q = "UPDATE wp_quote_items SET wpqi_wpl_id = {$_POST['val']} WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='hardwareoption') {
      $q = "UPDATE wp_quote_items SET wpqi_wph_id = {$_POST['val']} WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    }  elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='widthoption') {
      $q = "UPDATE wp_quote_items SET wpqi_wpw_id = {$_POST['val']} WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quotecharge') {
      if($_POST['field'] == 'wpq_handling_ah' || $_POST['field'] == 'wpq_handling_lp' || $_POST['field'] == 'wpq_handling_lp_res') {
/*
        if($_POST['field']=='wpq_handling_lp') {
          $amt = $_POST['val']*82.50;
        } elseif($_POST['field']=='wpq_handling_lp_res') {
          $amt = $_POST['val']*40.25;
        } else {
          $amt = $_POST['val']*8.00;
        }
*/
        if($_POST['field']=='wpq_handling_lp') {
          $amt = $_POST['val']*90.00;
        } elseif($_POST['field']=='wpq_handling_lp_res') {
          $amt = $_POST['val']*40.25;
        } else {
          $amt = $_POST['val']*14.80;
        }

        $q = "UPDATE wp_quotes SET {$_POST['field']} = '{$_POST['val']}', {$_POST['field']}_amt = $amt WHERE wpq_id = {$_POST['id']}";
      } else {
        $q = "UPDATE wp_quotes SET {$_POST['field']} = '{$_POST['val']}' WHERE wpq_id = {$_POST['id']}";
      }
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='kititemdisplay') {
      $q = "UPDATE wp_kit_assign 
        SET wpka_display = {$_POST['val']},
          wpka_quantity = {$_POST['qty']},
          wpka_wpl_id = {$_POST['len']}
        WHERE wpka_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quoteitemnotes') {
      $q = "UPDATE wp_quote_items SET wpqi_notes = '" . mysqli_escape_string($conn,$_POST['val']) . "' WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quoteitemdisplay') {
      $q = "UPDATE wp_quotes SET wpq_itemize = {$_POST['itemize']}, wpq_retaileach = {$_POST['retaileach']}, wpq_discounteach = {$_POST['discounteach']}, wpq_retailtotal = {$_POST['retailtotal']}, 
        wpq_discounttotal = {$_POST['discounttotal']}, wpq_additionaldiscount = {$_POST['additionaldiscount']}, wpq_showlabor = {$_POST['labor']}, wpq_showlaboramount = {$_POST['laboramount']}, 
        wpq_chargeminimum = {$_POST['chargeminimum']}, wpq_displayminimum = {$_POST['displayminimum']} , wpq_expandedforms = {$_POST['expandedform']} , wpq_expandedformsproducts = {$_POST['expandedformproducts']} 
        WHERE wpq_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='invoicedisplay') {
      $q = "UPDATE wp_projects SET wpp_displayprices = {$_POST['prices']}, wpp_additionaldiscount = {$_POST['additionaldiscount']}, wpp_displayshipping = {$_POST['shipping']} 
        WHERE wpp_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='colorpremium') {
      $q = "UPDATE wp_quote_items SET wpqi_premium = {$_POST['val']} WHERE wpqi_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        updateQuoteValue($_POST['id'],$conn);
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='colorpremiumcharge') {
      $q = "UPDATE wp_options SET option_valuedec = {$_POST['val']} WHERE option_name = 'premium color upcharge'";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='selectpalette') {
      $q = "SELECT * FROM wp_productlines_detail WHERE wppld_wppl_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $q = "UPDATE wp_productlines_detail SET wppld_colors = '{$_POST['colors']}', wppld_colorpalette = '{$_POST['val']}' WHERE wppld_wppl_id = {$_POST['id']}";
      } else {
        $q = "INSERT INTO wp_productlines_detail (wppld_colors,wppld_colorpalette,wppld_wppl_id) SELECT '{$_POST['colors']}', '{$_POST['val']}', {$_POST['id']}";
      }
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='verify') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $id = explode(",", $_POST['id']);
      foreach ($id as $k => $v) {
        $q = "UPDATE wp_project_picklist SET wpppl_verifydate = {$_POST['val']}, wpppl_verifiedby = $u WHERE wpppl_id = $v";
        $r = mysqli_query($conn,$q);
      }
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='ok') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $id = explode(",", $_POST['id']);
      foreach ($id as $k => $v) {
        $q = "UPDATE wp_project_picklist SET wpppl_okdate = {$_POST['val']}, wpppl_okby = $u WHERE wpppl_id = $v";
        $r = mysqli_query($conn,$q);
      }

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='picked') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $id = explode(",", $_POST['id']);
      foreach ($id as $k => $v) {
        $q = "UPDATE wp_project_picklist SET wpppl_pickdate = {$_POST['val']}, wpppl_pickedby = $u WHERE wpppl_id = $v";
        $r = mysqli_query($conn,$q);
      }

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='showonquote') {
      $q = "UPDATE wp_productlines SET {$_POST['field']} = {$_POST['val']} WHERE wppl_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='po_wo') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $q = "UPDATE wp_project_picklist SET wpppl_wo_po_number = '" . mysqli_escape_string($conn,$_POST['val']) . "' WHERE wpppl_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='estdelivery') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $d = date("Y-m-d",strtotime($_POST['val']));
      $q = "UPDATE wp_project_picklist SET wpppl_estdeliverydate = '$d' WHERE wpppl_id IN ({$_POST['id']})";
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='shipdate') {
      if($_POST['val'] == 'NULL') {
        $u = 0;
      } else {
        $u = $_SESSION['user']['user_id'];
      }
      $d = date("Y-m-d",strtotime($_POST['val']));
      $q = "UPDATE wp_project_picklist SET wpppl_shipdate = '$d' WHERE wpppl_id IN ({$_POST['id']})";
      $r = mysqli_query($conn,$q);
//echo $q;
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='addcontact') {
      if($_POST['cc_id']==0) {
        $q = "INSERT INTO clientcontacts (cc_client_id,cc_cl_id,cc_contactname, cc_contacttitle, cc_contactphone, cc_contactemail, cc_contactnotes, cc_contactfields, cc_updatedby,cc_updatedate)
          SELECT {$_POST['client_id']}, '{$_POST['cc_cl_id']}', '" . mysqli_escape_string($conn,$_POST['cc_contactname']) . "','" . mysqli_escape_string($conn,$_POST['cc_contacttitle']) . "',
            '" . mysqli_escape_string($conn,$_POST['cc_contactphone']) . "','" . mysqli_escape_string($conn,$_POST['cc_contactemail']) . "',
            '" . mysqli_escape_string($conn,$_POST['cc_contactnotes']) . "','" . mysqli_escape_string($conn,$_REQUEST['customstring']) . "', {$_SESSION['user']['user_id']}, NOW()";
        $r = mysqli_query($conn,$q);
      } else {
        $q = "UPDATE clientcontacts
          SET cc_contactname = '" . mysqli_escape_string($conn,$_POST['cc_contactname']) . "',
            cc_contacttitle = '" . mysqli_escape_string($conn,$_POST['cc_contacttitle']) . "',
            cc_cl_id = '" . $_POST['cc_cl_id'] . "',
            cc_contactemail = '" . mysqli_escape_string($conn,$_POST['cc_contactemail']) . "',
            cc_contactphone = '" . mysqli_escape_string($conn,$_POST['cc_contactphone']) . "',
            cc_contactnotes = '" . mysqli_escape_string($conn,$_POST['cc_contactnotes']) . "',
            cc_contactfields = '" . mysqli_escape_string($conn,$_REQUEST['customstring']) . "',
            cc_updatedby = {$_SESSION['user']['user_id']}, 
            cc_updatedate = NOW()
          WHERE cc_id = {$_POST['cc_id']}";
        $r = mysqli_query($conn,$q);
      }
//echo $q;
      if(@$r===true) {
        echo "";
      } else {
        echo "Looks like there was an issue with the database...";
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='dieprofile') {
      $q = "UPDATE dies SET die_profile = '".mysqli_escape_string($conn,$_POST['val'])."' WHERE die_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='completebox') {
      $q = "UPDATE orders SET order_boxescomplete = order_boxescomplete+1 WHERE order_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='action-types') {
//print_r($_REQUEST);
      $d = json_decode($_POST['v']);
      foreach ($d as $k => $v) {
        if(isset($v->id) && $v->val!='') {
          if($v->id>0) {
            $q = "UPDATE wp_leads_action_types SET action_title = '".mysqli_escape_string($conn,$v->val)."' WHERE action_id = {$v->id}";
          } else {
            $q = "INSERT INTO wp_leads_action_types (action_title) SELECT '".mysqli_escape_string($conn,$v->val)."'";
          }
          $r = mysqli_query($conn,$q);
        }
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='note-types') {
//print_r($_REQUEST);
      $d = json_decode($_POST['v']);
      foreach ($d as $k => $v) {
        if(isset($v->id) && $v->val!='') {
          if($v->id>0) {
            $q = "UPDATE wp_leads_note_types SET lnt_title = '".mysqli_escape_string($conn,$v->val)."' WHERE lnt_id = {$v->id}";
          } else {
            $q = "INSERT INTO wp_leads_note_types (lnt_title) SELECT '".mysqli_escape_string($conn,$v->val)."'";
          }
          $r = mysqli_query($conn,$q);
        }
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='createorder') {
//print_r($_REQUEST);

      $totlbs = ceil($_REQUEST['ptwtot']*$_REQUEST['order_quantity']/1000*2.205);

      $tothr = $totlbs / $_REQUEST['lbshr'];
      //$hours = round($tothr+$_REQUEST['quote_setup'],2);  // 2020-06-18 remove set up hours from orders table.  only to be used later when scheduling.
      $hours = round($tothr,2);
      $totft = $_REQUEST['length'] / 12 * $_REQUEST['order_quantity'];
      $qty = 0;
      $q = "SELECT * 
        FROM quoteextras 
        JOIN partdetails ON pd_qd_id = qe_id
        WHERE pd_part_id = {$_REQUEST['part_id']}
        AND pd_box > 0
        LIMIT 1";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qty = $totft / $row['qe_unitperunit'];
        }
      }
      $q = "INSERT INTO orders (order_part_id, order_quantity, order_deliverydate, order_ponumber, order_wonumber, order_salesordernumber, order_hours, order_saleprice, order_boxes, order_createdby, order_createdate) 
        SELECT '".mysqli_escape_string($conn,$_REQUEST['part_id'])."',
          '".mysqli_escape_string($conn,$_REQUEST['order_quantity'])."', 
          '".mysqli_escape_string($conn,date("Y-m-d",strtotime($_REQUEST['order_deliverydate'])))."', 
          '".mysqli_escape_string($conn,$_REQUEST['order_ponumber'])."', 
          '".mysqli_escape_string($conn,$_REQUEST['order_wonumber'])."', 
          '".mysqli_escape_string($conn,$_REQUEST['order_salesordernumber'])."', 
          $hours, 
          '{$_REQUEST['order_saleprice']}', 
          $qty,
          '{$_SESSION['user']['user_id']}', 
          NOW()";
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo mysqli_insert_id($conn);
      } else {
        echo $q;
      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='adjustsched') {
      /*
        if adjustment == resize
        - get number of hours
        - get first job
        - calc new end time (calc_schedule_end)
        - update first job
        - get all subsequent jobs
        - if start time is now after previous end time, repeat cycle
        - if start time is after current end time, break
      */

      /*
        if adjustment == sort
        - get re-sorted job
          - if switching lines: 
            - update line_id
            - get new start time?
            - calc new end time (calc_schedule_end)
            - get all subsequent jobs on line
            - if start time is now after previous end time, repeat cycle
            - if start time is after current end time, break
          - if same line:
            - get new start time
            - calc new end time (calc_schedule_end)
            - get all subsequent jobs on line (after job start time)
            - if start time is now after previous end time, repeat cycle
            - if start time is after current end time, break
      */

      if($_REQUEST['adjustmentType'] == 'resize') {
        $q = "SELECT * 
          FROM schedule
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          WHERE sched_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $original = mysqli_fetch_assoc($r);
        }

        $first_job = $_REQUEST['id'];
        $start_time = date("Y-m-d H:00:00", strtotime($original['sched_starttime']) + $_REQUEST['hours']*60*60);
        $endtime = calc_schedule_end($start_time,$_REQUEST['hours'],$_REQUEST['id'],$conn);

        // update original job affected
        $q = "UPDATE schedule SET sched_starttime = '$start_time', sched_endtime = '$endtime' WHERE sched_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);

        // find/update all other subsequent jobs - only if hours > 0?
        if($_REQUEST['hours'] > 0) {  // don't adjust anything if we're dragging jobs forward
          $q = "SELECT * FROM schedule WHERE sched_line_id = {$original['sched_line_id']} AND sched_starttime >= '{$original['sched_starttime']}' AND sched_id <> {$_REQUEST['id']}";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($sched = mysqli_fetch_assoc($r)) {
              if($sched['sched_starttime'] < $endtime) {
//echo $sched['sched_id'].'<br>';
                $start_time = date("Y-m-d H:00:00", strtotime($sched['sched_starttime'])*1 + $_REQUEST['hours']*60*60);
                $endtime = calc_schedule_end($start_time,$_REQUEST['hours'],$sched['sched_id'],$conn);
                $q = "UPDATE schedule SET sched_starttime = '$start_time', sched_endtime = '$endtime' WHERE sched_id = {$sched['sched_id']}";
                $rr = mysqli_query($conn,$q);
              } else {
                break;
              }
            }
          }
        } else {  // we're moving them up and need to see if the adjacent jobs were from the same die
          $q = "SELECT * 
            FROM schedule 
            JOIN orders ON order_id = sched_order_id
            JOIN parts ON part_id = order_part_id
            JOIN quotes ON quote_id = part_quote_id
            JOIN dies ON die_id = quote_die_id
            WHERE sched_line_id = {$original['sched_line_id']} 
            AND sched_starttime > '{$original['sched_starttime']}' 
            AND sched_id <> {$_REQUEST['id']} 
            AND die_id = {$original['die_id']}";
          $r = mysqli_query($conn,$q);
//echo $q;
          if(mysqli_num_rows($r)>0) {
            $prev_end = $endtime;
            while($sched = mysqli_fetch_assoc($r)) {
              //if($sched['sched_starttime'] < $endtime) {
                $start_time = date("Y-m-d H:00:00", strtotime($sched['sched_starttime'])*1 + $_REQUEST['hours']*60*60);
                $endtime = calc_schedule_end($prev_end,$_REQUEST['hours'],$sched['sched_id'],$conn);
                $q = "UPDATE schedule SET sched_starttime = '$prev_end', sched_endtime = '$endtime' WHERE sched_id = {$sched['sched_id']}";
                $rr = mysqli_query($conn,$q);
                $prev_end = $endtime;
              //} else {
              //  break;
              //}
            }
          }

        }
      } elseif($_REQUEST['adjustmentType'] == 'sort') {
//print_r($_REQUEST);
        $q = "SELECT * 
          FROM schedule
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          WHERE sched_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $original = mysqli_fetch_assoc($r);
        }

        $endtime = calc_schedule_end($_REQUEST['start'],$_REQUEST['hours'],$_REQUEST['id'],$conn);

        $start_time_orig = date("Y-m-d H:00:00", strtotime($_REQUEST['start']));
        $q = "UPDATE schedule 
          SET sched_line_id = {$_REQUEST['newLine']}, 
            sched_starttime = '$start_time_orig',
            sched_endtime = '$endtime'
            WHERE sched_id = {$_REQUEST['id']}";
        $r = mysqli_query($conn,$q);

        $prev_end = $endtime;

        
        if($_REQUEST['newLine'] != $_REQUEST['prevLine']) {
          /*
           - if newline != oldline
              - search for jobs on same die on old line starting after the origEnd
              - if found, move to the new line along with original
              - once finished, use start_time to find any others on newLine that would have been affected and start them all after endtime
          */          

          $q = "SELECT * 
            FROM schedule 
            JOIN orders ON order_id = sched_order_id
            JOIN parts ON part_id = order_part_id
            JOIN quotes ON quote_id = part_quote_id
            JOIN dies ON die_id = quote_die_id
            WHERE sched_line_id = {$_REQUEST['prevLine']} 
            AND sched_starttime >= '".date("Y-m-d H:i:00",strtotime($_REQUEST['origEnd']))."' 
            AND sched_id <> {$_REQUEST['id']} 
            AND die_id = {$original['die_id']}";
          $r = mysqli_query($conn,$q);
//echo $q;
          if(mysqli_num_rows($r)>0) {
            while($sched = mysqli_fetch_assoc($r)) {
              $start_time = date("Y-m-d H:00:00", strtotime($sched['sched_starttime'])*1 + $_REQUEST['hours']*60*60);
              $endtime = calc_schedule_end($prev_end,$_REQUEST['hours'],$sched['sched_id'],$conn);
              $q = "UPDATE schedule SET sched_starttime = '$prev_end', sched_endtime = '$endtime', sched_line_id = {$_REQUEST['newLine']} WHERE sched_id = {$sched['sched_id']}";
              $rr = mysqli_query($conn,$q);
              $prev_end = $endtime;
            }
          }

        } // if($_REQUEST['newLine'] != $_REQUEST['prevLine']) {

        $q = "SELECT *
            FROM schedule 
            JOIN orders ON order_id = sched_order_id
            JOIN parts ON part_id = order_part_id
            JOIN quotes ON quote_id = part_quote_id
            JOIN dies ON die_id = quote_die_id 
            WHERE sched_line_id = {$_REQUEST['newLine']} 
            AND sched_starttime >= '$start_time_orig' 
            AND sched_id <> {$_REQUEST['id']} 
            AND die_id <> {$original['die_id']}";
//echo $q;
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($sched = mysqli_fetch_assoc($r)) {
            if($sched['sched_starttime'] < $endtime) {
              $endtime = calc_schedule_end($prev_end,$_REQUEST['hours'],$sched['sched_id'],$conn);
              $q = "UPDATE schedule SET sched_starttime = '$prev_end', sched_endtime = '$endtime' WHERE sched_id = {$sched['sched_id']}";
              $rr = mysqli_query($conn,$q);
            } else {
              break;
            }
          }
        }

      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='schedorder') {
//print_r($_REQUEST);
      $startafter = $_REQUEST['date'];
      $q = "SELECT * FROM schedule WHERE sched_line_id = {$_REQUEST['line']} AND '{$_REQUEST['date']}' BETWEEN sched_starttime AND sched_endtime ORDER BY sched_endtime DESC LIMIT 1";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $sched = mysqli_fetch_assoc($r);
        $startafter = $sched['sched_endtime'];
      }
//echo $startafter;
      $endtime = calc_schedule_end($startafter,$_REQUEST['length'],false,$conn);  // 

      if(@$_REQUEST['schedid'] == '') {

        $q = "INSERT INTO schedule (sched_order_id, sched_line_id, sched_starttime, sched_endtime, sched_origendtime, sched_createdby, sched_createdate) 
          SELECT '".mysqli_escape_string($conn,$_REQUEST['orderid'])."',
            '".mysqli_escape_string($conn,$_REQUEST['line'])."', 
            '".mysqli_escape_string($conn,date("Y-m-d H:i:00",strtotime($startafter)))."',
            '".mysqli_escape_string($conn,date("Y-m-d H:i:00",strtotime($endtime)))."',
            '".mysqli_escape_string($conn,date("Y-m-d H:i:00",strtotime($endtime)))."',
            '{$_SESSION['user']['user_id']}', 
            NOW()";
        $rr = mysqli_query($conn,$q);

        if($rr===true) {
          $schedid = mysqli_insert_id($conn);
          display_schedule_details($schedid,$conn,$hours,'edit',1);
        } else {
          echo $q;
        }

      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='schednext') {
      $q = "SELECT * FROM schedule WHERE sched_id = {$_REQUEST['schedid']}";
      $r = mysqli_query($conn,$q);

      $row = mysqli_fetch_assoc($r);
      $date = $row['sched_endtime'];

      $endtime = calc_schedule_end($date,$_REQUEST['hours'],false,$conn);

      $q = "INSERT INTO schedule 
          (sched_order_id, sched_line_id, sched_equip, sched_setup, sched_starttime, sched_endtime, sched_origendtime, sched_createdby, sched_createdate) 
        SELECT {$_REQUEST['orderid']},
          sched_line_id,
          sched_equip,
          0,
          sched_endtime,
          '".mysqli_escape_string($conn,date("Y-m-d H:i:00",strtotime($endtime)))."',
          '".mysqli_escape_string($conn,date("Y-m-d H:i:00",strtotime($endtime)))."',
          '{$_SESSION['user']['user_id']}', 
          NOW()
        FROM schedule
        WHERE sched_id = {$_REQUEST['schedid']}";
//echo $q;

      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo mysqli_insert_id($conn);
      } else {
        echo $q;
      }

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='saveschedequip') {
//print_r($_REQUEST);
      $startdate = date("Y-m-d",strtotime($_REQUEST['date'])).' '.$_REQUEST['time'].':00:00';
//echo $startdate;
//echo 'setup: '.$_REQUEST['setup'].','.$_REQUEST['sched_setup'];
      if(@$_REQUEST['sched_setup'] && $_REQUEST['sched_setup']==1) {
        $setup = 1;
        $hours = $_REQUEST['hours']+$_REQUEST['setup'];
      } else {
        $setup = 0;
        $hours = $_REQUEST['hours'];
      }
      $endtime = calc_schedule_end($startdate,$hours,false,$conn);
      $q = "UPDATE schedule SET sched_equip = '".mysqli_escape_string($conn,$_REQUEST['val'])."', sched_starttime = '$startdate', sched_endtime = '$endtime', sched_setup = '$setup' WHERE sched_id = {$_REQUEST['id']}";
//echo $q;
      $r = mysqli_query($conn,$q);

      if(isset($_REQUEST['others']) && is_array($_REQUEST['others']) && sizeof($_REQUEST['others'])>0) {
        foreach ($_REQUEST['others'] as $k => $v) {
          $q = "SELECT * FROM orders WHERE order_id = $v";
          $rr = mysqli_query($conn,$q);
          $o = mysqli_fetch_assoc($rr);

          $starttime = $endtime;
          $endtime = calc_schedule_end($starttime,$o['order_hours'],false,$conn);
          $qq = "INSERT INTO schedule (sched_order_id, sched_line_id, sched_equip, sched_setup, sched_starttime, sched_endtime, sched_origendtime, sched_createdby, sched_createdate)
            SELECT $v, sched_line_id, sched_equip, 0, '$starttime', '$endtime', '$endtime', {$_SESSION['user']['user_id']}, NOW()
            FROM schedule
            WHERE sched_id = {$_REQUEST['id']}";
//echo $qq;
          $rr = mysqli_query($conn,$qq);
        }
      }

      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='lengthonquoteform') {
//print_r($_REQUEST);
      
      $q = "UPDATE quotelengths SET ql_quoteform = '{$_REQUEST['checked']}' WHERE ql_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo 1;
      } else {
        echo $q;
      }


    }  // type

  }     // save

  if(isset($_REQUEST['action']) && $_REQUEST['action']=='get') {
    if(isset($_REQUEST['type']) && $_REQUEST['type']=='productsbyseries') {
      $q = "SELECT * 
        FROM wp_productlines
        JOIN wp_category ON wpcat_id = wppl_wpcat_id
        JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
        JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
        JOIN wp_widths ON wpw_id = wppl_wpw_id
        WHERE wppl_wp_id = {$_POST['wp_id']}
        AND wppl_deletedate IS NULL";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wppl_id" class="form-control">';
        while($row = mysqli_fetch_assoc($r)) {
          $ret .= '<option value="' . $row['wppl_id'] . '">' . $row['wppl_name'] . '</option>';
        }
        $ret .= '</select>';
      } else {
        $ret = 'No results';
      }
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='clientcontacts') {
      $q = "SELECT * FROM clientcontacts WHERE cc_client_id = {$_GET['id']} AND cc_deletedate IS NULL";
      $r = mysqli_query($conn,$q);
      $ret = '<select name="wpq_cc_id" class="form-control">
        <option></option>';
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $ret .= '<option value="' . $rr['cc_id'] . '">' . $rr['cc_contactname'] . '</option>';
        }
      }
      $ret .= '</select>';
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='kitsbyseries') {
      $q = "SELECT DISTINCT wpk_id, wpk_name
        FROM wp_kits
        JOIN wp_kit_assign ON wpka_wpk_id = wpk_id
        WHERE wpk_wp_id = {$_POST['wp_id']}
        AND wpk_deletedate IS NULL";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        $ret = '<select name="wpk_id" class="form-control">';
        while($row = mysqli_fetch_assoc($r)) {
          $ret .= '<option value="' . $row['wpk_id'] . '">' . $row['wpk_name'] . '</option>';
        }
        $ret .= '</select>';
      } else {
        $ret = 'No results';
      }
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quotesbytype') {
      if(isset($_POST['id']) && $_POST['id']!='') {
        $q = "SELECT *
          FROM wp_quotes
          WHERE wpq_client_id = {$_POST['id']}
          ORDER BY wpq_id DESC";
      } else {
        $q = "SELECT *
          FROM wp_quotes
          ORDER BY wpq_id DESC";
      }
      $r = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r)>0) {
        $ret = '';
        while($row = mysqli_fetch_assoc($r)) {
          $ret .= '<option value="' . $row['wpq_id'] . '">' . $row['wpq_name'] . '</option>';
        }
      } else {
        $ret = '<option>No Quotes For This Customer</option>';
      }
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='scheddetails') {
      display_schedule_details($_REQUEST['id'],$conn,$_REQUEST['hours'],'edit');
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='getFedExQuote') {

      $ret = array((object) ["name" => "weight", "rate" => $_REQUEST['weight']]);
      $ret[] = (object) ["name" => "destination", "rate" => $_REQUEST['zip']];

      require_once('fedex-common.php5');
      $path_to_wsdl = "RateService_v28.wsdl";

      ini_set("soap.wsdl_cache_enabled", "0");
       
      $client = new SoapClient($path_to_wsdl, array('trace' => 1)); // Refer to http://us3.php.net/manual/en/ref.soap.php for more information

      $request['WebAuthenticationDetail'] = array(
        'ParentCredential' => array(
          'Key' => getProperty('parentkey'),
          'Password' => getProperty('parentpassword')
        ),
        'UserCredential' => array(
          'Key' => getProperty('key'), 
          'Password' => getProperty('password')
        )
      ); 
      $request['ClientDetail'] = array(
        'AccountNumber' => getProperty('shipaccount'), 
        'MeterNumber' => getProperty('meter')
      );
      $request['TransactionDetail'] = array('CustomerTransactionId' => ' *** Rate Request using PHP ***');
      $request['Version'] = array(
        'ServiceId' => 'crs', 
        'Major' => '28', 
        'Intermediate' => '0', 
        'Minor' => '0'
      );



      $shipper = array(
        'StreetLines' => array('3750 Ohio Ave'),
        'City' => 'St Charles',
        'StateOrProvinceCode' => 'IL',
        'PostalCode' => '60174',
        'CountryCode' => 'US'   
      );

      $recipient = array(
        'StreetLines' => array('9565 Normandy Way'),
        'City' => 'Brentwood',
        'StateOrProvinceCode' => 'TN',
        'PostalCode' => '37027',
        'CountryCode' => 'US'
      );

      $recipient = array(
        'PostalCode' => $_REQUEST['zip'],
        'CountryCode' => 'US'
      );



      $request['ReturnTransitAndCommit'] = true;
      $request['RequestedShipment']['DropoffType'] = 'REGULAR_PICKUP'; // valid values REGULAR_PICKUP, REQUEST_COURIER, ...
      $request['RequestedShipment']['ShipTimestamp'] = date('c');
      // Service Type and Packaging Type are not passed in the request

      $request['RequestedShipment']['Shipper'] = array(
        'Address'=>$shipper
      );
      $request['RequestedShipment']['Recipient'] = array(
        'Address'=>$recipient
      );
      $request['RequestedShipment']['ShippingChargesPayment'] = array(
        'PaymentType' => 'SENDER',
          'Payor' => array(
          'ResponsibleParty' => array(
            'AccountNumber' => getProperty('billaccount'),
            'Contact' => null,
            'Address' => array(
              'CountryCode' => 'US'
            )
          )
        )
      );                                
/*
      $request['RequestedShipment']['PackageCount'] = '2';  // CHECK THIS
      $request['RequestedShipment']['RequestedPackageLineItems'] = array(
        '0' => array(
          'SequenceNumber' => 1,
          'GroupPackageCount' => 1,
          'Weight' => array(
            'Value' => 2.0,
              'Units' => 'LB'
            ),
            'Dimensions' => array(
              'Length' => 10,
                'Width' => 10,
                'Height' => 3,
                'Units' => 'IN'
            )
        ),

        '1' => array(
          'SequenceNumber' => 2,
          'GroupPackageCount' => 1,
            'Weight' => array(
              'Value' => 5.0,
                'Units' => 'LB'
            ),
          'Dimensions' => array(
            'Length' => 20,
                'Width' => 20,
                'Height' => 10,
              'Units' => 'IN'
             )
        )
      );
*/
      $request['RequestedShipment']['PackageCount'] = '1';  // CHECK THIS
      $request['RequestedShipment']['RequestedPackageLineItems'] = array(
        '0' => array(
          'SequenceNumber' => 1,
          'GroupPackageCount' => 1,
          'Weight' => array(
            'Value' => $_REQUEST['weight'],
              'Units' => 'LB'
            ),
        ),
      );
      try {
        if(setEndpoint('changeEndpoint')){
          $newLocation = $client->__setLocation(setEndpoint('endpoint'));
        }
        
        $response = $client ->getRates($request);
              
          if ($response->HighestSeverity != 'FAILURE' && $response->HighestSeverity != 'ERROR'){


          if(is_array($response->RateReplyDetails)){
            foreach ($response->RateReplyDetails as $rateReply){
              if($rateReply->RatedShipmentDetails && is_array($rateReply->RatedShipmentDetails)){
                $amount = number_format($rateReply->RatedShipmentDetails[0]->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",");
              }elseif($rateReply->RatedShipmentDetails && ! is_array($rateReply->RatedShipmentDetails)){
                $amount = number_format($rateReply->RatedShipmentDetails->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",");
              }         
              $ret[] = (object) ["name" => $rateReply->ServiceType, "rate" => $amount];
            }
          }
          }else{
            printError($client, $response); 
          } 
          
          writeToLog($client);    // Write to log file   
      } catch (SoapFault $exception) {
         printFault($exception, $client);        
      }


      $s = json_encode($ret);
      $q = "UPDATE wp_quotes SET wpq_shippingarray = '$s' WHERE wpq_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);      
//echo $q;


      $return = '<tr><td><b>Destination:</b></td><td><b>'.$_REQUEST['zip'].'</b></td><td></td></tr>';
      foreach ($ret as $key => $value) {
        $sel = '';
/*        
        if($value->name == $row['wpq_shippingtype']) {
          $sel = 'checked';
        }
*/
        if($value->name=="weight") {
          $return .= '<tr><td><b>Shipping Weight:</b></td><td><b>'.$value->rate.' lbs</b></td><td></td></tr>';
        } elseif($value->name!="destination") {
          $return .= '<tr><td>'.$value->name. '</td><td>$'.$value->rate.'</td><td><input type="radio" name="ship" value="'.$value->name. '" class="form-check-input" '.$sel.'></td></tr>';
        }
      }
      echo $return;


    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='getUPSQuote') {
      $shipto_zip = $_REQUEST['zip'];
      $weight = $_REQUEST['weight'];
      $date = false;

      $ret = array((object) ["name" => "weight", "rate" => $weight]);
      $ret[] = (object) ["name" => "destination", "rate" => $shipto_zip];

      $access = "6D34BDB12B1056BC";
      $userid = "amyfield";
      $passwd = "Wallprotex3750";
      $shipper_number = '9E092E';


      $service_array = array(
        array(
          "AlphaCode" => "1DM",
          "NumCode" => "14",
          "Description" => "UPS Next Day Air Early"
        ),
        array(
          "AlphaCode" => "1DMS",
          "NumCode" => "",
          "Description" => "UPS Next Day Air Early - Saturday"
        ),
        array(
          "AlphaCode" => "1DA",
          "NumCode" => "01",
          "Description" => "UPS Next Day Air"
        ),
        array(
          "AlphaCode" => "1DAS",
          "NumCode" => "",
          "Description" => "UPS Next Day Air - Saturday"
        ),
        array(
          "AlphaCode" => "1DP",
          "NumCode" => "13",
          "Description" => "UPS Next Day Air Saver"
        ),
        array(
          "AlphaCode" => "2DM",
          "NumCode" => "59",
          "Description" => "UPS 2nd Day Air A.M."
        ),
        array(
          "AlphaCode" => "2DA",
          "NumCode" => "02",
          "Description" => "UPS 2nd Day Air"
        ),
        array(
          "AlphaCode" => "3DS",
          "NumCode" => "12",
          "Description" => "UPS 3 Day Select"
        ),
        array(
          "AlphaCode" => "GND",
          "NumCode" => "03",
          "Description" => "UPS Ground"
        )
      );



      $shipper_name = '';
      $shipper_address = '3750 Ohio Avenue';
      $shipper_city = 'St. Charles';
      $shipper_state = 'IL';
      $shipper_zip = '60174';
      $shipper_country = 'US';

      $url_prod = "https://onlinetools.ups.com/rest/Rate";

      $url = $url_prod;

      foreach ($service_array as $k => $v) {
        if($v['NumCode'] != '') {
          $ship_code = $v['NumCode'];
          $ship_description = $v['Description'];

          $ups_array = array(
            'UPSSecurity' => array(
              'UsernameToken' => array(
                'Username' => $userid,
                'Password' => $passwd
              ),
              'ServiceAccessToken' => array(
                'AccessLicenseNumber' => $access
              )
            ),
            "RateRequest" => array(
              "Request" => array(
                "RequestOption" => "Rate", 
                "TransactionReference" => array(
                  "CustomerContext" => "Your Customer Context"
                )
              ),
              "Shipment" => array(
                "Shipper" => array( 
                  "Name" => $shipper_name, 
                  "ShipperNumber" => $shipper_number, 
                  "Address" => array( 
                    "AddressLine" => [ $shipper_address ], 
                    "City" => $shipper_city, 
                    "StateProvinceCode" => $shipper_state, 
                    "PostalCode" => $shipper_zip, 
                    "CountryCode" => $shipper_country
                  )
                ), 
                "ShipTo" => array(
                  "Name" => "", 
                  "Address" => array(
                    "AddressLine" => [ "" ], 
                    "City" => "", 
                    "StateProvinceCode" => "", 
                    "PostalCode" => $shipto_zip, 
                    "CountryCode" => "US"
                  )
                ),
                "ShipFrom" => array(
                  "Name" => $shipper_name, 
                  "Address" => array(
                    "AddressLine" => [ $shipper_address ], 
                    "City" => $shipper_city, 
                    "StateProvinceCode" => $shipper_state, 
                    "PostalCode" => $shipper_zip, 
                    "CountryCode" => $shipper_country
                  )
                ),
                "Service" => array(
                  "Code" => $ship_code, 
                  "Description" => $ship_description
                ),
                "Package" => array( 
                  "PackagingType" => array(
                    "Code" => "02", 
                    "Description" => "Rate"
                  ), 
                  "Dimensions" => array( 
                    "UnitOfMeasurement" => array( 
                      "Code" => "IN", 
                      "Description" => "inches"
                    ),
                    "Length" => "1", 
                    "Width" => "1", 
                    "Height" => "1"
                  ),
                  "PackageWeight" => array(
                    "UnitOfMeasurement" => array(
                      "Code" => "Lbs", 
                      "Description" => "pounds"
                    ),
                    "Weight" => "$weight"
                  )
                ),
                "ShipmentRatingOptions" => array(
                  "NegotiatedRatesIndicator" => ""
                )
              )
            )
          );
          $params = json_encode($ups_array);  // TURN THE ARRAY INTO JSON


          $results_json = scrape_page($url, $params);  // POST TO THE API
          $results = json_decode($results_json, true);  // DECODE THE JSON AND TURN IT INTO AN ARRAY
          $rate = $results['RateResponse']['RatedShipment']['NegotiatedRateCharges']['TotalCharge']['MonetaryValue'];

    //      echo $ship_description.'-'.$rate.'<br>';
          $ret[] = (object) ["name" => $ship_description, "rate" => $rate];

        }
        
      }

      $s = json_encode($ret);
      $q = "UPDATE wp_quotes SET wpq_shippingarray = '$s' WHERE wpq_id = {$_REQUEST['id']}";
      $r = mysqli_query($conn,$q);      
//echo $q;

      $return = '<tr><td><b>Destination:</b></td><td><b>'.$shipto_zip.'</b></td><td></td></tr>';
      foreach ($ret as $key => $value) {
        $sel = '';
        if($value->name == $row['wpq_shippingtype']) {
          $sel = 'checked';
        }
        if($value->name=="weight") {
          $return .= '<tr><td><b>Shipping Weight:</b></td><td><b>'.$value->rate.' lbs</b></td><td></td></tr>';
        } elseif($value->name!="destination") {
          $return .= '<tr><td>'.$value->name. '</td><td>$'.$value->rate.'</td><td><input type="radio" name="ship" value="'.$value->name. '" class="form-check-input" '.$sel.'></td></tr>';
        }
      }
      echo $return;



    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='lengthsbyproduct') {
      $q = "SELECT DISTINCT wppld_lengths
        FROM wp_productlines_detail
        WHERE wppld_wppl_id = {$_POST['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r)>0) {
//        $ret = '<select name="wpka_length prod-length" class="form-control">';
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

                $ret .= '<option value="' . $row['wpl_id'] . '">' . $len . '</option>';
                
              }
            }
          }
        }
//        $ret .= '</select>';
      } else {
        $ret = 'No results';
      }
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='quotetotal') {
      $ret = number_format(getQuoteTotals($_REQUEST['wpq_id'],$conn)['grandtotal'],2);
      echo '$'.$ret;

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='leadstotal') {
      $ret = '';
      if($_REQUEST['wpq_id']!='') {
        $ret = '$'.number_format(getQuoteTotals($_REQUEST['wpq_id'],$conn)['grandtotal'],2);
      }
      echo $ret;
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='document') {
      $q = "SELECT *, (SELECT GROUP_CONCAT(dc_rel_tag_id SEPARATOR ',') FROM doc_center_relationship WHERE dc_rel_doc_id = dc_id) AS tags FROM doc_center  WHERE dc_id = {$_POST['doc_id']}";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $doc = array();
        while($row = mysqli_fetch_assoc($r)) {
          $doc[] = $row;
        }
      }   
      echo json_encode($doc);
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='packet_ids') {
      $ids = preg_replace('/[\[\]]/', '', $_POST['id']);
      $q = "SELECT * FROM doc_center LEFT OUTER JOIN doc_center_categories ON doc_center_categories.dc_cat_id = doc_center.dc_cat_id WHERE dc_id IN ($ids) ORDER BY field(dc_id, $ids)";
      $r = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r)>0) {
        $doc = array();
        while($row = mysqli_fetch_assoc($r)) {
          $doc[] = $row;
        }
      }   
      echo json_encode($doc);
    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='documentname') {
      if($_REQUEST['number']) {
        $ret = array();
        $q = "SELECT * FROM doc_center WHERE dc_cat_id = {$_REQUEST['category']} AND CAST(dc_section AS SIGNED) = '{$_REQUEST['section']}' AND dc_doc_number = '{$_REQUEST['number']}' ORDER BY CAST(dc_revision AS SIGNED) DESC LIMIT 1";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $num = (int)$row['dc_revision'];
            $num++;
            $ret['revision'] = str_pad($num, 2, '0', STR_PAD_LEFT);
          }
        } else {
          $ret['revision'] = '01';
        }        
      } else {
        $q = "SELECT * FROM doc_center WHERE dc_cat_id = {$_REQUEST['category']} AND CAST(dc_section AS SIGNED) = '{$_REQUEST['section']}' ORDER BY CAST(dc_doc_number AS SIGNED) DESC LIMIT 1";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $num = (int)$row['dc_doc_number'];
            $num++;
            $ret['number'] = str_pad($num, 4, '0', STR_PAD_LEFT);
          }
        } else {
          $ret['number'] = '0001';
        }
      }
      echo json_encode($ret);

    } elseif(isset($_REQUEST['type']) && $_REQUEST['type']=='custcolor') {
      $q = "SELECT DISTINCT col.ItemCodeDesc AS color, resin.ItemCodeDesc AS resin, qc_c_l_tol, qc_c_a_tol, qc_c_b_tol, qc_c_de_tol, qc_c_decmc_tol, qc_c_de, qc_c_decmc, customer_colors.*
        FROM customer_colors 
        LEFT OUTER JOIN qc_color ON qc_color_id = custcol_id
        LEFT OUTER JOIN materials col ON col.material_id = custcol_col_no
        LEFT OUTER JOIN materials resin ON resin.material_id = custcol_base_resin_no
        WHERE custcol_id = {$_POST['custcol_id']}";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $doc = array();
        while($row = mysqli_fetch_assoc($r)) {
          $doc[] = $row;
        }
      }   
      echo json_encode($doc);
    }
  }
  if(isset($_REQUEST['action']) && $_REQUEST['action']=='sort') {
    $i = 0;
    if(array_key_exists('category', $_POST) && is_array($_POST['category']) && sizeof(@$_POST['category'])>0) {
      foreach ($_POST['category'] as $value) {
        $q = "UPDATE wp_category SET wpcat_sort = $i WHERE wpcat_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('cat2', $_POST) && sizeof(@$_POST['cat2'])>0) {
      foreach ($_POST['cat2'] as $value) {
        $q = "UPDATE wp_cat2 SET wpcat2_sort = $i WHERE wpcat2_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('cat3', $_POST) && sizeof(@$_POST['cat3'])>0) {
      foreach ($_POST['cat3'] as $value) {
        $q = "UPDATE wp_cat3 SET wpcat3_sort = $i WHERE wpcat3_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
       echo  "There was an error with the sorting.";
      }
    } elseif(array_key_exists('series', $_POST) && sizeof(@$_POST['series'])>0) {
      foreach ($_POST['series'] as $value) {
        $q = "UPDATE wp_series SET wp_sort = $i WHERE wp_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('actiontypes', $_POST) && sizeof(@$_POST['actiontypes'])>0) {
      foreach ($_POST['actiontypes'] as $value) {
        $q = "UPDATE wp_leads_action_types SET action_sort = $i WHERE action_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('notetypes', $_POST) && sizeof(@$_POST['notetypes'])>0) {
      foreach ($_POST['notetypes'] as $value) {
        $q = "UPDATE wp_leads_note_types SET lnt_sort = $i WHERE lnt_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('width', $_POST) && sizeof(@$_POST['width'])>0) {
      foreach ($_POST['width'] as $value) {
        $q = "UPDATE wp_widths SET wpw_sort = $i WHERE wpw_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('length', $_POST) && sizeof(@$_POST['length'])>0) {
      foreach ($_POST['length'] as $value) {
        $q = "UPDATE wp_lengths SET wpl_sort = $i WHERE wpl_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('color', $_POST) && sizeof(@$_POST['color'])>0) {
      foreach ($_POST['color'] as $value) {
        $q = "UPDATE wp_colors SET wpc_sort = $i WHERE wpc_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('hardware', $_POST) && sizeof(@$_POST['hardware'])>0) {
      foreach ($_POST['hardware'] as $value) {
        $q = "UPDATE wp_hardware SET wph_sort = $i WHERE wph_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('productlines', $_POST) && sizeof(@$_POST['productlines'])>0) {
      foreach ($_POST['productlines'] as $value) {
        $q = "UPDATE wp_productlines SET wppl_sort = $i WHERE wppl_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('kits', $_POST) && sizeof(@$_POST['kits'])>0) {
      foreach ($_POST['kits'] as $value) {
        $q = "UPDATE wp_kits SET wpk_sort = $i WHERE wpk_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        "There was an error with the sorting.";
      }
    } elseif(array_key_exists('proc', $_POST) && sizeof(@$_POST['proc'])>0) {
      foreach ($_POST['proc'] as $value) {
        $q = "UPDATE procedures SET proc_order = $i WHERE proc_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    } elseif(array_key_exists('contact_fields', $_POST) && sizeof(@$_POST['contact_fields'])>0) {
      $res = '[';
      foreach ($_POST['name'] as $k => $v) {
        if($v!='') {
          $res .= '{"name":"'.$v.'","type":"'.@$_POST['type'][$k].'","sort":"'.$k.'"},';
        }
      }
      $res = substr($res, 0, strlen($res)-1);
      $res .= ']';

      $q = "UPDATE admin_settings SET contact_fields = '$res'";
      $r = mysqli_query($conn,$q);

      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }

    } elseif(array_key_exists('qi', $_POST) && sizeof(@$_POST['qi'])>0) {
      foreach ($_POST['qi'] as $value) {
        $q = "UPDATE wp_quote_items SET wpqi_sort = $i WHERE wpqi_id = $value";
        $r = mysqli_query($conn,$q);
        $i++;
      }
      if($r===true) {
        echo 'Sort order saved.';
      } else {
        echo "There was an error with the sorting.";
      }
    }
  }
?>