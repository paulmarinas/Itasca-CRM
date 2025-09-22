<?php
  $page='Customer Types';
  include_once('./includes/header.php');

  if($id > 0) {
    $q = "SELECT * FROM saved_reports WHERE rep_id = $id";
    $r = mysqli_query($conn,$q);
    $report = mysqli_fetch_assoc($r);
//echo $row['rep_criteria'];
    $_POST = json_decode($report['rep_criteria']);
    $_POST = json_decode(json_encode($_POST), true);
//print_r($_POST);
  }

  if(isset($_POST['rep_criteria'])) {
    $public = 0;
    if(@$_POST['rep_public']!='') {
      $public = 1;
    }
    $q = "INSERT INTO saved_reports (rep_type,rep_title,rep_description,rep_criteria,rep_public,rep_user_id,rep_createdate)
      SELECT 'activity reports','" . mysqli_escape_string($conn,$_POST['rep_title']) . "','" . mysqli_escape_string($conn,$_POST['rep_description']) . "','{$_POST['rep_criteria']}', $public, {$_SESSION['user']['user_id']},NOW()";
    $r = mysqli_query($conn,$q);
    $iid = mysqli_insert_id($conn);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}reports/activity-reports/view/".$iid."/';</script>";
    }
  }

  if(isset($_POST) && sizeof($_POST)>0) {
    $query = '';
    if(isset($_POST['user_id'])) {
      $query .= ' AND la_user_id IN (';
      foreach (@$_POST['user_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['from']) || isset($_POST['to'])) {
      $query .= ' AND (la_completedate BETWEEN ';
      if(isset($_POST['from']) && $_POST['from']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['from'])) . "' AND ";
      } else {
        $query .= "'1980-01-01' AND ";
      }

      if(isset($_POST['to']) && $_POST['to']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['to'])) . "'";
      } else {
        $query .= "'2020-01-01'";
      }
      $query .= " OR (la_completedate IS NULL AND la_deletedate IS NULL))";
    }
    if(isset($_POST['regarding'])) {
      $query .= ' AND (';
      foreach ($_POST['regarding'] as $k => $v) {
        if($v=='customer'){
          $query .= " la_client_id > 0 OR ";
        }
        if($v=='lead'){
          $query .= " la_leads_id > 0 OR ";
        }
        if($v=='project'){
          $query .= " la_wpp_id > 0 ";
        }
      }

      if(substr($query, strlen($query)-3) == 'OR ') {
        $query = substr($query, 0, strlen($query)-3);
      }
      $query .= ')';
    }
    if(isset($_POST['action_id'])) {
      $query .= ' AND la_action_id IN (';
      foreach (@$_POST['action_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
//echo $query;
  }

  $closed = sizeof($_POST)>0?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-md-9">
        <div class="report-criteria <?= $closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/activity-reports/" method="POST">
        <div class="boxheader">Generate Activity Reports <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php
          $user = '';
          if($_SESSION['user']['user_ut_id']>1) {
            $user = " AND user_id = {$_SESSION['user']['user_id']}";
          }
          $q = "SELECT * FROM users WHERE user_deletedate IS NULL$user ORDER BY user_first, user_last";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Users</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POST['user_id']) && mysqli_num_rows($r) == sizeof(@$_POST['user_id'])) {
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


          echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
            echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_POST['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_POST['to'] . '" autocomplete="off">';
          echo '</div>';

          echo '<div class="rpt-options"><h4><u>Regarding</u></h4>';

          $types = array("customer"=>"Customers","lead"=>"Leads","project"=>"Projects");

          foreach ($types as $k => $v) {
            $checked = '';
            if(isset($_POST['regarding'])) {
              $checked = in_array($k, $_POST['regarding'])?'checked':'';
            }

            echo '<div class="checkbox"><label><input type="checkbox" ' . $checked . ' name="regarding[]" value="' . $k . '"> ' . $v . '</label></div>';
          }
          echo '</div>';


          $q = "SELECT * FROM wp_leads_action_types ORDER BY action_sort,action_title";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Activity Types</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POST['action_id']) && mysqli_num_rows($r) == sizeof(@$_POST['action_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['action_id'])) {
                $checked = in_array($row['action_id'], $_POST['action_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="action_id[]" value="' . $row['action_id'] . '"> ' . $row['action_title'] . '</label></div>';
            }
          }
          echo '</div>';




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
              <div class="boxheader">Results ' . $name . '<a href="' . $GLOBALS['base_url'] . 'reports/activity-reports/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr><th>Regarding</th><th>Type</th><th>Activity Type</th><th>Action Date</th><th>Complete Date</th><th>Assigned By</th></tr>';
            echo '<table class="table table-condensed table-striped sort-table"><thead>'.$head.'</thead><tbody>';
            $q = "SELECT wp_leads_actions.*,leads_id,leads_title,client_customername, wpq_name, action_title, u1.user_first, u1.user_last
              FROM wp_leads_actions
              LEFT OUTER JOIN wp_leads_action_types ON action_id = la_action_id
              LEFT OUTER JOIN users u1 ON u1.user_id = la_updatedby
              LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
              LEFT OUTER JOIN clients ON client_id = la_client_id
              LEFT OUTER JOIN wp_projects ON wpp_id = la_wpp_id
              LEFT OUTER JOIN wp_quotes ON wpq_id = wpp_wpq_id
              WHERE la_deletedate IS NULL 
              $query";
            $r = mysqli_query($conn,$q);
//echo $q;

            if(mysqli_num_rows($r)>0) {

              $ary = array();
              while($row = mysqli_fetch_assoc($r)) {
                $ary[] = $row;
                $regarding='';
                if($row['la_leads_id']>0) {
                  $regarding = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $row['leads_id'] . '" target="_blank">' . $row['leads_title'] . '</a>';
                  $type = 'Leads';
                } elseif($row['la_client_id']>0) {
                  $regarding = '<a href="' . $GLOBALS['base_url'] . 'customers/view/' . $row['la_client_id'] . '" target="_blank">' . $row['client_customername'] . '</a>';
                  $type = 'Customer';
                } elseif($row['la_wpp_id']>0) {
                  $regarding = '<a href="' . $GLOBALS['base_url'] . 'wallprotex/projects/view/' . $row['la_wpp_id'] . '" target="_blank">' . $row['wpq_name'] . '</a>';
                  $type = 'Project';
                }
                $overdue = '';
                if(nullDate($row['la_completedate'],'n/j/Y')=='' && strtotime($row['la_actiondate']) < strtotime(date('n/j/y',time()))) {
                  $overdue = 'overdue';
                }
                echo '<tr class="' . @$overdue . '"><td>' . $regarding . '</td><td>' . @$type . '</td><td>' . $row['action_title'] . '</td><td>' . nullDate($row['la_actiondate'],'n/j/Y') . '</td><td>' . nullDate($row['la_completedate'],'n/j/Y',"Incomplete") . '</td><td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td></tr>';
              }
              echo '</tbody><tbody><tr><td colspan=8 align="right" class="btnsrow">
                <form action="../../../includes/export.php" method="POST">
                  <input type="hidden" name="results" value=\'' . json_encode($ary) . '\'>
                  <input type="hidden" name="header" value="' . $head . '">
                  <input type="hidden" name="rpttype" value="activity">
                  <input type="hidden" name="filename" value="Activity Report'.$filename.' ' . date('Y-m-d') . '">
                  <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="CSV">
                </form> 
                <input type="button" class="btn btn-primary btn-sm rep-genpdf" value="PDF"> <input data-target="#savereport"   data-toggle="modal" type="button" class="btn btn-primary btn-sm rep-save" value="Save Report"> <input type="button" class="btn btn-primary btn-sm rep-viewmap" href="' . $GLOBALS['base_url'] . 'includes/maps.php" data-locations=\'' . json_encode($ary) . 
                '\' value="View Map">';
            } else {
              echo '<tr><td colspan=8 align="center">No results found</td></tr>';
            }
            echo '</tbody></table>
              </div>';

            echo '<div id="savereport" class="modal" role="dialog">
              <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Save Report</h4>
                  </div>
                  <form method="POST" action="">
                    <input type="hidden" name="rep_criteria" value=\'' . json_encode($_POST) . '\'>
                    <div class="modal-body">
                    <table class="table tableborder table-condensed">
                      <tr><td>Report Title:</td><td><input type="text" class="form-control input-sm" value="" name="rep_title" placeholder="Report Title"></td></tr>
                      <tr><td>Description:</td><td><textarea class="form-control" value="" name="rep_description" placeholder="Description" style="width:100%;"></textarea></td></tr>
                      <tr><td>Public Report?:</td><td><input type="checkbox" class="" value="" name="rep_public"></td></tr>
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
//echo json_encode($ary);
        ?>
      </div>

      <div class="col-md-3">
        <div class="boxheader">Saved Reports</div>
        <table class="table table-condensed table-striped">
        <tr><th>Title</th><th>Created By</th><th>Created</th></tr>
        <?php
          $q = "SELECT * FROM saved_reports LEFT OUTER JOIN users ON user_id = rep_user_id WHERE (rep_user_id = {$_SESSION['user']['user_id']} OR rep_public = 1) AND rep_type = 'activity reports' ORDER BY rep_public, rep_createdate DESC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr data-toggle="tooltip" title="' . $row['rep_description'] . '"><td><a href="' . $GLOBALS['base_url'] . 'reports/activity-reports/view/' . $row['rep_id'] . '">' . $row['rep_title'] . '</a></td>
                <td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . date('n/j/Y',strtotime($row['rep_createdate'])) . '</td></tr>';
            }
          } else {
            echo '<tr><td colspan=3>No saved reports</td></tr>';
          }
        ?>
        </table>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
