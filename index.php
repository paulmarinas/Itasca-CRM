<?php
  $page='home';
  include_once('./includes/header.php');
  if(isset($_GET['do'])) {
    if($_GET['do']=='accept') {
      if($_GET['table']=='clients') {
        $q = "UPDATE clients c
          JOIN clients_temp ct on ct.client_customerno = c.client_customerno
          SET 
             c.client_ardivisionno = ct.client_ardivisionno, 
             c.client_customername = ct.client_customername, 
             c.client_addressline1 = ct.client_addressline1, 
             c.client_addressline2 = ct.client_addressline2, 
             c.client_addressline3 = ct.client_addressline3, 
             c.client_city = ct.client_city, 
             c.client_state = ct.client_state, 
             c.client_zipcode = ct.client_zipcode,
             c.client_countrycode = ct.client_countrycode, 
             c.client_telephoneno = ct.client_telephoneno, 
             c.client_telephoneext = ct.client_telephoneext, 
             c.client_faxno = ct.client_faxno, 
             c.client_emailaddress = ct.client_emailaddress, 
             c.client_urladdress = ct.client_urladdress,
             c.client_defaultcreditcardpmttype = ct.client_defaultcreditcardpmttype, 
             c.client_contactcode = ct.client_contactcode, 
             c.client_shipmethod = ct.client_shipmethod, 
             c.client_taxschedule = ct.client_taxschedule, 
             c.client_taxexemptno = ct.client_taxexemptno, 
             c.client_termscode = ct.client_termscode,
             c.client_salespersondivisionno = ct.client_salespersondivisionno, 
             c.client_salespersonno = ct.client_salespersonno, 
             c.client_comment = ct.client_comment, 
             c.client_sortfield = ct.client_sortfield, 
             c.client_dateestablished = ct.client_dateestablished, 
             c.client_avgdayspaymentinvoice = ct.client_avgdayspaymentinvoice,
             c.client_updatedate = NOW(),
             c.client_updatedby = 0";
          $r = mysqli_query($conn,$q);

          $q ="DELETE FROM clients_temp";
          $r = mysqli_query($conn,$q);
          echo '<script>window.location.href="' . $GLOBALS['base_url'] . '";</script>';
      } elseif($_GET['table']=='materials') {
          $q = "UPDATE materials c
            JOIN materials_temp ct on ct.ItemCode = c.ItemCode
            SET 
              c.ItemCode = ct.ItemCode, c.ItemType = ct.ItemType, c.ItemCodeDesc = ct.ItemCodeDesc, c.ExtendedDescriptionKey = ct.ExtendedDescriptionKey, c.UseInAR = ct.UseInAR, 
              c.UseInSO = ct.UseInSO, c.UseInPO = ct.UseInPO, c.UseInBM = ct.UseInBM, c.CalculateCommission = ct.CalculateCommission, c.DropShip = ct.DropShip, c.EBMEnabled = ct.EBMEnabled, c.PriceCode = ct.PriceCode, 
              c.PrintReceiptLabels = ct.PrintReceiptLabels, c.AllocateLandedCost = ct.AllocateLandedCost, c.WarrantyCode = ct.WarrantyCode, c.SalesUnitOfMeasure = ct.SalesUnitOfMeasure, c.PurchaseUnitOfMeasure = ct.PurchaseUnitOfMeasure, 
              c.StandardUnitOfMeasure = ct.StandardUnitOfMeasure, c.PostToGLByDivision = ct.PostToGLByDivision, c.SalesAcctKey = ct.SalesAcctKey, c.CostOfGoodsSoldAcctKey = ct.CostOfGoodsSoldAcctKey, 
              c.InventoryAcctKey = ct.InventoryAcctKey, c.PurchaseAcctKey = ct.PurchaseAcctKey, c.ManufacturingCostAcctKey = ct.ManufacturingCostAcctKey, c.TaxClass = ct.TaxClass, c.PurchasesTaxClass = ct.PurchasesTaxClass, 
              c.ProductLine = ct.ProductLine, c.ProductType = ct.ProductType, c.Valuation = ct.Valuation, c.DefaultWarehouseCode = ct.DefaultWarehouseCode, c.PrimaryAPDivisionNo = ct.PrimaryAPDivisionNo, 
              c.PrimaryVendorNo = ct.PrimaryVendorNo, c.ImageFile = ct.ImageFile, c.Category1 = ct.Category1, c.Category2 = ct.Category2, c.Category3 = ct.Category3, c.Category4 = ct.Category4, 
              c.ExplodeKitItems = ct.ExplodeKitItems, c.ShipWeight = ct.ShipWeight, c.RestockingMethod = ct.RestockingMethod, c.StandardUnitCost = ct.StandardUnitCost, c.StandardUnitPrice = ct.StandardUnitPrice, 
              c.CommissionRate = ct.CommissionRate, c.BaseCommAmt = ct.BaseCommAmt, c.PurchaseUMConvFctr = ct.PurchaseUMConvFctr, c.SalesUMConvFctr = ct.SalesUMConvFctr, c.Volume = ct.Volume, c.RestockingCharge = ct.RestockingCharge, 
              c.ProcurementType = ct.ProcurementType, c.DateCreated = ct.DateCreated, c.TimeCreated = ct.TimeCreated, c.UserCreatedKey = ct.UserCreatedKey, c.DateUpdated = ct.DateUpdated, c.TimeUpdated = ct.TimeUpdated, 
              c.UserUpdatedKey = ct.UserUpdatedKey, c.UDF_STD_COST_DATE = ct.UDF_STD_COST_DATE, c.AllowBackOrders = ct.AllowBackOrders, c.AllowReturns = ct.AllowReturns, c.AllowTradeDiscount = ct.AllowTradeDiscount, 
              c.InactiveItem = ct.InactiveItem, c.ConfirmCostIncrInRcptOfGoods = ct.ConfirmCostIncrInRcptOfGoods, c.LastSoldDate = ct.LastSoldDate, c.LastReceiptDate = ct.LastReceiptDate, c.SalesPromotionCode = ct.SalesPromotionCode, 
              c.SaleStartingDate = ct.SaleStartingDate, c.SaleEndingDate = ct.SaleEndingDate, c.SaleMethod = ct.SaleMethod, c.NextLotSerialNo = ct.NextLotSerialNo, c.InventoryCycle = ct.InventoryCycle, c.RoutingNo = ct.RoutingNo, 
              c.PlannerCode = ct.PlannerCode, c.BuyerCode = ct.BuyerCode, c.LowLevelCode = ct.LowLevelCode, c.PlannedByMRP = ct.PlannedByMRP, c.VendorItemCode = ct.VendorItemCode, c.SetupCharge = ct.SetupCharge, 
              c.AttachmentFileName = ct.AttachmentFileName, c.ItemImageWidthInPixels = ct.ItemImageWidthInPixels, c.ItemImageHeightInPixels = ct.ItemImageHeightInPixels, c.LastTotalUnitCost = ct.LastTotalUnitCost, 
              c.AverageUnitCost = ct.AverageUnitCost, c.SalesPromotionPrice = ct.SalesPromotionPrice, c.SuggestedRetailPrice = ct.SuggestedRetailPrice, c.SalesPromotionDiscountPercent = ct.SalesPromotionDiscountPercent, 
              c.TotalQuantityOnHand = ct.TotalQuantityOnHand, c.AverageBackOrderFillDays = ct.AverageBackOrderFillDays, c.LastAllocatedUnitCost = ct.LastAllocatedUnitCost, c.TotalInventoryValue = ct.TotalInventoryValue, c.CommentText = ct.CommentText, 
              c.material_updatedate = NOW(),
              c.material_updatedby = 0";
          $r = mysqli_query($conn,$q);

          $q ="DELETE FROM materials_temp";
          $r = mysqli_query($conn,$q);
          echo '<script>window.location.href="' . $GLOBALS['base_url'] . '";</script>';
      }
    }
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
    if(@$_POST['la_id']!='' && isset($_POST['editaction'])) {
      $q = "UPDATE wp_leads_actions
        SET la_action_id = {$_POST['action_id']},
          la_user_id = {$_POST['user_id']},
          la_note = '" . mysqli_escape_string($conn,$_POST['la_note']) . "',
          la_response = '" . mysqli_escape_string($conn,$_POST['la_response']) . "',
          la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "'
        WHERE la_id = {$_POST['la_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
    } else {
      if(@$_POST['markcomplete']) {
        $completed = 'NOW()';
      } else {
        $completed = 'NULL';
      }
      $q = "INSERT INTO wp_leads_actions (la_leads_id,la_client_id, la_wpp_id, la_action_id, la_note, la_user_id, la_actiondate, la_updatedby, la_updatedate,la_completedate)
        SELECT {$_POST['leads_id']}, {$_POST['client_id']}, {$_POST['la_wpp_id']}, {$_POST['action_id']}, '" . mysqli_escape_string($conn,$_POST['notes']) . "', {$_POST['user_id']}, '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "',
          {$_SESSION['user']['user_id']}, NOW(), $completed
        FROM DUAL WHERE NOT EXISTS (SELECT * FROM wp_leads_actions 
            WHERE la_leads_id = 0 
            AND la_action_id = {$_POST['action_id']} 
            AND la_user_id = {$_POST['user_id']} 
            AND la_note = '" . mysqli_escape_string($conn,$_POST['notes']) . "'
            AND la_actiondate = '" . date("Y-m-d",strtotime($_POST['actiondate'])) . "')";
//echo $q;
        $r = mysqli_query($conn,$q);
        $iid = mysqli_insert_id($conn);
        NotifyAction($iid,$conn);
    }
    if($r===true) {
      //echo '<script>window.location.href="' . $GLOBALS['base_url'] . '";</script>';
    }
  }

  if(isset($_GET['incomplete'])) {
    $q = "UPDATE wp_leads_actions SET la_completedate = NULL, la_complete = NULL WHERE la_id = {$_GET['incomplete']}";
    $r = mysqli_query($conn,$q);

    if($r===true) {
      echo '<script>window.location.href="' . $GLOBALS['base_url'] . '";</script>';
    }
  }
  //$view = isset($_COOKIE['action-view'])?$_COOKIE['action-view']:'upcoming';
  $view = 'upcoming';

?>

  
    <div class="row">
      <div class="col-12 col-md-8">
        <div class="boxheader">
          <a href="<?= $GLOBALS['base_url'];?>actions/">Action List</a><input type="button" value="Add" class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#addactions">
        </div>
        <div class="actionmenu">
          <div class="actionmenuitem <?php echo $view=='upcoming'?'active':'';?>" data-val="upcoming">Upcoming</div><div class="actionmenuitem <?php echo $view=='week'?'active':'';?>" data-val="week">Week</div><div class="actionmenuitem <?php echo $view=='month'?'active':'';?>" data-val="month">Month</div>
        </div>
        <table class="table table-striped tableborder table-condensed actionview <?php echo $view!='upcoming'?'collapse':'';?>" data-name="upcoming">
          <tr><th>Action</th><th>Regarding</th><th>Note</th><th>Assigned By</th><th>Action Date</th><th>Completed</th><th></th></tr>
      <?php 
       /* $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
          FROM wp_leads_actions 
          JOIN wp_leads_action_types ON action_id = la_action_id
          LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
          JOIN users ON user_id = la_updatedby
          WHERE la_user_id = {$_SESSION['user']['user_id']} 
          AND (la_completedate IS NULL
            OR la_actiondate > DATE_ADD(NOW(), INTERVAL -1 WEEK))
          ORDER BY la_completedate, la_actiondate";*/

      if (isset($_SESSION['user']) && isset($_SESSION['user']['user_id'])) {
        $q = "SELECT wp_leads_actions.*, CONCAT(user_first,' ', user_last) AS assigned_by, leads_id, leads_title, client_customername, wpq_name, user_first, user_last, action_title
          FROM wp_leads_actions 
          JOIN wp_leads_action_types ON action_id = la_action_id
          LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
          LEFT OUTER JOIN clients ON client_id = la_client_id
          LEFT OUTER JOIN wp_projects ON wpp_id = la_wpp_id
          LEFT OUTER JOIN wp_quotes ON wpq_id = wpp_wpq_id
          JOIN users ON user_id = la_updatedby
          WHERE la_user_id = {$_SESSION['user']['user_id']} 
          AND (la_completedate IS NULL OR la_completedate = '0000-00-00 00:00:00')
          AND la_deletedate IS NULL
          ORDER BY IFNULL(la_completedate, '0000-00-00 00:00:00'), la_actiondate";
//echo $q;
        $r = mysqli_query($conn,$q);
      } else {
        $r = false;
      }
        if($r && mysqli_num_rows($r)>0) {
          if($_SESSION['user']['user_ut_id']==1 || $_SESSION['user']['user_ut_id']==4 || $_SESSION['user']['user_ut_id']==5) {
            $del = '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
          }

          while($action = mysqli_fetch_assoc($r)) {
            $overdue=$past='';
            $markcomplete = '<img src="' . $GLOBALS['base_url'] . '/images/checkmark.png" class="markcomplete" title="Mark Completed" data-target="#completeactions" data-toggle="tooltip"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit editaction" title="Edit">';
            if(strtotime($action['la_actiondate']) < strtotime(date('n/j/y',time()))) {
              if(nullDate($action['la_completedate'],'n/j/y','')!='') {
                $past = 'past';
                $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $action['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
              } else {
                $overdue = 'overdue';
              }
            }
            if(nullDate($action['la_completedate'],'n/j/y','')!='') {
              $past = 'past';
              $markcomplete = '<a href="' . $GLOBALS['base_url'] . '?incomplete=' . $action['la_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/undo.png" class="undo undoaction" title="Mark Incomplete">';
            }
            $regarding='';
            if($action['la_leads_id']>0) {
              $regarding = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $action['leads_id'] . '" target="_blank">' . $action['leads_title'] . '</a>';
            } elseif($action['la_client_id']>0) {
              $regarding = '<a href="' . $GLOBALS['base_url'] . 'customers/view/' . $action['la_client_id'] . '" target="_blank">' . $action['client_customername'] . '</a>';
            } elseif($action['la_wpp_id']>0) {
              $regarding = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $action['la_wpp_id'] . '" target="_blank">' . $action['wpq_name'] . '</a>';
            }
            $action['la_note'] = str_replace("'", "&#39;", $action['la_note']);
            $json_ary = htmlspecialchars(json_encode($action), ENT_QUOTES, 'UTF-8');
            echo '<tr data=\'' . $json_ary . '\'  data-id="' . $action['la_id'] . '" data-name="" data-table="wp_leads_actions" class="actionrow actionitem ' . $overdue . ' ' . $past . '">
              <td>' . $action['action_title'] . '</td>
                <td>' . $regarding . '</td>
                <td>' . get_excerpt($action['la_note'],50) . '</td><td>' . $action['user_first'] . ' ' . $action['user_last'] . '</td>
              <td>' . date("n/j/Y",strtotime($action['la_actiondate'])) . '</td><td>' . nullDate($action['la_completedate'],'n/j/Y','') . '</td><td>' . $markcomplete . @$del .'</td></tr>';
          }
        } else {
          echo '<tr><td colspan=6>No Pending Actions</td></tr>';
        }
      ?>
        </table>

        <div class="actionview <?php echo $view!='week'?'collapse':'';?>" data-name="week">
          <div class="gotocurrent" data-month="<?= date("n"); ?>" data-year="<?= date("Y"); ?>" data-type="week" data-week="<?= date("W"); ?>">Go To Current Week</div>
          <div class="calholder">
            <?php echo draw_calendar(date("W"),date("Y"), $conn, 2, "week","action",false); ?>
            
            <?php //echo draw_calendar($week,$year,$conn,$weeks=3,"day",$type="schedule",$order_id=false); ?>
          </div>
        </div>
        <div class="actionview <?php echo $view!='month'?'collapse':'';?>" data-name="month">
          <div class="gotocurrent" data-month="<?= date("n"); ?>" data-year="<?= date("Y"); ?>" data-type="month" data-week="">Go To Current Month</div>
          <div class="calholder">
            <?php //echo draw_calendar($month = date("n"),$year = date("Y"),$conn); ?>
            <?php echo draw_calendar(date("W"),date("Y"), $conn, 4, "week","action",false); ?>
          </div>
        </div>

        <?php
          if($_SESSION['user']['user_type']=="Admin") {
?>
        <div class="boxheader">Import Audit</div>
<?php
            $q = "SELECT * FROM clients_temp";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              $table = '<h4>Customer Records Audit</h4>';

              $table .= '<br><a href="?do=accept&table=clients">Accept All</a>';

              while($row = mysqli_fetch_assoc($r)) {

                $table .= '';
                $q = "SELECT * FROM clients LEFT OUTER JOIN users ON user_id = client_updatedby WHERE client_customerno = {$row['client_customerno']} ";
                $rr = mysqli_query($conn,$q);
                while($row2 = mysqli_fetch_assoc($rr)) {
                $table .= '<table class="table table-striped tableborder table-condensed audittable">
                  <tr><th style="width:140px;"></th><th style="width:230px;">From Database</th><th>From Import</th></tr>
                    <tr><td>Customer No</td><td>' . $row2['client_customerno'] . '</td><td>' . $row['client_customerno'] . '</td>
                      </tr>
                    <tr><td>Customer Name</td><td>' . $row2['client_customername'] . '</td><td>' . $row['client_customername'] . '</td></tr>';
                $r1 = '';
                  foreach ($client_arr as $k => $v) {
                    if($row[$v]!=$row2[$v]) {
                      if($v!='client_customername') {
                        $r1 .= '<tr><td>' . $k . '</td><td>' . $row2[$v] . '</td><td>' . $row[$v] . '</td></tr>';
                      }
                    }
                  }
                  $up = $row2['user_first']==''?'Previous Import':$row2['user_first'] . ' ' . $row2['user_last'];
                  $date = $row2['client_updatedate']==''?'':date("n/j/Y g:ia", strtotime($row2['client_updatedate']));
                  $r1 .= '<tr><td>Updated By</td><td>' . $up . '</td><td></td></tr>';
                  $r1 .= '<tr><td>Updated</td><td>' . $date . '</td><td></td></tr>';
                  $r1 .= '<tr><td>Action</td><td><a href="#" class="acceptrec" data-table="clients" data-id="' . $row['client_customerno'] . '">Accept</a></td>
                    <td><a href="#" class="acceptrec" data-table="clients_temp" data-id="' . $row['client_customerno'] . '">Accept</a></td>
                    </tr>';
                  $table .= $r1;
                  $table .= '';
                  $r1 .= '</td>';
                } // while row2

              } // while $row
              $table .= '</tr></table>';
              echo $table;
            } else {
              echo '<br>No customer records to audit.';
            }


            $q = "SELECT * FROM materials_temp";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              $table = '<h4>Materials Records Audit - ' . mysqli_num_rows($r) . ' Records</h4>';
              $table .= '<br><a href="?do=accept&table=materials">Accept All</a>';
              while($row = mysqli_fetch_assoc($r)) {
                $table .= '';
                $q = "SELECT * FROM materials LEFT OUTER JOIN users ON user_id = material_updatedby WHERE ItemCode = '" . mysqli_escape_string($conn, $row['ItemCode']) . "'  ";
//echo $q;
                $rr = mysqli_query($conn,$q);
                while($row2 = mysqli_fetch_assoc($rr)) {
                $table .= '<table class="table table-striped tableborder table-condensed audittable">
                  <tr><th style="width:140px;"></th><th style="width:230px;">From Database</th><th>From Import</th></tr>
                    <tr><td>Item Code</td><td>' . $row2['ItemCode'] . '</td><td>' . $row['ItemCode'] . '</td>
                      </tr>
                    <tr><td>Description</td><td>' . $row2['ItemCodeDesc'] . '</td><td>' . $row['ItemCodeDesc'] . '</td></tr>';
                $r1 = '';

                  $up = $row2['user_first']==''?'Previous Import':$row2['user_first'] . ' ' . $row2['user_last'];
                  $date = $row2['material_updatedate']==''?'':date("n/j/Y g:ia", strtotime($row2['material_updatedate']));
                  $r1 .= '<tr><td>Updated By</td><td>' . $up . '</td><td></td></tr>';
                  $r1 .= '<tr><td>Updated</td><td>' . $date . '</td><td></td></tr>';
                  $r1 .= '<tr><td>Action</td><td><a href="#" class="acceptrec" data-table="materials" data-id="' . $row['ItemCode'] . '">Accept</a></td>
                    <td><a href="#" class="acceptrec" data-table="materials_temp" data-id="' . $row['ItemCode'] . '">Accept</a></td>
                    </tr>';
                  $table .= $r1;
                  $table .= '';
                } // while row2

              } // while $row
              $r1 .= '</td>';
              $table .= '</tr></table>';
              echo $table;
            } else {
              echo '<br>No materials records to audit.';
            }

?>

<?php
          }
          echo '<div class="boxheader">Quick Links</div>
            <ul>
              <li><a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/add">New Wallprotex Quote</a></li>
              <li><a href="' . $GLOBALS['base_url'] . 'customers/add">New Customer</a></li>
              <li><a href="' . $GLOBALS['base_url'] . 'wallprotex/projects/">Projects List</a></li>
              <li><a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/">All Leads</a></li>
            </ul>';
        ?>

        <div class="boxheader">Completed Actions <span class="float-right"><a href="#" class="small smalllink dismissall" data-id="all">Dismiss All</a></span></div>
        <table class="table table-striped tableborder table-condensed">
          <tr>
            <th>Type</th>
            <th>Reference</th>
            <th>Action</th>
            <th>Response</th>
            <th>Assigned To</th>
            <th>Completed</th>
            <th></th>
          </tr>
        <?php
          $q = "SELECT DISTINCT *
            FROM wp_leads_actions 
            JOIN wp_leads_action_types ON action_id = la_action_id
            JOIN users ON user_id = la_user_id
            LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
            LEFT OUTER JOIN clients ON client_id = la_client_id
            LEFT OUTER JOIN wp_projects ON wpp_id = la_wpp_id
            LEFT OUTER JOIN wp_quotes ON wpq_id = wpp_wpq_id
            WHERE la_dismissdate IS NULL
            AND la_completedate IS NOT NULL
            AND la_updatedby = {$_SESSION['user']['user_id']}
            ORDER BY la_completedate DESC";
          $r = mysqli_query($conn, $q);
          while($row = mysqli_fetch_assoc($r)) {
            if($row['leads_id']!='') {
              $url = $GLOBALS['base_url'].'wallprotex/leads/view/'.$row['leads_id'];
              $title = 'Lead: '.$row['leads_title'];
            } elseif($row['client_id']!='') {
              $url = $GLOBALS['base_url'].'customers/view/'.$row['client_id'];
              $title = 'Customer: '.$row['client_customername'];
            } elseif($row['wpp_id']!='') {
              $url = $GLOBALS['base_url'].'wallprotex/projects/view/'.$row['wpp_id'];
              $title = 'Quote: '.$row['wpq_name'];
            }

            echo '<tr class="dismiss-action-row">
              <td nowrap>' . $row['action_title'] . '</td>
              <td><a href="'.$url.'/" target="_blank">'.$title.'</a></td>
              <td>' . $row['la_note'] . '</td>
              <td>' . $row['la_response'] . '</td>
              <td>'.$row['user_first'].' '.$row['user_last'].'</td>
              <td>' . nullDate($row['la_completedate'],'n/j/y') . '</td>
              <td><a href="#" class="dismissaction" data-id="'.$row['la_id'].'"><i class="fal fa-times fa-2x p-2"></i></a></td>
            </tr>';
          }
        ?>
        </table>


      <?php

        echo completeActions($conn);
        echo addActions($conn);
      ?>
        <div id="editactions" tabindex="-1" class="modal" role="dialog">
          <div class="modal-dialog modal-lg">
            <div class="modal-content" role="document">
              <div class="modal-header">
                <h5 class="modal-title">Action</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form method="POST" action="">
                <div class="modal-body">
                  <input type="hidden" name="la_id" value="">
                  <input type="hidden" name="editaction" value="true">
                  <table class="table tableborder table-condensed">
                    <tr><td>Type:</td><td><?= getActions($conn);?></td></tr>
                    <tr><td>Assign To:</td><td><?= getUsers(0,$conn);?></td></tr>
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
        </div>















      <?php
/*
        $q = "SELECT * FROM clients WHERE client_user_id = {$_SESSION['user']['user_id']} ORDER BY IFNULL(client_tier,100), client_customername LIMIT 20";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          echo '<div class="col-md-4">
            <div class="boxheader"><a href="' . $GLOBALS['base_url'] . 'my-customers/">Top Customers</a></div>
            <table class="table table-striped tableborder table-condensed">
            <tr><th>Cust No</th><th>Customer Name</th><th>Tier</th></tr>';
          while($row = mysqli_fetch_assoc($r)) {
            echo '<tr><td>' . $row['client_customerno'] . '</td><td><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '" target="_blank">' . $row['client_customername'] . '</a></td><td>' . $row['client_tier'] . '</td></tr>';
          }
          echo '</table></div>';
*/
?>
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
            AND wpq_user_id = {$_SESSION['user']['user_id']}
            -- AND wpq_user_id = 21
            ORDER BY dateorder ASC";
//echo $q;
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
?>
    <div class="col-md-4">
      <div class="boxheader"><a href="' . $GLOBALS['base_url'] . 'my-customers/">Open Projects</a></div>
        <table class="table table-striped table-condensed table-hover">
        <thead>
        <tr class="exclude avoid-hover"><th>Name</th><th>Customer</th><th>Created Date</th><th>Ship Date</th><th>Open Actions</th></tr>
        </thead>
<?php
            while($row = mysqli_fetch_assoc($r)) {
              $date = (strpos($row['wpq_deliverydate'],'0000') !== false || $row['wpq_deliverydate']==0 || date("Y",strtotime($row['wpq_deliverydate']))==1969)?'Not Set':date("n/j/Y", strtotime($row['wpq_deliverydate']));
              $open = 'No';
              if($row['la_id']!='') {
                $open = '<span class="error">Yes</span>';
              }
//
              echo '<tr class="pointer" onClick="window.open(\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['wpp_id'] . '\')" data-id="' . $row['wpp_id'] . '" data-name="" data-table="wp_projects">
                <td>' . $row['wpq_name'] . '</td><td>' . $row['client_customername'] . '</td><td>' . date("n/j/Y", strtotime($row['wpq_createdate'])) . '</td><td>' . $date . '</td><td>'.$open.'</td></tr>';
            }
        ?>
        </table>
      </div>
        <?php

        } else {
        ?>

          <div class="col-12 col-md-4">
            <div class="boxheader">Overlapping Parts</div>
            <table class="table table-striped tableborder table-condensed">
        <?php
          $q = "SELECT * FROM schedule JOIN orders ON order_id = sched_order_id JOIN parts ON part_id = order_part_id WHERE sched_endtime > NOW()";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $q = "SELECT * 
                FROM schedule 
                JOIN orders ON order_id = sched_order_id
                JOIN parts ON part_id = order_part_id
                WHERE sched_id > {$row['sched_id']} 
                AND sched_line_id = {$row['sched_line_id']} 
                AND sched_endtime > NOW() 
                  AND (sched_starttime > '{$row['sched_starttime']}' AND sched_starttime < '{$row['sched_endtime']}' 
                    OR sched_endtime > '{$row['sched_starttime']}' AND sched_endtime < '{$row['sched_endtime']}')";
              $rr = mysqli_query($conn,$q);
              if(mysqli_num_rows($rr)>0) {
                while($rrow = mysqli_fetch_assoc($rr)) {
                  echo '<tr><td><a href="'.$GLOBALS['base_url'].'orders/view/'.$row['order_id'].'/" target="_blank">'.$row['part_number'].'</a><br>('.date('n/j/Y g:ia',strtotime($row['sched_starttime'])).' - '.date('n/j/Y g:ia',strtotime($row['sched_endtime'])).')</td>
                    <td><a href="'.$GLOBALS['base_url'].'orders/view/'.$rrow['order_id'].'/" target="_blank">'.$rrow['part_number'].'</a><br>('.date('n/j/Y g:ia',strtotime($rrow['sched_starttime'])).' - '.date('n/j/Y g:ia',strtotime($rrow['sched_endtime'])).')</td></tr>';
                }
              }

            }
          }
      ?>
        </table>


        <div class="boxheader">Recent Parts</div>
        <table class="table table-striped table-hover tableborder table-condensed">
          <tr><th>Part No</th><th>Customer</th><th>Created</th></tr>
        <?php
          $q = "SELECT DISTINCT part_id, part_number, client_customername, part_createdate  
            FROM parts 
            JOIN quotes ON quote_id = part_quote_id 
            JOIN quotelengths ON ql_length = part_length 
            JOIN clients ON client_id = quote_client_id
            ORDER BY part_createdate DESC
            LIMIT 10";
          $r = mysqli_query($conn, $q);
          while($row = mysqli_fetch_assoc($r)) {
            echo '<tr onClick="location.href=\'' . $GLOBALS['base_url'] . 'view/' . $row['part_id'] . '\'"><td>' . $row['part_number'] . '</td><td>' . $row['client_customername'] . '</td><td>' . 
              date('n/j/Y',strtotime($row['part_createdate'])) . '</td></tr>';
          }
        ?>
        </table>


        <div class="boxheader">Recent Projects</div>
        <table class="table table-striped table-hover tableborder table-condensed">
          <tr><th>Project No</th><th>Quote No</th><th>Customer</th></tr>
        <?php
          $q = "SELECT DISTINCT wpp_id, client_customername, wpq_id
            FROM wp_projects 
            JOIN wp_quotes ON wpq_id = wpp_wpq_id
            JOIN clients ON client_id = wpq_client_id
            ORDER BY wpp_id DESC
            LIMIT 10";
          $r = mysqli_query($conn, $q);
          while($row = mysqli_fetch_assoc($r)) {
            echo '<tr onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['wpp_id'] . '\'"><td>' . $row['wpp_id'] . '</td><td>' . $row['wpq_id'] . '</td><td>' . 
              $row['client_customername'] . '</td></tr>';
          }
        ?>
        </table>

      </div> <!-- col 4 -->
      <?php
        }

      ?>

      <div class="col-md-8">



      </div>


    </div> <!-- row -->

<?php
//echo ini_get("session.gc_maxlifetime");
//echo phpinfo();

/*
$q = "SELECT * FROM wp_quotes WHERE wpq_value = 0 AND wpq_deletedate IS NULL LIMIT 100";
$r = mysqli_query($conn,$q);
if(mysqli_num_rows($r)>0) {
  while($row = mysqli_fetch_assoc($r)) {
    updateQuoteValue($row['wpq_id'],$conn);
  }
}

$q = "SELECT * FROM wp_quotes WHERE wpq_value = 0 AND wpq_deletedate IS NULL ";
$r = mysqli_query($conn,$q);
if(mysqli_num_rows($r)>0) {
  echo mysqli_num_rows($r) .' remaining';
}
                  
*/



  include_once('./includes/footer.php');
?>
