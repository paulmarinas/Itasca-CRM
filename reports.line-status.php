<?php
  ob_start();

  $page='Customer Types';
  include_once('./includes/header.php');

  session_write_close();

  if(@$_SESSION['preview']) {
    echo 'prev';
  }

  $now = time();
?>

<br>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= @$closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/line-status/" method="GET">
        <div class="boxheader">Generate Line Status Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php

          echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
            echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_GET['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_GET['to'] . '" autocomplete="off">';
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
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/line-status/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr>
              <th>Line</th>
              <th>WO Number</th>
              <th>Die No</th>
              <th>Status</th>
              <th>Start</th>
              <th>End</th>
              <th>Shift</th>
              <th>Time</th>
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

            /*
            original
            $q = "SELECT DISTINCT l1.*, DATE_ADD(l1.ls_stampdate, INTERVAL -1 HOUR) as StartDate, line_name, group_concat(order_wonumber) AS order_wonumber, die_number, 
              (SELECT DATE_ADD(ls_stampdate, INTERVAL -1 HOUR) FROM linestatus l2 WHERE l2.ls_line_id = l1.ls_line_id AND l2.ls_id > l1.ls_id ORDER BY ls_stampdate LIMIT 1) AS EndDate
              FROM linestatus l1
              JOIN extrusionlines ON line_id = ls_line_id
              LEFT OUTER JOIN schedule ON sched_id = ls_sched_id 
              LEFT OUTER JOIN orders ON order_id = sched_order_id
              LEFT OUTER JOIN parts ON part_id = order_part_id
              LEFT OUTER JOIN quotes ON quote_id = part_quote_id
              LEFT OUTER JOIN dies ON die_id = quote_die_id
              WHERE ls_stampdate BETWEEN '$from' AND '$to'
              AND ls_status NOT IN ('Clear')
              GROUP BY ls_id
              ORDER BY ls_line_id, ls_stampdate";
              */
              $q = "SELECT DISTINCT l1.*, DATE_ADD(l1.ls_stampdate, INTERVAL -1 HOUR) as StartDate, line_name, group_concat(order_wonumber) AS order_wonumber, die_number            
              FROM linestatus l1
              JOIN extrusionlines ON line_id = ls_line_id
              LEFT OUTER JOIN schedule ON sched_id = ls_sched_id 
              LEFT OUTER JOIN orders ON order_id = sched_order_id
              LEFT OUTER JOIN parts ON part_id = order_part_id
              LEFT OUTER JOIN quotes ON quote_id = part_quote_id
              LEFT OUTER JOIN dies ON die_id = quote_die_id
              WHERE ls_stampdate BETWEEN '$from' AND '$to'
              AND ls_status NOT IN ('Clear')
              GROUP BY ls_id
              ORDER BY ls_line_id, ls_stampdate";

            //load full results into data
            $data = [];
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $data[] = $row;
              }
            }

            //go through data and check the next time on the same ls_line_id
            for($i=0, $n=count($data); $i<$n; $i++) {
                            
              $line_id = $data[$i]['ls_line_id'];

              for($j=$i+1; $j<$n; $j++) {
                if ($data[$j]['ls_line_id'] == $line_id) {
                  $data[$i]['EndDate'] = $data[$j]['StartDate'];

                  break;
                }
              }
            }

            $ary = array();
            foreach($data as $row) {
                $hr = 0;
                if (!isset($row['EndDate'])) {
                  $row['EndDate'] = '';
                }
                if($row['EndDate']!='') {
                  $sec = strtotime($row['EndDate']) - strtotime($row['StartDate']);
                  $hr = $sec / 60 / 60;
                }
                $end = $row['EndDate']!=''?date('n/j/Y g:ia',strtotime($row['EndDate'])):'';

                switch ($row['ls_status']) {
                  case 'Tear Down':
                    $status = 'TRDN';
                    break;
                  case 'Start Up/Restart':
                    $status = 'PRDNS';
                    break;
                  case 'Saving':
                    $status = 'PRSV';
                    break;
                  case 'Saving-Yellow':
                    $status = 'PRSV-Y';
                    break;
                  case 'Not Saving':
                    $status = 'PRDNS';
                    break;
                  case 'Set Up':
                    $status = 'SETUP';
                    break;
                  case 'Shutdown':
                    $status = 'TRDN';
                    break;
                  case 'QC Needed':
                    $status = 'QCB';
                    break;
                  case 'Off':
                    $status = 'IDLE';
                    break;
                  
                  default:
                    $status = '';
                    break;
                }
                $ary[] = array($row['line_name'], $row['order_wonumber'], $row['die_number'], $status, date('n/j/Y g:ia',strtotime($row['StartDate'])), $end, $hr);

                echo '<tr>
                    <td>'.$row['line_name'].'</td>
                    <td>'.$row['order_wonumber'].'</td>
                    <td>'.$row['die_number'].'</td>
                    <td>'.$status.'</td>
                    <td>'.date('n/j/Y g:ia',strtotime($row['StartDate'])).'</td>
                    <td>'.$end.'</td>
                    <td></td>
                    <td>'.number_format($hr,3).'</td>
                  </tr>';
              }
            }

          //echo '<p class="mb-5"><a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'" target="_blank" class="btn btn-sm btn-primary">PDF</a> (<a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'&preview=true" target="_blank" class="">preview</a>)</p>';
//echo $total;
//echo json_encode($ary);
          if(@$_GET['from']!='') {
          $filename = date('M j Y', strtotime(@$_GET['from'])).' - '.date('M j Y', strtotime(@$_GET['to']));
          echo '<form action="/includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="rpttype" value="line-status">
            <input type="hidden" name="filename" value="Line Status '.$filename.'">
            <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
          </form>';
        }
        ?>
      </table>
      </div>

    </div>

<?php

if ($_GET['from'] ?? false) {
  $elapsed = time() - $now;

  echo "<p>Report took $elapsed seconds</p>";
}

  include_once('./includes/footer.php');

  $contents = ob_get_clean();

  echo $contents;

  // if ($_GET['from'] ?? false) {
  //   //a report was run
  //   $filename = 'line-status-' . date('Y-m-d-H-i-s');
  //   $filename .= '-from-' . str_replace('/','-', $_GET['from']);
  //   if ($_GET['to'] ?? false) {
  //     $filename .= '-to-' . str_replace('/','-', $_GET['to']);
  //   }
  //   $filename .= '.html';

  //   file_put_contents(__DIR__ . '/report-results/' . $filename, $contents);
  // }