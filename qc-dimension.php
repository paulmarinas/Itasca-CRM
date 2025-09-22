<?php
  $page="qc_dimension";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if (!isset($_GET['order_id'])) {
    die("Order ID not specified.");
  }

  if(isset($_POST['qc_dim_obs_value']) && is_array($_POST['qc_dim_obs_value'])) {

    $stamp = @$_SESSION['user']['user_id']!=''?$_SESSION['user']['user_id']:0;
    $id = $_POST['qc_dim_obs_qc_dim_id'];
    $stampdate = date('Y-m-d H:i:00');
    foreach ($_POST['qc_dim_id'] as $k => $v) {
      if(isset($_POST['qc_dim_obs_initials']) && isset($_POST['qc_dim_obs_value'][$k]) && $_POST['qc_dim_obs_value'][$k]!='') {

        $q = "INSERT INTO qc_dimensions_observations (qc_dim_obs_qc_dim_id, qc_dim_obs_order_id, qc_dim_obs_value, qc_dim_obs_initials,qc_dim_obs_stampby, qc_dim_obs_stampdate)
          SELECT $v, {$_GET['order_id']}, {$_POST['qc_dim_obs_value'][$k]}, '{$_POST['qc_dim_obs_initials']}', $stamp, NOW()";
        $r = mysqli_query($conn,$q);
      }

    }
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-dimension/?order_id=".$_GET['order_id']."';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  $q = "SELECT DISTINCT client_customername, die_number, part_number, part_id, line_name, sched_starttime, sched_endtime, qc_dimensions.*
    FROM orders
    JOIN parts ON part_id = order_part_id
    JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    JOIN dies ON die_id = quote_die_id
    JOIN qc_dimensions ON qc_dim_die_id = die_id
    WHERE order_id = {$_GET['order_id']}
    ORDER BY qc_dim_id";
  $r = mysqli_query($conn,$q);
  $order = [];
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $order[] = $row;
    }
  }

  $obs = array();
  $q = "SELECT DISTINCT qc_dim_obs_stampdate, qc_dim_obs_initials
    FROM qc_dimensions_observations 
    WHERE qc_dim_obs_order_id = {$_GET['order_id']}
    AND qc_dim_obs_deletedate IS NULL";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $obs[] = $row;
    }
  }

  foreach ($obs as $k => $v) {
    $q = "SELECT DISTINCT *
      FROM qc_dimensions_observations 
      WHERE qc_dim_obs_order_id = {$_GET['order_id']}
      AND qc_dim_obs_stampdate = '{$v['qc_dim_obs_stampdate']}'
      AND qc_dim_obs_deletedate IS NULL
      ORDER BY qc_dim_obs_stampdate DESC";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $obs[$k][] = $row;
      }
    }
  }
//print_r($obs);

?>


  <div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Dimension Pre-Control</h3>
    </div>
  </div>

  <?php
    if(@sizeof(@$order)>0) {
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
  <div class="row text-center">
    <div class="col-12">
      <hr>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-12">
      <table class="table table-striped table-bordered table-condensed qc-table">
        <thead><tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th></tr></thead>
      <?php
        foreach ($order as $k => $v) {
          echo '<tr><td>'.$v['qc_dim_tab'].'</td><td>'.$v['qc_dim_characteristic'].'</td><td>'.$v['qc_dim_nom'].'</td><td>'.$v['qc_dim_tol'].'</td>';
            $hi_red = number_format($v['qc_dim_nom'] + $v['qc_dim_tol'],5);
            $lo_red = number_format($v['qc_dim_nom'] - $v['qc_dim_tol'],5);
            $hi_yellow = number_format($v['qc_dim_nom'] + $v['qc_dim_tol']*.7,4);
            $lo_yellow = number_format($v['qc_dim_nom'] - $v['qc_dim_tol']*.7,4);

            foreach ($obs as $kk => $vv) {
              foreach ($vv as $kkk => $vvv) {
                if(is_array($vvv)) {
                  if($vvv['qc_dim_obs_qc_dim_id'] == $v['qc_dim_id']) {
                    $bg = '';
                    if($v['qc_dim_tol'] > 0) {
                      if($vvv['qc_dim_obs_value'] > $hi_red || $vvv['qc_dim_obs_value'] < $lo_red) {
                        $bg = 'bg-red';
                      } elseif(($vvv['qc_dim_obs_value'] <= $hi_red && $vvv['qc_dim_obs_value'] >= $hi_yellow) || $vvv['qc_dim_obs_value'] >= $lo_red && $vvv['qc_dim_obs_value'] <= $lo_yellow) {
                        $bg = 'bg-yellow';
                      } elseif($vvv['qc_dim_obs_value'] > $lo_yellow && $vvv['qc_dim_obs_value'] < $hi_yellow) {
                        $bg = 'bg-green';
                      }
                    }
                    echo '<td class="text-center '.$bg .'">';
                    echo ''.$vvv['qc_dim_obs_value'].'';
                    echo '</td>';
                  }
                }
              }
            }
          echo '</tr>';
        }
        echo '<tr><td></td><td></td><td></td><td></td>';
        foreach ($obs as $kk => $vv) {
//print_r($vv);
          echo '<td class="text-center small font-weight-bold">'.date('g:ia', strtotime($vv['qc_dim_obs_stampdate'])).'<br>'.date('n/j/Y', strtotime($vv['qc_dim_obs_stampdate'])).'<br>'.$vv['qc_dim_obs_initials'].'</td>';
        }
        echo '</tr>';
//print_r($obs);        
        if(@$_SESSION['user']['user_ut_id']==1) {
          echo '<tr><td></td><td></td><td></td><td></td>';
          foreach ($obs as $kk => $vv) {
            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$_GET['order_id'].'_'.$vv['qc_dim_obs_stampdate'].'" data-table="qc_dimensions_observations" data-target="qc_dimensions_observations" >&times;</a></td>';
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



<div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="qc_dim_obs_qc_dim_id" value="<?= $order[0]['qc_dim_id'];?>">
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
              <table class="table table-striped table-bordered table-condensed">
                <thead><tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th><th>Reading</th></tr></thead>
              <?php
                foreach ($order as $k => $v) {
                  echo '<tr><td><input type="hidden" name="qc_dim_id[]" value="'.$v['qc_dim_id'].'">'.$v['qc_dim_tab'].'</td>
                    <td>'.$v['qc_dim_characteristic'].'</td>
                    <td>'.$v['qc_dim_nom'].'</td>
                    <td>'.$v['qc_dim_tol'].'</td>';
                  echo '<td><input type="text" name="qc_dim_obs_value[]" placeholder="Value" class="form-control" id=""></td>';
                  echo '</tr>';
                }
              ?>
                  <tr><td colspan="4">Operator Initials</td>
                  <td><input type="text" name="qc_dim_obs_initials" placeholder="Initials" class="form-control" required id="" value="<?php echo @substr($_SESSION['user']['user_first'], 0, 1).@substr($_SESSION['user']['user_last'], 0, 1);?>"></td>
                  </tr>              
              </table>
              <div class="row">
                <div class="col-12 py-2">
                </div>
              </div>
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
  } else {
?>

  <div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      No Die Control Chart found.
    </div>
  </div>

<?php
  }
  include_once('./includes/footer.php');
?>


