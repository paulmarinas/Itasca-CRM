<?php
  include_once('./includes/header.php');
  
  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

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


?>

    <div class="row">
      <div class="col-md-12">
        Use this form to upload new exports from your materials and client lists.  <br><br>*Please note that with large files, it may take several minutes to fully process them.
        <br /><br /><form enctype="multipart/form-data" action="" method="POST" id="uploadfrm">
          <input type="hidden" name="MAX_FILE_SIZE" value="150000" />
          <input type="hidden" name="importtable" value="materials_temp" />
          <input name="uploadedfile" type="file" class="uploadedfile" /><br />
          <input type="button" value="Upload File" class="btn btn-primary importupload" />
        </form>
        <div class="mssg"></div>
        <br /><br />
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
