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

  if(@$_GET['delete']) {
    $q = "DELETE FROM saved_reports WHERE rep_id = {$_GET['delete']}";
    $r = mysqli_query($conn, $q);
  }

  if(isset($_POST['rep_criteria'])) {
    $public = 0;
//echo $_POST['rep_public'];
    if(@$_POST['rep_public']!='') {
      $public = 1;
    }
    $q = "INSERT INTO saved_reports (rep_type,rep_title,rep_description,rep_criteria,rep_public,rep_user_id,rep_createdate)
      SELECT 'leads reports','" . mysqli_escape_string($conn,$_POST['rep_title']) . "','" . mysqli_escape_string($conn,$_POST['rep_description']) . "','{$_POST['rep_criteria']}', $public, {$_SESSION['user']['user_id']},NOW()";
    $r = mysqli_query($conn,$q);
    $iid = mysqli_insert_id($conn);
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}reports/leads-reports/view/".$iid."/';</script>";
    }
  }

  if(isset($_POST) && sizeof($_POST)>0) {
    $query = '';
    if(isset($_POST['user_id'])) {
      $query .= ' AND leads_user_id IN (';
      foreach (@$_POST['user_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['cd-from']) || isset($_POST['cd-to'])) {
      $query .= ' AND IFNULL(leads_closedate, "2000-01-01") BETWEEN ';
      if(isset($_POST['cd-from']) && $_POST['cd-from']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['cd-from'])) . "' AND ";
      } else {
        $query .= "'0000-00-00' AND ";
      }

      if(isset($_POST['cd-to']) && $_POST['cd-to']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['cd-to'])) . "'";
      } else {
        $query .= "'2040-01-01'";
      }
    }

    if(isset($_POST['bd-from']) || isset($_POST['bd-to'])) {
      $query .= ' AND IFNULL(leads_biddate, "2000-01-01") BETWEEN ';
      if(isset($_POST['bd-from']) && $_POST['bd-from']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['bd-from'])) . "' AND ";
      } else {
        $query .= "'0000-00-00' AND ";
      }

      if(isset($_POST['bd-to']) && $_POST['bd-to']!='') {
        $query .= "'" . date("Y-m-d",strtotime($_POST['bd-to'])) . "'";
      } else {
        $query .= "'2040-01-01'";
      }
    }

    if(isset($_POST['stage_id'])) {
      $query .= ' AND leads_stage_id IN (';
      foreach (@$_POST['stage_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }

    if(isset($_POST['projecttype_id'])) {
      $query .= ' AND leads_projecttype_id IN (';
      foreach (@$_POST['projecttype_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }

    if(isset($_POST['specdproject_id'])) {
      $query .= ' AND leads_specdproject_id IN (';
      foreach (@$_POST['specdproject_id'] as $k => $v) {
        $query .= $v . ',';
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }
    if(isset($_POST['leads_state'])) {
      $query .= " AND leads_state IN ( ";
      foreach (@$_POST['leads_state'] as $k => $v) {
        $query .= "'" . $v . "',";
      }
      $query = substr($query, 0, strlen($query)-1).')';
    }

    if(isset($_POST['leads_confidence-low'])) {
      $query .= " AND IFNULL(leads_confidence,0) >= {$_POST['leads_confidence-low']} ";
    }
    if(isset($_POST['leads_confidence-high'])) {
      if($_POST['leads_confidence-high']==0) {
        $_POST['leads_confidence-high'] = 100;
      }
      $query .= " AND IFNULL(leads_confidence,0) <= {$_POST['leads_confidence-high']} ";
    }


//echo $query;
  }

  $closed = sizeof($_POST)>0?'report-criteria-closed':'';
?>

    <div class="row">
      <div class="col-md-10">
        <div class="report-criteria <?= $closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/leads-reports/" method="POST">
        <div class="boxheader">Leads Reports <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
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
            echo 'Close <input type="text" class="form-control input-sm datepicker" name="cd-from" placeholder="From" size=12 value="' . @$_POST['cd-from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="cd-to" placeholder="To" size=12 value="' . @$_POST['cd-to'] . '" autocomplete="off">';
            echo '<br><br>Bid <input type="text" class="form-control input-sm datepicker" name="bd-from" placeholder="From" size=12 value="' . @$_POST['bd-from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="bd-to" placeholder="To" size=12 value="' . @$_POST['bd-to'] . '" autocomplete="off">';
          echo '</div>';


          $q = "SELECT * FROM wp_leads_stages ORDER BY stage_sort,stage_title";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Activity Types</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POST['stage_id']) && mysqli_num_rows($r) == sizeof(@$_POST['stage_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['stage_id'])) {
                $checked = in_array($row['stage_id'], $_POST['stage_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="stage_id[]" value="' . $row['stage_id'] . '"> ' . $row['stage_title'] . '</label></div>';
            }
          }
          echo '</div>';


          $q = "SELECT * FROM wp_projecttypes ORDER BY projecttype_name";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Project Types</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POST['projecttype_id']) && mysqli_num_rows($r) == sizeof(@$_POST['projecttype_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['projecttype_id'])) {
                $checked = in_array($row['projecttype_id'], $_POST['projecttype_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="projecttype_id[]" value="' . $row['projecttype_id'] . '"> ' . $row['projecttype_name'] . '</label></div>';
            }
          }
          echo '</div>';


          $q = "SELECT * FROM wp_leads_specdprojects ORDER BY specdproject_name";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Spec\'d Project</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';
              if(is_array(@$_POST['specdproject_id']) && mysqli_num_rows($r) == sizeof(@$_POST['specdproject_id'])) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_POST['specdproject_id'])) {
                $checked = in_array($row['specdproject_id'], $_POST['specdproject_id'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="specdproject_id[]" value="' . $row['specdproject_id'] . '"> ' . $row['specdproject_name'] . '</label></div>';
            }
          }
          echo '</div>';

          echo '<div class="rpt-options"><h4><u>States</u></h4>';
          $westcheck=$midwestcheck=$southeastcheck=$northeastcheck=$southwestcheck=$mncheck=$macheck=$wicheck='';
          if(@$_POST['region_west']!='') {
            $westcheck = 'checked';
          }
          if(@$_POST['region_west']!='') {
            $midwestcheck = 'region_midwest';
          }
          if(@$_POST['region_southeast']!='') {
            $southeastcheck = 'checked';
          }
          if(@$_POST['region_southwest']!='') {
            $southwestcheck = 'checked';
          }
          if(@$_POST['region_northeast']!='') {
            $northeastcheck = 'checked';
          }
          if(@$_POST['region_mn']!='') {
            $mncheck = 'checked';
          }
          if(@$_POST['region_ma']!='') {
            $macheck = 'checked';
          }
          if(@$_POST['region_wi']!='') {
            $wicheck = 'checked';
          }
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $westcheck . ' name="region_west" value="WA,OR,NV,ID,WY,MT,ND,SD,NE,KS">West</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $midwestcheck . ' name="region_midwest" value="OH,MI,IL,MO,IA,IN,KY">Midwest</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $southwestcheck . ' name="region_southwest" value="CA,TX,AZ,NM,OK,UT,CO">Southwest</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $southeastcheck . ' name="region_southeast" value="FL,LA,GA,NC,SC,AL,TN,MS,AR">Southeast</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $northeastcheck . ' name="region_northeast" value="NY,NJ,VA,MD,PA,WV,CT,DE,ME,VT,NH,RI">Northeast</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $mncheck . ' name="region_mn" value="MN">Minnesota</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $macheck . ' name="region_ma" value="MA">Massachussetts</label></div>';
          echo '<div class="checkbox regionwrapper"><label><input type="checkbox" class="regionbox" ' . $wicheck . ' name="region_wi" value="WI">Wisconsin</label></div>';

          foreach ($state_list as $k => $v) {
            if($v!='') {
              $checked = '';
              if(isset($_POST['leads_state'])) {
                $checked = in_array($k, $_POST['leads_state'])?'checked':'';
              }
              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="leads_state[]" value="' . $k . '"> ' . $v . '</label></div>';
            }
          }
          echo '</div>';

          $conf = array(0=>"0%",10=>"10%",20=>"20%",30=>"30%",40=>"40%",50=>"50%",60=>"60%",70=>"70%",80=>"80%",90=>"90%",100=>"100%");

          echo '<div class="rpt-options"><h4><u>Confidence</u></h4>';
            echo 'From <select class="form-control" name="leads_confidence-low">';
              foreach ($conf as $k => $v) {
                $sel = '';
                if($k == @$_POST['leads_confidence-low']) {
                  $sel = 'selected';
                }
                echo '<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
              }
            echo '</select>
              To <select class="form-control" name="leads_confidence-high">';
              foreach ($conf as $k => $v) {
                $sel = '';
                if($k == @$_POST['leads_confidence-high']) {
                  $sel = 'selected';
                }
                echo '<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
              }
            echo '</select>';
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
              <div class="boxheader">Results ' . $name . '<a href="' . $GLOBALS['base_url'] . 'reports/leads-reports/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr><th>Leads</th><th>Stage</th><th>Sales Agent</th><th>Architect</th><th>GC</th><th>Proj Type</th><th>Spec\'d Proj</th><th>Source</th><th>Close Date</th><th>Bid Date</th><th>Quote Date</th><th>Value</th><th>Conf</th><th>Last Activity</th></tr>';
            echo '<table class="table table-condensed table-striped sort-table"><thead>'.$head.'</thead><tbody>';
            $q = "SELECT DISTINCT wp_leads.*,user_first, user_last, stage_title, projecttype_name, specdproject_name, arch.client_customername AS arch, gc.client_customername AS gc, wpq_value, 
                (SELECT ln_notedate 
                  FROM wp_leads_contractors
                  LEFT OUTER JOIN wp_leads_notes ON ln_lc_id = lc_id AND ln_lnt_id = 5
                  WHERE lc_leads_id = leads_id
                  ORDER BY ln_notedate DESC
                  LIMIT 1) AS quote_date
              FROM wp_leads
              JOIN wp_leads_stages ON stage_id = leads_stage_id
              LEFT OUTER JOIN users u1 ON u1.user_id = leads_user_id
              LEFT OUTER JOIN wp_projecttypes ON projecttype_id = leads_projecttype_id
              LEFT OUTER JOIN wp_leads_specdprojects ON specdproject_id = leads_specdproject_id
              LEFT OUTER JOIN clients arch ON arch.client_id = leads_arch_id
              LEFT OUTER JOIN clients gc ON gc.client_id = leads_gc_id
              LEFT OUTER JOIN wp_quotes ON wpq_id = leads_wpq_id
              WHERE leads_deletedate IS NULL 
              $query
              ORDER BY leads_stage_id, leads_closedate";
            $r = mysqli_query($conn,$q);
//echo $q;

            if(mysqli_num_rows($r)>0) {
              // if((isset($_POST['stage_id']) && is_array($_POST['stage_id']) && in_array(4, @$_POST['stage_id'])) || (isset($_POST['stage_id']) && empty($_POST['stage_id']))) {
              //   $followup = true;
              // }
              $ary = array();
              while($row = mysqli_fetch_assoc($r)) {
               // if(isset($followup) && $row['leads_stage_id']==4) {

               // } else {
                  $ary[] = $row;
                  $regarding='';
                  //$v = number_format(getQuoteTotals($row['leads_wpq_id'],$conn)['grandtotal'],2);
                  $v = number_format($row['wpq_value'],2);

                  echo '<tr><td><a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $row['leads_id'] . '" target="_blank">' . $row['leads_title'] . '</a></td>
                    <td style="white-space:nowrap;">' . $row['stage_title'] . '</td>
                    <td style="white-space:nowrap;">' . ucfirst(substr($row['user_first'],0,1)) . '' . ucfirst(substr($row['user_last'],0,1)) . '</td>
                    <td>' . $row['arch'] . '</td>
                    <td>' . $row['gc'] . '</td>
                    <td>' . $row['projecttype_name'] . '</td>
                    <td>' . $row['specdproject_name'] . '</td>
                    <td>' . $row['leads_source'] . '</td>
                    <td>' . nullDate($row['leads_closedate'],'n/j/Y') . '</td>
                    <td>' . nullDate($row['leads_biddate'],'n/j/Y') . '</td>
                    <td>' . nullDate($row['quote_date'],'n/j/Y') . '</td>
                    <td>$' . $v . '</td>
                    <td>' . $row['leads_confidence'] . '%</td>
                    <td>' . getLastActivity($row['leads_id'],'leads',$conn) . '</td></tr>';
               // }
              }
/*              
              if(isset($followup)) {
                mysqli_data_seek( $r, 0 );
                echo '</table>';
                echo '<table class="table table-condensed table-striped">'.$head;
//                echo '<tr><td colspan="6"><strong>Follow Ups:</strong></td></tr>';
                $month=$total=0;
                $monthname='';
                while($row = mysqli_fetch_assoc($r)) {
                  if($row['leads_stage_id']==4) {
                    $ary[] = $row;
                    //$v = number_format(getQuoteTotals($row['leads_wpq_id'],$conn)['grandtotal'],2);
                    $v = number_format($row['wpq_value'],2);
                    if($month==0 || $month != date("m",strtotime($row['leads_closedate']))) {
                      if($month>0) {
                        echo '<tr class="totalsrow"><td colspan=9>' . $monthname . ' Total</td><td>$'.number_format($total,2).'</td><td></td></tr>';
                      }
                      $total = 0;
                      $month = date("m",strtotime($row['leads_closedate']));
                      $monthname = date("F",strtotime($row['leads_closedate']));
                    }
                    $total = $total + (float)str_replace(',','',$v);

                    echo '<tr><td><a href="' . $GLOBALS['base_url'] . 'wallprotex/leads/view/' . $row['leads_id'] . '" target="_blank">' . $row['leads_title'] . '</a></td><td>' . $row['stage_title'] . '</td><td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td>
                    <td>' . $row['arch'] . '</td><td>' . $row['gc'] . '</td>
                    <td>' . $row['projecttype_name'] . '</td><td>' . $row['specdproject_name'] . '</td>
                    <td>' . nullDate($row['leads_closedate'],'n/j/Y') . '</td>
                    <td>' . nullDate($row['leads_biddate'],'n/j/Y') . '</td>
                      <td>$' . $v . '</td><td>' . getLastActivity($row['leads_id'],'leads',$conn) . '</td></tr>';

                  }
                }
                echo '</tbody><tr class="totalsrow"><td colspan=9>' . $monthname . ' Total</td><td>$'.number_format($total,2).'</td><td></td></tr>';
              }
    echo '<pre>';
    print_r($ary);
    echo '</pre>';
*/
    
              echo '</tbody><tbody class="avoid-sort"><tr><td colspan=14 align="right" class="btnsrow">
                <form action="'.$GLOBALS['base_url'].'includes/export.php" method="POST">
                  <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_APOS) . '\'>
                  <input type="hidden" name="header" value="' . $head . '">
                  <input type="hidden" name="rpttype" value="leads">
                  <input type="hidden" name="filename" value="Leads Report'.$filename.' ' . date('Y-m-d') . '">
                  <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="CSV">
                </form> 
                <!--<input type="button" class="btn btn-primary btn-sm rep-genpdf" value="PDF">--> <input data-target="#savereport"   data-toggle="modal" type="button" class="btn btn-primary btn-sm rep-save" value="Save Report"> <input type="button" class="btn btn-primary btn-sm rep-viewmap" href="' . $GLOBALS['base_url'] . 'includes/maps.php" data-locations=\'' . json_encode($ary) . '\' value="View Map">';
            } else {
              echo '<tr><td colspan=12 align="center">No results found</td></tr>';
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
          $q = "SELECT * FROM saved_reports LEFT OUTER JOIN users ON user_id = rep_user_id WHERE (rep_user_id = {$_SESSION['user']['user_id']} OR rep_public = 1) AND rep_type = 'leads reports' ORDER BY rep_public, rep_createdate DESC";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $remove = '';
              if($_SESSION['user']['user_ut_id'] == 1) {
                $remove = '<a href="?delete='.$row['rep_id'].'"><h4>&times</h4></a>';
              }
              echo '<tr data-toggle="tooltip" title="' . $row['rep_description'] . '"><td><a href="' . $GLOBALS['base_url'] . 'reports/leads-reports/view/' . $row['rep_id'] . '">' . $row['rep_title'] . '</a></td>
                <td>' . $row['user_first'] . ' ' . $row['user_last'] . '</td><td>' . date('n/j/Y',strtotime($row['rep_createdate'])) . '</td><td>'.$remove.'</td></tr>';
            }
          } else {
            echo '<tr><td colspan=4>No saved reports</td></tr>';
          }
        ?>
        </table>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
