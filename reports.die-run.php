<?php
  $page='Quality Control';
  include_once('./includes/header.php');

  if(@$_SESSION['preview']) {
    echo 'prev';
  }
  $closed = @$_GET['qc_type']!='' ?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= @$closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/die-run/" method="GET">
        <div class="boxheader">Generate Die Run Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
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
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/die-run/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr>
              <th>Die Number</th>
              <th>Hours</th>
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
            $q = "SELECT DISTINCT die_number, schedule.* 
              FROM dies
              JOIN quotes ON quote_die_id = die_id
              JOIN parts ON part_quote_id = quote_id
              JOIN orders ON order_part_id = part_id
              JOIN schedule ON sched_order_id = order_id
              WHERE (
                (sched_starttime < '$from' AND sched_endtime >= '$to')
                  OR (sched_starttime < '$from' AND sched_endtime <= '$to' AND sched_endtime >= '$from') 
                  OR (sched_starttime > '$from' AND sched_endtime <= '$to' )
                  OR (sched_starttime > '$from' AND sched_endtime >= '$to' AND sched_starttime < '$to')
              )
              ORDER BY die_number";
            $r = mysqli_query($conn,$q);

            if(mysqli_num_rows($r)>0) {
              $ary = array();
              $rec = [];
              $dies = [];

              while($row = mysqli_fetch_assoc($r)) {
                $rec[] = $row;
              }
//print_r($rec);
              foreach ($rec as $k => $v) {
                if(!array_key_exists($v['die_number'], $dies)) {
                  $dies[$v['die_number']] = 0;
                }

                $dow = date('N', strtotime($v['sched_starttime']));

                $days = $dow + (strtotime($v['sched_endtime']) - strtotime($v['sched_starttime'])) / (60*60*24);

                $wknds = floor($days / 7);
                $hours = ((strtotime($v['sched_endtime']) - strtotime($v['sched_starttime'])) / (60*60)) - ($wknds*48);
                $curr = $dies[$v['die_number']];
//echo $v['sched_id'].' - '.$v['die_number'].' - '.$v['sched_starttime'].' - '.$v['sched_endtime'].' - '.$wknds.' - '.$hours.'<br>';
                $dies[$v['die_number']] = $curr+$hours;
//echo $dies[$v['die_number']].'<br>';
//print_r($dies);
              }

              foreach ($dies as $k => $v) {
                $ary[] = array($k, $v);
                echo '<tr><td>'.$k.'</td><td>'.$v.'</td></tr>';
              }

            } else {
              echo '<tr><td>No Results</td></tr>';
            }
          }
          
//echo json_encode($ary);
        if(@$_GET['from']!='' && @$ary) {
          $filename = date('M j Y', strtotime(@$_GET['from'])).' - '.date('M j Y', strtotime(@$_GET['to']));
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="filename" value="Die Run Report - '.$filename.'">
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
