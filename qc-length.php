<?php
  $page="qc_length";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if(isset($_POST['length'])) {
    $q = "INSERT INTO qc_length_observations (qc_l_obs_qc_l_id, qc_l_obs_order_id, qc_l_obs_length, qc_l_obs_temp, qc_l_obs_ca, qc_l_obs_cq, qc_l_obs_stampdate)
      SELECT {$_POST['qc_l_obs_qc_l_id']}, {$_GET['order_id']}, {$_POST['length']}, '{$_POST['temp']}', '{$_POST['ca']}', '{$_POST['cq']}', NOW()";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-length/?order_id=".$_GET['order_id']."';</script>";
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

  if (isset($_GET['order_id'])) {

  $q = "SELECT DISTINCT client_customername, part_id, die_number, part_number, line_name, sched_starttime, sched_endtime, qc_length.*
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    LEFT OUTER JOIN qc_length ON (IP_PN = part_number OR qc_l_part_id = part_id)
    JOIN dies ON die_id = quote_die_id
    WHERE order_id = {$_GET['order_id']}";
//echo $q;
  $r = mysqli_query($conn,$q);
  $order = [];
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }
} else {
  $order = [];
}

  if(@$order[0]['qc_l_id']!='') {


  $obs = array();
  $q = "SELECT DISTINCT * FROM qc_length_observations JOIN qc_length ON qc_l_id = qc_l_obs_qc_l_id WHERE qc_l_obs_qc_l_id = {$order[0]['qc_l_id']} AND qc_l_obs_order_id = {$_GET['order_id']} AND qc_l_obs_deletedate IS NULL ORDER BY qc_l_obs_stampdate DESC";
//echo $q;
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $obs[] = $row;
    }
  }

  if($order[0]['ACT_SPEC']==1) {
    $nom = $order[0]['SPEC_NOM'];
    $tol = $order[0]['SPEC_TOL'];
  } else {
    $nom = $order[0]['CC_NOM'];
    $tol = $order[0]['CC_TOL'];
  }
//echo $nom.'-'.$tol;
  $hi_red = number_format($nom + $tol,5);
  $lo_red = number_format($nom - $tol,5);
  $hi_yellow = number_format($nom + $tol*.7,4);
  $lo_yellow = number_format($nom - $tol*.7,4);

  $hi_green = number_format($nom + $tol * .7/3,4);
  $lo_green = number_format($nom - $tol * .7/3,4);

?>


<div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Length Pre-Control</h3>
    </div>
  </div>
  <div class="row text-center">
    <div class="col"><strong>Job Start:</strong> <?= date('n/j/Y g:ia', strtotime($order[0]['sched_starttime']));?></div>
    <div class="col"><strong>Job End:</strong> <?= date('n/j/Y g:ia', strtotime($order[0]['sched_endtime']));?></div>
    <div class="col"><strong>Line/Location:</strong> <?= $order[0]['line_name'];?></div>
    <div class="col"><strong>CC#:</strong> <?= $order[0]['LKEY'];?></div>
  </div>
  <div class="row text-center">
    <div class="col"><strong>Customer:</strong> <?= $order[0]['client_customername'];?></div>
    <div class="col"><strong>Tool No:</strong> <?= $order[0]['die_number'];?></div>
    <div class="col"><strong>IP Part No:</strong> <?= $order[0]['part_number'];?></div>
    <div class="col"><strong>WO Length:</strong> <?= $order[0]['SPEC_NOM'];?></div>
  </div>
  <div class="row text-center">
    <div class="col-12">
      <hr>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-12">
      <table class="table table-border table-condensed border w-auto">
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Red - > <?= $hi_red;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] > $hi_red) {
                echo '<td class="bg-red" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-red">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Yellow - <?= $hi_yellow;?> - <?= $hi_red;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] >= $hi_yellow && $v['qc_l_obs_length'] < $hi_red) {
                echo '<td class="bg-yellow" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-yellow" class="font-weight-bold">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Green - <?= $hi_green;?> - <?= $hi_yellow;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] >= $hi_green && $v['qc_l_obs_length'] < $hi_yellow) {
                echo '<td class="bg-green" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-green" class="font-weight-bold">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Green - <?= $lo_green;?> - <?= $hi_green;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] >= $lo_green && $v['qc_l_obs_length'] < $hi_green) {
                echo '<td class="bg-green" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-green">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Green - <?= $lo_yellow;?> - <?= $lo_green;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] < $lo_green && $v['qc_l_obs_length'] >= $lo_yellow) {
                echo '<td class="bg-green" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-green">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Yellow - <?= $lo_red;?> - <?= $lo_yellow;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] >= $lo_red && $v['qc_l_obs_length'] < $lo_yellow) {
                echo '<td class="bg-yellow" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-yellow">';
              }
              echo '</td>';
            }
          ?>
        </tr>
        <tr>
          <td class="header-cell font-weight-bold text-nowrap">Red - < <?= $lo_red;?></td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              if($v['qc_l_obs_length'] < $lo_red) {
                echo '<td class="bg-red" class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="'.$v['qc_l_obs_length'].'">';
                echo '&times;';
              } else {
                echo '<td class="bg-red">';
              }
              echo '</td>';
            }
          ?>
        </tr>

        <tr>
          <td class="header-cell font-weight-bold">Cut Angle</td>
          <?php
            foreach (@$obs as $k => $v) {
              if($v['qc_l_obs_temp']=='hot') {
                $v['qc_l_obs_length'] = $v['qc_l_obs_length'] - $v['SHRINK'];
              }
              echo '<td class="text-center">';
              echo $v['qc_l_obs_ca'];
              echo '</td>';
            }
          ?>
        </tr>

        <tr>
          <td class="header-cell font-weight-bold">Reading Temp</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">';
              echo ucfirst($v['qc_l_obs_temp']);
              echo '</td>';
            }
          ?>
        </tr>

        <tr>
          <td class="header-cell font-weight-bold">Cut Quality</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">';
              echo $v['qc_l_obs_cq'];
              echo '</td>';
            }
          ?>
        </tr>

        <tr>
          <td class="header-cell font-weight-bold">Time</td>
          <?php
            foreach (@$obs as $k => $v) {
              echo '<td class="text-center">';
              echo date('n/j/Y',strtotime($v['qc_l_obs_stampdate'])).'<br>'.date('g:ia',strtotime($v['qc_l_obs_stampdate']));
              echo '</td>';
            }
          ?>
        </tr>
        <?php
        if(isset($_SESSION['user']) && $_SESSION['user']['user_ut_id']==1) {
          echo '<tr><td></td>';
          foreach ($obs as $kk => $vv) {
            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['qc_l_obs_id'].'" data-table="qc_length_observations" data-target="qc_length_observations" >&times;</a></td>';
          }
          echo '</tr>';
        }
        ?>

      </table>
    </div>
  </div>

  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>


<div class="modal" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="qc_l_obs_qc_l_id" value="<?= $order[0]['qc_l_id'];?>">
      <input type="hidden" name="shrink" value="<?= $order[0]['SHRINK'];?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-6">
              <div class="row">
                <div class="col-12 py-2">
                  <input type="number" name="length" placeholder="Length" class="form-control" id="qc_length" step=".0001">
                </div>
                <div class="col-12 py-2">
                  <select name="temp" class="form-control" required><option value="">Hot/Cold</option><option value="hot">Hot</option><option value="cold">Cold</option></select>
                </div>
                <div class="col-12 py-2">
                  <input type="number" name="ca" placeholder="Cut Angle" class="form-control">
                </div>
                <div class="col-12 py-2">
                  <input type="number" name="cq" placeholder="Cut Quality" class="form-control">
                </div>
              </div>
            </div>
<!--
            <div class="col-6">
              <table class="table">
                <tr>
                  <td class="matrix-cell bg-red" data-lo="<?= $hi_red;?>" data-hi="10000000"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-yellow" data-lo="<?= $hi_yellow;?>" data-hi="<?= $hi_red;?>"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-green" data-lo="<?= $hi_green;?>" data-hi="<?= $hi_yellow;?>"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-green" data-lo="<?= $lo_green;?>" data-hi="<?= $hi_green;?>"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-green" data-lo="<?= $lo_yellow;?>" data-hi="<?= $lo_green;?>"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-yellow" data-lo="<?= $lo_red;?>" data-hi="<?= $lo_yellow;?>"></td>
                </tr>
                <tr>
                  <td class="matrix-cell bg-red" data-lo="0" data-hi="<?= $lo_red;?>"></td>
                </tr>
              </table>
            </div>
-->            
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

  } else {
    if (!empty($order)) {
      echo '<br><h4>Looks like something isn\'t set up correctly. Click <a href="../part/view/'.$order[0]['part_id'].'/">here</a> to check the QC Length definition on the part.';
    } else {
      echo '<br><h4>Looks like something isn\'t set up correctly.</h4>';
    }
  }

  include_once('./includes/footer.php');
?>


