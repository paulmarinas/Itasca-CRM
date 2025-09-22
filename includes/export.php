<?php

	if(isset($_REQUEST['id'])) {
		$filename = $_REQUEST['filename'].'-quote_'.$_REQUEST['id'];
	}	else {
		$filename = $_REQUEST['filename'];
	}

	// The function header by sending raw excel
	header("Content-type: application/vnd-ms-excel; charset=utf-8");
	 
	// Defines the name of the export file "codelution-export.xls"
	header("Content-Disposition: attachment; filename={$filename}.xls");

	include("functions.php");

	if(isset($_POST['results']) && !is_array($_POST['results'])) {
//print_r($_POST['results']);
		$html = '<table>';
		$r = json_decode($_POST['results']);
		$head = json_decode($_POST['header']);

		if(!is_array($head)) {
			$html .= $_POST['header'];
		}

		if($_POST['rpttype']=='sales') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v->client_customerno . '</td>
					<td>' . $v->client_customername . '</td>
					<td>' . $v->client_city . '</td>
					<td>' . $v->client_state . '</td>
					<td>' . $v->user_first . ' ' . $v->user_last . '</td>
					<td>' . $v->ct_name . '</td>
					<td>' . salesCategory($v->client_salescategory) . '</td>
					<td>' . $v->client_tier . '</td>
				</tr>';
			}
		} elseif($_POST['rpttype']=='picklist') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v->wpp_id . '</td>
					<td>' . $v->wpq_name . '</td>
					<td>' . nullDate($v->wpq_deliverydate,"n/j/Y") . '</td>
					<td>' . $v->wp_name . '</td>
					<td>' . $v->wpcat_code . '-' . $v->wpcat2_code . '-' . $v->wpcat3_code . '-' . $v->wpw_code . @$v->length_code . '-' . @$v->wpc_code . '-' . strtoupper(@$v->wph_code) . '</td>
          <td>' . $v->wppl_name . '</td>
          <td>' . $v->wpc_name . '</td>
          <td>' . $v->wppl_source . '</td>
          <td>' . $v->unit . '</td>
          <td>' . ceil($v->quote_quantity) . '</td>

				</tr>';
			}
		} elseif($_POST['rpttype']=='line-status') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v[0] . '</td>
					<td>' . $v[1] . '</td>
					<td>' . $v[2] . '</td>
					<td>' . $v[3] . '</td>
					<td>' . $v[4] . '</td>
          <td>' . $v[5] . '</td>
          <td>' . number_format($v[6],3) . '</td>
				</tr>';
			}
		} elseif($_POST['rpttype']=='sales-commission') {
      $totals = array(
        'payouttotal'=>0, 
        'quotetotal'=>0,
        'quotedshipping'=>0,
        'shippingcost'=>0,
        'revenue'=>0,
        'margin'=>0,
        'mincharge'=>0,
      );
			foreach ($r as $k => $v) {
				if($v[17] == 1) {
					continue;
				}
				if($v[16] > 0) {
					$totals['quotetotal'] += $v[5];
					$totals['quotedshipping'] += $v[6];
					$totals['shippingcost'] += $v[7];
					$totals['revenue'] += $v[8];
					$totals['margin'] += $v[9];
					$totals['mincharge'] += $v[11];
					$totals['payouttotal'] += $v[15];
				}

				$html .= '<tr>
					<td>' . $v[0] . '</td>
					<td>' . $v[1] . '</td>
					<td>' . $v[2] . '</td>
					<td>' . $v[3] . '</td>
					<td>' . $v[4] . '</td>
          <td>' . number_format($v[5],2) . '</td>
          <td>' . number_format($v[6],2) . '</td>
          <td>' . number_format($v[7],2) . '</td>
          <td>' . number_format($v[8],2) . '</td>
          <td>' . number_format($v[9],2) . '</td>
          <td>' . number_format($v[10]*.01,2)  . '</td>
          <td>' . number_format($v[11],2) . '</td>
          <td>' . $v[12] . '</td>
          <td>' . $v[13] . '</td>
          <td>' . $v[14] . '</td>
          <td>' . number_format($v[15],2) . '</td>
				</tr>';
			}
			$html .= '<tr>
        <td colspan="5" class="font-weight-bold"></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['quotetotal'],2).'</span></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['quotedshipping'],2).'</span></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['shippingcost'],2).'</span></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['revenue'],2).'</span></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['margin'],2).'</span></td>
        <td colspan="1" class="font-weight-bold"></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['mincharge'],2).'</span></td>
        <td colspan="3" class="font-weight-bold"></td>
        <td colspan="1" class="font-weight-bold">$<span class="repttotal">'.number_format($totals['payouttotal'],2).'</span></td>
        <td></td>
			</tr>';
			
		} elseif($_POST['rpttype']=='material-usage') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v[7] . '</td>
					<td>' . $v[4] . '</td>
					<td>' . $v[1] . '</td>
					<td>' . $v[2] . '</td>
					<td>' . $v[5] . '</td>
					<td>' . $v[6] . '</td>
          <td>' . number_format($v[3],3) . '</td>
				</tr>';
			}
		} elseif($_POST['rpttype']=='on-time') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v[0] . '</td>
					<td>' . $v[1] . '</td>
					<td>' . $v[2] . '</td>
					<td>' . $v[3] . '</td>
					<td>' . $v[4] . '</td>
				</tr>';
			}
		} elseif($_POST['rpttype']=='line-revenue') {
      $grand = 0;
			foreach ($r as $k => $v) {
        $grand += $v[1];
				$html .= '<tr>
					<td>' . $v[0] . '</td>
					<td align="right">$' . number_format($v[1],2) . '</td>
				</tr>';
			}
			$html .= '<tr><td><strong>Total</strong></td><td align="right"><strong>$'.number_format($grand,2).'</strong></td></tr>';
		} elseif($_POST['rpttype']=='full-activity') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . $v->type . '</td>
					<td>' . $v->title . '</td>
					<td>' . $v->text . '</td>
					<td>' . $v->user . '</td>
					<td>' . $v->date . '</td>

				</tr>';
			}
		} elseif($_POST['rpttype']=='leads') {
			foreach ($r as $k => $v) {
				$html .= '<tr>
					<td>' . @$v->leads_title . '</td>
					<td>' . $v->stage_title . '</td>
					<td>' . $v->user_first . ' '.$v->user_first.'</td>
					<td>' . $v->arch . '</td>
					<td>' . $v->gc . '</td>
					<td>' . $v->projecttype_name . '</td>
					<td>' . $v->specdproject_name . '</td>
					<td>' . $v->leads_source . '</td>
					<td>' . nullDate($v->leads_closedate,'n/j/Y') . '</td>
					<td>' . nullDate($v->leads_biddate,'n/j/Y') . '</td>
					<td>' . nullDate($v->quote_date,'n/j/Y') . '</td>
					<td>' . number_format($v->wpq_value,2) . '</td>
					<td>' . $v->leads_confidence . '</td>
					<td>' . getLastActivity($v->leads_id,'leads',$conn) . '</td>
				</tr>';
			}
		}	elseif($_POST['rpttype']=='activity') {
			foreach ($r as $k => $v) {
        $regarding='';
        $type='';
        if($v->la_leads_id>0) {
          $regarding = $v->leads_title;
          $type = 'Leads';
        } elseif($v->la_client_id>0) {
          $regarding = $v->client_customername;
          $type = 'Customer';
        } elseif($v->la_wpp_id>0) {
          $regarding = $v->wpq_name;
          $type = 'Project';
        }

				$html .= '<tr>
					<td>' . $regarding . '</td>
					<td>' . $type . '</td>
					<td>' . $v->action_title . '</td>
					<td>' . nullDate($v->la_completedate,'n/j/Y') . '</td>
					<td>' . $v->user_first . ' ' . $v->user_last . '</td>
				</tr>';
			}
		} elseif(strpos($_POST['rpttype'],'qc')>-1) {
			$types = json_decode($_POST['qc_types']);
			foreach ($head as $k => $v) {
				$html .= '<tr><td><h4>'.ucfirst($types[$k]).'</h4></td></tr>';
				$html .= $v;

				if(property_exists($r, $types[$k])) {
					foreach ($r->{$types[$k]} as $kk => $vv) {
						$ct = sizeof($vv);
		
						$j = 0;
						$html .= '<tr>';
						while ($j < $ct) {
							$html .= '<td>' . $vv[$j] . '</td>';
							$j++;
						}
						$html .= '</tr>';
					}
				}	else {
					$html .= '<tr><td>No Results</td></tr>';
				}

				$i = 0;
				while($i < 3) {
					$html .= '<tr><td>&nbsp;</td></tr>';
					$i++;
				}
			}

		}	elseif($_POST['rpttype']=='quote-calcs') {
			foreach ($r as $k => $v) {
				$html .= '<tr><td><strong>Qty/Feet</strong></td><td><strong>Length</strong></td><td><strong>Weight</strong></td><td><strong>Die Number</strong></td><td><strong>Part Number</strong></td><td><strong>Cust Part Number</strong></td><td><strong>Sales Price</strong></td></tr>';
				foreach ($v as $kk => $vv) {
					$html .= '<tr><td>'.$vv[1].'</td><td>'.$vv[0].'</td><td>'.$vv[2].'</td><td>'.$vv[4].'</td><td>'.$vv[3].'</td><td>'.$vv[5].'</td><td>'.$vv[6].'</td></tr>';
				}
				$html .= '<tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>';
			}
		}
		$html .= '</table>';

		echo $html;
	}	else {
		$html = '<table>
			<tr><th>Quote Desc</th><th>Part No</th><th>Cust Part No</th><th>Cust Ref No</th><th>Part Weight</th><th>Part Length</th><th>Quantity</th><th>Price</th></tr>';
		if(isset($_REQUEST['rpttype']) && $_REQUEST['rpttype']=='ffr-quote') { 
			$q = "SELECT * 
				FROM quotes 
				WHERE quote_id = {$_REQUEST['id']}";
			$r = mysqli_query($conn,$q);

			if(mysqli_num_rows($r) > 0) {
				while($row = mysqli_fetch_assoc($r)) {
					$q = "SELECT * FROM parts WHERE part_quote_id = {$row['quote_id']} AND part_deletedate IS NULL ORDER BY part_length";
					$r2 = mysqli_query($conn,$q);

					if(mysqli_num_rows($r2) > 0) {
						while($row2 = mysqli_fetch_assoc($r2)) {
							$html .= '<tr><td>'.$row['quote_description'].'</td><td>'.$row2['part_number'].'</td><td>'.$row2['part_custpartno'].'</td><td>'.$row2['part_custdrawingno'].'</td><td>';
						  $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$row2['part_quote_id']} AND ql_deletedate IS NULL ORDER BY ql_length";
						  $rr = mysqli_query($conn,$q);

						  $lenary=array();
						  $lenary[] = 12;
						  if(mysqli_num_rows($rr)>0) {
						    while($rrow = mysqli_fetch_assoc($rr)) {
						      $lenary[]=$rrow['ql_length'];
						    }
						  }

						  $q = "SELECT * 
						    FROM quotes 
						    JOIN clients ON client_id = quote_client_id 
						    LEFT OUTER JOIN dies ON die_id = quote_die_id
						    WHERE quote_id = {$row2['part_quote_id']}";
						  $r3 = mysqli_query($conn,$q);
						  if(mysqli_num_rows($r3)>0) {
						    while($row3 = mysqli_fetch_assoc($r3)) {
						      $quote[] = $row3;
						    }
						  }
						  $quote_calcs = getCalcs($quote[0]['quote_id'],'',$conn);
						//print_r($quote_calcs);

						  foreach ($lenary as $k => $v) {
						  	if($v == $row2['part_length']) {
							    $v = (float)$v;
                  $q = "SELECT DISTINCT qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$quote[0]['quote_id']} ORDER BY qq_quantity";
                  $rq = mysqli_query($conn,$q);

                  $i=1;
                  $html .= @number_format($quote_calcs[$k]['qty'.$i]['ptwt'],0).'</td><td>'.(float)$row2['part_length'].'</td><td>';
                  if(mysqli_num_rows($rq)>0) {
                    while($rqrow = mysqli_fetch_assoc($rq)) {
                    	if($i==1) {
                    		$html .= $rqrow['qq_quantity'].'</td><td>$'.@number_format($quote_calcs[$k]['qty'.$i]['salesprice'],3).'</td></tr>';
                    	}	else {
                    		$html .= '<tr><td></td><td></td><td></td><td></td><td></td><td></td><td>'.$rqrow['qq_quantity'].'</td><td>$'.@number_format($quote_calcs[$k]['qty'.$i]['salesprice'],3).'<br>';
                    	}
                    	$i++;
                    }
                  }
						  	}
						  }
						}
					}
				}
			}
			$html .= '</table>';
		}

		echo $html;
	}


?>