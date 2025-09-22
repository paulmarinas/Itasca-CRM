<?php
  include_once('./includes/simple-header.php');
  include('./includes/mpdf/mpdf.php');


  $font = 10;

  if(@$_GET['preview']) {
    $font = 12;
  }


  $q = "SELECT * FROM quotes JOIN clients ON client_id = quote_client_id WHERE quote_id = {$GLOBALS['id']}";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $quote[] = $row;
    }
  }
  $quote_calcs = getCalcs($GLOBALS['id'],'',$conn);

    $html .= '<div class="row">
      <div class="col-md-6">
        <img src="' . $GLOBALS['base_url'] . 'images/logo.png">
      </div>
      <div class="col-md-6">
          <table class="table table-condensed noborder tableborder" style="overflow: wrap;font-size:' . $font . 'px;">
            <tbody>
              <tr><td>Quote No</td><td>' . $quote[0]['quote_id'] . '</td></tr>
              <tr><td>Revision</td><td>';
    if(@$quote[0]['quote_revno']>0) {
      $html .= @$quote[0]['quote_revno'];
    }
    $html .= '</td></tr>
              <tr><td>Customer Ref No</td><td>' . $quote[0]['quote_custrefno'] . '</td></tr>
              <tr><td>Date</td><td>' . date('n/j/Y',strtotime($quote[0]['quote_created'])) . '</td></tr>
            </tbody>
          </table>

      </div>
      <div class="col-md-6">
          <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $font . 'px;">
            <tbody>
              <tr><td>' . $quote[0]['client_customername'] . '</td></tr>
              <tr><td>' . $quote[0]['client_addressline1'] . '</td></tr>
              <tr><td>' . ucfirst(strtolower($quote[0]['client_city'])).', '.$quote[0]['client_state'].' '.$quote[0]['client_zipcode'] . '</td></tr>
            </tbody>
          </table>
      </div>

      <div class="col-md-6">
          <table class="table table-condensed noborder" style="overflow: wrap;font-size:' . $font . 'px;">
            <tbody>
              <tr><td>Length of Part In Inches</td><td>' . $quote[0]['quote_partlength'] . '</td></tr>
              <tr><td>Set Up in Hours</td><td>' . $quote[0]['quote_setup'] . '</td></tr>
              <tr><td>Description</td><td>' . $quote[0]['quote_description'] . '</td></tr>
            </tbody>
          </table>
      </div>
      <div class="col-md-12">
        <hr>
      </div>

      <div class="col-md-12">';
            $html .= '<div class="quote-title">Materials</div>
            <table class="table tableborder table-striped table-condensed quote-table acct-fields" style="overflow: wrap;font-size:' . $font . 'px;">
              <tr class="altrow emph"><td>Material</td><td>Cost</td><td>Grams/Ft</td><td>LDR</td><td>Mach Cost</td><td>Lb/Hr</td><td>Ft/Min</td><td>Percentage</td><td>Cost/Pt</td></tr>';


      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qm[] = $row;
        }
      }
      $totcst=0;
      if(sizeof($qm)>0) {
        $i=0;
        foreach ($qm as $k => $v) {
          $i++;
          if($i%2==0) {
            $alt = 'altrow';
          } else {
            $alt = '';
          }
          $qm_calcs = getCalcs($v['qm_id'],'qm',$conn);
          $totcst = $totcst + $qm_calcs['costpt'];

          $html .= '<tr class="' . $alt . '"><td>' . $v['qm_description'] . '</td>
              <td>' . $v['qm_cost'] . '</td>
              <td>' . $v['qm_grft'] . '</td>
              <td>&nbsp;</td>
              <td>' . $v['qm_machcost'] . '</td>
              <td>' . $v['qm_machspeed'] . '</td>
              <td><span class="mat-ftmin">' . $qm_calcs['ftmin'] . '</span></td>
              <td><span class="mat-perc">' . $qm_calcs['perc'] . '</span>%</td>
              <td>$<span class="mat-costpart">' . $qm_calcs['costpt'] . '</span></td>
            </tr>';

            $q = "SELECT * FROM quotematerialcolors WHERE qmc_qm_id = {$v['qm_id']}";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qmc = mysqli_fetch_assoc($r)) {
          $i++;
          if($i%2==0) {
            $alt = 'altrow';
          } else {
            $alt = '';
          }
                $qmc_calcs = getCalcs($qmc['qmc_id'],'qmc',$conn);
                $totcst = $totcst + $qmc_calcs['costpt'];

                $html .= '<tr class="bottom-border ' . $alt .'"><td>' . $qmc['qmc_description'] . '</td>
                  <td>' . $qmc['qmc_cost'] . '</td>
                  <td>&nbsp;</td>
                  <td>' . $qmc['qmc_ldr'] . '</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td><span class="mat-perc">' . $qmc_calcs['perc'] . '</span>%</td>
                  <td>$<span class="mat-costpart">' . $qmc_calcs['costpt'] . '</span></td>
                </tr>';

              }
            } else {
          $i++;
          if($i%2==0) {
            $alt = 'altrow';
          } else {
            $alt = '';
          }
                $html .= '<tr class=" bottom-border ' .$alt . '"><td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td><span class="mat-perc">&nbsp;</span></td>
                  <td><span class="mat-costpart">&nbsp;</span></td>
                </tr>';
            }
        }
        $html .= '<tr class="totrow"><td colspan=8 align=right>Total: </td><td>$<span class="mat-tot">' . @$totcst . '</span></td></tr>';
      }


              $html .= '</table>';

            $html.= '<div class="quote-title">Extra Costs</div>
            <table class="table table-striped tableborder table-condensed quote-table acct-fields" style="overflow: wrap;font-size:' . $font . 'px;">
              <tbody>
                <tr class="altrow emph"><td>Description</td><td>Calculated By</td><td>Unit per Unit</td><td>Cost per Unit</td><td>Cost/Piece</td></tr>';

    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quoteextras WHERE qe_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qe[] = $row;
        }
      }
      $totcst=0;
      if(sizeof($qe)>0) {
        $i=0;
        foreach ($qe as $k => $v) {
          $i++;
          if($i%2==0) {
            $alt = 'altrow';
          } else {
            $alt = '';
          }
          $qe_calcs = getCalcs($v['qe_id'],'qe',$conn);
          $totcst = $totcst + $qe_calcs['extra-sub'];

                $html .= '<tr class="' . $alt . '">
                  <td>' . $v['qe_description'] . '</td>
                  <td>' . $v['qe_costtype'] . '</td>
                  <td>' . $v['qe_unitperunit'] . '</td>
                  <td>' . $v['qe_costperunit'] . '</td>
                  <td>$<span class="extra-sub">' . $qe_calcs['extra-sub'] . '</span></td>
                </tr>';

        }
        $html .= '<tr class="totrow"><td colspan=4 align=right>Total: </td><td>$<span class="extra-total">' . @number_format($totcst,3) . '</span></td></tr>';
      }
    }


              $html .= '</tbody>
            </table>';



    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quotesecondaries WHERE qs_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qs[] = $row;
        }
      }
      if(sizeof(@$qs)>0) {
        $html .= '<div class="quote-title">Secondary Operations</div>
        <table class="table table-striped tableborder table-condensed quote-table acct-fields" style="overflow: wrap;font-size:' . $font . 'px;">
          <tbody>
            <tr class="altrow emph"><td>Description</td><td>Calculated By</td><td>Unit per Unit</td><td>Cost per Unit</td><td>Cost/Piece</td></tr>';
        $totcst=0;
        foreach ($qs as $k => $v) {
          $qs_calcs = getCalcs($v['qs_id'],'qs',$conn);
          $totcst = $totcst + $qs_calcs['sec-sub'];

                $html .= '<tr>
                  <td>' . $v['qs_description'] . '</td>
                  <td>' . $v['qs_costtype'] . '</td>
                  <td>' . $v['qs_unitperunit'] . '</td>
                  <td>' . $v['qs_costperunit'] . '</td>
                  <td>$<span class="sec-sub">' . @$qs_calcs['sec-sub'] . '</span></td>
                </tr>';

        }

              $html .= '</tbody>
            </table>
      </div>';
      }
    }

      $html .= '<div class="col-md-12">
          <div class="quote-title">Accounting</div>
            <table class="table table-striped tableborder table-condensed acct-fields" style="overflow: wrap;font-size:' . $font . 'px;">
              <tbody>
                <tr class="altrow emph">
                  <td></td><td>Qty</td><td>Percentage</td>
                  <td>Qty</td><td>Percentage</td>
                  <td>Qty</td><td>Percentage</td>
                  <td>Qty</td><td>Percentage</td>
                  <td>Qty</td><td>Percentage</td>
                </tr>
                <tr>
                  <td>Quantity</td>';

                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote[0]['quote_qty'.$i],0) . '</td><td></td>';
                }

                $html .= '</tr>

                <tr class="altrow"><td>Part Weight In Grams</td>';

                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote_calcs['ptwt'],0) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr><td>Rate In Pounds Per Hour</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote_calcs['lbshr'],0) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr class="altrow"><td>Total Pounds</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote_calcs['qty'.$i]['lbs'],0) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr><td>Feet Per Minute</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . $quote_calcs['qty'.$i]['ftmin'] . '</td><td></td>';
                }
                $html .= '</tr>

                <tr class="altrow"><td>Parts Per Hour</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . $quote_calcs['pthr'] . '</td><td></td>';
                }
                $html .= '</tr>

                <tr><td>Parts Per Minute</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . $quote_calcs['ptmin'] . '</td><td></td>';
                }
                $html .= '</tr>

                <tr class="altrow"><td>Total Hours</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote_calcs['qty'.$i]['tothr'],1) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="altrow"><td><b>Direct Costs</b></td><td colspan=10></td></tr>

                <tr><td>Plastic</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['plastic'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['plastic']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr class="altrow"><td>Extra</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['extra'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['extra']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr><td>Secondary</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['sec'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['sec']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr class="totalsrow altrow"><td>Direct Costs Total</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['direct'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['direct']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>

                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="altrow"><td><b>Operating Expense</b></td><td colspan=10></td></tr>
                <tr><td>Machine Cost</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['machcost'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['machcost']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr class="altrow"><td>Set-Up Cost</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['setup'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['setup']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr><td>Extra Machine Cost</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['extramach'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['extramach']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr class="totalsrow altrow"><td>Operating Expense Total</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['operating'],2) . '</td><td>' . number_format($quote_calcs['qty'.$i]['operating']/$quote_calcs['qty'.$i]['totalcost']*100,2) . '%</td>';
                }
                $html .= '</tr>
                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="totalsrow altrow"><td>Total Cost</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['totalcost'],2) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="altrow"><td>Gross Margin %</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote_calcs['qty'.$i]['gmp']*100,2) . '%</td><td></td>';
                }
                $html .= '</tr>
                <tr><td>Gross Margin</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['gm'],2) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr class="altrow"><td colspan=11>&nbsp;</td></tr>
                <tr><td>Price/Meter</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['pricem'],2) . '</td><td></td>';
                }
                $html .= '</tr>

                <tr class="altrow"><td>Price Each</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>$' . number_format($quote_calcs['qty'.$i]['pricee'],3) . '</td><td></td>';
                }
                $html .= '</tr>
                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="altrow"><td>Gross Margin Machine</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td>' . number_format($quote[0]['quote_gm'.$i],0) . '%</td><td></td>';
                }
                $html .= '</tr>

                <tr><td colspan=11>&nbsp;</td></tr>
                <tr class="altrow"><td class="emph">Cost/Part</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td class="emph">$' . number_format($quote_calcs['qty'.$i]['pricee'],3) . '</td><td></td>';
                }
                $html .= '</tr>
                <tr><td class="emph">Cost/Foot</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td class="emph">$' . number_format($quote_calcs['qty'.$i]['costft'],3) . '</td><td></td>';
                }
                $html .= '</tr>
                <tr class="altrow"><td class="emph">Sales Price</td>';
                $i=0;
                while($i<5) { $i++;
                  $html .= '<td class="emph">$' . number_format($quote_calcs['qty'.$i]['salesprice'],3) . '</td><td></td>';
                }
                $html .= '</tr>

              </tbody>
            </table>
            
      </div>';
    $html .= '</div>
  </div>
</body>
</html>';

  $filename = 'Itasca Plastics - quote ' . $GLOBALS['id'] .'.pdf';

  if(@$_GET['preview']) {
    echo $html;
    exit;
  }

  $mpdf=new mPDF();
  $mpdf->WriteHTML($html);
  $mpdf->Output($filename,'D');
  exit;