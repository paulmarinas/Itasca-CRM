<?php
  $page="qc_profile";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if (!isset($_GET['order_id'])) {
    die("Order ID not specified.");
  }



  if(isset($_POST['qc_p_obs_qc_p_id']) && isset($_POST['qc_p_obs_box']) && isset($_POST['qc_p_obs_cleaned']) && isset($_POST['qc_p_obs_dims']) && isset($_POST['qc_p_obs_results'])) {
    $q = "INSERT INTO qc_profile_observations (qc_p_obs_qc_p_id, qc_p_obs_order_id, qc_p_obs_box, qc_p_obs_cleaned, qc_p_obs_dims, qc_p_obs_results, qc_p_obs_stampdate)
      SELECT {$_POST['qc_p_obs_qc_p_id']}, {$_GET['order_id']}, '{$_POST['qc_p_obs_box']}', '{$_POST['qc_p_obs_cleaned']}', '{$_POST['qc_p_obs_dims']}', '{$_POST['qc_p_obs_results']}', NOW()";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-profile/?order_id=".$_GET['order_id']."';</script>";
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

  $q = "SELECT DISTINCT client_customername, die_number, part_number, part_id, line_name, sched_starttime, sched_endtime, qc_profile.*
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN dies ON die_id = quote_die_id
    JOIN qc_profile ON (IP_PN = part_number
      OR (TOOL_NO = die_number
        AND IP_PN = '')
      OR qc_p_part_id = part_id)
    LEFT OUTER JOIN schedule ON sched_order_id = order_id
    LEFT OUTER JOIN extrusionlines ON line_id = sched_line_id
    WHERE order_id = {$_GET['order_id']}";
  $r = mysqli_query($conn,$q);
  $order = [];
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }
//echo $q;

  $obs = array();
  if (!empty($order)) {
    $q = "SELECT * FROM qc_profile_observations WHERE qc_p_obs_qc_p_id = {$order[0]['qc_p_id']} AND qc_p_obs_order_id = {$_GET['order_id']} AND qc_p_obs_deletedate IS NULL ORDER BY qc_p_obs_stampdate DESC";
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
      <h3>IM Profile Inspection Sheet</h3>
    </div>
  </div>
  <?php
    if (!empty($order)) {
  ?>
  <div class="row text-center">
    <div class="col"><strong>Job Start:</strong> <?= nullDate($order[0]['sched_starttime'],'n/j/Y g:ia','Unscheduled');?></div>
    <div class="col"><strong>Job End:</strong> <?= nullDate($order[0]['sched_endtime'],'n/j/Y g:ia','Unscheduled');?></div>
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

  <div class="row py-2 no-gutters px-2 mt-2 bb-light mb-3">
    <?php
      foreach ($order as $k => $v) {
    ?> 
      <div class="col-3">
        <?php 
          $i = 1;
          while($i <= 4 ) {
            if( @$v['FIXTURE'.$i]!='') { ;?>
            <div class="row col-12">
              <div class="col font-weight-medium text-nowrap">
                Fixture <?php echo $i;?>:
              </div>
              <div class="col small">
                <?php echo @$v['FIXTURE'.$i];?>
              </div>
            </div>
          <?php 
            }
            $i++;
          }
        ?>

        <div class="row col-12">
          <div class="col font-weight-medium text-nowrap">
            Saw:
          </div>
          <div class="col small">
            <?php echo @$v['SAWBLADE'];?>
          </div>
        </div>

        <?php 
          $i = 1;
          while($i <= 4 ) {
            if( @$v['CLAMP'.$i]!='') { ;?>
            <div class="row col-12">
              <div class="col font-weight-medium text-nowrap">
                Clamp <?php echo $i;?>:
              </div>
              <div class="col small">
                <?php echo @$v['CLAMP'.$i];?>
              </div>
            </div>
          <?php 
            }
            $i++;
          }
        ?>
      </div>

          <div class="col px-2 small text-center">
            <h6>Cut Configuration</h6>
            <?php
              if(@$v['CONREF']!='') {
                echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CONREF'])).'" style="width:100%;">';
                if(@$v['CONCAP']!='') {
                  echo '<br>'.@$v['CONCAP'];
                }
              }
            ?>
          </div>
          <div class="col px-2 small text-center">
            <h6>Cut Orientation</h6>
            <?php
              if(@$v['CUTREF']!='') {
                echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CUTREF'])).'" style="width:100%;">';
                if(@$v['CUTCAP']!='') {
                  echo '<br>'.@$v['CUTCAP'];
                }
                echo '<br>Length '.@$v['CUT_L'];
                echo '<br>Speed '.@$v['CUT_SPEED'];
              }
            ?>
          </div>
          <div class="col px-2 small text-center">
            <h6>Inspection</h6>
            <?php
              if(@$v['OREF']!='') {
                echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['OREF'])).'" style="width:100%;">';
                if(@$v['OCAP']!='') {
                  echo '<br>'.@$v['OCAP'];
                }
              }
            ?>
          </div>


    <?php
      }
    ?>
  </div>


  <button type="button" class="btn btn-primary mb-5" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>

  <div class="row">
    <div class="col-12">
      <table class="table table-border table-striped table-condensed border w-auto">
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Box ID</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">'.$v['qc_p_obs_box'].'</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Cleaned</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">'.$v['qc_p_obs_cleaned'].'</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Dims OOC</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">'.$v['qc_p_obs_dims'].'</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Results</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">'.$v['qc_p_obs_results'].'</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Date/Time</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">'.date("n/j/Y",strtotime($v['qc_p_obs_stampdate'])).'
                <br>'.date("g:ia",strtotime($v['qc_p_obs_stampdate'])).'</td>';
            }
          ?>
        </tr>
        <?php
        if($_SESSION['user']['user_ut_id']==1) {
          echo '<tr><td></td>';
          foreach ($obs as $kk => $vv) {
            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['qc_p_obs_id'].'" data-table="qc_profile_observations" data-target="qc_profile_observations" >&times;</a></td>';
          }
          echo '</tr>';
        }
        ?>

      </table>
    </div>
  </div>



<div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="qc_p_obs_qc_p_id" value="<?= $order[0]['qc_p_id'];?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row my-1">
            <div class="col-6">
              Box ID <small>[Lot/WO #, Box #, etc]</small>
            </div>
            <div class="col-6">
              <input type="text" class="form-control" name="qc_p_obs_box" placeholder="Box ID" autocomplete="off">
            </div>
          </div>
          <div class="row my-1">
            <div class="col-6">
              Cleaned <small>[Init]</small>
            </div>
            <div class="col-6">
              <input type="text" class="form-control" name="qc_p_obs_cleaned" placeholder="Cleaned" autocomplete="off">
            </div>
          </div>
          <div class="row my-1">
            <div class="col-6">
              Dims OOC <small>[A,B,etc]</small>
            </div>
            <div class="col-6">
              <input type="text" class="form-control" name="qc_p_obs_dims" placeholder="Dims OOC" autocomplete="off">
            </div>
          </div>
          <div class="row my-1">
            <div class="col-6">
              Results (status) <small>[R/Y/G]</small>
            </div>
            <div class="col-6">
              <input type="text" class="form-control" name="qc_p_obs_results" placeholder="Results" autocomplete="off">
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


