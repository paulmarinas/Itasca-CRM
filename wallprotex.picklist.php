<?php
  $page_set='wallprotex.projects';
  include_once('./includes/header.php');

?>

  <?php
    if(isset($GLOBALS['action']) && $GLOBALS['action']!='') {
  ?>
    <div class="row">
      <div class="col-md-12">
        <form name="wp-quotes-customer" id="wp-quotes-customer" action="" method="POST">
        <input type="hidden" name="wpp_id" value="<?=$id;?>">
        <div class="boxheader">Wallprotex Project</div>
      </div>        
    </div>
    <div class="row">
      <div class="col-md-4">
            <?php
              if($GLOBALS['action']!='add') {
                $q = "SELECT * 
                  FROM clients 
                  JOIN wp_quotes ON wpq_client_id = client_id
                  JOIN wp_projects ON wpp_wpq_id = wpq_id
                  WHERE wpp_id = $id";
                $r = mysqli_query($conn,$q);
                $cust = mysqli_fetch_assoc($r);
              }

              $q = "SELECT * 
                FROM wp_projects 
                JOIN wp_quotes ON wpq_id = wpp_wpq_id 
                LEFT OUTER JOIN users ON user_id = wpq_user_id
                WHERE wpp_id = $id";
              $r = mysqli_query($conn,$q);
              $row = mysqli_fetch_assoc($r);
              $shipping = $row['wpq_shipping']+$row['wpq_additionalshipping']+$row['wpq_freight'];
              $labor = $row['wpq_labor'];
              $handling = @$row['wpq_handling_ah_amt']+@$row['wpq_handling_lp_amt']+@$row['wpq_handling_lp_res_amt'];
              $quotevalue = getQuoteTotals($row['wpq_id'],$conn);
              $subtotal = $quotevalue['subtotal'];
              $percentagediscount = $row['wpq_discount'];
              $totaldiscount = $subtotal*@$row['wpq_discount']/100;
              $grandtot = 0;
//echo $discount;
//print_r($quotevalue);
            ?>


          <div class="quote-title">Shipping Info <?php if($GLOBALS['action']=='edit') {?><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="shippingcheck" class="copycustomer"> Use Customer</label><?php } ?></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <tr><td>Shipping Address 1</td><td><?= data_val('wpp_shipping_address1',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='Address 1',$extras='autofocus data-client="' . $cust['client_addressline1'] . '"','');?></td></tr>
              <tr><td>Shipping Address 2</td><td><?= data_val('wpp_shipping_address2',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='Address 2',$extras=' data-client="' . $cust['client_addressline2'] . '"','');?></td></tr>
              <tr><td>Shipping City</td><td><?= data_val('wpp_shipping_city',@$row,@$cust_type,true,'',20,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='City',$extras='data-client="' . $cust['client_city'] . '"','');?></td></tr>
              <tr><td>Shipping State</td> 
                <td><?= data_val('wpp_shipping_state',@$row,$state_list,true,'',20,$class='form-control input-sm customercopyfield shippingcheckfield',$cssid='',$placeholder='State',$extras=' data-client="' . $cust['client_state'] . '"','');?>
                </td>
              </tr>
              <tr><td>Shipping Zip</td><td><?= data_val('wpp_shipping_zip',@$row,'',true,'',10,$class='form-control input-sm customercopyfield shippingcheckfield',$cssid='',$placeholder='Zip',$extras=' data-client="' . $cust['client_zipcode'] . '"','');?></td></tr>
              <tr><td>Shipping Cost</td><td>$<?= number_format($row['wpq_shipping']+$row['wpq_additionalshipping']+$row['wpq_freight']+$row['wpq_handling_ah_amt']+$row['wpq_handling_lp_amt']+$row['wpq_handling_lp_res_amt'],2);?></td></tr>
            </tbody>
          </table>

          <div class="quote-title">Billing Info <?php if($GLOBALS['action']=='edit') {?><div style="float:right;"><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="billingcheck" class="copyshipping"> Same As Shipping</label>
            <br><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="billingcheck" class="copycustomer"> Use Customer</label></div><?php } ?></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <tr><td>Billing Address 1</td><td><?= data_val('wpp_billing_address1',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='Address 1',$extras='autofocus data-client="' . $cust['client_addressline1'] . '"','');?></td></tr>
              <tr><td>Billing Address 2</td><td><?= data_val('wpp_billing_address2',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='Address 2',$extras=' data-client="' . $cust['client_addressline2'] . '"','');?></td></tr>
              <tr><td>Billing City</td><td><?= data_val('wpp_billing_city',@$row,@$cust_type,true,'',20,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='City',$extras='data-client="' . $cust['client_city'] . '"','');?></td></tr>
              <tr><td>Billing State</td>
                <td><?= data_val('wpp_billing_state',@$row,$state_list,true,'',20,$class='form-control input-sm  customercopyfield billingcheckfield',$cssid='',$placeholder='State',$extras=' data-client="' . $cust['client_state'] . '"','');?>
                </td>
              </tr>
              <tr><td>Billing Zip</td><td><?= data_val('wpp_billing_zip',@$row,'',true,'',10,$class='form-control input-sm  customercopyfield billingcheckfield',$cssid='',$placeholder='Zip',$extras=' data-client="' . $cust['client_zipcode'] . '"','');?></td></tr>
            </tbody>
          </table>
      </div>
      <div class="col-md-8">
          <div class="quote-title"><a href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/view/<?=$row['wpq_id'];?>" target="_blank">Quote Info</a></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <?php 
                $ddate = nullDate($row['wpq_deliverydate'],'n/j/Y','Not Set');
                if($GLOBALS['action']=='view') {
                  $sdate = nullDate($row['wpp_shipdate'],'n/j/Y','Not Set');
                  $cdate = nullDate($row['wpp_completedate'],'n/j/Y','Not Set');
                } else {
                  if($row['wpp_shipdate']==0) {
                    $d = "";
                  } else {
                  }
                  $d = nullDate($row['wpp_shipdate'],'n/j/Y');
                  $c = nullDate($row['wpp_completedate'],'n/j/Y');
                  $sdate = '<input type="text" name="wpp_shipdate" class="form-control input-sm datepicker" placeholder="Ship Date" value="' .$d.'">';
                  $cdate = '<input type="text" name="wpp_completedate" class="form-control input-sm datepicker" placeholder="Complete Date" value="' .$c.'">';
                }
              ?>
              <tr><td width="130">Customer Name</td><td><a href="<?=$GLOBALS['base_url'];?>customers/view/<?=$cust['client_id'];?>" target="_blank"><?= $cust['client_customername'];?></a></td></tr>
              <tr><td>Customer Number</td><td><?= $cust['client_customerno'];?></td></tr>
              <tr><td>Project Name</td><td><?= $row['wpq_name'];?></td></tr>
              <tr><td>Description</td><td><?= $row['wpq_description'];?></td></tr>
              <tr><td>Project Number</td><td><?= $row['wpq_number'];?></td></tr>
              <tr><td>Project City</td><td><?= $row['wpq_city'];?></td></tr>
              <tr><td>Project State</td><td><?= $row['wpq_state'];?></td></tr>
              <tr><td>Project Zip</td><td><?= $row['wpq_zip'];?></td></tr>
              <tr><td>Notes</td><td><?= $row['wpq_notes'];?></td></tr>
              <tr><td>Account Manager</td><td><?= $row['user_first'] . ' ' . $row['user_last'];?></td></tr>
              <tr><td>Delivery Date</td><td><?= $ddate; ?></td></tr>
              <!-- <tr><td>Ship Date</td><td><?= $sdate;?></td></tr> -->
              <tr><td>Complete Date</td><td><?= $cdate;?></td></tr>
            </tbody>
          </table>
        </div>
      </form>
      </div>

      <div class="col-md-12">
          <div class="quote-title">Pick List</div>
          <form name="wp-items" id="wp-items-form">
          <input type="hidden" name="wpq_id" value="<?=$id;?>">
          <table class="table table-condensed table-striped tableborder" data-id="<?=$id;?>">
          <tr><th>Series</th><th>Code</th><th>Name</th><th>Color</th><th>Source</th><th>Unit of <br>Measure</th><th>Quantity</th><th>Per Piece</th><th>Subtotal</th><th>With Discount</th><th>With Discount Sub</th></tr>
          <?php

            $quote = getQuoteArray($cust['wpq_id'],$conn,$id);
            $pl = getQuoteDistinctItems($quote['picklist']);
//echo '<br>-----------------------------------------<br>';
//print_r($pl);
            foreach ($pl as $key => $row) {
              $wppl_source[$key]  = $row['wppl_source'];
              $wp_name[$key] = $row['wp_name'];
              $wp_sort[$key] = $row['wp_sort'];
              $wppl_id[$key] = $row['wppl_id'];
            }

            array_multisort($wp_sort, SORT_ASC, $wppl_source, SORT_ASC, $pl);

if($id == 2631) {
  //print_r($quote['picklist']);
  //print_r($pl);
}
            $minimum = array();
            foreach ($pl as $k => $v) {
              if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
                $minimum[] = array("wppl_id"=>$v['wppl_id'], "wppl_minimum" => $v['wppl_minimum'], 'minimumcompare'=>$v['minimumcompare'],'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2);
              }
/*
              if($v['code']=='') {
                $grandtot = $grandtot + ($v['wpqi_cost']*$v['wpqi_quantity']);
                continue;
              }
*/
              if($v['unit']=='Foot') {
                $sub = $v['discount'];
              } else {
//                $sub = @$v['discount']*$v['length'];
              }
              if($v['wpqi_wpk_id']==0) {
                $sub = @$v['discount']*$v['length'];
              } else {
                $sub = $v['discount'];
              }
              $discount_per = $sub / $subtotal * $totaldiscount;

              $lineitem_sub = ($sub - $discount_per);
              $lineitem_sub = $sub - $sub*$percentagediscount/100;

              $grandtot = $grandtot + ($sub*$v['quote_quantity']);

              $dispqty = ceil(round($v['quote_quantity'],2));

              echo '<tr data-table="wp_quote_items-prod">
                <td>' . $v['wp_name'] . '</td>
                <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $v['wppl_id'] . '" target="_blank">' . $v['wpcat_code'] . '-' . $v['wpcat2_code'] . '-' . $v['wpcat3_code'] . '-' . $v['wpw_code'] . '</a>-'
                . @$v['length_code'] . '-' . @$v['wpc_code'] . '-' . strtoupper(@$v['wph_code']) . '</td><td>' . $v['wppl_name'] . '</td><td>' . $v['wpc_name'] . '</td><td>' . $v['wppl_source'] . '</td><td>' . $v['unit'] . '</td>
                <td><span class="qty">' . $dispqty . '</span></td>
                <td>$' . number_format($sub,2) . '</td>
                <td>$' . number_format($dispqty*$sub,2) . '</td>
                <td>$' . number_format($lineitem_sub,2) . '</td>
                <td>$' . number_format($lineitem_sub*$dispqty,2) . '</td>
                </tr>';
            }
//echo $grandtot.' - '.$shipping.' - '.$totaldiscount;
            $min = 0;
            foreach (@$minimum as $kk => $vv) {
              $min = $min + $vv['charge'];
            }
            echo '<tr><td colspan=11>Total: $' . number_format($grandtot+$shipping-$totaldiscount+$labor+$handling+$min,2) . '</td></tr></table>';
            ?>
          </form>

<?php


    }
?>

<?php
  include_once('./includes/footer.php');
?>
