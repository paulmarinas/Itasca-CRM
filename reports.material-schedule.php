<?php
  $page='Customer Types';
  include_once('./includes/header.php');

  $closed = @$_GET['from']!=''?'report-criteria-closed':'';

  if(@$_SESSION['preview']) {
    echo 'prev';
  }
?>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= @$closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/material-schedule/" method="GET">
        <div class="boxheader">Generate Material Schedule Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php

          echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
            echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_GET['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_GET['to'] . '" autocomplete="off">';
          echo '</div>';


          if (isset($_GET['status']) && is_array($_GET['status'])) {
            $sched = @in_array('scheduled', @$_GET['status'])||@sizeof(@$_GET['status'])<1?'checked':'';
            $unsched = @in_array('unsched', @$_GET['status'])?'checked':'';
          } else {
            $sched = $unsched = '';
          }
          echo '<div class="rpt-options"><h4><u>Scheduled</u></h4>';
            echo '<div class="radio"><label><input type="radio" class="" ' . @$sched . ' name="status[]" value="scheduled"> Scheduled</label></div>';
            echo '<div class="radio"><label><input type="radio" class="" ' . @$unsched . ' name="status[]" value="unsched"> Unscheduled</label></div>';
          echo '</div>';

        ?>

        </form>
        </div>
        <?php
          if(@$_GET['from']!='') {
            echo '<div class="show-report-criteria">Show Report Criteria &#9660;</div>';
          }
        ?>

        <?php

          if(@$_GET['from']!='') {
            echo '<div class="row">
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/material-schedule/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr>
              <th>Line</th>
              <th>Die</th>
              <th>WO Number</th>
              <th>Folder Status</th>
              <th>Item</th>
              <th>Item Desc</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th class=\'text-right\'>Amount</th>
            </tr>';
            echo '<table class="table table-condensed table-striped"><thead>'.$head.'</thead><tbody>';

            if(isset($_GET['from']) && $_GET['from']!='') {
              $from = date("Y-m-d",strtotime($_GET['from']));
            } else {
              $from = '1980-01-01';
            }
            if(isset($_GET['to']) && $_GET['to']!='') {
              $to = date("Y-m-d",strtotime($_GET['to']));
            } else {
              $to = '2050-01-01';
            }
            if(isset($_GET['status']) && @in_array('unsched', @$_GET['status'])) {
              $q = "SELECT DISTINCT order_id,quote_id, part_length,  order_quantity, die_id, die_number, pd_notes, qm_id, qm_grft,'' AS sched_starttime, '' AS sched_endtime, order_wofolderstatus, order_wonumber, materials.*
                FROM partdetails 
                JOIN parts ON part_id = pd_part_id
                LEFT OUTER JOIN quotematerials ON qm_id = pd_qd_id
                JOIN orders ON order_part_id = part_id
                LEFT OUTER JOIN materials ON material_id = pd_mat_id
                JOIN quotes ON quote_id = part_quote_id
                JOIN dies ON die_id = quote_die_id
                WHERE NOT EXISTS(SELECT * FROM schedule WHERE sched_order_id = order_id)
                AND pd_type = 1";
            } else {
              $q = "SELECT DISTINCT order_id,quote_id, part_length, line_name, order_quantity, die_id, die_number, pd_notes, sched_starttime, sched_endtime, qm_id, qm_grft, order_wofolderstatus, order_wonumber, materials.*
                FROM partdetails 
                JOIN parts ON part_id = pd_part_id
                LEFT OUTER JOIN quotematerials ON qm_id = pd_qd_id
                JOIN orders ON order_part_id = part_id
                LEFT OUTER JOIN materials ON material_id = pd_mat_id
                JOIN schedule ON sched_order_id = order_id
                JOIN extrusionlines ON line_id = sched_line_id
                JOIN quotes ON quote_id = part_quote_id
                JOIN dies ON die_id = quote_die_id
                WHERE sched_starttime BETWEEN '$from' AND '$to'
                AND pd_type = 1";
            }

            $r = mysqli_query($conn,$q);
//echo $q;
            if(mysqli_num_rows($r)>0) {
              $materials = array();
              while($row = mysqli_fetch_assoc($r)) {
                $quote_calcs = getCalcs($row['quote_id'],'',$conn);
                //$ptwt = $quote_calcs['ptwt'];
                $totft = $row['part_length'] / 12 * $row['order_quantity'];

                $grft = $row['qm_grft'];
                if($row['ItemCodeDesc']=='') {
                  $partdesc = '<b>No Color Selected!</b>';
                } else {
                  $partdesc = $row['ItemCode'] . ' - ' . $row['ItemCodeDesc'];
                }
                $beg = strtotime($row['sched_starttime']) < strtotime('2000-01-01')?'':date('n/j/Y g:ia',strtotime($row['sched_starttime']));
                $end = strtotime($row['sched_endtime']) < strtotime('2000-01-01')?'':date('n/j/Y g:ia',strtotime($row['sched_endtime']));
                $materials[] = array($partdesc, $row['ItemCode'], $row['ItemCodeDesc'], @$row['qm_grft']*$totft/453.59237, $row['die_number'], $beg, $end,@$row['line_name'], $row['order_wonumber'], $row['order_wofolderstatus']);

                if($row['qm_id']) {
                  $q = "SELECT DISTINCT qmc_ldr, materials.*
                    FROM partdetails
                    JOIN parts ON part_id = pd_part_id
                    LEFT OUTER JOIN quotematerialcolors ON qmc_id = pd_qd_id
                    JOIN orders ON order_part_id = part_id
                    LEFT OUTER JOIN materials ON material_id = pd_mat_id
                    JOIN quotes ON quote_id = part_quote_id
                    JOIN dies ON die_id = quote_die_id
                    AND die_id = {$row['die_id']}
                    AND order_id = {$row['order_id']}
                    AND qmc_qm_id = {$row['qm_id']}";
//echo $q;
                  $rr = mysqli_query($conn,$q);
                  if(mysqli_num_rows($rr)>0) {
                    while($col = mysqli_fetch_assoc($rr)) {
                      if($col['ItemCodeDesc']=='') {
                        $partdesc = '<b>No Color Selected!</b>';
                      } else {
                        $partdesc = $col['ItemCode'] . ' - ' . $col['ItemCodeDesc'];
                      }
                      if($col['qmc_ldr'] > 0) {
                        $colorgrft = $grft / $col['qmc_ldr'];
                      }
                      $materials[] = array($partdesc, $col['ItemCode'], $col['ItemCodeDesc'], @$colorgrft*$totft/453.59237, $row['die_number'], $beg,$end,@$row['line_name'], $row['order_wonumber'], $row['order_wofolderstatus']);

                    }
                  }
                }
              }
            } else {
              //echo '<tr><td>No '.@$title.' Records</td></tr>';
            }



            usort($materials, function ($item1, $item2) {
                return $item1[4] <=> $item2[4];
            });
/*
echo '<pre>';
print_r($materials);
echo '</pre>';
*/
            $topmat = $materials;
            foreach ($topmat as $k => $v) {
              foreach ($materials as $kk => $vv) {
                if($vv[4] == $v[4] && $vv[1] == $v[1] && $k != $kk && $v[1] != '') {
                  $materials[$kk][3] = $materials[$kk][3] + $topmat[$k][3];
                  $materials[$kk][5] = $materials[$kk][5] .', '. $topmat[$k][5];
                  $materials[$kk][6] = $materials[$kk][6] .', '. $topmat[$k][6];
                  $materials[$kk][8] = $materials[$kk][8] .', '. $topmat[$k][8];
                  unset($materials[$k]);
                }
              }
            }

            $ary = $materials;
            //print_r($ary);
    
            foreach ($ary as $k => $v) {
              echo '<tr><td>'.$v[7].'</td><td>'.$v[4].'</td><td>' . $v[8] . '</td><td class="text-nowrap">' . $v[9] . '</td><td class="text-nowrap">' . $v[1] . '</td><td>' . $v[2] . '</td><td>'.$v[5].'</td><td>'.$v[6].'</td><td align="right" class="text-nowrap">' . number_format($v[3],3) . ' lbs</td></tr>';
            }



            echo '</table>';
          }
          //echo '<p class="mb-5"><a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'" target="_blank" class="btn btn-sm btn-primary">PDF</a> (<a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'&preview=true" target="_blank" class="">preview</a>)</p>';
//echo $total;
//echo json_encode($ary);
          if(@$_GET['from']!='') {
          $filename = date('M j Y', strtotime(@$_GET['from'])).' - '.date('M j Y', strtotime(@$_GET['to']));
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="rpttype" value="material-usage">
            <input type="hidden" name="filename" value="Material Usage '.$filename.'">
            <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
          </form>';
        }
        ?>
      </table>
      </div>

    </div>

<?php
  include_once('./includes/footer.php');
?>
