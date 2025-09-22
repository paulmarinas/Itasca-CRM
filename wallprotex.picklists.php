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

              $quotevalue = getQuoteTotals($row['wpq_id'],$conn);
              $subtotal = $quotevalue['subtotal'];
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
              <tr><td>Shipping Cost</td><td>$<?= number_format($row['wpq_shipping'],2);?></td></tr>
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
              <tr><td>Customer Name</td><td><?= $cust['client_customername'];?></td></tr>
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
          <tr><th>Series</th><th>Code</th><th>Name</th><th>Source</th><th>Unit of <br>Measure</th><th>Quantity</th><th>With Discount</th></tr>
          <?php
            // get all product items

            $q = "SELECT DISTINCT GROUP_CONCAT(DISTINCT qi1.wpqi_id SEPARATOR ',') AS wpqiid, qi2.wpqi_quantity,
                 GROUP_CONCAT(DISTINCT qi1.wpqi_refid SEPARATOR ',') AS refid, GROUP_CONCAT(qi2.wpqi_refid SEPARATOR ',') AS subkit,a.wpka_quantity, a2.wpka_quantity AS mult, wppl_id, qi1.wpqi_wpk_id, wp_id, wp_name, wppl_lengthtype, wppl_name, GROUP_CONCAT(DISTINCT qi1.wpqi_quantity SEPARATOR ',') AS qty, 
                wppl_source, IFNULL(IFNULL(l1.wpl_code, l.wpl_code),'000000') AS length, wpc_code, qi1.wpqi_wpc_id,
                 IFNULL(wph_code,'NF') AS wph_code, wpppl_verifydate, wpppl_okdate, wpppl_estdeliverydate,GROUP_CONCAT(wpppl_id SEPARATOR ',') AS wpppl_id, wpcat_code, wpcat2_code, wpcat3_code, wpw_code, wppl_name, wppl_source,
                 v.user_first AS vfirst, v.user_last AS vlast, o.user_first AS ofirst, o.user_last AS olast, p.user_first AS pfirst, p.user_last AS plast, wppl_lengthtype, wpppl_verifiedby, wpppl_okby, wpppl_verifydate, wpppl_okdate, wpppl_estdeliverydate, wpppl_pickedby, wpppl_pickdate, wpppl_shipdate, qi1.wpqi_wppl_id, wppl_lengthtype, wppl_markup, wppl_cost, wpq_discount, a.wpka_id, wpq_client_id, wppl_maxdiscount
              FROM wp_project_picklist 
              JOIN wp_projects ON wpp_id = wpppl_wpp_id 
              JOIN wp_quotes ON wpq_id = wpp_wpq_id 
              JOIN wp_quote_items qi1 ON qi1.wpqi_wpq_id = wpq_id 
               AND wpqi_id = wpppl_wpqi_id 
              JOIN wp_productlines ON wppl_id = qi1.wpqi_wppl_id 
              JOIN wp_series ON wp_id = wppl_wp_id 
              LEFT OUTER JOIN wp_kit_assign a ON a.wpka_wpk_id = qi1.wpqi_wpk_id 
               AND a.wpka_wppl_id = wppl_id 
              LEFT OUTER JOIN wp_kit_assign a2 ON a2.wpka_wpk_id2 = qi1.wpqi_wpk_id
                AND wpqi_refid > 0
              LEFT OUTER JOIN wp_quote_items qi2 ON qi2.wpqi_id = qi1.wpqi_refid
              LEFT OUTER JOIN wp_lengths l1 ON l1.wpl_id = qi1.wpqi_wpl_id 
              LEFT OUTER JOIN wp_lengths l ON l.wpl_id = a.wpka_wpl_id 
              LEFT OUTER JOIN wp_colors ON wpc_id = qi1.wpqi_wpc_id 
              LEFT OUTER JOIN wp_hardware ON wph_id = qi1.wpqi_wph_id 
              LEFT OUTER JOIN users v ON v.user_id = wpppl_verifiedby 
              LEFT OUTER JOIN users o ON o.user_id = wpppl_okby 
              LEFT OUTER JOIN users p ON p.user_id = wpppl_pickedby 
              LEFT OUTER JOIN wp_productlines_detail ON wppl_id = wppld_wppl_id 
              LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id 
              LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id 
              LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id 
              LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id 
              WHERE wpp_id = $id
              AND wpq_deletedate IS NULL 
              AND qi1.wpqi_quantity > 0 
              GROUP BY wppl_id, length, wpppl_verifydate, wpppl_okdate, wpppl_estdeliverydate, qi1.wpqi_wpc_id
              ORDER BY wp_name, wppl_source, wppl_id";
//echo $q;
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row2 = mysqli_fetch_assoc($r)) {
                $discount = $row2['wpq_discount'];
                $unit = $row2['wppl_lengthtype']==1?"Foot":"Piece";
                
                $length = getLengthValue($row2['wpqi_wppl_id'],$conn,0,$row2['wpka_id']);

                $mult = $row2['mult']==''?1:$row2['mult'];
                $quantities = explode(",", $row2['qty']);
                $wpqi_id = explode(",", $row2['refid']);
                $subkit = explode(",", $row2['subkit']);
//print_r($quantities);
                $qty = 0;
                foreach ($wpqi_id as $k => $v) {
//echo '<br>' . $v.' - ' .$quantities[$k] . ' - ' . $subkit[$k] . '<br>';
                  if($v>0) {
                    if(@$subkit[$k]>0) {

                      if(@$quantities[$k]=='') {
                        $quantities[$k]=1;
                      }
    
                      $qty = $qty + $quantities[$k]*$mult;
                    } else {
                      $qty = $qty + @$quantities[$k];
                    }
                  } else {
                    $qty=1;
                  }

/*
                $wpqiid = explode(",", $row2['wpqiid']);

                foreach ($wpqiid as $k2 => $v2) {
                  $q = "SELECT *
                    FROM wp_quotes
                    JOIN wp_quote_items ON wpqi_wpq_id = wpq_id
                    WHERE wpqi_id = $v2";

*/
                  $q = "SELECT *
                    FROM wp_quotes
                    JOIN wp_quote_items ON wpqi_wpq_id = wpq_id
                    WHERE wpqi_id = {$row2['wpqiid']}";


//  echo $q.'<br>';
                  $rr = mysqli_query($conn,$q);

                  $row3 = mysqli_fetch_assoc($rr);

                  $unit = $row2['wppl_lengthtype']==1?"Foot":"Piece";
                  $calcdiscount = getDiscount($row3['wpq_client_id'],$row2['wp_id'],$row2['wppl_id'],'',$conn);
                  $markup = $row2['wppl_markup']>0 && get_cost($row2['wppl_cost'], $row2['wpcat2_code'], $row2['wppl_weight'], $conn)>0?number_format((1+$row2['wppl_markup']/100) * get_cost($row2['wppl_cost'], $row2['wpcat2_code'], $row2['wppl_weight'], $conn),2):get_cost($row2['wppl_cost'], $row2['wpcat2_code'], $row2['wppl_weight'], $conn);
                  $discount = $calcdiscount==''?$markup:$calcdiscount;

                  if($unit=='Foot') {
                    $retailsub = $markup*$qty;
                    $sub = $discount*$qty;
                    $basesub = get_cost($row2['wppl_cost'], $row2['wpcat2_code'], $row2['wppl_weight'], $conn)*$row3['wpqi_quantity'];
                  } else {
                    $retailsub = $markup*$qty*$length;
                    $sub = $discount*$qty*$length;
                    $basesub = get_cost($row2['wppl_cost'], $row2['wpcat2_code'], $row2['wppl_weight'], $conn)*$row3['wpqi_quantity']*$length;
                  }

                  $discount_per = $sub / $subtotal * $totaldiscount;

                  $lineitem_sub = ($sub - $discount_per) / $qty;

                  $grandtot = $grandtot + $sub;

//                  }


                }


                echo '<tr data-table="wp_quote_items-prod">
                  <td>' . $row2['wp_name'] . '</td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $row2['wppl_id'] . '" target="_blank">' . $row2['wpcat_code'] . '-' . $row2['wpcat2_code'] . '-' . $row2['wpcat3_code'] . '-' . $row2['wpw_code'] . '</a>-' 
                  . @$row2['length'] . '-' . @$row2['wpc_code'] . '-' . strtoupper(@$row2['wph_code']) . '</td><td>' . $row2['wppl_name'] . '</td><td>' . $row2['wppl_source'] . '</td><td>' . $unit . '</td>
                  <td><span class="qty">' . $qty . '</span></td>  
                  <td>$' . number_format($lineitem_sub,2) . '</td>
                  </tr>';

              }
            }
            echo '<tr><td colspan=7>Total: ' . number_format($grandtot+$row['wpq_shipping']-$totaldiscount,2) . '</td></tr></table>';
            ?>
          </form>

<?php
    }
?>

<?php
  include_once('./includes/footer.php');
?>
