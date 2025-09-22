<?php
  include_once('./includes/simple-header.php');
  require_once('./includes/mpdf/vendor/autoload.php');


  $font = 12;
  $tblfont = 13;

  if(@$_GET['preview']) {
    $font = 16;
    $tblfont = 14;
  }

//print_r($GLOBALS);

  $q = "SELECT * FROM quotes JOIN clients ON client_id = quote_client_id JOIN users ON user_id = quote_createdby WHERE quote_id = {$_GET['id']}";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $quote[] = $row;
    }
  }
//echo $q;
  $quote_calcs = getCalcs($_GET['id'],'',$conn);
//print_r($quote_calcs);
    if($quote[0]['quote_revno']>0) {
      $rev = 'R'.$quote[0]['quote_revno'];
    }



  $pdfhtml .= '<div style="max-width:1100px;margin:auto;">
    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:50%;">
            <img src="' . $GLOBALS['base_url'] . 'images/full-logo.jpg" class="logoimg" style="width:120px;">
          </td>
          <td style="text-align:right;">
            <span class="cotitle">Itasca Plastics</span>
            <div style="margin-top:5px;">3750 Ohio Ave</div>
            <div style="margin-top:5px;">St. Charles, IL 60174</div>
          </td>
        </tr>
      </tbody>
    </table>

    <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $tblfont . 'px;">
      <tbody>
        <tr>
          <td style="width:60%">' . $quote[0]['client_customername'] . '</td>
          <td class="emph" style="text-align:right;width:20%;">Date:</td>
          <td>' . nullDate(@$quote[0]['quote_created'],'n/j/Y') . '</td>
        </tr>
        <tr>
          <td>' . $quote[0]['client_addressline1'] . '</td>
          <td class="emph" style="text-align:right;">Quotation Number:</td>
          <td>' . substr($quote[0]['user_first'],0,1) . substr($quote[0]['user_last'],0,1) . '' . $quote[0]['quote_parent_id'] . @$rev . '</td>
        </tr>
        <tr>
          <td>' . ucfirst(strtolower($quote[0]['client_city'])).', '.$quote[0]['client_state'].' '.$quote[0]['client_zipcode'] . '</td>
          <td class="emph" style="text-align:right;">Customer Ref No:</td>
          <td>' . $quote[0]['quote_custrefno'] . '</td>
        </tr>
        <tr>
          <td></td>
          <td class="emph" style="text-align:right;">Salesperson:</td>
          <td>' . substr($quote[0]['user_first'],0,1) . substr($quote[0]['user_last'],0,1) . '</td>
        </tr>
      </tbody>
    </table>';






    $pdfhtml .= '<div class="col-md-12">
        <strong>We are pleased to quote as follows:</strong>
        <div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Description</div><hr>' . $quote[0]['quote_description'] . '
        <div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Materials</div><hr>';

    $q = "SELECT * FROM quotematerials WHERE qm_quote_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $i=0;
      while($row = mysqli_fetch_assoc($r)) {
        $i++;
        $pdfhtml .= $i . '. ' . $row['qm_description'];
        $q = "SELECT * FROM quotematerialcolors WHERE qmc_qm_id = {$row['qm_id']}";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          $rrow = mysqli_fetch_assoc($rr);
          $pdfhtml .= ' - ' . $rrow['qmc_description'];
        }
        $pdfhtml .= '<br>';
      }
    }

    $pdfhtml .= '<div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Price Breakdown</div><hr>
      <table class="table table-condensed" style="border:1px solid #999;">
      <tr><th align=left style="border-bottom:1px solid #999;">Total Feet</th><th align=right style="border-bottom:1px solid #999;border-right:1px solid #999;">$/Foot</th>';

    $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$_GET['id']} AND ql_deletedate IS NULL ORDER BY ql_length";
    $r = mysqli_query($conn, $q);
//echo $q;
    $lenary=array(array(1,12));

    if(mysqli_num_rows($r)>0) {
      $i = 0;
      while($row = mysqli_fetch_assoc($r)) {
        $lenary[]=array($row['ql_quoteform'],$row['ql_length']);
        $bg = '';
        if($i%2==0) {
          $bg = 'background:#eee;';
        }
        if($row['ql_quoteform']==1) {
          $pdfhtml .='<th align=right style="'.@$bg.'border-bottom:1px solid #999;">' . (float)$row['ql_length'] . ' in </th>
            <th align=right class="borderright" style="'.@$bg.'border-right:1px solid #999;border-bottom:1px solid #999;">Pieces</th>';
          $i++;
        }
      }
    }
    $pdfhtml .= '</tr>';
    $j = 1;
    foreach ($lenary as $k => $v) {
      $bg = '';
      if($v[0]==1) {
        if($j%2==0) {
          $lenary[$k][3] = '#eee';
        } else {
          $lenary[$k][3] = '#fff';
        }
        $j++;
      }
    }

    $q = "SELECT DISTINCT qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$_GET['id']} ORDER BY qq_quantity";
    $r = mysqli_query($conn, $q);
    if(mysqli_num_rows($r)>0) {
      $i=0;
      while($row = mysqli_fetch_assoc($r)) {
        $pdfhtml .='<tr><td>' . $row['qq_quantity'] . '</td>';
        foreach ($lenary as $k => $v) {
//print_r($v);
          if($v[0]==1) {
            $bg = 'background:'.$v[3].';';
            $p = round($row['qq_quantity'] / $v[1] * 12,0);
            if($p == $row['qq_quantity']) {
              $bg .= 'border-right:1px solid #999;';
            }
            $len = (float)$v[1];
            $pdfhtml .= '<td align=right style="'.@$bg.'">$' . @number_format($quote_calcs['lengths']["$len"]['quantities'][$i]['salesprice'],3) . '</td>'; 
            if($p != $row['qq_quantity'] || $k > 0) {
              $pdfhtml .= '<td class="borderright" align=right style="'.@$bg.'border-right:1px solid #999;">' . $p . '</td>';
            }
          }
        }

        $pdfhtml .= '</tr>';
        $i++;
      }
    }


    $pdfhtml .= '</table>';
    if($quote[0]['quote_tooling']>0) {
      $pdfhtml .= '<div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Tooling Cost</div><hr>$' . @$quote[0]['quote_tooling'];
    }
      
    $pdfhtml .= '<div style="margin-top:30px;font-size:1.3em;letter-spacing:1px;">Notes</div><hr>' . @$quote[0]['quote_notes'] . '
      </div>';


    $pdfhtml .= '<div class="col-md-12" style="margin-top:30px;">
    Thank you for the opportunity to submit this quotation.

      <br><br>NOTES:
      <br><span><ol style="font-size:.8em;"><li>This quote has been prepared utilizing all available plastic resin market pricing/trends which are currently available to Itasca Plastics. However, due to the present volatility in the plastic marketplace, all pricing is subject to change without notice.</li>
      <br><li>This project will require further discussion between ' . $quote[0]['client_customername'] . ' and Itasca Plastics, Inc. in regards to QC requirements, tolerances, and production requirements before beginning initial sampling process.</li>
      <br><li>Development charge for tool development and initial samples includes samples based on the approved drawing and material. Any design, dimension or material change after the initial samples are submitted will be run or tested at a rate of $1,500.00 per day with a one day minimum plus the cost of any material required.</li>
      </ol>
      </span></div>';


    $pdfhtml .= '<div class="col-md-12" style="margin-top:0px;">
        <strong>Terms</strong>
        <br>Tooling: 50% due with purchase order. 50% due upon sample approval.
        <br>Parts: Net 30 days pending credit approval. FOB St. Charles, IL.
        <br><br><strong>Delivery</strong>
        <br>' . @$quote[0]['quote_leadtime'] . ' ' . @$quote[0]['quote_prodorders'] . '
        <br>
        <br>
        <div style="font-size:.8em;">Itasca Plastics is responsible only as to the dimensional conformance of this (these) part(s).  Itasca Plastics accepts no responsibility as to the design intent and/or the functionality of this (these) part(s).  Determination of material composition, performance specifications, and application compatibility are the sole responsibility of the purchaser.
        PAST DUE ACCOUNTS WILL BE CHARGED 1 ½ % per month on unpaid balances (18% annual rate).  The buyer(s) agree to pay the total of this contract within 30 days of the date of invoice.  If payment is not made within said 30 day period, commencing with the 31st day, interest shall be charged on the unpaid balance at the rate of 1 ½ % per month (18% annual rate)  The Buyer(s) hereby agree that should this contract become the subject of litigation the buyer(s) shall be liable for all expenses of collection including attorney’s fees of seller in a sum equal to 20% of the sum due seller of $100.00 which ever is greater.</div>
      </div>';


  if(!@$_GET['preview']) {
    $pdfhtml .= '<htmlpagefooter name="footer">
        <div id="footer"> 
            <table class="table" style="vertical-align: bottom;font-weight:700;color:#999999;letter-spacing:1px;">
                <tr><td style="text-align:center;">3750 Ohio Avenue St. Charles, Illinois 60174-5438  630/443-4446  800/961-9101  Fax 630/443-8930</td></tr>
            </table>
        </div>
    </htmlpagefooter><sethtmlpagefooter name="footer" value="on" />';
  }    

  $pdfhtml .= '</div></div>
</body>
</html>';

  $filename = 'Itasca Plastics - ' . $quote[0]['client_customername'] . ' - quote ' . $_GET['id'] .'.pdf';
  $filename = 'Itasca Plastics - ' . $quote[0]['client_customername'] . ' - ' . substr($quote[0]['user_first'],0,1) . substr($quote[0]['user_last'],0,1) . '' . $quote[0]['quote_parent_id'] . @$rev .'.pdf';


  if(@$_GET['preview']) {
    echo $pdfhtml;
    exit;
  }

  $mpdf = new \Mpdf\Mpdf();


  $mpdf->WriteHTML($pdfhtml);
  $mpdf->Output($filename,'D');
  exit;