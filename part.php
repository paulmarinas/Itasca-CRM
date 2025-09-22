<?php
  include_once('./includes/header.php');



  if(isset($_POST['table_id'])) {

    $resp = handleUploads($_FILES['imagefile'], $_SERVER['DOCUMENT_ROOT']."/uploads/quality_control/");  // local:  /itascaplastics/uploads/quality_control/
    if($resp != 'error') {
      if($_POST['table'] == "qc_bow") {
        $q = "UPDATE {$_POST['table']} SET {$_POST['table_field']} = '".basename( $_FILES["imagefile"]["name"])."' WHERE {$_POST['id_name']} = {$_POST['table_id']}";
      } elseif($_POST['table'] == "qc_profile") {
        $q = "UPDATE {$_POST['table']} SET {$_POST['table_field']} = '".basename( $_FILES["imagefile"]["name"])."' WHERE {$_POST['id_name']} = {$_POST['table_id']}";
      } elseif($_POST['table'] == "qc_fitfunction_images") {
        if($_POST['table_id']==0) {
          $q = "INSERT INTO {$_POST['table']} ({$_POST['table_field']}, qc_ff_img_part_id) SELECT 'new', $id";
          $r = mysqli_query($conn,$q);

          $q = "SELECT qc_ff_img_id FROM qc_fitfunction_images ORDER BY qc_ff_img_id DESC LIMIT 1";
          $r = mysqli_query($conn,$q);
          $row = mysqli_fetch_assoc($r);
          $iid = $row['qc_ff_img_id'];
        } else {
          $iid = $_POST['table_id'];
        }
        $q = "UPDATE {$_POST['table']} SET {$_POST['table_field']} = '".basename( $_FILES["imagefile"]["name"])."', {$_POST['table_field']}N = '".mysqli_escape_string($conn,$_POST['caption'])."' WHERE {$_POST['id_name']} = $iid";
      }
      $r = mysqli_query($conn,$q);
      if($r===true) {
        echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
      }

    } else {
      echo $resp;
    }
    
  }


  if(isset($_POST['part_id'])) {
    if($_POST['part_id']==0) {
      $q = "INSERT INTO dies (die_number, die_description) SELECT ";
      foreach ($_POST as $k => $v) {
        if($k!='part_id') {
          $q .= "'$v', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
//echo $q;
      $r = mysqli_query($conn,$q);
      $id = mysqli_insert_id();
    } else {
      $q = "UPDATE dies SET ";
      foreach ($_POST as $k => $v) {
        if($k!='part_id') {
          $q .= "$k = '$v', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE part_id = {$_POST['part_id']}";
      $r = mysqli_query($conn,$q);
    }
echo $q;    
    if($r===true) {
     // echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['SPEC_NOM'])) {
    if($_POST['qc_l_id']!='') {
      $q = "UPDATE qc_length SET ";
      foreach ($_POST as $k => $v) {
        if($k != 'qc_l_id') {
          $q .= "$k = '".mysqli_escape_string($conn,$v)."', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE qc_l_id = {$_POST['qc_l_id']}";
    } else {
      $q = "";
      $val = "SELECT $id, '".mysqli_escape_string($conn,$_POST['IP_PN'])."', ";
      foreach ($_POST as $k => $v) {
        if($k != 'qc_l_id' && $k!='IP_PN') {
          $q .= "$k, ";
          $val .= "'$v', ";
        }
      }
      $q = "INSERT INTO qc_length (qc_l_part_id, IP_PN, ".$q;
      $q = substr($q, 0, strlen($q)-2).')';
      $val = substr($val, 0, strlen($val)-2);
      $q .= " $val";
    }
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['qc_c_id'])) {
    if($_POST['qc_c_id']!='') {
/*      
      $q = "UPDATE qc_color SET ";
      foreach ($_POST as $k => $v) {
        if($k != 'qc_c_id') {
          $q .= "$k = '$v', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE qc_c_id = {$_POST['qc_c_id']}";
*/
      $q = "UPDATE qc_color SET qc_material_id = {$_POST['qc_material_id']} WHERE qc_c_id = {$_POST['qc_c_id']}";

    } else {
/*
      $q = "";
      $val = "SELECT $id, ";
      foreach ($_POST as $k => $v) {
        if($k != 'qc_c_id') {
          $q .= "$k, ";
          $val .= "'$v', ";
        }
      }      
      $q = "INSERT INTO qc_color (qc_c_part_id, ".$q;
      $q = substr($q, 0, strlen($q)-2).')';
      $val = substr($val, 0, strlen($val)-2);
      $q .= " $val";
*/
      $q = "INSERT INTO qc_color (qc_c_part_id, qc_material_id) SELECT $id, {$_POST['qc_material_id']}";
    }
//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }



  if(isset($_POST['appearance'])) {
//print_r($_POST);
    $i = 0;
    $j = sizeof($_POST['qc_a_id']);
    while ($i < $j) {
      if(strpos($_POST['qc_a_id'][$i],'del')>-1) {
        $delid = substr($_POST['qc_a_id'][$i], 0, strpos($_POST['qc_a_id'][$i], "_"));
        $q = "DELETE FROM qc_appearance WHERE qc_a_id = $delid";
        $r = mysqli_query($conn,$q);
      } elseif($_POST['qc_a_id'][$i]>0) {
        $q = "UPDATE qc_appearance
          SET TAB = '".@$_POST['TAB'][$i]."', APP_CHAR = '".mysqli_escape_string($conn,@$_POST['APP_CHAR'][$i])."', CRITICAL = '".@$_POST['CRITICAL'][$i]."', CH_METHOD = '".mysqli_escape_string($conn,@$_POST['CH_METHOD'][$i])."', CHAR_GAGE = '".mysqli_escape_string($conn,@$_POST['CHAR_GAGE'][$i])."', 
            CHAR_SS = '".@$_POST['CHAR_SS'][$i]."', CHAR_SS = '".@$_POST['CHAR_SS'][$i]."', CHAR_SURF = '".@$_POST['CHAR_SURF'][$i]."', CHAR_REC = '".@$_POST['CHAR_REC'][$i]."', SKIP = '".@$_POST['SKIP'][$i]."', YMIN = '".@$_POST['YMIN'][$i]."', GMIN = '".@$_POST['GMIN'][$i]."', NOM = '".@$_POST['NOM'][$i]."', GMAX = '".@$_POST['GMAX'][$i]."', YMAX = '".@$_POST['YMAX'][$i]."', Description = '".@$_POST['Description'][$i]."'
          WHERE qc_a_id = {$_POST['qc_a_id'][$i]}";
        $r = mysqli_query($conn,$q);
      } else {
        if(@$_POST['APP_CHAR'][$i] != '') {
/*          
          $q = "SELECT * FROM qc_appearance WHERE qc_a_part_id = $id AND TAB LIKE '%{$_POST['type'][$i]}%' ORDER BY TAB DESC LIMIT 1";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            $it_row = mysqli_fetch_assoc($r);
            $it = (int)filter_var($it_row['TAB'], FILTER_SANITIZE_NUMBER_INT)+1;
          } else {
            $it = 1;
          }
*/
          $q = "INSERT INTO qc_appearance (qc_a_part_id, Category, IP_PN, APP_CHAR, CRITICAL, CH_METHOD, CHAR_GAGE, CHAR_SS, CHAR_SURF, CHAR_REC, SKIP, YMIN, GMIN, NOM, GMAX, YMAX, Description)
            SELECT '$id', '".@$_POST['Category'][$i]."', '".mysqli_escape_string($conn,$_POST['IP_PN'])."', '".mysqli_escape_string($conn,@$_POST['APP_CHAR'][$i])."', '".@$_POST['CRITICAL'][$i]."', '".mysqli_escape_string($conn,@$_POST['CH_METHOD'][$i])."', '".mysqli_escape_string($conn,@$_POST['CHAR_GAGE'][$i])."', '".@$_POST['CHAR_SS'][$i]."', 
              '".@$_POST['CHAR_SURF'][$i]."', '".@$_POST['CHAR_REC'][$i]."', '".@$_POST['SKIP'][$i]."', '".@$_POST['YMIN'][$i]."', '".@$_POST['GMIN'][$i]."', '".@$_POST['NOM'][$i]."', '".@$_POST['GMAX'][$i]."', '".@$_POST['YMAX'][$i]."', '".@$_POST['Description'][$i]."'";
          $r = mysqli_query($conn,$q);
        }
      }
//echo $q.'<br><br>';
      if ( $_FILES['Image']['name'][$i]!='') {
        $f = array('name' => $_FILES['Image']['name'][$i], 'tmp_name' => $_FILES['Image']['tmp_name'][$i], 'type' => $_FILES['Image']['type'][$i], 'size' => $_FILES['Image']['size'][$i], 'error' => $_FILES['Image']['error'][$i]);
        $resp = handleUploads($f, $_SERVER['DOCUMENT_ROOT']."/uploads/quality_control/");  // local:  /itascaplastics/uploads/quality_control/
        if($resp != 'error') {
          $iid = $_POST['qc_a_id'][$i]>0?$_POST['qc_a_id'][$i]:mysqli_insert_id($conn);
          $q = "UPDATE qc_appearance SET Image = '".$_FILES['Image']['name'][$i]."' WHERE qc_a_id = $iid";
          $r = mysqli_query($conn,$q);
        } else {
          echo $resp;
        }
      }
      $i++;
//echo $q.'<br><br>';

    }


    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }

  }


  if(isset($_POST['edit_ff'])) {
//print_r($_POST);
    foreach ($_POST['qc_ff_id'] as $k => $v) {
      if($v!='') {
        // update
        $q = "UPDATE qc_fitfunction
          SET FF_CHAR = '".mysqli_escape_string($conn,$_POST['FF_CHAR'][$k])."', FF_GAGE = '{$_POST['FF_GAGE'][$k]}', FF_COND = '".mysqli_escape_string($conn,$_POST['FF_COND'][$k])."',FF_SS = '{$_POST['FF_SS'][$k]}', 
            FF_SPEC = '".mysqli_escape_string($conn,$_POST['FF_SPEC'][$k])."', FF_REC = '{$_POST['FF_REC'][$k]}'
          WHERE qc_ff_id = {$_POST['qc_ff_id'][$k]}";
        $r = mysqli_query($conn,$q);
//echo $q.'<br>';
      } else {
        // insert
        $q = "INSERT INTO qc_fitfunction (qc_ff_part_id, FF_CHAR, FF_GAGE, FF_COND, FF_SS, FF_SPEC, FF_REC)
          SELECT $id, '".mysqli_escape_string($conn,$_POST['FF_CHAR'][$k])."', '{$_POST['FF_GAGE'][$k]}', '".mysqli_escape_string($conn,$_POST['FF_COND'][$k])."', '{$_POST['FF_SS'][$k]}', 
            '".mysqli_escape_string($conn,$_POST['FF_SPEC'][$k])."', '{$_POST['FF_REC'][$k]}'";
        $r = mysqli_query($conn,$q);
//echo $q.'<br>';
      }
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['qc_p_id'])) {
//print_r($_POST);
    if($_POST['qc_p_id']!='') {
      // update
      $ocap = implode(", ", $_POST['OCAP']);
      $q = "UPDATE qc_profile
        SET FIXTURE1 = '{$_POST['FIXTURE1']}', FIXTURE2 = '{$_POST['FIXTURE2']}', FIXTURE3 = '{$_POST['FIXTURE3']}', FIXTURE4 = '{$_POST['FIXTURE4']}',SAWBLADE = '{$_POST['SAWBLADE']}', 
          CLAMP1 = '{$_POST['CLAMP1']}', CLAMP2 = '{$_POST['CLAMP2']}', CLAMP3 = '{$_POST['CLAMP3']}', CLAMP4 = '{$_POST['CLAMP4']}', 
          CONCAP = '".@$_POST['CONCAP']."', OCAP = '".@$ocap."', CUTCAP = '".@$_POST['CUTCAP']."', 
          CUT_SPEED = '{$_POST['CUT_SPEED']}', CUT_L = '{$_POST['CUT_L']}'
        WHERE qc_p_id = {$_POST['qc_p_id']}";
    } else {
      // insert
      $ocap = implode(", ", $_POST['OCAP']);
      $q = "INSERT INTO qc_profile (qc_p_part_id, IP_PN, FIXTURE1, FIXTURE2, FIXTURE3, FIXTURE4, SAWBLADE, CLAMP1, CLAMP2, CLAMP3, CLAMP4, CONCAP, OCAP, CUTCAP, CUT_SPEED, CUT_L)
        SELECT $id, '".mysqli_escape_string($conn,$_POST['IP_PN'])."', '{$_POST['FIXTURE1']}', '{$_POST['FIXTURE2']}', '{$_POST['FIXTURE3']}', '{$_POST['FIXTURE4']}', '{$_POST['SAWBLADE']}', 
          '{$_POST['CLAMP1']}', '{$_POST['CLAMP2']}', '{$_POST['CLAMP3']}', '{$_POST['CLAMP4']}', 
          '".mysqli_escape_string($conn,@$_POST['CONCAP'])."', '".@$ocap."', '".mysqli_escape_string($conn,@$_POST['CUTCAP'])."', 
          '{$_POST['CUT_SPEED']}', '{$_POST['CUT_L']}'";
    }

    if ( $_FILES['CONREF']['name']!='') {
      $resp = handleUploads($_FILES['CONREF'], $_SERVER['DOCUMENT_ROOT']."/uploads/quality_control/");  // local:  /itascaplastics/uploads/quality_control/
      if($resp != 'error') {
        $iid = $_POST['qc_p_id']>0?$_POST['qc_p_id']:mysqli_insert_id($conn);
        $q = "UPDATE qc_profile SET CONREF = '".$_FILES['CONREF']['name']."' WHERE qc_p_id = $iid";
        $r = mysqli_query($conn,$q);
      } else {
        echo $resp;
      }
    }
    if ( $_FILES['CUTREF']['name']!='') {
      $resp = handleUploads($_FILES['CUTREF'], $_SERVER['DOCUMENT_ROOT']."/uploads/quality_control/");  // local:  /itascaplastics/uploads/quality_control/
      if($resp != 'error') {
        $iid = $_POST['qc_p_id']>0?$_POST['qc_p_id']:mysqli_insert_id($conn);
        $q = "UPDATE qc_profile SET CUTREF = '".$_FILES['CUTREF']['name']."' WHERE qc_p_id = $iid";
        $r = mysqli_query($conn,$q);
      } else {
        echo $resp;
      }
    }
    if ( $_FILES['OREF']['name']!='') {
      $resp = handleUploads($_FILES['OREF'], $_SERVER['DOCUMENT_ROOT']."/uploads/quality_control/");  // local:  /itascaplastics/uploads/quality_control/
      if($resp != 'error') {
        $iid = $_POST['qc_p_id']>0?$_POST['qc_p_id']:mysqli_insert_id($conn);
        $q = "UPDATE qc_profile SET OREF = '".$_FILES['OREF']['name']."' WHERE qc_p_id = $iid";
        $r = mysqli_query($conn,$q);
      } else {
        echo $resp;
      }
    }


//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }

  $qc_bow_fields = array("Surfaces" => "_REFSURF","Orientation Surface" => "_ORIENT","Orientation Direction" => "_ODIR", "Pieces" => "_ONEPC","Side" => "_SIDE", "" => "_LALL","Full Length" => "_LTEST", "Notes" => "_NOTES", "Nominal" => "_NOM", "Tolerance" => "_TOL" );
  if(isset($_POST['qc_b_id'])) {
    if($_POST['qc_b_id']!='') {
      $q = "UPDATE qc_bow SET WO = {$_POST['WO']}, ";
      $val = "";
      $i = 1;
      while($i <=4) {
        foreach ($qc_bow_fields as $k => $v) {
          $val .= "B$i$v = '{$_POST['B'.$i.$v]}', ";
        }
        $i++;
      }
      $q .= substr($val, 0, strlen($val)-2)." WHERE qc_b_id = {$_POST['qc_b_id']}";
    } else {
      $q = "";
      $val = "SELECT $id, '".mysqli_escape_string($conn,$_POST['IP_PN'])."', '{$_POST['WO']}', ";
      $i = 1;
      while($i <=4) {
        foreach ($qc_bow_fields as $k => $v) {
          $q .= "B$i$v, ";
          $val .= "'{$_POST['B'.$i.$v]}', ";
        }
        $i++;
      }
      $q = "INSERT INTO qc_bow (qc_b_part_id, IP_PN, WO, ".$q;
      $q = substr($q, 0, strlen($q)-2).") ".substr($val, 0, strlen($val)-2);
    }

    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}part/view/$id';</script>";
    } else {
      echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }

?>


<?php
  if(isset($GLOBALS['action']) && $GLOBALS['action']!='') {
    if(isset($GLOBALS['id'])) {
      $q = "SELECT * 
        FROM parts 
        JOIN quotes ON quote_id = part_quote_id
        JOIN clients ON client_id = quote_client_id
        LEFT OUTER JOIN dies ON die_id = quote_die_id
        LEFT OUTER JOIN users ON user_id = part_approvedby
        LEFT OUTER JOIN documents ON doc_parent_id = die_id AND doc_parenttype = 1 AND doc_type = 10 AND doc_deletedate IS NULL
        WHERE part_id = {$GLOBALS['id']} 
        AND part_deletedate IS NULL";
      $r = mysqli_query($conn,$q);
      $part = mysqli_fetch_assoc($r);

      $q = "SELECT * FROM orders LEFT JOIN schedule ON sched_order_id = order_id WHERE order_part_id = $id GROUP BY order_id ORDER BY sched_id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $orders = array();
        while($order = mysqli_fetch_assoc($r)) {
          $orders[] = $order;
        }
      }
    }
?>

    <div class="row align-items-start">
      <div class="col-md-7">
        <div class="boxheader"><?= ucfirst(strtolower($GLOBALS['action']));?> Part <?= $GLOBALS['id']>0?$GLOBALS['id']:''; ?></div>
        <form method="POST" id="partform">
          <input type="hidden" name="part_id" value="<?=$GLOBALS['id'];?>">
          <input type="hidden" name="approval-prev" value="<?=$part['part_approvedby'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>Quote No</td><td>
                <a target="_blank" href="<?= $GLOBALS['base_url'];?>quotes/view/<?= $part['quote_id']; ?>"><?= $part['quote_id']; ?></a>
              </td></tr>
              <tr><td>Customer</td><td>
                <a target="_blank" href="<?= $GLOBALS['base_url'];?>customers/view/<?= $part['client_id']; ?>"><?= $part['client_customername']; ?></a>
              </td></tr>
              <tr><td>Length</td><td>
                <?= floatval($part['part_length']); ?>
              </td></tr>
              <tr><td>Description</td><td>
                <?= $part['quote_description']; ?>
              </td></tr>
              <tr><td>Die No</td><td>
                <a target="_blank" href="<?= $GLOBALS['base_url'];?>dies/view/<?= $part['die_id']; ?>"><?= $part['die_number']; ?></a>
              </td></tr>


              <tr><td>Part No</td><td>
                <?= data_val('part_number',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Part Number',$extras='required','');?>
              </td></tr>

              <tr><td>Cust Drawing No</td><td>
                <?= data_val('part_custdrawingno',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer Drawing No',$extras='','');?>
              </td></tr>

              <tr><td>Current Print</td><td>
                <?php
                  if($part['doc_filename'] != '') {
                  ?>
                    <a href="<?= $GLOBALS['base_url'];?>docs/<?= $part['doc_filename']; ?>" target="_blank">Current Print</a>
                  <?php
                  } else {
                  ?>
                    Not set
                  <?php
                  }
                ?>
              </td></tr>

              <tr><td>Cust Part No</td><td>
                <?= data_val('part_custpartno',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer Part Number',$extras='','');?>
              </td></tr>

              <tr><td>Sample Approved</td><td>
                <?php
                  if($GLOBALS['action']=='view') {
                    if($part['part_approvedby']!='') {
                      echo 'Approve by '.$part['user_first'] . ' ' .$part['user_last'] .' on ' . date('n/j/Y g:ia',strtotime($part['part_approvedate']));
                    } else {
                      echo '<strong>Not Yet Approved</strong>';
                    }
                  } else {
                    $checked = '';
                    if(@$part['part_approvedby']!='') {
                      $checked = 'checked';
                    }
                    echo '<div class="form-check">
                      <input class="form-check-input approval-check" type="checkbox" value="'.$_SESSION['user']['user_id'].'" id="part_approvedby" name="part_approvedby" '.$checked.'>
                      <label class="form-check-label" for="part_approvedby">
                        Approved
                      </label>
                    </div>';
                  }
                ?>
              </td></tr>

            </tbody>
          </table>


          <div class="modal fade" id="approvalModal" tabindex="-1" role="dialog" aria-labelledby="approvalModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="approvalModalTitle">Part Approval</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <span class="font-weight-bold approved">Are you sure you have customer approval on this part?</span>
                  <span class="d-none font-weight-bold unapproved">Are you sure you want to uncheck customer approval?</span>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary approval-btn" data-dismiss="modal" data-action="undo">Undo</button>
                  <button type="button" class="btn btn-primary approval-btn" data-action="do">Proceed</button>
                </div>
              </div>
            </div>
          </div>


          <?php
            if($GLOBALS['action']=='view') {
              $i=1;
              while($i<=3) {
                if($i==1) {
                  $title = 'Materials';
                  $table = 'quotematerials';
                  $tid = 'qm';
                  $qcost = 'qm_cost';
                } else if($i==2) {
                  $title = 'Colors';
                  $table = 'quotematerialcolors';
                  $tid = 'qmc';
                  $qcost = 'qmc_cost';
                } else {
                  $title = 'Extra Costs';
                  $table = 'quoteextras';
                  $tid = 'qe';
                  $qcost = 'qe_costperunit';
                }
                ?>
                <div class="boxheader"><?=$title;?></div>
                <?php
                  $q = "SELECT *, (SELECT mp_price FROM materialprices WHERE mp_material_id = pd_mat_id ORDER BY mp_updatedate DESC LIMIT 1) AS currprice,
                      (SELECT mp_updatedate FROM materialprices WHERE mp_material_id = pd_mat_id ORDER BY mp_updatedate DESC LIMIT 1) AS pricedate
                    FROM partdetails 
                    JOIN parts ON part_id = pd_part_id
                    JOIN $table ON {$tid}_id = pd_qd_id
                    LEFT OUTER JOIN materials ON material_id = pd_mat_id
                    WHERE part_id = {$GLOBALS['id']}
                    AND pd_type = $i";
                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      $price = $row['pd_price'] > 0 ? $row['pd_price'] : 1;
                      if($row['ItemCodeDesc']=='') {
                        $partdesc = '<b>No Material Selected!</b>';
                      } else {
                        $partdesc = $row['ItemCode'] . ' - ' . $row['ItemCodeDesc'];
                      }
                      echo '<table class="table table-striped tableborder table-condensed">';
                      if(stristr($partdesc, "No Material")) {
                        echo '<tr><td width=85%>Quote: ' . $row[$tid.'_description'] . '</td><td align="right">$' . $row[$qcost] . '</td></tr>';
                      }
                      echo '<tr><td>Material: ' . $partdesc . '</td><td align="right">';
                      if($table == 'quoteextras' && $row['pd_box'] > 0) { 
                        echo '(Box - '.(float)$row['pd_box_length'].' x '.(float)$row['pd_box_width'].' x '.(float)$row['pd_box_height'].' - #'.$row['pd_box_design'].') ';
                      }
                      echo '$' . @$row['pd_price'] . '</td></tr>
                        <tr><td colspan=2>Notes: ' . $row['pd_notes'] . '</td></tr>';
                      if($row['pd_price']!= $row['currprice'] && $row['currprice']!='') {
                        $dir = $row['pd_price']>$row['currprice']?'decrease':'increase';
                        $color = $row['pd_price']>$row['currprice']?'#008e03':'#ce0000';

                        $amt = '';
                        if ($row['pd_price'] != 0)
                          $amt = number_format(abs((($row['currprice']-$row['pd_price'])/$price*100)),2);

                        echo '<tr><td colspan=2><h6><span style="color:' . $color . ';">Note: The price of this material last changed on ' . date("n/j/Y", strtotime($row['pricedate'])) . '.<br>The price is now $' . $row['currprice'] . '
                          which is a ' . $amt . '% ' . $dir . '.</h6></td></tr>';
                      }
                      echo '</table>';
                    }
                  } else {
                    echo 'No '.$title.' Records';
                  }
                  $i++;
              }
            } else {
              $i=1;
              while($i<=3) {
                if($i==1) {
                  $title = 'Materials';
                  $table = 'quotematerials';
                  $tid = 'qm';
                  $qcost = 'qm_cost';
                } else if($i==2) {
                  $title = 'Colors';
                  $table = 'quotematerialcolors';
                  $tid = 'qmc';
                  $qcost = 'qmc_cost';
                } else {
                  $title = 'Extra Costs';
                  $table = 'quoteextras';
                  $tid = 'qe';
                  $qcost = 'qe_costperunit';
                }
                ?>
                <div class="boxheader"><?=$title;?></div>
                <?php
                  $q = "SELECT *, (SELECT mp_price FROM materialprices WHERE mp_material_id = pd_mat_id ORDER BY mp_updatedate DESC LIMIT 1) AS currprice
                    FROM partdetails 
                    JOIN parts ON part_id = pd_part_id
                    JOIN $table ON {$tid}_id = pd_qd_id
                    LEFT OUTER JOIN materials ON material_id = pd_mat_id
                    WHERE part_id = {$GLOBALS['id']}
                    AND pd_type = $i";

                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                    echo '<table class="table table-striped tableborder table-condensed"><input type="hidden" name="pd_id[]" value="'.$row['pd_id'].'"><input type="hidden" name="mat_id[]" value="' . @$row['material_id'] . '">
                      <tr><td width=85%>Quote: ' . $row[$tid.'_description'] . '</td><td>$' . $row[$qcost] . '</td></tr>
                      <tr><td><input type="text" class="form-control input-sm material_auto" name="material" placeholder="Choose Material" size=40 value="' . htmlspecialchars($row['ItemCodeDesc'] ?? '') . '">
                        <div class="srch_results material_results"></div></td><td class="text-nowrap text-right">';
                    if($table == 'quoteextras') {
                      $checked = @$row['pd_box']>0?'checked':'';
                    ?>
                      <div class="d-flex align-items-end">
                      <div>
                        <label class="d-inline-block mr-2"><input type="radio" class="form-control" name="pd_box" value="<?php echo @$row['material_id'];?>" <?php echo $checked;?>> Box</label>
                        <label class="text-left">Design
                          <br>
                            <select class="form-control" name="pd_box_design[]" value="<?php echo @$row['pd_box_design'];?>">
                              <option value="4100000" <?php echo @$row['pd_box_design'] == 4100000 ? 'selected' : '';?>>4100000 - FPF</option>
                              <option value="4010001" <?php echo @$row['pd_box_design'] == 4010001 ? 'selected' : '';?>>4010001 - OPF</option>
                              <option value="41000233" <?php echo @$row['pd_box_design'] == 41000233 ? 'selected' : '';?>>41000233</option>
                              <option value="410002331" <?php echo @$row['pd_box_design'] == 410002331 ? 'selected' : '';?>>410002331</option>
                              <option value="2030001" <?php echo @$row['pd_box_design'] == 2030001 ? 'selected' : '';?>>2030001 - FOL</option>
                              <option value="2000001" <?php echo @$row['pd_box_design'] == 2000001 ? 'selected' : '';?>>2000001 - HSC</option>
                              <option value="2010001" <?php echo @$row['pd_box_design'] == 2010001 ? 'selected' : '';?>>2010001 - RSC</option>
                              <option value="2010100" <?php echo @$row['pd_box_design'] == 2010100 ? 'selected' : '';?>>2010100</option>
                            </select>
                        </label>
                        <label class="text-left">Length
                          <br><input type="text" class="form-control" size="4" placeholder="Length" name="pd_box_length[]" value="<?php echo @$row['pd_box_length'];?>">
                        </label>
                        <label class="text-left">Width
                          <br><input type="text" class="form-control" size="4" placeholder="Width" name="pd_box_width[]" value="<?php echo @$row['pd_box_width'];?>">
                        </label>
                        <label class="text-left">Height
                          <br><input type="text" class="form-control" size="4" placeholder="Height" name="pd_box_height[]" value="<?php echo @$row['pd_box_height'];?>">
                        </label>
                        <label class="text-left">X1
                          <br><input type="text" class="form-control" size="4" placeholder="X1" name="pd_box_x1[]" value="<?php echo @$row['pd_box_x1'];?>">
                        </label>
                      </div>
                    <?php
                    } else {  // include these empty fields to keep the form arrays lined up
                      ?>
                        <input type="hidden" name="pd_box_design[]" value="">
                        <input type="hidden" name="pd_box_length[]" value="">
                        <input type="hidden" name="pd_box_width[]" value="">
                        <input type="hidden" name="pd_box_height[]" value="">
                        <input type="hidden" name="pd_box_x1[]" value="">
                      
                      <?php
                    }
                    ?>
                    <div>
                        <label class="text-left">Cost
                          <input name="cost[]" type="text" class="form-control input-sm mt-2 d-block" placeholder="Cost" size=8 value="<?php echo @$row['pd_price'];?>">
                        </label>
                      </div></div></td></tr>
                      <tr><td colspan=2><textarea class="form-control input-sm fulltext" placeholder="Notes" name="description[]"><?php echo @$row['pd_notes'];?></textarea></td></tr>
                    <?php
                    if($row['pd_price']!= $row['currprice'] && $row['currprice']!='') {
                      echo '<tr><td>Price Change</td></tr>';
                    }
                    echo '</table>';
                    }
                  } else {
                    echo '<table class="table table-striped tableborder table-condensed"><tr><td>No '.$title.' Records</td></tr></table>';
                  }
                  $i++;
              }

            }

          ?>


<?php
  if($GLOBALS['action']=='add') {
    echo '<input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/\'">';
  } elseif($GLOBALS['action']=='edit') {
    echo '<input class="btn btn-primary btn-sm savepart" type="button" value="Save" data-id="'.$GLOBALS['id'].'"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/view/' . $GLOBALS['id'] . '\'">';
  } else {
    echo '<input class="btn btn-primary btn-sm" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/edit/' . $GLOBALS['id'] . '\'">';

  }
?>
                  

        </form>
      </div>

      <div class="col-md-5">



<!-- ----------- RIGHT COSTS ---------- -->
        <div class="boxheader">Costs</div>
        
          <?php
            $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$part['part_quote_id']} AND ql_length = {$part['part_length']} ORDER BY ql_length";
            $rr = mysqli_query($conn,$q);

            $lenary=array();

            if(mysqli_num_rows($rr)>0) {
              while($rrow = mysqli_fetch_assoc($rr)) {
                $lenary[]=$rrow['ql_length'];
              }
            }

            $q = "SELECT * 
              FROM quotes 
              JOIN clients ON client_id = quote_client_id 
              LEFT OUTER JOIN dies ON die_id = quote_die_id
              WHERE quote_id = {$part['part_quote_id']}";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $quote[] = $row;
              }
            }
            $quote_calcs = getCalcs($quote[0]['quote_id'],'',$conn);
          //print_r($quote_calcs);
            foreach ($lenary as $k => $v) {
              $v = (float)$v;
          ?>
            <table class="table table-striped tableborder table-condensed acct-fields">
              <tbody>
                <tr><td>Tot Ft</td><td>Parts</td><td>Mach Cost</td><td>Cost/Unit</td><td>Cost/Foot</td><td>Sale Price</td></tr>
                <?php 
                  /* show 5 quantity summaries/accounting */
                  $q = "SELECT DISTINCT qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$quote[0]['quote_id']} ORDER BY qq_quantity";
                  $rq = mysqli_query($conn,$q);

                  $i=1;
                    if(mysqli_num_rows($rq)>0) {
                      while($rqrow = mysqli_fetch_assoc($rq)) {
                ?>

                      <tr class="qtyrow">
                        <td>
                          <?= $rqrow['qq_quantity'];?>
                        </td>
                        <td>
                          <span class="qty<?=$i;?>-qtycalc"><?=@number_format($quote_calcs[$k]['qty'.$i]['qtycalc'],0);?></span>
                        </td>
                        <td>
                          <?= $rqrow['qq_gm'];?>%
                        </td>
                        <td><span class="qty<?=$i;?>-costpt"><?=@number_format($quote_calcs[$k]['qty'.$i]['pricee'],3);?></span></td>
                        <td><span class="qty<?=$i;?>-costft"><?=@number_format($quote_calcs[$k]['qty'.$i]['costft'],3);?></span></td>
                        <td><span class="qty<?=$i;?>-saleprice"><?=@number_format($quote_calcs[$k]['qty'.$i]['salesprice'],3);?></span></td>
                        </tr>
                      <tr class="acct"><td></td><td colspan=4>
                        <table class="table tableborder table-condensed sum-table">
                          <tr><td>Part Weight In Grams</td><td class="quote_partweight"><?= @number_format($quote_calcs[$k]['qty'.$i]['ptwt'],0); ?></td></tr>
                          <tr><td>Rate In Pounds Per Hour</td><td class="quote_ratelbhr"><?=@$quote_calcs['lbshr'];?></td></tr>
                          <tr><td>Total Pounds:</td><td class="qty<?=$i;?>-lbs"><?=@$quote_calcs[$k]['qty'.$i]['lbs'];?></td></tr>
                          <tr><td>Feet Per Minute:</td><td class="qty<?=$i;?>-ftmin"><?=@$quote_calcs[$k]['qty'.$i]['ftmin'];?></td></tr>
                          <tr><td>Parts Per Hour:</td><td class="qty<?=$i;?>-pthr"><?=@$quote_calcs[$k]['pthr'];?></td></tr>
                          <tr><td>Parts Per Minute:</td><td class="qty<?=$i;?>-ptmin"><?=@$quote_calcs['ptmin'];?></td></tr>
                          <tr><td>Total Hours:</td><td class="qty<?=$i;?>-tothr"><?=@number_format($quote_calcs[$k]['qty'.$i]['tothr'],1);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td colspan=2><b>Direct Costs</b></td></tr>
                          <tr><td>Plastic:</td><td class="qty<?=$i;?>-plastic al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['plastic'],2);?></td></tr>
                          <tr><td>Extra:</td><td class="qty<?=$i;?>-extra al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['extra'],2);?></td></tr>
                          <tr><td>Secondary:</td><td class="qty<?=$i;?>-sec al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['sec'],2);?></td></tr>
                          <tr><td>Packers:</td><td class="qty<?=$i;?>-pack al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['pack'],2);?></td></tr>
                          <tr class="subtotalsrow"><td><b>Direct Costs Total:</b></td><td class="qty<?=$i;?>-direct al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['direct'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td colspan=2><b>Operating Expense</b></td></tr>
                          <tr><td>Machine Cost:</td><td class="qty<?=$i;?>-machcost al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['machcost'],2);?></td></tr>
                          <tr><td>Set-Up Cost:</td><td class="qty<?=$i;?>-setup al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['setup'],2);?></td></tr>
                          <tr><td>Extra Machine Cost:</td><td class="qty<?=$i;?>-extramach al-right"><?=@number_format($quote_calcs[$k]['qty'.$i]['extramach'],2);?></td></tr>
                          <tr class="subtotalsrow"><td><b>Operating Expense Total:</b></td><td class="qty<?=$i;?>-opexp al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['operating'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr class="totalsrow"><td><b>Total Cost:</b></td><td class="qty<?=$i;?>-totalcost al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['totalcost'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td><b>Gross Margin %:</b></td><td class="qty<?=$i;?>-gmp al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['gmp']*100,2);?></td></tr>
                          <tr><td><b>Gross Margin:</b></td><td class="qty<?=$i;?>-gm al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['gm'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td><b>Price/Meter:</b></td><td class="qty<?=$i;?>-pricem al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['pricem'],2);?></td></tr>
                          <tr><td><b>Price Each:</b></td><td class="qty<?=$i;?>-pricee al-right emph"><?=@number_format($quote_calcs[$k]['qty'.$i]['pricee'],3);?></td></tr>
                        </table></td><td colspan=2></td>
                      </tr>

                <?php
                      $i++;
                    } 
                  }
                ?>

              </tbody>
            </table>
          <?php
             }
          ?>

        <div class="boxheader">Orders</div>
        <table class="table table-striped tableborder table-condensed">
          <tbody>
          <tr><th>WO Number</th><th>Quantity</th><th>Delivery Date</th><th>Status</th></tr>
        <?php
          if(isset($orders) && is_array($orders) && sizeof($orders)>0) {
            foreach ($orders as $k => $v) {
              // get status here (unscheduled, scheduled (with est completion date, line #), completed)
              echo '<tr><td><a href="'.$GLOBALS['base_url'].'orders/view/'.$v['order_id'].'">'.$v['order_wonumber'].'</a></td><td>' . $v['order_quantity'] . '</td><td>' . nullDate($v['order_deliverydate'],'n/j/Y').'</td><td>' . getOrderStatus($v['order_id'],$v['sched_id'],$conn) . '</td></tr>';  
            }
            echo '<tr><td colspan="4"><input type="button" class="btn btn-sm btn-primary" value="Create New Order" data-toggle="modal" data-target="#createorder"></td></tr>';              
          } else {
            /*
            if($part['die_profile']=='') {
          ?>
            <tr><td colspan="4">Set the <a href="<?=$GLOBALS['base_url'];?>dies/view/<?=$part['die_id'];?>" target="_blank">Die Profile</a> before creating Order.</td></tr>
          <?php
            } else {
            */
              echo '<tr><td colspan="4"><input type="button" class="btn btn-sm btn-primary" value="Create New Order" data-toggle="modal" data-target="#createorder"></td></tr>';              
            //}
          }
        ?>
          </tbody>
        </table>


        <?php

          include("./includes/quality-control.php");
        ?>
<?php

        $ptwt = $quote_calcs['ptwt'];
        $ptwtot = $ptwt * $part['part_length'] / 12;

        echo '<div id="createorder" class="modal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Create Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <form method="POST" action="" id="createorderfrm">
                <input type="hidden" name="part_id" value="'.$id.'">
                <input type="hidden" name="ptwtot" value="'.$ptwtot.'">
                <input type="hidden" name="length" value="'.floatval($part['part_length']).'">
                <input type="hidden" name="lbshr" value="'.$quote_calcs['lbshr'].'">
                <input type="hidden" name="quote_setup" value="'.$part['quote_setup'].'">
                <div class="modal-body">
                <table class="table tableborder table-condensed">
                  <tr><td>Delivery Date:</td><td><input type="text" class="form-control input-xs datepicker req" value="" name="order_deliverydate"></td></tr>
                  <tr><td>Quantity:</td><td><input type="text" class="form-control input-xs req" value="" name="order_quantity" autocomplete="off"></td></tr>
                  <tr><td>WO Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_wonumber" autocomplete="off"></td></tr>
                  <tr><td>PO Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_ponumber" autocomplete="off"></td></tr>
                  <tr><td>Sales Order Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_salesordernumber" autocomplete="off"></td></tr>
                  <tr><td>Sale Price:</td><td><input type="text" class="form-control input-xs req" value="" name="order_saleprice" autocomplete="off"></td></tr>
                </table>
                </div>
                <div class="modal-footer">
                  <input type="button" class="btn btn-primary createorder" value="Save">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
              </form>                            
            </div>
          </div>
        </div>';


?>





        <?php do_documentcenter('part',$GLOBALS['id'],2,$conn);?>
      </div>

    </div>

<?php
  } else {
      $q = "SELECT * 
        FROM parts 
        JOIN quotes ON quote_id = part_quote_id
        JOIN clients ON client_id = quote_client_id
        JOIN users ON user_id = part_createdby
        LEFT OUTER JOIN dies ON die_id = quote_die_id
        LEFT OUTER JOIN orders ON order_part_id = part_id
        WHERE part_deletedate IS NULL 
        ORDER BY part_createdate DESC";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Parts<span class="icon-grp"></span></div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Part No</th><th>Die No</th><th>Order No</th><th>Customer</th><th>Cust Part No</th><th>Cust Drawing No</th><th>Description</th><th>Length</th><th>Created By</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/view/' . $row['part_id'] . '\'" data-id="' .$row['part_id'].'" data-name="part" data-table="parts">
                      <td>' . $row['part_number'] . '</td>
                      <td>' . $row['die_number'] . '</td>
                      <td>' . $row['order_id'] . '</td>
                      <td>' . $row['client_customername'] . '</td>
                      <td>' . $row['part_custpartno'] . '</td>
                      <td>' . $row['part_custdrawingno'] . '</td>
                      <td>' . $row['quote_description'] . '</td><td>' . floatval($row['part_length']) . ' in.</td>
                      <td>' . $row['user_first'] . '</td><td>' . date("n/j/Y g:ia", strtotime($row['part_createdate'])) . '</td><td>' . icon_img('d') . '</td></tr>';
                  }
                } else {
                  echo '<tr><td colspan=10>No parts yet</td></tr>';
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
<?php
  }
?>


<?php
  include_once('./includes/footer.php');
?>



