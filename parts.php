<?php
  /**
   * I think this entire page isn't accessed anywhere? Go to "part.php" instead.
   */

  include_once('./includes/header.php');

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
    if($r===true) {
//      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}parts/view/$id';</script>";
    } else {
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
        WHERE part_id = {$GLOBALS['id']} 
        AND part_deletedate IS NULL";
      $r = mysqli_query($conn,$q);
      $part = mysqli_fetch_assoc($r);

      $q = "SELECT * FROM orders WHERE order_part_id = $id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $orders = array();
        while($order = mysqli_fetch_assoc($r)) {
          $orders[] = $order;
        }
      }
    }
?>

    <div class="row">
      <div class="col-md-7">
        <div class="boxheader"><?= ucfirst(strtolower($GLOBALS['action']));?> Part <?= $GLOBALS['id']>0?$GLOBALS['id']:''; ?></div>
        <form method="POST" id="partform">
          <input type="hidden" name="part_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>Quote No</td><td>
                <a href="<?= $GLOBALS['base_url'];?>quotes/view/<?= $part['quote_id']; ?>"><?= $part['quote_id']; ?></a>
              </td></tr>
              <tr><td>Customer</td><td>
                <a href="<?= $GLOBALS['base_url'];?>customers/view/<?= $part['client_id']; ?>"><?= $part['client_customername']; ?></a>
              </td></tr>
              <tr><td>Length</td><td>
                <?= floatval($part['part_length']); ?>
              </td></tr>
              <tr><td>Description</td><td>
                <?= $part['quote_description']; ?>
              </td></tr>
              <tr><td>Die No</td><td>
                <a href="<?= $GLOBALS['base_url'];?>dies/view/<?= $part['die_id']; ?>"><?= $part['die_number']; ?></a>
              </td></tr>


              <tr><td>Part No</td><td>
                <?= data_val('part_number',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Part Number',$extras='required','');?>
              </td></tr>

              <tr><td>Cust Drawing No</td><td>
                <?= data_val('part_custdrawingno',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer Drawing No',$extras='','');?>
              </td></tr>

              <tr><td>Cust Part No</td><td>
                <?= data_val('part_custpartno',@$part,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer Part Number',$extras='','');?>
              </td></tr>

            </tbody>
          </table>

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
                      if($row['ItemCodeDesc']=='') {
                        $partdesc = '<b>No Material Selected!</b>';
                      } else {
                        $partdesc = $row['ItemCode'] . ' - ' . $row['ItemCodeDesc'];
                      }
                      echo '<table class="table table-striped tableborder table-condensed">';
                      if(stristr($partdesc, "No Material")) {
                        echo '<tr><td width=85%>Quote: ' . $row[$tid.'_description'] . '</td><td align="right">$' . $row[$qcost] . '</td></tr>';
                      }
                      echo '<tr><td>Material: ' . $partdesc . '</td><td align="right">$' . @$row['pd_price'] . '</td></tr>
                        <tr><td colspan=2>Notes: ' . $row['pd_notes'] . '</td></tr>';
                      if($row['pd_price']!= $row['currprice'] && $row['currprice']!='') {
                        $dir = $row['pd_price']>$row['currprice']?'decrease':'increase';
                        $color = $row['pd_price']>$row['currprice']?'#008e03':'#ce0000';

                        echo '<tr><td colspan=2><h5><span style="color:' . $color . ';">Note: The price of this material last changed on ' . date("n/j/Y", strtotime($row['pricedate'])) . '.<br>The price is now $' . $row['currprice'] . '
                          which is a ' . number_format(abs((($row['currprice']-$row['pd_price'])/$row['pd_price']*100)),2) . '% ' . $dir . '.</h5></td></tr>';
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
                      <tr><td><input type="text" class="form-control input-sm material_auto req" name="material" placeholder="Choose Material" size=40 value="' . htmlspecialchars(@$row['ItemCodeDesc']) . '">
                        <div class="srch_results material_results"></div></td><td><input name="cost[]" type="text" class="form-control input-sm req" placeholder="Cost" size=8 value="' . @$row['pd_price'] . '"></td></tr>
                      <tr><td colspan=2><textarea class="form-control input-sm fulltext" placeholder="Notes" name="description[]">' . @$row['pd_notes'] . '</textarea></td></tr>';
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
    echo '<input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'parts/\'">';
  } elseif($GLOBALS['action']=='edit') {
    echo '<input class="btn btn-primary btn-sm savepart" type="button" value="Save" data-id="'.$GLOBALS['id'].'"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'parts/view/' . $GLOBALS['id'] . '\'">';
  } else {
    echo '<input class="btn btn-primary btn-sm" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'parts/edit/' . $GLOBALS['id'] . '\'">';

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
          if(sizeof(@$orders)>0) {
            foreach ($orders as $k => $v) {
              // get status here (unscheduled, scheduled (with est completion date, line #), completed)
              echo '<tr><td>'.$v['order_wonumber'].'</td><td>' . $v['order_quantity'] . '</td><td>' . nullDate($v['order_deliverydate'],'n/j/Y').'</td><td>' . getOrderStatus($v['order_id'],$conn) . '</td></tr>';  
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

        echo '<div id="createorder" class="modal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Create Order</h4>
              </div>
              <form method="POST" action="" id="createorderfrm">
                <input type="hidden" name="part_id" value="'.$id.'">
                <div class="modal-body">
                <table class="table tableborder table-condensed">
                  <tr><td>Delivery Date:</td><td><input type="text" class="form-control input-xs datepicker req" value="" name="order_deliverydate"></td></tr>
                  <tr><td>Quantity:</td><td><input type="text" class="form-control input-xs req" value="" name="order_quantity"></td></tr>
                  <tr><td>WO Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_wonumber"></td></tr>
                  <tr><td>PO Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_ponumber"></td></tr>
                  <tr><td>Sales Order Number:</td><td><input type="text" class="form-control input-xs req" value="" name="order_salesordernumber"></td></tr>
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
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'parts/view/' . $row['part_id'] . '\'" data-id="' .$row['part_id'].'" data-name="part" data-table="parts">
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



