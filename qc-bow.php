<?php
  $page="qc_bow";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if(isset($_POST['qc_b_id'])) {

    $q = "INSERT INTO qc_bow_observations (qc_b_obs_qc_b_id, qc_b_obs_order_id, qc_b_obs_b1, qc_b_obs_b2, qc_b_obs_b3, qc_b_obs_b4, qc_b_obs_stampdate)
      SELECT {$_POST['qc_b_id']}, {$_GET['order_id']}, '".@$_POST['b1']."', '".@$_POST['b2']."', '".@$_POST['b3']."', '".@$_POST['b4']."', NOW()";
    $r = mysqli_query($conn,$q);


    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-bow/?order_id=".$_GET['order_id']."';</script>";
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

  $q = "SELECT DISTINCT client_customername, die_id, die_number, part_id, part_number, line_name, sched_starttime, sched_endtime, qc_bow.*
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    JOIN dies ON die_id = quote_die_id
    LEFT OUTER JOIN qc_bow ON qc_b_part_id = part_id
    WHERE order_id = {$_GET['order_id']}";

  $r = mysqli_query($conn,$q);
  $order = [];
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }

  $def = [];
  $obs = [];

  if (!empty($order)) {
    $q = "SELECT * FROM qc_bow WHERE qc_b_part_id = '{$order[0]['part_id']}'";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $def[] = $row;
      }
    } else {
      $q = "SELECT * FROM qc_bow WHERE qc_b_die_id = '{$order[0]['die_id']}'";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $def[] = $row;
        }
      }
    }

    $q = "SELECT * FROM qc_bow_observations WHERE qc_b_obs_qc_b_id = {$order[0]['qc_b_id']} AND qc_b_obs_order_id = {$_GET['order_id']} AND qc_b_obs_deletedate IS NULL ORDER BY qc_b_obs_stampdate DESC";
//echo $q;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $obs[] = $row;
      }
    }
  }

//print_r($def);

?>


<div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Bow Control Chart</h3>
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
      <?php
//print_r($def);
      if(@sizeof(@$def)>0) {
        foreach ($def as $k => $v) {
          $i = 1;

          while($i <= 4) {
            if(@$v['B'.$i]==1 || @$v['B'.$i.'_REFSURF']!='') {

              $hi_red = number_format((@$v['B'.$i.'_NOM']+@$v['B'.$i.'_TOL']*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'],3);
              $lo_red = number_format((@$v['B'.$i.'_NOM']-@$v['B'.$i.'_TOL']*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'],3);

              $hi_yellow = number_format((@$v['B'.$i.'_NOM']+@$v['B'.$i.'_TOL']*.7*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'],3);
              $lo_yellow = number_format((@$v['B'.$i.'_NOM']-@$v['B'.$i.'_TOL']*.7*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'],3);

      ?>
          <div class="col-12 row no-gutters py-2">
            <div class="col-12 bb-light bt-light row no-gutters">
              <div class="col font-weight-bold">
                Bow <?= $i;?>
              </div>
              <div class="col">Reference Surface: <?php echo @$v['B'.$i.'_REFSURF'];?></div>
              <div class="col"><?php echo @$v['B'.$i.'_ONEPC'];?> Piece(s)</div>
              <div class="col">Test Length:  
                        <?php echo @$v['B'.$i.'_LTEST']!=''&&@$v['B'.$i.'_LTEST']!=0?@$v['B'.$i.'_LTEST']:'Full Length';?></div>
              <?php
                if(trim(@$v['B'.$i.'_REF'])!='') {
              ?>
                  <div class="col">
                    <img src="https://program.itascaplastics.com/uploads/quality_control/<?= strtolower($v['B'.$i.'_REF']); ?>" style="max-width: 100%;border:1px solid #333;">
                  </div>

              <?php
                }
              ?>
              <div class="col">Notes:  <?php echo @$v['B'.$i.'_NOTES'];?></div>
            </div>
          </div>


          <div class="col-12 row no-gutters py-2">
            <table class="table table-bordered w-auto">
              <tr>
                <td class="header-cell font-weight-bold">Red: > <?php echo $hi_red;?></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    if($vv['qc_b_obs_b'.$i] > @$hi_red) {
                      echo '<td class="bg-red" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$vv['qc_b_obs_b'.$i].'">';
                      echo '&times;';
                    } else {
                      echo '<td class="bg-red">';
                    }
                    echo '</td>';
                  }
                ?>
              </tr>
              <tr>
                <td class="header-cell font-weight-bold">Yellow: <?php echo $hi_yellow;?> - <?php echo $hi_red;?></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    if($vv['qc_b_obs_b'.$i] > @$hi_yellow && $vv['qc_b_obs_b'.$i] <= @$hi_red) {
                      echo '<td class="bg-yellow" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$vv['qc_b_obs_b'.$i].'">';
                      echo '&times;';
                    } else {
                      echo '<td class="bg-yellow">';
                    }
                    echo '</td>';
                  }
                ?>
              </tr>
              <tr>
                <td class="header-cell font-weight-bold">Green: <?php echo $hi_yellow;?> - <?php echo $lo_yellow;?></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    if($vv['qc_b_obs_b'.$i] >= @$lo_yellow && $vv['qc_b_obs_b'.$i] <= @$hi_yellow) {
                      echo '<td class="bg-green" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$vv['qc_b_obs_b'.$i].'">';
                      echo '&times;';
                    } else {
                      echo '<td class="bg-green">';
                    }
                    echo '</td>';
                  }
                ?>
              </tr>
              <tr>
                <td class="header-cell font-weight-bold">Yellow: <?php echo $lo_red;?> - <?php echo $lo_yellow;?></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    if($vv['qc_b_obs_b'.$i] >= @$lo_red && $vv['qc_b_obs_b'.$i] < @$lo_yellow) {
                      echo '<td class="bg-yellow" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$vv['qc_b_obs_b'.$i].'">';
                      echo '&times;';
                    } else {
                      echo '<td class="bg-yellow">';
                    }
                    echo '</td>';
                  }
                ?>
              </tr>
              <tr>
                <td class="header-cell font-weight-bold">Red: < <?php echo $lo_red;?></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    if($vv['qc_b_obs_b'.$i] < @$lo_red) {
                      echo '<td class="bg-red" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$vv['qc_b_obs_b'.$i].'">';
                      echo '&times;';
                    } else {
                      echo '<td class="bg-red">';
                    }
                    echo '</td>';
                  }
                ?>
              </tr>
              <tr>
                <td class="header-cell font-weight-bold"></td>
                <?php
                  foreach (@$obs as $kk => $vv) {
                    echo '<td align="center">'.date('g:ia', strtotime($vv['qc_b_obs_stampdate'])).'<br>'.date('n/j/Y', strtotime($vv['qc_b_obs_stampdate'])).'</td>';
                  }
                ?>
              </tr>
              
              <?php
              if($_SESSION['user']['user_ut_id']==1) {
                echo '<tr><td></td>';
                foreach ($obs as $kk => $vv) {
                  echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['qc_b_obs_id'].'" data-table="qc_bow_observations" data-target="qc_bow_observations" >&times;</a></td>';
                }
                echo '</tr>';
              }
              ?>

            </table>
          </div>

      <?php
            } else {
              break;
            }

            $i++;
          }
      ?>
      <?php
        }
      } else {
        if (!empty($order)) {
          echo '<div class="col-12">There is no Bow definition for this <a href="'.$GLOBALS['base_url'].'part/view/'.$order[0]['part_id'].'">part</a> or <a href="'.$GLOBALS['base_url'].'dies/view/'.$order[0]['die_id'].'">tool</a>.</div>';
        } else {
          echo '<div class="col-12">There is no Bow definition.</div>';
        }
      }
      ?>

  </div>

  <?php
    if(@sizeof(@$def)>0) {
  ?>
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>
  <?php
    }
  ?>

<div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="qc_b_id" value="<?= $def[0]['qc_b_id'];?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row col-12">
            <?php
              foreach ($def as $k => $v) {
                $i = 1;

                while($i <= 4) {
                  if(@$v['B'.$i]==1 || @$v['B'.$i.'_REFSURF']!='') {
            ?>
                    <div class="col-12 font-weight-bold">
                      Bow <?= $i;?>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 text-nowrap font-weight-medium">
                        Surface: 
                      </div>
                      <div class="col flex-grow-1">
                        <?php echo @$v['B'.$i.'_REFSURF'];?>
                      </div>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 text-nowrap font-weight-medium">
                        Orientation Surface: 
                      </div>
                      <div class="col flex-grow-1">
                        <?php echo @$v['B'.$i.'_ORIENT'];?>
                      </div>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 text-nowrap font-weight-medium">
                        Orientation Direction: 
                      </div>
                      <div class="col flex-grow-1">
                        <?php echo @$v['B'.$i.'_ODIR'];?>
                      </div>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 font-weight-medium">
                        Pieces:
                      </div>
                      <div class="col ">
                        <?php echo @$v['B'.$i.'_ONEPC'];?>
                      </div>
                    </div>
                    <?php
                      if(@$v['B'.$i.'_ONEPC']==1) {
                    ?>
                        <div class="row col-12 small pl-4">
                          <div class="col flex-grow-0 font-weight-medium">
                            Side:
                          </div>
                          <div class="col ">
                            <?php echo @$v['B'.$i.'_SIDE']=='2'?'Top':'Side';?>
                          </div>
                        </div>

                    <?php
                      }
                    ?>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 font-weight-medium text-nowrap">
                        Test Length:
                      </div>
                      <div class="col ">
                        <?php echo @$v['B'.$i.'_LTEST']!=''&&@$v['B'.$i.'_LTEST']!=0?@$v['B'.$i.'_LTEST']:'Full Length';?>
                      </div>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col flex-grow-0 font-weight-medium">
                        Notes:
                      </div>
                    </div>
                    <div class="row col-12 small pl-4">
                      <div class="col pl-4">
                        <?php echo @$v['B'.$i.'_NOTES'];?>
                      </div>
                    </div>
                    <div class="form-group mt-3">
                      <input type="number" class="form-control" name="b<?= $i;?>" placeholder="Bow <?= $i;?>" step=".001">
                    </div>
            <?php
                  } else {
                    break;
                  }

                  $i++;
                }
            ?>
            <?php
              }
            ?>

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


