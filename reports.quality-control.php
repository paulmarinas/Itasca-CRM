<?php
  $page='Quality Control';
  include_once('./includes/header.php');


  $closed = @$_GET['qc_type']!='' ?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= @$closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/quality-control/" method="GET">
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

        <?php
          $q = "SELECT * FROM dies WHERE die_deletedate IS NULL ORDER BY die_number";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Dies</u></h4>
            <select name="die_id" class="form-control">';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_GET['line_id']) && mysqli_num_rows($r) == sizeof(@$_GET['line_id'])) {
                $checked = 'selected';
              }
              echo '<option ' . $checked . ' value="">Select Die</option>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_GET['die_id'])) {
                $checked = $row['die_id'] == $_GET['die_id']?'selected':'';
              }
              echo '<option ' . $checked . ' value="'.$row['die_id'].'">' . $row['die_number'] . '</option>';
            }
          }
          echo '</select></div>';
        ?>

        <?php
/*
          echo '<div class="rpt-options"><h4><u>Dies</u></h4>';
            echo '<input type="text" class="form-control input-sm" id="dies_auto" name="die" placeholder="From" size=12 value="' . @$_GET['from'] . '" autocomplete="off">
              <div id="die_results" class="srch_results"></div>';
          echo '</div>';
*/
        ?>

          <div class="rpt-options"><h4><u>QC Type</u></h4>
            <select name="qc_type[]" class="form-control" multiple size=7>
              <option value="length" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array("length", $_GET['qc_type'])?"selected":"";?>>Length</option>
              <option value="appearance" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array('appearance', $_GET['qc_type'])?'selected':'';?>>Appearance</option>
              <option value="bow" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array('bow', $_GET['qc_type'])?'selected':'';?>>Bow</option>
              <option value="fit-function" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array('fit-function', $_GET['qc_type'])?'selected':'';?>>Fit & Function</option>
              <option value="dimension" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array('dimension', $_GET['qc_type'])?'selected':'';?>>Dimension</option>
              <option value="color" <?php echo isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0 && in_array("color", $_GET['qc_type'])?"selected":"";?>>Color</option>
            </select>
          </div>
        </form>
        </div>
        <?php
          if(isset($_GET['from']) && $_GET['from']!='') {
            echo '<div class="show-report-criteria">Show Report Criteria &#9660;</div>';
          }
        ?>

        <?php

          if(isset($_GET['from']) && $_GET['from']!='') {
            echo '<div class="row">
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/quality-control/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = array();

            if(isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0) {
              foreach ($_GET['qc_type'] as $v) {
                if($v=='color' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                    <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>L Nom</th>
                    <th>L Tol</th>
                    <th>L Reading</th>
                    <th>a Nom</th>
                    <th>a Tol</th>
                    <th>a Reading</th>
                    <th>b Nom</th>
                    <th>b Tol</th>
                    <th>b Reading</th>
                    <th>de</th>
                    <th>deCMC</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';
                }
                if($v=='dimension' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                     <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>Tab</th>
                    <th>Characteristic</th>
                    <th>Nominal</th>
                    <th>Tolerance</th>
                    <th>Reading</th>
                    <th>Order ID</th>
                    <th>Operator Initials</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';
                }
                if($v=='bow' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                     <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>Surface</th>
                    <th>Length</th>
                    <th>Nominal</th>
                    <th>Tolerance</th>
                    <th>Reading</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';
                }
                if($v=='fit-function' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                     <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>Tab</th>
                    <th>Characteristic</th>
                    <th>Reading</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';              
                }
                if($v=='length' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                     <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>Length Nom</th>
                    <th>Length Tol</th>
                    <th>Length Reading</th>
                    <th>Length Temp</th>
                    <th>Angle Nom</th>
                    <th>Angle Reading</th>
                    <th>Cut Reading</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';              
                }
                if($v=='appearance' || $v == 'all') {
                  $head[] = '<tr>
                    <th>Die Number</th>
                     <th>Cust Part No</th>
                    <th>Part Number</th>
                    <th>Line</th>
                    <th>Category</th>
                    <th>Characteristic</th>
                    <th>Record</th>
                    <th>Reading</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Line Status</th>
                  </tr>';              
                }
                
              }
            }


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
            $die = '';
            if(isset($_GET['die_id']) && $_GET['die_id']!='') {
              $die = ' AND die_id = '.$_GET['die_id'];
            }

            $ary = array();

            if(isset($_GET['qc_type']) && is_array($_GET['qc_type']) && sizeof($_GET['qc_type']) > 0) {
              foreach ($_GET['qc_type'] as $k => $v) {

                if($v=='color') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, line_id, qc_c_l AS 'L Nominal', qc_c_l_tol AS 'L Tolerance', qc_c_obs_l AS 'L Reading', 
                      qc_c_a AS 'a Nominal', qc_c_a_tol AS 'a Tolerance', qc_c_obs_a AS 'a Reading', 
                      qc_c_b AS 'b Nominal', qc_c_b_tol AS 'b Tolerance', qc_c_obs_b AS 'b Reading', 
                      qc_c_obs_de AS de, qc_c_obs_decmc AS deCMC, order_wonumber AS 'Order ID', qc_c_obs_stampdate AS Date, part_custpartno
                    FROM dies
                    JOIN quotes ON quote_die_id = die_id
                    JOIN parts ON part_quote_id = quote_id
                    JOIN orders ON order_part_id = part_id
                    JOIN schedule ON sched_order_id = order_id
                    JOIN extrusionlines ON line_id = sched_line_id
                    JOIN qc_color_observations ON qc_c_obs_order_id = order_id
                    JOIN qc_color ON qc_c_id = qc_c_obs_qc_c_id
                    WHERE qc_c_obs_stampdate BETWEEN '$from' AND '$to'
                    $line
                    $die
                    ORDER BY die_number, qc_c_obs_stampdate";
                }
                if($v=='dimension') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, line_id, qc_dim_tab AS Tab, qc_dim_characteristic AS 'Char', qc_dim_nom AS Nominal, qc_dim_tol AS Tolerance, 
                      order_wonumber AS 'Order ID', qc_dim_obs_value AS Reading, qc_dim_obs_stampdate AS Date, part_custpartno, qc_dim_obs_initials
                    FROM dies
                    JOIN quotes ON quote_die_id = die_id
                    JOIN parts ON part_quote_id = quote_id
                    JOIN orders ON order_part_id = part_id
                    JOIN schedule ON sched_order_id = order_id
                    JOIN extrusionlines ON line_id = sched_line_id
                    JOIN qc_dimensions_observations ON qc_dim_obs_order_id = order_id
                    JOIN qc_dimensions ON qc_dim_id = qc_dim_obs_qc_dim_id
                    WHERE qc_dim_obs_stampdate BETWEEN '$from' AND '$to'
                    $line
                    $die
                    ORDER BY die_number, qc_dim_obs_stampdate, qc_dim_tab";
                }
                if($v=='bow') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, line_id,
                    B1_REFSURF AS Surface1, B1_LTEST AS 'Length1', B1_NOM AS Nominal1, B1_TOL AS Tolerance1,  qc_b_obs_b1 AS Reading1,
                    B2_REFSURF AS Surface2, B2_LTEST AS 'Length2', B2_NOM AS Nominal2, B2_TOL AS Tolerance2,  qc_b_obs_b2 AS Reading2,
                    B3_REFSURF AS Surface3, B3_LTEST AS 'Length3', B3_NOM AS Nominal3, B3_TOL AS Tolerance3,  qc_b_obs_b3 AS Reading3,
                    B4_REFSURF AS Surface4, B4_LTEST AS 'Length4', B4_NOM AS Nominal4, B4_TOL AS Tolerance4,  qc_b_obs_b4 AS Reading4,
                     order_wonumber AS 'Order ID', qc_b_obs_stampdate AS Date, part_custpartno
                   FROM dies
                   JOIN quotes ON quote_die_id = die_id
                   JOIN parts ON part_quote_id = quote_id
                   JOIN orders ON order_part_id = part_id
                   JOIN schedule ON sched_order_id = order_id
                   JOIN extrusionlines ON line_id = sched_line_id
                   JOIN qc_bow_observations ON qc_b_obs_order_id = order_id
                   JOIN qc_bow ON qc_b_id = qc_b_obs_qc_b_id
                   WHERE qc_b_obs_stampdate BETWEEN '$from' AND '$to'
                   $line
                    $die
                   ORDER BY die_number, qc_b_obs_stampdate";
                }
                if($v=='fit-function') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, FF_TAB AS Tab, FF_CHAR AS 'Char', 
                     order_wonumber AS 'Order ID', qc_ff_obs_value AS Reading, qc_ff_obs_stampdate AS Date, part_custpartno
                   FROM dies
                   JOIN quotes ON quote_die_id = die_id
                   JOIN parts ON part_quote_id = quote_id
                   JOIN orders ON order_part_id = part_id
                   JOIN schedule ON sched_order_id = order_id
                   JOIN extrusionlines ON line_id = sched_line_id
                   JOIN qc_fitfunction_observations ON qc_ff_obs_order_id = order_id
                   JOIN qc_fitfunction ON qc_ff_id = qc_ff_obs_qc_ff_id
                   WHERE qc_ff_obs_stampdate BETWEEN '$from' AND '$to'
                   $line
                    $die
                   ORDER BY die_number, qc_ff_obs_stampdate, FF_TAB";
                }
                if($v=='length') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, line_id,
                      SPEC_NOM AS 'Length Nom', SPEC_TOL AS 'Length Tol', qc_l_obs_length AS 'Length Reading', qc_l_obs_temp AS 'Length Temp',
                      CANOM AS 'Angle Nom', qc_l_obs_ca AS 'Angle Reading',
                      qc_l_obs_cq AS 'Quality Reading',
                      SHRINK AS 'Shrink',
                      order_wonumber AS 'Order ID', qc_l_obs_stampdate AS Date, part_custpartno
                    FROM dies
                    JOIN quotes ON quote_die_id = die_id
                    JOIN parts ON part_quote_id = quote_id
                    JOIN orders ON order_part_id = part_id
                    JOIN schedule ON sched_order_id = order_id
                    JOIN extrusionlines ON line_id = sched_line_id
                    JOIN qc_length_observations ON qc_l_obs_order_id = order_id
                    JOIN qc_length ON qc_l_id = qc_l_obs_qc_l_id
                    WHERE qc_l_obs_stampdate BETWEEN '$from' AND '$to'
                    $line
                    $die
                    ORDER BY die_number, qc_l_obs_stampdate";
                }
                if($v=='appearance') {
                  $q = "SELECT die_number AS 'Die Number', part_number AS PartNo, line_name AS Line, line_id,
                      Category AS 'Cat', APP_CHAR AS 'Char', CHAR_REC AS 'Record', qc_a_obs_value AS 'Reading', 
                         order_wonumber AS 'Order ID', qc_a_obs_stampdate AS Date, part_custpartno
                    FROM dies
                    JOIN quotes ON quote_die_id = die_id
                    JOIN parts ON part_quote_id = quote_id
                    JOIN orders ON order_part_id = part_id
                    JOIN schedule ON sched_order_id = order_id
                    JOIN extrusionlines ON line_id = sched_line_id
                    JOIN qc_appearance_observations ON qc_a_obs_order_id = order_id
                    JOIN qc_appearance ON qc_a_id = qc_a_obs_qc_a_id
                    WHERE qc_a_obs_stampdate BETWEEN '$from' AND '$to'
                    $line
                    $die
                    ORDER BY die_number, qc_a_obs_stampdate";
                }
                $r = mysqli_query($conn,$q);
    //echo $q;
                echo '<h4>'.ucfirst($v).'</h4>';
                  echo '<table class="table table-condensed table-striped"><thead>'.$head[$k].'</thead><tbody>';
                if(mysqli_num_rows($r)>0) {

                  while($row = mysqli_fetch_assoc($r)) {
                    if($v=='color') {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                        $row['L Nominal'], $row['L Tolerance'], $row['L Reading'], 
                        $row['a Nominal'], $row['a Tolerance'], $row['a Reading'], 
                        $row['b Nominal'], $row['b Tolerance'], $row['b Reading'], 
                        $row['de'], $row['deCMC'], $row['Order ID'], 
                        date('n/j/Y g:ia',strtotime($row['Date'])),
                        $status['ls_status']);

                      echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                        <td>'.$row['L Nominal'].'</td><td>'.$row['L Tolerance'].'</td><td>'.$row['L Reading'].'</td>
                        <td>'.$row['a Nominal'].'</td><td>'.$row['a Tolerance'].'</td><td>'.$row['a Reading'].'</td>
                        <td>'.$row['b Nominal'].'</td><td>'.$row['b Tolerance'].'</td><td>'.$row['b Reading'].'</td>
                        <td>'.$row['de'].'</td><td>'.$row['deCMC'].'</td><td>'.$row['Order ID'].'</td>
                        <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                        <td>'.$status['ls_status'].'</td></tr>';
                    }
                    if($v=='dimension') {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                        $row['Tab'], $row['Char'],
                        $row['Nominal'], $row['Tolerance'], $row['Reading'], 
                        $row['Order ID'], 
                        date('n/j/Y g:ia',strtotime($row['Date'])),
                        $status['ls_status']);

                      echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                        <td>'.$row['Tab'].'</td><td>'.$row['Char'].'</td>
                        <td>'.$row['Nominal'].'</td><td>'.$row['Tolerance'].'</td><td>'.$row['Reading'].'</td>
                        <td>'.$row['Order ID'].'</td>
                        <td>' . $row['qc_dim_obs_initials'] . '</td>
                        <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                        <td>'.$status['ls_status'].'</td></tr>';                  
                    }
                    if($v=='bow') {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $i = 1;
                      while($i < 4) {
                        if($row['Tolerance'.$i]!=0 || $row['Nominal'.$i]!=0) {
                          $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                            $row['Surface'.$i], $row['Length'.$i],
                            $row['Nominal'.$i], $row['Tolerance'.$i], $row['Reading'.$i], 
                            $row['Order ID'], 
                            date('n/j/Y g:ia',strtotime($row['Date'])),
                            $status['ls_status']);
                          echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                            <td>'.$row['Surface'.$i].'</td><td>'.$row['Length'.$i].'</td>
                            <td>'.$row['Nominal'.$i].'</td><td>'.$row['Tolerance'.$i].'</td><td>'.$row['Reading'.$i].'</td>
                            <td>'.$row['Order ID'].'</td>
                            <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                            <td>'.$status['ls_status'].'</td></tr>';                  
                        }
                        $i++;
                      }
                    }
                    if($v=='fit-function' && is_array($row) && isset($row['line_id'])) {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                        $row['Tab'], $row['Char'],
                        $row['Reading'], 
                        $row['Order ID'], 
                        date('n/j/Y g:ia',strtotime($row['Date'])),
                        $status['ls_status']);

                      echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                        <td>'.$row['Tab'].'</td><td>'.$row['Char'].'</td>
                        <td>'.$row['Reading'].'</td>
                        <td>'.$row['Order ID'].'</td>
                        <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                        <td>'.$status['ls_status'].'</td></tr>';                  
                    }
                    if($v=='length') {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $length = $row['Length Reading'];
                      if($row['Length Temp']=='hot') {
                        $length = $row['Length Reading'] - $row['Shrink'];
                      }

                      $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                        $row['Length Nom'], $row['Length Tol'],
                        $length, 
                        $row['Length Temp'],
                        $row['Angle Nom'], $row['Angle Reading'], 
                        $row['Quality Reading'], 
                        $row['Order ID'], 
                        date('n/j/Y g:ia',strtotime($row['Date'])),
                        $status['ls_status']);

                      echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                        <td>'.$row['Length Nom'].'</td><td>'.$row['Length Tol'].'</td>
                        <td>'.$length.'</td><td>'.$row['Length Temp'].'</td>
                        <td>'.$row['Angle Nom'].'</td><td>'.$row['Angle Reading'].'</td>
                        <td>'.$row['Quality Reading'].'</td>
                        <td>'.$row['Order ID'].'</td>
                        <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                        <td>'.$status['ls_status'].'</td></tr>';                  
                    }
                    if($v=='appearance') {
                      $q = "SELECT ls_status FROM linestatus WHERE ls_line_id = {$row['line_id']} AND ls_stampdate < '{$row['Date']}' ORDER BY ls_stampdate DESC LIMIT 1";
                      $rr = mysqli_query($conn, $q);

                      if(mysqli_num_rows($rr) > 0) {
                        $status = mysqli_fetch_assoc($rr);
                      }

                      $ary[$v][] = array($row['Die Number'], $row['part_custpartno'], $row['PartNo'], $row['Line'], 
                        $row['Cat'], $row['Char'], $row['Record'],
                        $row['Reading'], 
                        $row['Order ID'], 
                        date('n/j/Y g:ia',strtotime($row['Date'])),
                        $status['ls_status']);

                      echo '<tr><td>'.$row['Die Number'].'</td><td>'.$row['part_custpartno'].'</td><td>'.$row['PartNo'].'</td><td>'.$row['Line'].'</td>
                        <td>'.$row['Cat'].'</td><td>'.$row['Char'].'</td><td>'.$row['Record'].'</td>
                        <td>'.$row['Reading'].'</td>
                        <td>'.$row['Order ID'].'</td>
                        <td>'.date('n/j/Y g:ia',strtotime($row['Date'])).'</td>
                        <td>'.$status['ls_status'].'</td></tr>';                  

                    }
                  }
                  } else {
                    echo '<tr><td>No Results</td></tr>';
                  }
                  echo '</tbody></table>';
                }
              }
            }

//echo json_encode($ary);
        if(@$_GET['from']!='' && @$ary) {
          $filename = date('M j Y', strtotime(@$_GET['from'])).' - '.date('M j Y', strtotime(@$_GET['to']));
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value=\'' . json_encode($head, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="qc_types" value=\'' . json_encode($_GET['qc_type'], JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="rpttype" value="qc_'.implode('_', $_GET['qc_type']).'">
            <input type="hidden" name="filename" value="QC Report - '.ucwords(str_replace("-", " ", implode('_', $_GET['qc_type']))).' - '.$filename.'">
            <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
          </form>';
        }
        ?>
      </div>

    </div>

<?php
  include_once('./includes/footer.php');
?>
