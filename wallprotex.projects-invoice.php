<?php
  include_once('./includes/simple-header.php');
  require_once('./includes/mpdf/vendor/autoload.php');

  $font = 12;
  $tblfont = 13;

  if(@$_GET['preview']) {
    $font = 16;
    $tblfont = 14;
  }


  $q = "SELECT *
    FROM wp_projects 
    JOIN wp_quotes ON wpq_id = wpp_wpq_id 
    JOIN clients ON client_id = wpq_client_id
    LEFT OUTER JOIN users ON user_id = wpq_user_id
    WHERE wpp_id = $id";
  $r = mysqli_query($conn,$q);
  $row = mysqli_fetch_assoc($r);

  $q = "SELECT * 
    FROM clients 
    JOIN wp_quotes ON wpq_client_id = client_id
    JOIN wp_projects ON wpp_wpq_id = wpq_id
    WHERE wpp_id = $id";
  $r = mysqli_query($conn,$q);
  $cust = mysqli_fetch_assoc($r);
  $invoiceno = $row['wpp_invoiceno'];
  $discount = $row['wpq_discount'];
  $invoicedetails = $row['wpp_invoicedetails'];
  $shipping = $row['wpq_shipping'] + $row['wpq_additionalshipping'] + $row['wpq_freight'];
  $tax = $row['wpq_taxed'];
  $labor = $row['wpq_labor'];
  $handling = @$row['wpq_handling_ah_amt']+@$row['wpq_handling_lp_amt']+@$row['wpq_handling_lp_res_amt'];
  $quotevalue = getQuoteTotals($row['wpq_id'],$conn);
  $subtotal = $quotevalue['subtotal'];
  $totaldiscount = $subtotal*@$row['wpq_discount']/100;
  $grandtot = 0;
//echo $totaldiscount;
//print_r($quotevalue);
//print_r($row);
  $billstate = $row['wpp_billing_state']=="0"?'':', '.$row['wpp_billing_state'];
  $shipstate = $row['wpp_shipping_state']=="0"?'':', '.$row['wpp_shipping_state'];

  $showprices = $row['wpp_displayprices'];
  $showadditionaldiscount = $row['wpp_additionaldiscount'];
  $showshipping = $row['wpp_displayshipping'];


  $pdfhtml .= '<div class="row" style="font-size:' .  $font. 'px;">
      <div class="col-md-12" style="text-align:center;"><h2>INVOICE</h2></div>
    </div>';


  $pdfhtml .= '<div style="max-width:1100px;margin:auto;">
    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:70%;">
            <img src="' . $GLOBALS['base_url'] . 'images/logo-wp.png" class="logoimg" style="width:120px;">
          </td>
          <td style="width:15%;text-align:right;vertical-align:bottom;" class="emph">
            Invoice No:
          </td>
          <td>
            ' . $row['wpp_invoiceno'] . '
          </td>
        </tr>
        <tr>
          <td>
            3750 Ohio Avenue
          </td>
          <td style="text-align:right;" class="emph">
            Invoice Date:
          </td>
          <td>
            ' . nullDate($row['wpp_completedate'],"n/j/y") . '
          </td>
        </tr>
        <tr>
          <td>
            St. Charles, Illinois 60174-5438
          </td>
          <td style="text-align:right;" class="emph">
            Invoice Due:
          </td>
          <td>
            ' . nullDate($row['wpp_duedate'],"n/j/y") . '
          </td>
        </tr>
        <tr>
          <td>&nbsp;
          </td>
          <td style="text-align:right;" class="emph">
          </td>
          <td>
          </td>
        </tr>
        <tr>
          <td>
            Phone: 877.880.8115
          </td>
          <td style="text-align:right;" class="emph">
            Order Number:
          </td>
          <td>
            ' . $row['wpp_salesorder'] . '
          </td>
        </tr>
        <tr>
          <td>
          </td>
          <td style="text-align:right;" class="emph">
            Order Date:
          </td>
          <td>
            ' . nullDate($row['wpp_completedate'],"n/j/y") . '
          </td>
        </tr>
        <tr>
          <td>
          </td>
          <td style="text-align:right;" class="emph">
            Customer Number:
          </td>
          <td>
            ' . $row['client_customerno'] . '
          </td>
        </tr>

      </tbody>
    </table>

    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:50%;">
            <div class="quote-title" style="text-align:left;font-weight:bold">Sold To</div>
          </td>
          <td>
            <div class="quote-title" style="text-align:left;font-weight:bold">Ship To</div>
          </td>
        </tr>
        <tr>
          <td>
            ' . $row['wpp_billing_company'] . '
          </td>
          <td>
            ' . $row['wpp_shipping_company'] . '
          </td>
        </tr>
        <tr>
          <td>
            ' . $row['wpp_billing_address1'] . '
          </td>
          <td>
            ' . $row['wpp_shipping_address1'] . '
          </td>
        </tr>
        <tr>
          <td>
            ' . $row['wpp_billing_address2'] . '
          </td>
          <td>
            ' . $row['wpp_shipping_address2'] . '
          </td>
        </tr>
        <tr>
          <td>
            ' . $row['wpp_billing_city'] . $billstate . ' ' . $row['wpp_billing_zip'] . '
          </td>
          <td>
            ' . $row['wpp_shipping_city'] . $shipstate . ' ' . $row['wpp_shipping_zip'] . '
          </td>
        </tr>
        <tr>
          <td>
            ' . $row['wpp_purch_name'] . ' / ' . $row['wpp_purch_email'] . '
          </td>
          <td>
            ' . $row['wpp_shipping_contact'] . ' / ' . $row['wpp_shipping_phone'] . '
          </td>
        </tr>
      </tbody>
    </table>';

  $pdfhtml .= '<div class="row">';

      $pdfhtml .= '<div class="col-md-12">
      <hr>
          <table class="table table-condensed" style="overflow: wrap;font-size:' . $tblfont . 'px;">
          <tbody>
            <tr><td width="25%"><strong>Billing Contact:</strong> ' . $row['wpp_billing_contact'] . ' / ' . $row['wpp_billing_email'] . '</td></tr>
          </tbody>
          </table>

          <table class="table table-condensed" style="overflow: wrap;font-size:' . $tblfont . 'px;">
          <tbody>
            <tr><th align="left">Customer PO Number</th><th align="left">Ship Via: ' . $row['wpp_shippingmethod'].'</th><th align="left">Terms</th></tr>
            <tr><td>' . $row['wpp_ponumber'] . '</td><td>';
        if($row['wpp_trackingno']!='') {
          $pdfhtml .= '<br>Tracking: '. $row['wpp_trackingno'];
        }
        $pdfhtml .='</td><td>' . @$customer_terms[$row['client_terms_id']] . '</td></tr>
          </tbody>
          </table>
        </div>

      <div class="col-md-12">
      <hr>
          <table class="table table-condensed" style="overflow: wrap;font-size:' . $tblfont . 'px;">
            <tr>
              <th align="left">Item Number</th>
              <th align="left">UOM</th>
              <th align="right">Ordered</th>
              <th align="right">Shipped</th>';
      if($showprices > 0) {
        $pdfhtml .='<th align="right '.$showprices .'">Price Ea.</th>
              <th align="right '.$showprices .'">Subtotal</th>';
      }
              
        $pdfhtml .='</tr>
          <tbody>';

            $quote = getQuoteArray($cust['wpq_id'],$conn);
            $pl = getQuoteDistinctItems($quote['picklist']);
//print_r($pl);

            $showlabor = false;
            $showmin = false;
            if($quote['wpq_showlabor']==1) {
              $showlabor = true;
            }
            if($quote['wpq_showlabor']==1) {
              $showlabor = true;
            }

            foreach ($pl as $key => $row) {
              $wppl_source[$key]  = $row['wppl_source'];
              $wp_name[$key] = $row['wp_name'];
              $wppl_id[$key] = $row['wppl_id'];
            }

            array_multisort($wppl_source, SORT_ASC, $wp_name, SORT_ASC, $pl);

            $minimum = array();
            foreach ($pl as $k => $v) {
              if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
            //echo '<br>Min: '.$v['wppl_name'] . ' - ' . $v['wppl_minimum'] . '/'.$v['minimumcompare'];
                $minimum[] = array("wppl_id"=>$v['wppl_id'], "wppl_minimum" => $v['wppl_minimum'], 'minimumcompare'=>$v['minimumcompare'],'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2);
              }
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
//echo $discount_per.'<br>';

              $lineitem_sub = ($sub - $discount_per) / $v['wpqi_quantity'];

//              $discount_per = 0;
              $lineitem_sub = ($sub - $discount_per) * $v['quote_quantity'];

              $grandtot = $grandtot + ($sub*$v['quote_quantity']);

              $dispqty = $v['quote_quantity'];
              $dispunit = $v['unit']=='Piece'?'EACH':'FOOT';

              $code = $v['wpcat_code'] . '-' . $v['wpcat2_code'] . '-' . $v['wpcat3_code'] . '-' . $v['wpw_code'] . '-'
                . @$v['length_code'] . '-' . @$v['wpc_code'] . '-' . strtoupper(@$v['wph_code']);
              if($v['code']=='') {
                $code = $v['wppl_name'];
                $dispunit = '';
              }
              $pdfhtml .= '<tr data-table="wp_quote_items-prod">
                <td>'.$code.'<br>&nbsp;&nbsp;&bull; '.$v['wppl_name'].'</td><td>' . $dispunit . '</td><td align="right">' . ceil($dispqty) . '</td><td align="right">' . ceil($dispqty) . '</td>';
              if($showprices > 0) {
                $pdfhtml .= '<td align="right">$' . number_format($sub,2) . '</td><td align="right">$' . number_format($lineitem_sub,2) . '</td>';
              }
              $pdfhtml .= '</tr>';
            }
            $min = 0;
            if($quote['wpq_chargeminimum']>0) {
              foreach (@$minimum as $kk => $vv) {
                $min = $min + $vv['charge'];
              }
            }
            if($quote['wpq_displayminimum']>0) {
              $pdfhtml .= '<tr><td>Minimum Order Charge</td><td align="right" colspan="6">$' . number_format($min,2) . '</td></tr>';
            }
            $subtotal = $grandtot+$min -$totaldiscount;
//echo $subtotal;
            // if we're showing discount as a line item, add it back into the subtotal so the math works out.
            if($showadditionaldiscount > 0) {
              $subtotal = $subtotal +$totaldiscount;
            }

            $pdfhtml .= '</tbody></table>';

            $pdfhtml .= '<table class="table table-condensed" style="overflow: wrap;font-size:' . ($tblfont+2) . 'px;margin-top:40px;"><tbody><tr><td><strong>Notes:</strong><br />'.$invoicedetails.'</td></tr></tbody></table>';
            $pdfhtml .= '<table class="table table-condensed" style="overflow: wrap;font-size:' . ($tblfont+2) . 'px;"><tbody>';
            $pdfhtml .= '<tr><td width="80%" align="right">Subtotal:</td><td align="right">$' . number_format($subtotal,2) . '</td></tr>';
            if($showlabor) {
              $pdfhtml .= '<tr><td width="80%" align="right">Labor:</td><td align="right">$' . number_format($labor,2) . '</td></tr>';
            }
            if($showadditionaldiscount > 0) {
              $pdfhtml .= '<tr><td width="80%" align="right">Additional Discount:</td><td align="right">($' . number_format($totaldiscount,2) . ')</td></tr>';
            }
            $pdfhtml .= '<tr><td width="80%" align="right">Sales Tax:</td><td align="right">$' . number_format($tax,2) . '</td></tr>';
            if($showshipping > 0) {
              $pdfhtml .= '<tr><td width="80%" align="right">Freight:</td><td align="right">$' . number_format($shipping+$handling,2) . '</td></tr>';
            }
            //$pdfhtml .= '<tr><td width="80%" align="right">Handling:</td><td align="right">$' . number_format($handling,2) . '</td></tr>';
            $pdfhtml .= '<tr><td width="80%" align="right" style="border-top:1px solid #000;">Invoice Total:</td><td align="right" style="border-top:1px solid #000;"><strong>$' . number_format($grandtot+$shipping-$totaldiscount+$tax+$labor+$handling+$min,2) . '</strong></td></tr>';
            $pdfhtml .= '</tbody></table>';

  if(!@$_GET['preview']) {
    $pdfhtml .= '<htmlpagefooter name="footer">
        <div id="footer"> 
            <table class="table" style="vertical-align: bottom;">
                <tr><td style="text-align:center;">All payments should be made to Wallprotex Accounts Payable, 3750 Ohio Ave. St Charles, IL 60174.
                  Receipts of payment should be requested at time of payment. All orders shipped shall be F.O.B. Origin, unless
                  otherwise noted. All orders are to be invoiced at time of shipment. Payment made must reference the invoice number.</td></tr>
                <tr><td style="text-align:center;font-weight:700;color:#999999;letter-spacing:0px;"><br />3750 Ohio Avenue St. Charles, Illinois 60174-5438  630/443-4446  800/961-9101  Fax 630/443-8930</td></tr>
            </table>
        </div>
    </htmlpagefooter><sethtmlpagefooter name="footer" value="on" />';
  }    

  $pdfhtml .= '</div></div>
    </body>
    </html>';

  $filename = 'Wallprotex - ' . $cust['client_customername'] . ' - invoice ' . $invoiceno .'.pdf';

  if(@$_GET['preview']) {
    echo $pdfhtml;
    exit;
  }
  
  $mpdf = new \Mpdf\Mpdf();
  $mpdf->WriteHTML($pdfhtml);
  $mpdf->Output($filename,'D');
  exit;

