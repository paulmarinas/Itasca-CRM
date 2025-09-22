<?php
  $page_set='wallprotex.leads';

  include_once('./includes/header.php');

//  if($_SESSION['user']['user_ut_id']>=2 && $_SESSION['user']['user_ut_id']<=7 && $GLOBALS['action']!='') {
//    echo 'You do not have access to this page.';
//    exit;
//  }

  if(isset($_POST['lead-contacts'])) {
    $c = '';
    foreach ($_POST['lead-contacts'] as $k => $v) {
      $c.=$v.',';
    }
    $c = substr($c, 0, strlen($c)-1);
    $q = "UPDATE wp_leads SET leads_contacts = '$c' WHERE leads_id = $id";
    $r = mysqli_query($conn,$q);
  }

  if(@$action=='add') {
    $q = "INSERT INTO wp_leads (leads_stage_id, leads_updatedate, leads_updatedby, leads_source) SELECT 0,NOW(),{$_SESSION['user']['user_id']}, 'manual'";
    $r = mysqli_query($conn,$q);
    $id = mysqli_insert_id($conn);
//echo $q;
    echo '<script>location.href="' . $GLOBALS['base_url'] . 'wallprotex/leads/edit/' . $id . '";</script>';
  }

  if(isset($_POST['leads_biddate'])) {
    $biddate = $_POST['leads_biddate']==''?'NULL':date("Y-m-d",strtotime($_POST['leads_biddate']));
    $intent_by = isset($_POST['leads_intent_stampby'])?$_POST['leads_intent_stampby']:'NULL';
    if(isset($_POST['leads_intent_stampby'])&&$_POST['leads_intent_was']=='') {
      $intent_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_intent_stampby'])&&$_POST['leads_intent_was']!='') {
      $intent_date = "'".$_POST['leads_intent_was']."'";
    } else {
      $intent_date = 'NULL';
    }
    $sub_comp_by = isset($_POST['leads_sub_comp_stampby'])?$_POST['leads_sub_comp_stampby']:'NULL';
    if(isset($_POST['leads_sub_comp_stampby'])&&$_POST['leads_sub_comp_was']=='') {
      $sub_comp_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_sub_comp_stampby'])&&$_POST['leads_sub_comp_was']!='') {
      $sub_comp_date = "'".$_POST['leads_sub_comp_was']."'";
    } else {
      $sub_comp_date = 'NULL';
    }
    $sub_rev_by = isset($_POST['leads_sub_rev_stampby'])?$_POST['leads_sub_rev_stampby']:'NULL';
    if(isset($_POST['leads_sub_rev_stampby'])&&$_POST['leads_sub_rev_was']=='') {
      $sub_rev_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_sub_rev_stampby'])&&$_POST['leads_sub_rev_was']!='') {
      $sub_rev_date = "'".$_POST['leads_sub_rev_was']."'";
    } else {
      $sub_rev_date = 'NULL';
    }
    $sub_app_by = isset($_POST['leads_sub_app_stampby'])?$_POST['leads_sub_app_stampby']:'NULL';
    if(isset($_POST['leads_sub_app_stampby'])&&$_POST['leads_sub_app_was']=='') {
      $sub_app_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_sub_app_stampby'])&&$_POST['leads_sub_app_was']!='') {
      $sub_app_date = "'".$_POST['leads_sub_app_was']."'";
    } else {
      $sub_app_date = 'NULL';
    }
    $sub_po_rec_by = isset($_POST['leads_po_rec_stampby'])?$_POST['leads_po_rec_stampby']:'NULL';
    if(isset($_POST['leads_po_rec_stampby'])&&$_POST['leads_po_rec_was']=='') {
      $sub_po_rec_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_po_rec_stampby'])&&$_POST['leads_po_rec_was']!='') {
      $sub_po_rec_date = "'".$_POST['leads_po_rec_was']."'";
    } else {
      $sub_po_rec_date = 'NULL';
    }
    $sub_po_signed_by = isset($_POST['leads_po_signed_stampby'])?$_POST['leads_po_signed_stampby']:'NULL';
    if(isset($_POST['leads_po_signed_stampby'])&&$_POST['leads_po_signed_was']=='') {
      $sub_po_signed_date = "'".date('Y-m-d',time())."'";
    } elseif(isset($_POST['leads_po_signed_stampby'])&&$_POST['leads_po_signed_was']!='') {
      $sub_po_signed_date = "'".$_POST['leads_po_signed_was']."'";
    } else {
      $sub_po_signed_date = 'NULL';
    }


    if(isset($_POST['leads_title']) || isset($_POST['leads_address'])) {
      $leads_wpq_id = $_POST['leads_wpq_id'] != '' ? $_POST['leads_wpq_id'] : '';
//print_r($_POST);
      $q = "UPDATE wp_leads 
        SET 
          leads_title = '" . mysqli_escape_string($conn,$_POST['leads_title']) . "',
          leads_address = '" . mysqli_escape_string($conn,$_POST['leads_address']) . "',
          leads_city = '" . mysqli_escape_string($conn,$_POST['leads_city']) . "',
          leads_state = '" . mysqli_escape_string($conn,$_POST['leads_state']) . "',
          leads_zip = '" . mysqli_escape_string($conn,$_POST['leads_zip']) . "',
          leads_highvalue = '" . $_POST['leads_highvalue'] . "',
          leads_biddate = '$biddate',
          leads_user_id = {$_POST['leads_user_id']},
          leads_stage_id = {$_POST['stage_id']},
          leads_projecttype_id = {$_POST['leads_projecttype_id']},
          leads_specdproject_id = {$_POST['leads_specdproject_id']},
          leads_wpq_id = '$leads_wpq_id',
          leads_confidence = {$_POST['leads_confidence']},
          leads_stack_takeoff = '{$_POST['leads_stack_takeoff']}',
          leads_source = '{$_POST['leads_source']}',
          leads_intent_stampby = $intent_by,
          leads_intent_stampdate = $intent_date,
          leads_sub_comp_stampby = $sub_comp_by,
          leads_sub_comp_stampdate = $sub_comp_date,
          leads_sub_rev_stampby = $sub_rev_by,
          leads_sub_rev_stampdate = $sub_rev_date,
          leads_sub_app_stampby = $sub_app_by,
          leads_sub_app_stampdate = $sub_app_date,
          leads_po_rec_stampby = $sub_po_rec_by,
          leads_po_rec_stampdate = $sub_po_rec_date,
          leads_po_signed_stampby = $sub_po_signed_by,
          leads_po_signed_stampdate = $sub_po_signed_date,
          leads_project_number = '{$_POST['leads_project_number']}'
        WHERE leads_id = $id";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE wp_leads 
        SET leads_biddate = '$biddate',
          leads_highvalue = '" . $_POST['leads_highvalue'] . "',
          leads_user_id = {$_POST['leads_user_id']},
          leads_wpq_id = {$_POST['leads_wpq_id']},
          leads_stage_id = {$_POST['stage_id']},
          leads_projecttype_id = {$_POST['leads_projecttype_id']},
          leads_specdproject_id = {$_POST['leads_specdproject_id']},
          leads_project_number = '{$_POST['leads_project_number']}',
          leads_confidence = {$_POST['leads_confidence']},
          leads_source = '{$_POST['leads_source']}',
          leads_intent_stampby = $intent_by,
          leads_intent_stampdate = $intent_date,
          leads_sub_comp_stampby = $sub_comp_by,
          leads_sub_comp_stampdate = $sub_comp_date,
          leads_sub_rev_stampby = $sub_rev_by,
          leads_sub_rev_stampdate = $sub_rev_date,
          leads_sub_app_stampby = $sub_app_by,
          leads_sub_app_stampdate = $sub_app_date,
          leads_po_rec_stampby = $sub_po_rec_by,
          leads_po_rec_stampdate = $sub_po_rec_date,
          leads_po_signed_stampby = $sub_po_signed_by,
          leads_po_signed_stampdate = $sub_po_signed_date,
          leads_stack_takeoff = '{$_POST['leads_stack_takeoff']}'
        WHERE leads_id = $id";
      $r = mysqli_query($conn,$q);
      $iid = mysqli_insert_id($conn);
      NotifyAction($iid,$conn);
    }
//echo $q;
    if($r===true) {
      echo '<script>location.href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $id . '";</script>';
    } else {
      echo 'Looks like there was an error writing to the database.<br>'.$q;
    }
  }

//print_r($_POST);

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
      $q = "UPDATE wp_leads_actions
        SET la_action_id = {$_POST['action_id']},
          la_user_id = {$_POST['user_id']},
          la_note = '" . mysqli_escape_string($conn,$_POST['la_note']) . "',
          la_response = '" . mysqli_escape_string($conn,$_POST['la_response']) . "',
          la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "'
        WHERE la_id = {$_POST['la_id']}";
    } else {
      if(@$_POST['markcomplete']) {
        $completed = 'NOW()';
      } else {
        $completed = 'NULL';
      }
      $q = "INSERT INTO wp_leads_actions (la_leads_id,la_action_id, la_note, la_user_id, la_actiondate, la_updatedby, la_updatedate, la_completedate)
        SELECT $id, {$_POST['action_id']}, '" . mysqli_escape_string($conn,$_POST['notes']) . "', {$_POST['user_id']}, '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
          {$_SESSION['user']['user_id']}, NOW(), $completed 
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_actions WHERE la_leads_id = $id AND la_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "' AND la_action_id = {$_POST['action_id']} AND la_user_id = {$_POST['user_id']} AND la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "')";
    }
    $r = mysqli_query($conn,$q);
//echo $q;
  }

  if(isset($_POST['client_id']) && empty($_POST['notetype'])) {
    $type = 6;
    if($_POST['type']=="owner") {
      $type = 4;
    } elseif($_POST['type']=="arch") {
      $type = 5;
    }

    if($_POST['client_id'] > 0) {
      $q = "UPDATE clients 
        SET client_addressline1 = '" . mysqli_escape_string($conn,$_POST['client_addressline1']) . "',
          client_addressline2 = '" . mysqli_escape_string($conn,$_POST['client_addressline2']) . "',
          client_city = '" . mysqli_escape_string($conn,$_POST['client_city']) . "',
          client_state = '" . mysqli_escape_string($conn,$_POST['client_state']) . "',
          client_zipcode = '" . mysqli_escape_string($conn,$_POST['client_zipcode']) . "',
          client_telephoneno = '" . mysqli_escape_string($conn,$_POST['client_telephoneno']) . "'
        WHERE client_id = {$_POST['client_id']}";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "INSERT INTO clients (client_addressline1, client_addressline2, client_city, client_state, client_zipcode, client_telephoneno, client_ct_id)
        SELECT '" . mysqli_escape_string($conn,$_POST['client_addressline1']) . "',
          '" . mysqli_escape_string($conn,$_POST['client_addressline2']) . "',
          '" . mysqli_escape_string($conn,$_POST['client_city']) . "',
          '" . mysqli_escape_string($conn,$_POST['client_state']) . "',
          '" . mysqli_escape_string($conn,$_POST['client_zipcode']) . "',
          '" . mysqli_escape_string($conn,$_POST['client_telephoneno']) . "', $type";

      $r = mysqli_query($conn,$q);
      $iid = mysqli_insert_id($conn);

    }
    $clientid = $_POST['client_id']>0?$_POST['client_id']:$iid;

    if($_POST['type']=="gc") {
/*
      $q = "INSERT INTO wp_leads_contractors (lc_leads_id, lc_client_id, lc_updatedate, lc_updatedby) 
        SELECT $id, {$_POST['client_id']}, NOW(), {$_SESSION['user']['user_id']}
        FROM DUAL WHERE NOT EXISTS(SELECT * FROM wp_leads_contractors WHERE lc_client_id = {$_POST['client_id']} AND lc_leads_id = $id AND lc_deletedate IS NULL)";
      $r = mysqli_query($conn,$q);
*/
      $q = "INSERT INTO wp_leads_contractors (lc_leads_id, lc_client_id, lc_updatedate, lc_updatedby) 
        SELECT $id, $clientid, NOW(), {$_SESSION['user']['user_id']}
        FROM DUAL WHERE NOT EXISTS(SELECT * FROM wp_leads_contractors WHERE lc_client_id = {$_POST['client_id']} AND lc_leads_id = $id AND lc_deletedate IS NULL)";
      $r = mysqli_query($conn,$q);

//echo $q;
    } elseif($_POST['type']=="owner") {
      $q = "UPDATE wp_leads SET leads_owner_id = $clientid WHERE leads_id = $id";
    } elseif ($_POST['type']=="arch") {
      $q = "UPDATE wp_leads SET leads_arch_id = $clientid WHERE leads_id = $id";
    } else {
      $q = "UPDATE wp_leads SET leads_gc_id = $clientid WHERE leads_id = $id";
    }
    $r = mysqli_query($conn,$q);
  }

  if(isset($_POST['action'])) {
    if($_POST['action']=='delete') {
      if($_POST['source']=='wp_leads_contractors') {
        $q = "UPDATE wp_leads_contractors SET lc_deletedate = NOW() WHERE lc_id = {$_POST['lc_id']}";
      } elseif($_POST['source']=="owner") {
        $q = "UPDATE wp_leads SET leads_owner_id = 0 WHERE leads_id = $id";
      } elseif($_POST['source']=="arch") {
        $q = "UPDATE wp_leads SET leads_arch_id = 0 WHERE leads_id = $id";
      } elseif($_POST['source']=="contractor") {
        $q = "UPDATE wp_leads SET leads_gc_id = 0 WHERE leads_id = $id";
      }
      $r = mysqli_query($conn,$q);
    }
  }

  if(isset($_POST['notetype'])) {
    if($_POST['notetype']=='gc') {
      $q = "INSERT INTO wp_leads_notes (ln_leads_id, ln_lc_id, ln_lnt_id, ln_note, ln_notedate, ln_updatedby, ln_updatedate)
        SELECT $id, {$_POST['id']}, '{$_POST['lnt_id']}', '" . mysqli_escape_string($conn,$_POST['notes']) . "', '" . date("Y-m-d",strtotime($_POST['notedate'])) . "', {$_SESSION['user']['user_id']}, NOW()
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_notes WHERE ln_leads_id = $id AND ln_lc_id = {$_POST['id']} AND ln_lnt_id = '{$_POST['lnt_id']}' 
          AND ln_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "' AND ln_notedate = '" . date("Y-m-d",strtotime($_POST['notedate'])) . "')";
      $r = mysqli_query($conn,$q);
      if($_POST['lnt_id']==5) {
        $q = "UPDATE wp_leads_contractors SET lc_wpq_id = {$_POST['wpq_id']} WHERE lc_id = {$_POST['id']}";
        $r = mysqli_query($conn,$q);
      } elseif($_POST['lnt_id']==7) {
        $q = "UPDATE wp_leads_contractors SET lc_winner = 0, lc_nobid = 1 WHERE lc_id = {$_POST['id']}";
        $r = mysqli_query($conn,$q);
      } elseif($_POST['lnt_id']==6) {
        $q = "UPDATE wp_leads_contractors SET lc_winner = 0 WHERE lc_leads_id = $id";
        $r = mysqli_query($conn,$q);
        $q = "UPDATE wp_leads_contractors SET lc_winner = 1 WHERE lc_id = {$_POST['id']}";
        $r = mysqli_query($conn,$q);
        $q = "UPDATE wp_leads SET leads_wpq_id = (SELECT lc_wpq_id FROM wp_leads_contractors WHERE lc_id = {$_POST['id']}) WHERE leads_id = $id";
        $r = mysqli_query($conn,$q);
      }
    } else {
      $q = "INSERT INTO wp_leads_notes (ln_leads_id, ln_lnt_id, ln_note, ln_notedate, ln_updatedby, ln_updatedate)
        SELECT $id, '{$_POST['lnt_id']}', '" . mysqli_escape_string($conn,$_POST['notes']) . "', '" . date("Y-m-d",strtotime($_POST['notedate'])) . "', {$_SESSION['user']['user_id']}, NOW()
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_notes WHERE ln_leads_id = $id AND ln_lnt_id = '{$_POST['lnt_id']}' 
          AND ln_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "' AND ln_notedate = '" . date("Y-m-d",strtotime($_POST['notedate'])) . "')";
      $r = mysqli_query($conn,$q);
      if($_POST['lnt_id']==5) {
        /*
          $q = "UPDATE wp_leads SET leads_wpq_id = {$_POST['wpq_id']} WHERE leads_id = $id";
          $r = mysqli_query($conn,$q);
        */
      }
    }
  }

  if(isset($_GET['incomplete'])) {
    $q = "UPDATE wp_leads_actions SET la_completedate = NULL, la_complete = NULL WHERE la_id = {$_GET['incomplete']}";
    $r = mysqli_query($conn,$q);

    if($r===true) {
      echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $id . '";</script>';
    }
  }
?>

    <div class="row">
      <div class="col-md-12 col-sm-12">

          <div class="row">
            <div class="col-md-2 col-sm-2">
              <br><br><ul class="wp-admin">
                <li onclick="location.href='./'" class="<?=@$_GET['t']==''?'active':'';?>">Leads</li>
                <li onclick="location.href='?t=import'" class="<?=@$_GET['t']=='import'?'active':'';?>">Import</li>
              </ul>
            </div>

            <div class="col-md-10 col-sm-10">
                <?php
                  $projecttypes = [];
                  $q = "SELECT * FROM wp_projecttypes";
                  $r = mysqli_query($conn,$q);
                  while($rr = mysqli_fetch_assoc($r)) {
                    $projecttypes[$rr['projecttype_id']] = $rr['projecttype_name'];
                  }

                  $specdprojects = [];
                  $q = "SELECT * FROM wp_leads_specdprojects WHERE specdproject_deletedate IS NULL ORDER BY specdproject_name";
                  $r = mysqli_query($conn,$q);
                  while($rr = mysqli_fetch_assoc($r)) {
                    $specdprojects[$rr['specdproject_id']] = $rr['specdproject_name'];
                  }


                  if(isset($id) && $id>0) {
//                    if(isset($id)) {
                      $q = "SELECT *
                        FROM wp_leads 
                        LEFT OUTER JOIN users ON leads_user_id = user_id
                        LEFT OUTER JOIN wp_quotes ON wpq_id = leads_wpq_id
                        WHERE leads_id = $id";
                      $r = mysqli_query($conn,$q);
                      $row = mysqli_fetch_assoc($r);
                      echo '<form action="" method="post" id="wpform" class="row" enctype="multipart/form-data"><input type="hidden" name="id" value="' . $id . '">';
                      echo '<div class="boxheader">Lead Details';

                      if($GLOBALS['action']=='view') {
                        echo '<input type="button" value="Delete" class="btn btn-danger btn-sm floatright delete" style="margin-left:5px;" data-target="leads" data-type="leads" data-name="lead" data-table="wp_leads" data-id="' . $id . '">';
                        echo '<input type="button" value="Edit" class="btn btn-primary btn-sm floatright" onclick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/leads/edit/' . $id . '\'">';
                        echo '</div><br>';
                      } else {
                        echo '<a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $id . '"><input type="button" value="Cancel" class="btn btn-primary btn-sm floatright" style="margin-left:5px;"></a> <input type="submit" value="Save" class="btn btn-primary btn-sm floatright wp-leads-save"></div><br>';
                      }

                      $q = "SELECT * FROM wp_leads LEFT OUTER JOIN clients c ON c.client_id = leads_owner_id WHERE leads_id = $id";
                      $r = mysqli_query($conn,$q);
                      $owner = mysqli_fetch_assoc($r);
                      if($owner['client_id']!='') {
                        $owneraddress = '<div class="address">' . getAddress($owner['client_id'],array(), $conn) . '</div><div class="showaddress">Show Address  &#9660;</div>';
                      }

                      $q = "SELECT * FROM wp_leads LEFT OUTER JOIN clients c ON c.client_id = leads_arch_id WHERE leads_id = $id";
                      $r = mysqli_query($conn,$q);
                      $arch = mysqli_fetch_assoc($r);
                      if($arch['client_id']!='') {
                        $archaddress = '<div class="address">' . getAddress($arch['client_id'],array(), $conn) . '</div><div class="showaddress">Show Address  &#9660;</div>';
                      }

                      $q = "SELECT * FROM wp_leads LEFT OUTER JOIN clients c ON c.client_id = leads_gc_id WHERE leads_id = $id";
                      $r = mysqli_query($conn,$q);
                      $gc = mysqli_fetch_assoc($r);
                      if($gc['client_id']!='') {
                        $gcaddress = '<div class="address">' . getAddress($gc['client_id'],array(), $conn) . '</div><div class="showaddress">Show Address  &#9660;</div>';
                      }

                      echo '<div class="col-12 col-md-4 py-3">
                        <table class="table tableborder table-striped table-condensed projtable"><tbody>';

                      if($row['leads_source']=='import') {
                        echo '<tr><td>Project:</td><td><strong>' . $row['leads_title'] . '</strong><br>' . $row['leads_address'] . '<br>' . $row['leads_city'] . ', ' . $row['leads_state'] . ' ' . $row['leads_zip'] . '</td></tr>';
                      } else {
                        echo '<tr><td>Project:</td><td>' . data_val('leads_title',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Title',$extras='','') . '
                          <br>' . data_val('leads_address',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Address',$extras='','') . '
                          <br>' . data_val('leads_city',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='City',$extras='','') . '
                          <br>' . data_val('leads_state',@$row,'select-state',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='autocomplete="off"','') . '
                          <br>' . data_val('leads_zip',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Zip Code',$extras='','') . '</td></tr>';
                      }
                      echo '<tr><td>Project Type:</td><td>' . data_val('leads_projecttype_id',@$row,$projecttypes,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Type',$extras='','') . '</td></tr>';

                      echo '<tr data=\'' . json_encode($owner, JSON_HEX_APOS) . '\' class="custitem" data-type="owner"><td>Owner:';
                      if($owner['client_customername']!='') {
                        echo '<br><a href="https://www.google.com/search?q=site:linkedin.com ' . $owner['client_customername'] . ' construction OR designer -inurl:jobs" target="_blank" class="small">Find Contacts <i class="fal fa-external-link"></i></a>';
                      }

                      echo '</td><td><strong><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $owner['client_id'] . '" target="_blank">' . $owner['client_customername'] . '</a></strong>' . @$owneraddress . '<img src="' . $GLOBALS['base_url'] . 'images/delete.png" class="lead_cust_delete" data-id="' . $id . '" data-item-id="' . $arch['client_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/edit-circle.png" class="lead_cust_edit"></td></tr>
                          <tr data=\'' . json_encode($arch, JSON_HEX_APOS) . '\' class="custitem" data-type="arch"><td>Architect:';
                      if($arch['client_customername']!='') {
                        echo '<br><a href="https://www.google.com/search?q=site:linkedin.com ' . $arch['client_customername'] . ' construction OR designer -inurl:jobs" target="_blank" class="small">Find Contacts <i class="fal fa-external-link"></i></a>';
                      }
                      echo '</td><td><strong><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $arch['client_id'] . '" target="_blank">' . $arch['client_customername'] . '</a></strong>' . @$archaddress . '<img src="' . $GLOBALS['base_url'] . 'images/delete.png" class="lead_cust_delete" data-id="' . $id . '" data-item-id="' . $arch['client_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/edit-circle.png" class="lead_cust_edit"></td></tr>';
                      
                      
                      echo '<tr><td>Spec\'d Product:</td><td>' . data_val('leads_specdproject_id',@$row,$specdprojects,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Type',$extras='','') . '</td></tr>';
                      echo '<tr data=\'' . json_encode($gc, JSON_HEX_APOS) . '\' class="custitem" data-type="contractor"><td>General Contractor:';
                      if($gc['client_customername']!='') {
                        echo '<br><a href="https://www.google.com/search?q=site:linkedin.com ' . $gc['client_customername'] . ' construction OR designer -inurl:jobs" target="_blank" class="small">Find Contacts <i class="fal fa-external-link"></i></a>';
                      }

                      echo '</td><td><strong><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $gc['client_id'] . '" target="_blank">' . $gc['client_customername'] . '</a></strong>' . @$gcaddress . '<img src="' . $GLOBALS['base_url'] . 'images/delete.png" class="lead_cust_delete" data-id="' . $id . '" data-item-id="' . $gc['client_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/edit-circle.png" class="lead_cust_edit"></td></tr>
                        </tbody></table>
                        </div>';

                      echo '<div class="col-12 col-md-3 py-3">
                        <table class="table tableborder table-striped table-condensed projtable"><tbody>
                          <tr><td>Bid Date:</td><td>' . data_val('leads_biddate',@$row,'date',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Bid Date',$extras='','') . '</td></tr>
                          <!--<tr><td>Close Date:</td><td>' . data_val('leads_closedate',@$row,'date',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Bid Date',$extras='','') . '</td></tr>-->
                          <!--<tr><td>Industry:</td><td>' . data_val('leads_industry',@$row,'',false,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Industry',$extras='','') . '</td></tr>-->
                          <!--<tr><td>Internal Industry:</td><td>' . data_val('leads_internalindustry',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Internal Industry',$extras='','') . '</td></tr>-->
                        </tbody></table>';
                      echo '<table class="table tableborder table-striped table-condensed">';

                      if($row['leads_contacts']!='') {
                        $q = "SELECT * 
                          FROM clientcontacts
                          JOIN wp_leads ON leads_id = $id
                          JOIN clients ON client_id = cc_client_id
                          WHERE cc_id IN ({$row['leads_contacts']})";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r) > 0) {
                          while($c = mysqli_fetch_assoc($r)) {
                            echo '<tr><td><strong>'.$c['client_customername'].'</strong><br>'.$c['cc_contactname'].'<br><a href="mailto:'.$c['cc_contactemail'].'" target="_blank">'.$c['cc_contactemail'].'</a><br>'.$c['cc_contactphone'].'</td></tr>';
                          }
                        }
                        $leadcontacts = explode(",", $row['leads_contacts']);
                      }
                      echo '<tr><td><a href="#" data-toggle="modal" data-target="#leadcontact">Edit Contacts</a></td></tr>
                      </table>';
?>

                        <table class="table table-striped table-condensed">
                          <tr><th colspan="2"><strong>PO Checklist</strong></th></tr>
                          <tr><td><label for="intent_check">Intent to Proceed</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_intent_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_intent_was" value="'.$row['leads_intent_stampdate'].'">';
                                echo '<input id="intent_check" type="checkbox" name="leads_intent_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_intent_stampby']>0) {
                                  echo getUserName($row['leads_intent_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_intent_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            </td></tr>
                          <tr><td><label for="sub_comp_check">Submittal Completed</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_sub_comp_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_sub_comp_was" value="'.$row['leads_sub_comp_stampdate'].'">';
                                echo '<input id="sub_comp_check" type="checkbox" name="leads_sub_comp_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_sub_comp_stampby']>0) {
                                  echo getUserName($row['leads_sub_comp_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_sub_comp_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            
                          </td></tr>
                          <tr><td><label for="sub_rev_check">Submittal Reviewed By</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_sub_rev_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_sub_rev_was" value="'.$row['leads_sub_rev_stampdate'].'">';
                                echo '<input id="sub_rev_check" type="checkbox" name="leads_sub_rev_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_sub_rev_stampby']>0) {
                                  echo getUserName($row['leads_sub_rev_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_sub_rev_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            
                          </td></tr>
                          <tr><td><label for="sub_app_check">Submittal Approved</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_sub_app_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_sub_app_was" value="'.$row['leads_sub_app_stampdate'].'">';
                                echo '<input id="sub_app_check" type="checkbox" name="leads_sub_app_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_sub_app_stampby']>0) {
                                  echo getUserName($row['leads_sub_app_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_sub_app_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            
                          </td></tr>
                          <tr><td><label for="po_rec_check">PO/Contract Received</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_po_rec_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_po_rec_was" value="'.$row['leads_po_rec_stampdate'].'">';
                                echo '<input id="po_rec_check" type="checkbox" name="leads_po_rec_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_po_rec_stampby']>0) {
                                  echo getUserName($row['leads_po_rec_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_po_rec_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            
                          </td></tr>
                          <tr><td><label for="po_signed_check">PO/Contract Countersigned</label></td><td>
                            <?php 
                              if($action == 'edit') {
                                $checked = $row['leads_po_signed_stampby']>0?'checked':'';
                                echo '<input type="hidden" name="leads_po_signed_was" value="'.$row['leads_po_signed_stampdate'].'">';
                                echo '<input id="po_signed_check" type="checkbox" name="leads_po_signed_stampby" value="'.$_SESSION['user']['user_id'].'" '.$checked.'>';
                              } elseif($action!='add') {
                                if($row['leads_po_signed_stampby']>0) {
                                  echo getUserName($row['leads_po_signed_stampby'],$conn) .' '.date("n/j/Y",strtotime($row['leads_po_signed_stampdate']));
                                } else {
                                  echo 'No';
                                }
                              }
                            ?>
                            
                          </td></tr>
                        </table>


                      </div>




<?php

                      $q = "SELECT DISTINCT client_id, client_customername, cc_id, cc_contactname
                        FROM wp_leads 
                        LEFT OUTER JOIN clients ON client_id = leads_owner_id 
                          OR client_id = leads_arch_id 
                          OR client_id = leads_gc_id
                        JOIN clientcontacts ON cc_client_id = client_id
                        WHERE leads_id = $id";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          $contacts = array();
                          while($rr = mysqli_fetch_assoc($r)) {
                            $contacts[] = $rr;
                          }

                          $cl = array();
                          foreach ($contacts as $k => $v) {
                            if(!in_array($v['client_customername'], $cl)) {
                              array_push($cl, $v['client_customername']);
                            }
                          }
                          $cust = '';
                          foreach ($cl as $k => $v) {
                            $cust .= '<h4><u>'.$v.'</u></h4>';

                            foreach ($contacts as $kk => $vv) {
                              if($vv['client_customername'] == $v) {
                                $checked = '';
                                if(isset($leadcontacts)) {
                                  if(in_array($vv['cc_id'], @$leadcontacts)) {
                                    $checked = 'checked';
                                  }
                                }
                                $cust .= '<div class="form-check">
                                  <input class="form-check-input" name="lead-contacts[]" type="checkbox" value="'.$vv['cc_id'].'" id="'.$vv['cc_id'].'" '.$checked.'>
                                  <label class="form-check-label" for="'.$vv['cc_id'].'">
                                    '.$vv['cc_contactname'].'
                                  </label>
                                </div>';
                              }
                            }
                          }
                        }
                        if(@$cust=='') {
                          $cust = 'No Contacts Found';
                        }
                      ?>

                      <?php

                      $quotevalue = 0;
                      if($row['wpq_id']!='') {
                        $quotevalue = getQuoteTotals($row['wpq_id'],$conn);
                        $quotevalue = $quotevalue['grandtotal'];
                        $wpq_id = $row['wpq_id'];
                      } else {
                        $q = "SELECT * FROM wp_leads_contractors WHERE lc_leads_id = $id AND lc_wpq_id > 0";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          while($rr = mysqli_fetch_assoc($r)) {
                            $quotevalue = getQuoteTotals($rr['lc_wpq_id'],$conn);
                            $wpq_id = $rr['lc_wpq_id'];
                            $quotevalue = $quotevalue['grandtotal'];
                          }
                        }
                      }
                      if(@$wpq_id) {
                        $qv = '<a href="' . $GLOBALS['base_url'].'wallprotex/quotes/view/' . $wpq_id . '" target="_blank">$' . number_format($quotevalue,2) . '<a>';
                        $qv = '<a href="' . $GLOBALS['base_url'].'wallprotex/quotes/view/' . $wpq_id . '" target="_blank">$' . number_format($row['wpq_value'],2) . '<a>';
                      } else {
                        $qv = '';
                      }




                      echo '<div class="col-12 col-md-5 py-3">
                        <table class="table tableborder table-striped table-condensed projtable"><tbody>
                          <tr><td>Stage:</td><td>' . @getLeadsStage($id,$conn) . '</td></tr>';

                      if($GLOBALS['action']=='edit' && ($row['leads_source'] == 'manual' || $row['leads_source'] == 'ITB')) {
                        echo '<tr><td>Project No:</td><td>' . data_val('leads_project_number',@$row,'number',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project No',$extras='','') . '</td></tr>';
                      } else {
                        echo '<tr><td>Project No:</td><td><a href="https://insight.cmdgroup.com/Project/Home/ProjectInformation/' . $row['leads_project_number'] . '" target="_blank">' . $row['leads_project_number'] . '</a>
                        <input type="hidden" name="leads_project_number" value="'.@$row['leads_project_number'].'"></td></tr>';
                      }

                      echo '<tr><td>Value:</td><td>$' . data_val('leads_highvalue',@$row,'number',true,'',10,$class='form-control input-sm ',$cssid='',$placeholder='Value',$extras='nocommas','') . '</td></tr>';
                        if($action=='edit') {
                          echo '<tr><td>Quote Value:</td>';
                          if($row['leads_wpq_id'] > 0) {
                            echo '<td>
                                <input type="hidden" name="leads_wpq_id" value="'.$row['leads_wpq_id'].'">
                                <span class="lead-quote"><a href="'.$GLOBALS['base_url'].'/wallprotext/quotes/view/'.$row['wpq_id'].'" target="_blank">'.$row['wpq_name'].'</a></span>
                                <br><a class="" href="" data-toggle="modal" data-target="#linkQuote">Re-Link Quote</a>
                              </td>';
                          } else {
                            echo '<td>
                                <input type="hidden" name="leads_wpq_id" value="'.$row['leads_wpq_id'].'">
                                <a class="" href="" data-toggle="modal" data-target="#linkQuote">Link Quote</a>
                              </td>';
                          }
                          echo '</tr>';
                        } else {
                          echo '<tr><td>Quote Value:</td><td>' . $qv . '</td></tr>';
                        }
                      echo '<tr><td>Confidence:</td><td>' . data_val('leads_confidence',@$row,array(0=>0,10=>10,20=>20,30=>30,40=>40,50=>50,60=>60,70=>70,80=>80,90=>90,100=>100),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '%</td></tr>
                        <tr><td>Sales Agent:</td><td>' . data_val('leads_user_id',@$row,listUsers(0,$conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Sales Agent',$extras='','') . '</td></tr>
                        <tr><td>Source:</td>';

                      if($GLOBALS['action']=='edit' && ($row['leads_source'] == 'manual' || $row['leads_source'] == 'ITB')) {
                        echo '<td>' . data_val('leads_source',@$row,array('manual' => 'Manual', 'ITB' => 'ITB'),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td>';
                      } elseif($GLOBALS['action']=='edit' && ($row['leads_source'] == 'manual' || $row['leads_source'] == 'ITB')) {
                        echo '<input type="hidden" name="leads_source" value="'.$row['leads_source'].'">';
                        echo '<td>'.$row['leads_source'].'</td>';
                      } else {
                        echo '<input type="hidden" name="leads_source" value="'.$row['leads_source'].'">';
                        echo '<td>'.$row['leads_source'].'</td>';
                      }

                      echo '<tr><td>Stack Takeoff:</td><td>' . data_val('leads_stack_takeoff',@$row,'url',true,'',50,$class='form-control input-sm ',$cssid='',$placeholder='Stack Takeoff',$extras='autocomplete="off"','') . '</td></tr>';

                      echo '</tr>
                        </tbody></table></div>';
?>

                      </form>

                    </div>

                    <div class="modal fade" id="linkQuote" tabindex="-1" aria-labelledby="linkQuoteLabel" aria-hidden="true">
                      <div class="modal-dialog modal-xl">
                        <div class="modal-content" style="max-height95vh">
                          <div class="modal-header">
                            <h5 class="modal-title" id="linkQuoteLabel">Link Quote</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" style="max-height:85vh;overflow: auto;">
                            <ul class="list-unstyled">
                              <?php echo getQuotesByType(0,$row['leads_wpq_id'],$conn); ?>
                            </ul>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="save-leads-quote">Select</button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div>
                      <div class="modal fade" id="leadcontact" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <form method="post" action="">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel">Edit Contact</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <table class="table tableborder table-condensed projtable">
                                <tr><td><?=@$cust;?></td></tr>
                              </table>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
<?php
                      if($action != 'add') {
                        // actions
                        echo '<div class="col-12"><strong>Actions</strong> ';
                        echo '<a href="#" class="btn btn-sm btn-light" data-type="4" data-user="'.$_SESSION['user']['user_id'].'" data-toggle="modal" data-target="#actions">Phone Call</a> 
                          <a href="" class="btn btn-sm btn-light" data-type="5" data-user="'.$_SESSION['user']['user_id'].'" data-toggle="modal" data-target="#actions">Email</a> 
                          <!--<a href="" class="btn btn-sm btn-light">Samples</a>-->';
                        if($action!='edit') {
                          echo '<input type="button" value="Add" class="btn btn-primary btn-sm floatright" data-toggle="modal" data-target="#actions">';
                        }
                        
                        echo '<br><br><table class="table table-condensed table-striped tableborder sort-table">
                          <thead><tr><th>Action</th><th>Note</th><th>Response</th><th>Assigned To</th><th>Action Date</th><th>Completed</th><th></th></tr></thead><tbody>';
                        $hidden = '';
                        $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
                          FROM wp_leads_actions 
                          JOIN wp_leads_action_types ON action_id = la_action_id 
                          JOIN users ON user_id = la_user_id
                          WHERE la_leads_id = $id 
                          ORDER BY la_actiondate DESC";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          if($_SESSION['user']['user_ut_id']==1 || $_SESSION['user']['user_ut_id']==4 || $_SESSION['user']['user_ut_id']==5) {
                            $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
                          }

                          while($actions = mysqli_fetch_assoc($r)) {
                            $text = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $actions['la_note']);
                            $response = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $actions['la_response']);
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
                                <td><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                                <td><div><p class="line-clamp line-clamp-2 mb-0">' . $response . '</p><span class="read-more">Read More</span></div></td>

                                <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                                <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';

                            } else {
                              $hidden .= '<tr class="hiddenrows actionitem actionrow" data=\'' . $json_ary . '\' data-id="' . $actions['la_id'] . '" data-name="" data-table="wp_leads_actions"><td>' . $actions['action_title'] . '</td>
                                <td><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                                <td><div><p class="line-clamp line-clamp-2 mb-0">' . $response . '</p><span class="read-more">Read More</span></div></td>
                                <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                                <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';
                            }
                          }
                          if($hidden!='') {
                            echo $hidden;
                            echo '</tbody><tfoot><tr><td colspan=7 align=center class="viewall">View All &#9660;</td></tr></tfoot>';
                          }
                        }
                        echo '</table>
                        </div>';



                        // contractors
                        echo '<div class="col-md-12 col-sm-12">
                          <div class="h4">Bidding Contractors ';
                        if($action!='edit') {
                          echo '<input type="button" value="Add" class="btn btn-primary btn-sm floatright" data-toggle="modal" data-target="#addGC">';
                        }
                        echo '<img src="' . $GLOBALS['base_url'] . 'images/list.png" class="listicon floatright" alt="List View"><img src="' . $GLOBALS['base_url'] . 'images/grid.png" class="gridicon floatright" alt="Grid View"></div></div>';
                        echo '<div class="col-md-12 col-sm-12 biddingwrapper">';
                        $q = "SELECT * 
                          FROM wp_leads_contractors 
                          JOIN clients ON client_id = lc_client_id
                          WHERE lc_leads_id = $id 
                          AND lc_deletedate IS NULL
                          ORDER BY lc_winner DESC, lc_nobid, lc_updatedate DESC";
//echo $q;
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          $w = (330*mysqli_num_rows($r))<930?930:(330*mysqli_num_rows($r));
                          echo '<div class="bidding" style="width:' . $w . 'px">';
                          while($rrow = mysqli_fetch_assoc($r)) {
                            $address = getAddress($rrow['client_id'],array("client_telephoneno"),$conn);
                            $emailed = '<i data-type="gc" data-toggle="tooltip" data-notetype="3" title="Mark Emailed" class="add-note gc-icon p-1 fal fa-envelope fa-lg" data-placement="bottom"></i>';
                            $responded = '<i data-type="gc" data-toggle="tooltip" data-notetype="4" title="Mark Responded" class="add-note gc-icon p-1 fal fa-inbox fa-lg" data-placement="bottom"></i>';
                            $quoted = '<i data-type="gc" data-toggle="tooltip" data-notetype="5" class="add-note gc-icon p-1 fal fa-dollar-sign fa-lg" data-placement="bottom" title="Mark Quoted"></i>';
                            $won = '<i data-type="gc" data-toggle="tooltip" data-notetype="6" title="Mark Winner" class="add-note gc-icon p-1 fal fa-trophy fa-lg" data-placement="bottom"></i>';
                            $nobid = '<i data-type="gc" data-toggle="tooltip" data-notetype="7" title="Mark Non-Bidding" class="add-note gc-icon p-1 fal fa-times fa-lg" data-placement="bottom"></i>';
                            $nobid = '<i data-type="gc" data-toggle="tooltip" data-notetype="16" title="Mark Lost" class="add-note gc-icon p-1 fal fa-thumbs-down fa-lg" data-placement="bottom"></i>';
                            $lost = '"';
                            $notes = '';
                            $rowspan=2;
                            $winner = $rrow['lc_winner']>0?'style="border:2px solid #428bca;"':'';
                            $nonbidding = $rrow['lc_nobid']>0?'style="opacity:.6;"':'';
                            echo '<div class="col-md-4 col-sm-4 bidding_contractor" data=\'' . json_encode($rrow,JSON_HEX_APOS) . '\'><img src="' . $GLOBALS['base_url'] . 'images/delete.png" class="lead_delete" data-id="' . $id . '" data-item-id="' . $rrow['lc_id'] . '" data-source="wp_leads_contractors"><img src="' . $GLOBALS['base_url'] . 'images/edit-circle.png" class="lead_edit">';

                            $q = "SELECT * FROM wp_leads_notes LEFT OUTER JOIN wp_leads_note_types ON lnt_id = ln_lnt_id JOIN wp_leads_contractors ON lc_id = ln_lc_id LEFT OUTER JOIN wp_quotes ON wpq_id = lc_wpq_id JOIN users ON user_id = ln_updatedby WHERE ln_leads_id = $id AND ln_lc_id = {$rrow['lc_id']} ORDER BY ln_notedate DESC, ln_updatedate DESC";
                            $rr = mysqli_query($conn,$q);
                            if(mysqli_num_rows($rr)>0) {
                              $rowspan = $rowspan + mysqli_num_rows($rr);
                              while($rroww = mysqli_fetch_assoc($rr)) {
                                $type = $rroww['lnt_title'];
                                if($rroww['ln_lnt_id']=='3') {
                                  $emailed = 'email-blue.png" data-placement="left" title="Emailed ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '"';

                                  $emailed = '<i data-type="gc" data-notetype="3" title="Email ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '" class="add-note gc-icon p-1 fal fa-envelope text-blue fa-lg" data-toggle="tooltip" data-placement="bottom"></i>';
                                } elseif($rroww['ln_lnt_id']=='4') {
                                  $responded = 'incoming-blue.png" data-placement="left" title="Response ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '"';

                                  $responded = '<i data-type="gc" data-toggle="tooltip" data-notetype="4" title="Response ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '" class="add-note gc-icon p-1 fal fa-inbox text-blue fa-lg" data-placement="bottom"></i>';
                                } elseif($rroww['ln_lnt_id']=='5') {
                                  $quoted = '<i data-type="gc" data-toggle="tooltip" data-notetype="5" class="add-note gc-icon p-1 fal fa-dollar-sign text-blue fa-lg" data-placement="bottom" title="Quoted ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '"></i>';

                                  $type = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $rroww['lc_wpq_id'] . '" target="_blank">' . $rroww['lnt_title'] . '</a>';
                                } elseif($rrow['lc_nobid']=='winner') {
                                  $nobid = '<i data-type="gc" data-toggle="tooltip" data-notetype="7" title="Mark Non-Bidding" class="add-note gc-icon text-blue p-1 fal fa-times fa-lg" data-placement="bottom"></i>';
                                } elseif($rroww['ln_lnt_id']=='6') {
                                  $won = 'won-blue.png" data-placement="left" title="Bid Winner ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '"';

                                  $won = '<i data-type="gc" data-toggle="tooltip" data-notetype="6" title="Bid Winner ' . date("n/j/Y",strtotime($rroww['ln_notedate'])) . ' by ' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '" class="add-note gc-icon p-1 fal fa-trophy text-blue fa-lg" data-placement="bottom"></i>';
                                }

                                $notes .= '<div class="bb-light p-1 mb-0">'.$type.': '.get_excerpt($rroww['ln_note'],100) . '<p class="text-lightish small mb-0">' . substr($rroww['user_first'], 0, 1) . substr($rroww['user_last'], 0, 1) . ' ' . date("n/j/Y", strtotime($rroww['ln_notedate'])) . '</p></div>';
                              }
                            } else {
                              $rowspan = 3;
                              $notes .=  '<div class="p-2">No Notes Yet</div>';
                            }

                            echo '<div class="row no-gutters b-light" ' . $winner . ' '.$nonbidding.'>

                                <div class="col-12 p-2 bb-light"><strong><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $rrow['client_id'] . '" target="_blank">' . $rrow['client_customername'] . '</a></strong><div class="address small">' . $address . '</div><div class="showaddress small">Show Address &#9660;</div></div>
                                <div class="col-12 p-2 bb-light">
                                  ' . $emailed . '
                                  ' . $responded . '
                                  ' . $quoted . '
                                  ' . $won . '
                                  ' . $nobid . '

                                </div>

                              <div class="col-12 small">
                                <p class="p-2 mb-0 bb-light"><strong>Notes & Files</strong>';
                              if($action!='edit') {
                                echo '<input type="button" class="btn btn-primary btn-sm add-note ml-5" data-type="gc" value="Add"><br>';
                              }
                            echo '</p>';

                            echo $notes;
                            echo '</div></div>';


                            echo '</div>';
                          }
                          echo '</div>';
                        } else {
                          echo 'No General Contractors Yet';
                        }
                        echo '</div>';

                        echo '<div><div id="addGC" class="modal " role="dialog">
                          <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4>Contractor</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <form method="POST" action="">
                                  <input type="hidden" name="client_id" value="0">
                                  <input type="hidden" name="type" value="gc">
                                <table class="table tableborder table-striped table-condensed">
                                  <tr><td>Company Name:</td><td><input type="text" class="form-control input-sm p-relative" size=40 id="customer_auto" autocomplete="new-password" name="client_customername">
                                    <div id="cust_results" class="srch_results"></div></td></tr>
                                  <tr><td>Address 1</td><td><input type="text" name="client_addressline1" class="form-control input-sm" autocomplete="off"></td></tr>
                                  <tr><td>Address 2</td><td><input type="text" name="client_addressline2" class="form-control input-sm" autocomplete="off"></td></tr>
                                  <tr><td>City</td><td><input type="text" name="client_city" class="form-control input-sm" autocomplete="off"></td></tr>
                                  <tr><td>State</td><td><input type="text" name="client_state" class="form-control input-sm" autocomplete="off"></td></tr>
                                  <tr><td>Zip</td><td><input type="text" name="client_zipcode" class="form-control input-sm" autocomplete="off"></td></tr>
                                  <tr><td>Phone</td><td><input type="text" name="client_telephoneno" class="form-control input-sm" autocomplete="off"></td></tr>

                                </table>
                              </div>
                              <div class="modal-footer">
                                <input type="submit" value="Save" class="btn btn-primary">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                                </form>                            
                            </div>
                          </div>
                        </div></div>';

                        echo '<div><div id="confirm" class="modal " role="dialog">
                          <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Delete</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                Are you sure you want to delete this?
                              </div>
                              <div class="modal-footer">
                                <form method="POST" action="">
                                  <input type="hidden" name="action" value="">
                                  <input type="hidden" name="source" value="">
                                  <input type="hidden" name="lc_id" value="">
                                  <input type="submit" class="btn btn-primary" value="Yes">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                                </form>                            
                              </div>
                            </div>
                          </div>
                          </div>
                        </div>';

                        echo '<div><div id="notes" class="modal " role="dialog">
                          <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Notes</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <form method="POST" action="">
                                <input type="hidden" name="notetype" value="">
                                <input type="hidden" name="id" value="">
                                <input type="hidden" name="client_id" value="">
                                <div class="modal-body">
                                <table class="table">
                                  <tr><td>Type:</td><td>';
                              echo getNoteTypes($conn);
                              echo '</td></tr>
                                  <tr><td>Date:</td><td><input type="text" class="form-control input-xs datepicker today" value="" name="notedate" autocomplete="off"></td></tr>
                                  <tr><td colspan=2><textarea class="form-control" style="width:100%;" name="notes" id="notesbox"></textarea></td></tr>
                                  <tr class="quotesrow"><td>Quote:</td><td><select class="form-control" name="wpq_id"></select></td></tr>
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

                        echo completeActions($conn);

                        echo '<div><div id="actions" class="modal " role="dialog">
                          <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Action</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <form method="POST" action="">
                                <div class="modal-body">
                                <table class="table">
                                  <tr><td>Type:</td><td>' . getActions($conn) . '</td></tr>
                                  <tr><td>Completed:</td><td>
                                    <div class="form-check">
                                      <input type="checkbox" class="form-check-input" id="markcomplete" name="markcomplete">
                                      <label class="form-check-label" for="markcomplete">Mark Completed</label>
                                    </div>
                                  </td></tr>
                                  <tr><td>Assign To:</td><td>' . getUsers(0,$conn) . '</td></tr>
                                  <tr><td>Action Date:</td><td><input type="text" class="form-control input-xs datepicker today" value="" name="actiondate" autocomplete="off"></td></tr>
                                  <tr><td colspan=2><textarea class="form-control" style="width:100%;" name="notes" placeholder="Notes"></textarea></td></tr>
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

                        echo '<div><div id="editactions" class="modal " role="dialog">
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
                          </div>
                        </div>';



                        // notes/files
                        echo '<div class="col-md-12 col-sm-12">
                          <br><div class="h4">Notes';
                        if($action!='edit') {
                          echo '<input type="button" class="btn btn-primary btn-sm add-note floatright" data-type="leads" value="Add"></div>';
                        }
                        echo '<table class="table table-condensed tableborder table-striped sort-table">';
                        $q = "(SELECT ln_id AS id, 'wp_leads_notes' AS tablename, lnt_title AS type, ln_note, ln_notedate, user_first, user_last, ln_updatedate
                          FROM wp_leads_notes 
                          LEFT OUTER JOIN wp_leads_note_types ON lnt_id = ln_lnt_id
                          JOIN users ON user_id = ln_updatedby 
                          WHERE ln_leads_id = $id
                          AND ln_lc_id = 0
                          AND ln_deletedate IS NULL )
                                                    
                          UNION

                          (SELECT la_id AS id, 'wp_leads_actions' AS tablename, 'Action' AS type, la_response AS ln_note, la_completedate AS ln_notedate, user_first, user_last, la_updatedate AS ln_updatedate 
                          FROM wp_leads_actions 
                          JOIN users ON user_id = la_user_id
                          WHERE la_leads_id = $id
                          AND la_completedate IS NOT NULL
                          AND la_response != ''
                          AND la_deletedate IS NULL)
                          ORDER BY ln_updatedate DESC";


                        $q = "SELECT ln_id AS id, 'wp_leads_notes' AS tablename, lnt_title AS type, ln_note, ln_notedate, user_first, user_last, ln_updatedate
                          FROM wp_leads_notes 
                          LEFT OUTER JOIN wp_leads_note_types ON lnt_id = ln_lnt_id
                          JOIN users ON user_id = ln_updatedby 
                          WHERE ln_leads_id = $id
                          AND ln_lc_id = 0
                          AND ln_deletedate IS NULL
                          ORDER BY ln_updatedate DESC";

                        $rr = mysqli_query($conn,$q);
//echo $q;
                        if(mysqli_num_rows($rr)>0) {
                          if($_SESSION['user']['user_ut_id']==1) {
                            $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
                          }
                          echo '<thead><tr><th>Type</th><th>Note</th><th>Date</th><th>Added By</th><th>Add Date</th><th></th></tr></thead><tbody>';
                          while($rroww = mysqli_fetch_assoc($rr)) {
                            $text = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $rroww['ln_note']);

                            echo '<tr data-id="' . $rroww['id'] . '" data-name="" data-table="' . $rroww['tablename'] . '">
                              <td>' . ucfirst($rroww['type']) . '</td>
                              <td><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                              <td>' . date('n/j/Y',strtotime($rroww['ln_notedate'])) . '</td>
                              <td>' . $rroww['user_first'] . ' ' . $rroww['user_last'] . '</td><td>' . date('n/j/Y g:ia',strtotime($rroww['ln_updatedate'])) . '</td><td>' . @$del . '</td></tr>';
                          }
                        } else {
                          echo '<tr><td>No Notes Yet</td></tr>';
                        }

                        echo '</tbody></table></div>';
                        ?>

                        <div class="col-md-12 col-sm-12">
                          <?php do_documentcenter('wpleads',$GLOBALS['id'],7,$conn);?>
                      </div>


                <?php
                    } // $action != view
                  } else {
                    if(@$_GET['t']=='import') {
                      echo '<div class="boxheader">Import</div>';
                      echo '<br><br>Select leads export file from Dodge/CMD to import.
                        <br /><br /><form enctype="multipart/form-data" action="" method="POST" id="uploadfrm">
                          <input type="hidden" name="MAX_FILE_SIZE" value="150000" />
                          <input type="hidden" name="importtable" value="leads_temp" />
                          <input name="uploadedfile" type="file" class="uploadedfile" /><br />
                          <input type="button" value="Upload File" class="btn btn-primary importupload" />
                        </form>
                        <div class="mssg"></div>';     


                    } elseif(@$_GET['t']=='') {
                      $q2 = '';
                      if(isset($_COOKIE['leads-stage']) && $_COOKIE['leads-stage']!='') {
                        $q = "SELECT * FROM wp_leads_stages WHERE REPLACE(stage_title,' ','') = '{$_COOKIE['leads-stage']}'";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          $row2 = mysqli_fetch_assoc($r);
                          $q2 = " WHERE stage_id = {$row2['stage_id']} ";
                        }
                      }

                      $p = 0;
                      $curpage = 1;
                      $query = '';
                      if(isset($_GET['page'])) {
                        $p = ($_GET['page']-1)*50;
                        $curpage=$_GET['page'];
                      }
                      if(isset($_GET['user']) && $_GET['user']!='') {
                        $query .= " AND user_id = {$_GET['user']} ";
/*
                      } elseif($_COOKIE['leads-user']!='') {
                        $query .= " AND user_id = {$_COOKIE['leads-user']} ";
*/
                      }
                      if(isset($_GET['stage']) && $_GET['stage']!='') {
                        $query .= " AND REPLACE(stage_title,' ','') = '{$_GET['stage']}' ";                        
/*
                      } elseif(@$_COOKIE['leads-stage']!='') {
                        $query .= " AND REPLACE(stage_title,' ','') = '{$_COOKIE['leads-stage']}' ";                        
*/
                      }

//echo $_COOKIE['leads-stage'];
                      $q = "SELECT COUNT(DISTINCT leads_id) AS ct 
                        FROM wp_leads
                        LEFT OUTER JOIN wp_leads_stages ON stage_id = leads_stage_id
                        LEFT OUTER JOIN  users ON user_id = leads_user_id
                        LEFT OUTER JOIN wp_projecttypes ON projecttype_id = leads_projecttype_id
                        WHERE leads_deletedate IS NULL";
                      $q .= $query;
                      $r = mysqli_query($conn,$q);
                      $ct = mysqli_fetch_assoc($r);
                      $ct = $ct['ct'];

                      $pages = ceil($ct/50);

                      $sort = 'leads_updatedate DESC, leads_highvalue DESC, leads_title';
                      $stageorder=$typeorder=$userorder=$titleorder=$bidorder=$qdorder=$importorder=$valueorder=$projvalueorder=$activityorder=$actionsorder='ASC';
                      if(@$_GET['sort']) {
                        $order = $_GET['order'];
                        if($_GET['sort']=='stage') {
                          $sort = 'leads_stage_id '.$order.', leads_updatedate DESC, leads_highvalue DESC, leads_title';
                          $stageorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $stageordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='proj_type') {
                          $sort = 'projecttype_name '.$order.', leads_updatedate DESC, leads_highvalue DESC, leads_title';
                          $typeorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $typeordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='user') {
                          $sort = 'user_first '.$order.', leads_updatedate DESC, leads_highvalue DESC, leads_title';
                          $userorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $userordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='title') {
                          $sort = 'leads_title '.$order.', leads_updatedate DESC, leads_highvalue DESC';
                          $titleorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $titleordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='bid') {
                          $sort = 'leads_biddate '.$order.', leads_updatedate DESC, leads_highvalue DESC';
                          $bidorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $bidordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='qd') {
                          $sort = 'quote_date '.$order.', leads_updatedate DESC, leads_highvalue DESC';
                          $qdorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $qdordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='proj_value') {
                          $sort = 'leads_highvalue '.$order.', leads_updatedate DESC';
                          $projvalueorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $projvalueordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='import') {
                          $sort = 'leads_updatedate '.$order.', leads_highvalue DESC';
                          $importorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $importordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='value') {
                          $sort = 'wpq_value '.$order.', leads_highvalue DESC';
                          $valueorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $valueordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='activity') {
                          $sort = 'activity '.$order.', leads_highvalue DESC';
                          $activityorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $activityordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } elseif ($_GET['sort']=='actions') {
                          $sort = 'actions '.$order.', actions DESC';
                          $actionsorder = $_GET['order']=='ASC'?'DESC':'ASC';
                          $actionsordericon = $_GET['order']=='ASC'?'&#9652;':'&#9662;';
                        } 
                      }

                      $q = "SELECT DISTINCT *, (SELECT la_completedate 
                          FROM wp_leads_actions
                          WHERE la_leads_id = leads_id
                          ORDER BY la_completedate DESC
                          LIMIT 1) AS activity,
                          (SELECT count(la_id) 
                            FROM wp_leads_actions
                            WHERE la_leads_id = leads_id
                            AND la_completedate IS NULL) as actions, 
                          (SELECT ln_notedate 
                            FROM wp_leads_contractors
                            LEFT OUTER JOIN wp_leads_notes ON ln_lc_id = lc_id AND ln_lnt_id = 5
                            WHERE lc_leads_id = leads_id
                            ORDER BY ln_notedate DESC
                            LIMIT 1) AS quote_date
                        FROM wp_leads
                        LEFT OUTER JOIN wp_leads_stages ON stage_id = leads_stage_id
                        LEFT OUTER JOIN wp_quotes ON wpq_id = leads_wpq_id
                        LEFT OUTER JOIN  users ON user_id = leads_user_id
                        LEFT OUTER JOIN wp_projecttypes ON projecttype_id = leads_projecttype_id
                        WHERE leads_deletedate IS NULL";

                      $q .= $query;

                      $q .= " ORDER BY $sort
                        LIMIT $p,50";
                      $r = mysqli_query($conn,$q);

                      if(mysqli_num_rows($r)>0) {
                        echo '<form method="get"><div class="floatright">Filter <select name="stage" class="form-control stagefilter"><option value="">All Stages</option>';
                        $q = "SELECT * FROM wp_leads_stages ORDER BY stage_sort,stage_id";
                        $rr = mysqli_query($conn,$q) or die(mysql_error($conn));
                        if(mysqli_num_rows($rr)>0) {
                          while($rrow = mysqli_fetch_assoc($rr)) {
                            $sel = '';
/*
                            if(isset($_COOKIE['leads-stage']) && $_COOKIE['leads-stage'] == str_replace(" ", "", strtolower($rrow['stage_title']))) {
                              $sel = 'selected';
                            }
*/
                            if(isset($_GET['stage']) && $_GET['stage'] == str_replace(" ", "", strtolower($rrow['stage_title']))) {
                              $sel = 'selected';
                            }

                            echo '<option value="' . str_replace(" ", "", strtolower($rrow['stage_title'])) . '"' . $sel . '>' . $rrow['stage_title'] . '</option>';
                          }
                        }

                        echo '</select>';

                        $q = "SELECT DISTINCT user_id,user_first, user_last, user_deletedate FROM wp_leads JOIN users ON user_id = leads_user_id ORDER BY user_deletedate, user_first, user_last";
//echo $q;
                        $rr = mysqli_query($conn,$q);
                        if(mysqli_num_rows($rr)>0) {
                          echo ' <select class="form-control userfilter" name="user"><option value="">All Agents</option>';
                          while($rrow = mysqli_fetch_assoc($rr)) {
                            $sel = '';
/*
                            if(isset($_COOKIE['leads-user']) && $_COOKIE['leads-user'] == $rrow['user_id']) {
                              $sel = 'selected';
                            }
*/                              
                            if(isset($_GET['user']) && $_GET['user'] == $rrow['user_id']) {
                              $sel = 'selected';
                            }
                            $del = '';
                            if($rrow['user_deletedate']!='' && $rrow['user_deletedate']!='0000-00-00 00:00:00') {
                              $del = ' (deleted)';
                            }
                            echo '<option value="' . $rrow['user_id'] . '" ' . $sel . '>' . $rrow['user_first'] . ' ' . $rrow['user_last'] . $del.'</option>';
                          }
                          echo '</select><input type="button" value="Filter" class="btn btn-default leads-filter-btn" style="vertical-align:top;margin-left:5px;">
                          </form>';
                        }
                        echo '<a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/add/" style="margin-left:10px;"><img src="' . $GLOBALS['base_url'] . 'images/plus.png" style="height:20px;width:auto;"></a>';
                        echo '</div>';
                        echo '<div class="boxheader">Leads</div>';

                        if($pages > 1) {
                      ?>
                      <ul class="pagenav">
                        <li class="pagenavtext">Page</li>
                        <?php
                          $i=1;
                          $qstring = '';
                          if(isset($_GET['stage'])) {
                            $qstring .= '&stage='.$_GET['stage'];
                          }
                          if(isset($_GET['user'])) {
                            $qstring .= '&user='.$_GET['user'];
                          }
                          if(isset($_GET['sort'])) {
                            $qstring .= '&sort='.$_GET['sort'];
                          }
                          if(isset($_GET['order'])) {
                            $qstring .= '&order='.$_GET['order'];
                          }
                          while($i<=$pages) {
                            $cur = '';
                            if($curpage==$i) {
                              $cur = ' currentitem';
                            }
                            if(($i >= $curpage-2 && $i <= $curpage+2) || $i >= $pages-2 || $i == 1) {
                              echo '<a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/?page=' . $i . $qstring.'"><li class="pagenavitem' . $cur . '">' . $i . '</li></a>';
                            } else {
                              echo '<span class="text-lightish"> . </span>';
                            }
                            $i++;
                          }

                        ?>
                        <li class="pagenavtext">&nbsp; &nbsp; &nbsp; &nbsp;</li>
                      </ul>
                      <?php
                        }

                        echo '<table class="table table-striped tableborder table-condensed table-hover"><thead>
                          <tr class="avoid-hover">
                            <th>Project Number</th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=title&order='.$titleorder.'">Title '.@$titleordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=proj_type&order='.$typeorder.'">Proj Type '.@$typeordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=proj_value&order='.$projvalueorder.'">Proj Value '.@$projvalueordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=user&order='.$userorder.'">Sales Agent '.@$userordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=value&order='.$valueorder.'">Quote Value '.@$valueordericon.'</a></th>
                            <!-- <th style="white-space:nowrap">Quote Value</th> -->
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=stage&order='.$stageorder.'">Stage '.@$stageordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=bid&order='.$bidorder.'">Bid Date '.@$bidordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=qd&order='.$qdorder.'">Quote Date '.@$qdordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=import&order='.$importorder.'">Imported '.@$importordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=activity&order='.$activityorder.'">Activity '.@$activityordericon.'</a></th>
                            <th style="white-space:nowrap"><a href="'.$GLOBALS['base_url'].'/wallprotex/leads/?stage='.@$_GET['stage'].'&user='.@$_GET['user'].'&sort=actions&order='.$actionsorder.'">Actions '.@$actionsordericon.'</a></th>
                          </tr></thead><tbody>';

                        $ary = array();
                        while($row = mysqli_fetch_assoc($r)) {
                          $ary[] = array("stage_title" => $row['stage_title'], 'user_id' => $row['user_id'], "leads_id" => $row['leads_id'], 'leads_project_number' => $row['leads_project_number'], 'leads_title' => $row['leads_title'], 'leads_highvalue' => $row['leads_highvalue'], 'projecttype_name' => $row['projecttype_name'], 'user_first' => $row['user_first'], 'user_last' => $row['user_last'], 'leads_biddate' => $row['leads_biddate'], 'leads_updatedate' => $row['leads_updatedate'], 'stage' => getLeadsStage($row['leads_id'],$conn), 'value' => $row['wpq_value'], 'actions' => $row['actions'], 'quote_date' => $row['quote_date']);
                        }

                        foreach ($ary as $k => $v) {
                          $act = $v['actions']>0?'<strong>Yes</strong>':'No';
                          echo '<tr class="leadlist" data-stage="' . str_replace(" ", "", strtolower($v['stage_title'])) . '" data-user="' . $v['user_id'] . '" onclick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $v['leads_id'] . '\'">
                            <td>' . $v['leads_project_number'] . '</td>
                            <td>' . $v['leads_title'] . '</td>
                            <td>' . $v['projecttype_name'] . '</td>
                            <td>' . '$'.number_format($v['leads_highvalue']??0,2) . '</td>
                            <td>' . $v['user_first'] . ' ' . $v['user_last'] . '</td>
                            <td>' . '$'.number_format($v['value']??0,2) . '</td>
                            <td>' . $v['stage'] . '</td>
                            <td>' . nullDate($v['leads_biddate'],'n/j/Y') . '</td>
                            <td>' . nullDate($v['quote_date'],'n/j/Y') . '</td>
                            <td>' . date('n/j/Y',strtotime($v['leads_updatedate'])) . '</td>
                            <td style="white-space:nowrap">' . getLastActivity($v['leads_id'],'leads',$conn) . '</td>
                            <td style="white-space:nowrap">' . $act . '</td>
                            </tr>';
                        }
                        echo '</tbody></table>';



                      } else { // no results

                        echo '<form method="get"><div class="floatright">Filter <select name="stage" class="form-control stagefilter"><option value="">All Stages</option>';
                        $q = "SELECT * FROM wp_leads_stages ORDER BY stage_sort,stage_id";
                        $rr = mysqli_query($conn,$q);
                        if(mysqli_num_rows($rr)>0) {
                          while($rrow = mysqli_fetch_assoc($rr)) {
                            $sel = '';
/*
                            if(isset($_COOKIE['leads-stage']) && $_COOKIE['leads-stage'] == str_replace(" ", "", strtolower($rrow['stage_title']))) {
                              $sel = 'selected';
                            }
*/
                            if(isset($_GET['stage']) && $_GET['stage'] == str_replace(" ", "", strtolower($rrow['stage_title']))) {
                              $sel = 'selected';
                            }

                            echo '<option '.$sel.' value="' . str_replace(" ", "", strtolower($rrow['stage_title'])) . '">' . $rrow['stage_title'] . '</option>';
                          }
                        }

                        echo '</select>';

                        $q = "SELECT DISTINCT user_id,user_first, user_last, user_deletedate FROM wp_leads JOIN users ON user_id = leads_user_id ORDER BY user_deletedate, user_first, user_last";
                        $rr = mysqli_query($conn,$q);
                        if(mysqli_num_rows($rr)>0) {
                          echo ' <select class="form-control userfilter" name="user"><option value="">All Agents</option>';
                          while($rrow = mysqli_fetch_assoc($rr)) {
                            $del = '';
                            if($rrow['user_deletedate']!='') {
                              $del = ' (deleted)';
                            }
                            $sel = '';
/*
                            if(isset($_COOKIE['leads-user']) && $_COOKIE['leads-user'] == $rrow['user_id']) {
                              $sel = 'selected';
                            }
*/
                            if(isset($_GET['user']) && $_GET['user'] == $rrow['user_id']) {
                              $sel = 'selected';
                            }

                            echo '<option '.$sel.' value="' . $rrow['user_id'] . '">' . $rrow['user_first'] . ' ' . $rrow['user_last'] . $del.'</option>';
                          }
                          echo '</select><input type="submit" value="Filter" class="btn btn-default"></form>';   
                          }

                        //echo 'No leads';
                      }
                    }
                  }


                ?>

            </div>
          </div>
      </div>
    </div>
<?php
  include_once('./includes/footer.php');
?>
