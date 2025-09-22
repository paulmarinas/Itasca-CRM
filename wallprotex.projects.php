<?php
  $page_set='wallprotex.projects';
  include_once('./includes/header.php');

  if(isset($_GET['create']) && $_GET['create']=='true') {
    $q = "SELECT * FROM wp_projects WHERE wpp_wpq_id = $id AND wpp_deletedate IS NULL";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/projects/edit/".$row['wpp_id']."';</script>";
        exit();
      }
    } else {
      $q = "INSERT INTO wp_projects (wpp_wpq_id,wpp_createdate,wpp_createdby, wpp_shipping_address1, wpp_shipping_city, wpp_shipping_state, wpp_shipping_zip, wpp_billing_address1, wpp_billing_city, wpp_billing_state, wpp_billing_zip) 
        SELECT $id, NOW(), {$_SESSION['user']['user_id']}, wpq_address, wpq_city, wpq_state, wpq_zip, wpq_address, wpq_city, wpq_state, wpq_zip
        FROM wp_quotes 
        WHERE wpq_id = $id";
      $r = mysqli_query($conn,$q);
//echo $q;
      $iid = mysqli_insert_id($conn);

      $q = "INSERT INTO wp_project_picklist (wpppl_wpp_id, wpppl_wppl_id, wpppl_wpqi_id) 
        SELECT $iid, wpqi_wppl_id, wpqi_id FROM wp_quote_items WHERE wpqi_wpq_id = $id";
      $r = mysqli_query($conn,$q);

      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/projects/edit/$iid';</script>";
    }
  }

  if(isset($_POST['wpp_id'])) {
    $q2 = '';
    if(nullDate($_POST['wpp_completedate'],"n/j/y")!='') {
      $q2 = ", wpp_completedby = {$_SESSION['user']['user_id']} ";
    }

    if (!isset($_POST['wpp_billing_email']))
    $_POST['wpp_billing_email'] = '';

    if (!isset($_POST['wpp_billing_contact']))
    $_POST['wpp_billing_contact'] = '';

    if (!isset($_POST['wpp_shipdate'])) {
      $_POST['wpp_shipdate'] = '';
    }


    $q = "UPDATE wp_projects 
      SET wpp_shipping_company = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_company']) . "', 
        wpp_shipping_address1 = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_address1']) . "', 
        wpp_shipping_address2 = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_address2']) . "', 
        wpp_shipping_city = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_city']) . "', 
        wpp_shipping_state = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_state']) . "', 
        wpp_shipping_zip = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_zip']) . "', 
        wpp_shipping_contact = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_contact']) . "', 
        wpp_shipping_phone = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_phone']) . "', 
        wpp_shipping_instructions = '" . mysqli_escape_string($conn,$_POST['wpp_shipping_instructions']) . "', 
        wpp_billing_company = '" . mysqli_escape_string($conn,$_POST['wpp_billing_company']) . "', 
        wpp_billing_address1 = '" . mysqli_escape_string($conn,$_POST['wpp_billing_address1']) . "', 
        wpp_billing_address2 = '" . mysqli_escape_string($conn,$_POST['wpp_billing_address2']) . "', 
        wpp_billing_city = '" . mysqli_escape_string($conn,$_POST['wpp_billing_city']) . "', 
        wpp_billing_state = '" . mysqli_escape_string($conn,$_POST['wpp_billing_state']) . "', 
        wpp_billing_zip = '" . mysqli_escape_string($conn,$_POST['wpp_billing_zip']) . "',
        wpp_billing_contact = '" . mysqli_escape_string($conn,$_POST['wpp_billing_contact']) . "',
        wpp_billing_email = '" . mysqli_escape_string($conn,$_POST['wpp_billing_email']) . "',
        wpp_purch_name = '" . mysqli_escape_string($conn,$_POST['wpp_purch_name']) . "',
        wpp_purch_email = '" . mysqli_escape_string($conn,$_POST['wpp_purch_email']) . "',
        wpp_payables_name = '" . mysqli_escape_string($conn,$_POST['wpp_payables_name']) . "',
        wpp_payables_email = '" . mysqli_escape_string($conn,$_POST['wpp_payables_email']) . "',
        wpp_shipdate = '" . date("Y-m-d",strtotime(@$_POST['wpp_shipdate'])) . "',
        wpp_invoiceno = '" . mysqli_escape_string($conn,$_POST['wpp_invoiceno']) . "',
        wpp_shippingmethod = '" . mysqli_escape_string($conn,$_POST['wpp_shippingmethod']) . "',
        wpp_finalshippingcost = '" . mysqli_escape_string($conn,$_POST['wpp_finalshippingcost']) . "',
        wpp_trackingno = '" . mysqli_escape_string($conn,$_POST['wpp_trackingno']) . "',
        wpp_ponumber = '" . mysqli_escape_string($conn,$_POST['wpp_ponumber']) . "',
        wpp_salesorder = '" . mysqli_escape_string($conn,$_POST['wpp_salesorder']) . "',
        wpp_invoicedetails = '" . mysqli_escape_string($conn,$_POST['wpp_invoicedetails']) . "',
        wpp_notes = '" . mysqli_escape_string($conn,$_POST['wpp_notes']) . "',
        wpp_terms = '{$_POST['wpp_terms']}',
        wpp_completedate = '" . date("Y-m-d",strtotime($_POST['wpp_completedate'])) . "'
        $q2
      WHERE wpp_id = {$_POST['wpp_id']}";
    $r = mysqli_query($conn,$q);

    $q = "UPDATE wp_quotes
      SET wpq_deliverydate = '" . date("Y-m-d",strtotime($_POST['wpq_deliverydate'])) . "'
      WHERE wpq_id = {$_POST['wpq_id']}";
    $r = mysqli_query($conn,$q);


    echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/projects/view/$id';</script>";
  }

  if(isset($_POST['la_id']) && empty($_POST['editaction'])) {
    $q = "UPDATE wp_leads_actions
      SET la_completedate = '" . date("Y-m-d",strtotime($_POST['la_completedate'])) . "',
        la_response = '" . mysqli_escape_string($conn,$_POST['response']) . "'
      WHERE la_id = {$_POST['la_id']}";
//echo $q;
    $r = mysqli_query($conn,$q);
  }


  if(isset($_POST['action_id'])) {

    if(isset($_POST['la_id'])) {
      if(@$_POST['action']=="complete") {
        $q = "UPDATE wp_leads_actions
          SET la_response = '" . mysqli_escape_string($conn,$_POST['response']) . "',
            la_completedate = '" . date("Y-m-d",strtotime($_POST['la_completedate'])) . "'
          WHERE la_id = {$_POST['la_id']}";
      } else {
        $q = "UPDATE wp_leads_actions
          SET la_action_id = {$_POST['action_id']},
            la_user_id = {$_POST['user_id']},
            la_note = '" . mysqli_escape_string($conn,$_POST['la_note']) . "',
            la_response = '" . mysqli_escape_string($conn,$_POST['la_response']) . "',
            la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
            la_completedate = '$completed'
          WHERE la_id = {$_POST['la_id']}";
      }
    } else {
      if(@$_POST['markcomplete']) {
        $completed = 'NOW()';
      } else {
        $completed = 'NULL';
      }
      $q = "INSERT INTO wp_leads_actions (la_leads_id,la_client_id, la_wpp_id,la_action_id, la_note, la_user_id, la_actiondate, la_updatedby, la_updatedate, la_completedate)
        SELECT '".@$_POST['leads_id']."', '".@$_POST['client_id']."', '".@$_POST['la_wpp_id']."', '".@$_POST['action_id']."', '" . mysqli_escape_string($conn,$_POST['notes']) . "', {$_POST['user_id']}, '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
          {$_SESSION['user']['user_id']}, NOW(), $completed 
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_actions 
          WHERE la_leads_id = '".@$_POST['leads_id']."'
          AND la_client_id = '".@$_POST['client_id']."'
          AND la_wpp_id = '".@$_POST['la_wpp_id']."'
          AND la_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "' AND la_action_id = {$_POST['action_id']} AND la_user_id = {$_POST['user_id']} AND la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "')";
    }
    $r = mysqli_query($conn,$q);
//echo $q;
    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}wallprotex/projects/view/$id';</script>";
    } else {
      echo $q;
    }
  }


?>

  <?php
    if(isset($GLOBALS['action']) && $GLOBALS['action']!='') {
      if($GLOBALS['action']!='add') {
        $q = "SELECT * 
          FROM clients 
          JOIN wp_quotes ON wpq_client_id = client_id
          JOIN wp_projects ON wpp_wpq_id = wpq_id
          WHERE wpp_id = $id";
        $r = mysqli_query($conn,$q);
        $cust = mysqli_fetch_assoc($r);
      }

      // $q = "SELECT * 
      //   FROM wp_projects 
      //   JOIN wp_quotes ON wpq_id = wpp_wpq_id 
      //   LEFT OUTER JOIN users ON user_id = wpq_user_id
      //   WHERE wpp_id = $id";
      // $r = mysqli_query($conn,$q);
      // $row = mysqli_fetch_assoc($r);


      $q = "SELECT * 
        FROM wp_projects 
        JOIN wp_quotes ON wpq_id = wpp_wpq_id 
        LEFT OUTER JOIN users ON user_id = wpq_user_id
        LEFT OUTER JOIN wp_projecttypes ON projecttype_id = wpq_projecttype_id
        LEFT OUTER JOIN wp_leads ON leads_id = leads_wpq_id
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
      $deliv = $row['wpq_deliverydate'];
      $clientcontacts = getContacts($cust['client_id'],$conn);
  ?>
    <div class="row">
      <div class="col-md-12">
        <form name="wp-quotes-customer" id="wp-quotes-customer" action="" method="POST">
        <input type="hidden" name="wpp_id" value="<?=$id;?>">
        <input type="hidden" name="wpq_id" value="<?=$row['wpq_id'];?>">
        <div class="boxheader">Wallprotex Project - <?=$row['wpq_name'];?>
          <?php
            if($GLOBALS['action']=='view') {
              echo '<input type="button" value="Edit Project" class="btn btn-primary btn-sm floatright" onclick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/projects/edit/' . $id . '\'">';
            } else {
              echo '&nbsp;<input type="button" value="Cancel" class="btn btn-primary btn-sm floatright" onclick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $id . '\'" style="margin-left:3px;">
               <input type="button" value="Save" class="btn btn-primary btn-sm floatright validate-btn">';

            }
          ?>
        </div>
      </div>        
    </div>
    <div class="row">
      <div class="col-md-4">

          <div class="quote-title">Shipping Info <?php if($GLOBALS['action']=='edit') {?><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="shippingcheck" class="copycustomer"> Use Customer</label><?php } ?></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <tr><td>Shipping Company</td><td><?= data_val('wpp_shipping_company',@$row,'',true,'',30,$class='form-control input-sm req shippingcheckfield',$cssid='',$placeholder='Company Name',$extras='data-client="' . $cust['client_customername'] . '" autofocus','');?></td></tr>
              <tr><td>Shipping Address 1</td><td><?= data_val('wpp_shipping_address1',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='Address 1',$extras='data-client="' . $cust['client_addressline1'] . '"','');?></td></tr>
              <tr><td>Shipping Address 2</td><td><?= data_val('wpp_shipping_address2',@$row,'',true,'',30,$class='form-control input-sm customercopyfield shippingcheckfield',$cssid='',$placeholder='Address 2',$extras=' data-client="' . $cust['client_addressline2'] . '"','');?></td></tr>
              <tr><td>Shipping City</td><td><?= data_val('wpp_shipping_city',@$row,@$cust_type,true,'',20,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='City',$extras='data-client="' . $cust['client_city'] . '"','');?></td></tr>
              <tr><td>Shipping State</td> 
                <td><?= data_val('wpp_shipping_state',@$row,$state_list,true,'',20,$class='form-control input-sm customercopyfield req shippingcheckfield',$cssid='',$placeholder='State',$extras=' data-client="' . $cust['client_state'] . '"','');?>
                </td>
              </tr>
              <tr><td>Shipping Zip</td><td><?= data_val('wpp_shipping_zip',@$row,'',true,'',10,$class='form-control input-sm req customercopyfield shippingcheckfield',$cssid='',$placeholder='Zip',$extras=' data-client="' . $cust['client_zipcode'] . '"','');?></td></tr>
              <?php if($GLOBALS['action']=='edit' && sizeof($clientcontacts)>0) {
                echo '<tr><td>Select Contact</td><td><select name="proj-shippingcontact" class="form-control"><option value=""></option>';
                foreach ($clientcontacts as $k => $v) {
                  echo '<option value="" data-name="'.$v['name'].'" data-phone="'.$v['phone'].'" data-email="'.$v['email'].'">'.$v['name'].'</option>';
                }
                echo '</select></td></tr>';
              }
              ?>
              

              <tr><td>Shipping Contact</td><td><?= data_val('wpp_shipping_contact',@$row,'',true,'',30,$class='form-control req input-sm ',$cssid='',$placeholder='Contact',$extras='','');?></td></tr>
              <tr><td>Shipping Phone</td><td><?= data_val('wpp_shipping_phone',@$row,'',true,'',20,$class='form-control req input-sm ',$cssid='',$placeholder='Contact Phone',$extras='','');?></td></tr>
              <tr><td>Shipping Instructions</td><td><?= data_val('wpp_shipping_instructions',@$row,array('Limited Access' => 'Limited Access', 'Appointment Required' => 'Appointment Required', 'Lift Gate' =>'Lift Gate'),true,'',20,$class='form-control req input-sm ',$cssid='',$placeholder='',$extras='','');?></td></tr>
            </tbody>
          </table>

          <div class="quote-title">Billing Info <?php if($GLOBALS['action']=='edit') {?><div style="float:right;"><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="billingcheck" class="copyshipping"> Same As Shipping</label>
            <br><label style="letter-spacing:0;font-size:.6em;float:right;"><input type="checkbox" name="billingcheck" class="copycustomer"> Use Customer</label></div><?php } ?></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <tr><td>Billing Company</td><td><?= data_val('wpp_billing_company',@$row,'',true,'',30,$class='form-control input-sm req billingcheckfield',$cssid='',$placeholder='Company Name',$extras='data-client="' . $cust['client_customername'] . '" autofocus','');?></td></tr>
              <tr><td>Billing Address 1</td><td><?= data_val('wpp_billing_address1',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='Address 1',$extras='autofocus data-client="' . $cust['client_addressline1'] . '"','');?></td></tr>
              <tr><td>Billing Address 2</td><td><?= data_val('wpp_billing_address2',@$row,'',true,'',30,$class='form-control input-sm customercopyfield billingcheckfield',$cssid='',$placeholder='Address 2',$extras=' data-client="' . $cust['client_addressline2'] . '"','');?></td></tr>
              <tr><td>Billing City</td><td><?= data_val('wpp_billing_city',@$row,@$cust_type,true,'',20,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='City',$extras='data-client="' . $cust['client_city'] . '"','');?></td></tr>
              <tr><td>Billing State</td>
                <td><?= data_val('wpp_billing_state',@$row,$state_list,true,'',20,$class='form-control input-sm  customercopyfield req billingcheckfield',$cssid='',$placeholder='State',$extras=' data-client="' . $cust['client_state'] . '"','');?>
                </td>
              </tr>
              <tr><td>Billing Zip</td><td><?= data_val('wpp_billing_zip',@$row,'',true,'',10,$class='form-control input-sm  req customercopyfield billingcheckfield',$cssid='',$placeholder='Zip',$extras=' data-client="' . $cust['client_zipcode'] . '"','');?></td></tr>
              <?php if($GLOBALS['action']=='edit' && sizeof($clientcontacts)>0) {
                echo '<tr><td>Select Contact</td><td><select name="proj-billingcontact" class="form-control"><option value=""></option>';
                foreach ($clientcontacts as $k => $v) {
                  echo '<option value="" data-name="'.$v['name'].'" data-phone="'.$v['phone'].'" data-email="'.$v['email'].'">'.$v['name'].'</option>';
                }
                echo '</select></td></tr>';
              }
              ?>
            </tbody>
          </table>

      </div>

      <div class="col-md-4">

          <div class="quote-title">Purchaser Info</div>
          <table class="table table-striped table-condensed">
            <tbody>
              <?php if($GLOBALS['action']=='edit' && sizeof($clientcontacts)>0) {
                echo '<tr><td>Select Contact</td><td><select name="proj-purchcontact" class="form-control"><option value=""></option>';
                foreach ($clientcontacts as $k => $v) {
                  echo '<option value="" data-name="'.$v['name'].'" data-phone="'.$v['phone'].'" data-email="'.$v['email'].'">'.$v['name'].'</option>';
                }
                echo '</select></td></tr>';
              }
              ?>

              <tr><td>Purchaser Name</td><td><?= data_val('wpp_purch_name',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='Purchaser Name',$extras='','');?></td></tr>
              <tr><td>Purchaser Email</td><td><?= data_val('wpp_purch_email',@$row,'',true,'',30,$class='form-control input-sm req customercopyfield billingcheckfield',$cssid='',$placeholder='Purchaser Email',$extras='','');?></td></tr>
            </tbody>
          </table>

          <div class="quote-title">Accounts Payable</div>
          <table class="table table-striped table-condensed">
            <tbody>
              <?php if($GLOBALS['action']=='edit' && sizeof($clientcontacts)>0) {
                echo '<tr><td>Select Contact</td><td><select name="proj-apcontact" class="form-control"><option value=""></option>';
                foreach ($clientcontacts as $k => $v) {
                  echo '<option value="" data-name="'.$v['name'].'" data-phone="'.$v['phone'].'" data-email="'.$v['email'].'">'.$v['name'].'</option>';
                }
                echo '</select></td></tr>';
              }
              ?>

              <tr><td>Payables Name</td><td><?= data_val('wpp_payables_name',@$row,'',true,'',30,$class='form-control input-sm req',$cssid='',$placeholder='Payables Name',$extras='','');?></td></tr>
              <tr><td>Payables Email</td><td><?= data_val('wpp_payables_email',@$row,'',true,'',30,$class='form-control input-sm req',$cssid='',$placeholder='Payables Email',$extras='','');?></td></tr>
            </tbody>
          </table>

          <div class="quote-title">Invoice Display</div>
          <table class="table table-striped tableborder table-condensed" data-id="<?=$id;?>">
            <tr><td>Display Prices?</td><td><?= data_val('wpp_displayprices',@$row,'checkbox',true,'',20,$class='invoice-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
            <tr><td>Display Additional Discount?</td><td><?= data_val('wpp_additionaldiscount',@$row,'checkbox',true,'',20,$class='invoice-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
            <tr><td>Display Shipping?</td><td><?= data_val('wpp_displayshipping',@$row,'checkbox',true,'',20,$class='invoice-display',$cssid='',$placeholder='',$extras='','');?></td></tr>
          </table>

        
      </div>

      <div class="col-md-4">
          <div class="quote-title"><a href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/view/<?=$row['wpq_id'];?>" target="_blank">Quote Info</a></div>
          <table class="table table-striped table-condensed">
            <tbody>
              <?php 
                if($GLOBALS['action']=='view') {
                  $ddate = nullDate($row['wpq_deliverydate'],'n/j/Y','Not Set');
                  $sdate = nullDate($row['wpp_shipdate'],'n/j/Y','Not Set');
                  $cdate = nullDate($row['wpp_completedate'],'n/j/Y','Not Set');
                  $invno = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/projects-invoice/view/' . $row['wpp_id'] . '" target="_blank">' . $row['wpp_invoiceno'] . '</a>';
                  $shipmethod = $row['wpp_shippingmethod'];
                  $finalshippingcost = number_format($row['wpp_finalshippingcost'] ?? 0,2);
                  $trackingno = $row['wpp_trackingno'];
                  $pono = $row['wpp_ponumber'];
                  $salesorder = $row['wpp_salesorder'];
                  $invoicedetails = $row['wpp_invoicedetails'];
                  $notes = $row['wpp_notes'];
                  $duedate = nullDate($row['wpp_duedate'],'n/j/Y','Not Set');
                } else {
                  if($row['wpp_shipdate']==0) {
                    $d = "";
                  } else {
                  }
                  $d = nullDate($row['wpp_shipdate'],'n/j/Y');
                  $c = nullDate($row['wpp_completedate'],'n/j/Y');
                  $dd = nullDate($row['wpq_deliverydate'],'n/j/Y');
                  $dued = nullDate($row['wpp_duedate'],'n/j/Y');
                  $ddate = '<input type="text" name="wpq_deliverydate" class="form-control input-sm datepicker req" placeholder="Due Date" value="' .$dd.'">';
                  $sdate = '<input type="text" name="wpp_shipdate" class="form-control input-sm datepicker" placeholder="Ship Date" value="' .$d.'">';
                  $cdate = '<input type="text" name="wpp_completedate" class="form-control input-sm datepicker" placeholder="Complete Date" value="' .$c.'">';
                  $invno = '<input type="text" name="wpp_invoiceno" class="form-control input-sm" placeholder="Invoice No" value="' .$row['wpp_invoiceno'].'">';
                  $shipmethod = '<input type="text" name="wpp_shippingmethod" class="form-control input-sm req" size="40" placeholder="Shipping Method" value="' .$row['wpp_shippingmethod'].'">';
                  $finalshippingcost = '<input type="text" name="wpp_finalshippingcost" class="form-control input-sm" size="40" placeholder="Shipping Cost" value="' .$row['wpp_finalshippingcost'].'">';
                  $trackingno = '<input type="text" name="wpp_trackingno" class="form-control input-sm" size="40" autocomplete="off" placeholder="Tracking Number" value="' .$row['wpp_trackingno'].'">';
                  $pono = '<input type="text" name="wpp_ponumber" class="form-control input-sm" placeholder="PO or Contract Number" value="' .$row['wpp_ponumber'].'">';
                  $salesorder = '<input type="text" name="wpp_salesorder" class="form-control input-sm" placeholder="Sales Order No" value="' .$row['wpp_salesorder'].'">';
                  $invoicedetails = '<textarea name="wpp_invoicedetails" class="form-control input-sm" placeholder="Invoice Notes" style="width:100%;">' .$row['wpp_invoicedetails'].'</textarea>';
                  $notes = '<textarea name="wpp_notes" class="form-control input-sm" placeholder="Delivery Notes" style="width:100%;">' .$row['wpp_notes'].'</textarea>';
                  $duedate = '<input type="text" name="wpp_duedate" class="form-control input-sm datepicker" placeholder="Invoice Due Date" value="' .$dued.'">';
                }
              ?>
              <tr><td width="130">Customer Name</td><td><a href="<?=$GLOBALS['base_url'];?>customers/view/<?=$cust['client_id'];?>" target="_blank"><?= $cust['client_customername'];?></a></td></tr>
              <tr><td>Customer Number</td><td><?= $cust['client_customerno'];?></td></tr>

              <?php
                if($row['leads_id']) {
              ?>
                  <tr><td>Lead</td><td><a href="<?=$GLOBALS['base_url'];?>wallprotex/leads/view/<?=$row['leads_id'];?>" target="_blank">View Lead</a></td></tr>
              <?php
                }
              ?>
              <!-- <tr><td>Project Name</td><td><?= $row['wpq_name'];?></td></tr> -->
              <!-- <tr><td>Project Type</td><td><?= $row['projecttype_name'];?></td></tr> -->
              <tr><td>Description</td><td><?= $row['wpq_description'];?></td></tr>
              <!-- <tr><td>Project Number</td><td><?= $row['wpq_number'];?></td></tr>
              <tr><td>Project City</td><td><?= $row['wpq_city'];?></td></tr>
              <tr><td>Project State</td><td><?= $row['wpq_state'];?></td></tr>
              <tr><td>Project Zip</td><td><?= $row['wpq_zip'];?></td></tr> -->
              <tr><td>Notes</td><td><?= $row['wpq_notes'];?></td></tr>
              <tr><td>Account Manager</td><td><?= $row['user_first'] . ' ' . $row['user_last'];?></td></tr>
              <tr><td>Due Date</td><td><?= $ddate; ?></td></tr>
              <tr><td>Shipping Method</td><td><?= $shipmethod; ?></td></tr>
              <tr><td>Final Shipping Cost</td><td>$<?= $finalshippingcost; ?></td></tr>
              <tr><td>Tracking No</td><td><?= $trackingno; ?></td></tr>
              <tr><td>Delivery Notes</td><td><?= $notes; ?></td></tr>
              <!-- <tr><td>Ship Date</td><td><?= $sdate;?></td></tr> -->
              <tr><td>Complete Date</td><td><?= $cdate;?></td></tr>
              <tr><td>Invoice Number</a></td><td><?= $invno;?> <a href="<?=$GLOBALS['base_url'];?>wallprotex/projects-invoice/view/<?=$row['wpp_id'];?>/?preview=true" target="_blank">(preview)</a></td></tr>
              <tr><td>PO or Contract Number</a></td><td><?= $pono;?></td></tr>
              <tr><td>Sales Order Number</a></td><td><?= $salesorder;?></td></tr>
              <!-- <tr><td>Invoice Due Date</a></td><td><?= $duedate;?></td></tr> -->
              <tr><td>Payment Terms</a></td><td><?= data_val('wpp_terms',@$row,array('','Net30','Credit Card at Shipment','Per Contract','Other (details in notes)'),true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='','');?></td></tr>
              <tr><td>Invoice Notes</a></td><td><?= $invoicedetails;?></td></tr>
            </tbody>
          </table>
        </div>
      </form>
      </div>

      <div class="col-md-12">
          <div class="quote-title">Actions <a href="#" class="btn btn-sm btn-light" data-type="18" data-user="<?=$_SESSION['user']['user_id'];?>" data-toggle="modal" data-target="#addactions">Sent Invoice</a> 
            <span class="icon-grp"><?php if($GLOBALS['action']!='edit') {?><img src="<?=$GLOBALS['base_url'];?>images/plus.png" data-toggle="modal" data-target="#addactions"><?php } ?></span></div>
          <?php
            $hidden='';
            $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by FROM wp_leads_actions JOIN wp_leads_action_types ON action_id = la_action_id JOIN users ON user_id = la_user_id WHERE la_wpp_id = {$GLOBALS['id']} AND la_deletedate IS NULL ORDER BY la_actiondate DESC";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              if($_SESSION['user']['user_ut_id']==1 || $_SESSION['user']['user_ut_id']==4 || $_SESSION['user']['user_ut_id']==5) {
                $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
              }
              echo '<table class="table table-condensed table-striped tableborder"><thead><tr><th>Action</th><th>Note</th><th>Response</th><th>Assigned To</th><th>Action Date</th><th>Completed</th><th></th></tr></thead><tbody>';
              while($actions = mysqli_fetch_assoc($r)) {
                $text = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $actions['la_note']);
                $response = preg_replace($url_regex, '<a href="$0" target="_blank" title="$0">$0</a>', $actions['la_response']);
                $overdue=$past='';
                $markcomplete = '<img src="' . $GLOBALS['base_url'] . '/images/checkmark.png" class="markcomplete" title="Mark Completed" data-target="#completeactions" data-toggle="tooltip"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editaction" title="Edit">';
                if(strtotime($actions['la_actiondate']) < strtotime(date('n/j/y',time()))) {
                  if(nullDate($actions['la_completedate'],'n/j/y','')!='') {
                    $past = 'past';
                    $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $actions['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
                  } else {
                    $overdue = 'overdue';
                  }
                }
                if(nullDate($actions['la_completedate'],'n/j/y','')!='') {
                  $past = 'past';
                  $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $actions['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
                }
                if(nullDate($actions['la_completedate'],'n/j/y','')=='') {
                  echo '<tr class="' . $overdue . ' ' . $past . ' actionrow actionitem" data=\'' . json_encode($actions, JSON_HEX_APOS) . '\' data-id="' . $actions['la_id'] . '" data-name="" data-table="wp_leads_actions"><td>' . $actions['action_title'] . '</td>
                  <td style="width:350px;max-width:350px;"><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                  <td style="width:350px;max-width:350px;"><div><p class="line-clamp line-clamp-2 mb-0">'.$response.'</p><span class="read-more">Read More</span></div></td>
                  <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                    <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';
                } else {
                  $hidden .= '<tr class="hiddenrows actionrow actionitem" data=\'' . json_encode($actions, JSON_HEX_APOS) . '\' data-id="' . $actions['la_id'] . '" data-name="" data-table="wp_leads_actions"><td>' . $actions['action_title'] . '</td>
                  <td style="width:350px;max-width:350px;"><div><p class="line-clamp line-clamp-2 mb-0">' . $text . '</p><span class="read-more">Read More</span></div></td>
                  <td style="width:350px;max-width:350px;"><div><p class="line-clamp line-clamp-2 mb-0">'.$response.'</p><span class="read-more">Read More</span></div></td>
                  <td>' . $actions['user_first'] . ' ' . $actions['user_last'] . '</td>
                    <td>' . date("n/j/Y",strtotime($actions['la_actiondate'])) . '</td><td>' . nullDate($actions['la_completedate'],'n/j/Y') . '</td><td>' . $markcomplete . @$del . '</td></tr>';
                }
              }
              if($hidden!='') {
                echo $hidden;
                echo '<tr><td colspan=6 align=center class="viewall">View All &#9660;</td></tr>';
              }
              echo '</tbody></table>';
            } else {

            }
          ?>

      </div>
<?php
  echo addActions($conn,'proj',$id);
  echo completeActions($conn);

  echo '<div id="editactions" class="modal " role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Action</h4>
        </div>
        <form method="POST" action="">
          <input type="hidden" name="la_id" value="">
          <div class="modal-body">
          <table class="table tableborder table-condensed">
            <tr><td>Type:</td><td>' . getActions($conn) . '</td></tr>
            <tr><td>Assign To:</td><td>' . getUsers(0,$conn) . '</td></tr>
            <tr><td>Action Date:</td><td><input type="text" class="form-control input-xs datepicker la_actiondate" value="" name="actiondate"></td></tr>
            <tr><td colspan=2><textarea class="form-control la_note" style="width:100%;" name="la_note" placeholder="Note"></textarea></td></tr>
            <tr><td colspan=2><textarea class="form-control la_response" style="width:100%;" name="la_response" placeholder="Response"></textarea></td></tr>
          </table>
          </div>
          <div class="modal-footer">
            <input type="submit" class="btn btn-primary" value="Save">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
        </form>                            
      </div>
    </div>
  </div>';

?>

      <div class="col-md-12" id="start-of-picklist">
          <div class="quote-title"><a href="<?= $GLOBALS['base_url'];?>wallprotex/picklist/view/<?=$id;?>" target="_blank">Picklist</a></div>
          <form name="wp-items" id="wp-items-form">
          <input type="hidden" name="wpq_id" value="<?=$id;?>">
          <table class="table table-condensed table-striped tableborder" data-id="<?=$id;?>">
          <tr><th>Series</th><th>Code</th><th>Name</th><th>Color</th><th>Source</th><th>Unit of <br>Measure</th><th>Quantity</th><th>Inventory</th><th class="aligncenter">Verified</th><th class="aligncenter">PO/WO Number</th><th class="aligncenter">Est Availability Date</th><th class="aligncenter">Ship Date</th></tr>


          <?php

            $quote = getQuoteArray($cust['wpq_id'],$conn,$id);
            if ($quote && isset($quote['picklist'])) {
              $pl = getQuoteDistinctItems($quote['picklist']);
            } else {
              $pl = [];
            }

//echo '<br>-----------------------------------------<br>';
$wp_sort = [];
$wppl_source = [];
$wp_name = [];
$wppl_id = [];


            foreach ($pl as $key => $row) {
              $wppl_source[$key]  = $row['wppl_source'];
              $wp_name[$key] = $row['wp_name'];
              $wp_sort[$key] = $row['wp_sort'];
              $wppl_id[$key] = $row['wppl_id'];
            }
//print_r($pl);

            array_multisort($wp_sort, SORT_ASC, $wppl_source, SORT_ASC, $pl);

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

              $dispqty = number_format(ceil(round($v['quote_quantity'],2)));
//echo $v['quote_quantity'];

              $in_stock = false;
              $q = "SELECT *
                FROM parts_inventory
                WHERE PartNumber = '".$v['wpcat_code'] . '-' . $v['wpcat2_code'] . '-' . $v['wpcat3_code'] . '-' . $v['wpw_code'].'-'.@$v['length_code'] . '-' . @$v['wpc_code'].'-'.@$v['wph_code']."'
                ORDER BY PartNumber";

              $rr = mysqli_query($conn,$q);
              if(mysqli_num_rows($rr)>0) {
                $in_stock = true;
              }
              $inventory = mysqli_fetch_assoc($rr);

              $inv = 'No';
              if($in_stock && $inventory['SumOfWeight'] >= $dispqty) {
                $inv = 'Yes';
              } elseif($in_stock && $inventory['SumOfWeight'] < $dispqty) {
                $inv = 'Partial ('.$inventory['SumOfWeight'].')';
              }


              if($GLOBALS['action']=='view') {
                if($v['wpppl_verifiedby']>0) {
                  $q = "SELECT * FROM users WHERE user_id = {$v['wpppl_verifiedby']}";
                  $rr = mysqli_query($conn,$q);
                  $verby = mysqli_fetch_assoc($rr);
                }
                if($v['wpppl_okby']>0) {
                  $q = "SELECT * FROM users WHERE user_id = {$v['wpppl_okby']}";
                  $rr = mysqli_query($conn,$q);
                  $okby = mysqli_fetch_assoc($rr);
                }
                if($v['wpppl_pickedby']>0) {
                  $q = "SELECT * FROM users WHERE user_id = {$v['wpppl_pickedby']}";
                  $rr = mysqli_query($conn,$q);
                  $pickby = mysqli_fetch_assoc($rr);
                }

                $ver = $v['wpppl_verifiedby']>0?substr($verby['user_first'], 0,1).substr($verby['user_last'], 0,1). ' - ' . date('n/j/y',strtotime($v['wpppl_verifydate'])) :'No';
                $ok = $v['wpppl_okby']>0?substr($okby['user_first'], 0,1).substr($okby['user_last'], 0,1). ' - ' . date('n/j/y',strtotime($v['wpppl_okdate'])) :'No';
                $po_wo = $v['wpppl_wo_po_number'];
                $estdelivery = nullDate($v['wpppl_estdeliverydate'],'n/j/Y','None');
                $shipdate = nullDate($v['wpppl_shipdate'],'n/j/Y','');
                if($v['wpppl_estdeliverydate'] && strtotime($v['wpppl_estdeliverydate'])>strtotime($deliv)) {
                  $estdelivery = '<span class="error">' . $estdelivery . '</span>';
                }
                $pick = $v['wpppl_pickedby']>0?substr($pickby['user_first'], 0,1).substr($pickby['user_last'], 0,1). ' - ' . date('n/j/y',strtotime($v['wpppl_pickdate'])) :'No';
              } else {
                $ver = '<input type="checkbox" name="verifiedcheck" class="input-sm verifiedcheck" data-id="' . $v['wpppl_id'] . '" ';
                if($v['wpppl_verifiedby']>0) {
                  $ver .= 'checked';
                }
                $ver .= '>';
                $ok = '<input type="checkbox" name="okcheck" class="input-sm okcheck" data-id="' . $v['wpppl_id'] . '" ';
                if($v['wpppl_okby']>0) {
                  $ok .= 'checked';
                }
                $ok .= '>';
                $d = $v['wpppl_estdeliverydate']==0?'':date('m/d/y', strtotime($v['wpppl_estdeliverydate']));
                $d = nullDate($v['wpppl_estdeliverydate'],'m/d/y');
                $shipd = nullDate($v['wpppl_shipdate'],'m/d/y');

                $po_wo = '<input type="text" class="po_wo" name="wpppl_wo_po_number" size="10" data-id="' . $v['wpppl_id'] . '" value="' . $v['wpppl_wo_po_number'] . '">';

                $estdelivery = '<input type="text" class="datepicker deliverydate" name="wpppl_estdeliverydate" size="10" data-id="' . $v['wpppl_id'] . '" value="' . $d . '">';
                $shipdate = '<input type="text" class="datepicker shipdate" name="wpppl_shipdate" size="10" data-id="' . $v['wpppl_id'] . '" value="' . $shipd . '">';

                $pick = '<input type="checkbox" name="pickedcheck" class="input-sm pickedcheck" data-id="' . $v['wpppl_id'] . '" ';
                if($v['wpppl_pickedby']>0) {
                  $pick .= 'checked';
                }
                $pick .= '>';
              }



              echo '<tr data-table="wp_quote_items-prod">
                <td>' . $v['wp_name'] . '</td>
                <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $v['wppl_id'] . '" target="_blank">' . $v['wpcat_code'] . '-' . $v['wpcat2_code'] . '-' . $v['wpcat3_code'] . '-' . $v['wpw_code'] . '</a>-'
                . @$v['length_code'] . '-' . @$v['wpc_code'] . '-' . strtoupper(@$v['wph_code']) . '</td><td>' . $v['wppl_name'] . '</td><td>' . $v['wpc_name'] . '</td><td>' . $v['wppl_source'] . '</td><td>' . $v['unit'] . '</td>
                <td><span class="qty">' . $dispqty . '</span></td>
                <td>' . $inv . '</td>
                <td align=center>' . $ver . '</td>
                <td align=center>' . $po_wo . '</td>
                <td align=center>' . $estdelivery . '</td>
                <td align=center>' . $shipdate . '</td>
                </tr>';
            }
//echo $grandtot.' - '.$shipping.' - '.$totaldiscount;

            $min = 0;
            foreach (@$minimum as $kk => $vv) {
              $min = $min + $vv['charge'];
            }
            echo '<tr><td colspan=12>Total: $' . number_format($cust['wpq_value'],2) . '</td></tr></table>';
            ?>

          </form>
        </div>
      </div>
      <div class="container">
        <div class="row">

        <?php do_documentcenter('project',$GLOBALS['id'],5,$conn);?>
      </div>
    </div>

<?php
    } else {
?>
    <div class="row">
      <div class="col-md-12">
        <div class="boxheader">Wallprotex Projects</div>
        <table class="table table-striped table-condensed table-hover sort-table">
        <thead>
        <tr class="exclude avoid-hover"><th>Project No</th><th>Name</th><th>Quote</th><th>Customer</th><th>Created Date</th><th>Ship Date</th><th>Acct Mgr</th><th>Open Actions</th><th>Value</th><th></th></tr>
        </thead>
        <?php
          $q = "SELECT DISTINCT *, 
                CASE 
                  WHEN wpq_deliverydate < '1970-12-01' THEN '2100-01-01'
                  ELSE wpq_deliverydate
                END AS dateorder, 
                (SELECT la_id FROM wp_leads_actions WHERE la_wpp_id = wpp_id AND la_completedate IS NULL LIMIT 1) AS la_id
            FROM wp_projects 
            JOIN wp_quotes on wpq_id = wpp_wpq_id
            JOIN clients ON client_id = wpq_client_id
            LEFT OUTER JOIN users ON user_id = wpq_user_id
            WHERE (wpp_deletedate IS NULL OR wpp_deletedate < '1980-01-01')
            AND (wpp_completedate IS NULL
              OR wpp_completedate < '1970-12-01')
            ORDER BY dateorder ASC";
//echo $q;
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $date = ($row['wpq_deliverydate']==0 || date("Y",strtotime($row['wpq_deliverydate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));
              $open = 'No';
              if($row['la_id']!='') {
                $open = '<span class="error">Yes</span>';
              }
//
              echo '<tr class="pointer" onClick="window.open(\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['wpp_id'] . '\')" data-id="' . $row['wpp_id'] . '" data-name="" data-table="wp_projects">
                <td>' . $row['wpp_id'] . '</td><td>' . $row['wpq_name'] . '</td><td>' . $row['wpq_id'] . '</td><td>' . $row['client_customername'] . '</td><td>' . date("n/j/Y", strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td><td>'.@$row['user_first']. ' '. $row['user_last'] .'</td><td>'.$open.'</td><td class="text-right">$'.number_format($row['wpq_value'],2).'</td><td>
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
