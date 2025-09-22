<?php
  $page="qc_fit_function";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if(isset($_POST['addreading'])) {
    foreach ($_POST as $k => $v) {
      if(strpos($k, "val")>-1) {
        $qcid = substr($k, strpos($k,"_")+1);
        $q = "INSERT INTO qc_fitfunction_observations (qc_ff_obs_qc_ff_id, qc_ff_obs_order_id, qc_ff_obs_value, qc_ff_obs_stampdate)
          SELECT $qcid, {$_GET['order_id']}, '$v', NOW()";
        $r = mysqli_query($conn,$q);
      }
    }


    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-fit-function/?order_id=".$_GET['order_id']."';</script>";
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

  $order = [];
  if (isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
  $q = "SELECT DISTINCT client_customername, die_number, part_number, line_name, sched_starttime, sched_endtime, die_id, part_id
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    JOIN dies ON die_id = quote_die_id
    WHERE order_id = $order_id";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }
}



  $def = [];
  if (!empty($order)) {
  $q = "SELECT * FROM qc_fitfunction WHERE qc_ff_part_id = '".$order[0]['part_id']."' AND ff_deletedate IS NULL";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($qcff = mysqli_fetch_assoc($r)) {
      $def[] = $qcff;
    }
  }
}

  if(!empty($order) && @sizeof($def)==0) {
    $q = "SELECT * FROM qc_fitfunction WHERE TOOL_NO = '".$order[0]['die_number']."' AND IP_PN = '' AND ff_deletedate IS NULL";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($qcff = mysqli_fetch_assoc($r)) {
        $def[] = $qcff;
      }
    }
    
  }

  $qc_ff_img = array();
  if (!empty($order)) {
    $q = "SELECT * FROM qc_fitfunction_images WHERE qc_ff_img_part_id = '".$order[0]['part_id']."'";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($qcff = mysqli_fetch_assoc($r)) {
        $qc_ff_img[] = $qcff;
      }
    }

    $q = "SELECT * FROM qc_fitfunction_images WHERE TOOL_NO = '".$order[0]['die_number']."' AND IP_PN = ''";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($qcff = mysqli_fetch_assoc($r)) {
        $qc_ff_img[] = $qcff;
      }
    }

  }


  $obs = array();
  $q = "SELECT DISTINCT qc_fitfunction_observations.* FROM qc_fitfunction_observations JOIN qc_fitfunction ON qc_ff_id = qc_ff_obs_qc_ff_id WHERE qc_ff_obs_order_id = '{$_GET['order_id']}' AND qc_ff_obs_deletedate IS NULL";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $obs[] = $row;
    }
  }

//print_r($obs);

?>


<div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Fit & Function Control Chart</h3>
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
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-12">

      <?php
        if(@sizeof(@$def)>0) {

          foreach (@$def as $k => $v) {
        ?>
            <div class="col-12 bb-light row align-items-start">

              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  Characteristic:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_CHAR'];?>
                </div>
              </div>
              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  Gage:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_GAGE'];?>
                </div>
              </div>
              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  Condition:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_COND'];?>
                </div>
              </div>
              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  Ready Sample Size:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_SS'];?>
                </div>
              </div>
              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  Specification/Limits:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_SPEC'];?>
                </div>
              </div>
              <div class="row col flex-grow-1 small px-2 my-3">
                <div class="col-12 font-weight-medium">
                  [record]:
                </div>
                <div class="col-12 small">
                  <?php echo @$v['FF_REC'];?>
                </div>
              </div>

            </div>
            <div class="col-12 bb-light row align-items-start">
              <?php
                foreach ($obs as $kk => $vv) {
                  if($vv['qc_ff_obs_qc_ff_id'] == $v['qc_ff_id']) {
                    $bg = 'bg-green';
                    if($vv['qc_ff_obs_value'] == 'Y') {
                      $bg = 'bg-yellow';
                    } elseif($vv['qc_ff_obs_value'] == 'F' || $vv['qc_ff_obs_value'] == 'R') {
                      $bg = 'bg-red';
                    }
              ?>
                    <div class="col flex-grow-0 <?php echo $bg; ?> p-2 small">
                      <?php echo date("g:ia n/j/y",strtotime($vv['qc_ff_obs_stampdate']));?>
                      <?php
                        if(@$_SESSION['user']['user_ut_id']==1) { ?>
                          <?php echo '<a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['qc_ff_obs_id'].'" data-table="qc_fitfunction_observations" data-target="qc_fitfunction_observations" >&times;</a>'; ?>
                        <?php
                          }
                        ?>
                    </div>
              <?php
                  }

                }
              ?>
            </div>


        <?php
          }
        } else {
          if (!empty($order)) {
            echo 'There is no Fit & Function definition for this <a href="'.$GLOBALS['base_url'].'part/view/'.$order[0]['part_id'].'">part</a> or <a href="'.$GLOBALS['base_url'].'dies/view/'.$order[0]['die_id'].'">tool</a>.';
          } else {
           echo 'There is no Fit & Function definition.';
          }
        }
      ?>

    </div>
  </div>

<?php
  if(@sizeof(@$def)>0) {
?>
  <button type="button" class="btn btn-primary my-3" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>

  <?php
    $layouts = 6;
    $panels = 4;
    foreach ($qc_ff_img as $k => $v) {
      $i = 1;
      while($i <= $layouts) {
        echo '<div class="col-12 row">';
        $j = 1;
        while($j <= $panels) {
          if($v['UPL'.$i.$j]!='') {
            echo '<div class="col-3 small">
              <a href="#"  data-toggle="modal" data-target="#ffPhotos"><img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['UPL'.$i.$j])).'" style="margin:3px;border:1px solid #888;max-width:100%;"></a>
              <br>'.$v['UPL'.$i.$j.'N'].
              '</div>';
          }
          $j++;
        }
        $i++;
        echo '</div>';
      }
    }
  ?>

  
<?php
  }
?>

<div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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

                ?>
                    <div class="col-12 row align-items-start">

                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Tab:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_TAB'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Characteristic:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_CHAR'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Gage:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_GAGE'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Condition:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_COND'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          SS:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_SS'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Specification/Limits:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_SPEC'];?>
                        </div>
                      </div>
                      <div class="row col flex-grow-0 small pl-4">
                        <div class="col font-weight-medium">
                          Skip:
                        </div>
                        <div class="col small">
                          <?php echo @$v['FF_SKIP'];?>
                        </div>
                      </div>

                    </div>
                    <div class="col-12 py-3 bb-light">
                      <?php
                        if($v['FF_REC'] == 'G/Y/R') {
                      ?>
                          <select name="val_<?php echo $v['qc_ff_id'];?>" class="form-control" required>
                            <option value="">Please Choose</option>
                            <option value="G">Green</option>
                            <option value="Y">Yellow</option>
                            <option value="R">Red</option>
                          </select>

                      <?php
                        } else {
                      ?>
                          <select name="val_<?php echo $v['qc_ff_id'];?>" class="form-control" required>
                            <option value="">Please Choose</option>
                            <option value="P">Pass</option>
                            <option value="F">Fail</option>
                          </select>
                      <?php

                        }
                      ?>

                    </div>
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


