<?php
  include_once('./includes/header.php');



  $query = '';
  $rec = array();
  
  if(isset($_POST) && sizeof($_POST)>0) {
    if(isset($_POST['from']) || isset($_POST['to'])) {
      $query .= ' AND IFNULL(order_deliverydate, "2000-01-01") BETWEEN ';
      if(isset($_POST['from']) && $_POST['from']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['from'])) . "' AND ";
      } else {
        $query .= "'1900-01-01' AND ";
      }

      if(isset($_POST['to']) && $_POST['to']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['to'])) . "'";
      } else {
        $query .= "'2040-01-01'";
      }
    }

    $q = "SELECT *
      FROM schedule
      JOIN orders ON order_id = sched_order_id
      JOIN parts ON part_id = order_part_id
      JOIN quotes ON quote_id = part_quote_id
      WHERE 1=1
      $query";
    $r = mysqli_query($conn, $q);

    if(mysqli_num_rows($r) > 0) {
      while($row = mysqli_fetch_assoc($r)) {
        $rec[] = $row;
      }
    }
  }
?>


  <div class="row mt-5">
    <div class="col-md-12">
      <form action="" method="POST">
      <div class="boxheader">Generate Material Schedule Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
      <?php

        echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
          echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_POST['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_POST['to'] . '" autocomplete="off">';
        echo '</div>';
      ?>

      </form>
<?php
  
  if(is_array($rec) && isset($rec[0]) && is_array($rec[0]) && count($rec[0]) > 0) {
    $head = '<tr><th>Description</th><th>WO Number</th><th>Due Date</th><th>Complete Date</th><th>Days Diff</th></tr>';
?>
      <div class="boxheader">Results<span class="icon-grp small font-weight-normal h6" style="letter-spacing: 0px; font-size:12px;">
      </span></div>

      <table class="table table-striped tableborder table-condensed">
        <thead>
          <?php echo $head; ?>
        </thead>
        <tbody>
          <?php
            $ary = array();
            foreach ($rec as $k => $v) {
              $due = strtotime($v['order_deliverydate']);
              $done = strtotime($v['sched_endtime']);
              $datediff = $due - $done;

              echo '<tr>
                <td><a href="'.$GLOBALS['base_url'].'quotes/view/'.$v['quote_id'].'" target="_blank">'.$v['quote_description'].'</a></td>
                <td><a href="'.$GLOBALS['base_url'].'orders/view/'.$v['order_id'].'" target="_blank">'.$v['order_wonumber'].'</a></td>
                <td>'.nullDate($v['order_deliverydate'], 'n/j/Y').'</td>
                <td>'.nullDate($v['sched_endtime'], 'n/j/Y').'</td>
                <td>'.round($datediff / (60 * 60 * 24)).'</td>
              </tr>';

              $ary[] = array($v['quote_description'], $v['order_wonumber'], nullDate($v['order_deliverydate'], 'n/j/Y'), nullDate($v['sched_endtime'], 'n/j/Y'), round($datediff / (60 * 60 * 24)));
            }
          ?>
        </tbody>
      </table>
      <?php
        if(@$_POST['from']!='') {
          $filename = date('M j Y', strtotime(@$_POST['from'])).' - '.date('M j Y', strtotime(@$_POST['to']));
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="rpttype" value="on-time">
            <input type="hidden" name="filename" value="On Time Percentage '.$filename.'">
            <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
          </form>';
        }
      ?>           
<?php
  }
?>

    </div>
  </div>
<?php
  include_once('./includes/footer.php');
?>



