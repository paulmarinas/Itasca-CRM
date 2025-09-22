<?php
  $page_set='wallprotex.quotes';
  include_once('./includes/header.php');

  if(isset($_GET['t']) && $_GET['t'] == 'updatevalue') {
    updateQuoteValue($id,$conn);
  }

  if(isset($_GET['shipping'])) {
    $q = "UPDATE wp_quotes SET wpq_shippingarray = '' WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/quotes/view/$id';</script>";
  }

  if(isset($_GET['create']) && $_GET['create'] == 'lead') {
    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);

    $quote = mysqli_fetch_assoc($r);

    $q = "INSERT INTO wp_leads (leads_stage_id, leads_owner_id, leads_wpq_id, leads_updatedate, leads_updatedby, leads_source) SELECT 4,{$quote['wpq_client_id']}, $id, NOW(),{$_SESSION['user']['user_id']}, 'manual'";
    $r = mysqli_query($conn,$q);

    $lead_id = mysqli_insert_id($conn);
    echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/leads/view/$lead_id';</script>";
  }

  if(isset($_POST['ship'])) {
    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    $rr = mysqli_fetch_assoc($r);
    $ship = json_decode($rr['wpq_shippingarray']);
    
    if($_POST['ship']!='') {
      foreach ($ship as $k => $v) {
        if($v->name == $_POST['ship']) {
          $val = $v->rate;
        }
      }
    } else {
      $val = 0;
    }


    $q = "UPDATE wp_quotes SET wpq_shippingtype = '{$_POST['ship']}', wpq_shipping = $val WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/quotes/view/$id';</script>";
    }
  }

  if(isset($_POST['update']) && $_POST['update']=="true") {
    $q = "SELECT * FROM wp_quotes WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    $wpq = mysqli_fetch_assoc($r);
    $disc = number_format($wpq['wpq_additionaldiscount'] + $_POST['disc'],2);

    $q = "INSERT INTO wp_quotes (wpq_refid, wpq_client_id, wpq_name, wpq_number, wpq_notes, wpq_address, wpq_city, wpq_state, wpq_zip, wpq_country, wpq_deliverydate, wpq_user_id, wpq_cc_id, wpq_taxed, wpq_shipping, wpq_discount, wpq_itemize, wpq_retaileach, wpq_discounteach, wpq_retailtotal, wpq_discounttotal, wpq_additionaldiscount, wpq_quotedate, wpq_createdate, wpq_createdby)
      SELECT $id, wpq_client_id, wpq_name, wpq_number, wpq_notes, wpq_address, wpq_city, wpq_state, wpq_zip, wpq_country, wpq_deliverydate, wpq_user_id, wpq_cc_id, wpq_taxed, wpq_shipping, $disc,
        wpq_itemize, wpq_retaileach, wpq_discounteach, wpq_retailtotal, wpq_discounttotal, wpq_additionaldiscount, wpq_createdate, NOW(), {$_SESSION['user']['user_id']}
      FROM wp_quotes
      WHERE wpq_id = $id";
    $r = mysqli_query($conn,$q);
    $newid = mysqli_insert_id($conn);
//echo $q.'<br>';
    // get all products
    $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
      SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wppl_cost, wppl_markup, wpqi_notes
      FROM wp_quote_items
      JOIN wp_productlines ON wppl_id = wpqi_wppl_id
      WHERE wpqi_wpq_id = $id
      AND wpqi_wppl_id > 0
      AND wpqi_refid = 0";
    $r = mysqli_query($conn,$q);
//echo $q.'<br>';

    // get kits
    $q = "SELECT * FROM wp_quote_items WHERE wpqi_wppl_id = 0 AND wpqi_refid = 0 AND wpqi_wpq_id = $id";
//echo $q.'<br>';

    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        // insert new kit record
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
          SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, 0, 0, wpqi_notes
          FROM wp_quote_items
          WHERE wpqi_id = {$row['wpqi_id']}";
        $rr = mysqli_query($conn,$q);
        $newrefid = mysqli_insert_id($conn);
//echo $q.'<br>';

        // get products in kit
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
          SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, $newrefid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wppl_cost, wppl_markup, wpqi_notes
          FROM wp_quote_items 
          JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id
            AND wpka_wppl_id = wpqi_wppl_id
          JOIN wp_productlines ON wppl_id = wpqi_wppl_id
          WHERE wpqi_wpq_id = $id
          AND wpqi_refid = {$row['wpqi_id']}";
        $rr = mysqli_query($conn,$q);
//echo $q.'<br>';

        // get kits within the kit
        $q = "SELECT * FROM wp_quote_items WHERE wpqi_wppl_id = 0 AND wpqi_refid = {$row['wpqi_id']} AND wpqi_wpq_id = $id";
        $r2 = mysqli_query($conn,$q);
//echo $q.'<br>';
        if(mysqli_num_rows($r2)>0) {
          while($row2 = mysqli_fetch_assoc($r2)) {

            $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
              SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, $newrefid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, 0, 0, wpqi_notes
              FROM wp_quote_items 
              WHERE wpqi_wpq_id = $id
              AND wpqi_id = {$row2['wpqi_id']}";
            $rrr = mysqli_query($conn,$q);
            $newrefid_kit = mysqli_insert_id($conn);
//echo $q.'<br>';

            // get the products within the kit within the kit
            $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
              SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, $newrefid_kit, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wppl_cost, wppl_markup, wpqi_notes
              FROM wp_quote_items 
              JOIN wp_kit_assign ON wpka_wpk_id = wpqi_wpk_id
                AND wpka_wppl_id = wpqi_wppl_id
              JOIN wp_productlines ON wppl_id = wpqi_wppl_id
              WHERE wpqi_wpq_id = $id
              AND wpqi_refid = {$row2['wpqi_id']}";
            $rrr = mysqli_query($conn,$q);
//echo $q.'<br>';

          }
        }




/*
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_cost, wpqi_markup)
          SELECT $newid, wpka_wppl_id, wpka_wpk_id, $newrefid, wpka_quantity, wppl_cost, wppl_markup
          FROM wp_kit_assign
          JOIN wp_productlines ON wppl_id = wpka_wppl_id
          WHERE wpka_wpk_id = {$row['wpqi_wpk_id']}
          AND NOT EXISTS (SELECT *
            FROM wp_quote_items
            WHERE wpqi_refid = {$row['wpqi_id']}
            AND wpqi_wppl_id = wpka_wppl_id)";
        $rr = mysqli_query($conn,$q);
*/


/*
        $q = "INSERT INTO wp_quote_items (wpqi_wpq_id, wpqi_wppl_id, wpqi_wpk_id, wpqi_refid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wpqi_cost, wpqi_markup, wpqi_notes)
          SELECT $newid, wpqi_wppl_id, wpqi_wpk_id, $newrefid, wpqi_quantity, wpqi_wpc_id, wpqi_premium, wpqi_wpl_id, wpqi_wpw_id, wpqi_wph_id, wpqi_sort, wppl_cost, wppl_markup, wpqi_notes
          FROM wp_quote_items
          JOIN wp_productlines ON wppl_id = wpqi_wppl_id
          WHERE wpqi_refid = {$row['wpqi_id']}";
        $rr = mysqli_query($conn,$q);
*/
        updateQuoteValue($id,$conn);
      }
    } 

    echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/quotes/view/$newid';</script>";

  }

  if(isset($_POST['wpq_taxed'])) {
    $q = "UPDATE wp_quotes SET wpq_taxed = {$_POST['wpq_taxed']}, wpq_shipping = {$_POST['wpq_shipping']}, wpq_discount = {$_POST['wpq_discount']} WHERE wpq_id = {$_POST['id']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/quotes/view/$id';</script>";
    }
  }

  if(isset($_POST['newqty'])) {
    $q = "UPDATE wp_quote_items SET wpqi_quantity = {$_POST['newqty']} WHERE wpqi_id = {$_POST['wpqi_id']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/quotes/view/$id';</script>";
    }
  }
?>

  <?php
    if(isset($GLOBALS['action']) && $GLOBALS['action']!='') {
       //updateQuoteValue($id,$conn);
  ?>
    <?php
      if($GLOBALS['action']!='add') {
        /*
          important!
          This is the main query for the wallprotex quote
        */
        $q = "SELECT * 
          FROM clients 
          JOIN wp_quotes ON wpq_client_id = client_id
          LEFT OUTER JOIN clientcontacts ON cc_id = wpq_cc_id
          LEFT OUTER JOIN wp_leads ON leads_wpq_id = wpq_id
          WHERE wpq_id = $id";
        $r = mysqli_query($conn,$q);
        $row = mysqli_fetch_assoc($r);
      }

      $cust_type=array();
      $q = "SELECT * FROM customer_types WHERE ct_deletedate IS NULL ORDER BY ct_name";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $cust_type[$rr['ct_id']] = $rr['ct_name'];
        }
      }

      if($GLOBALS['action']!='add' && @$row['client_id']!='') {

        $clientcontacts=array();
        $q = "SELECT * FROM clientcontacts WHERE cc_client_id = {$row['client_id']} AND cc_deletedate IS NULL ORDER BY cc_contactname";
//echo $q;
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $clientcontacts[$rr['cc_id']] = $rr['cc_contactname'];
          }
        }
      }

    ?>
    <div class="row">
      <div class="col-md-9">
        <div class="boxheader">Wallprotex Quote
          <?php
            if(@$row) {
              $q = "SELECT * FROM wp_projects WHERE wpp_wpq_id = {$row['wpq_id']} AND wpp_deletedate is NULL LIMIT 1";
              $r = mysqli_query($conn,$q);
              $rrow = mysqli_fetch_assoc($r);
              if(mysqli_num_rows($r)>0) {
                echo ' <a href="' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $rrow['wpp_id'] . '" target="_blank"><span style="font-size:.8em;font-weight:normal;">(Project ' . $rrow['wpp_id'] . ')</span></a>';
              }
              
            }

          ?>
          <?php

            if($GLOBALS['action']=='view') {
              echo '<a class="btn btn-primary btn-xs floatright qt-edit-btn" href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/edit/' . $id . '">Edit Quote</a></div>';
            } else {
//              echo '<input type="button" value="Save" class="btn btn-primary btn-xs floatright wp-quote-save" onclick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $id . '\'"></div>';
              echo '<a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $id . '" class="btn btn-primary btn-xs floatright qt-cancel-btn">Cancel</a>&nbsp;<input type="button" value="Save" class="btn btn-primary btn-xs floatright wp-quote-save" style="margin-right:.5rem;"></div>';

            }

            if($GLOBALS['action']=="add" && isset($_GET['client'])) {
              $q = "SELECT * FROM clients WHERE client_id = {$_GET['client']}";
              $r = mysqli_query($conn,$q);
              $row = mysqli_fetch_assoc($r);

              $clientcontacts=array();
              $q = "SELECT * FROM clientcontacts WHERE cc_client_id = {$_GET['client']} AND cc_deletedate IS NULL ORDER BY cc_contactname";
        //echo $q;
              $r = mysqli_query($conn,$q);
              if(mysqli_num_rows($r)>0) {
                while($rr = mysqli_fetch_assoc($r)) {
                  $clientcontacts[$rr['cc_id']] = $rr['cc_contactname'];
                }
              }
            }

          ?>
        <div class="quote-page">


          <div class="quote-title">Customer Info</div>
          <form name="wp-quotes-customer" id="wp-quotes-customer" action="" method="POST" autocomplete="false">
          <input type="hidden" name="client_id" value="<?=@$row['client_id'];?>">
          <input type="hidden" name="wpq_id" value="<?=$id;?>">
          <table class="table table-striped table-condensed">
            <tbody>
              <?php
                if($GLOBALS['action']=="view") {
              ?>
              <tr><td width="130">Customer Name</td><td><a href="<?php echo $GLOBALS['base_url'];?>customers/view/<?php echo $row['client_id'];?>/" target="_blank"><?php echo $row['client_customername'];?></a></td></tr>
              <?php
                } else {
              ?>
                <tr><td width="130">Customer Name</td><td><?= data_val('client_customername',@$row,'',true,'',40,$class='form-control input-sm req',$cssid='customer_auto',$placeholder='Customer Name',$extras='autocomplete="off" autofocus required','');?>
                  <div id="cust_results" class="srch_results"></div></td></tr>
              <?php
                }
              ?>
              <tr><td>Address 1</td><td><?= data_val('client_addressline1',@$row,'',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Address 1',$extras='disabled','');?></td></tr>
              <tr><td>City</td><td><?= data_val('client_city',@$row,'',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='City',$extras='disabled','');?></td></tr>
              <tr><td>Zip Code</td><td><?= data_val('client_zipcode',@$row,'',true,'',10,$class='form-control input-sm ',$cssid='',$placeholder='Zip Code',$extras='','');?></td></tr>
              <tr><td>State</td>
                <td><?= data_val('client_state',@$row,$state_list,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='State',$extras='disabled','');?>
                </td>
              </tr>
<?php /* ?>
              <tr><td>Customer No</td><td><?= data_val('client_customerno',@$row,'',true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='Customer No',$extras='required','');?></td></tr>
              <tr><td>Customer Type</td><td><?= data_val('client_ct_id',@$row,@$cust_type,true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='',$extras='required','');?></td></tr>
              <tr><td>Address 2</td><td><?= data_val('client_addressline2',@$row,'',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Address 2',$extras='','');?></td></tr>
              <tr><td>Address 3</td><td><?= data_val('client_addressline3',@$row,'',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Address 3',$extras='','');?></td></tr>
              <tr><td>Contact</td><td><?= data_val('wpq_cc_id',@$row,getContacts(@$row['client_id'],$conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Contact',$extras='','');?> <?php if($GLOBALS['action']=="view" && $row['wpq_cc_id']!='' && $row['wpq_cc_id']>0) echo ' - Phone: ' .$row['cc_contactphone'] . ' / Email: '.$row['cc_contactemail'];?></td></tr>
              <tr><td>Contact</td><td><?= data_val('wpq_cc_id',@$row,getContacts(@$row['client_id'],$conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Contact',$extras='','');?> <?php if($GLOBALS['action']=="view" && $row['wpq_cc_id']!='' && $row['wpq_cc_id']>0) echo ' - Phone: ' .$row['cc_contactphone'] . ' / Email: '.$row['cc_contactemail'];?></td></tr>
              <tr><td>Website</td><td><?= data_val('client_urladdress',@$row,'url',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Website',$extras='','');?></td></tr>
              <tr><td>Links</td><td><?= data_val('client_link',@$row,'url',true,'',40,$class='form-control input-sm ',$cssid='',$placeholder='Link',$extras='','');?></td></tr>
              <tr><td>WP Discount</td><td><?= data_val('client_discount',@$row,'',true,'',10,$class='form-control input-sm ',$cssid='',$placeholder='Discount',$extras='','');?>%</td></tr>
<?php */ ?>

              <tr><td>Contact</td><td class="clientcontact">
                <?php
                    echo data_val('wpq_cc_id',@$row,@$clientcontacts,true,'',10,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','');

                    if(@$row['wpq_cc_id']!='' && $GLOBALS['action']=='view') {
                      echo ' | <a href="mailto:'.$row['cc_contactemail'].'">'.$row['cc_contactemail'].'</a>';
                    }
                ?>
              </td></tr>


              <tr><td colspan=2></td></tr>
              <tr class="topborder"><td>Project Name</td><td><?= data_val('wpq_name',@$row,'',true,'',40,$class='form-control input-sm req',$cssid='',$placeholder='Project Name',$extras='','');?></td></tr>
              <!-- <tr><td>Description</td><td><?= data_val('wpq_description',@$row,'textarea',true,'',300,$class='form-control input-sm ',$cssid='',$placeholder='Description',$extras='','');?></td></tr> -->
              <tr><td>Project Number</td><td><?= data_val('wpq_number',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project Number',$extras='','');?></td></tr>
              <tr><td>Shipping Address</td><td><?= data_val('wpq_address',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project Address',$extras='','');?></td></tr>
              <tr><td>Shipping City</td><td><?= data_val('wpq_city',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project City',$extras='','');?></td></tr>
              <tr><td>Shipping State</td><td><?= data_val('wpq_state',@$row,$state_list,true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project State',$extras='','');?></td></tr>
              <tr><td>Shipping Zip</td><td><?= data_val('wpq_zip',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project Zip',$extras='','');?></td></tr>
              <tr><td>Shipping Country</td><td><?= data_val('wpq_country',@$row,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Country',$extras='','');?></td></tr>
              <tr><td>Terms & Conditions</td><td><?= data_val('wpq_notes',@$row,'textarea',true,'',300,$class='form-control input-sm ',$cssid='',$placeholder='Project Number',$extras='','');?></td></tr>
              <tr><td>Account Manager</td><td><?= data_val('wpq_user_id',@$row,listUsers(0,$conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Project Number',$extras='','');?></td></tr>
              <tr><td>Ship Date</td><td><?= data_val('wpq_deliverydate',@$row,'date',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Ship Date',$extras='','');?></td></tr>
              <tr><td>Quote Date</td><td><?= data_val('wpq_quotedate',@$row,'date',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Quote Date',$extras='','');?></td></tr>
            </tbody>
          </table>

          </form>
        </div>  <!-- quote-page -->

        <div class="quote-page">
          <div class="quote-title">Quote Items</div>
          <form name="wp-items" id="wp-items-form">
          <input type="hidden" name="wpq_id" value="<?=$id;?>">
          <input type="hidden" name="wpq_id-ref" value="">
          <input type="hidden" name="wpq_name-ref" value="">
          <table class="table table-condensed sortable" data-id="<?=$id;?>">
          <tr class="avoid-sort"><th>Series</th><th width="110">Code</th><th>Name</th><th>Unit of <br>Measure</th><th>Quantity</th><th class="aligncenter">Retail<br>Each</th><!--<th>Min<br>Price</th>--><th class="aligncenter">With<br>Discount</th>
            <th class="aligncenter">Retail<br>Subtotal</th><th class="aligncenter">Discount<br>Subtotal</th><th>Actions</th></tr><tbody>
          <?php
            $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
            $r = mysqli_query($conn,$q);
            $upcharge = mysqli_fetch_assoc($r);
            $GLOBALS['upcharge'] = $upcharge['option_valuedec'];

            $GLOBALS['subtotal'] = $GLOBALS['retailsubtotal'] = $GLOBALS['basesubtotal'] = $GLOBALS['subtotalorig'] = $GLOBALS['retailsubtotalorig'] = $GLOBALS['basesubtotalorig'] = 0;
//            $subtotal = $retailsubtotal = $basesubtotal = 0;
            $picklist = @getQuoteArray($id,$conn)['picklist'];

            $pl = @getQuoteDistinctItems($picklist);
            $weight = 0;

//if($id==3996) {
            
            // loop the array to combine all like wppl_id & color
            foreach (@$pl as $k => $v) {
              foreach (@$pl as $kk => $vv) {              
                if($v['wppl_id'] == $vv['wppl_id'] && $v['wpc_code'] == $vv['wpc_code'] && $v['code'] != $vv['code']) {
                  $pl[$kk]['minimumcompare'] = $vv['minimumcompare']+$v['minimumcompare'];
                  unset($pl[$k]);
                }
              }
            }
  //print_r($pl);
//}
            $minimum = array();
            foreach (@$pl as $k => $v) {
              if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
                $minimum[] = array(
                  "wppl_id"=>$v['wppl_id'], 
                  "wppl_minimum" => $v['wppl_minimum'], 
                  'minimumcompare'=>$v['minimumcompare'],
                  'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2,
                  'cost' => get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)
                );
              }
            }


            if(is_array(@$picklist) && sizeof(@$picklist) > 0) {
              foreach ($picklist as $k => $v) {
                /*
                if($v['wppl_lengthtype']==2) {
                  $w = $v['wpqi_quantity']*$v['wppl_weight'];
                } else {
                  $w = $v['wpqi_quantity']*($v['length']/12)*$v['wppl_weight'];
                }
                */
                $w = $v['wpqi_quantity']*$v['length']*$v['wppl_weight'];
                $weight = $weight + $w;
              }
            }
            // echo '<textarea style="display:none" id="debug">';
            // echo "weight should be $weight\n";
            // print_r($picklist);
            // echo '</textarea>';

            $q = "SELECT *
              FROM wp_quote_items
              JOIN wp_quotes ON wpq_id = wpqi_wpq_id
              WHERE wpqi_wpq_id = $id
              AND wpqi_refid = 0
              ORDER BY wpqi_sort, wpqi_id";
            $r = mysqli_query($conn,$q);

            if(mysqli_num_rows($r)>0) {
              while($top = mysqli_fetch_assoc($r)) {

                if($top['wpqi_wppl_id'] == -1) { 
                  quoteDispCustom($top['wpqi_id'],$id,$row,$conn);

                } elseif($top['wpqi_wpk_id']==0) {
                  quoteDispProds($top['wpqi_id'],$id,$row,$conn);
                } else { 
//getkitcostnew($id,$top['wpqi_wpk_id'],$conn,$top['wpqi_quantity']);
                  quoteDispKits($top['wpqi_id'],$id,$row,$conn);
                }
              }
            }

            $subtotal = $GLOBALS['subtotal'];
            $retailsubtotal = $GLOBALS['retailsubtotal'];
            $basesubtotal = $GLOBALS['basesubtotal'];

            $subtotalorig = $GLOBALS['subtotalorig'];
            $retailsubtotalorig = $GLOBALS['retailsubtotalorig'];
            $basesubtotalorig = $GLOBALS['basesubtotalorig'];


            echo '<tr class="totalsrow avoid-sort" data-base="' . $basesubtotal . '"><td colspan=7></td><td class="alignright">$<span class="retailitemtotal">' . number_format($retailsubtotal,2) . '</span></td><td class="alignright">$<span class="itemtotal">' . number_format($subtotal,2) . '</span></td><td></td></tr>';
            echo '</tbody></table>';
            if($GLOBALS['action']!='view') {
          ?>
            <br><br><table class="table table-condensed">
            <tr><td colspan="9">Add Item</td></tr>
            <tr><td colspan="9"><label class="checkbox-inline"><input type="radio" name="item-type[]" checked value="prod" class="wpquotetoggle"> Product </label> <label class="checkbox-inline"> <input type="radio" name="item-type[]" value="kits" class="wpquotetoggle"> Kit </label> <label class="checkbox-inline"> <input type="radio" name="item-type[]" value="custom" class="wpquotetoggle"> Custom </label></td></tr>
            <tr><td><div class="prod-list"><?=listSeries(0,$conn,"product",$expand=true,$navfilter=false);?> <div class="prod-item-list"></div></div>
              <div class="kit-list"><?=listSeries(0,$conn,"product",$expand=true,$navfilter=false);?><div class="kit-item-list d-none"></div> <input type="text" class="form-control" id="prods_auto" wp_id="" value="" name="prods_auto" placeholder="Search Products/Kits" autocomplete="off" size="50"><div id="prods_results" class="srch_results"></div></div>
              <div class="custom-item">
                <input type="text" class="form-control mr-3" placeholder="Custom Item" size="20" name="custom-name">
                <input type="text" class="form-control mr-3" name="custom-sales-price" size="8" placeholder="Sales Price">
                <input type="text" class="form-control mr-3" name="custom-cost" size="8" placeholder="Cost">
              </div><input type="text" name="wpqi_quantity" placeholder="Quantity" class="form-control" size=8> <input type="button" value="Add" class="btn btn-primary add-quote-item" style="vertical-align: top;"></td></tr>


            <tr><td colspan="9" valign="middle">Duplicate From Existing Quote: <input type="text" class="form-control" id="quote_auto" value="" name="leads_title" placeholder="Search Quotes" autocomplete="off" size="50"><input type="button" value="Duplicate" class="btn btn-primary duplicate-quote ml-1" style="vertical-align: top;"><div id="quote_results" class="srch_results"></div></td></tr>

          </table>
          <?php
            }
          ?>
          </form>

          <div id="kitfix" class="modal" role="dialog">
            <div class="modal-dialog">
              <div class="modal-content">
                <form method="POST" action="">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Kit Issue</h4>
                </div>
                <div class="modal-body">
                  There is a discrepancy in Kit #<span class="kitfix-kitno"></span> (<span class="kitfix-kitname"></span>). This is causing the cost of the kit to be different from what was originally quoted.  
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="wpqi_id" value="">
                    <input type="hidden" name="type" value="editqty">
                    <input type="submit" class="btn btn-primary" value="Update">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
                </form>                            
              </div>
            </div>
          </div>

        </div>  <!-- quote-page -->
        <?php
          echo '<div id="editqty" class="modal " role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content">
                  <form method="POST" action="">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Edit Quantity</h4>
                </div>
                <div class="modal-body">
                  New Quantity <input type="text" class="form-control" name="newqty" value="" autocomplete="off">
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="wpqi_id" value="">
                    <input type="hidden" name="type" value="editqty">
                    <input type="submit" class="btn btn-primary" value="Save">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  </form>                            
                </div>
              </div>
            </div>
          </div>';
        ?>
        <div class="quote-nav"><div class="nav-prev"><input type="button" class="btn btn-primary navprev wp-prev" value="Previous" disabled></div><div class="nav-next"><input type="button" class="btn btn-primary navnext wp-next" value="Next"></div></div>
      </div>

      <?php
        $maxuserdiscount = 0;
        $q = "SELECT * FROM user_types WHERE ut_id = {$_SESSION['user']['user_ut_id']}";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rr = mysqli_fetch_assoc($r)) {
            $maxuserdiscount = $rr['ut_discount'];
          }
        }

        $min = 0;
        foreach (@$minimum as $kk => $vv) {
          $min = $min + $vv['charge'];
        }

        $grandtotal = $subtotal - ($subtotal*@$row['wpq_discount']/100)+@$row['wpq_taxed']+@$row['wpq_shipping']+@$row['wpq_additionalshipping']+@$row['wpq_freight']+@$row['wpq_labor']+@$row['wpq_handling_ah_amt']+@$row['wpq_handling_lp_amt']+@$row['wpq_handling_lp_res_amt'];

        $grandtotalorig = $subtotalorig - ($subtotalorig*@$row['wpq_discount']/100)+@$row['wpq_taxed']+@$row['wpq_shipping']+@$row['wpq_additionalshipping']+@$row['wpq_freight']+@$row['wpq_labor']+@$row['wpq_handling_ah_amt']+@$row['wpq_handling_lp_amt']+@$row['wpq_handling_lp_res_amt'];

        $grandtotal_nocosts = $subtotal - ($subtotal*@$row['wpq_discount']/100);
//echo $grandtotal_nocosts;
        $grandtotalorig_nocosts = $subtotalorig - ($subtotalorig*@$row['wpq_discount']/100);

        if(@$row['wpq_chargeminimum']>0) {
          $grandtotal = $grandtotal + $min;
          $grandtotalorig = $grandtotalorig + $min;
        }

        $subtotalnull = $subtotal==0?1:$subtotal;


        $basesubtotal==0?$basesubtotal=1:$basesubtotal;
        $grandtotal==0?$grandtotal=1:$grandtotal;
        $basesubtotalorig==0?$basesubtotalorig=1:$basesubtotalorig;
        $grandtotalorig==0?$grandtotalorig=1:$grandtotalorig;

/*
        if($row['wpq_shippingarray']=='' && $weight < 150 && $row['wpq_zip']!='') {
          $s = getUPSQuote($row['wpq_zip'],$weight);

          $q = "UPDATE wp_quotes SET wpq_shippingarray = '$s' WHERE wpq_id = $id";
          $r = mysqli_query($conn,$q);
          $row['wpq_shippingarray'] = $s;
        }
*/

        if (isset($row) && isset($row['wpq_shippingarray']))
          $ship = json_decode($row['wpq_shippingarray']);
        else
          $ship = null;

        $shipweight = is_null($ship)?0:$ship[0]->rate;

        $shipzip = @$ship[1]->rate;
        $zip = @$row['wpq_zip']==''?@$row['client_zipcode']:@$row['wpq_zip'];

        $shipmssg = '';

        $row['wpq_shippingarray'] = $row['wpq_shippingarray'] ?? false;

        if(round($weight,3) != round($shipweight,3) && $row['wpq_shippingarray'] != '') {
          $shipmssg .= 'Note: The current weight of the quote ('.$weight.'lbs) does not match the weight used to calculate shipping ('.$shipweight.'lbs). <a href="#" class="btn btn-primary btn-sm calcups" data-weight="'.$weight.'" data-id="'.$id.'" data-zip="'.$zip.'">Calculate UPS Shipping</a>';
        }
        if($zip != $shipzip && @$row['wpq_shippingarray'] != '') {
          $shipmssg .= 'Note: The current shipping destination ('.$zip.') does not match the destination used to calculate shipping ('.$shipzip.'). <a href="#" class="btn btn-primary btn-sm calcups" data-weight="'.$weight.'" data-id="'.$id.'" data-zip="'.$zip.'">Calculate UPS Shipping</a>';
        }

      ?>
      <div class="col-md-3">
        <div class="boxheader">Order Total</div>
        <?php
          if($retailsubtotal!=$retailsubtotalorig) {
            echo '<div class="orig"><div class="price-toggle selected" data-id="pricing-attime">Quote Price</div><div class="price-toggle" data-id="pricing-current">Current Price</div></div>';
          }
          $shippingtitle = @$row['wpq_shippingtype']==''?'Shipping':@$row['wpq_shippingtype'];

        ?>

        <table class="table table-striped tableborder table-condensed pricing-attime pricing-table" data-id="<?=$id;?>">
          <tr><td>Retail Price</td><td class="alignright">$<span class="retailtotal"><?=number_format($retailsubtotal,2);?></span></td><td></td></tr>
          <tr><td>Discounted Price</td><td class="alignright">$<span class="itemtotal"><?=number_format($subtotal,2);?></span></td><td></td></tr>
          <tr><td>Tax</td><td class="alignright">$<?= data_val('wpq_taxed',@$row,'',true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Tax',$extras='','');?></td><td></td></tr>
          <tr><td>Freight Costs</td><td class="alignright">$<?= data_val('wpq_freight',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Freight',$extras='','');?></td><td></td></tr>
          
<?php if($GLOBALS['action']!='add') { ?>
          <tr><td><?=$shippingtitle;?></td><td class="alignright">$<?= data_val('wpq_shipping',@$row,'',false,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Shipping',$extras='','');?></td>
            <td><i class="fal fa-truck fa-lg" style="color:#428bca;cursor: pointer;" data-toggle="modal" data-target="#shippingmodal"></i></td></tr>
<?php } ?>


<?php if($GLOBALS['action']!='view') { ?>
          <tr><td>48" - 95" Boxes</td><td class="alignright"><?= data_val('wpq_handling_ah',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='',$extras='','');?></td><td></td></tr>
          <tr><td>96" Boxes</td><td class="alignright"><?= data_val('wpq_handling_lp',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='',$extras='','');?></td><td></td></tr>
          <!-- <tr><td>LP Residential (8 ft)</td><td class="alignright"><?= data_val('wpq_handling_lp_res',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='',$extras='','');?></td><td></td></tr> -->

<?php } else { ?>
<!-- 
          <tr>
            <td>AH Boxes (4 ft)</td><td class="alignright">$<?php echo number_format($row['wpq_handling_ah']*$row['wpq_handling_ah_amt'],2);?></td>
            <td><?php if($row['wpq_handling_ah']!='' && $row['wpq_handling_ah'] > 0) { 
              echo '('.$row['wpq_handling_ah']. ' &times  $'. number_format($row['wpq_handling_ah_amt'] / @$row['wpq_handling_ah'],2).')';
            }?></td>
          </tr>
          <tr>
            <td>Oversize Boxes</td><td class="alignright">$<?php echo number_format($row['wpq_handling_lp']*$row['wpq_handling_lp_amt'],2);?></td>            
            <td><?php if($row['wpq_handling_lp']!='' && $row['wpq_handling_lp'] > 0) { 
              echo '('.$row['wpq_handling_lp']. ' &times  $'. number_format($row['wpq_handling_lp_amt'] / @$row['wpq_handling_lp'],2).')';
            }?></td>
          </tr>
 -->

          <tr>
            <td>48" - 95" Boxes</td><td class="alignright">$<?php 
            if (isset($row['wpq_handling_ah']) && isset($row['wpq_handling_ah_amt']))
              echo number_format($row['wpq_handling_ah']*$row['wpq_handling_ah_amt'],2);
            ?></td>
            <td><?php if(isset($row['wpq_handling_ah']) && $row['wpq_handling_ah']!='' && $row['wpq_handling_ah'] > 0) { 
              echo '('.$row['wpq_handling_ah']. ' &times  $'. number_format($row['wpq_handling_ah_amt'] / @$row['wpq_handling_ah'],2).')';
            }?></td>
          </tr>
          <tr>
            <td>96" Boxes (8 ft)</td><td class="alignright">$<?php 
               if (isset($row['wpq_handling_lp']) && isset($row['wpq_handling_lp_amt']))
              echo number_format($row['wpq_handling_lp']*$row['wpq_handling_lp_amt'],2);
          ?></td>            
            <td><?php if(isset($row['wpq_handling_lp']) && $row['wpq_handling_lp']!='' && $row['wpq_handling_lp'] > 0) { 
              echo '('.$row['wpq_handling_lp']. ' &times  $'. number_format($row['wpq_handling_lp_amt'] / @$row['wpq_handling_lp'],2).')';
            }?></td>
          </tr>

          <!-- <tr><td>LP Residential (8 ft)</td><td class="alignright">$<?php echo number_format($row['wpq_handling_lp_res']*$row['wpq_handling_lp_res_amt'],2);?></td>            
            <td><?php if($row['wpq_handling_lp_res']!='' && $row['wpq_handling_lp_res'] > 0) { 
              echo '('.$row['wpq_handling_lp_res']. ' &times  $'. number_format($row['wpq_handling_lp_res_amt'] / @$row['wpq_handling_lp_res'],2).')';
            }?></td></tr> -->
<?php } ?>
          <tr><td><?= data_val('wpq_additionalshippingtype',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Shipping Type',$extras='style="width:100%;"','');?></td>
              <td class="alignright">$<?= data_val('wpq_additionalshipping',@$row,'currency',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Additional Shipping',$extras='','');?></td><td></td>
          </tr>
          <tr><td>Labor</td><td class="alignright">$<?= data_val('wpq_labor',@$row,'',true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Labor',$extras='','');?></td><td></td></tr>
          <tr><td>Min Qty Charge</td><td class="alignright">$ <?php echo @number_format($min,2);?></td><td></td></tr>
          <tr class="subtotalsrow">
            <td>Additional Discount</td>
            <td class="alignright">(<?= data_val('wpq_discount',@$row,'number',true,'',6,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Discount',$extras='max="'.$maxuserdiscount.'" step="0.5"','');?>%)</td>
            <td class="alignright">(max <?=(float)$maxuserdiscount;?>%)</td></tr>

          <tr class="totalsrow"><td>Total</td><td class="alignright" style="width:120px;">$<span class="grandtotal"><?=number_format($grandtotal,2);?></span></td><td></td></tr>


          <tr class="limitedaccess"><td colspan="3"></td></tr>
          <tr class="limitedaccess"><td>Product Cost</td><td class="alignright">$<span class="basesubtotal"><?=number_format($basesubtotal,2);?></span></td><td></td></tr>
          <tr class="limitedaccess">
            <td>Margin</td>
            <td class="alignright">
              <!-- $<span class="margin"><?=number_format(($subtotal - ($subtotal*@$row['wpq_discount']/100)-$basesubtotal),2);?></span> -->
              $<span class="margin"><?=number_format(($grandtotal_nocosts - ($subtotal*@$row['wpq_discount']/100)-$basesubtotal),2);?></span>
            </td>
            <td></td>
          </tr>
          <tr class="limitedaccess">
            <td>Margin %</td>
            <td class="alignright">
              <span class="marginpercent"><?php if($subtotal+$min > 0) {echo number_format(($grandtotal_nocosts -$basesubtotal)/@($grandtotal_nocosts+$min)*100,2);} else { echo 0;}?></span>%
            </td>
            <td></td>
          </tr>
        </table>


        <table class="table table-striped tableborder table-condensed pricing-current pricing-table" data-id="<?=$id;?>">
          <tr><td>Retail Price</td><td class="alignright">$<span class="retailtotal"><?=number_format($retailsubtotalorig,2);?></span></td><td></td></tr>
          <tr><td>Discounted Price</td><td class="alignright">$<span class="itemtotal"><?=number_format($subtotalorig,2);?></span></td><td></td></tr>
          <tr><td>Tax</td><td class="alignright">$<?= data_val('wpq_taxed',@$row,'',true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Tax',$extras='','');?></td><td></td></tr>
          <tr><td>Freight Costs</td><td class="alignright">$<?= data_val('wpq_freight',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Freight',$extras='','');?></td><td></td></tr>

<?php if($GLOBALS['action']!='add') { ?>
          <tr><td><?=$shippingtitle;?></td><td class="alignright">$<?= data_val('wpq_shipping',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Shipping',$extras='','');?></td><td></td></tr>
<?php } ?>
          <tr><td>Freight Costs</td><td class="alignright">$<?= data_val('wpq_freight',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Freight',$extras='','');?></td><td></td></tr>

<?php if($GLOBALS['action']!='view') { ?>
          <tr><td>48" - 95" Boxes</td><td class="alignright"><?= data_val('wpq_handling_ah',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Labor',$extras='','');?></td><td></td></tr>
          <tr><td>96" Boxes</td><td class="alignright"><?= data_val('wpq_handling_lp',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Labor',$extras='','');?></td><td></td></tr>
          <!-- <tr><td>LP Residential (8 ft)</td><td class="alignright"><?= data_val('wpq_handling_lp_res',@$row,array(0,1,2,3,4,5,6,7,8),true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Labor',$extras='','');?></td><td></td></tr> -->
<?php } else { ?>
          <tr><td>48" - 95" Boxes</td><td class="alignright">$<?php 
            echo number_format($row['wpq_handling_ah']*14.80,2);
          ?></td><td>(<?php 
            echo $row['wpq_handling_ah'];
          ?> &times; $<?php
          if (isset($row['wpq_handling_ah']) && $row['wpq_handling_ah']) {
            echo number_format($row['wpq_handling_ah_amt'] / ($row['wpq_handling_ah'] ?? 1),2);
          }
          ?>)</td></tr>
          <tr><td>96" Boxes</td><td class="alignright">$<?php echo number_format($row['wpq_handling_lp']*90,2);?></td><td>(<?php echo $row['wpq_handling_lp'];?> &times; $<?php
            if (isset($row['wpq_handling_lp']) && $row['wpq_handling_lp']) {
              echo number_format($row['wpq_handling_lp_amt'] / ($row['wpq_handling_lp'] ?? 1),2);
            }
          ?>)</td></tr>
          <?php 
            /* 
          ?>
          <!-- <tr><td>LP Residential (8 ft)</td><td class="alignright">$<?php echo number_format($row['wpq_handling_lp_res']*40.25,2);?></td><td>(<?php echo $row['wpq_handling_lp_res'];?> &times; $<?php echo number_format($row['wpq_handling_lp_res_amt'] / $row['wpq_handling_lp_res'],2);?>)</td></tr> -->
          <?php */ ?>
<?php } ?>

          <tr><td><?= data_val('wpq_additionalshippingtype',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Shipping Type',$extras='style="width:100%;"','');?></td><td class="alignright">$<?= data_val('wpq_additionalshipping',@$row,'',true,'',8,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Additional Shipping',$extras='','');?></td><td></td></tr>
          <tr><td>Labor</td><td class="alignright">$<?= data_val('wpq_labor',@$row,'',true,'',8,$class='form-control input-sm quote-charges',$cssid='',$placeholder='Labor',$extras='','');?></td><td></td></tr>
          <tr><td>Min Qty Charge</td><td class="alignright">$ <?php echo @number_format($min,2);?></td><td></td></tr>
          <tr class="subtotalsrow"><td>Additional Discount</td><td class="alignright">(<?= data_val('wpq_discount',@$row,'number',true,'',6,$class='form-control input-sm  quote-charges',$cssid='',$placeholder='Discount',$extras='max="'.$maxuserdiscount.'" step="0.5"','');?>%)</td><td class="alignright">(max <?=(float)$maxuserdiscount;?>%)</td></tr>
          <tr class="totalsrow"><td>Total</td><td class="alignright" style="width:120px;">$<span class="grandtotal"><?=number_format($grandtotalorig,2);?></span></td><td></td></tr>
          <tr class="limitedaccess"><td colspan="3"></td></tr>
          <tr class="limitedaccess"><td>Product Cost</td><td class="alignright">$<span class="basesubtotal"><?=number_format($basesubtotalorig,2);?></span></td><td></td></tr>
          <tr class="limitedaccess">
            <td>Margin</td>
            <td class="alignright">
              $<span class="margin"><?=number_format(($grandtotalorig_nocosts - ($subtotalorig*@$row['wpq_discount']/100)-$basesubtotalorig),2);?></span>
            </td>
            <td></td>
          </tr>
          <tr class="limitedaccess">
            <td>Margin %</td>
            <td class="alignright">
              <span class="marginpercent"><?php
                $denom = $grandtotalorig_nocosts+$min;
                if ($denom)
                echo number_format(($grandtotalorig_nocosts - $basesubtotalorig)/($denom)*100,2);
              ?></span>%
            </td>
            <td></td>
          </tr>
          <tr class="limitedaccess"><td colspan="3"><input type="button" value="Build New Quote" class="btn btn-primary btn-sm floatright <?=@$disp;?>" data-toggle="modal" data-target="#newprice"></td></tr>
        </table>
        <a class="btn btn-primary btn-xs mb-4 btn-sm <?=@$disp;?>" href="<?=$GLOBALS['base_url'];?>wallprotex/projects/view/<?=$id;?>/?create=true">Create Project</a> 
        <?php
          if(@$row['leads_id']!='' && @$row['leads_id']>0) {
        ?>
            <a class="align-top <?=@$disp;?>" href="<?=$GLOBALS['base_url'];?>wallprotex/leads/view/<?=$row['leads_id'];?>">View Lead</a>
        <?php
          } else {
        ?>
            <a class="btn btn-primary btn-xs mb-4 btn-sm <?=@$disp;?>" href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/view/<?=$id;?>/?create=lead">Create Lead</a>
            
        <?php
          }
        ?>
        <a class="btn btn-primary btn-sm floatright <?=@$disp;?>" href="<?=$GLOBALS['base_url'];?>wallprotex/quote-form/view/<?=$id;?>/">Generate Quote</a>

        <?php if($_SESSION['user']['user_ut_id']==1) { ?>
          <a class="small d-block" href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/view/<?=$id;?>/?t=updatevalue">Update Value</a>
      <?php } ?>
<?php
          if(@$shipmssg!='') {
            echo '<div class="m-3 error">'.$shipmssg.'</div>';
          }
?>

        <div class="modal" id="shippingmodal" tabindex="-1" role="dialog" aria-labelledby="shippingmodal" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <form action="" method="post">
                <input type="hidden" name="wpq_shipping" value="">
                <div class="modal-header">
                  <h5 class="modal-title" id="shippingmodal">Select Shipping</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <table class="table table-striped table-condensed shiptable">
                    <?php

                      if(is_array(@$ship) && sizeof(@$ship) == 0) {
                        if($zip == '') {
                          echo '<tr><td colspan=2 class="error">No Zip Code set.</td></tr>';
                        }
                        if($weight > 150) {
                          echo '<tr><td colspan=2 class="error">The weight is over 150lbs.</td></tr>';
                        }
                        if($weight < 150 && $zip!='') {
                          echo '<tr><td colspan=2 class="">No shipping rates found. <br><br><a href="#" class="btn btn-primary btn-sm calcups" data-weight="'.$weight.'" data-id="'.$id.'" data-zip="'.$zip.'">Calculate UPS Shipping</a></td></tr>';
                        }
                      } else {
                        echo '<tr><td><b>Destination:</b></td><td><b>'.$zip.'</b></td><td></td></tr>';
                        foreach (@$ship as $key => $value) {
                          $sel = '';
                          if($value->name == $row['wpq_shippingtype']) {
                            $sel = 'checked';
                          }
                          if($value->name=="weight") {
                            echo '<tr><td><b>Shipping Weight:</b></td><td><b>'.$value->rate.' lbs</b></td><td></td></tr>';
                          } elseif($value->name!="destination") {
                            echo '<tr><td>'.$value->name. '</td><td>$'.$value->rate.'</td><td style="vertical-align:top;"><input type="radio" name="ship" value="'.$value->name. '" class="form-check-input" '.$sel.'></td></tr>';
                          }
                        }
                        echo '<tr><td>Unset Shipping</td><td>$0</td><td style="vertical-align:top;"><input type="radio" name="ship" value="" class="form-check-input"></td></tr>';
                        echo '<tr><td colspan=2><br><br><a href="#" class="btn btn-primary btn-sm calcups" data-weight="'.$weight.'" data-id="'.$id.'" data-zip="'.$zip.'">Recalculate UPS Shipping</a></td></tr>';
                      }
                    ?>
                  </table>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Select</button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
              </div>
                </form>     
                    
            </div>
          </div>

        <?php
          if($retailsubtotal!=$retailsubtotalorig) {
        ?>
          <div class="modal" id="newprice" tabindex="-1" role="dialog" aria-labelledby="newprice" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <form action="" method="post">
                  <input type="hidden" name="update" value="true">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Accept Changes</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    This will create a new quote that will have the updated contents and costs from kits that have changed.  Do you want to pass new costs along to the customer?
                    <br><br>
                    <div class="form-check">
                      <label class="form-check-label">
                        <input class="form-check-input" type="radio" value="0" name="disc" checked>
                        Pass costs to customer
                      </label>
                    </div>
                    <div class="form-check">
                      <label class="form-check-label">
                        <input class="form-check-input" type="radio" value="<?= number_format((1-($retailsubtotal/$retailsubtotalorig))*100,2); ?>" name="disc">
                        Retain quote total (absorb new costs)
                      </label>
                    </div>

                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php
          }
        ?>

        <?php
          if($GLOBALS['action']!='view') {
//            echo '<input type="submit" value="Save" class="btn btn-xs btn-primary">';
          }
        ?>
        <br><div class="boxheader">Quote Form 
          <a href="<?=$GLOBALS['base_url'];?>wallprotex/quote-form/view/<?=$id;?>/?preview=true" target="_blank"><img src="<?=$GLOBALS['base_url'];?>images/preview.png" style="width:22px;height:22px;display:inline-block;float:right;border:1px #cccccc solid;margin:0 3px;"></a>
           
          </div>
        <table class="table table-striped tableborder table-condensed" data-id="<?=$id;?>">
          <!--<tr><td>Show Itemized?</td><td><?= data_val('wpq_itemize',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>-->
          <tr class="d-none"><td>Display Retail Each?</td><td><?= data_val('wpq_retaileach',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr><td>Display Discount Each?</td><td><?= data_val('wpq_discounteach',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr class="d-none"><td>Display Retail Total?</td><td><?= data_val('wpq_retailtotal',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr><td>Display Discount Total?</td><td><?= data_val('wpq_discounttotal',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr><td>Display Additional Discount?</td><td><?= data_val('wpq_additionaldiscount',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr><td>Display Labor?</td><td><?= data_val('wpq_showlabor',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          <tr><td>Display Min Qty?</td><td><?= data_val('wpq_displayminimum',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','','',$usertypes = array(1,3,5));?></td></tr>
          <tr><td>Charge Min Qty?</td><td><?= data_val('wpq_chargeminimum',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','','',$usertypes = array(1,3,5));?></td></tr>
          <tr><td>Show Expanded Products?</td><td><?= data_val('wpq_expandedformsproducts',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','','',$usertypes = array(1,3,5));?></td></tr>
          <tr><td>Show Expanded Kits?</td><td><?= data_val('wpq_expandedforms',@$row,'checkbox',true,'',20,$class='quote-display',$cssid='',$placeholder='',$extras='','','',$usertypes = array(1,3,5));?></td></tr>
        </table>

        <div class="">

          <?php do_documentcenter('wpquotes',$GLOBALS['id'],6,$conn);?>

        </div>

<?php

  $q = "SELECT * FROM wp_quotes WHERE wpq_refid = $id";
  $r = mysqli_query($conn,$q);
  
  if(@$row['wpq_refid'] > 0 || mysqli_num_rows($r)>0 && $id > 0) {

    echo '<div><div class="boxheader">Related Quotes</div>';
    echo '<table class="table table-striped tableborder table-condensed">';
    if($row['wpq_refid'] > 0) {
      $q = "SELECT * FROM wp_quotes WHERE wpq_id = {$row['wpq_refid']}";
      $rr = mysqli_query($conn,$q);
      while($parent = mysqli_fetch_assoc($rr)) {
        echo '<tr><td><b><a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $parent['wpq_id'] . '" target="_blank">Quote: ' . $parent['wpq_id'] . '</b></td><td><b>' . nullDate($parent['wpq_createdate'],'n/j/Y') . '</b></td></tr>';
      }
    }
    if(mysqli_num_rows($r)>0) {
      while($children = mysqli_fetch_assoc($r)) {
        echo '<tr><td><a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $children['wpq_id'] . '" target="_blank">Quote: ' . $children['wpq_id'] . '</td><td>' . nullDate($children['wpq_createdate'],'n/j/Y') . '</td></tr>';
      }

    }
    echo '</table></div>';
  }

?>
        

        


      </div>
    </div>

<?php
    } else {

      $p = 0;
      $curpage = 1;
      if(isset($_GET['page'])) {
        $p = ($_GET['page']-1)*100;
        $curpage=$_GET['page'];
      }
      $q = "SELECT COUNT(*) AS ct FROM wp_quotes";
      $r = mysqli_query($conn,$q);
      $ct = mysqli_fetch_assoc($r);

      $ct = $ct['ct'];

      $pages = ceil($ct/100);

?>
    <div class="row">
      <div class="col-md-12">
        <div class="boxheader">Wallprotex Quotes<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/add"><img src="<?=$GLOBALS['base_url'];?>images/plus.png"></a></span></div>
          <?php
            if($pages > 1) {
          ?>
          <ul class="pagenav">
            <li class="pagenavtext">Page</li>
            <?php




              $i=1;
              while($i<=$pages) {
                $cur = '';
                if($curpage==$i) {
                  $cur = ' currentitem';
                }
                if(($i >= $curpage-2 && $i <= $curpage+2) || $i >= $pages-2 || $i == 1) {
                //if($i <= $curpage+2 || $i >= $pages-2) {
                  echo '<a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/?page=' . $i . '"><li class="pagenavitem' . $cur . '">' . $i . '</li></a>';
                } else {
                  echo '<span class="text-lightish"> . </span>';
                }
                $i++;
              }
            ?>
            <li class="pagenavtext">&nbsp; &nbsp; &nbsp; &nbsp;</li>
          </ul>
          <?php
            }
          ?>

        <table class="table table-striped table-condensed table-hover">
        <tr class="exclude"><th>Quote</th><th>Customer</th><th>Project Name</th><th>Project Manager</th><th>Value</th><th>Created Date</th><th>Ship Date</th><th>Actions</th></tr>
        <?php
          $q = "SELECT DISTINCT * 
            FROM wp_quotes 
            LEFT OUTER JOIN clients ON client_id = wpq_client_id
            LEFT OUTER JOIN users ON user_id = wpq_user_id
            WHERE (wpq_deletedate IS NULL 
              OR wpq_deletedate < '1980-01-01')
            ORDER BY wpq_id DESC
            LIMIT $p,100";
//echo $q;
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $date = ($row['wpq_deliverydate']==0 || date("Y",strtotime($row['wpq_deliverydate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));

              echo '<tr class="pointer" onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $row['wpq_id'] . '\'" data-id="' . $row['wpq_id'] . '" data-name="" data-table="wp_quotes">
                <td>' . $row['wpq_id'] . '</td><td>' . $row['client_customername'] . '</td><td>' . $row['wpq_name'] . '</td><td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td class="quote-total" data-id="'.$row['wpq_id'].'">$' . 
                  number_format($row['wpq_value'],2) .
                  '</td><td>' . date("n/j/Y", strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td><td>
                <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
            }
          }  
        ?>
        </table>
      </div>

    </div>

<?php

    }

  include_once('./includes/footer.php');
?>
