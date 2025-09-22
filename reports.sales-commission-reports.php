<?php
  $page='Customer Types';
  include_once('./includes/header.php');
  ini_set('memory_limit', '256M');
  if($id > 0) {
    $q = "SELECT * FROM saved_reports WHERE rep_id = $id";
    $r = mysqli_query($conn,$q);
    $report = mysqli_fetch_assoc($r);
//echo $row['rep_criteria'];
    $_POST = json_decode($report['rep_criteria']);
    $_POST = json_decode(json_encode($_POST), true);
//print_r($_POST);
  }

  if(@$_GET['delete']) {
    $q = "DELETE FROM saved_reports WHERE rep_id = {$_GET['delete']}";
    $r = mysqli_query($conn, $q);
  }

  if(isset($_POST['rep_criteria'])) {
    $public = 0;
    if(@$_POST['rep_public']!='') {
      $public = 1;
    }
    $q = "INSERT INTO saved_reports (rep_type,rep_title,rep_description,rep_criteria,rep_public,rep_user_id,rep_createdate)
      SELECT 'sales reports','" . mysqli_escape_string($conn,$_POST['rep_title']) . "','" . mysqli_escape_string($conn,$_POST['rep_description']) . "','{$_POST['rep_criteria']}', $public, {$_SESSION['user']['user_id']},NOW()";
    $r = mysqli_query($conn,$q);
    $iid = mysqli_insert_id($conn);
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}reports/sales-commission-reports/view/".$iid."/';</script>";
    }
  }

  $quarters = array(
    '2022Q1' => array(
      'begin' => '2022-03-02',
      'end' => '2022-06-25',
    ),
    '2022Q2' => array(
      'begin' => '2022-06-26',
      'end' => '2022-09-24',
    ),
    '2022Q3' => array(
      'begin' => '2022-09-25',
      'end' => '2022-12-24',
    ),
    '2022Q4' => array(
      'begin' => '2022-12-25',
      'end' => '2023-03-25',
    ),
    '2023Q1' => array(
      'begin' => '2023-03-26',
      'end' => '2023-06-25',
    ),
    '2023Q2' => array(
      'begin' => '2023-06-26',
      'end' => '2023-09-24',
    ),
    '2023Q3' => array(
      'begin' => '2023-09-25',
      'end' => '2023-12-24',
    ),
    '2023Q4' => array(
      'begin' => '2023-12-25',
      'end' => '2024-03-25',
    ),
  );

  if(isset($_POST) && sizeof($_POST)>0) {
    $query = '';
    if(isset($_POST['user_id'])) {
      $query .= ' AND user_id IN (';
      foreach (@$_POST['user_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['ct_id'])) {
      $query .= ' AND client_ct_id IN (';
      foreach (@$_POST['ct_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['client_state'])) {
      $query .= " AND client_state IN ( ";
      foreach (@$_POST['client_state'] as $k => $v) {
        $query .= "'" . $v . "',";
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['client_tier'])) {
      $query .= ' AND client_tier IN (';
      foreach (@$_POST['client_tier'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['client_salescategory'])) {
      $query .= ' AND client_salescategory IN (';
      foreach (@$_POST['client_salescategory'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['completedate_from']) && $_POST['completedate_from']!='') {
      $query .= " AND wpp_completedate BETWEEN '".date('Y-m-d', strtotime($_POST['completedate_from'])) ."' AND '".date('Y-m-d', strtotime($_POST['completedate_to'])) ."' ";
    }
    if(isset($_POST['duedate_from']) && $_POST['duedate_from']!='') {
      $query .= " AND wpq_deliverydate BETWEEN '".date('Y-m-d', strtotime($_POST['duedate_from'])) ."' AND '".date('Y-m-d', strtotime($_POST['duedate_to'])) ."' ";
    }
    if(isset($_POST['quarter']) && $_POST['quarter']!='') {
      $query .= " AND wpp_completedate BETWEEN '".$quarters[$_POST['quarter']]['begin'] ."' AND '".$quarters[$_POST['quarter']]['end'] ."' ";
    }

    if(@$_POST['miles']>0) {
      $address = str_replace(" ", "+", $_POST['target']);

      $fullurl = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address.'&key='.$api_key;

      $results = json_decode(file_get_contents($fullurl));

      $lat = $results->results[0]->geometry->location->lat;
      $lng = $results->results[0]->geometry->location->lng;

      $query .= " AND ( 3959 * acos( cos( radians($lat) ) * cos( radians( client_lat ) ) * cos( radians( client_lng ) - radians($lng) ) + sin( radians($lat) ) * sin( radians( client_lat ) ) ) ) < {$_POST['miles']} ";
    }
  }

  $post_item_exists = false;
  if (isset($_POST))
  foreach($_POST as $key => $val) {
    $post_item_exists = true;
    break;
  }

  $closed = $post_item_exists?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-md-10">
        <div class="report-criteria <?= $closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/sales-commission-reports/" method="POST">
        <div class="boxheader">Generate Sales Reports <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php
          $q = "SELECT * FROM users WHERE user_deletedate IS NULL ORDER BY user_first, user_last";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Users</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POS['user_id']) && mysqli_num_rows($r) == sizeof(@$_POST['user_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['user_id'])) {
                $checked = in_array($row['user_id'], $_POST['user_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="user_id[]" value="' . $row['user_id'] . '"> ' . $row['user_first'] . ' ' . $row['user_last'] . '</label></div>';
            }
          }
          echo '</div>';
        ?>

        <?php
          $q = "SELECT * FROM customer_types WHERE ct_deletedate IS NULL ORDER BY ct_name";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Customer Types</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POS['ct_id']) && mysqli_num_rows($r) == sizeof(@$_POST['ct_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['ct_id'])) {
                $checked = in_array($row['ct_id'], $_POST['ct_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="ct_id[]" value="' . $row['ct_id'] . '"> ' . $row['ct_name'] . '</label></div>';
            }
          }
          echo '</div>';
        ?>

        <?php
          echo '<div class="rpt-options"><h4><u>States</u></h4>';

          $q = "SELECT * 
            FROM salesregions
            ORDER BY sr_name";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($states = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(@$_POST["region_".strtolower($states['sr_name'])] !='') {
                $checked = 'checked';
              }    
              echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $checked . ' name="region_'.strtolower($states['sr_name']).'" value="'.$states['sr_states'].'">'.$states['sr_name'].'</label></div>';
            }
          }

          foreach ($state_list as $k => $v) {
            if($v!='') {
              $checked = '';
              if(isset($_POST['client_state'])) {
                $checked = in_array($k, $_POST['client_state'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="client_state[]" value="' . $k . '"> ' . $v . '</label></div>';
            }
          }
          echo '</div>';
        ?>

        <?php
          $q = "SELECT DISTINCT client_salescategory, CASE WHEN client_salescategory = 0 THEN 'Customer' WHEN client_salescategory = 1 THEN 'Prospect' WHEN client_salescategory = 2 THEN 'Client' ELSE 'Other' END AS salesname 
            FROM clients 
            WHERE client_deletedate IS NULL 
            AND client_salescategory IS NOT NULL 
            ORDER BY client_salescategory";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Sales Category</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POS['client_salescategory']) && mysqli_num_rows($r) == sizeof(@$_POST['client_salescategory'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['client_salescategory'])) {
                $checked = in_array($row['client_salescategory'], $_POST['client_salescategory'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="client_salescategory[]" value="' . $row['client_salescategory'] . '"> ' . $row['salesname'] . '</label></div>';
            }
          }
          echo '</div>';
        ?>

        <?php
          echo '<div class="rpt-options"><h4><u>Proximity</u></h4>';
            echo 'Within <input type="text" class="form-control input-sm" size=8 name="miles" placeholder="Miles"> miles of <input type="text" name="target" class="form-control input-sm" placeholder="Zip or City, State">';
          echo '</div>';

          echo '';
        ?>

        <?php


          if(@$_POST['duedate_from']!='') {
            $duedate_from = date("m/d/Y",strtotime(@$_POST['duedate_from']));
          }
          if(@$_POST['duedate_to']!='') {
            $duedate_to = date("m/d/Y",strtotime(@$_POST['duedate_to']));
          }
          
          echo '<div class="rpt-options"><h4><u>Due Date</u></h4>';
          echo 'From <input type="text" class="form-control input-sm datepicker" size=8 name="duedate_from" autocomplete="off" placeholder="Date" value="'.@$duedate_from.'"> To <input type="text" class="form-control input-sm datepicker" size=8 name="duedate_to" autocomplete="off" placeholder="Date" value="'.@$duedate_to.'">';
          echo '</div>';

          if(@$_POST['completedate_from']!='') {
            $completedate_from = date("m/d/Y",strtotime(@$_POST['completedate_from']));
          }
          if(@$_POST['completedate_to']!='') {
            $completedate_to = date("m/d/Y",strtotime(@$_POST['completedate_to']));
          }

          echo '<div class="rpt-options"><h4><u>Complete Date</u></h4>';
          echo 'From <input type="text" class="form-control input-sm datepicker" size=8 name="completedate_from" autocomplete="off" placeholder="Date" value="'.@$completedate_from.'"> To <input type="text" class="form-control input-sm datepicker" size=8 name="completedate_to" autocomplete="off" placeholder="Date" value="'.@$completedate_to.'">';
          echo '</div>';

          echo '<div class="rpt-options"><h4><u>Quarters</u></h4>';
          echo '<select name="quarter" class="form-control">';
          ?>
            <option value="">Select...</option>
            <option value="2022Q1" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2022Q1'?'selected':'';?>>Q1 2022</option>
            <option value="2022Q2" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2022Q2'?'selected':'';?>>Q2 2022</option>
            <option value="2022Q3" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2022Q3'?'selected':'';?>>Q3 2022</option>
            <option value="2022Q4" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2022Q4'?'selected':'';?>>Q4 2022</option>
            <option value="2023Q1" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2023Q1'?'selected':'';?>>Q1 2023</option>
            <option value="2023Q2" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2023Q2'?'selected':'';?>>Q2 2023</option>
            <option value="2023Q3" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2023Q3'?'selected':'';?>>Q3 2023</option>
            <option value="2023Q4" <?php echo isset($_POST['quarter'])&&$_POST['quarter']=='2023Q4'?'selected':'';?>>Q4 2023</option>
          <?php
          echo '</select>';
          echo '</div>';


          echo '';
        ?>

        </form>
        </div>
        <?php
          $post_item_exists = false;
          if (isset($_POST))
          foreach($_POST as $key => $val) {
            $post_item_exists = true;
            break;
          }

          if($post_item_exists) {
            echo '<div class="show-report-criteria">Show Report Criteria &#9660;</div>';
          }

        ?>

        <?php
        
          if($post_item_exists) {
            $name = $filename = '';
            if($id > 0) {
              $name = ' (' . $report['rep_title'] . ')';
              $filename = ' - ' . $report['rep_title'];
            }
            echo '<div class="row">
              <div class="boxheader">Results ' . $name . '<a href="' . $GLOBALS['base_url'] . 'reports/sales-commission-reports/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';

            $head = '<tr><th>Customer Name</th><th>Quote</th><th>Sales Agent</th><th>Customer Type</th><th>Sales Category</th><th>Total Qt Value</th><th>Quoted Shipping</th><th>Final Shipping Cost</th><th>Revenue</th><th>Margin</th><th>Margin %</th><th>Min Charge</th><th>Item Count</th><th>Client</th><th>Tier</th><th>Payout</th><th></th></tr>';

            echo '<table class="table table-condensed table-striped sort-table"><thead>'.$head.'</thead><tbody>';

            $q = "SELECT * 
              FROM wp_projects
              JOIN wp_quotes ON wpq_id = wpp_wpq_id
              JOIN clients ON client_id = wpq_client_id
              LEFT OUTER JOIN customer_types ON ct_id = client_ct_id
              LEFT OUTER JOIN users ON user_id = wpq_user_id
              WHERE 1=1 $query";
            
            $rep = mysqli_query($conn,$q);

            if(mysqli_num_rows($rep)>0) {
              $totals = array(
                'payouttotal'=>0, 
                'quotetotal'=>0,
                'quotedshipping'=>0,
                'shippingcost'=>0,
                'revenue'=>0,
                'margin'=>0,
                'mincharge'=>0,
              );
              $ary = array();
              while($rowrpt = mysqli_fetch_assoc($rep)) {
                $date = '';
                if(@$_POST['date']!='') {
                  $date = date("Y-m-d",strtotime($_POST['date']));
                }

                $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
                $rr = mysqli_query($conn,$q);
                $upcharge = mysqli_fetch_assoc($rr);
                $GLOBALS['upcharge'] = $upcharge['option_valuedec'];

                $GLOBALS['subtotal'] = $GLOBALS['retailsubtotal'] = $GLOBALS['basesubtotal'] = $GLOBALS['subtotalorig'] = $GLOBALS['retailsubtotalorig'] = $GLOBALS['basesubtotalorig'] = 0;
                $picklist = @getQuoteArray($rowrpt['wpq_id'],$conn)['picklist'];

                $pl = @getQuoteDistinctItems($picklist);
                $weight = 0;
                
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
                foreach (@$pl as $k => $v) {
                  if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
                    $minimum[] = array(
                      "wppl_id"=>$v['wppl_id'], 
                      "wppl_minimum" => $v['wppl_minimum'], 
                      'minimumcompare'=>$v['minimumcompare'],
                      'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2);
                  }
                }


                $q = "SELECT *
                  FROM wp_quote_items
                  JOIN wp_quotes ON wpq_id = wpqi_wpq_id
                  WHERE wpqi_wpq_id = {$rowrpt['wpq_id']}
                  AND wpqi_refid = 0
                  ORDER BY wpqi_sort, wpqi_id";
                $r = mysqli_query($conn,$q);

                if(mysqli_num_rows($r)>0) {
                  while($top = mysqli_fetch_assoc($r)) {
                    if($top['wpqi_wppl_id'] == -1) { 
                      quoteDispCustom($top['wpqi_id'],$rowrpt['wpq_id'],$rowrpt,$conn,false);
                    } elseif($top['wpqi_wpk_id']==0) {
                      quoteDispProds($top['wpqi_id'],$rowrpt['wpq_id'],$rowrpt,$conn,false);
                    } else { 
                      quoteDispKits($top['wpqi_id'],$rowrpt['wpq_id'],$rowrpt,$conn,false);

                    }
                  }
                }
                $subtotal = $GLOBALS['subtotal'];
                $retailsubtotal = $GLOBALS['retailsubtotal'];
                $basesubtotal = $GLOBALS['basesubtotal'];

                $subtotalorig = $GLOBALS['subtotalorig'];
                $retailsubtotalorig = $GLOBALS['retailsubtotalorig'];
                $basesubtotalorig = $GLOBALS['basesubtotalorig'];


                $min = 0;
                foreach (@$minimum as $kk => $vv) {
                  $min = $min + $vv['charge'];
                }



                $grandtotal = $subtotal - ($subtotal*@$rowrpt['wpq_discount']/100)+@$rowrpt['wpq_taxed']+@$rowrpt['wpq_shipping']+@$rowrpt['wpq_additionalshipping']+@$rowrpt['wpq_freight']+@$rowrpt['wpq_labor']+@$rowrpt['wpq_handling_ah_amt']+@$rowrpt['wpq_handling_lp_amt']+@$rowrpt['wpq_handling_lp_res_amt'];
                $grandtotal_nocosts = $subtotal + ($subtotal*@$rowrpt['wpq_discount']/100);

                $grandtotalorig = $subtotalorig - ($subtotalorig*@$rowrpt['wpq_discount']/100)+@$rowrpt['wpq_taxed']+@$rowrpt['wpq_shipping']+@$rowrpt['wpq_additionalshipping']+@$rowrpt['wpq_freight']+@$rowrpt['wpq_labor']+@$rowrpt['wpq_handling_ah_amt']+@$rowrpt['wpq_handling_lp_amt']+@$rowrpt['wpq_handling_lp_res_amt'];
/*
                if(@$rowrpt['wpq_chargeminimum']>0) {
                  $grandtotal = $grandtotal + $min;
                  $grandtotalorig = $grandtotalorig + $min;
                }
*/
                $subtotalnull = $subtotal==0?1:$subtotal;


                $basesubtotal==0?$basesubtotal=1:$basesubtotal;
                $grandtotal==0?$grandtotal=1:$grandtotal;
                $basesubtotalorig==0?$basesubtotalorig=1:$basesubtotalorig;
                $grandtotalorig==0?$grandtotalorig=1:$grandtotalorig;

                $client = $rowrpt['client_salescategory'] == 2 ? 'Y' : 'N';
                $marginpercentage = ($subtotal - ($subtotal*@$rowrpt['wpq_discount']/100)-$basesubtotal+$rowrpt['wpq_shipping']-$rowrpt['wpp_finalshippingcost'])/@$grandtotal*100;
                $totalshipping = @$rowrpt['wpq_shipping'] + @$rowrpt['wpq_additionalshipping'] + @$rowrpt['wpq_freight'] + @$rowrpt['wpq_handling_ah_amt']+@$rowrpt['wpq_handling_lp_amt']+@$rowrpt['wpq_handling_lp_res_amt'];
                //$margin = ($subtotal - ($subtotal*@$rowrpt['wpq_discount']/100)-$basesubtotal+$rowrpt['wpq_shipping']-$rowrpt['wpp_finalshippingcost']);

                $margin = $grandtotal - ($subtotal*@$row['wpq_discount']/100)-$basesubtotal-$rowrpt['wpp_finalshippingcost'];

                //$marginpercentage = $margin/@$grandtotal_nocosts*100;
                
                // changed margin calc 04102024 to make it a percentage of the total instead of total retail price
                $marginpercentage = $margin/@$grandtotal*100;

                $tier = 0;
                $payout = 0;
                $percent = 0;

//echo $margin;
                if($marginpercentage >= 25 && $marginpercentage < 50) {
                  $tier = 1;
                  $percent = .05;
                } elseif($marginpercentage >= 50 && $marginpercentage < 70) {
                  $tier = 2;
                  $percent = .1;
                } elseif($marginpercentage >= 70 && $marginpercentage < 80) {
                  $tier = 3;
                  $percent = .15;
                } elseif($marginpercentage >= 80 && $marginpercentage < 90) {
                  $tier = 4;
                  $percent = .2;
                } elseif($marginpercentage >= 90) {
                  $tier = 5;
                  $percent = .4;
                }

                if($tier > 0 && $tier < 5 && $client == 'Y') {
                  $percent += .05;
                }
                $payout = $percent * $margin;

                $val = 1;
                $incexc = 'excl';
                $bg = '';

                if($rowrpt['wpp_excluded']>0) {
                  $bg = 'disabled';
                  $incexc = 'incl';
                  $val = 0;
                } else {
                  //$payouttotal += $payout;

                  $totals = array(
                    'payouttotal'=>$totals['payouttotal']+$payout,
                    'quotetotal'=>$totals['quotetotal']+$grandtotal,
                    'quotedshipping'=>$totals['quotedshipping']+$totalshipping,
                    'shippingcost'=>$totals['shippingcost']+$rowrpt['wpp_finalshippingcost'],
                    'revenue'=>$totals['revenue']+$grandtotal_nocosts,
                    'margin'=>$totals['margin']+$margin,
                    'mincharge'=>$totals['mincharge']+$min,
                  );

                }

                echo '<tr class="'.$bg.'">
                  <td><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $rowrpt['client_id'] . '" target="_blank">' . $rowrpt['client_customername'] . '</a></td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/quotes/view/' . $rowrpt['wpq_id'] . '" target="_blank">' . $rowrpt['wpq_name'] . '</a></td>
                  <td>' . $rowrpt['user_first'] . ' ' . $rowrpt['user_last'] . '</td>
                  <td>' . $rowrpt['ct_name'] . '</td>
                  <td>' . salesCategory($rowrpt['client_salescategory']) . '</td>
                  <td>$'.number_format($grandtotal,2).'</td>
                  <td>$'.number_format($totalshipping,2).'</td>
                  <td>$'.number_format($rowrpt['wpp_finalshippingcost'],2).'</td>

                  <td>$' . number_format($grandtotal_nocosts,2) .'</td>
                  <td>$' . number_format($margin,2) . '</td>
                  <td>' . number_format($marginpercentage,2) . '%</td>
                  <td>$' . @number_format($min,2) . '</td>
                  <td>' . sizeof($pl) . '</td>
                  <td>'.$client.'</td>
                  <td>'.$tier.'</td>
                  <td>$'.number_format($payout,2).'</td>
                  <td><a href="#" class="proj_exclude" data-id="'.$rowrpt['wpp_id'].'" data-value="'.$val.'" data-quoteval="'.number_format($payout,2).'">('.$incexc.')</a></td>
                  </tr>';

                  $ary[$rowrpt['wpp_id']] = array(
                    $rowrpt['client_customername'], 
                    $rowrpt['wpq_name'], 
                    $rowrpt['user_first'] . ' ' . $rowrpt['user_last'], 
                    $rowrpt['ct_name'], 
                    salesCategory($rowrpt['client_salescategory']), 
                    $grandtotal, 
                    $totalshipping, 
                    $rowrpt['wpp_finalshippingcost'],
                    $grandtotal_nocosts, 
                    $margin,
                    $marginpercentage, 
                    $min, 
                    sizeof($pl),
                    $client,
                    $tier,
                    $payout,
                    $val,
                    (int)$rowrpt['wpp_excluded']
                  );
              }
              echo '<tr>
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
//print_r($ary);
              $filename = 'Sales Commission Report'.$filename.' ' . date('Y-m-d');
              echo '</tbody><tbody><tr><td colspan="17" align="right" class="btnsrow">
                <form action="'.$GLOBALS['base_url'].'includes/export.php" method="POST">
                  <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
                  <input type="hidden" name="header" value="' . $head . '">
                  <input type="hidden" name="rpttype" value="sales-commission">
                  <input type="hidden" name="filename" value="Sales Commission Report'.$filename.' ' . date('Y-m-d') . '">
                  <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="CSV">
                </form> 
                <input type="button" class="btn btn-primary btn-sm rep-genpdf" value="PDF"> <input data-target="#savereport"   data-toggle="modal" type="button" class="btn btn-primary btn-sm rep-save" value="Save Report"> <input type="button" class="btn btn-primary btn-sm rep-viewmap" href="' . $GLOBALS['base_url'] . 'includes/maps.php" data-locations=\'' . json_encode($ary) . '\' value="View Map">';
            } else {
              echo '<tr><td colspan=13 align="center">No results found</td></tr></tbody>';
            }
            echo '</table>
              </div>';

            echo '<div id="savereport" class="modal" role="dialog">
              <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title">Save Report</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <form method="POST" action="">
                    <input type="hidden" name="rep_criteria" value=\'' . json_encode($_POST) . '\'>
                    <div class="modal-body">
                    <table class="table tableborder table-condensed">
                      <tr><td>Report Title:</td><td><input type="text" class="form-control input-sm" value="" name="rep_title" placeholder="Report Title"></td></tr>
                      <tr><td>Description:</td><td><textarea class="form-control" value="" name="rep_description" placeholder="Description" style="width:100%;"></textarea></td></tr>
                      <tr><td>Public Report?:</td><td><input type="checkbox" class="" value="1" name="rep_public"></td></tr>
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

          }
        ?>
      </div>

      <div class="col-md-2">
        <div class="boxheader">Saved Reports</div>
        <table class="table table-condensed table-striped">
        <tr><th>Title</th><th>Created By</th><th>Created</th><th></th></tr>
        <?php
          $q = "SELECT * FROM saved_reports LEFT OUTER JOIN users ON user_id = rep_user_id WHERE (rep_user_id = {$_SESSION['user']['user_id']} OR rep_public = 1) AND rep_type = 'sales reports' ORDER BY rep_public, rep_createdate DESC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $remove = '';
              if($_SESSION['user']['user_ut_id'] == 1) {
                $remove = '<a href="?delete='.$row['rep_id'].'"><h4>&times</h4></a>';
              }
              echo '<tr data-toggle="tooltip" title="' . $row['rep_description'] . '"><td><a href="' . $GLOBALS['base_url'] . 'reports/sales-commission-reports/view/' . $row['rep_id'] . '">' . $row['rep_title'] . '</a></td>
                <td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . date('n/j/Y',strtotime($row['rep_createdate'])) . '</td><td>'.$remove.'</td></tr>';
            }
          } else {
            echo 'No saved reports';
          }
        ?>
        </table>
      </div>
    </div>

    <script>
      $(document).ready(function() {
        <?php
          if (isset($ary)) {
        ?>
        var csv_data = <?php echo json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS);?>;
        <?php 
          } else {
          ?>
      var csv_data = [];
          <?php
          }
          ?>

        $(".proj_exclude").click(function(e) {
          e.preventDefault();
          var id = $(this).data("id");
          var t = parseInt($(this).data("value"));
          var value = parseFloat( $(this).attr("data-quoteval").replace(/[^\d\.]/g,''));
          var $this = $(this);

          $.ajax({
            url: base_url+"includes/ajax.php?action=proj_exclude&id="+id+"&val="+t,
            success: function(data){
              if(data!='error') {
                csv_data[id][17] = t;
                if($this.parents("tr:first").hasClass("disabled")) {
                  $(".repttotal").html((parseFloat( $(".repttotal").html().replace(/[^\d\.]/g,'') )+value).toLocaleString() );
                  $this.data("value",1);
                  $this.text("(excl)");
                } else {
                  $(".repttotal").html((parseFloat( $(".repttotal").html().replace(/[^\d\.]/g,'') )-value).toLocaleString() );
                  $this.data("value",0);
                  $this.text("(incl)");
                }
                $this.parents("tr:first").toggleClass("disabled");
              }
            }
          });

        })

        $(".rep-gencsv").click(function() {
          $.ajax({
            url: base_url+"includes/export.php",
            data: {
              header: '<?php echo $head;?>',
              rpttype: 'sales-commission',
              filename: '<?php echo $filename;?>',
              results: csv_data
            },
            type:'post',
            success: function(resp){

            }
          });

        })

      })
    </script>

<?php
  include_once('./includes/footer.php');