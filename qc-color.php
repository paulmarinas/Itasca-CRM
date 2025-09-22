<?php
  $page="qc_dimension";
  include_once('./includes/header.php');
  //require_once('./includes/mpdf/vendor/autoload.php');

  if(isset($_POST['qc_c_obs_qc_c_id'])) {
//print_r($_POST);
    $stamp = @$_SESSION['user']['user_id']!=''?$_SESSION['user']['user_id']:0;
    $id = $_POST['qc_c_obs_qc_c_id'];
    $stampdate = date('Y-m-d H:i:00');
    $de = calcDe($_POST['qc_c_obs_nom_l'], $_POST['qc_c_obs_nom_a'], $_POST['qc_c_obs_nom_b'], $_POST['qc_c_obs_l'], $_POST['qc_c_obs_a'], $_POST['qc_c_obs_b']);
    $decmc = calcdeCMC($_POST['qc_c_obs_nom_l'], $_POST['qc_c_obs_nom_a'], $_POST['qc_c_obs_nom_b'], $_POST['qc_c_obs_l'], $_POST['qc_c_obs_a'], $_POST['qc_c_obs_b']);
    $q = "INSERT INTO qc_color_observations (qc_c_obs_qc_c_id, qc_c_obs_custcol_id, qc_c_obs_order_id, qc_c_obs_nom_l, qc_c_obs_nom_a, qc_c_obs_nom_b, qc_c_obs_l, qc_c_obs_a, qc_c_obs_b, qc_c_obs_de, qc_c_obs_decmc, qc_c_obs_stampby, qc_c_obs_stampdate)
      SELECT $id, {$_POST['qc_c_custcol_id']}, {$_GET['order_id']}, {$_POST['qc_c_obs_nom_l']}, {$_POST['qc_c_obs_nom_a']}, {$_POST['qc_c_obs_nom_b']}, {$_POST['qc_c_obs_l']}, {$_POST['qc_c_obs_a']}, {$_POST['qc_c_obs_b']}, $de, $decmc, $stamp, NOW()";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}qc-color/?order_id=".$_GET['order_id']."';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if (!($_GET['order_id'] ?? false)) {
    die('Order ID not set.');
  }

  $q = "SELECT DISTINCT client_customername, die_number, part_number, part_id, line_name, sched_starttime, sched_endtime, custcol_spectro_file, eq_name, qc_c_id, ItemCode, ItemCodeDesc, customer_colors.*
    FROM orders
    JOIN parts ON part_id = order_part_id
    LEFT JOIN schedule ON sched_order_id = order_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN clients ON client_id = quote_client_id
    LEFT JOIN extrusionlines ON line_id = sched_line_id
    JOIN dies ON die_id = quote_die_id
    JOIN qc_color ON qc_c_part_id = part_id
    LEFT OUTER JOIN customer_colors ON custcol_client_id = client_id AND qc_material_id = custcol_col_no
    JOIN materials ON material_id = qc_material_id
    JOIN equipment ON eq_id = custcol_spectro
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
  $q = "SELECT DISTINCT *
    FROM qc_color_observations 
    JOIN customer_colors ON custcol_id = qc_c_obs_custcol_id
    JOIN equipment ON eq_id = custcol_spectro
    WHERE qc_c_obs_order_id = {$_GET['order_id']}
    AND qc_c_obs_deletedate IS NULL
    ORDER BY qc_c_obs_stampdate DESC";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $obs[] = $row;
    }
  }

?>

  <div class="row" style="font-size:14px;">
    <div class="col-12 text-center">
      <h3>Color Quality Control</h3>
    </div>
  </div>

  <?php
    if(sizeof(@$order)>0) {

      $qc_color = array();
      $q = "SELECT * FROM qc_color WHERE qc_c_part_id = {$order[0]['part_id']}";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($qccol = mysqli_fetch_assoc($r)) {
          $qc_color[] = $qccol;
        }
      }


  ?>

  <div class="row text-center">
    <div class="col"><strong>Job Start:</strong> <?= nullDate($order[0]['sched_starttime'],'n/j/Y g:ia', 'None found');?></div>
    <div class="col"><strong>Job End:</strong> <?= nullDate($order[0]['sched_endtime'],'n/j/Y g:ia', 'None found');?></div>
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
      Spectro File: <?php echo @$order[0]['custcol_spectro_file'];?><br><br>
      <table class="table table-striped table-bordered table-condensed qc-table">
        <thead><tr><th>Type</th></tr></thead>
      <?php
        $fields = array(
          "l",
          "a",
          "b",
          "de",
          "deCMC"
        );
//print_r($obs);
        foreach ($fields as $k => $v) {
          echo '<tr><td>'.$v.'</td>';
          foreach ($obs as $kk => $vv) {
            $nom = 0;
            if($v != 'de' && $v != 'deCMC') {
              $nom = $vv['qc_c_obs_nom_'.strtolower($v)];
            }
            $tol = $vv['custcol_'.strtolower($v).'_tol'];
            $val = $vv['qc_c_obs_'.strtolower($v)];
            $bg = 'bg-green';
            if($tol == 0 || $tol == '') {
              $bg = '';
            } elseif($val > ($nom+$tol) || $val < ($nom-$tol)) {
              $bg = 'bg-red text-white';
            } elseif($val >= (($nom+$tol)*.7) || $val <= (($nom-$tol)*.7)) {
              $bg = 'bg-yellow';
            }
            echo '<td class="'.$bg.' text-center" data-toggle="tooltip" data-placement="bottom" title="Nom: '.$nom.' / Tol: '.$tol.'">'.$val.'</td>';
          }
          echo '</tr>';

        }

        echo '<tr><td>Spectro</td></td>';
        foreach ($obs as $kk => $vv) {
          echo '<td class="small text-truncate" style="max-width:60px;" data-toggle="tooltip" data-placement="bottom" title="'.$vv['eq_name'].'">'.$vv['eq_name'].'</td>';
        }
        echo '</tr>';

        echo '<tr><td></td>';
        foreach ($obs as $kk => $vv) {
          echo '<td class="text-center small font-weight-bold">'.date('g:ia', strtotime($vv['qc_c_obs_stampdate'])).'<br>'.date('n/j/Y', strtotime($vv['qc_c_obs_stampdate'])).'</td>';
        }
        echo '</tr>';
        
        if(isset($_SESSION['user']) && $_SESSION['user']['user_ut_id']==1) {
          echo '<tr><td></td>';
          foreach ($obs as $kk => $vv) {
            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['qc_c_obs_id'].'" data-table="qc_color_observations" data-target="qc_color_observations" >&times;</a></td>';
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

              <?php
                if(sizeof($order) > 1) {
                ?>
                Spectro: 
                <select class="form-control mb-3" id="qc_spectro_select">
                  <?php
                    foreach ($order as $k => $v) {
                  ?>
                    <option
                      value="<?php echo $v['custcol_spectro'];?>"
                      data-custcol="<?php echo $v['custcol_id'];?>"
                      data-l="<?php echo $v['custcol_l'];?>"
                      data-a="<?php echo $v['custcol_a'];?>"
                      data-b="<?php echo $v['custcol_b'];?>"
                      data-l-tol="<?php echo $v['custcol_l_tol'];?>"
                      data-a-tol="<?php echo $v['custcol_a_tol'];?>"
                      data-b-tol="<?php echo $v['custcol_b_tol'];?>"
                    >
                      <?php echo $v['eq_name'];?>
                    </option>
                  <?php
                    }
                  ?>
                </select>
              <?php
                }
              ?>
              <div>
                <input type="hidden" name="qc_c_obs_qc_c_id" value="<?= $order[0]['qc_c_id'];?>">
                <input type="hidden" name="qc_c_custcol_id" value="<?= $order[0]['custcol_id'];?>">
                <input type="hidden" name="qc_c_obs_nom_l" value="<?= $order[0]['custcol_l'];?>">
                <input type="hidden" name="qc_c_obs_nom_a" value="<?= $order[0]['custcol_a'];?>">
                <input type="hidden" name="qc_c_obs_nom_b" value="<?= $order[0]['custcol_b'];?>">
                <table class="table table-striped table-bordered table-condensed">
                  <thead><tr><th>Type</th><th>Value</th><th>Tol</th></tr></thead>
                <?php
                  foreach ($fields as $kk => $vv) {
                    if($vv != 'de' && $vv != 'deCMC') {

                      echo '<tr><td>'.$vv.'</td>
                        <td><span class="nom_'. strtolower($vv).'">'.$order[0]['custcol_'.strtolower($vv)].'</span></td>
                        <td><span class="tol_'. strtolower($vv).'">'.$order[0]['custcol_'.strtolower($vv).'_tol'].'</span></td>';
                      echo '<td><input type="text" name="qc_c_obs_'.strtolower($vv).'" placeholder="Value" class="form-control" id="" autocomplete="off"></td>';
                      echo '</tr>';
                    }
                  }
                ?>
                </table>
              </div>     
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
      This color control wasn't found.
    </div>
  </div>

<?php
  }
  include_once('./includes/footer.php');
?>


