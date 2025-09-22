<?php
  $page="qc_appearance";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if(isset($_POST['addreading'])) {
    foreach ($_POST as $k => $v) {
      if(strpos($k, "val")>-1) {
        $id = substr($k, strpos($k,"_")+1);
        $q = "INSERT INTO qc_appearance_observations (qc_a_obs_qc_a_id, qc_a_obs_order_id, qc_a_obs_value, qc_a_obs_stampdate)
          SELECT $id, {$_GET['order_id']}, '$v', NOW()";
        $r = mysqli_query($conn,$q);
      }
    }

//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-appearance/?order_id=".$_GET['order_id']."';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }



  $font = 12;
  $tblfont = 13;

  if(@$_GET['preview']) {
    $font = 16;
    $tblfont = 14;
  }

  if (!($_GET['order_id'] ?? false)) {
    die('Order ID not set.');
  }

  
  $q = "SELECT DISTINCT client_customername, die_id, die_number, part_id, part_number, line_name, sched_starttime, sched_endtime
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    JOIN dies ON die_id = quote_die_id
    WHERE order_id = {$_GET['order_id']}";
  $r = mysqli_query($conn,$q);
  $order = [];
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }

  $def = [];

  if (!empty($order)) {

  $q = "SELECT DISTINCT * FROM qc_appearance WHERE (ip_pn = '{$order[0]['part_number']}' AND ip_pn <> '') OR qc_a_part_id = {$order[0]['part_id']} ORDER BY TAB";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $def[] = $row;
    }
  } else {
    $q = "SELECT DISTINCT * FROM qc_appearance WHERE tool_no = '{$order[0]['die_number']}' ORDER BY TAB";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $def[] = $row;
      }
    }
  }
}


  $obs = array();
  if (!empty($order)) {
    $q = "SELECT DISTINCT qc_appearance_observations.* FROM qc_appearance_observations JOIN qc_appearance ON qc_a_id = qc_a_obs_qc_a_id WHERE (qc_a_part_id = '{$order[0]['part_id']}' OR qc_a_part_id = {$order[0]['part_id']} OR tool_no = '{$order[0]['die_number']}') AND qc_a_obs_order_id = {$_GET['order_id']} AND qc_a_obs_deletedate IS NULL";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $obs[] = $row;
      }
    }
  }

?>


<div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Appearance Control Chart</h3>
    </div>
  </div>
  <?php
    if (!empty($order)) {
  ?>
  <div class="row text-center">
    <div class="col"><strong>Job Start:</strong> <?= date('n/j/Y g:ia', strtotime($order[0]['sched_starttime']));?></div>
    <div class="col"><strong>Job End:</strong> <?= date('n/j/Y g:ia', strtotime($order[0]['sched_endtime']));?></div>
    <div class="col"><strong>Line/Location:</strong> <?= $order[0]['line_name'];?></div>
  </div>
  <div class="row text-center">
    <div class="col"><strong>Customer:</strong> <?= $order[0]['client_customername'];?></div>
    <div class="col"><strong>Tool No:</strong> <?= $order[0]['die_number'];?></div>
    <div class="col"><strong>IP Part No:</strong> <?= $order[0]['part_number'];?></div>
  </div>
  <?php
    }
  ?>
  <div class="row text-center">
    <div class="col-12">
      <hr>

      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#qc_record">
        Add Reading
      </button>

    </div>
  </div>



  <div class="row mt-4">
    <div class="col-12">

        <?php
          foreach ($def as $k => $v) {
            $type = '';
            if(strpos($v['TAB'], 'C')>-1) {
              $type = 'Color/Clarity';
            } elseif(strpos($v['TAB'], 'M')>-1) {
              $type = 'Mechanical Condition';
            } elseif(strpos($v['TAB'], 'V')>-1) {
              $type = 'Visual Condition';
            } elseif(strpos($v['TAB'], 'F')>-1) {
              $type = 'Fastening';
            }

        ?>
            <div class="row border">
              <div class="col text-nowrap border">
                <div class="row">
                  <div class="col">
                    <strong><u><?= $type;?></u></strong>
                    <br><span class="font-weight-medium"><?= $v['TAB'];?>:</span> <span class="text-danger"><?= $v['APP_CHAR'];?></span>
                    <br><span class="font-weight-medium">Method:</span> <?= $v['CH_METHOD'];?>
                    <br><span class="font-weight-medium">Gauge:</span> <?= $v['CHAR_GAGE'];?>
                  </div>
                  <div class="col text-center">
                    <?php if($v['Image']!='') {
                      echo '<a href="../../uploads/quality_control/'.$v['Image'].'" target="_blank"><img src="../../uploads/quality_control/'.$v['Image'].'" style="max-width:150px"></a>';
                    }                    
                    ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col border"><span class="font-weight-medium">Sample Size:</span> <?= $v['CHAR_SS'];?></div>
                  <div class="col border"><span class="font-weight-medium">Surface:</span> <?= $v['CHAR_SURF'];?></div>
                  <!-- 
                  <div class="col border"><span class="font-weight-medium">Record:</span> <?= $v['CHAR_REC'];?></div>
                  <div class="col border"><span class="font-weight-medium">Skip:</span> <?= $v['SKIP'];?></div>
                   -->
                </div>
                <div class="row">
                  <div class="col">
                    <span class="font-weight-medium">Description</span>: <?= $v['Description'];?>
                  </div>
                </div>
                <div class="row">
                  <div class="col border"><span class="font-weight-medium">Y Min:</span> <?= $v['YMIN'];?></div>
                  <div class="col border"><span class="font-weight-medium">G Min:</span> <?= $v['GMIN'];?></div>
                  <div class="col border"><span class="font-weight-medium">Nom:</span> <?= $v['NOM'];?></div>
                  <div class="col border"><span class="font-weight-medium">G Max:</span> <?= $v['GMAX'];?></div>
                  <div class="col border"><span class="font-weight-medium">Y Max:</span> <?= $v['YMAX'];?></div>
                </div>
              </div>

              <div class="col">
                <div class="row">
                  <?php
                    foreach ($obs as $kk => $vv) {
                      if($vv['qc_a_obs_qc_a_id'] == $v['qc_a_id']) {
                        $class='';
                        if($v['CHAR_REC']=='[P/F]') {
                          if($vv['qc_a_obs_value']=='P') {
                            $class="success";
                          } else {
                            $class="danger";
                          }
                        } elseif($v['CHAR_REC']=='[0-5]' || $v['CHAR_REC']=='[#]') {
                          if($vv['qc_a_obs_value'] <= $v['GMAX'] && $vv['qc_a_obs_value'] >= $v['GMIN']) {
                            $class='success';
                          } elseif($vv['qc_a_obs_value'] <= $v['YMAX'] && $vv['qc_a_obs_value'] >= $v['YMIN']) {
                            $class='warning';
                          } else {
                            $class='danger';
                          }
                        } elseif($v['CHAR_REC']=='Match') {
                          $class='success';
                          if($vv['qc_a_obs_value'] != $v['NOM']) {
                            $class='danger';
                          }
                        }
                        echo '<div class="col flex-grow-0 text-nowrap border text-center"><span class=" text-'.$class.'">'.$vv['qc_a_obs_value'].'</span><br><small>'.date("n/j/y",strtotime($vv['qc_a_obs_stampdate'])).'<br>'.date("g:ia",strtotime($vv['qc_a_obs_stampdate'])).'</small></div>';
                      }
                    }
                  ?>    
                </div>
              </div>
            </div>
        <?php
          }
        ?>

    </div>
  </div>

  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>


<div class="modal" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="addreading" value="1">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-12">
              <table class="table">
                <?php
                  foreach ($def as $k => $v) {
                    $type = '';
                    /*
                    if(strpos($v['TAB'], 'C')>-1) {
                      $type = 'Color/Clarity';
                    } elseif(strpos($v['TAB'], 'M')>-1) {
                      $type = 'Mechanical Condition';
                    } elseif(strpos($v['TAB'], 'V')>-1) {
                      $type = 'Visual Condition';
                    } elseif(strpos($v['TAB'], 'F')>-1) {
                      $type = 'Fastening';
                    }
                    */
                ?>
                    <tr>
                      <td>
                        <strong><?= $v['Category'];?></strong>
                        <br><span class="font-weight-medium"><?= $v['TAB'];?>:</span> <span class="text-danger"><?= $v['APP_CHAR'];?></span>
                        <br><span class="font-weight-medium"><?= $v['CH_METHOD'];?> / <?= $v['CHAR_GAGE'];?></span>
                      </td>
                      <td>
                        <?php
                          if($v['CHAR_REC']=='[P/F]') {
                        ?>
                            <select class="form-control" name="val_<?= $v['qc_a_id'];?>" required>
                              <option value="">Please Choose</option>
                              <option value="P">Pass</option>
                              <option value="F">Fail</option>
                            </select>
                        <?php
                          } elseif($v['CHAR_REC']=='[0-5]') {
                        ?>
                            <input type="number" class="form-control" name="val_<?= $v['qc_a_id'];?>" placeholder="0-5" min="0" max="5">
                        <?php
                          } elseif($v['CHAR_REC']=='[0-5]') {
                        ?>
                            <input type="number" class="form-control" name="val_<?= $v['qc_a_id'];?>" placeholder="#">
                        <?php
                          } else {
                        ?>
                            <input type="text" class="form-control" name="val_<?= $v['qc_a_id'];?>" placeholder="Value">
                        <?php
                          }
                        ?>
                      </td>
                    </tr>
                    <?php
                      if($v['Description']!='') {
                    ?>
                        <tr><td colspan="2">Description: <?= $v['Description'];?></td></tr>
                    <?php  
                      }
                    ?>
                    <?php
                      if($v['Description']!='') {
                    ?>
                        <tr><td colspan="2"><img src="../../uploads/quality_control/<?= $v['Image'];?>" style="max-width:100%"></td></tr>
                    <?php  
                      }
                    ?>

                <?php
                  }
                ?>
              </table>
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


<?php
  include_once('./includes/footer.php');
?>


