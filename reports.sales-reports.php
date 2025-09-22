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
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}reports/sales-reports/view/".$iid."/';</script>";
    }
  }

  if(isset($_POST) && sizeof($_POST)>0) {
    $query = '';
    if(isset($_POST['user_id'])) {
      $query .= ' AND client_user_id IN (';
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

    if(@$_POST['miles']>0) {
      $address = str_replace(" ", "+", $_POST['target']);

      $fullurl = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address.'&key='.$api_key;

      $results = json_decode(file_get_contents($fullurl));

      $lat = $results->results[0]->geometry->location->lat;
      $lng = $results->results[0]->geometry->location->lng;

      $query .= " AND ( 3959 * acos( cos( radians($lat) ) * cos( radians( client_lat ) ) * cos( radians( client_lng ) - radians($lng) ) + sin( radians($lat) ) * sin( radians( client_lat ) ) ) ) < {$_POST['miles']} ";
    }
//echo $query;
  }

  $closed = sizeof($_POST)>0?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-md-9">
        <div class="report-criteria <?= $closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/sales-reports/" method="POST">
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
          $q = "SELECT DISTINCT client_tier FROM clients WHERE client_deletedate IS NULL AND client_tier != '' ORDER BY client_tier";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Tier</u></h4>';
          $check15 = @$_POST['tiers15']==''?'':'checked';
          $check510 = @$_POST['tiers510']==''?'':'checked';
          $check1015 = @$_POST['tiers1015']==''?'':'checked';
          $check1520 = @$_POST['tiers1520']==''?'':'checked';
          $check20 = @$_POST['tiers20']==''?'':'checked';
          echo '<div class="checkbox tierwrapper"><label><input type="checkbox" class="tierbox" ' . $check15 . ' name="tiers15" min="1" max="5">Tiers 1-5</label></div>';
          echo '<div class="checkbox tierwrapper"><label><input type="checkbox" class="tierbox" ' . $check510 . ' name="tiers510" min="5" max="10">Tiers 5-10</label></div>';
          echo '<div class="checkbox tierwrapper"><label><input type="checkbox" class="tierbox" ' . $check1015 . ' name="tiers1015" min="10" max="15">Tiers 10-15</label></div>';
          echo '<div class="checkbox tierwrapper"><label><input type="checkbox" class="tierbox" ' . $check1520 . ' name="tiers1520" min="15" max="20">Tiers 15-20</label></div>';
          echo '<div class="checkbox tierwrapper"><label><input type="checkbox" class="tierbox" ' . $check20 . ' name="tiers20" min="20" max="500">Tiers 20+</label></div>';

          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POS['client_tier']) && mysqli_num_rows($r) == sizeof(@$_POST['client_tier'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['client_tier'])) {
                $checked = in_array($row['client_tier'], $_POST['client_tier'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="client_tier[]" value="' . $row['client_tier'] . '"> ' . $row['client_tier'] . '</label></div>';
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
          if(@$_POST['date']!='') {
            $date = date("m/d/Y",strtotime(@$_POST['date']));
          } else {
            $date = date("m/d/Y",time());
          }
          echo '<div class="rpt-options"><h4><u>As Of</u></h4>';
          echo 'Activity Before <input type="text" class="form-control input-sm datepicker" size=8 name="date" placeholder="Date" value="'.$date.'">';
          echo '</div>';
          echo '';
        ?>

        </form>
        </div>
        <?php
          if(sizeof($_POST)>0) {
            echo '<div class="show-report-criteria">Show Report Criteria &#9660;</div>';
          }

        ?>

        <?php
        
          if(sizeof($_POST)>0) {
            $name = $filename = '';

            if($id > 0) {
              $name = ' (' . $report['rep_title'] . ')';
              $filename = ' - ' . $report['rep_title'];
            }
            echo '<div class="row">
              <div class="boxheader">Results ' . $name . '<a href="' . $GLOBALS['base_url'] . 'reports/sales-reports/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr><th>Cust No</th><th>Customer Name</th><th>City</th><th>State</th><th>Sales Agent</th><th>Customer Type</th><th>Sales Category</th><th>Tier</th><th>Last Activity</th></tr>';
            echo '<table class="table table-condensed table-striped sort-table"><thead>'.$head.'</thead><tbody>';

            $q = "SELECT * 
              FROM clients 
              LEFT OUTER JOIN customer_types ON ct_id = client_ct_id
              LEFT OUTER JOIN users ON user_id = client_user_id
              WHERE 1=1 $query";
//echo $q;
            $r = mysqli_query($conn,$q);

            if(mysqli_num_rows($r)>0) {

              $ary = array();
              while($row = mysqli_fetch_assoc($r)) {
                $ary[] = $row;
                $date = '';
                if(@$_POST['date']!='') {
                  $date = date("Y-m-d",strtotime($_POST['date']));
                }
                echo '<tr><td>' . $row['client_customerno'] . '</td><td><a href="' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '" target="_blank">' . $row['client_customername'] . '</a></td><td>' . $row['client_city'] . '</td><td>' . $row['client_state'] . '</td><td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . $row['ct_name'] . '</td><td>' . salesCategory($row['client_salescategory']) . '</td><td>' . $row['client_tier'] . '</td><td>' . getLastActivity($row['client_id'],'client',$conn, $date) . '</td></tr>';
              }
              echo '</tbody><tbody><tr><td colspan=9 align="right" class="btnsrow">
                <form action="'.$GLOBALS['base_url'].'includes/export.php" method="POST">
                  <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
                  <input type="hidden" name="header" value="' . $head . '">
                  <input type="hidden" name="rpttype" value="sales">
                  <input type="hidden" name="filename" value="Sales Report'.$filename.' ' . date('Y-m-d') . '">
                  <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="CSV">
                </form> 
                <input type="button" class="btn btn-primary btn-sm rep-genpdf" value="PDF"> <input data-target="#savereport"   data-toggle="modal" type="button" class="btn btn-primary btn-sm rep-save" value="Save Report"> <input type="button" class="btn btn-primary btn-sm rep-viewmap" href="' . $GLOBALS['base_url'] . 'includes/maps.php" data-locations=\'' . json_encode($ary) . '\' value="View Map">';
            } else {
              echo '<tr><td colspan=9 align="center">No results found</td></tr></tbody>';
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

      <div class="col-md-3">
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
              echo '<tr data-toggle="tooltip" title="' . $row['rep_description'] . '"><td><a href="' . $GLOBALS['base_url'] . 'reports/sales-reports/view/' . $row['rep_id'] . '">' . $row['rep_title'] . '</a></td>
                <td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . date('n/j/Y',strtotime($row['rep_createdate'])) . '</td><td>'.$remove.'</td></tr>';
            }
          } else {
            echo 'No saved reports';
          }
        ?>
        </table>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
