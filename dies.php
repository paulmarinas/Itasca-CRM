<?php
  include_once('./includes/header.php');


  /* ADD die_profile TO dies TABLE! */

  if(isset($_POST['proc_name']) || isset($_POST['proc_url'])) {
//print_r($_POST);
    if($_POST['proc_id']!='') {
      $q = "UPDATE procedures 
        SET proc_name = '".mysqli_escape_string($conn,$_POST['proc_name'])."', proc_description = '".mysqli_escape_string($conn,$_POST['proc_description'])."', proc_url ='".mysqli_escape_string($conn,$_POST['proc_url'])."'
        WHERE proc_id = {$_POST['proc_id']}";
    } else {
      $q = "INSERT INTO procedures (proc_ref_id, proc_ref_type, proc_name, proc_dc_id, proc_description, proc_url, proc_order) 
        SELECT $id, 'dies', '".mysqli_escape_string($conn,$_POST['proc_name'])."', '{$_POST['dc_id']}', '".mysqli_escape_string($conn,$_POST['proc_description'])."', '".mysqli_escape_string($conn,$_POST['proc_url'])."', 1000";
    }
//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}dies/view/$id/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['qc_dim'])) {
    //print_r($_POST);
    $i = 0;
    while($i < sizeof($_POST['qc_dim_id'])) {
      if($_POST['qc_dim_id'][$i]!='') {
        $q = "UPDATE qc_dimensions 
          SET qc_dim_tab = '{$_POST['qc_dim_tab'][$i]}',
            qc_dim_characteristic = '{$_POST['qc_dim_characteristic'][$i]}',
            qc_dim_nom = '{$_POST['qc_dim_nom'][$i]}',
            qc_dim_tol = '{$_POST['qc_dim_tol'][$i]}',
            qc_dim_specfrom = '{$_POST['qc_dim_specfrom'][$i]}',
            qc_dim_critical = '{$_POST['qc_dim_critical'][$i]}',
            qc_dim_samplesize = '{$_POST['qc_dim_samplesize'][$i]}',
            qc_dim_samplefreq = '{$_POST['qc_dim_samplefreq'][$i]}',
            qc_dim_meter = '{$_POST['qc_dim_meter'][$i]}',
            qc_dim_fixture = '{$_POST['qc_dim_fixture'][$i]}',
            qc_dim_technique = '{$_POST['qc_dim_technique'][$i]}',
            qc_dim_control = '{$_POST['qc_dim_control'][$i]}',
            qc_dim_stampby = {$_SESSION['user']['user_id']},
            qc_dim_stampdate = NOW()
          WHERE qc_dim_id = {$_POST['qc_dim_id'][$i]}";
      } else {
        $q = "INSERT INTO qc_dimensions (qc_dim_die_id, qc_dim_tab, qc_dim_characteristic, qc_dim_nom, qc_dim_tol, qc_dim_specfrom, qc_dim_critical, qc_dim_samplesize, qc_dim_samplefreq, qc_dim_meter, qc_dim_fixture, qc_dim_technique, qc_dim_control, qc_dim_stampby, qc_dim_stampdate)
          SELECT $id, '{$_POST['qc_dim_tab'][$i]}', '{$_POST['qc_dim_characteristic'][$i]}', '{$_POST['qc_dim_nom'][$i]}', '{$_POST['qc_dim_tol'][$i]}', '{$_POST['qc_dim_specfrom'][$i]}', '{$_POST['qc_dim_critical'][$i]}',
            '{$_POST['qc_dim_samplesize'][$i]}', '{$_POST['qc_dim_samplefreq'][$i]}', '{$_POST['qc_dim_meter'][$i]}', '{$_POST['qc_dim_fixture'][$i]}', '{$_POST['qc_dim_technique'][$i]}', '{$_POST['qc_dim_control'][$i]}', {$_SESSION['user']['user_id']}, NOW()";
      }
//echo $q.'<br>';
      $r = mysqli_query($conn,$q);
      $i++;
    }
    if($r===true) {
      $mssg = "";
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}dies/view/$id/?mssg=$mssg';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['die_description'])) {
    $mssg = '';
    if($_POST['die_id']==0) {
      $q = "SELECT * FROM dies WHERE die_number = '{$_POST['die_number']}'";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $_POST['die_number']='';
        $mssg = "Please select a unique Die Number.  This one is already in use.";
      }

      $q = "INSERT INTO dies (die_number, die_description, die_qcintreval, die_createdby, die_createdate) SELECT ";
      foreach ($_POST as $k => $v) {
        if($k!='die_id' && $k!='old_die_number') {
          $q .= "'$v', ";
        }
      }
      $q .= $_SESSION['user']['user_id'].', NOW()';
//echo $q;
      $r = mysqli_query($conn,$q);
      $id = mysqli_insert_id($conn);


      if($_FILES) {
        $target_path = "./docs/dies/";
        $t = explode(".", $_FILES['die_image']['name']);

        $f = $t[0]."-".$id.".".$t[1];
        $target_path = $target_path . $f; 

        if(move_uploaded_file($_FILES['die_image']['tmp_name'], $target_path)) {
          $q = "UPDATE dies SET die_image = '$f' WHERE die_id = $id";
          $r = mysqli_query($conn,$q);
        } else {
          echo '<br>'.$_FILES['die_image']['error'];
        }
      }


    } else {
      if(isset($_FILES['die_image']) && $_FILES['die_image']['size']>0) {
        $target_path = "./docs/dies/";
        $t = explode(".", $_FILES['die_image']['name']);

        $f = $t[0]."-".$_POST['die_id'].".".$t[1];
        $target_path = $target_path . $f; 

        if(move_uploaded_file($_FILES['die_image']['tmp_name'], $target_path)) {
          $q = "UPDATE dies SET die_image = '$f' WHERE die_id = {$_POST['die_id']}";
          $r = mysqli_query($conn,$q);
        } else {
          echo '<br>'.$_FILES['die_image']['error'];
        }
      }

      if(isset($_FILES['die_referencedrawing']) && $_FILES['die_referencedrawing']['size']>0) {
        $target_path = "./uploads/quality_control/";
        $t = explode(".", $_FILES['die_referencedrawing']['name']);

        $f = $t[0]."-".$_POST['die_id'].".".$t[1];
        $target_path = $target_path . $f; 

        if(move_uploaded_file($_FILES['die_referencedrawing']['tmp_name'], $target_path)) {
          $q = "UPDATE dies SET die_referencedrawing = '$f' WHERE die_id = {$_POST['die_id']}";
          $r = mysqli_query($conn,$q);
        } else {
          echo '<br>'.$_FILES['die_referencedrawing']['error'];
        }
      }

      if($_POST['old_die_number']!=$_POST['die_number']) {
        $q = "SELECT * FROM dies WHERE die_number = '{$_POST['die_number']}'";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $_POST['die_number']='';
          $mssg = "Please select a unique Die Number.  This one is already in use.";
        }
      }

      $q = "UPDATE dies SET ";
      foreach ($_POST as $k => $v) {
        if($k!='die_id' && $k!= 'die_image' && $k!='old_die_number') {
          $q .= "$k = '$v', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE die_id = {$_POST['die_id']}";

      
      $r = mysqli_query($conn,$q);
    }
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}dies/view/$id/?mssg=$mssg';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php

  if(isset($GLOBALS['action']) && $GLOBALS['action']!='') {
    if(isset($GLOBALS['id'])) {
      $q = "SELECT *, (SELECT doc_filename FROM documents WHERE doc_parent_id = {$GLOBALS['id']} AND doc_parenttype = 1 AND doc_type = 45 AND doc_deletedate IS NULL LIMIT 1) AS 'IP QC', 
          (SELECT doc_filename FROM documents WHERE doc_parent_id = {$GLOBALS['id']} AND doc_parenttype = 1 AND doc_type = 46 AND doc_deletedate IS NULL LIMIT 1) AS 'Cust Drawing'
        FROM dies 
        LEFT OUTER JOIN quotes ON quote_die_id = die_id
        LEFT OUTER JOIN clients ON client_id = quote_client_id
        JOIN users ON user_id = die_createdby
        WHERE die_id = {$GLOBALS['id']}";

      $r = mysqli_query($conn,$q);
      $die = mysqli_fetch_assoc($r);
      if(@$die['quote_id']=='') {
        $del = '<input type="button" value="Delete" class="delete btn btn-danger btn-xs" data-id="' . @$die['die_id'] . '" data-table="dies" data-type="die" data-name="die number ' . @$die['die_number'] . '">';
      }
    }

?>

    <div class="row">
      <div class="col-md-3">
        <div class="boxheader"><?= ucfirst(strtolower($GLOBALS['action']));?> Die <?= $GLOBALS['id']>0?$GLOBALS['id']:''; ?></div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="die_id" value="<?=$GLOBALS['id'];?>">
          <input type="hidden" name="old_die_number" value="<?=$die['die_number'] ?? '';?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td class="font-weight-bold">Die No</td><td>
                <?= data_val('die_number',@$die,'',true,'',20,$class='form-control input-sm',$cssid='',$placeholder='Die Number',$extras='required','');?>
              </td></tr>
              <tr><td class="font-weight-bold">Description</td><td>
                <?= data_val('die_description',@$die,'textarea',true,'',270,$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='required','');?>
              </td></tr>
              <?php
                if($GLOBALS['action']!='view') {
              ?>
                <tr><td class="font-weight-bold">Image</td><td>
                  <?= data_val('die_image',@$die,'file',true,'','',$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='','');?>
                </td></tr>

              <?php
                }
              ?>
<!--               <tr><td class="font-weight-bold">Reference Drawing</td><td>
                <?= data_val('die_referencedrawing',@$die,'image',true,'','',$class='form-control input-sm die_image',$cssid='',$placeholder='',$extras=$GLOBALS['base_url'].'uploads/quality_control/','');?>
              </td></tr>
 -->
              <?php
                if(@$die['IP QC']!='') {
                  echo '<tr><td colspan="2" class="font-weight-bold">IP QC Drawing</td></tr>
                    <tr><td colspan="2"><a href="#"  data-toggle="modal" data-target="#IPModal"><img src="'.$GLOBALS['base_url'].'docs/'.$die['IP QC'].'" class=" die_image" alt="IP QC Drawing"></td></tr>';
                }
                if(@$die['Cust Drawing']!='') {
                  echo '<tr><td colspan="2" class="font-weight-bold">Customer Drawing</td></tr>
                    <tr><td colspan="2"><a href="#"  data-toggle="modal" data-target="#CustDrawModal"><img src="'.$GLOBALS['base_url'].'docs/'.$die['Cust Drawing'].'" class=" die_image" alt="Customer Drawing"></td></tr>';
                }

              ?>


              <tr><td class="font-weight-bold">Customer</td><td>
                <a href="<?=$GLOBALS['base_url'];?>customers/view/<?=@$die['client_id'];?>"><?= @$die['client_customername'];?></a>
              </td></tr>

              <tr><td class="font-weight-bold">QC Interval</td><td><?= data_val('die_qcinterval',@$die,'',true,'',20,$class='form-control input-sm',$cssid='',$placeholder='(in minutes)',$extras='required','');?></td></tr>

              <tr><td class="font-weight-bold">Created By</td><td>
                <?= @$die['user_first'];?>
              </td></tr>
              <tr><td class="font-weight-bold">Created</td><td>
                <?= nullDate(@$die['die_createdate'],'n/j/Y g:ia',''); ?>
              </td></tr>
                <td colspan=2>
                  <?php
                    if($GLOBALS['action']=='add') {
                      echo '<input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'dies/\'">';
                    } elseif($GLOBALS['action']=='edit') {
                      echo '<input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'dies/view/' . $GLOBALS['id'] . '\'">';
                    } else {
                      echo '<input class="btn btn-primary btn-sm" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'dies/edit/' . $GLOBALS['id'] . '\'">';

                    }
                  ?>
                  
                </td>
              </tr>
              <tr><td colspan="2" class="error"><?=@$_GET['mssg'];?></td></tr>
            </tbody>
          </table>


          <div class="modal" id="IPModal" tabindex="-1" role="dialog" aria-labelledby="IPModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered modal-xl" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">IP QC Drawing</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <img src="<?php echo $GLOBALS['base_url'].'docs/'.$die['IP QC'];?>" class="w-100">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>          

          <div class="modal" id="CustDrawModal" tabindex="-1" role="dialog" aria-labelledby="CustDrawModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered modal-xl" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Customer Drawing</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <img src="<?php echo $GLOBALS['base_url'].'docs/'.$die['Cust Drawing'];?>" class="w-100">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>          


            <?php
              if($GLOBALS['action']=='view' && @$die['die_image']!='') {
                echo '<div style="position:relative;">
                    <img src="' .$GLOBALS['base_url'] . 'docs/dies/' . $die['die_image'] . '" class="dieimg">
                    <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete overicon" title="Delete" data-id="' . $GLOBALS['id'] . '" data-type="dieimg" data-table="dieimg" data-name="this die image">
                  </div>';
              }
            ?>
        </form>
      </div>


      <div class="col-md-4">
        <div class="boxheader">Die Profile</div>

          <table class="table tableborder table-condensed">
            <tbody>
              <?php
                if(!@$die['die_profile']) {
                  echo '<tr><td>No Profile Set</td></tr>';
                } else {
                  echo '<tr><th>Type</th><th>Preferred</th><th>Don\'t Use</th></tr>';
                  $profile = json_decode($die['die_profile']);
//print_r($profile);
                  foreach ($profile as $k => $v) {
                    if($v->type!='lines') {
                      $q = "SELECT * FROM equipmenttypes WHERE eqtype_id = {$v->id}";
                      $r = mysqli_query($conn,$q);

                      if(mysqli_num_rows($r)>0) {
                        while($eqt = mysqli_fetch_assoc($r)) {
                          echo '<tr><td><strong>' . $eqt['eqtype_name'] . '</strong></td>';

                          echo '<td>';
                          if(@$v->allow!='') {
                            $allow = explode(",", $v->allow->val);
                            $eqstr = '';
                            foreach ($allow as $key => $value) {
                              if($value!='') {
                                $q = "SELECT * FROM equipment WHERE eq_id = $value";
                                $rr = mysqli_query($conn,$q);
                                if(mysqli_num_rows($rr)>0) {
                                  while($eq = mysqli_fetch_assoc($rr)) {
                                    $eqstr .= $eq['eq_name'] . ', ';
                                  }
                                }
                              }
                            }
                            $eqstr = substr($eqstr, 0, strlen($eqstr)-2);
                            echo $eqstr;
                          }
                          echo '</td>';

                          echo '<td>';
                          if(@$v->deny!='') {
                            $deny = explode(",", $v->deny->val);
                            $eqstr = '';
                            foreach ($deny as $key => $value) {
                              if($value!='') {
                                $q = "SELECT * FROM equipment WHERE eq_id = $value";
                                $rr = mysqli_query($conn,$q);
                                if(mysqli_num_rows($rr)>0) {
                                  while($eq = mysqli_fetch_assoc($rr)) {
                                    $eqstr .= $eq['eq_name'] . ', ';
                                  }
                                }
                              }
                            }
                            $eqstr = substr($eqstr, 0, strlen($eqstr)-2);
                            echo $eqstr;
                          }
                          echo '</td>';

                        }
                      }

                    } else {
                      echo '<tr><td><strong>Lines</strong></td>';

                      echo '<td>';
                      if(@$v->allow!='') {
                        $allow = explode(",", $v->allow->val);
                        $linestr = '';
                        foreach ($allow as $key => $value) {
                          if($value!='') {
                            $q = "SELECT * FROM extrusionlines WHERE line_id = $value";
                            $rr = mysqli_query($conn,$q);
                            if(mysqli_num_rows($rr)>0) {
                              while($line = mysqli_fetch_assoc($rr)) {
                                $linestr .= $line['line_name'] . ', ';
                              }
                            }
                            
                          }

                        }
                        $linestr = substr($linestr, 0, strlen($linestr)-2);
                        echo $linestr;
                      }
                      echo '</td>';

                      echo '<td>';
                      if(@$v->deny!='') {
                        $deny = explode(",", $v->deny->val);
                        $linestr = '';
                        foreach ($deny as $key => $value) {
                          if($value!='') {
                            $q = "SELECT * FROM extrusionlines WHERE line_id = $value";
                            $rr = mysqli_query($conn,$q);
                            if(mysqli_num_rows($rr)>0) {
                              $linestr = '';
                              while($line = mysqli_fetch_assoc($rr)) {
                                $linestr .= $line['line_name'] . ', ';
                              }
                            }
                          }
                        }
                        $linestr = substr($linestr, 0, strlen($linestr)-2);
                        echo $linestr;
                      }
                      echo '</td>';
                    }
                  }
                }

              ?>

              <tr><td colspan="3"><input type="button" class="btn-primary btn-sm addprofile btn" data-toggle="modal" data-target="#editprofile" value="Edit Profile"></td></tr>
            </tbody>
          </table>
      </div>


<?php
  $q = "SELECT * FROM equipmenttypes ORDER BY eqtype_name";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    $eqtypes = array();
    while($rr = mysqli_fetch_assoc($r)) {
      $eqtypes[] = $rr;
    }
  }

?>


      <div id="editprofile" class="modal " role="dialog">
        <div class="modal-dialog" style="width:80%;max-width: 1200px;">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Die Profile</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
              
                <?php
                  if ($die['die_profile'])
                  $profile = json_decode($die['die_profile']);
                else
                  $profile = [];

                  $eqtypestr = '';
                  $lines_check = 0;
                  $line_html = $lines_input = '';
                  $eq_html = $eq_input = '';

                  if(@sizeof($profile)>0) {
                    foreach ($profile as $k => $v) {
                      if($v->type=="lines") {
                        $lines_input .= '<input type="hidden" name="dp_lines" data-id="" value="" data-allow="' . @$v->allow->val . '" data-deny="' . @$v->deny->val . '" class="allocationlist">';
                        $lines_check = 1;
                        $linestr = '';
                        $line_html .= '<tr class="droppablewrap" name="dp_lines" data-type="lines" data-name="lines" data-allow="' . @$v->allow->val . '" data-deny="' . @$v->deny->val . '"><td class="item"><strong>Lines</strong></td>';
  //print_r($v);
                        $line_html .= '<td data-type="allow"><ul class="droppable allow" data-name="lines">';
                        if(@$v->allow != '') {
                          $linestr .= $v->allow->val;

                          $val = substr($v->allow->val, 0, strlen($v->allow->val)-1);

                          $allow = explode(",", $val);
                          foreach ($allow as $key => $value) {
                            $q = "SELECT * FROM extrusionlines WHERE line_id = $value";
                            $r = mysqli_query($conn,$q);
                            if(mysqli_num_rows($r)>0) {
                              while($row = mysqli_fetch_assoc($r)) {
                                $line_html .= '<li id="draggable" class="draggable lines" data-id="' . $row['line_id'] . '" data-parent="lines">' . $row['line_name'] . '</li>';
                              }
                              
                            }
                          }

                        }
                        $line_html .= '</ul></td>';

                        $line_html .= '<td data-type="deny"><ul class="droppable deny" data-name="lines">';
                        if(@$v->deny != '') {
                          $linestr .= $v->deny->val;
                          $val = substr($v->deny->val, 0, strlen($v->deny->val)-1);

                          $deny = explode(",", $val);
                          foreach ($deny as $key => $value) {
                            $q = "SELECT * FROM extrusionlines WHERE line_id = $value";
                            $r = mysqli_query($conn,$q);
                            if(mysqli_num_rows($r)>0) {
                              while($row = mysqli_fetch_assoc($r)) {
                                $line_html .= '<li id="draggable" class="draggable lines" data-id="' . $row['line_id'] . '" data-parent="lines">' . $row['line_name'] . '</li>';
                              }
                            }
                          }
                        }
                        $line_html .= '</ul></td>';


                        $line_html .= '<td data-type="unallocated"><ul class="droppable unassigned" data-name="lines">';
                        $val = substr($linestr, 0, strlen($linestr)-1);
                        $q = "SELECT * FROM extrusionlines WHERE line_id NOT IN ($val)";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          while($row = mysqli_fetch_assoc($r)) {
                            $line_html .= '<li id="draggable" class="draggable lines" data-id="' . $row['line_id'] . '" data-parent="lines">' . $row['line_name'] . '</li>';
                          }
                        }
                        $line_html .= '</ul></td>';

                        $line_html .= '</tr>';
                      } else {
                        /* eq types in profile */
                        $eq_input .= '<input type="hidden" name="eq_'.$v->id . '" data-id="'.$v->id.'" value="" data-allow="' . @$v->allow->val . '" data-deny="' . @$v->deny->val . '" class="allocationlist">';

                        $eqtypestr .= $v->id.',';
                        $eqstr = '';

                        foreach ($eqtypes as $kk => $vv) {
                          if($v->id==$vv['eqtype_id']) {
                            $n = $vv['eqtype_name'];
                            break;
                          }
                        }
                        $eq_html .= '<tr class="droppablewrap" data-type="eq" data-name="' . $v->id . '" data-id="' . $v->id . '" data-allow="' . @$v->allow->val . '" data-deny="' . @$v->deny->val . '" ><td class="item"><span class="typedup">+</span><strong>' . $n . '</strong></td>';

                        $eq_html .= '<td data-type="allow" data-name="' . $v->id . '"><ul class="droppable allow" data-name="' . $v->id . '">';
                        if(@$v->allow != '') {
                          $eqstr .= $v->allow->val;

                          $val = substr($v->allow->val, 0, strlen($v->allow->val)-1);

                          $allow = explode(",", $val);

                          foreach ($allow as $key => $value) {
                            $q = "SELECT * FROM equipment WHERE eq_id = $value";
                            $r = mysqli_query($conn,$q);
                            if(mysqli_num_rows($r)>0) {
                              while($row = mysqli_fetch_assoc($r)) {
                                $eq_html .= '<li id="draggable" class="draggable" data-id="' . $row['eq_id'] . '" data-parent="' . $v->id . '">' . $row['eq_name'] . '</li>';
                              }
                            }
                          }

                        }
                        $eq_html .= '</ul></td>';

                        $eq_html .= '<td data-type="deny" data-name="' . $v->id . '"><ul class="droppable deny" data-name="' . $v->id . '">';
                        if(@$v->deny != '') {
                          $eqstr .= $v->deny->val;

                          $val = substr($v->deny->val, 0, strlen($v->deny->val)-1);

                          $deny = explode(",", $val);
                          foreach ($deny as $key => $value) {
                            $q = "SELECT * FROM equipment WHERE eq_id = $value";
                            $r = mysqli_query($conn,$q);
                            if(mysqli_num_rows($r)>0) {
                              while($row = mysqli_fetch_assoc($r)) {
                                $eq_html .= '<li id="draggable" class="draggable" data-id="' . $row['eq_id'] . '" data-parent="' . $v->id . '">' . $row['eq_name'] . '</li>';
                              }
                            }
                          }

                        }
                        $eq_html .= '</ul></td>';


                        $eq_html .= '<td data-type="unallocated" data-name="' . $v->id . '"><ul class="droppable unassigned" data-name="' . $v->id . '">';

                          $val = substr($eqstr, 0, strlen($eqstr)-1);
                          $q = "SELECT * FROM equipment WHERE eq_eqtype_id = {$v->id} AND eq_id NOT IN ($val)";
                          $r = mysqli_query($conn,$q);
                          if(mysqli_num_rows($r)>0) {
                            while($row = mysqli_fetch_assoc($r)) {
                              $eq_html .= '<li id="draggable" class="draggable" data-id="' . $row['eq_id'] . '" data-parent="' . $v->id . '">' . $row['eq_name'] . '</li>';
                            }
                          }

                        $eq_html .= '</ul></td>';

                        $eq_html .= '</tr>';
                      } // else
                    }
                  }

                  /* display lines if not already in profile */
                  if($lines_check<1) {
                    $lines_input .= '<input type="hidden" name="dp_lines" data-id="" value="" data-allow="" data-deny="" class="allocationlist">';
                    $line_html .= '<tr class="droppablewrap" name="dp_lines" data-type="lines" data-name="lines"><td class="item"><strong>Lines</strong></td>';
                    $line_html .= '<td data-type="allow"><ul class="droppable allow" data-name="lines"></ul></td>';
                    $line_html .= '<td data-type="deny"><ul class="droppable deny" data-name="lines"></ul></td>';
                    $line_html .= '<td data-type="unallocated"><ul class="droppable unassigned" data-name="lines">';
                    $q = "SELECT * FROM extrusionlines ORDER BY line_name";
                    $r = mysqli_query($conn, $q);
                    if(mysqli_num_rows($r)>0) {
                      while($row = mysqli_fetch_assoc($r)) {
                        $line_html .= '<li id="draggable" class="draggable lines" data-id="' . $row['line_id'] . '" data-parent="lines">' . $row['line_name'] . '</li>';
                      }
                    }
                    $line_html .= '</ul></td></tr>';
                  }


                  /* additional eq types */
                  $val = substr($eqtypestr, 0, strlen($eqtypestr)-1);
                  if($val=='') {
                    $val = 0;
                  }
                  $q = "SELECT * FROM equipmenttypes WHERE eqtype_id NOT IN ($val)";
                  $r = mysqli_query($conn,$q);

                  $eq_unalloc = '';
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      $q = "SELECT * FROM equipment WHERE eq_eqtype_id = {$row['eqtype_id']}";
                      $rr = mysqli_query($conn,$q);
                      $eq_unalloc = '';
                      if(mysqli_num_rows($rr)>0) {
                        while($eq = mysqli_fetch_assoc($rr)) {
                          $eq_unalloc .= '<li id="draggable" class="draggable" data-id="' . $eq['eq_id'] . '" data-parent="' . $eq['eq_eqtype_id'] . '">' . $eq['eq_name'] . '</li>';
                        }
                      }
                      $eq_input .= '<input type="hidden" name="eq_'.$row['eqtype_id'] . '" data-id="'.$row['eqtype_id'].'" value="" data-allow="" data-deny="" class="allocationlist">';

                      $eq_html .= '<tr class="droppablewrap" data-type="eq" data-name="' . $row['eqtype_id'] . '" data-allow="" data-deny="" data-id="' . $row['eqtype_id'] . '"><td class="item"><span class="typedup">+</span><strong>' . $row['eqtype_name'] . '</strong></td>
                        <td data-type="allow" data-name="' . $row['eqtype_id'] . '"><ul class="droppable allow" data-name="' . $row['eqtype_id'] . '">' . '' . '</ul></td>
                        <td data-type="deny" data-name="' . $row['eqtype_id'] . '"><ul class="droppable deny" data-name="' . $row['eqtype_id'] . '">' . '' . '</ul></td>
                        <td data-type="unallocated" data-name="' . $row['eqtype_id'] . '"><ul class="droppable unassigned" data-name="' . $row['eqtype_id'] . '">' . $eq_unalloc . '</ul></td></tr>';
                    }
                  }

                  //echo $lines_input;
                  //echo $eq_input;
                ?>


              <div class="modal-body">
              <table class="table tableborder table-condensed table-striped dieprofiletable gridlines">

                <tr><td width="10%"></td><td width="33%"><strong>OK To Use</strong></td><td width="33%"><strong>Don't Use</strong></td><td width="33%"><strong>Unassigned</strong></td></tr>
                <?php
                  echo $line_html;
                  echo $eq_html;
                ?>
              </table>
              </div>
              <div class="modal-footer">
                <input type="button" class="btn btn-primary saveprofile" value="Save" data-id="<?=$id;?>">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </form>                            
          </div>
        </div>
      </div>


      <div class="col-md-5">
        <div class="boxheader">Quality Control</div>
        <?php
          $tabs = array("A","B","D","E","F","G","H","I","J","K","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
          $critical = array("0","1","2","3","4");
          $control = array("G/Y/R","0-5","P/F","G/Y/R Precontrol Data","G/Y/R NP");
          $source = array("Cust","IP");

          $dim = array();
          $q = "SELECT * FROM qc_dimensions WHERE qc_dim_die_id = $id ORDER BY if(qc_dim_tab = '' or qc_dim_tab is null,1,0),qc_dim_tab";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            echo '<table class="table table-striped table-bordered table-condensed">
              <tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th><th>Source</th><th>Critical</th><th>Sample Size</th><th>Sample Freq</th><th>Meter</th><th>Fixture</th><th>Technique</th><th>Control</th></tr>';
            while($rrow = mysqli_fetch_assoc($r)) {
              $dim[] = $rrow;
            }
            foreach ($dim as $k => $v) {
              echo '<tr>
                <td>'.$v['qc_dim_tab'].'</td>
                <td>'.$v['qc_dim_characteristic'].'</td>
                <td>'.$v['qc_dim_nom'].'</td>
                <td>&plusmn;'.$v['qc_dim_tol'].'</td>
                <td>'.$v['qc_dim_specfrom'].'</td>
                <td>'.$v['qc_dim_critical'].'</td>
                <td>'.$v['qc_dim_samplesize'].'</td>
                <td>'.$v['qc_dim_samplefreq'].'</td>
                <td>'.$v['qc_dim_meter'].'</td>
                <td>'.$v['qc_dim_fixture'].'</td>
                <td>'.$v['qc_dim_technique'].'</td>
                <td>'.$v['qc_dim_control'].'</td>
              </tr>';
            }
            echo '</table>';
            echo '<a href="#" class="btn btn-primary btn-sm my-3" data-toggle="modal" data-target="#dimensionsModal">Edit Dimensions</a>';
          } else {
            echo '<a href="#" class="btn btn-primary btn-sm my-3" data-toggle="modal" data-target="#dimensionsModal">Add Dimensions</a>';
          }
        ?>

      </div>


      <div class="modal fade" id="dimensionsModal" tabindex="-1" role="dialog" aria-labelledby="dimensionsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
          <div class="modal-content">
            <form method="post" action="">
              <input type="hidden" name="qc_dim" value="1">
              <div class="modal-header">
                <h5 class="modal-title" id="dimensionsModalLabel">Dimensions</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <table class="table table-striped table-bordered table-condensed">
                  <tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th><th>Source</th><th>Critical</th><th>Sample Size</th><th>Sample Freq</th><th>Meter</th><th>Fixture</th><th>Technique</th><th>Control</th><th></th></tr>
                <?php
                  if(sizeof($dim)>0) {
                    foreach ($dim as $k => $v) {
                      echo '<tr class="dim-row" data-id="'.$v['qc_dim_id'].'" data-table="qc_dimensions">
                        <input type="hidden" name="qc_dim_id[]" value="'.$v['qc_dim_id'].'">
                        <td><input type="text" name="qc_dim_tab[]" class="form-control w-100" value="'.$v['qc_dim_tab'].'" autocomplete="off"></td>
                        <td><input type="text" name="qc_dim_characteristic[]" class="form-control w-100" value="'.$v['qc_dim_characteristic'].'" autocomplete="off"></td>
                        <td><input type="number" name="qc_dim_nom[]" class="form-control w-100" value="'.$v['qc_dim_nom'].'" step="0.001" autocomplete="off"></td>
                        <td><input type="number" name="qc_dim_tol[]" class="form-control w-100" value="'.$v['qc_dim_tol'].'" step="0.001" autocomplete="off"></td>
                        <td><select class="form-control" name="qc_dim_specfrom[]"><option value=""></option>';
                        foreach ($source as $kk => $vv) {
                          $sel = $v['qc_dim_specfrom']==$vv?'selected':'';
                          echo '<option value="'.$vv.'" '.$sel.'>'.$vv.'</option>';
                        }
                      echo '</select></td>
                        <td><select class="form-control" name="qc_dim_critical[]"><option value=""></option>';
                        foreach ($critical as $kk => $vv) {
                          $sel = $v['qc_dim_critical']==$vv?'selected':'';
                          echo '<option value="'.$vv.'" '.$sel.'>'.$vv.'</option>';
                        }
                      echo '</select></td>
                        <td><input type="text" name="qc_dim_samplesize[]" class="form-control w-100" value="'.$v['qc_dim_samplesize'].'" autocomplete="off"></td>
                        <td><input type="text" name="qc_dim_samplefreq[]" class="form-control w-100" value="'.$v['qc_dim_samplefreq'].'" autocomplete="off"></td>
                        <td><input type="text" name="qc_dim_meter[]" class="form-control w-100" value="'.$v['qc_dim_meter'].'" autocomplete="off"></td>
                        <td><input type="text" name="qc_dim_fixture[]" class="form-control w-100" value="'.$v['qc_dim_fixture'].'" autocomplete="off"></td>
                        <td><input type="text" name="qc_dim_technique[]" class="form-control w-100" value="'.$v['qc_dim_technique'].'" autocomplete="off"></td>
                        <td><select class="form-control" name="qc_dim_control[]"><option value=""></option>';
                        foreach ($control as $kk => $vv) {
                          $sel = $v['qc_dim_control']==$vv?'selected':'';
                          echo '<option value="'.$vv.'" '.$sel.'>'.$vv.'</option>';
                        }
                      echo '</select></td>
                        <td><a href="#" class="delete text-danger"><i class="fal fa-times"></i></a></td>
                      </tr>';
                    }
                  } else {
                    echo '<tr class="dim-row">
                      <input type="hidden" name="qc_dim_id[]" value="">
                      <td><input type="text" name="qc_dim_tab[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="text" name="qc_dim_characteristic[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="number" name="qc_dim_nom[]" class="form-control w-100" value="" step="0.001" autocomplete="off"></td>
                      <td><input type="number" name="qc_dim_tol[]" class="form-control w-100" value="" step="0.001" autocomplete="off"></td>
                      <td><select class="form-control" name="qc_dim_specfrom[]"><option value=""></option>';
                      foreach ($source as $kk => $vv) {
                        echo '<option value="'.$vv.'">'.$vv.'</option>';
                      }
                    echo '</select></td>
                      <td><select class="form-control" name="qc_dim_critical[]"><option value=""></option>';
                      foreach ($critical as $kk => $vv) {
                        echo '<option value="'.$vv.'">'.$vv.'</option>';
                      }
                    echo '</select></td>
                      <td><input type="text" name="qc_dim_samplesize[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="text" name="qc_dim_samplefreq[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="text" name="qc_dim_meter[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="text" name="qc_dim_fixture[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><input type="text" name="qc_dim_technique[]" class="form-control w-100" value="" autocomplete="off"></td>
                      <td><select class="form-control" name="qc_dim_control[]"><option value=""></option>';
                      foreach ($control as $kk => $vv) {
                        echo '<option value="'.$vv.'">'.$vv.'</option>';
                      }
                    echo '</select></td>
                    </tr>';
                  }
                ?>
                <tr><td colspan="10"><button class="btn btn-sm btn-primary add-dim-row">Add</button></td></tr>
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





    <div class="row">
      <div class="col-md-12">
        <div class="boxheader">Parts
        </div>

<?php
  $q = "SELECT * 
    FROM parts 
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN users ON user_id = part_createdby
    LEFT OUTER JOIN dies ON die_id = quote_die_id
    WHERE part_deletedate IS NULL 
    AND quote_die_id = {$GLOBALS['id']}
    ORDER BY part_createdate DESC";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
?>
    <table class="table table-striped table-hover tableborder table-condensed">
      <thead>
        <tr><th>Part No</th><th>Die No</th><th>Customer</th><th>Cust Part No</th><th>Cust Drawing No</th><th>Description</th><th>Length</th><th>Created By</th><th>Created</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'part/view/' . $row['part_id'] . '\'" data-id="' .$row['part_id'].'" data-name="part" data-table="parts">
                <td>' . $row['part_number'] . '</td><td>' . $row['die_number'] . '</td><td>' . $row['client_customername'] . '</td><td>' . $row['part_custpartno'] . '</td><td>' . $row['part_custdrawingno'] . '</td>
                <td>' . $row['quote_description'] . '</td><td>' . floatval($row['part_length']) . ' in.</td>
                <td>' . $row['user_first'] . '</td><td>' . date("n/j/Y g:ia", strtotime($row['part_createdate'])) . '</td><td>' . icon_img('d') . '</td></tr>';
            }
          } else {
            echo '<tr><td>No part yet</td></tr>';
          }
        ?>
      </tbody>
    </table>

<?php
  } else {
    echo 'No parts attached to this die.';
  }
?>
      </div>


      <div class="col-md-12">
        <div class="boxheader">Quotes
          <div class="headericons"><a href="<?=$GLOBALS['base_url'];?>quotes/add/?die=<?=$GLOBALS['id'];?>">Add</a></div>
        </div>

<?php
  $q = "SELECT *, (SELECT quote_revno FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS revno, 
    (SELECT quote_description FROM quotes q2 WHERE q2.quote_parent_id = q.quote_id ORDER BY q2.quote_revno DESC LIMIT 1) AS newdesc, 
  (SELECT quote_id FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS id
    FROM quotes q
    JOIN clients ON client_id = quote_client_id 
    JOIN users ON user_id = quote_createdby 
    JOIN dies ON die_id = quote_die_id
    WHERE quote_revno = 0 
    AND die_id = {$GLOBALS['id']}
    ORDER BY quote_created DESC";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    echo '<table class="table table-striped table-hover tableborder table-condensed">
      <tr><th>Quote No</th><th>Client</th><th>Description</th><th>Revision</th><th>Date</th><th>User</th><th>Actions</th></tr>';
    while($row = mysqli_fetch_assoc($r)) {
      $qtid = $row['quote_id'];
      if($row['id']!='') {
        $qtid = $row['id'];
      }
      $rev = '';
      if($row['revno']!='') {
        $rev = 'R'.$row['revno'];
      }

      echo '<tr class="pointer" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$qtid.'\'" data-id="' . $row['quote_id'] . '">
        <td>' . $row['quote_id'] . '</td>
        <td>' . $row['client_customername'] . '</td><td>' . $row['newdesc'] . '</td><td>' . $rev . '</td><td>' . 
        date('n/j/Y g:ia',strtotime($row['quote_created'])) . '</td><td>' . $row['user_first'] . '</td>
        <td class="actionstd">
          <button type="button" class="btn btn-default btn-sm actionbtn" aria-label="Edit Quote" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/edit/'.$qtid.'\'">
            <img src="' . $GLOBALS['base_url'] . 'images/edit.png" title="Edit Quote">
          </button>
          <a class="quotepreview" data-fancybox-type="iframe" href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'/?preview=true">
            <button type="button" class="btn btn-default btn-sm">
              <img src="' . $GLOBALS['base_url'] . 'images/preview.png" title="Quote Form">
            </button>
          </a>

          <a href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'"><button type="button" class="btn btn-default btn-sm createpdf" data-href="">
            <img src="' . $GLOBALS['base_url'] . 'images/pdf.png" title="Create PDF">
          </button></a>
        </td></tr>';

    }
    echo '</table>';
  } else {
    echo 'No quotes attached to this die.';
  }
?>
      </div>
    </div>
<!--
    <div class="row">
      <div class="col-12">
        <div class="boxheader">Quality Control
          <div class="headericons"><a href="<?=$GLOBALS['base_url'];?>quotes/add/?die=<?=$GLOBALS['id'];?>">Add</a></div>
        </div>
      </div>
    </div>
-->

    <div class="row">
      <div class="col-12">
        <div class="boxheader">Procedures
          <div class="headericons"><a href="#" data-toggle="modal" data-target="#addEditProcedure">Add</a></div>
        </div>
        <table class="table table-bordered table-striped procedures">
          <tr><th>Name</th><th>URL</th><th>Description</th><th>Sort</th><th>Actions</th></tr>
        <?php
          $q = "SELECT * FROM procedures LEFT OUTER JOIN doc_center ON dc_id = proc_dc_id WHERE proc_ref_id = $id AND proc_ref_type='dies' ORDER BY proc_order";
          $r = mysqli_query($conn,$q);
//echo $q;
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $doc = array();
              if($row['proc_dc_id']!='' && $row['proc_dc_id'] > 0) {  // it's a document
                $doc = get_latest_doc($row['dc_id'], $row['dc_cat_id'], $row['dc_section'], $row['dc_doc_number'], $conn);
//print_r($doc);
                $link = $GLOBALS['base_url'].'/uploads/doc_center/';
                $ms_array = array('.xls', '.csv','.doc','.docx');
                foreach ($ms_array as $v) {
                  if(strpos($doc['dc_filename'], $v)>-1) {
                    $link = 'https://view.officeapps.live.com/op/view.aspx?src='.$link;
                    break;
                  }
                }


                $name = $doc['dc_id']!=''&&$doc['dc_id']>0?$doc['dc_filename']:$row['proc_name'];
                $url = $doc['dc_id']!=''&&$doc['dc_id']>0?$link.$doc['dc_filename']:$row['proc_url'];
                $linkname = $doc['dc_id']!=''&&$doc['dc_id']>0?$doc['dc_filename']:$row['proc_url'];
              } else {  // it's a URL not a document
                $name = $row['proc_name'];
                $url = $row['proc_url'];
                $linkname = $row['proc_url'];
              }
              echo '<tr id="proc_'.$row['proc_id'].'" data-id="'.$row['proc_id'].'" data-doc="'.$row['proc_dc_id'].'" data-name="'.$row['proc_name'].'" data-url="'.$row['proc_url'].'" data-description="'.$row['proc_description'].'">
                <td class="text-nowrap">'.$name.'</td>
                <td><a href="'.$url.'" target="_blank">'.$linkname.'</a></td>
                <td>'.$row['proc_description'].'</td>
                <td class="handle"><i class="fal fa-sort px-3"></i></td>
                <td><a href="#" class="edit-proc">Edit</a></td>
              </tr>';
            }
          }


        ?>
        </table>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-12 col-md-6">
        <?php do_documentcenter('die',$GLOBALS['id'],1,$conn);?>
      </div>
    </div>


    <div class="modal fade" id="addEditProcedure" tabindex="-1" role="dialog" aria-labelledby="addEditProcedureLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <form method="POST" action="">
            <input type="hidden" name="proc_id" value="">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Procedures</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="input-group my-3">
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline1" name="proc_type" class="custom-control-input" value="link" checked>
                  <label class="custom-control-label" for="customRadioInline1">Link</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline2" name="proc_type" class="custom-control-input" value="doc">
                  <label class="custom-control-label" for="customRadioInline2">Document</label>
                </div>                
              </div>
              <div class="input-group my-3 proc_link">
                <input type="text" name="proc_name" class="form-control" placeholder="Name" autocomplete="off">
              </div>
              <div class="input-group my-3 proc_link">
                <input type="text" name="proc_url" class="form-control" placeholder="URL" autocomplete="off">
              </div>
              <div class="input-group my-3 bg-light py-2 proc_doc" style="display: none;">
                <div class="row align-items-center">
                  <div class="col">Filter</div>
                  <div class="col">
                    <select name="cat" class="custom-select doc_cat_filter w-auto" multiple>
                      <?php
                        $q = "SELECT * FROM doc_center_categories ORDER BY dc_cat_name";
                        $r = mysqli_query($conn,$q);

                        if(mysqli_num_rows($r)>0) {
                          while($row = mysqli_fetch_assoc($r)) {
                          ?>
                            <option value="<?php echo $row['dc_cat_id'];?>" class="small"><?php echo $row['dc_cat_name'];?></option>
                          <?php
                          }
                        }
                      ?>
                    </select>

                  </div>
                </div>
              </div>
              <div class="input-group my-3 proc_doc" style="display: none;">
                <select class="form-control doc_list" name="dc_id">
                  <option value="">Documents...</option>
                  <?php
                    $q = "SELECT * FROM doc_center WHERE dc_deletedate IS NULL ORDER BY dc_cat_id, dc_section, dc_doc_number";
                    $r = mysqli_query($conn,$q);

                    if(mysqli_num_rows($r)>0) {
                      while($row = mysqli_fetch_assoc($r)) {
                      ?>
                        <option value="<?php echo $row['dc_id'];?>" data-cat="<?php echo $row['dc_cat_id'];?>"><?php echo $row['dc_filename'];?></option>
                      <?php
                      }
                    }
                  ?>
                </select>
              </div>
              <div class="input-group my-3">
                <textarea name="proc_description" class="form-control" placeholder="Description" style="height:300px;"></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>





<?php
  } else {

      $q = "SELECT DISTINCT die_id, die_number, client_customername, die_description, die_createdate
        FROM dies 
        LEFT OUTER JOIN quotes ON quote_die_id = die_id
        LEFT OUTER JOIN clients ON client_id = quote_client_id
        WHERE die_deletedate IS NULL 
        ORDER BY die_createdate DESC";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Dies<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>dies/add/"><img src="<?=$GLOBALS['base_url'];?>images/plus.png"></a></span></div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Die No</th><th>Customer</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?= table_data($r,array('die_number','client_customername','die_description'),$page,'die',array('d')); ?>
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



