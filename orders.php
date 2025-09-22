<?php
  include_once('./includes/header.php');
  $view = isset($_COOKIE['schedule-view'])?$_COOKIE['schedule-view']:'week';


  if(isset($_POST['completed'])) {
    $comp = updateOrderCompletion($_POST['completed'],$_POST['totalboxes'],$conn,$_POST['sched_id'],$_POST['notes']);
    if($comp=='') {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}orders/view/{$id}/';</script>";
    } else {
      echo $comp;
    }
  }

  if(isset($_POST['client_id'])) {
//print_r($_POST);
    $q = "INSERT INTO quotes (quote_client_id, quote_die_id, quote_description, quote_notes, quote_createdby, quote_created )
      SELECT {$_POST['client_id']}, {$_POST['die_id']}, 'Manual Order Entry', '".mysqli_escape_string($conn,$_POST['quote_description'])."', {$_SESSION['user']['user_id']}, NOW()";
    $r = mysqli_query($conn,$q);
    $qid = mysqli_insert_id($conn);
//echo $q.'<br>';
    $q = "INSERT INTO parts (part_quote_id, part_length, part_createdby, part_createdate)
      SELECT $qid, '{$_POST['part_length']}', {$_SESSION['user']['user_id']}, NOW()";
    $r = mysqli_query($conn,$q);
    $pid = mysqli_insert_id($conn);
//echo $q.'<br>';

    $q = "UPDATE quotes SET quote_part_id = $pid WHERE quote_id = $qid";
    $r = mysqli_query($conn,$q);
//echo $q.'<br>';

    $mats = explode(",", $_POST['material_id']);
    foreach ($mats as $v) {
      if($v!='') {
        $q = "SELECT * FROM customer_colors WHERE custcol_col_no = $v AND custcol_deletedate IS NULL LIMIT 1";
        $r = mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0) {
          $custcol = mysqli_fetch_assoc($r);
          $q = "INSERT INTO qc_color (qc_c_part_id, qc_color_id, qc_c_l, qc_c_a,qc_c_b, qc_c_de, qc_c_de_tol, qc_c_decmc, qc_c_decmc_tol)
            SELECT $pid, {$custcol['custcol_id']}, {$custcol['custcol_l']}, {$custcol['custcol_a']}, {$custcol['custcol_b']}, 0, 1.5, 0, 1.5";
          $r = mysqli_query($conn,$q);
        }

        $q = "INSERT INTO partdetails (pd_part_id, pd_mat_id, pd_type, pd_createdate)
          SELECT $pid, $v, 1, NOW()";
        $r = mysqli_query($conn,$q);
      }
    }
//echo $q.'<br>';

    $q = "INSERT INTO qc_appearance (qc_a_part_id, CRITICAL, Category, APP_CHAR, CH_METHOD, FAIL_EQ, NOM, GMAX, YMAX, CHAR_SS, CHAR_SURF, CHAR_REC)
      VALUES ($pid, 1, 'Mechanical Condition', 'Dimples/Swirls/Streaks', 'Visual', 0,'0','1','2', '1', 'All', '[0-5]'),
        ($pid, 1, 'Mechanical Condition', 'Lines/Scratches', 'Visual', 0,'0','1','', '1', 'All', '[0-5]'),
        ($pid, 1, 'Mechanical Condition', 'Bubbles/Specs', 'Visual', 0,'0','1','2', '1', 'All', '[0-5]'),
        ($pid, 1, 'Mechanical Condition', 'Twist', 'Visual', 0,'0','1','2', '1', 'All', '[0-5]'),
        ($pid, 1, 'Mechanical Condition', 'Wave Face', 'Visual', 0,'0','1','2', '1', 'All', '[0-5]')";
    $r = mysqli_query($conn,$q);

    $q = "INSERT INTO qc_length (qc_l_part_id, CRITICAL, CACRITICAL, CQCRITICAL, SPEC_NOM, SPEC_TOL, SPEC_UNITS, ACT_SPEC, L_GAGE, CA_GAGE, CAYMAX, CAGMAX, CANOM, CAGMIN, CAYMIN, CQYMAX, CQGMAX)
      VALUES ($pid, 1, 1, 1, '{$_POST['part_length']}', .125, 'IN', 1, 'Overall Length Gauge', 'Protractor', 92, 91, 90, 89, 88, 2, 1)";
    $r = mysqli_query($conn,$q);
//echo $q.'<br>';

    // check for color and insert into qc_colors


    $q = "INSERT INTO orders (order_part_id, order_quantity, order_deliverydate, order_wonumber, order_hours, order_createdby, order_createdate)
      SELECT $pid, '{$_POST['order_quantity']}', '".date('Y-m-d',strtotime($_POST['order_deliverydate']))."', '{$_POST['order_wonumber']}', '{$_POST['order_hours']}', {$_SESSION['user']['user_id']}, NOW()";
    $r = mysqli_query($conn,$q);

    echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}orders/';</script>";
  }


  if(isset($_POST['order_wonumber']) && !isset($_POST['client_id'])) {
    $totlbs = ceil($_POST['ptwtot']*$_POST['order_quantity']/1000*2.205);
//print_r($_POST);
    $tothr = $totlbs / str_replace(',', '', $_POST['lbshr']);
    $hours = round($tothr+$_POST['quote_setup'],2);
    $boxes = @$_POST['order_boxes']?$_POST['order_boxes']:'0';

    $q = "UPDATE orders
      SET order_wonumber = '" . mysqli_escape_string($conn,$_POST['order_wonumber']) . "',
        order_ponumber = '" . mysqli_escape_string($conn,$_POST['order_ponumber']) . "',
        order_status = '{$_POST['order_status']}',
        order_salesordernumber = '" . mysqli_escape_string($conn,$_POST['order_salesordernumber']) . "',
        order_quantity = '" . mysqli_escape_string($conn,$_POST['order_quantity']) . "',
        order_deliverydate = '" . date("Y-m-d",strtotime($_POST['order_deliverydate'])) . "',
        order_hours = $hours,
        order_saleprice = '{$_POST['order_saleprice']}',
        order_wofolderstatus = '{$_POST['order_wofolderstatus']}',
        order_boxes = $boxes,
        order_boxlotsize = '{$_POST['order_boxlotsize']}',
        order_shipmentid = '{$_POST['order_shipmentid']}',
        order_isshipped = '{$_POST['order_isshipped']}'
      WHERE order_id = $id";
//echo $q;
    $r = mysqli_query($conn,$q);
/*
    $q = "DELETE FROM scheduleavailable WHERE sa_order_id = $id";
    $r = mysqli_query($conn,$q);
*/
    if($r) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}orders/view/$id/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>

<?php
  if($id > 0) {
      $q = "SELECT * 
        FROM orders 
        JOIN parts ON part_id = order_part_id
        JOIN quotes ON quote_id = part_quote_id
        JOIN clients ON client_id = quote_client_id
        JOIN dies ON die_id = quote_die_id
        LEFT OUTER JOIN schedule ON sched_order_id = order_id
        LEFT OUTER JOIN extrusionlines ON line_id = sched_line_id
        WHERE order_id = $id";
      $r = mysqli_query($conn,$q);
//echo $q;
      $order = false;
      if(mysqli_num_rows($r)>0) {
        $order = mysqli_fetch_assoc($r);
      }
      if ($order) {
//echo $order['part_length'].'<br>';
      $quote_calcs = getCalcs($order['quote_id'],'',$conn);
      $ptwt = $quote_calcs['ptwt'];

      $totft = $order['part_length'] / 12 * $order['order_quantity'];
      if($ptwt) {
        $ptwtot = $ptwt * $order['part_length'] / 12;
        $totlbs = ceil($ptwtot*$order['order_quantity']/1000*2.205);
        $tothr = $totlbs / $quote_calcs['lbshr'];
        $hours = round($tothr+$order['quote_setup'],2);
  //echo $totlength;
      } else {
        $hours = $tothr = number_format($order['order_hours']);
      }

      if ($order['die_profile'])
      $profile = json_decode(@$order['die_profile']);
      else
      $profile = '';

      $deliverydate = new DateTime($order['order_deliverydate']);
      $deliverydate->sub(new DateInterval('PT'.ceil($hours).'H'));

      $progress = 0;
      $remaining = '';
      if($order['sched_id']>0) {
        $progress = 0;
        if ($order['sched_endtime'] && $order['order_hours'])
        $progress = 100 - (strtotime($order['sched_endtime']) - time()) / (($order['order_hours'])*3600)*100;

        $remainingtime = strtotime($order['sched_endtime']) - time();
        $remainingtime = $remainingtime/3600; // get hours
        if($remainingtime>24) {
          $days = floor($remainingtime/24);
          $hours = ceil($remainingtime - $days*24);
          $remaining = 'Time Remaining: '.$days.' days, '.$hours.' hours';
        } else {
          $remaining = 'Time Remaining: '.ceil($remainingtime).' hours';
        }
      }
      if($order['order_boxes'] == 0 || $order['order_boxes'] == '') {
        $progress = 0;
      } else {
        $progress = $order['order_boxescomplete'] / $order['order_boxes'] * 100;
      }
      if($progress > 100) {
        $progress = 100;
        $remaining = "Complete";
      }
?>  

      <div class="modal fade" id="percentModal" tabindex="-1" role="dialog" aria-labelledby="percentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Update Boxes Complete</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="POST" action="">
              <input type="hidden" name="sched_id" value="<?php echo @$order['sched_id'];?>">
              <input type="hidden" name="totalboxes" value="<?php echo @$order['order_boxes'];?>">
              <div class="modal-body row">
                <?php if($order['order_boxes']> 0) { ?>
                  <div class="col-12">
                    <input type="number" name="completed" placeholder="<?php echo $order['order_boxescomplete']!=''?$order['order_boxescomplete']:'Boxes Completed';?>" class="form-control" autofocus min="0">
                    <hr><small class="text-muted">Previously Completed: <?php echo $order['order_boxescomplete'];?>
                      <br>Total Boxes: <?php echo $order['order_boxes'];?></small>
                    <hr>
                  </div>
                  <div class="col-12">
                    <textarea class="form-control w-100" name="notes" placeholder="Notes"></textarea>
                  </div>
                  <div class="col-12">
                    <p>Changing this number will adjust the end time of this order and will move all other orders behind it accordingly</p>
                  </div>
                <?php } else { ?>
                  <div class="col-12">
                    <p>This order must be set with the total number of boxes needed before updating the number completed.</p>
                  </div>
                <?php } ?>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="progress mt-4">
        <div class="progress-bar bg-info" style="width: <?php echo $progress;?>%" role="progressbar" aria-valuenow="<?php echo $progress;?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="<?php echo number_format($progress,2);?>%"></div>
      </div>
      <div class="text-right small">
        <?php echo $remaining;?>
      </div>

      <form method="POST" action="">
        <input type="hidden" name="ptwtot" value="<?php echo @$ptwtot==''?0:$ptwtot; ?>">
        <input type="hidden" name="lbshr" value="<?php echo $quote_calcs['lbshr']; ?>">
        <input type="hidden" name="quote_setup" value="<?php echo $order['quote_setup']; ?>">
      <div class="row">
        <div class="col-md-4">
          <div class="boxheader">Orders Details
            <?php

              if(nullDate($order['sched_endtime'],'n/j/Y','') == '' || $order['sched_starttime'] > date("Y-m-d")) {
            ?>
              <input class="btn btn-danger btn-sm headerbtn delete" type="button" title="Delete" value="Delete" data-type="order-ind" data-id="<?= $id;?>" data-table="orders-ind" data-name="">
            <?php  
              }
            ?></div>
          <table class="table table-striped tableborder table-condensed">
            <tr><td>Order Status</td><td>
              <?= data_val('order_status',@$order,array('Active'=>'Active','On Hold'=>'On Hold'),true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='',$extras='','');?>
            </td></tr>
            <tr><td>Part No</td><td><a href="<?=$GLOBALS['base_url'];?>part/view/<?=$order['part_id'];?>" target="_blank"><?=$order['part_number']==''?'None Set':$order['part_number'];?></a></td></tr>
            <tr><td>Customer</td><td><a href="<?=$GLOBALS['base_url'];?>customers/view/<?=$order['client_id'];?>" target="_blank"><?=$order['client_customername'];?></a></td></tr>
            <tr><td>Quote</td><td><a href="<?=$GLOBALS['base_url'];?>quotes/view/<?=$order['quote_id'];?>" target="_blank"><?=$order['quote_id'];?> - <?=$order['quote_description'];?></a></td></tr>
            <tr><td>Die</td><td><a href="<?=$GLOBALS['base_url'];?>dies/view/<?=$order['die_id'];?>" target="_blank"><?=$order['die_number'];?></a></td></tr>
            <tr><td>WO Number</td><td><?= data_val('order_wonumber',@$order,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='WO Number',$extras='','');?></td></tr>
            <tr><td>PO Number</td><td><?= data_val('order_ponumber',@$order,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='PO Number',$extras='','');?></td></tr>
            <tr><td>Sales Order Number</td><td><?= data_val('order_salesordernumber',@$order,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Sales Order Number',$extras='','');?></td></tr>
            <tr><td>WO Folder Status</td><td><?= data_val('order_wofolderstatus',@$order,array('Not Made' => 'Not Made','PDF Ready' => 'PDF Ready', 'Printed' => 'Printed'),true,'',20,$class='form-control req',$cssid='',$placeholder='',$extras='','');?></td></tr>
            <tr><td>Shipped?</td><td><?= data_val('order_isshipped',@$order,array('No','Yes'),true,'',20,$class='form-control req',$cssid='',$placeholder='',$extras='','');?></td></tr>
            <?php 
              if($GLOBALS['action']=='edit') {
                echo '<tr><td colspan=2"><input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'orders/view/' . $GLOBALS['id'] . '\'"></td></tr>';
              } else {
                echo '<tr><td colspan=2"><input class="btn btn-primary btn-sm" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'orders/edit/' . $GLOBALS['id'] . '\'"></td></tr>';
              }
              $status = getOrderStatus($order['order_id'], $order['sched_id'],$conn);
            ?> 
          </table>

          <div class="boxheader">
            Quality Control
          </div>
          <table class="table table-striped tableborder table-condensed">
            <tr><td>Length Pre-Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-length/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Appearance Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-appearance/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Bow Pre-Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-bow/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Fit & Function Control Chart</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-fit-function/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Profile Inspection Form</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-profile/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Dimension Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-dimension/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
            <tr><td>Color Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-color/?order_id=<?php echo $id;?>" target="_blank">View</a></td></tr>
          </table>


        </div>

        <div class="col-md-4">
          <div class="boxheader">Scheduling Details</div>
          <table class="table table-striped tableborder table-condensed">
            <tr><td>WO Due Date</td><td><?= data_val('order_deliverydate',@$order,'date',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Sales Order Number',$extras='','');?></td></tr>
            <tr><td>Status</td><td><?= $status; ?></td></tr>
            <tr><td>Line</td><td><?= @$order['line_name']; ?></td></tr>
            <tr><td>Quantity</td><td><?= data_val('order_quantity',@$order,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Sales Order Number',$extras='','');?> pieces 
              <?php 
                if($GLOBALS['action']!='edit') {
                  echo '(' . round($totft,2) .' feet)';
                } 
                $setup = $order['sched_setup']==1?$order['quote_setup']:0;

              ?> 
              </td></tr>
            <tr><td>Sale Price</td><td>$<?= data_val('order_saleprice',@$order,'text',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Sale Price',$extras='','');?></td></tr>
            <tr><td>Run Time</td><td><?= $tothr>0?round($tothr,1):number_format($order['order_hours']);?> hours</td></tr>
            <tr><td>Set Up</td><td><?=round($setup,0);?> hours</td></tr>
            <tr><td>Total Time</td><td><?= str_replace(',', '', $tothr)+$setup>0?round(str_replace(',', '', $tothr)+$setup,1):number_format($order['order_hours']);?> hours</td></tr>
            <tr><td>Box Lot Size</td><td><?= data_val('order_boxlotsize',@$order,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Box Lot Size',$extras='','');?></td></tr>
            <tr><td>Shipment ID</td><td><?= data_val('order_shipmentid',@$order,'',true,'',20,$class='form-control input-sm',$cssid='',$placeholder='Shipment ID',$extras='','');?></td></tr>
            <?php 
              if($order['sched_id']!='') {
            ?>
                <tr><td colspan="2"><a href="<?php echo $GLOBALS['base_url'];?>schedule/edit/<?php echo $order['sched_id'];?>" class="order-line" data-schedid="<?php echo $order['sched_id'];?>" data-hours="<?= str_replace(',', '', $tothr)+$setup>0?round(str_replace(',', '', $tothr)+$setup,1):number_format($order['order_hours']);?>">Edit Schedule and Equipment Info</a></td></tr>
                <tr><td colspan="2"><a href="#" data-toggle="modal" data-target="#percentModal">Update Boxes Complete</a></td></tr>
                <tr><td colspan="2"><a href="<?php echo $GLOBALS['base_url'];?>status/?line=<?php echo $order['sched_line_id'];?>&job=<?php echo $order['sched_id'];?>">View Status Page</a></td></tr>
                <tr><td colspan="2"><a href="#" class="btn btn-sm btn-outline-primary float-right mt-3 mr-3 completejob" data-id="<?= $order['sched_id'];?>" data-table="schedule">Mark Complete</a></td></tr>
            <?php
              }
            ?>
          </table>
          <?php
            if($order['quote_description'] == 'Manual Order Entry') {
              echo '<strong>Notes/Instructions</strong>: '. $order['quote_notes'];
            }
          ?>
        </div>

        <div class="col-md-4">
          <div class="boxheader">Material</div>
<?php
            echo '<table class="table table-striped tableborder table-condensed">';

            $q = "SELECT *
              FROM partdetails 
              JOIN parts ON part_id = pd_part_id
              LEFT OUTER JOIN quotematerials ON qm_id = pd_qd_id
              JOIN orders ON order_part_id = part_id
              LEFT OUTER JOIN materials ON material_id = pd_mat_id
              WHERE order_id = {$GLOBALS['id']}
              AND pd_type = 1";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $grft = $row['qm_grft'];
                if($row['ItemCodeDesc']=='') {
                  $partdesc = '<b>No Color Selected!</b>';
                } else {
                  $partdesc = $row['ItemCode'] . ' - ' . $row['ItemCodeDesc'];
                }
                echo '<tr><td>Material: ' . $partdesc . '</td><td align=right>' . number_format(@$row['qm_grft']*$totft/453.59237,3) . ' lbs</td></tr>';
                if($row['pd_notes']!='') {
                  echo '<tr><td colspan=2>Notes: ' . $row['pd_notes'] . '</td></tr>';
                }


                if($row['qm_id']) {
                  $q = "SELECT *
                    FROM partdetails
                    JOIN parts ON part_id = pd_part_id
                    LEFT OUTER JOIN quotematerialcolors ON qmc_id = pd_qd_id
                    JOIN orders ON order_part_id = part_id
                    LEFT OUTER JOIN materials ON material_id = pd_mat_id
                    WHERE order_id = {$GLOBALS['id']}
                    AND qmc_qm_id = {$row['qm_id']}";

                  $rr = mysqli_query($conn,$q);
                  if(mysqli_num_rows($rr)>0) {
                    while($col = mysqli_fetch_assoc($rr)) {
                      if($col['ItemCodeDesc']=='') {
                        $partdesc = '<b>No Color Selected!</b>';
                      } else {
                        $partdesc = $col['ItemCode'] . ' - ' . $col['ItemCodeDesc'];
                      }
                      if($col['qmc_ldr'] > 0) {
                        $colorgrft = $grft / $col['qmc_ldr'];
                      }
                      echo '<tr><td>Color: ' . $partdesc . '</td><td align=right>' . number_format(@$colorgrft*$totft/453.59237,3) . ' lbs</td></tr>';
                    }
                  }
                }
              }
            } else {
              echo '<tr><td>No '.$title.' Records</td></tr>';
            }
            echo '</table>';
?>
          <div class="boxheader">Extras</div>
<?php
            echo '<table class="table table-striped tableborder table-condensed">';

            $q = "SELECT *
              FROM partdetails 
              JOIN parts ON part_id = pd_part_id
              JOIN quoteextras ON qe_id = pd_qd_id
              JOIN orders ON order_part_id = part_id
              LEFT OUTER JOIN materials ON material_id = pd_mat_id
              WHERE order_id = {$GLOBALS['id']}
              AND pd_type = 3";

            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {

                $qty = $totft / $row['qe_unitperunit'];
                if($row['order_boxes']=='' && $row['pd_box']>0) {
                  $q = "UPDATE orders SET order_boxes = $qty WHERE order_id = {$GLOBALS['id']}";
                  $r2 = mysqli_query($conn,$q);
                }

                if($row['ItemCodeDesc']=='') {
                  $partdesc = '<b>No Color Selected!</b>';
                } else {
                  $partdesc = $row['ItemCode'] . ' - ' . $row['ItemCodeDesc'];
                }
                echo '<tr><td>' . $partdesc; 
                if($row['pd_box']>0) {
                  echo ' - ('.(float)$row['pd_box_length'].' x '.(float)$row['pd_box_width'].' x '.(float)$row['pd_box_height'].')';
                }
                echo '</td><td align=right>';
                if($row['pd_box']>0) {
                  echo data_val('order_boxes',@$row,'',true,'',10,$class='form-control input-sm req',$cssid='',$placeholder='Boxes',$extras='','');
                } else {
                  echo ceil($qty);
                }
                echo '</td></tr>';
                if($row['pd_notes']!='') {
                  echo '<tr><td colspan=2>Notes: ' . $row['pd_notes'] . '</td></tr>';
                }
              }
            } else {
              echo '<tr><td>No Extra Records</td></tr>';
            }
            echo '</table>';
?>

          <div class="boxheader">Packers</div>
<?php
            echo '<table class="table table-striped tableborder table-condensed">';

            $q = "SELECT *
              FROM parts
              JOIN quotes ON quote_id = part_quote_id
              JOIN quotepackers ON qp_quote_id = quote_id
              JOIN orders ON order_part_id = part_id
              WHERE order_id = {$GLOBALS['id']}";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr><td>Packers:</td><td align=right>' . ceil(@$row['qp_quantity']) . '</td></tr>';
              }
            } else {
              echo '<tr><td>No Packers</td></tr>';
            }
            echo '</table>';
?>
        </div>

        </form>
        <?php
          if(is_array($profile) && sizeof($profile) > 0 && $GLOBALS['action']!='edit') {
            $unsched = getUnscheduledOrders($conn, $order['die_id'], $order['sched_id']);
        ?>
      </div>
      <div class="row">
        <div class="col-md-2 align-self-start sticky-top">
          <div class="boxheader">Unscheduled</div>
          <?php echo $unsched; ?>
        </div>

        <div class="col-md-10">
          <form>
            <input type="hidden" name="id" value="<?=$id;?>">
            <input type="hidden" name="hours" value="<?=$hours;?>">
          </form>
<!--
          <div class="schedulemenu">
            <div class="schedulemenuitem <?php echo $view=='today'?'active':'';?>" data-val="today">Today</div><div class="schedulemenuitem <?php echo $view=='week'?'active':'';?>" data-val="week">Week</div><div class="schedulemenuitem <?php echo $view=='month'?'active':'';?>" data-val="month">Month</div>
          </div>
-->
          <div class="scheduleview" data-name="month">
            <div class="calholder ordercal">
              <?php echo draw_calendar(date("n"),date("Y"),$conn,"month","","schedule",$id); ?>
            </div>
          </div> 
        <?php
          }
        ?>  
        </div>
      </div> <!-- row -->

<?php
  }
  } else {
      $q = "SELECT * 
        FROM orders 
        JOIN parts ON part_id = order_part_id
        JOIN quotes ON quote_id = part_quote_id
        JOIN clients ON client_id = quote_client_id
        LEFT OUTER JOIN schedule ON sched_order_id = order_id
        -- WHERE IFNULL(sched_endtime, '2100-01-01') > NOW()
        WHERE order_isshipped < 1
        ORDER BY order_deliverydate DESC";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Orders <button class="btn-sm btn btn-primary ml-auto float-right" data-toggle="modal" data-target="#addorder">Add Order</button></div>
          
          <table class="table table-striped tableborder table-condensed sort-table">
            <thead>
              <tr><th>WO Number</th><th>Part Number</th><th>Customer PO</th><th>Customer</th><th>WO Due Date</th><th>Status</th><th>Shipment ID</th><th>Shipped</th><th>Folder Status</th><th></th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $shipped = $row['order_isshipped']==1?'Yes':'No';
                    echo '<tr data-id="'.$row['order_id'].'" data-table="orders">
                      <td>' . $row['order_wonumber'] . '</td>
                      <td>' . $row['part_number'] . '</td>
                      <td>' . $row['order_ponumber'] . '</td>
                      <td>' . $row['client_customername'] . '</td>
                      <td>'.date("n/j/Y", strtotime($row['order_deliverydate'])).'</td>
                      <td>' . getOrderStatus($row['order_id'],$row['sched_id'],$conn) .'</td>
                      <td><input type="text" name="order_shipmentid" value="' . $row['order_shipmentid'] .'" placeholder="Shipment ID" class="form-control form-control-sm edit-order-item-text" autocomplete="off"></td>
                      <td>
                        <div class="custom-control custom-checkbox">
                          <input type="checkbox" class="custom-control-input edit-order-item-check" name="order_isshipped" value="' . $row['order_shipmentid'] .'" id="customCheck_'.$row['order_id'].'">
                          <label class="custom-control-label" for="customCheck_'.$row['order_id'].'" data-toggle="tooltip" data-placement="right" title="Mark Shipped"></label>
                        </div>
                      </td>
                      <td>' . $row['order_wofolderstatus'] .'</td>
                      <td class="text-right">';
                    if($_SESSION['user']['user_ut_id'] == 1 && nullDate(@$row['sched_endtime'],'n/j/Y','') == '' || @$row['sched_starttime'] > date("Y-m-d")) {
                      echo '<i class="fas fa-trash noborder delete" data-type="orders" data-id="'.$row['order_id'].'" data-table="orders" data-name="" style="color:#dc3545;font-size:1rem;" data-toggle="tooltip" data-placement="bottom" title="Delete"></i>';
                    }
                    echo '<a href="' . $GLOBALS['base_url'] .'orders/edit/' . $row['order_id'] . '" target="_blank"><i class="far fa-edit noborder" data-toggle="tooltip" data-placement="bottom" title="Edit" style="font-size:1rem;color:#333;"></i></a> 
                      <a href="' . $GLOBALS['base_url'] .'orders/view/' . $row['order_id'] . '" target="_blank"><i class="far fa-external-link noborder" data-toggle="tooltip" data-placement="bottom" title="View" style="font-size:1rem;color:#333;"></i></a>';
                    echo '</td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>

      </div>


<div class="modal fade" id="addorder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="add_order" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Order</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="client_id" value="">
            <input type="hidden" name="die_id" value="">
            <input type="hidden" name="material_id" value="">
<!--
            <div class="row py-2 bb-light">
              <div class="col-12">
                <label>Add order for:</label>
                <select name="order-type" class="form-control ml-4">
                  <option value="IP">Itasca Plastics</option>
                  <option value="WP">Wall Protex</option>
                </select>
              </div>
            </div>
-->
            <div class="order-type row collapse show my-3" data-type="IP">
              <div class="col-12 p-relative row my-1">
                <div class="col-6">Customer</div> <div class="col-6"><input type="text" name="client_customername" class="form-control" placeholder="Customer Name" id="customer_auto" autocomplete="off"></div>
                <div class="col-12">
                  <div id="cust_results" class="srch_results"></div>
                </div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">Die</div> <div class="col-6"><input type="text" name="die_number" class="form-control" placeholder="Die Number" id="dies_auto" autocomplete="off"></div>
                <div class="col-12">
                  <div id="die_results" class="srch_results"></div>
                </div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">Length</div> <div class="col-6"><input type="text" name="part_length" class="form-control" placeholder="Length" autocomplete="off"></div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">Quantity</div> <div class="col-6"><input type="text" name="order_quantity" class="form-control" placeholder="Quantity" autocomplete="off"></div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">WO Due Date</div> <div class="col-6"><input type="text" name="order_deliverydate" class="form-control datepicker" placeholder="Delivery Date" autocomplete="off"></div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">WO Number</div> <div class="col-6"><input type="text" name="order_wonumber" class="form-control" placeholder="WO Number" autocomplete="off"></div>
              </div>
              <div class="col-12 p-relative row my-1">
                <div class="col-6">Approx Run Time</div> <div class="col-6"><input type="text" name="order_hours" class="form-control" placeholder="Approx Run" autocomplete="off"></div>
              </div>
              <div class="col-12 p-relative row my-1 material-row">
                <div class="col-6">Material</div> 
                <div class="col-6">
                  <input type="text" name="material_name" class="form-control material_auto" placeholder="Material" autocomplete="off">
                </div>
                <div class="col-12">
                  <div id="" class="srch_results material_results"></div>
                </div>
              </div>

              <div class="col-12 p-relative row my-1">
                <div class="col-12 small text-right">
                  <a href="#" class="add-order-material">Add Material</a>
                </div>
              </div>

              <div class="col-12 p-relative row my-1">
                <div class="col-12">Notes</div> <div class="col-12"><textarea name="quote_description" class="form-control w-100" rows="6" placeholder="Notes / Instructions"></textarea></div>
              </div>

            </div>

            <div class="order-type row collapse my-3" data-type="WP">
              <div class="col-12">
                Wall Protex form
              </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>



<?php

/*
  1.  select WP/IP

  if IP:
    quotes: 
      x- customer
      x- die
      x- description / notes

    quotematerials:
      - select from drop down as many
      x- all instructions in notes fields


    parts:
      x- length

    orders:
      x- quantity
      x- delivery date
      x- WO numbers
      x- hours


  if WP:
    quotes:
      - client?
      - name
      - description

    project?
      - 

*/


  }
?>


<div class="modal" id="scheduleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Schedule Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary saveschedequip">Save</button>
        <button type="button" class="btn btn-secondary cancelschedequip">Cancel</button>
      </div>
    </div>
  </div>
</div>


<?php
  include_once('./includes/footer.php');
?>



