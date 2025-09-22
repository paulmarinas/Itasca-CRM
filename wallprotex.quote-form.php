<?php
$page = 'Quote Form';
  include_once('./includes/simple-header.php');
  require_once('./includes/mpdf/vendor/autoload.php');


  $font = 12;
  $tblfont = 13;

  if(@$_GET['preview']) {
    $font = 16;
    $tblfont = 14;
  }

  $q = "SELECT *, CONCAT(u2.user_first,' ',u2.user_last) AS accountmgr, u2.user_email AS email
    FROM wp_quotes 
    JOIN clients ON client_id = wpq_client_id 
    LEFT OUTER JOIN users ON user_id = wpq_createdby 
    LEFT OUTER JOIN users u2 ON u2.user_id = wpq_user_id
    LEFT OUTER JOIN clientcontacts ON cc_id = wpq_cc_id
    WHERE wpq_id = {$GLOBALS['id']}";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $quote[] = $row;
    }
  }
  $loc = '';
  $loc .= $quote[0]['wpq_address']!=''?' '.$quote[0]['wpq_address']:'';
  $loc .= $quote[0]['wpq_city']!=''?', '.$quote[0]['wpq_city']:'';
  $loc .= $quote[0]['wpq_state']!='0'?', '.$quote[0]['wpq_state']:'';
  $loc .= $quote[0]['wpq_zip']!=''?' '.$quote[0]['wpq_zip']:'';

  $pdfhtml .= '<div style="max-width:1100px;margin:auto;">
    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:50%;">
            <img src="' . $GLOBALS['base_url'] . 'images/logo-wallprotex.jpg" class="logoimg" style="width:120px;">
          </td>
          <td style="text-align:right;">
            <span class="cotitle">Wallprotex</span>
            <div style="margin-top:5px;">3750 Ohio Ave</div>
            <div style="margin-top:5px;">St. Charles, IL 60174</div>
          </td>
        </tr>
      </tbody>
    </table>

    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:60%"></td>
          <td class="emph" style="text-align:right;width:15%">Quote #:</td>
          <td>' . $quote[0]['wpq_id'] . '</td>
        </tr>
        <tr>
          <td></td>
          <td class="emph" style="text-align:right;">Quote Date:</td>
          <td>' . nullDate(@$quote[0]['wpq_quotedate'],'n/j/Y').'</td>
        </tr>
        <tr>
          <td></td>
          <td class="emph" style="text-align:right;"><br>Customer:</td>
          <td><br>' . $quote[0]['client_customername'] . '</td>
        </tr>
        <tr>
          <td><span class="emph"><br>Project:</span> ' . $quote[0]['wpq_name'] . '</td>
          <td class="emph" style="text-align:right;"><br>Contact:</td>
          <td><br>' . $quote[0]['cc_contactname'] . '</td>
        </tr>
        <tr>
          <td><span class="emph">Location:</span> ' . $loc . '</td>
          <td class="emph" style="text-align:right;">Phone:</td>
          <td>' . $quote[0]['cc_contactphone'] . '</td>
        </tr>
        <tr>
          <td></td>
          <td class="emph" style="text-align:right;">Email:</td>
          <td>' . $quote[0]['cc_contactemail'] . '</td>
        </tr>

      </tbody>
    </table>';



    $pdfhtml .= '<div class="col-md-12">';

    $showretailunit = $quote[0]['wpq_retaileach']==1?'':'noshow';
    $showdiscountunit = $quote[0]['wpq_discounteach']==1?'':'noshow';
    $showretailtotal = $quote[0]['wpq_retailtotal']==1?'':'noshow';
    $showdiscounttotal = $quote[0]['wpq_discounttotal']==1?'':'noshow';
    $showadditionaldiscount = $quote[0]['wpq_additionaldiscount']==1?'':'noshow';
    $showlabor = $quote[0]['wpq_showlabor']==1?'':'noshow';
    $showminimum = $quote[0]['wpq_displayminimum']==1?'':'noshow';
    $chargeminimum = $quote[0]['wpq_chargeminimum']==1?'':'noshow';
    $expandedformskits = $quote[0]['wpq_expandedforms']==1?true:false;
    $expandedformsproducts = $quote[0]['wpq_expandedformsproducts']==1?true:false;

    $i = 8;
    $j = 6;
    if($showretailunit=='noshow') {
      $i--;
      $j--;
    }
    if($showdiscountunit=='noshow') {
      $i--;
      $j--;
    }
    if($showretailtotal=='noshow') {
      $i--;
    }
    if($showdiscounttotal=='noshow') {
      $i--;
    }
    if($showretailtotal=='noshow' && $showdiscounttotal=='noshow') {
      $j--;
    }
    $width = 100/$i;

    $pdfhtml .= '<div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Product</div><hr>
      <table class="table table-condensed noborder">';

    $pdfhtml.='<thead>
        <tr><th class="alignleft" width="' . $width . '%">Series</th>
        <th class="alignleft" width="' . $width . '%">Description</th>
        <th class="alignleft" width="' . $width . '%">Unit of <br>Measure</th>
        <th class="alignright" width="' . $width . '%">Quantity</th>';
    if($showretailunit!='noshow') {
      $pdfhtml .= '<th class="alignright" width="' . $width . '%">Retail<br>Each</th>';
    }
    if($showdiscountunit!='noshow') {
      $pdfhtml .= '<th class="alignright" width="' . $width . '%">With<br>Discount</th>';
    }
    if($showretailtotal!='noshow') {
      $pdfhtml .= '<th class="alignright" width="' . $width . '%">Retail<br>Subtotal</th>';
    }
    if($showdiscounttotal!='noshow') {
      $pdfhtml .= '<th class="alignright" width="' . $width . '%">Discount<br>Subtotal</th>';
    }
    $pdfhtml .= '</tr></thead>';

    $pdfhtml.='<tbody>';

    $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
    $r = mysqli_query($conn,$q);
    $upcharge = mysqli_fetch_assoc($r);
    $GLOBALS['upcharge'] = $upcharge['option_valuedec'];

    $GLOBALS['subtotal'] = $GLOBALS['retailsubtotal'] = $GLOBALS['basesubtotal'] = 0;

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
          $pdfhtml .= quoteFormDispCustom($top['wpqi_id'],$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount);
        } elseif($top['wpqi_wpk_id']==0) {
          $pdfhtml .= quoteFormDispProds($top['wpqi_id'],$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount,$expandedformskits, $expandedformsproducts);
        } else {
          $pdfhtml .= quoteFormDispKits($top['wpqi_id'],$id,$row,$conn, $showretailunit,$showdiscountunit,$showretailtotal,$showdiscounttotal,$showadditionaldiscount,$expandedformskits, $expandedformsproducts);
        }
      }
    }

    $picklist = @getQuoteArray($id,$conn)['picklist'];
    $pl = getQuoteDistinctItems($picklist);


    // loop the array to combine all like wppl_id & color
    foreach (@$pl as $k => $v) {
      foreach (@$pl as $kk => $vv) {              
        if($v['wppl_id'] == $vv['wppl_id'] && $v['wpc_code'] == $vv['wpc_code'] && $v['code'] != $vv['code']) {
          $pl[$kk]['minimumcompare'] = $vv['minimumcompare']+$v['minimumcompare'];
          unset($pl[$k]);
        }
      }
    }


    $minimum = array();
    foreach ($pl as $k => $v) {
      if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
  
        $minimum[] = array("wppl_id"=>$v['wppl_id'], "wppl_minimum" => $v['wppl_minimum'], 'minimumcompare'=>$v['minimumcompare'],'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2);
      }
    }

    $subtotal = $GLOBALS['subtotal'];
    $retailsubtotal = $GLOBALS['retailsubtotal'];
    $basesubtotal = $GLOBALS['basesubtotal'];
    $min = 0;

    if($chargeminimum == '') {
      foreach (@$minimum as $kk => $vv) {
        $min = $min + $vv['charge'];
      }
    }

    $disc = ($subtotal*@$quote[0]['wpq_discount']/100);
    $subtotal = $subtotal - $disc;

    $grandtotal = $subtotal + @$quote[0]['wpq_taxed']+@$quote[0]['wpq_shipping']+@$quote[0]['wpq_additionalshipping']+@$quote[0]['wpq_freight']+@$quote[0]['wpq_labor']+@$quote[0]['wpq_handling_ah_amt']+@$quote[0]['wpq_handling_lp_amt']+@$quote[0]['wpq_handling_lp_res_amt']+$min;

    $pdfhtml .= '<tr style="border-top:2px solid #999;"><td colspan="' . ($j) . '"></td></tr>';

    if($quote[0]['wpq_discount']>0) {
      $pdfhtml .= '<tr class="subtotalsrow ' . $showadditionaldiscount . '">
          <td colspan="' . ($i-1) . '" class="alignright">Additional Discount</td>
          <td class="alignright">($' . number_format($disc,2) . ')</td>
        </tr>';
    }

    if($showminimum != 'noshow') {
      $pdfhtml .= '<tr>
          <td class="alignleft" colspan="' . ($i-1) . '">Minimum Order Extras</td>
          <td class="alignright">$' . number_format($min,2) . '</td>
        </tr>';
    }

    $pdfhtml .= '<tr class="totalsrow"><td colspan="' . ($j) . '">Subtotal</td>';
    if($showretailtotal!='noshow') {
      $pdfhtml .= '<td class="alignright">$<span class="retailitemtotal">' . number_format($retailsubtotal,2) . '</span></td>';
    }
    $shippingtitle = $quote[0]['wpq_shippingtype']==''?'Shipping':$quote[0]['wpq_shippingtype'];
    $pdfhtml .= '<td class="alignright">$<span class="itemtotal">' . number_format($subtotal+$min,2) . '</span></td></tr>

      <tr><td class="alignright" colspan="' . ($i-1) . '">Tax</td><td class="alignright">$' . $quote[0]['wpq_taxed'] . '</td></tr>
      <tr><td class="alignright" colspan="' . ($i-1) . '">'.$shippingtitle.'</td><td class="alignright">$' . number_format($quote[0]['wpq_shipping']+$quote[0]['wpq_additionalshipping']+$quote[0]['wpq_freight']+$quote[0]['wpq_handling_ah_amt']+$quote[0]['wpq_handling_lp_amt']+$quote[0]['wpq_handling_lp_res_amt'],2) . '</td></tr>';

    if($showlabor!='noshow') {
      $pdfhtml .= '<tr><td class="alignright" colspan="' . ($i-1) . '">Labor</td><td class="alignright">$' . number_format($quote[0]['wpq_labor'],2) . '</td></tr>';
    }


    $pdfhtml .= '<tr class="totalsrow"><td colspan="' . ($i-1) . '" class="alignright">Total</td><td class="alignright">$<span class="grandtotal">' . number_format($grandtotal,2) . '</span></td></tr>';

    $pdfhtml .= '</tbody></table>';
      
    $pdfhtml .= '<div style="margin-top:30px;border:2px solid #999; padding:10px 0;"><div style="font-size:1.3em;letter-spacing:1px;margin-bottom:10pxl">Terms & Conditions</div>' . @$quote[0]['wpq_notes'] . '
      </div>';


    $pdfhtml .= '<div class="col-pdf-12" style="margin-top:30px;">
      <table class="table table-condensed noborder" style="font-size:1.1em;">
        <tbody>
          <tr>
            <td align="left"><strong><u>Accepted By:</u></strong></td>
            <td></td>
          </tr>
          <tr>
            <td width="150">Name:</td>
            <td class="underline" width="200" style="border-bottom:1px solid #000;padding:20px;"></td>
          </tr>
          <tr>
            <td width="150">Title:</td>
            <td class="underline" width="200" style="border-bottom:1px solid #000;padding:20px;"></td>
          </tr>
          <tr>
            <td width="150">Date:</td>
            <td class="underline" width="200" style="border-bottom:1px solid #000;padding:20px;"></td>
          </tr>
          <tr>
            <td width="150">PO/Contract Number:</td>
            <td class="underline" width="200" style="border-bottom:1px solid #000;padding:20px;"></td>
          </tr>
        </tbody>
      </table>
      </div>';

    $pdfhtml .= '<div class="col-pdf-12" style="margin-top:30px;text-align:center;font-size:10px">
        All listed freight cost within this quote are "estimated", the actual cost may vary at time of shipment.
        <br>A signed copy of this quote must accompany all Purchase Orders, and all Purchase Orders must reference this quote number without exception.
        <br>All Purchase Orders are to be made out to Wallprotex, and are subject to Wallprotex credit and payment terms without exception. 
        <br>Quote pricing is valid for 3 months. Pricing on orders is valid while raw material costs remain within 5% of original costs at the time of quote. If raw material costs exceed a 5% increase within 60 days of an order shipping the pricing on the order can be adjusted accordingly.
      </div>';

    $pdfhtml .= '<div class="col-pdf-12" style="margin:20px 0;text-align:center;font-size:1.3em;">
        Project Manager: ' . $quote[0]['accountmgr'] . '<br><a href="mailto:'.$quote[0]['email'].'">'.$quote[0]['email'].'</a>
        <!--<br><br>3750 Ohio Ave. St. Charles, IL 60174 &bull; (877) 880-8115 &bull; Fax (630) 443-8930-->
      </div>';


  if(!@$_GET['preview']) {
    $pdfhtml .= '';
  }    

  $pdfhtml .= '</div></div>
</body>
</html>';

  //$filename = 'Wallprotex - ' . $quote[0]['client_customername'] .'.pdf';
  $filename = $quote[0]['wpq_name'].'-'.$quote[0]['wpq_id'].'.pdf';

  if(@$_GET['preview']) {
    echo $pdfhtml;
    exit;
  }

  
  $mpdf = new \Mpdf\Mpdf();

  $mpdf->SetHTMLFooter('<htmlpagefooter name="footer">
        <div id="footer"> 
            <table class="table" style="vertical-align: bottom;font-weight:700;color:#999999;letter-spacing:1px;">
                <tr><td style="text-align:center;">3750 Ohio Avenue St. Charles, Illinois 60174-5438  630/443-4446  800/961-9101</td></tr>
            </table>
        </div>
    </htmlpagefooter><sethtmlpagefooter name="footer" value="on" />');

  $mpdf->AddPage('P', // L - landscape, P - portrait 
      '', '', '', '',
      5, // margin_left
      5, // margin right
     5, // margin top
     15, // margin bottom
      0, // margin header
      0); // margin footer



  $mpdf->WriteHTML($pdfhtml);

  $mpdf->Output($filename,'D');
  exit;