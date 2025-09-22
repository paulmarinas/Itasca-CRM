<?php
  $page='Line Revenue';
  include_once('./includes/header.php');

  if(@$_SESSION['preview']) {
    echo 'prev';
  }
  $closed = @$_GET['from']!='' ?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= @$closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/line-revenue/" method="GET">
        <div class="boxheader">Generate Quality Control Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php
          echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
            echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_GET['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_GET['to'] . '" autocomplete="off">';
          echo '</div>';
        ?>

        <?php
          $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL ORDER BY line_name";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Lines</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_GET['line_id']) && mysqli_num_rows($r) == sizeof(@$_GET['line_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_GET['line_id'])) {
                $checked = in_array($row['line_id'], $_GET['line_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="line_id[]" value="' . $row['line_id'] . '"> ' . $row['line_name'] . '</label></div>';
            }
          }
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
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/line-revenue/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';

              $head = '<tr>
                <th>Line</th>
                <th class=\'text-right\'>Revenue</th>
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
            $line = '';
            if(isset($_GET['line_id'])) {
              $line = ' AND line_id IN ('.implode(",", $_GET['line_id']).')';
            }

            $q = "SELECT line_id,line_name, SUM(order_saleprice * order_quantity) AS total 
              FROM schedule
              JOIN orders ON order_id = sched_order_id
              JOIN parts ON part_id = order_part_id
              JOIN quotes ON part_quote_id = quote_id 
              JOIN extrusionlines ON line_id = sched_line_id
              WHERE sched_starttime BETWEEN '$from' AND '$to'
              $line
              GROUP BY line_id";
//echo $q;

            $r = mysqli_query($conn,$q);
//echo $q;
            if(mysqli_num_rows($r)>0) {
              $ary = array();
              $grand = 0;
              while($row = mysqli_fetch_assoc($r)) {
                $ary[] = array($row['line_name'],$row['total']);
                $grand += $row['total'];
                echo '<tr><td>'.$row['line_name'].'</td><td class="text-right">$'.number_format($row['total'],2).'</td></tr>';
              }
              echo '<tr><td class="font-weight-bold">Total</td><td class="text-right font-weight-bold">$'.number_format($grand,2).'</td></tr>';
            } else {
              echo '<tr><td>No Results</td></tr>';
            }
          }
          
//echo json_encode($ary);
        if(@$_GET['from']!='' && @$ary) {
          $to = @$_GRT['to']==''?date('M j Y'):date('M j Y', strtotime(@$_GET['to']));
          $filename = date('M j Y', strtotime(@$_GET['from'])).' - '.$to;
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="rpttype" value="line-revenue">
            <input type="hidden" name="filename" value="Line Revenue - '.$filename.'">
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
