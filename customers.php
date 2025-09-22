<?php
  include_once('./includes/header.php');

  $pageaction = $GLOBALS['action'];
  if(isset($_POST['client_customername'])) {
//echo '<pre>';print_r($_POST);echo '</pre>';
    if($_POST['client_id']==0) {
      $q = "INSERT INTO clients 
        (client_customerno, client_customername, client_ct_id, client_addressline1, client_addressline2, client_city, client_state, client_zipcode, client_telephoneno, client_urladdress, client_user_id,client_tier,client_salescategory, client_terms_id, client_source_id, client_updatedate, client_updatedby) 
        SELECT ";
      foreach ($_POST as $k => $v) {
        if($k!='client_id' && $k!='client_discount' && $k!='client_tier') {
          $q .= "'".mysqli_escape_string($conn,$v)."', ";
        } elseif($k=='client_discount' || $k=='client_tier' || $k=='client_customerno') {
          if($v=='') {
            $v = 'NULL';
          }
          $q .= mysqli_escape_string($conn,$v).", ";
        }
      }
      //$q = substr($q, 0, strlen($q)-2);
      $q .= "NOW(), {$_SESSION['user']['user_id']}";
//echo $q;
      $r = mysqli_query($conn,$q);
      $id = mysqli_insert_id($conn);

      if($_POST['client_tier']!='' && $_POST['client_tier'] > 0) {
        clientTierSort($id,$_POST['client_tier'],$conn);
      }
    } else {
      $q = "UPDATE clients SET ";
      foreach ($_POST as $k => $v) {
        if($k!='client_id' && $k!='client_tier' && $k!='client_discount' && $k!='client_customerno' && $k!='oldtier') {
          $q .= "$k = '".mysqli_escape_string($conn,$v)."', ";
        } elseif($k=='client_discount' || $k=='client_customerno' || $k=='client_tier') {
          if($v=='') {
            $q .= "$k = NULL, ";
          } else {
            $q .= "$k = '".mysqli_escape_string($conn,$v)."', ";
          }
        }
      }
      //$q = substr($q, 0, strlen($q)-2);
      $q .= "client_updatedate = NOW(), client_updatedby = {$_SESSION['user']['user_id']}";
      $q .= " WHERE client_id = {$_POST['client_id']}";
      $r = mysqli_query($conn,$q);
      $id = $GLOBALS['id'];

      if($_POST['client_tier']!='' && $_POST['client_tier'] > 0 && $_POST['client_tier']!= $_POST['oldtier']) {
        clientTierSort($id,$_POST['client_tier'],$conn);
      }

    }
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$id."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['qc_c_obs_qc_c_id'])) {
//print_r($_POST);
    $stamp = @$_SESSION['user']['user_id']!=''?$_SESSION['user']['user_id']:0;
    $thisid = $_POST['qc_c_obs_qc_c_id'];
    $stampdate = date('Y-m-d H:i:00');
    $de = calcDe($_POST['qc_c_obs_nom_l'], $_POST['qc_c_obs_nom_a'], $_POST['qc_c_obs_nom_b'], $_POST['qc_c_obs_l'], $_POST['qc_c_obs_a'], $_POST['qc_c_obs_b']);
    $decmc = calcdeCMC($_POST['qc_c_obs_nom_l'], $_POST['qc_c_obs_nom_a'], $_POST['qc_c_obs_nom_b'], $_POST['qc_c_obs_l'], $_POST['qc_c_obs_a'], $_POST['qc_c_obs_b']);
    $q = "INSERT INTO qc_color_observations (qc_c_obs_custcol_id, qc_c_obs_nom_l, qc_c_obs_nom_a, qc_c_obs_nom_b, qc_c_obs_l, qc_c_obs_a, qc_c_obs_b, qc_c_obs_de, qc_c_obs_decmc, qc_c_obs_stampby, qc_c_obs_stampdate)
      SELECT $thisid, {$_POST['qc_c_obs_nom_l']}, {$_POST['qc_c_obs_nom_a']}, {$_POST['qc_c_obs_nom_b']}, {$_POST['qc_c_obs_l']}, {$_POST['qc_c_obs_a']}, {$_POST['qc_c_obs_b']}, $de, $decmc, $stamp, '$stampdate'";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$id."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }



  if(isset($_POST['client_id']) && @$_POST['type']=='addcontact') {
    if($_POST['cc_id']==0) {
      $q = "INSERT INTO clientcontacts (cc_client_id,cc_cl_id,cc_contactname, cc_contacttitle, cc_contactphone, cc_contactemail, cc_contactnotes, cc_updatedby,cc_updatedate)
        SELECT {$GLOBALS['id']}, {$_POST['cc_cl_id']}, '" . mysqli_escape_string($conn,$_POST['cc_contactname']) . "','" . mysqli_escape_string($conn,$_POST['cc_contacttitle']) . "',
          '" . mysqli_escape_string($conn,$_POST['cc_contactphone']) . "','" . mysqli_escape_string($conn,$_POST['cc_contactemail']) . "',
          '" . mysqli_escape_string($conn,$_POST['cc_contactnotes']) . "', {$_SESSION['user']['user_id']}, NOW()";
      $r = mysqli_query($conn,$q);
//echo $q;
    } else {
      $q = "UPDATE clientcontacts
        SET cc_contactname = '" . mysqli_escape_string($conn,$_POST['cc_contactname']) . "',
          cc_contacttitle = '" . mysqli_escape_string($conn,$_POST['cc_contacttitle']) . "',
          cc_cl_id = " . $_POST['cc_cl_id'] . ",
          cc_contactemail = '" . mysqli_escape_string($conn,$_POST['cc_contactemail']) . "',
          cc_contactphone = '" . mysqli_escape_string($conn,$_POST['cc_contactphone']) . "',
          cc_contactnotes = '" . mysqli_escape_string($conn,$_POST['cc_contactnotes']) . "',
          cc_updatedby = {$_SESSION['user']['user_id']}, 
          cc_updatedate = NOW()
        WHERE cc_id = {$_POST['cc_id']}";
      $r = mysqli_query($conn,$q);
    }
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$GLOBALS['id']."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['client_id']) && @$_POST['type']=='addlocation') {
    if($_POST['cl_id']==0) {
      $q = "INSERT INTO clientlocations (cl_client_id,cl_name, cl_address1, cl_address2, cl_city, cl_state, cl_zipcode,cl_phone,cl_notes)
        SELECT {$GLOBALS['id']}, '" . mysqli_escape_string($conn,$_POST['cl_name']) . "','" . mysqli_escape_string($conn,$_POST['cl_address1']) . "',
          '" . mysqli_escape_string($conn,$_POST['cl_address2']) . "','" . mysqli_escape_string($conn,$_POST['cl_city']) . "',
          '" . mysqli_escape_string($conn,$_POST['cl_state']) . "','" . mysqli_escape_string($conn,$_POST['cl_zipcode']) . "','" . mysqli_escape_string($conn,$_POST['cl_phone']) . "','" . mysqli_escape_string($conn,$_POST['cl_notes']) . "'";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE clientlocations
        SET cl_name = '" . mysqli_escape_string($conn,$_POST['cl_name']) . "',
          cl_address1 = '" . mysqli_escape_string($conn,$_POST['cl_address1']) . "',
          cl_address2 = '" . mysqli_escape_string($conn,$_POST['cl_address2']) . "',
          cl_city = '" . mysqli_escape_string($conn,$_POST['cl_city']) . "',
          cl_state = '" . mysqli_escape_string($conn,$_POST['cl_state']) . "',
          cl_zipcode = '" . mysqli_escape_string($conn,$_POST['cl_zipcode']) . "',
          cl_phone = '" . mysqli_escape_string($conn,$_POST['cl_phone']) . "',
          cl_notes = '" . mysqli_escape_string($conn,$_POST['cl_notes']) . "'
        WHERE cl_id = {$_POST['cl_id']}";
      $r = mysqli_query($conn,$q);
    }
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$GLOBALS['id']."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }



  if(isset($_POST['custcol_id'])) {
    $l = $_POST['custcol_l'] || $_POST['custcol_l'] == '0' ? $_POST['custcol_l'] : 'null';
    $a = $_POST['custcol_a'] || $_POST['custcol_a'] == '0' ? $_POST['custcol_a'] : 'null';
    $b = $_POST['custcol_b'] || $_POST['custcol_b'] == '0' ? $_POST['custcol_b'] : 'null';
    $l_tol = $_POST['custcol_l_tol'] || $_POST['custcol_l_tol'] == '0' ? $_POST['custcol_l_tol'] : 'null';
    $a_tol = $_POST['custcol_a_tol'] || $_POST['custcol_a_tol'] == '0' ? $_POST['custcol_a_tol'] : 'null';
    $b_tol = $_POST['custcol_b_tol'] || $_POST['custcol_b_tol'] == '0' ? $_POST['custcol_b_tol'] : 'null';
    $de_tol = $_POST['custcol_de_tol'] || $_POST['custcol_de_tol'] == '0' ? $_POST['custcol_de_tol'] : 'null';
    $decmc_tol = $_POST['custcol_decmc_tol'] || $_POST['custcol_decmc_tol'] == '0' ? $_POST['custcol_decmc_tol'] : 'null';
    if($_POST['custcol_id'] == 0) {
      $q = "INSERT INTO customer_colors (custcol_client_id, custcol_l, custcol_a, custcol_b, custcol_l_tol, custcol_a_tol, custcol_b_tol, custcol_de_tol, custcol_decmc_tol, custcol_col_no, custcol_base_resin_no, custcol_desc, custcol_spectro, custcol_spectro_file, custcol_stampby, custcol_stampdate)
        SELECT $id, 
          $l, 
          $a,
          $b,
          $l_tol,
          $a_tol,
          $b_tol,
          $de_tol,
          $decmc_tol,
          {$_POST['custcol_color_no']}, {$_POST['custcol_base_resin_no']}, '" . mysqli_escape_string($conn,$_POST['custcol_desc']) . "', '{$_POST['custcol_spectro']}', 
          '" . mysqli_escape_string($conn,$_POST['custcol_spectro_file']) . "', {$_SESSION['user']['user_id']}, NOW()";
      $r = mysqli_query($conn,$q);      
    } else {
      $q = "UPDATE customer_colors 
        SET custcol_l = $l,
          custcol_a = $a,
          custcol_b = $b,
          custcol_l_tol = $l_tol,
          custcol_a_tol = $a_tol,
          custcol_b_tol = $b_tol,
          custcol_de_tol = $de_tol,
          custcol_decmc_tol = $decmc_tol,
          custcol_col_no = {$_POST['custcol_color_no']},
          custcol_base_resin_no = {$_POST['custcol_base_resin_no']},
          custcol_desc = '" . mysqli_escape_string($conn,$_POST['custcol_desc']) . "',
          custcol_spectro = '".@$_POST['custcol_spectro']."',
          custcol_spectro_file = '" . mysqli_escape_string($conn,$_POST['custcol_spectro_file'])."'
        WHERE custcol_id = {$_POST['custcol_id']}";
      $r = mysqli_query($conn,$q);
/*
      $q = "UPDATE qc_color 
        SET qc_c_l = {$_POST['custcol_l']}, qc_c_a = {$_POST['custcol_a']}, qc_c_b = {$_POST['custcol_b']} 
        WHERE qc_color_id = {$_POST['custcol_id']}";
      $r = mysqli_query($conn,$q);
*/
    }
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$GLOBALS['id']."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['csd_client_id'])) {
    $q = "INSERT INTO customer_series_discount (csd_client_id, csd_wp_id, csd_discount) SELECT {$_POST['csd_client_id']}, {$_POST['wp_id']}, {$_POST['csd_discount']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/".$GLOBALS['id']."/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['note_ref_type'])) {


    if(isset($_POST['note_id']) && $_POST['note_id']>0) {
      $q = "UPDATE notes 
        SET note_title = '" . mysqli_escape_string($conn,$_POST['note_title']) . "',
          note_content = '" . mysqli_escape_string($conn,$_POST['note_content']) . "',
          note_updatedate = NOW(),
          note_updatedby = {$_SESSION['user']['user_id']}
        WHERE note_id = {$_POST['note_id']}";
    } else {
      $q = "INSERT INTO notes (note_ref_id, note_ref_type, note_title, note_content, note_createdate, note_createdby)
        SELECT {$_POST['note_ref_id']}, '{$_POST['note_ref_type']}', '" . mysqli_escape_string($conn,$_POST['note_title']) . "','" . mysqli_escape_string($conn,$_POST['note_content']) . "',
          NOW(), {$_SESSION['user']['user_id']}";
    }
    $r = mysqli_query($conn,$q);
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = 'http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']."';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['la_id']) && empty($_POST['editaction']) && empty($_POST['action_id'])) {
    if(@$_POST['markcomplete']) {
      $completed = 'NOW()';
    } else {
      $completed = 'NULL';
    }

    $q = "UPDATE wp_leads_actions
      SET la_completedate = '".date('Y-m-d', strtotime($_POST['la_completedate']))."',
        la_response = '" . mysqli_escape_string($conn,$_POST['response']) . "'
      WHERE la_id = {$_POST['la_id']}";
//echo $q;
    $r = mysqli_query($conn,$q);
  }


  if(isset($_POST['action_id'])) {

    if(isset($_POST['la_id'])) {
      if(@$_POST['action']=="complete") {
        $q = "UPDATE wp_leads_actions
          SET la_response = '" . mysqli_escape_string($conn,$_POST['response']) . "',
            la_completedate = '" . date("Y-m-d",strtotime($_POST['la_completedate'])) . "'
          WHERE la_id = {$_POST['la_id']}";
      } else {
        $q = "UPDATE wp_leads_actions
          SET la_action_id = {$_POST['action_id']},
            la_user_id = {$_POST['user_id']},
            la_note = '" . mysqli_escape_string($conn,$_POST['la_note']) . "',
            la_response = '" . mysqli_escape_string($conn,$_POST['la_response']) . "',
            la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
            la_completedate = '$completed'
          WHERE la_id = {$_POST['la_id']}";
      }
    } else {
      if(@$_POST['markcomplete']) {
        $completed = 'NOW()';
      } else {
        $completed = 'NULL';
      }
      $q = "INSERT INTO wp_leads_actions (la_leads_id,la_client_id, la_wpp_id,la_action_id, la_note, la_user_id, la_actiondate, la_updatedby, la_updatedate, la_completedate)
        SELECT '".@$_POST['leads_id']."', '".@$_POST['client_id']."', '".@$_POST['la_wpp_id']."', '".@$_POST['action_id']."', '" . mysqli_escape_string($conn,$_POST['notes']) . "', {$_POST['user_id']}, '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
          {$_SESSION['user']['user_id']}, NOW(), $completed 
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_actions 
          WHERE la_leads_id = '".@$_POST['leads_id']."'
          AND la_client_id = '".@$_POST['client_id']."'
          AND la_wpp_id = '".@$_POST['la_wpp_id']."'
          AND la_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "' AND la_action_id = {$_POST['action_id']} AND la_user_id = {$_POST['user_id']} AND la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "')";
    }
    $r = mysqli_query($conn,$q);
//echo $q;
    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customers/view/$id';</script>";
    } else {
      echo $q;
    }
  }

  if(isset($_GET['incomplete'])) {
    $q = "UPDATE wp_leads_actions SET la_completedate = NULL, la_complete = NULL WHERE la_id = {$_GET['incomplete']}";
    $r = mysqli_query($conn,$q);

    if($r===true) {
      echo '<script>window.location.href="' . $GLOBALS['base_url'] . '/customers/view/'.$id.'";</script>';
    }
  }
?>


<?php
  if($GLOBALS['action']=='add') {

      $cust_type=array();
      $q = "SELECT * FROM customer_types WHERE ct_deletedate IS NULL ORDER BY ct_name";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $cust_type[$rr['ct_id']] = $rr['ct_name'];
        }
      }

?>
    <div class="row">
      <div class="col-md-4">
        <div class="boxheader">Add Customer</div>
        <form method="POST">
          <input type="hidden" name="client_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>

              <tr><td>Customer No</td><td><input class="form-control" type="text" name="client_customerno" autofocus autocomplete="off"></td></tr>
              <tr><td>Customer Name</td><td><input class="form-control" type="text" name="client_customername" required autocomplete="off"></td></tr>
              <tr><td>Customer Type</td><td><?= data_val('client_ct_id',@$row,$cust_type,true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='',$extras='required','');?></td></tr>
              <tr><td>Address 1</td><td><?= data_val('client_addressline1',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 1',$extras='autocomplete="off"','');?></td></tr>
              <tr><td>Address 2</td><td><?= data_val('client_addressline2',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 2',$extras='autocomplete="off"','');?></td></tr>
              <!-- <tr><td>Address 3</td><td><?= data_val('client_addressline3',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 3',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td>City</td><td><input class="form-control" type="text" name="client_city"></td></tr>
              <tr><td>State</td>
                <td><select class="form-control" name="client_state">
                  <?php
                    foreach($state_list as $k => $v) {
                      echo "<option value='{$k}'>{$k}</option>";
                    }
                  ?>
                  </select>
                </td>
              </tr>
              <tr>
              <tr><td>Zip Code</td><td><input class="form-control" type="text" name="client_zipcode"></td></tr>
              <tr><td>Telephone</td><td><?= data_val('client_telephoneno',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Telephone',$extras='autocomplete="off"','');?></td></tr>
              <tr><td>Website</td><td><?= data_val('client_urladdress',@$row,'url',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Website',$extras='autocomplete="off"','');?></td></tr>
              <!-- <tr><td>Links</td><td><?= data_val('client_link',@$row,'url',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Link',$extras='autocomplete="off"','');?></td></tr> -->
              <!-- <tr><td>WP Discount</td><td><?= data_val('client_discount',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Discount',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td>Acct Mgr</td><td><?= data_val('client_user_id',@$row,listUsers(@$row['client_user_id'], $conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Acct Mgr',$extras='','');?></td></tr>
              <tr><td>Sales Tier</td><td><?= data_val('client_tier',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Tier',$extras='autocomplete="off"','');?></td></tr>
              <tr><td>Sales Category</td><td><?= data_val('client_salescategory',@$row,array("Customer","Prospect","Client","Other"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='autocomplete="off"','');?></td></tr>
              <!-- <tr><td>Terms</td><td><?= data_val('client_terms',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Terms',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td>Terms</td><td><?= data_val('client_terms_id',@$row,$customer_terms,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Terms',$extras='autocomplete="off"','');?></td></tr>
              <!-- <tr><td>Source</td><td><?= data_val('client_source',@$row,'textarea',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Source',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td>Source</td><td><?= data_val('client_source_id',@$row,$customer_sources,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Source',$extras='autocomplete="off"','');?></td></tr>
                <td>
                  <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>customers/'">
                </td><td></td>
              </tr>
            </tbody>
          </table>
        </form>
      </div>
    </div>
<?php

  } else {
    if($GLOBALS['id']>0) {
      $q = "SELECT * FROM clients WHERE client_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
      if($row['client_lat']=='' && $row['client_addressline1']!='') {

        $address = $row['client_addressline1']. ', ' . $row['client_city'] . ', ' . $row['client_state'] . ' ' . $row['client_zipcode'];
        $address = str_replace("#",'no',str_replace(" ", "+", $address));

        $fullurl = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address.'&key='.$api_key;

        $results = json_decode(file_get_contents($fullurl));
        if($results) {
          $lat = $results->results[0]->geometry->location->lat;
          $lng = $results->results[0]->geometry->location->lng;

          $q = "UPDATE clients SET client_lat = $lat, client_lng = $lng WHERE client_id = {$GLOBALS['id']}";
          $rr = mysqli_query($conn,$q);
        }

      }

      $cust_type=array();
      $q = "SELECT * FROM customer_types WHERE ct_deletedate IS NULL ORDER BY ct_name";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $cust_type[$rr['ct_id']] = $rr['ct_name'];
        }
      }

?>
    <div class="row">
      <div class="col-md-4">
        <form method="POST">
        <?php
          if($GLOBALS['action']=='view') {
        ?>
          <div class="boxheader">Customer Details
        <?php
          if($_SESSION['user']['user_ut_id']==1) {
            echo '<input class="btn btn-danger btn-sm headerbtn delete" type="button" title="Delete" value="Delete" data-type="customer" data-id="' . $id . '" data-table="customers" data-name="' . $row['client_customername'] . '">';
          }
        ?>

          <input class="btn btn-primary btn-sm headerbtn" type="button" value="Edit" onclick="location.href='<?=$GLOBALS['base_url'];?>customers/edit/<?=$GLOBALS['id'];?>'"></div>
        <?php          
          } else {
        ?>
          <div class="boxheader">Customer Details <input class="btn btn-primary btn-sm headerbtn" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>customers/view/<?=$GLOBALS['id'];?>'"> <input class="btn btn-primary btn-sm headerbtn" type="submit" value="Save"> </div>
        <?php          
          }
        ?>

          <input type="hidden" name="client_id" value="<?=$GLOBALS['id'];?>">
          <input type="hidden" name="oldtier" value="<?=@$row['client_tier'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td><strong>Customer No</strong></td><td><?= data_val('client_customerno',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Customer No',$extras='','');?></td></tr>
              <tr><td><strong>Customer Name</strong></td><td><?= data_val('client_customername',@$row,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer Name',$extras='required','');?></td></tr>
              <tr><td><strong>Customer Type</strong></td><td><?= data_val('client_ct_id',@$row,$cust_type,true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='',$extras='required','');?></td></tr>
              <tr><td><strong>Address 1</strong></td><td><?= data_val('client_addressline1',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 1',$extras='','');?></td></tr>
              <tr><td><strong>Address 2</strong></td><td><?= data_val('client_addressline2',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 2',$extras='','');?></td></tr>
              <!-- <tr><td><strong>Address 3</strong></td><td><?= data_val('client_addressline3',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address 3',$extras='','');?></td></tr> -->
              <tr><td><strong>City</strong></td><td><?= data_val('client_city',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='City',$extras='','');?></td></tr>
              <tr><td><strong>State</strong></td>
                <td><?= data_val('client_state',@$row,$state_list,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='State',$extras='','');?>
                </td>
              </tr>
              <tr><td><strong>Zip Code</strong></td><td><?= data_val('client_zipcode',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Zip Code',$extras='','');?></td></tr>
              <tr><td><strong>Telephone</strong></td><td><?= data_val('client_telephoneno',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Telephone',$extras='','');?></td></tr>
              <tr><td><strong>Website</strong></td><td><?= data_val('client_urladdress',@$row,'url',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Website',$extras='','');?></td></tr>
              <!-- <tr><td><strong>Links</strong></td><td><?= data_val('client_link',@$row,'url',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Link',$extras='','');?></td></tr> -->
              <!-- <tr><td><strong>WP Discount</strong></td><td><?= data_val('client_discount',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Discount',$extras='','');?>%</td></tr> -->
              <tr><td><strong>Acct Mgr</strong></td><td><?= data_val('client_user_id',@$row,listUsers(@$row['client_user_id'], $conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Acct Mgr',$extras='','');?></td></tr>
              <tr><td><strong>Sales Tier</strong></td><td><?= data_val('client_tier',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Tier',$extras='','');?></td></tr>
              <tr><td><strong>Sales Category</strong></td><td><?= data_val('client_salescategory',@$row,array("Customer","Prospect","Client","Other"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','');?></td></tr>
              <!-- <tr><td><strong>Terms</strong></td><td><?= data_val('client_terms',@$row,'',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Terms',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td><strong>Terms</strong></td><td><?= data_val('client_terms_id',@$row,$customer_terms,true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Terms',$extras='autocomplete="off"','');?></td></tr>
              <!-- <tr><td><strong>Source</strong></td><td><?= data_val('client_source',@$row,'textarea',true,'',300,$class='form-control input-sm ',$cssid='',$placeholder='Source',$extras='autocomplete="off"','');?></td></tr> -->
              <tr><td><strong>Source</strong></td><td><?= data_val('client_source_id',@$row,$customer_sources,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Source',$extras='autocomplete="off"','');?></td></tr>
              <tr><td><strong>Last Updated</strong></td><td><?= nullDate($row['client_updatedate'],"n/j/Y","Unknown");?> by <?php echo getUserName($row['client_updatedby'],$conn);?></td></tr>
            </tbody>
          </table>
        </form>

      <div id="addcontact2" style="display:none;">
        <form class="addcontactfrm" action="" method="POST">
          <input type="hidden" name="client_id" value="<?=$GLOBALS['id'];?>">
          <input type="hidden" name="type" value="addcontact">
          <input type="hidden" name="cc_id" value="0">
          <div class="boxheader">Contact</div>
          <table class="table table-striped tableborder table-condensed">
            <tr><td>Name</td><td><input type="text" name='cc_contactname' class='form-control input-sm req' placeholder='Name' /></td></tr>
            <tr><td>Title</td><td><input type="text" name='cc_contacttitle' class='form-control input-sm req' placeholder='Title' /></td></tr>
            <tr><td>Phone</td><td><input type="text" name='cc_contactphone' class='form-control input-sm req' placeholder='Phone' /></td></tr>
            <tr><td>Email</td><td><input type="text" name='cc_contactemail' class='form-control input-sm req' placeholder='Email' /></td></tr>
            <tr><td>Notes</td><td><input type="text" name='cc_contactnotes' class='form-control input-sm req' placeholder='Notes' /></td></tr>
            <tr><td colspan=2 style="text-align:right;"><input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm closefb cc" type="button" value="Cancel"></td></tr>
          </table>
        </form>
      </div>

      <?php
        $q = "SELECT contact_fields FROM admin_settings";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $fields = mysqli_fetch_assoc($r);
          $fields = json_decode($fields['contact_fields']);
        }
      ?>
<?php
  $q = "SELECT * FROM clientlocations WHERE cl_client_id = {$GLOBALS['id']} AND cl_deletedate IS NULL ORDER BY cl_city";
  $r = mysqli_query($conn,$q);
  $locs = array();
  if(mysqli_num_rows($r)>0) {
    while($rr = mysqli_fetch_assoc($r)) {
      $locs[$rr['cl_id']] = $rr['cl_name'];
    }
  }
?>
      <div id="addcontact" class="modal " role="dialog">
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Contact</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form class="addcontactfrm" action="" method="POST">
              <input type="hidden" name="client_id" value="<?=$GLOBALS['id'];?>">
              <input type="hidden" name="type" value="addcontact">
              <input type="hidden" name="customstring" value="">
              <input type="hidden" name="cc_id" value="0">
            <div class="modal-body">
              <table class="table tableborder table-striped table-condensed">
              <tr><td>Name</td><td><input type="text" name='cc_contactname' class='form-control input-sm req' placeholder='Name' /></td></tr>
              <tr><td>Title</td><td><input type="text" name='cc_contacttitle' class='form-control input-sm req' placeholder='Title' /></td></tr>
              <tr><td>Phone</td><td><input type="text" name='cc_contactphone' class='form-control input-sm req' placeholder='Phone' /></td></tr>
              <tr><td>Email</td><td><input type="text" name='cc_contactemail' class='form-control input-sm req' placeholder='Email' /></td></tr>
              <tr><td>Location</td><td>
                <select class="form-control" name="cc_cl_id">
                <option value="0">None</option>
                <option value="-1">Main Location</option>
                <?php
                  foreach($locs as $k => $v) {
                    echo "<option value='{$k}'>{$v}</option>";
                  }
                ?>
                </select>
              </td></tr>
              <tr><td>Notes</td><td><textarea name='cc_contactnotes' class='form-control input-sm req' placeholder='Notes'></textarea></td></tr>
              <tr class="fieldtypes"><td colspan=""></td><td><select name="fieldtype" class="form-control input-xs">
                <?php
                  foreach ($fields as $k => $v) {
                    echo '<option value="'.$v->name.'" data-id=\'' . json_encode($v) . '\'>' . $v->name . '</option>';
                  }

                ?>
                </select>
              <input type="button" class="btn btn-primary addfield" value="Add Field"></td></tr>

              </table>
            </div>
            <div class="modal-footer">

            <input class="btn btn-primary btn-sm savecontact" type="button" value="Save"> <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
              </form>                            
          </div>
        </div>
      </div>


      <div id="addlocation" class="modal " role="dialog">
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Locations</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form class="addlocationfrm" action="" method="POST">
              <input type="hidden" name="client_id" value="<?=$GLOBALS['id'];?>">
              <input type="hidden" name="cl_id" value="0">
              <input type="hidden" name="type" value="addlocation">
            <div class="modal-body">
              <table class="table tableborder table-striped table-condensed">
              <tr><td>Location Name</td><td><input type="text" name='cl_name' class='form-control input-sm req' placeholder='Location Name' /></td></tr>
              <tr><td>Address 1</td><td><input type="text" name='cl_address1' class='form-control input-sm req' placeholder='Address 1' /></td></tr>
              <tr><td>Address 2</td><td><input type="text" name='cl_address2' class='form-control input-sm req' placeholder='Address 2' /></td></tr>
              <tr><td>City</td><td><input type="text" name='cl_city' class='form-control input-sm req' placeholder='City' /></td></tr>
              <tr><td>State</td><td>
                  <select class="form-control" name="cl_state">
                  <?php
                    foreach($state_list as $k => $v) {
                      echo "<option value='{$k}'>{$k}</option>";
                    }
                  ?>
                  </select>
              </td></tr>
              <tr><td>Zip Code</td><td><input type="text" name='cl_zipcode' class='form-control input-sm req' placeholder='Zip' /></td></tr>
              <tr><td>Phone</td><td><input type="text" name='cl_phone' class='form-control input-sm req' placeholder='Phone' /></td></tr>
              <tr><td>Notes</td><td><textarea name='cl_notes' class='form-control input-sm req' placeholder='Notes'></textarea></td></tr>

              </table>
            </div>
            <div class="modal-footer">

            <input class="btn btn-primary btn-sm" type="submit" value="Save"> <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
              </form>                            
          </div>
        </div>
      </div>

      <div class="boxheader">Locations<span class="icon-grp"><?php if($GLOBALS['action']!='edit') {?><img src="<?=$GLOBALS['base_url'];?>images/plus.png" data-toggle="modal" data-target="#addlocation"><?php } ?></span></div>

<?php
  $q = "SELECT * FROM clientlocations WHERE cl_client_id = {$GLOBALS['id']} AND cl_deletedate IS NULL ORDER BY cl_city";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($rr = mysqli_fetch_assoc($r)) {
  ?>
    <div class="row no-gutters clientlocationwrapper">
      <div class="col-12 row no-gutters my-1 table-bordered locationinfo small">
        <div class="col-12 p-1 cl_name bb-light" data-val="<?=$rr['cl_name'];?>" data-toggle="collapse" href="#collapse<?=$rr['cl_id'];?>" role="button" aria-expanded="false" aria-controls="collapse<?=$rr['cl_id'];?>"><strong><?= $rr['cl_name'];?></strong></div>

        <div class="collapse col-12 row no-gutters" id="collapse<?=$rr['cl_id'];?>">
          <div class="p-1 col-4"><strong>Address 1</strong></div><div class="col-8 cl_address1" data-val="<?=$rr['cl_address1'];?>"><?= $rr['cl_address1'];?></div>
          <div class="p-1 col-4 alt-color"><strong>Address 2</strong></div><div class="col-8 cl_address2 alt-color" data-val="<?=$rr['cl_address2'];?>"><?= $rr['cl_address2'];?></div>
          <div class="p-1 col-4"><strong>City</strong></div><div class="col-8 cl_city" data-val="<?=$rr['cl_city'];?>"><?= $rr['cl_city'];?></div>
          <div class="p-1 col-4 alt-color"><strong>State</strong></div><div class="col-8 cl_state alt-color" data-val="<?=$rr['cl_state'];?>"><?= $rr['cl_state'];?></div>
          <div class="p-1 col-4"><strong>Zip Code</strong></div><div class="col-8 cl_zipcode" data-val="<?=$rr['cl_zipcode'];?>"><?= $rr['cl_zipcode'];?></div>
          <div class="p-1 col-4"><strong>Phone</strong></div><div class="col-8 cl_phone" data-val="<?=$rr['cl_phone'];?>"><?= $rr['cl_phone'];?></div>
          <div class="p-1 col-4 alt-color"><strong>Notes</strong></div><div class="col-8 cl_notes alt-color" data-val="<?=$rr['cl_notes'];?>"><?= $rr['cl_notes'];?></div>


        <div class="col-12 text-right info p-1" data-id="<?=$rr['cl_id'];?>" data-name="<?=$rr['cl_name'];?>" data-table="clientlocations"><img src="<?=$GLOBALS['base_url'];?>images/edit.png" class="edit" title="Edit" data-toggle="modal" data-target="#addlocation" style="height:28px;"> <img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="clientlocations" style="height:28px;"></div>

        </div>
      </div>
    </div>

<!--
      <table class="table table-striped tableborder table-condensed">
        <tr><td><strong>Name</strong></td><td class="cl_name" data-val="<?=$rr['cl_name'];?>"><?= data_val('cl_name',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Name',$extras='required','');?></td></tr>
        <tr><td><strong>Address 1</strong></td><td class="cl_address1" data-val="<?=$rr['cl_address1'];?>"><?= data_val('cl_address1',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Address 1',$extras='required','');?></td></tr>
        <tr><td><strong>Address 2</strong></td><td class="cl_address1" data-val="<?=$rr['cl_address2'];?>"><?= data_val('cl_address2',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Address 2',$extras='required','');?></td></tr>
        <tr><td><strong>City</strong></td><td class="cl_city" data-val="<?=$rr['cl_city'];?>"><?= data_val('cl_city',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='City',$extras='required','');?></td></tr>
        <tr><td><strong>State</strong></td><td class="cl_state" data-val="<?=$rr['cl_state'];?>"><?= data_val('cl_state',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='State',$extras='required','');?></td></tr>        
        <tr><td><strong>Zip Code</strong></td><td class="cl_zipcode" data-val="<?=$rr['cl_zipcode'];?>"><?= data_val('cl_zipcode',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Zip Code',$extras='required','');?></td></tr>
        <tr><td><strong>Notes</strong></td><td class="cl_notes" data-val="<?=$rr['cl_notes'];?>"><?= data_val('cl_notes',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Notes',$extras='required','');?></td></tr>
        
        <tr data-id="<?=$rr['cl_id'];?>" data-name="<?=$rr['cl_name'];?>" data-table="clientlocations"><td></td><td style="text-align:right;"><img src="<?=$GLOBALS['base_url'];?>images/edit.png" class="edit" title="Edit" data-toggle="modal" data-target="#addlocation"> <img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete"></td></tr>
      </table>
-->
  <?php
    }
  } else {

  }
?>


      <div class="boxheader">Contacts<span class="icon-grp"><?php if($GLOBALS['action']!='edit') {?><img src="<?=$GLOBALS['base_url'];?>images/plus.png" data-toggle="modal" data-target="#addcontact"><?php } ?></span></div>

<?php
  $q = "SELECT * FROM clientcontacts LEFT OUTER JOIN clientlocations ON cl_id = cc_cl_id WHERE cc_client_id = {$GLOBALS['id']} AND cc_deletedate IS NULL ORDER BY cc_contactname";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($rr = mysqli_fetch_assoc($r)) {
  ?>


    <div class="row no-gutters clientlocationwrapper">
      <div class="col-12 row no-gutters my-1 table-bordered contactinfo small">
        <div class="col-12 cc_contactname bb-light p-1" data-val="<?=$rr['cc_contactname'];?>" data-toggle="collapse" href="#collapse<?=$rr['cc_id'];?>" role="button" aria-expanded="false" aria-controls="collapse<?=$rr['cc_id'];?>"><strong><?= $rr['cc_contactname'];?></strong> - <?=$rr['cc_contacttitle'];?></div>

        <div class="collapse col-12 row no-gutters" id="collapse<?=$rr['cc_id'];?>">
          <div class="col-4 p-1"><strong>Name</strong></div><div class="col-8 cc_contactname" data-val="<?=$rr['cc_contactname'];?>"><?= $rr['cc_contactname'];?></div>
          <div class="col-4 p-1 alt-color"><strong>Title</strong></div><div class="col-8 cc_contacttitle alt-color" data-val="<?=$rr['cc_contacttitle'];?>"><?= $rr['cc_contacttitle'];?></div>
          <div class="col-4 p-1"><strong>Phone</strong></div><div class="col-8 cc_contactphone" data-val="<?=$rr['cc_contactphone'];?>"><?= $rr['cc_contactphone'];?></div>
          <div class="col-4 p-1 alt-color"><strong>Email</strong></div><div class="col-8 cc_contactemail alt-color" data-val="<?=$rr['cc_contactemail'];?>"><a href="mailto:<?= $rr['cc_contactemail'];?>" target="_blank"><?= $rr['cc_contactemail'];?></a></div>
          <div class="col-4 p-1"><strong>Location</strong></div><div class="col-8 cc_cl_id" data-val="<?=$rr['cc_cl_id'];?>">
            <?php
              if($rr['cc_cl_id'] == -1) {
                echo 'Main Location';
              } else {
                echo @$locs[$rr['cc_cl_id']];
              }
            ?>
          </div>
          <div class="col-4 p-1 alt-color"><strong>Notes</strong></div><div class="col-8 cc_contactnotes alt-color" data-val="<?=$rr['cc_contactnotes'];?>"><?= $rr['cc_contactnotes'];?></div>
        <?php
          if($rr['cc_contactfields']!='' && $rr['cc_contactfields']!=']') {
            $fields = json_decode($rr['cc_contactfields']);
            echo '<div class="col-12 customrow row no-gutters" data-val=\''.$rr['cc_contactfields'].'\'>';
            foreach ($fields as $k => $v) {
              $age='';
              if($v->type=='date') {
                $tz  = new DateTimeZone('America/Chicago');
                $age = '('.DateTime::createFromFormat('n/j/Y', date('n/j/Y',strtotime($v->value)), $tz)->diff(new DateTime('now', $tz))->y;
                if(strpos($v->name,'irthday')) {
                  $age .= ' years old)';
                } else {
                  $age .= ' years)';
                }
                $v->value = date('n/j/Y',strtotime($v->value));
              }
              echo '<div class="col-4 p-1"><strong>' . $v->name . '</strong></div><div class="col-8">' . $v->value . ' ' . $age . '</div>';
            }
            echo '</div>';
          }
        ?>
        <div class="col-12 text-right info p-1" data-id="<?=$rr['cc_id'];?>" data-name="<?=$rr['cc_contactname'];?>" data-table="clientcontacts"><img src="<?=$GLOBALS['base_url'];?>images/edit.png" class="edit" title="Edit" data-toggle="modal" data-target="#addcontact" style="height:28px;"> <img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="clientcontacts" style="height:28px;"></div>
        </div>
         
      </div>
    </div>
<!--
      <table class="table table-striped tableborder table-condensed">
        <tr><td><strong>Name</strong></td><td class="cc_contactname" data-val="<?=$rr['cc_contactname'];?>"><?= data_val('cc_contactname',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Name',$extras='required','');?></td></tr>
        <tr><td><strong>Title</strong></td><td class="cc_contacttitle" data-val="<?=$rr['cc_contacttitle'];?>"><?= data_val('cc_contacttitle',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Title',$extras='required','');?></td></tr>
        <tr><td><strong>Phone</strong></td><td class="cc_contactphone" data-val="<?=$rr['cc_contactphone'];?>"><?= data_val('cc_contactphone',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Phone',$extras='required','');?></td></tr>
        <tr><td><strong>Email</strong></td><td class="cc_contactemail" data-val="<?=$rr['cc_contactemail'];?>"><?= data_val('cc_contactemail',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Email',$extras='required','');?></td></tr>
        <tr><td><strong>Location</strong></td><td class="cc_cl_id" data-val="<?=$rr['cc_cl_id'];?>"><?= data_val('cl_name',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Location',$extras='required','');?></td></tr>
        <tr><td><strong>Notes</strong></td><td class="cc_contactnotes" data-val="<?=$rr['cc_contactnotes'];?>"><?= data_val('cc_contactnotes',@$rr,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Notes',$extras='required','');?></td></tr>
        <?php
          if($rr['cc_contactfields']!='' && $rr['cc_contactfields']!=']') {
            $fields = json_decode($rr['cc_contactfields']);
            foreach ($fields as $k => $v) {
              $age='';
              if($v->type=='date') {
                $tz  = new DateTimeZone('America/Chicago');
                $age = '('.DateTime::createFromFormat('n/j/Y', date('n/j/Y',strtotime($v->value)), $tz)->diff(new DateTime('now', $tz))->y;
                if(strpos($v->name,'irthday')) {
                  $age .= ' years old)';
                } else {
                  $age .= ' years)';
                }
                $v->value = date('n/j/Y',strtotime($v->value));
              }
              echo '<tr class="customrow" data-val=\''.$rr['cc_contactfields'].'\'><td><strong>' . $v->name . '</strong></td><td>' . $v->value . ' ' . $age . '</td></tr>';
            }
          }
        ?>
        <tr data-id="<?=$rr['cc_id'];?>" data-name="<?=$rr['cc_contactname'];?>" data-table="clientcontacts"><td></td><td style="text-align:right;"><img src="<?=$GLOBALS['base_url'];?>images/edit.png" class="edit" title="Edit" data-toggle="modal" data-target="#addcontact"> <img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete"></td></tr>
      </table>
-->
  <?php
    }
  } else {

  }
?>



      <div class="col-12 m-auto p-0">
        <div class="boxheader">Colors<span class="icon-grp"><?php if($GLOBALS['action']!='edit') {?><img src="<?=$GLOBALS['base_url'];?>images/plus.png" data-toggle="modal" data-target="#addcolor"><?php } ?></span></div>
        <table class="table table-condensed">
          <tr><th>Name</th><th>Part No</th><th></th></tr>
        <?php
          $q = "SELECT DISTINCT col.ItemCode AS code, col.ItemCodeDesc AS descrip, eq_name, customer_colors.*
            FROM customer_colors 
            LEFT OUTER JOIN materials col ON col.material_id = custcol_col_no
            LEFT OUTER JOIN materials resin ON resin.material_id = custcol_base_resin_no
            JOIN equipment ON eq_id = custcol_spectro
            WHERE custcol_client_id = $id
            AND custcol_deletedate IS NULL";
//echo $q;
          $r = mysqli_query($conn,$q);
          $colors = array();
          if(mysqli_num_rows($r)>0) {
            while($col = mysqli_fetch_assoc($r)) {
              $colors[] = $col;
            }

            $unique_colors = array_unique(array_column($colors, 'custcol_col_no'));

            foreach ($unique_colors as $k => $v) {
              $i = 0;
              foreach ($colors as $kk => $vv) {
                if($v == $vv['custcol_col_no']) {

                  $obs = array();
                  $qq = "SELECT DISTINCT *
                    FROM qc_color_observations 
                    JOIN customer_colors ON custcol_id = qc_c_obs_custcol_id
                    WHERE qc_c_obs_custcol_id = {$vv['custcol_id']}
                    AND qc_c_obs_deletedate IS NULL
                    ORDER BY qc_c_obs_stampdate DESC
                    LIMIT 5";
                //echo $qq;
                  $rr = mysqli_query($conn,$qq);
                  if(mysqli_num_rows($r)>0) {
                    while($rrow = mysqli_fetch_assoc($rr)) {
                      $obs[] = $rrow;
                    }
                  }

                  if($i==0) {
                    echo '<tr data-id="'.$vv['custcol_id'].'">
                        <td data-toggle="collapse" data-target=".custColor_'.$vv['custcol_col_no'].'" role="button" aria-expanded="false" aria-controls="custColor_'.$vv['custcol_col_no'].'">'.$vv['code'].'</td>
                        <td data-toggle="collapse" data-target=".custColor_'.$vv['custcol_col_no'].'" role="button" aria-expanded="false" aria-controls="custColor_'.$vv['custcol_col_no'].'">'.$vv['descrip'].'</td>
                      </tr>';
                  }
                  echo '<tr class="collapse custColor_'.$vv['custcol_col_no'].'" id="" style="background:#f9f9f9;">
                      <td colspan="2" style="padding-left:15px;">
                        <table cellspacing=0 cellpadding=0 style="background:#f9f9f9;width:100%">
                          <tr data-type="customer_color" data-table="custcolor" data-id="'.$vv['custcol_id'].'">
                            <td style="border:0;padding:0 .5rem;">'.$vv['eq_name'].'</td>
                            <td style="border:0;padding:0 .5rem;text-align:right;">
                              <a href="#" class="text-danger delete ml-3 pointer">Delete</a>
                              <a href="#" class="edit-custcolor ml-3" data-id="'.$vv['custcol_id'].'" data-toggle="modal" data-target="#addcolor">Edit</a>
                              <a href="#" class="add-custcolor-reading ml-3" data-id="'.$vv['custcol_id'].'" data-toggle="modal" data-target="#qc_record">Add Reading</a>
                            </td>
                          </tr>';

                  if(is_array($obs) && sizeof($obs) > 0) {
                    ?>
                    <tr><td colspan="2">

                      <table class="table table-striped table-bordered table-condensed qc-table" style="width:100%!important;">
                        <thead><tr><th>Type</th><th>Value</th><th>Tol</th></tr></thead>
                      <?php
                        $fields = array(
                          "l",
                          "a",
                          "b",
                          "de",
                          "deCMC"
                        );
                //print_r($obs);
                        foreach ($fields as $field) {
                          $tol = $vv['custcol_'.strtolower($field).'_tol'];
                          $nom = $vv['custcol_'.strtolower($field)];
                          echo '<tr><td>'.$field.'</td><td>'.$nom.'</td><td>'.$tol.'</td>';
                          foreach ($obs as $vvv) {
                            $val = $vvv['qc_c_obs_'.strtolower($field)];
                            $bg = 'bg-green';
                            if($tol == 0 || $tol == '') {
                              $bg = '';
                            } elseif($val > ($nom+$tol) || $val < ($nom-$tol)) {
                              $bg = 'bg-red text-white';
                            } elseif($val >= (($nom+$tol)*.7) || $val <= (($nom-$tol)*.7)) {
                              $bg = 'bg-yellow';
                            }
                            echo '<td class="'.$bg.' text-center">'.$val.'</td>';
                          }
                          echo '</tr>';

                        }

                        echo '<tr><td></td><td></td><td></td>';
                        foreach ($obs as $vvv) {
                          echo '<td class="text-center small font-weight-bold">'.date('g:ia', strtotime($vvv['qc_c_obs_stampdate'])).'<br>'.date('n/j/Y', strtotime($vvv['qc_c_obs_stampdate'])).'</td>';
                        }
                        echo '</tr>';
                        
                        if($_SESSION['user']['user_ut_id']==1) {
                          echo '<tr><td></td><td></td><td></td>';
                          foreach ($obs as $vvv) {
                            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vvv['qc_c_obs_id'].'" data-table="qc_color_observations" data-target="qc_color_observations" >&times;</a></td>';
                          }
                          echo '</tr>';
                        }

                        
                      ?>
                      </table>

                    </td></tr>
                    <?php
                  }

                  echo '</table>
                      </td>
                    </tr>';
                $i++;
                }
              }
            }
          } else {
            echo '<tr><td>No colors found</td></tr>';
          }

          $spect = array();
          $q = "SELECT * FROM equipment WHERE eq_eqtype_id = 24";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $spect[] = $row;
            }
          }
         
        ?>
        </table>
      </div>


      <div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <form action="" method="post">
            <input type="hidden" name="qc_c_obs_qc_c_id" value="">

            <div class="modal-content">
              <div class="modal-header flex-wrap">
                <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
                <div><strong>Spectro:</strong> <span class="spectro"></span></div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row mb-2">
                  <div class="col-2">
                    Label
                  </div>
                  <div class="col-3">
                    Nominal
                  </div>
                  <div class="col-3">
                    Tolerance
                  </div>
                  <div class="col-4">
                    Reading
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    L
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_nom_l" class="form-control" placeholder="L value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_tol_l" class="form-control" placeholder="L value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_l" class="form-control" placeholder="L value" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    a
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_nom_a" class="form-control" placeholder="a value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_tol_a" class="form-control" placeholder="a value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_a" class="form-control" placeholder="a value" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    b
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_nom_b" class="form-control" placeholder="b value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_tol_b" class="form-control" placeholder="b value" readonly="true" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_b" class="form-control" placeholder="b value" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    DE
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                    </div>   
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_tol_de" class="form-control" placeholder="DE value" readonly="true" autocomplete="off">
                    </div>   
                  </div>
                  <div class="col-4">
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    DEcmc
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                    </div>    
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <input type="text" name="qc_c_obs_tol_decmc" class="form-control" placeholder="DEcmc value" readonly="true" autocomplete="off">
                    </div>    
                  </div>
                  <div class="col-4">
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- EDIT COLOR VALUES -->
      <div class="modal " id="addcolor" tabindex="-1" role="dialog" aria-labelledby="addcolorLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <form method="POST" id="custcolor_form">
              <input type="hidden" name="custcol_id" value="0">
              <input type="hidden" name="custcol_color_no" value="0" class="color_no">
              <input type="hidden" name="custcol_base_resin_no" value="0" class="resin_no">
              <input type="hidden" name="color-data" value="">
              <div class="modal-header">
                <h5 class="modal-title" id="addcolorLabel">Color</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row mb-2">
                  <div class="col-2">
                    Label
                  </div>
                  <div class="col-5">
                    Nominal
                  </div>
                  <div class="col-5">
                    Tolerance
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    L
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_l" class="form-control" placeholder="L value" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_l_tol" class="form-control" placeholder="L tolerance" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    a
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_a" class="form-control" placeholder="a value" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_a_tol" class="form-control" placeholder="a tolerance" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    b
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_b" class="form-control" placeholder="b value" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_b_tol" class="form-control" placeholder="b tolerance" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    DE
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                    </div>   
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_de_tol" class="form-control" placeholder="DE tolerance" autocomplete="off">
                    </div>   
                  </div>
                  <div class="col-4">
                  </div>
                </div>
                <div class="row" style="align-items: baseline;">
                  <div class="col-2">
                    DEcmc
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                    </div>    
                  </div>
                  <div class="col-5">
                    <div class="form-group">
                      <input type="text" name="custcol_decmc_tol" class="form-control" placeholder="DEcmc tolerance" autocomplete="off">
                    </div>    
                  </div>
                  <div class="col-4">
                  </div>
                </div>

                <div class="form-group p-relative" id="color_no">
                  <input type="text" class="form-control input-sm material_auto custcolor w-100" name="color_no" placeholder="Color Number" autocomplete="off">
                  <div class="srch_results material_results"></div>
                </div>
                <div class="form-group p-relative" id="resin_no">
                  <input type="text" class="form-control input-sm material_auto custcolor w-100" name="resin_no" placeholder="Base Resin No" autocomplete="off">
                  <div class="srch_results material_results"></div>
                </div>
                <div class="form-group">
                  <textarea name="custcol_desc" class="form-control w-100" placeholder="Description"></textarea>
                </div>
                <div class="form-group">
                  <select name="custcol_spectro" class="form-control">
                    <option value="">Choose One</option>
                    <?php
                      foreach ($spect as $k => $v) {
                      ?>
                        <option value="<?php echo $v['eq_id'];?>"><?php echo $v['eq_name'];?></option>
                      <?php
                      }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <input type="text" name="custcol_spectro_file" class="form-control" placeholder="Spectro File Name" autocomplete="off">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
              </div>
            </form>
          </div>
        </div>
      </div>







      <div class="col-12 m-auto p-0">
        <?php
          notes($id,'customer',$conn,$pageaction);
        ?>
      </div>

</div> <!-- col-md-4 -->




<?php
  $wpsel = '';
  $ipsel = 'selected';
  $wpshow = 'noshow';
  $ipshow = '';
  $q = "SELECT DISTINCT client_id AS thisid
    FROM clients 
    JOIN wp_quotes on wpq_client_id = client_id
    WHERE client_id = {$GLOBALS['id']}
   AND (wpq_deletedate IS NULL OR wpq_deletedate < '1971-01-01')
        
    UNION

    SELECT DISTINCT leads_id AS thisid
    FROM wp_leads 
    LEFT OUTER JOIN wp_leads_contractors ON lc_leads_id = leads_id
    WHERE (leads_owner_id = {$GLOBALS['id']} OR leads_arch_id = {$GLOBALS['id']} OR leads_gc_id = {$GLOBALS['id']} OR lc_client_id = {$GLOBALS['id']}) 
    AND lc_deletedate IS NULL";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    $wpsel = 'selected';
    $ipsel = '';
    $wpshow = '';
    $ipshow = 'noshow';
  }
?>
<div class="col-md-8">

      <div class="col-12 m-auto pb-5">
        <div class="boxheader">Actions<span class="icon-grp"><?php if($GLOBALS['action']!='edit') {?><img src="<?=$GLOBALS['base_url'];?>images/plus.png" data-toggle="modal" data-target="#addactions"><?php } ?></span></div>
        <?php

          //displayActions($id,'la_client_id',$conn);


          echo '<br><br><table class="table table-condensed table-striped tableborder"><thead><tr><th>Action</th><th>Note</th><th>Assigned To</th><th>Action Date</th><th>Completed</th><th></th></tr></thead><tbody>';
          $hidden = '';
          $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
            FROM wp_leads_actions 
            JOIN wp_leads_action_types ON action_id = la_action_id 
            JOIN users ON user_id = la_user_id
            WHERE la_client_id = $id 
            ORDER BY la_actiondate DESC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            if($_SESSION['user']['user_ut_id']==1 || $_SESSION['user']['user_ut_id']==4 || $_SESSION['user']['user_ut_id']==5) {
              $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
            }

            while($actions = mysqli_fetch_assoc($r)) {
              $text = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $actions['la_note']);
              $overdue=$past='';
              $markcomplete = '<img src="' . $GLOBALS['base_url'] . '/images/checkmark.png" class="markcomplete" title="Mark Completed" data-target="#completeactions" data-toggle="tooltip"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editaction" title="Edit">';
              if(strtotime($actions['la_actiondate']) < strtotime(date('n/j/y',time()))) {
                if(nullDate($actions['la_completedate'],'n/j/y','')!='') {
                  $past = 'past';
                  $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $actions['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
                } else {
                  $overdue = 'overdue';
                }
              }
              if(nullDate($actions['la_completedate'],'n/j/y','')!='') {
                $past = 'past';
                $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $actions['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
              }

              $json_ary = htmlspecialchars(json_encode($actions), ENT_QUOTES, 'UTF-8');

              if(nullDate($actions['la_completedate'],'n/j/y','')=='') {
                echo '<tr class="' . $overdue . ' ' . $past . ' actionitem actionrow" data=\'' . $json_ary . '\' data-id="' . $actions['la_id'] . '" data-name="" data-table="wp_leads_actions"><td>' . $actions['action_title'] . '</td>
                  <td><div style="width:350px;"><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                  <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                  <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';
              } else {
                $hidden .= '<tr class="hiddenrows actionitem actionrow" data=\'' . $json_ary . '\' data-id="' . $actions['la_id'] . '" data-name="" data-table="wp_leads_actions"><td>' . $actions['action_title'] . '</td>
                  <td><div style="width:350px;"><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                  <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                  <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';
              }
            }
            if($hidden!='') {
              echo $hidden;
              echo '<tr><td colspan=6 align=center class="viewall">View All &#9660;</td></tr>';
            }
          }
          echo '</tbody></table>';


          echo addActions($conn,'client',$id);
          echo completeActions($conn);

          echo '<div id="editactions" class="modal " role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Action</h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST" action="">
                  <input type="hidden" name="la_id" value="">
                  <div class="modal-body">
                  <table class="table tableborder table-condensed">
                    <tr><td>Type:</td><td>' . getActions($conn) . '</td></tr>
                    <tr><td>Assign To:</td><td>' . getUsers(0,$conn) . '</td></tr>
                    <tr><td>Action Date:</td><td><input type="text" class="form-control input-xs datepicker la_actiondate" value="" name="actiondate"></td></tr>
                    <tr><td colspan=2><textarea class="form-control la_note" style="width:100%;" name="la_note" placeholder="Note"></textarea></td></tr>
                    <tr><td colspan=2><textarea class="form-control la_response" style="width:100%;" name="la_response" placeholder="Response"></textarea></td></tr>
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

        ?>



      <div>
      <div class="col-12"><div class="inpage-nav"><div class="cust-page <?=$ipsel;?>" data-type="ip-content">Itasca Plastics</div><div class="cust-page <?=$wpsel;?>" data-type="wp-content">Wallprotex</div></div></div>
      

      <div class="col-12 ip-content togglepages <?=$ipshow;?>">
        <div class="boxheader">Open Orders</div>
        <table class="table table-striped tableborder table-hover table-condensed">
          <thead>
            <tr><th>WO Number</th><th>Part</th><th>WO Due Date</th><th>Status</th><th>Runtime</th></tr>
          </thead>
          <?php
            $q = "SELECT * 
              FROM orders 
              JOIN parts ON part_id = order_part_id
              JOIN quotes ON quote_id = part_quote_id
              LEFT OUTER JOIN schedule ON sched_order_id = order_id
              WHERE IFNULL(sched_endtime, '2100-01-01') > NOW()
              -- and quote_die_id > 0
              AND quote_client_id = $id
              ORDER BY order_deliverydate DESC";
//echo $q;
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'orders/view/' . $row['order_id'] . '\'" data-id="'.$row['order_id'].'" data-table="orders"><td>' . $row['order_wonumber'] . '</td><td>' . $row['quote_description'] . '</td>
                  <td>'.date("n/j/Y", strtotime($row['order_deliverydate'])).'</td><td>' . getOrderStatus($row['order_id'],$row['sched_id'],$conn) .'</td><td>'.round($row['order_hours']).' hrs</td></tr>';
              }
            }
          ?>

        </table>
      </div>

      <div class="col-12 ip-content togglepages <?=$ipshow;?>">
        <div class="boxheader">Dies</div>
          <table class="table table-striped tableborder table-hover table-condensed">
            <thead>
              <tr><th>Die No</th><th>Description</th><th>Date</th><th>Created By</th></tr>
            </thead>

      <?php
        $q = "SELECT DISTINCT user_first, dies.*  
          FROM dies
          JOIN quotes ON quote_die_id = die_id
          JOIN clients ON client_id = quote_client_id
          JOIN users ON user_id = die_createdby
          WHERE quote_client_id = {$GLOBALS['id']}
          ORDER BY die_createdate DESC";
        $r = mysqli_query($conn,$q);

        $i=0;
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            if($i==10) {
              $end = '<tr class="hiddentable"><td colspan="4" align="center"><strong><span class="showhide">Show More &#9660;</span></strong></td></tr>';
            } elseif($i>=10) {
              echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '\'" data-id="' .$row['die_id'].'" data-name="die" data-table="diess" class="trhidden">
                <td>' . $row['die_number'] . '</td><td>' . $row['die_description'] . '</td>
                <td>' . date("n/j/Y g:ia", strtotime($row['die_createdate'])) . '</td><td>' . $row['user_first'] . '</td></tr>';              
            } else {
              echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '\'" data-id="' .$row['die_id'].'" data-name="die" data-table="diess" class="">
                <td>' . $row['die_number'] . '</td><td>' . $row['die_description'] . '</td>
                <td>' . date("n/j/Y g:ia", strtotime($row['die_createdate'])) . '</td><td>' . $row['user_first'] . '</td></tr>';              
            }
            $i++;
          }
          echo @$end;
        } else {
            echo '<tr><td colspan=4>No dies for this client</td></tr>';

        }
      ?>

        </table>
      </div>


      <div class="col-12 ip-content togglepages <?=$ipshow;?> floatright">
        <div class="boxheader">Parts</div>
          <table class="table table-striped tableborder table-hover table-condensed">
            <thead>
              <tr><th>Part No</th><th>Die No</th><th>Description</th><th>Cust Part No</th><th>Cust Drawing No</th><th>Length</th><th>Date</th><th>Created By</th></tr>
            </thead>

      <?php
        $q = "SELECT * 
          FROM parts 
          JOIN quotes ON quote_id = part_quote_id
          JOIN clients ON client_id = quote_client_id
          JOIN users ON user_id = part_createdby
          LEFT OUTER JOIN dies ON die_id = quote_die_id
          WHERE part_deletedate IS NULL 
          -- AND quote_die_id > 0
          AND quote_client_id = {$GLOBALS['id']}
          ORDER BY part_createdate DESC";
        $r = mysqli_query($conn,$q);

        $i=0;
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            if($i==5) {
              $end = '<tr class="hiddentable"><td colspan="8" align="center"><strong><span class="showhide">Show More &#9660;</span></strong></td></tr>';
            } elseif($i>=5) {
              echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/view/' . $row['part_id'] . '\'" data-id="' .$row['part_id'].'" data-name="part" data-table="parts" class="trhidden">
                <td>' . $row['part_number'] . '</td><td><a href="' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '">' . $row['die_number'] . '</a></td><td>' . $row['quote_description'] . '</td>
                <td>' . $row['part_custpartno'] . '</td><td>' . $row['part_custdrawingno'] . '</td><td>' . floatval($row['part_length']) . ' in.</td>
                <td>' . date("n/j/Y g:ia", strtotime($row['part_createdate'])) . '</td><td>' . $row['user_first'] . '</td></tr>';
            } else {
              echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/view/' . $row['part_id'] . '\'" data-id="' .$row['part_id'].'" data-name="part" data-table="parts">
                <td>' . $row['part_number'] . '</td><td><a href="' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '">' . $row['die_number'] . '</a></td><td>' . $row['quote_description'] . '</td>
                <td>' . $row['part_custpartno'] . '</td><td>' . $row['part_custdrawingno'] . '</td><td>' . floatval($row['part_length']) . ' in.</td>
                <td>' . date("n/j/Y g:ia", strtotime($row['part_createdate'])) . '</td><td>' . $row['user_first'] . '</td></tr>';              
            }
            $i++;
          }
          echo @$end;
        } else {
            echo '<tr><td colspan=8>No parts for this client</td></tr>';

        }
      ?>

        </table>
      </div>


      <div class="col-12 ip-content togglepages <?=$ipshow;?> floatright">
        <div class="boxheader">Quotes</div>
          <table class="table table-striped tableborder table-hover table-condensed">
            <thead>
              <tr><th>Quote No</th><th>Die No</th><th>Description</th><th>Cust Ref</th><th>Revision</th><th>Date</th><th>Created By</th><th width=70></th></tr>
            </thead>

      <?php
        $q = "SELECT *, (SELECT quote_revno FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS revno,
        (SELECT quote_description FROM quotes q2 WHERE q2.quote_parent_id = q.quote_id ORDER BY q2.quote_revno DESC LIMIT 1) AS newdesc,  
        (SELECT quote_custrefno FROM quotes q2 WHERE q2.quote_parent_id = q.quote_id ORDER BY q2.quote_revno DESC LIMIT 1) AS newcustref,  
        (SELECT quote_created FROM quotes q2 WHERE q2.quote_parent_id = q.quote_id ORDER BY q2.quote_revno DESC LIMIT 1) AS newcreated,  
        (SELECT quote_id FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS id
          FROM quotes q
          JOIN clients ON client_id = quote_client_id 
          JOIN users ON user_id = quote_createdby 
          LEFT OUTER JOIN dies ON die_id = quote_die_id
          WHERE quote_revno = 0 
          AND quote_client_id = {$GLOBALS['id']}
          -- AND quote_die_id > 0
          ORDER BY quote_created DESC";
        $r = mysqli_query($conn,$q);

        $i=0;
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $dieno = $row['quote_die_id']==0?'':$row['die_number'];
            $qtid = $row['quote_id'];
            if($row['id']!='') {
              $qtid = $row['id'];
            }
            $rev = '';
            if($row['revno']!='') {
              $rev = 'R'.$row['revno'];
            }

            if($i==5) {
              $end = '<tr class="hiddentable"><td colspan="8" align="center"><strong><span class="showhide">Show More &#9660;</span></strong></td></tr>';
            }
            if($i>=5) {
              echo '<tr class="pointer trhidden" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$qtid.'\'"><td>' . $row['quote_id'] . '</td>
                <td><a href="' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '">' . $row['die_number'] . '</a></td><td>' . @$row['newdesc'] . '</td><td>' . $row['newcustref'] . '</td><td>' . $rev . '</td><td>' . date('n/j/Y g:ia',strtotime($row['newcreated'])) . '</td><td>' . $row['user_first'] . '</td>
                <td style="white-space:nowrap;">
                <a class="quotepreview" data-fancybox-type="iframe" href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'/?preview=true">
                  <!--<button type="button" class="btn btn-default btn-sm">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/preview.png" title="Quote Form">
                  <!--</button>-->
                </a>

                <a href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'">
                  <!--<button type="button" class="btn btn-default btn-sm createpdf" data-href="">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/pdf.png" title="Create PDF" alt="" class="createpdf">
                  <!--</button>-->
                </a>
                <a href="'.$GLOBALS['base_url'].'includes/export.php/?rpttype=ffr-quote&id='.$qtid.'&filename=FFRReport">
                  <!--<button type="button" class="btn btn-default btn-sm createpdf" data-href="">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/xls.png" title="Export Pricing" alt="" class="createpdf">
                  <!--</button>-->
                </a></td></tr>';
            } else {
              echo '<tr class="pointer" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$qtid.'\'"><td>' . $row['quote_id'] . '</td>
                <td><a href="' . $GLOBALS['base_url'] . 'dies/view/' . $row['die_id'] . '">' . $row['die_number'] . '</a></td><td>' . @$row['newdesc'] . '</td><td>' . $row['newcustref'] . '</td><td>' . $rev . '</td><td>' . date('n/j/Y g:ia',strtotime($row['newcreated'])) . '</td><td>' . $row['user_first'] . '</td>
                <td style="white-space:nowrap;">
                <a class="quotepreview" data-fancybox-type="iframe" href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'/?preview=true">
                  <!--<button type="button" class="btn btn-default btn-sm">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/preview.png" title="Quote Form">
                  <!--</button>-->
                </a>

                <a href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'">
                  <!--<button type="button" class="btn btn-default btn-sm createpdf" data-href="">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/pdf.png" title="Create PDF" alt="" class="createpdf">
                  <!--</button>-->
                </a>
                <a href="'.$GLOBALS['base_url'].'includes/export.php/?rpttype=ffr-quote&id='.$qtid.'&filename=FFRReport">
                  <!--<button type="button" class="btn btn-default btn-sm createpdf" data-href="">-->
                    <img src="' . $GLOBALS['base_url'] . 'images/xls.png" title="Export Pricing" alt="" class="createpdf">
                  <!--</button>-->
                </a></td></tr>';
              
            }

            $i++;
          }
          echo @$end;
        } else {
            echo '<tr><td colspan=8>No quotes for this client</td></tr>';

        }
      ?>

        </table>
      </div>




      <div class="col-12 floatright togglepages wp-content <?=$wpshow;?>">
        <div class="boxheader">Wallprotex Quotes<input class="btn btn-primary btn-sm headerbtn" type="button" value="Add" onclick="location.href='<?=$GLOBALS['base_url'];?>wallprotex/quotes/add/?client=<?=$id;?>'"></div>
          <table class="table table-striped tableborder table-hover table-condensed">
            <thead>
              <tr><th>Quote No</th><th>Project</th><th>Created Date</th><th>Delivery Date</th></tr>
            </thead>

        <?php
          $q = "SELECT * FROM wp_quotes WHERE wpq_client_id = $id AND (wpq_deletedate IS NULL OR wpq_deletedate < '1971-01-01') ORDER BY wpq_id DESC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            $i = 0;
            while($row = mysqli_fetch_assoc($r)) {
              $date = $row['wpq_deliverydate']==0?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));
              $date = nullDate($row['wpq_deliverydate'],"n/j/Y","Not Set");
              $hide = '';
              if($i > 10) {
                $hide = 'hiddenrows';
              }
              echo '<tr onclick="location.href=\''.$GLOBALS['base_url'].'wallprotex/quotes/view/'.$row['wpq_id'].'\'" class="'.$hide.'" data-id="'.$row['wpq_id'].'" data-table="wp_quotes">
                  <td>' . $row['wpq_id'] . '</td><td>' . $row['wpq_name'] . '</td><td>' . date("n/j/Y",strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td>
                  <td><img src="http://localhost/itascaplastics/images/minus.png" class="delete" title="" data-original-title="Delete" style="width:20px;height:20px;"></td>
                </tr>';
              $i++;
            }
            if($i > 10) {
              echo '<tr class=""><td colspan="5" align="center"><strong><span class="viewall">Show More &#9660;</span></strong></td></tr>';
            }
          }
        ?>
        </table>
      </div>


      <div class="col-12 floatright togglepages wp-content <?=$wpshow;?>">
        <div class="boxheader">Wallprotex Projects</div>
        <table class="table table-striped table-condensed table-hover sort-table">
        <thead>
        <tr class="exclude avoid-hover"><th>Project No</th><th>Name</th><th>Quote</th><th>Created Date</th><th>Delivery Date</th><th>Completed</th><th>Actions</th></tr>
        </thead>
        <?php
          $q = "SELECT DISTINCT *, CASE 
                WHEN wpq_deliverydate < '1970-12-01' THEN '2100-01-01'
                ELSE wpq_deliverydate
              END AS dateorder
            FROM wp_projects 
            JOIN wp_quotes on wpq_id = wpp_wpq_id
            JOIN clients ON client_id = wpq_client_id
            WHERE wpp_deletedate IS NULL
            AND (wpp_completedate IS NULL
              OR wpp_completedate < '1970-12-01')
            AND client_id = $id
            ORDER BY dateorder ASC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $date = ($row['wpq_deliverydate']==0 || date("Y",strtotime($row['wpq_deliverydate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));
//
              echo '<tr class="pointer" onClick="window.open(\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['wpp_id'] . '\')" data-id="' . $row['wpp_id'] . '" data-name="" data-table="wp_projects">
                <td>' . $row['wpp_id'] . '</td><td>' . $row['wpq_name'] . '</td><td>' . $row['wpq_id'] . '</td><td>' . date("n/j/Y", strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td><td></td><td>
                <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
            }
          }  

          $q = "SELECT DISTINCT *, CASE 
                WHEN wpq_deliverydate < '1970-12-01' THEN '2100-01-01'
                ELSE wpq_deliverydate
              END AS dateorder
            FROM wp_projects 
            JOIN wp_quotes on wpq_id = wpp_wpq_id
            JOIN clients ON client_id = wpq_client_id
            WHERE wpp_deletedate IS NULL
            AND (wpp_completedate IS NOT NULL
              OR wpp_completedate > '1980-12-01')
            AND client_id = $id
            ORDER BY dateorder ASC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $date = ($row['wpq_deliverydate']==0 || date("Y",strtotime($row['wpq_deliverydate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));
              $compdate = ($row['wpp_completedate']==0 || date("Y",strtotime($row['wpp_completedate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpp_completedate']));
//
              echo '<tr class="pointer hiddenrows" onClick="window.open(\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['wpp_id'] . '\')" data-id="' . $row['wpp_id'] . '" data-name="" data-table="wp_projects">
                <td>' . $row['wpp_id'] . '</td><td>' . $row['wpq_name'] . '</td><td>' . $row['wpq_id'] . '</td><td>' . date("n/j/Y", strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td><td>' . $compdate . '</td><td>
                <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
            }
            echo '<tr><td colspan="7" align="center"><strong><span class="viewall">View Completed &#9660;</span></strong></td></tr>';
          }  

        ?>
        </table>
      </div>


      <div class="col-12 floatright togglepages wp-content <?=$wpshow;?>">
        <div class="boxheader">Leads</div>
        <table class="table table-striped tableborder table-condensed sort-table">
          <thead>
            <tr><th>Number</th><th>Title</th><th>Value</th><th>Stage</th><th>Bid Date</th></tr>
          </thead>
          <tbody>
            <?php
              $q = "SELECT DISTINCT wp_leads.* 
                FROM wp_leads 
                JOIN wp_leads_stages ON stage_id = leads_stage_id
                LEFT OUTER JOIN wp_leads_contractors ON lc_leads_id = leads_id
                LEFT OUTER JOIN wp_quotes ON wpq_id = leads_wpq_id
                WHERE (leads_owner_id = {$GLOBALS['id']} OR leads_arch_id = {$GLOBALS['id']} OR leads_gc_id = {$GLOBALS['id']} OR lc_client_id = {$GLOBALS['id']})
                AND lc_deletedate IS NULL
                ORDER BY stage_sort DESC,leads_biddate DESC";
              $r = mysqli_query($conn,$q);

              if(mysqli_num_rows($r)>0) {
                $i = 0;
                while($rr = mysqli_fetch_assoc($r)) {
                  $hide = '';
                  if($i > 10) {
                    //$hide = 'hiddenrows';
                  }
                  echo '<tr class="'.$hide.'">
                      <td><a href="'.$GLOBALS['base_url'].'wallprotex/leads/view/'.$rr['leads_id'].'" target="_blank">' . $rr['leads_project_number'] . '</a></td>
                      <td><a href="'.$GLOBALS['base_url'].'wallprotex/leads/view/'.$rr['leads_id'].'" target="_blank">' . $rr['leads_title'] . '</a></td>
                      <td>$'.number_format(getQuoteTotals($rr['leads_wpq_id'],$conn)['grandtotal'] ?? 0,2).'</td>
                      <td>$'.number_format($rr['wpq_value'] ?? 0,2).'</td>
                      <td>' . @getLeadsStage($rr['leads_id'],$conn) . '</td>
                      <td>' . nullDate($rr['leads_biddate'] ?? "","n/j/Y",$nulltext=false) . '</td>
                    </tr>';
                  $i++;
                }
                if($i > 10) {
                  //echo '<tr class=""><td colspan="4" align="center"><strong><span class="viewall">Show More &#9660;</span></strong></td></tr>';
                }
              }
            ?>
          </tbody>
        </table>
      </div>

      <div class="col-12 floatright togglepages wp-content <?=$wpshow;?>">
        <div class="boxheader">Purchase History</div>
        <table class="table table-striped tableborder table-condensed">
        <tr><th>Series</th><th>Quantity</th></tr>
          <?php
            $q = "SELECT wp_name, SUM(wpqi_quantity) AS qty
              FROM wp_quotes
              JOIN wp_projects ON wpp_wpq_id = wpq_id
              JOIN wp_project_picklist ON wpppl_wpp_id = wpp_id
              JOIN wp_productlines ON wppl_id = wpppl_wppl_id
              JOIN wp_series ON wp_id = wppl_wp_id
              JOIN wp_quote_items ON wpqi_id = wpppl_wpqi_id
              WHERE wpp_completedby > 0
              AND wpp_deletedate IS NULL
              AND wpq_client_id = {$GLOBALS['id']}
              GROUP BY wp_name, wp_sort
              ORDER BY wp_sort";
//echo $q;
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($rr = mysqli_fetch_assoc($r)) {
                echo '<tr><td>' . $rr['wp_name'] . '</td><td>' . number_format($rr['qty'],2) . '</td></tr>';
              }
            }
          ?>
        </table>
      </div>


      <div class="col-12 floatright togglepages wp-content <?=$wpshow;?>">
        <div class="boxheader">Wallprotex Discounts</div>
          <form name="wp-discount" action="" method="POST">
          <input type="hidden" name="csd_client_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
          <tr><th>Series</th><th>Discount</th><th></th></tr>
            <?php
              $q = "SELECT * FROM customer_series_discount JOIN wp_series ON wp_id = csd_wp_id WHERE csd_client_id = {$GLOBALS['id']} ORDER BY wp_sort";
              $r = mysqli_query($conn,$q);
              if(mysqli_num_rows($r)>0) {
                while($rr = mysqli_fetch_assoc($r)) {
                  echo '<tr data-id="' . $rr['csd_id'] . '" data-table="customer_series_discount"><td>' . $rr['wp_name'] . '</td><td>' . (float)$rr['csd_discount'] . '%</td><td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
              ?>

              <?php
                }
              } else {

              }
            ?>
          <tr><td><?php echo listSeries(0,$conn); ?></td><td><input type="text" class="form-control" name="csd_discount" placeholder="Discount"></td><td><input type="submit" value="Save" class="btn-primary btn"></td></tr>
          </table>
          </form>
      </div>

      </div>
      </div>

      
      <div class="col-12 col-md-10 m-auto">
        <?php do_documentcenter('customer',$GLOBALS['id'],4,$conn);?>
      </div>


    </div>


    <div class="row">




    </div> <!-- row -->
    </div>
<?php      
    } else {
      $p = 0;
      $curpage = 1;
      if(isset($_GET['page'])) {
        $p = ($_GET['page']-1)*1000;
        $curpage=$_GET['page'];
      }
      // $q = "SELECT COUNT(client_id) AS ct FROM clients WHERE client_customername <> '' AND client_deletedate IS NULL";
      // $r = mysqli_query($conn,$q);
      // $ct = mysqli_fetch_assoc($r);

      // $ct = $ct['ct'];

      $q = "SELECT SQL_CALC_FOUND_ROWS * FROM clients LEFT OUTER JOIN users ON user_id = client_user_id WHERE client_customername <> '' AND client_deletedate IS NULL ORDER BY client_customername LIMIT $p,1000";
      $r = mysqli_query($conn,$q);

      $count_query = mysqli_query($conn, 'SELECT FOUND_ROWS()');
      $count_result = mysqli_fetch_array($count_query);

      $ct = $count_result[0];

      $pages = ceil($ct/1000);

?>
      <div class="row">
        <div class="col-12">
          <div class="boxheader">Customers<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>customers/add/"><img src="<?=$GLOBALS['base_url'];?>images/plus.png"></a></span></div>
          <?php
            if($pages > 1) {
          ?>
          <ul class="pagenav">
            <li class="pagenavtext">Page</li>
            <?php
              $i=1;
              while($i<=$pages) {
                $cur = '';
                if($curpage==$i) {
                  $cur = ' currentitem';
                }
                echo '<a href="' . $GLOBALS['base_url'] . 'customers/?page=' . $i . '"><li class="pagenavitem' . $cur . '">' . $i . '</li></a>';
                $i++;
              }
            ?>
            <li class="pagenavtext">&nbsp; &nbsp; &nbsp; &nbsp;</li>
          </ul>
          <?php
            }
          ?>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Customer No</th><th>Customer Name</th><th>Address 1</th><th>City</th><th>State</th><th>Zip</th><th>Acct Mgr</th><th>Sales Tier</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '\'" data-id="' .$row['client_id'].'" data-name="'.$row['client_customername'].'" data-table="customers"><td>' . $row['client_customerno'] . '</td><td>' . $row['client_customername'] . '</td><td>' . $row['client_addressline1'] . '</td><td>' . $row['client_city'] . '</td><td>' . $row['client_state'] . '</td><td>' . $row['client_zipcode'] . '</td><td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . $row['client_tier'] . '</td><td>
                      <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                }
              ?>

            </tbody>
          </table>
        </div>
      </div>
<?php
    }
  }
?>


<?php
  include_once('./includes/footer.php');
?>



