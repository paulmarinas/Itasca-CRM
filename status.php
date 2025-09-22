<?php
  $page='status';
  include_once('./includes/header.php');
  date_default_timezone_set('America/Chicago');

  //if((!isset($_SESSION['user']) && $_SERVER['REMOTE_ADDR'] != '12.28.35.42' && $_SERVER['REMOTE_ADDR'] != '173.19.64.133') && !strstr($_SERVER['SERVER_NAME'], 'localhost')) { 
    //echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}login/?mssg=This+page+is+restricted+to+an+IP+range.+Please+log+in+to+continue.+If+you+believe+this+message+was+received+in+error,+please+contact+your+supervisor.';</script>";
    //exit;
  //}

  if(isset($_GET['type']) && $_GET['type']=='checkin') {
    // check in worker
    $q = "UPDATE lineschedule SET lsched_checkin = NOW() WHERE lsched_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);

    /*
    // get new worker info
    $q = "SELECT * FROM lineschedule WHERE lsched_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);

    $worker = array();
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $worker[] = $row;
      }
    }
//print_r($worker);
    // check out previous workers
    $q = "UPDATE lineschedule SET lsched_checkout = NOW() WHERE lsched_id != {$_GET['id']} AND lsched_type_id = {$worker[0]['lsched_type_id']} AND lsched_line_id = {$worker[0]['lsched_line_id']} AND lsched_timein < '{$worker[0]['lsched_timein']}' AND lsched_checkout IS NULL";
    $r = mysqli_query($conn,$q);
    */
    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/';</script>";
    }
  }

  if(isset($_GET['type']) && $_GET['type']=='checkout') {
    // check in worker
    $q = "UPDATE lineschedule SET lsched_checkout = NOW() WHERE lsched_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);

    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/';</script>";
    }
  }

  if(isset($_POST['operator'])) {
    foreach ($_POST['colors'] as $k => $v) {
      $q = "INSERT INTO operator_notify (opn_op_id, opn_line_id, opn_status) 
        SELECT {$_POST['operator']}, {$_GET['line']}, '$v'";
      $r = mysqli_query($conn,$q);
    }
    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/?line={$_GET['line']}';</script>";
    }
  }
  if(isset($_GET['action']) && $_GET['action']=='delete') {
    $q = "DELETE FROM operator_notify WHERE opn_op_id = {$_GET['op_id']} AND opn_line_id = {$_GET['line']}";
    $r = mysqli_query($conn,$q);

    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/?line={$_GET['line']}';</script>";
    }
  }

  if(@$_POST['sched_id'] && !isset($_POST['percent'])) {
    $q = "INSERT INTO linelog (ll_sched_id, ll_type, ll_description, ll_stampdate)
      SELECT {$_POST['sched_id']}, '{$_POST['type']}', '{$_POST['notes']}', NOW()";
    $r = mysqli_query($conn,$q);
    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/?line={$_GET['line']}&job={$_GET['job']}';</script>";
    }
  }

  if(isset($_POST['qc_dim'])) {
//print_r($_POST);
    $i = 0;
    while($i < sizeof($_POST['qc_dim_id'])) {
      if($_POST['qc_dim_nom'][$i]!='' || $_POST['qc_dim_tol'][$i]!='') {
        $end = date('Y-m-d',strtotime($_POST['date'])).' '.$_POST['time'];
        $nom = $_POST['qc_dim_nom'][$i]==''?'NULL':$_POST['qc_dim_nom'][$i];
        $tol = $_POST['qc_dim_tol'][$i]==''?'NULL':$_POST['qc_dim_tol'][$i];

        $q = "SELECT * FROM qc_dimensions WHERE qc_dim_id = {$_POST['qc_dim_id'][$i]}";
        $r = mysqli_query($conn,$q);
        $desc = '';
        if(mysqli_num_rows($r)>0) {
          while($dim = mysqli_fetch_assoc($r)) {
            if($dim['qc_dim_tab']!='') {
              $desc .= 'Tab '.$dim['qc_dim_tab'];
            }
            $desc .= ' | Char '.$dim['qc_dim_characteristic'].':';
            if($dim['qc_dim_nom']!=$_POST['qc_dim_nom'][$i]) {
              $desc .= ' Nom from '.$dim['qc_dim_nom'].' to '.$_POST['qc_dim_nom'][$i].';';
            }
            if($dim['qc_dim_tol']!=$_POST['qc_dim_tol'][$i]) {
              $desc .= ' Tol from '.$dim['qc_dim_tol'].' to '.$_POST['qc_dim_tol'][$i].';';
            }
          }
        }
        $desc .= ' until '.date('n/j/y g:ia',strtotime($end)).' by '.$_POST['initials'];

        $q = "INSERT INTO qc_waiver (qc_waiver_qc_dim_id, qc_waiver_die_id, qc_waiver_nom, qc_waiver_tol, qc_waiver_notes, qc_waiver_enddate, qc_waiver_stampby, qc_waiver_createdate) 
          SELECT '{$_POST['qc_dim_id'][$i]}', '{$_POST['die_id']}', $nom, $tol, '".mysqli_escape_string($conn,$_POST['notes'][$i])."', '$end', '{$_POST['initials']}', NOW()";
        $r = mysqli_query($conn,$q);
//echo $q;

        $q = "INSERT INTO linelog (ll_sched_id, ll_type, ll_description, ll_stampdate)
          SELECT {$_GET['job']}, 'waiver', '$desc', NOW()";
        $r = mysqli_query($conn,$q);
      }
      $i++;
    }

    if($r === true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/?line={$_GET['line']}&job={$_GET['job']}';</script>";
    }
  }


  if(isset($_POST['percent'])) {
    $comp = updateOrderCompletion($_POST['percent'],$_POST['totalboxes'],$conn,$_POST['sched_id'],$_POST['notes']);
    if($comp=='') {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}status/?line={$_GET['line']}&job={$_GET['job']}';</script>";
    } else {
      echo $comp;
    }    
  }

?>



<?php


  if(@$_GET['line']=='') {
    $lights = getLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B', $conn);
    $q = <<<EOS
SELECT *
FROM extrusionlines
ORDER BY
  CASE
    WHEN line_id = 1 THEN 1
    WHEN line_id = 2 THEN 2 
    WHEN line_id = 3 THEN 3
    WHEN line_id = 4 THEN 4 
    WHEN line_id = 5 THEN 5  
    WHEN line_id = 6 THEN 6
    WHEN line_id = 7 THEN 7
    WHEN line_id = 8 THEN 8
    WHEN line_id = 9 THEN 9
    WHEN line_id = 11 THEN 10
    WHEN line_id = 10 THEN 11
    WHEN line_id = 14 THEN 12
    WHEN line_id = 12 THEN 13
    WHEN line_id = 13 THEN 14
  END ASC
EOS;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      echo '<div class="row">
        <div class="col-12 mt-5 text-center"><h2>Select a Line</h2></div>';
      while($lines = mysqli_fetch_assoc($r)) {
        $q = "SELECT *, (SELECT qc_waiver_enddate FROM qc_waiver WHERE qc_waiver_die_id = die_id AND qc_waiver_enddate > NOW() LIMIT 1) AS waiver
          FROM schedule 
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          JOIN clients ON client_id = quote_client_id
          JOIN extrusionlines ON line_id = sched_line_id
          LEFT OUTER JOIN operators ON op_id = line_op_id
          WHERE sched_line_id = {$lines['line_id']} 
          AND sched_status = '1'
          -- AND sched_starttime < NOW()
          -- AND sched_endtime > NOW()
          -- ORDER BY sched_starttime
          LIMIT 1";
//echo $q;
        $rr = mysqli_query($conn,$q);
        $current_ary = array();
        $current = '';
        if(mysqli_num_rows($rr)>0) {
          while($row = mysqli_fetch_assoc($rr)) {

            $current_ary[] = $row;
            $current .= 'Part '.$row['part_number'].' | '.$row['client_customername'].'<br>';
          }
        }

        $time = 0;
        $efficiency = 0;
        $job_status = array();
        $idle_total = 0;
        $saving_total = 0;

        if(sizeof($current_ary) > 0) {

          $q = "SELECT * 
            FROM linestatus 
            JOIN schedule ON sched_id = ls_sched_id
            WHERE ls_line_id = {$lines['line_id']} 
            -- AND ls_stampdate BETWEEN '{$current_ary[0]['sched_starttime']}' AND '{$current_ary[0]['sched_endtime']}' 
            AND sched_status = '1'
            ORDER BY ls_id";
          $rrr = mysqli_query($conn,$q);
          if(mysqli_num_rows($rrr)>0) {
            $idle = false;
            $saving = false;
            while($ls = mysqli_fetch_assoc($rrr)) {
              $job_status[] = $ls;
              // idle calcs
              if($idle && $ls['ls_status'] != 'Idle') {
                $idle_total = $idle_total + strtotime($ls['ls_stampdate']) - strtotime($idle_start);
                $idle = false;
              }
              if($ls['ls_status'] == 'Idle') {
                $idle = true;
                $idle_start = $ls['ls_stampdate'];
              }

              // saving calcs
              if($saving && $ls['ls_status'] != 'Saving-Yellow' && $ls['ls_status'] != 'Saving' && $ls['ls_status'] != 'QC Needed') {
                $saving_total = $saving_total + strtotime($ls['ls_stampdate']) - strtotime($saving_start);
                $saving = false;
              }
              if(!$saving && ($ls['ls_status'] == 'Saving' || $ls['ls_status'] == 'Saving-Yellow')) {
                $saving = true;
                $saving_start = $ls['ls_stampdate'];
              }
            }
            if($saving) {
              $saving_total = $saving_total + time() - strtotime($saving_start);
            }
          }
          if(sizeof($job_status) > 0) {
            $time = time() - strtotime($job_status[0]['ls_stampdate']);
          }
        }
/*
    echo '<pre>';
    print_r($job_status);
    echo '</pre>';
*/
  
        $cur_line_id = $lines['line_id'];

         if ($cur_line_id == 14) {
           $cur_line_id = 11;
         }
        // } else if ($cur_line_id == 14) {
        //   $cur_line_id = 11;
        // }

        $q = "SELECT * FROM linestatus WHERE ls_line_id = $cur_line_id ORDER BY ls_id DESC LIMIT 1";
        $rrr = mysqli_query($conn,$q);
        $status = array();
        if(mysqli_num_rows($rrr)>0) {
          while($ls = mysqli_fetch_assoc($rrr)) {
            $status = $ls;
          }
        }
        $bg_top = '#ddd';
        $bg_mid = '#ddd';
        $bg_bottom = '#ddd';
        if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Not Saving' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Shutdown') {
          $bg_top = 'red';
        }
        if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Shutdown') {
          $bg_mid = 'yellow';
        }
        if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Saving' || @$status['ls_status']=='Shutdown') {
          $bg_bottom = 'green';
        }

        echo '<div href="?line='.$lines['line_id'].'" class="col-6 col-md-4 py-4 text-center b-light p-relative">';

        if ($lines['line_id'] != 11) {
        echo '
          <div class="a-line-status">
            <div class="status-part status-top" style="background:'.$bg_top.'"></div>
            <div class="status-part status-mid" style="background:'.$bg_mid.'"></div>
            <div class="status-part status-bottom" style="background:'.$bg_bottom.'"></div>
          </div>';
        }

        if($time > 0) {
//echo ($saving_total / 60 / 60).'<br>';
//echo $time / 60 / 60;
          echo '<div class="my-3 text-center">
            <div class="d-inline-block px-2 py-1 border bg-light shadow">
              Efficiency: <span class="font-weight-bold">'.number_format($saving_total / $time * 100, 0).'%</span>
            </div>
          </div>';
        }

                    
        echo '<a href="?line='.$lines['line_id'].'"><h1>'.$lines['line_name'].'</h1>'.$current.'Status: '.@$status['ls_status'].'</a>'; 


        if(@$current_ary[0]['sched_id']!='') {
          if ($cur_line_id != 14) {
          $checked = $current_ary[0]['sched_material']>0?'checked':'';
          echo '<div class="d-block mt-4"><div class="custom-control custom-checkbox d-inline-block">
              <input type="checkbox" class="custom-control-input needBoxes" data-id="'.$current_ary[0]['sched_id'].'" '.$checked.' name="needboxes_'.$current_ary[0]['sched_id'].'" value="" id="needboxes_'.$current_ary[0]['sched_id'].'">
              <label class="custom-control-label" for="needboxes_'.$current_ary[0]['sched_id'].'">Need boxes</label> <span class="small ml-2 cancelBoxes btn-link pointer" data-id="'.$current_ary[0]['sched_id'].'">(Cancel)</span>
            </div></div>';
          }
        }

        
        if($time > 0) {
          echo '<div class="text-right small mt-3">
            Utilization: <span class="font-weight-bold">'.number_format(($time - $idle_total) / $time * 100, 0).'%</span>
          </div>';
        }

      $q = "SELECT * 
        FROM lineschedule
        LEFT OUTER JOIN linescheduletypes ON type_id = lsched_type_id
        JOIN operators ON op_id = lsched_op_id
        WHERE lsched_line_id = {$lines['line_id']}
        AND (lsched_timein >= '".date("Y-m-d", time())."'
        OR lsched_timeout >= '".date("Y-m-d", time())."')
        AND lsched_checkout IS NULL
        ORDER BY type_name, lsched_timein";
//echo $q;
      $rsched = mysqli_query($conn,$q);
      if(mysqli_num_rows($rsched)>0) {
    ?>
      <div class="col-11 mx-auto mt-2"><table class="table table-striped table-bordered table-condensed">
        <tr><th>Type</th><th>Name</th><th>Sched In</th><th>Sched Out</th><th>Notes</th><th></th></tr>
      <?php
        $i = 0;
        while($sched = mysqli_fetch_assoc($rsched)) {

          if($sched['lsched_checkin']=='') {
            $checkin = '<a href="?type=checkin&id='.$sched['lsched_id'].'" class="btn btn-sm small">Check In</a>';
          } else {
            $checkin = '<a href="?type=checkout&id='.$sched['lsched_id'].'" class="btn btn-sm small">Check Out</a>';
          }
          echo '<tr><td>'.$sched['type_name'].'</td><td>'.$sched['op_first'].' '.$sched['op_last'].'</td><td>'.date('n/j/y g:ia',strtotime($sched['lsched_timein'])).'</td><td>'.date('n/j/y g:ia',strtotime($sched['lsched_timeout'])).'</td><td>'.$sched['lsched_description'].'</td><td>'.$checkin.'</td></tr>';
          $i++;
        }
      ?>
        </table></div>
      <?php
      }

        if($lines['line_hue']!='') {
          $n = $lines['line_hue'];


/*
if($_SESSION['user']['user_id'] == 1) {
      echo '<pre>';
      print_r($lights->$n);
      echo '</pre>';
      
}
*/

          echo '<style>#line_'.$lines['line_id'].':before {color:#000;} #line_'.$lines['line_id'].':after {-webkit-text-stroke: 1px #ddd;opacity:1;color:';

          foreach($lights->data as $light) {
            if ($light->id_v1 == '/lights/' . $n) {
              echo $light->on->on ? 
                  convertXYtoRGB($light->color->xy->x,$light->color->xy->y,$light->dimming->brightness/100*255):
                  '#333';

              break;
            }
          }

          echo ';}</style>';
          echo '<div class="line-status-right"><i class="fad fa-lightbulb fa-2x" id="line_'.$lines['line_id'].'"></i></div>';
        }
        echo '</div>';

      }
      echo '</div>';
    }
  } elseif(@$_GET['job']=='') {
    $q = "SELECT *, (SELECT qc_waiver_enddate FROM qc_waiver WHERE qc_waiver_die_id = die_id AND qc_waiver_enddate > NOW() LIMIT 1) AS waiver
      FROM schedule 
      JOIN orders ON order_id = sched_order_id
      JOIN parts ON part_id = order_part_id
      JOIN quotes ON quote_id = part_quote_id
      JOIN dies ON die_id = quote_die_id
      JOIN clients ON client_id = quote_client_id
      WHERE sched_line_id = {$_GET['line']} 
      -- AND sched_endtime > '".date("Y-m-d")."'
      AND IFNULL(sched_complete,0) < 1
      ORDER BY sched_starttime";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      echo '<div class="row">
        <div class="col-12 mt-5 text-center"><h2>Select a Job</h2></div>
        <table class="table table-striped table-bordered">
        <tr><th class="text-center">Active</th><th>Part / Customer</th><th>Scheduled Start</th><th>Die No</th><th>WO Number</th><th>Time</th><th>Waiver</th><th></th><th></th></tr>';
      $break = false;
      $die = 0;
      while($jobs = mysqli_fetch_assoc($r)) {
        $checked_active = (int)$jobs['sched_status']==1?'checked':'';
        $checked_boxes = $jobs['sched_material']>0?'checked':'';

        // see if this die is different from prev die
        if($jobs['die_id'] != $die && !$break && $die > 0) {
          echo '</table></div>';
          echo '<div class="row">
            <div class="col-12 text-right mb-3"><a data-toggle="collapse" href="#collapseOrders" role="button" aria-expanded="false" aria-controls="collapseOrders" class="btn btn-primary btn-sm">View Upcoming Orders</a></div>';
          echo '<div class="col-12 collapse" id="collapseOrders">
            <table class="table table-striped table-bordered">
              <tr><th>Active</th><th>Part / Customer</th><th>Scheduled Start</th><th>Die No</th><th>WO Number</th><th>Time</th><th>Waiver</th><th></th></tr>';
          $break = true;
        }

        echo '<tr>
          <td class="text-center">
            <div class="custom-control custom-radio d-inline-block">
              <input type="radio" class="custom-control-input activeJob" data-id="'.$jobs['sched_id'].'" data-line="'.$jobs['sched_line_id'].'" '.$checked_active.' name="activeJob_'.$jobs['sched_id'].'" value="" id="activeJob_'.$jobs['sched_id'].'">
              <label class="custom-control-label" for="activeJob_'.$jobs['sched_id'].'"></label>
            </div>          
          </td>
          <td><a href="?line='.$jobs['sched_line_id'].'&job='.$jobs['sched_id'].'" class="">Part '.$jobs['part_number'].' | '.$jobs['client_customername'].'</a></td>
          <td><a href="?line='.$jobs['sched_line_id'].'&job='.$jobs['sched_id'].'" class="">'.nullDate($jobs['sched_starttime'],'n/j/Y g:ia').'</a></td>';
        if(isset($_SESSION['user']['user_id'])) {
          echo '<td><a href="'.$GLOBALS['base_url'].'/dies/view/'.$jobs['die_id'].'" class="" target="_blank"> '.$jobs['die_number'].'</a></td>
            <td><a href="'.$GLOBALS['base_url'].'/orders/view/'.$jobs['order_id'].'" class="" target="_blank"> '.$jobs['order_wonumber'].'</a></td>';
        } else {
          echo '<td><a href="?line='.$jobs['sched_line_id'].'&job='.$jobs['sched_id'].'" class=""> '.$jobs['die_number'].'</a></td>
            <td><a href="?line='.$jobs['sched_line_id'].'&job='.$jobs['sched_id'].'" class=""> '.$jobs['order_wonumber'].'</a></td>';
        }
        echo '<td>'.ceil($jobs['order_hours']).' hours</td>';
        echo '<td>';
        if($jobs['waiver']!='') {
          echo '<span class="font-weight-bold text-danger">Active Waiver until '.date('n/j/Y g:ia', strtotime($jobs['waiver'])).'</span>';
        }
        echo '</td>
          <td><a href="?line='.$jobs['sched_line_id'].'&job='.$jobs['sched_id'].'&packers=true">Packers</a></td>
          <td>
            <div class="custom-control custom-checkbox d-inline-block">
              <input type="checkbox" class="custom-control-input needBoxes" data-id="'.$jobs['sched_id'].'" '.$checked_boxes.' name="needboxes_'.$jobs['sched_id'].'" value="" id="needboxes_'.$jobs['sched_id'].'">
              <label class="custom-control-label" for="needboxes_'.$jobs['sched_id'].'">Need boxes</label> <span class="small ml-2 cancelBoxes btn-link pointer" data-id="'.$jobs['sched_id'].'">(Cancel)</span>
            </div>
          </td>
        </tr>';

        $die = $jobs['die_id'];

      }
      if($break) {
        echo '</table></div></div>';
      } else {
        echo '</table></div>';
      }
    } else {
      // Material Station
      if($_GET['line']==11) {
        echo '<div class="row">
          <div class="col-12 mt-5 text-center"><h5>Boxes Needed</h5></div>';
        $q = "SELECT *, 
            (SELECT CONCAT(ItemCode,' - ', ItemCodeDesc) FROM partdetails JOIN materials ON material_id = pd_mat_id WHERE pd_part_id = part_id AND pd_type = 3 AND pd_box > 0) AS part_box
          FROM schedule 
          JOIN extrusionlines ON line_id = sched_line_id
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          WHERE sched_material > 0";
//echo $q;
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            echo '<div class="col-12 py-3 bb-light"><a href="">Line '.$row['line_name'].' | Part No: '.$row['part_box'].'</a>
            <div class="custom-control custom-checkbox d-inline-block ml-4">
            <input type="checkbox" class="custom-control-input clearBoxes" data-orderid="'.$row['sched_order_id'].'" data-id="'.$row['sched_id'].'"  name="needboxes_'.$row['sched_id'].'" value="" id="needboxes_'.$row['sched_id'].'">
            <label class="custom-control-label" for="needboxes_'.$row['sched_id'].'">Clear</label> <span class="small ml-2 cancelBoxes btn-link pointer" data-id="'.$row['sched_id'].'">(Cancel)</span>
          </div>
            </div>';
          }
        } else {
          echo '<div class="col-12">None requested</div>';
        }
        echo '</div>';

      } else {
        echo '<div class="row">
          <div class="col-12 mt-5 text-center"><h5>No jobs scheduled on this line</h5></div>
          </div>';
      }
    }

    echo '<div class="row"><div class="col-12 col-md-6 col-lg-4">';
    echo '<br><h5>Operator Notifications</h5>';

    $operators = [];
    $q = "SELECT * FROM operators WHERE op_deletedate IS NULL AND op_role <> 'Temp' AND op_first <> 'EMPTY' ORDER BY op_first";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $operators[] = $row;
      }
    }

    $q = "SELECT DISTINCT operators.*, GROUP_CONCAT(DISTINCT opn_status
        ORDER BY opn_status ASC
        SEPARATOR ', ') AS status
      FROM operator_notify 
      JOIN operators ON op_id = opn_op_id
      JOIN extrusionlines ON line_id = opn_line_id
      WHERE line_id = {$_GET['line']}
      GROUP by op_id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
    ?>
      <table class="table table-striped table-bordered">
        <tr><th>Operator</th><th>Status</th><th></th></tr>
    <?php
      while($row = mysqli_fetch_assoc($r)) {
        echo '<tr><td>'.$row['op_first'].' '.$row['op_last'].'</td><td>'.$row['status'].'</td><td><a href="'.$GLOBALS['base_url'].'/status/?line='.$_GET['line'].'&action=delete&op_id='.$row['op_id'].'">Delete</a></td></tr>';
      }
    ?>
      </table>
    <?php
    }
    ?>
    <form method="post" action="">
      <div>
        <select class="form-control" name="operator">
          <option value="">Select Operator</option>
          <?php
            foreach ($operators as $k => $v) {
              echo '<option value="'.$v['op_id'].'">'.$v['op_first'].' '.$v['op_last'].'</option>';
            }
          ?>
        </select>
      </div>
      <div class="my-3">
        <strong>Bulb Status:</strong>
        <?php
          if($_GET['line']==11){
            echo '<label class="d-block"><input type="checkbox" value="Red" name="colors[]" class="form-control"> Red (Need Materials)</label>';
          } else {
        ?>
        <label class="d-block"><input type="checkbox" value="Blue" name="colors[]" class="form-control"> Blue (QC check needed)</label>
        <label class="d-block"><input type="checkbox" value="Orange" name="colors[]" class="form-control"> Orange (Start Up, Restart, Shut Down)</label>
        <label class="d-block"><input type="checkbox" value="White" name="colors[]" class="form-control"> White (Set Up/Tear Down)</label>
        <label class="d-block"><input type="checkbox" value="Green" name="colors[]" class="form-control"> Green (Saving)</label>
        <label class="d-block"><input type="checkbox" value="Yellow" name="colors[]" class="form-control"> Yellow (Saving - Yellow)</label>
        <label class="d-block"><input type="checkbox" value="Purple" name="colors[]" class="form-control"> Purple (Sampling Start)</label>
        <label class="d-block"><input type="checkbox" value="Red" name="colors[]" class="form-control"> Red (Not Saving)</label>
        <?php
        }
      ?>
      </div>
      <input type="submit" class="btn btn-primary btn-sm" value="Add Notification">
    </form>
  </div>





    <div class="col-12 col-md-6 col-lg-4 ml-auto">
    <br><h5 class="text-center">Staff Schedule</h5>
<?php
    $date = @$_GET['day']!=''&&@$_GET['day']!='week'?strtotime($_GET['day']):time();
?>    
    <div class="col-12">
      <div class="row no-gutters my-2">
        <div class="col">
          <a href="?line=<?=$_GET['line'];?>&day=<?=date("Y-m-d",$date-86400);?>" class="small">&larr; Prev Day</a>
        </div>
        <div class="col text-center">
          <?php
            if(@$_GET['day']=='week') { ?>
              <a href="?line=<?=$_GET['line'];?>" class="small">Today</a>
          <?php } else { ?>
              <a href="?line=<?=$_GET['line'];?>&day=week" class="small">Full Week</a>
          <?php
            }
          ?>
        </div>
        <div class="col text-right">
          <a href="?line=<?=$_GET['line'];?>&day=<?=date("Y-m-d",$date+86400);?>" class="small">Next Day &rarr;</a>
        </div>
      </div>
    </div>
    <?php
      $d1 = @$_GET['day']!=''&&@$_GET['day']!='week'?$_GET['day']:date('Y-m-d', time());
      $d2 = @$_GET['day']!=''&&@$_GET['day']!='week'?date("Y-m-d",strtotime($_GET['day'])+86400):date('Y-m-d', time()+86400);
      if(@$_GET['day']=='week') {
        $d1 = date("Y-m-d", strtotime('sunday last week'));
        $d2 = date("Y-m-d", strtotime('sunday this week'));
      }      
      $q = "SELECT * 
        FROM lineschedule
        LEFT OUTER JOIN linescheduletypes ON type_id = lsched_type_id
        JOIN operators ON op_id = lsched_op_id
        WHERE lsched_line_id = {$_GET['line']}
        AND lsched_timein >= '$d1'
        AND lsched_timeout < '$d2'
        ORDER BY type_name, lsched_timein";
//echo $q;
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
    ?>
      <table class="table table-striped table-bordered">
        <tr><th>Type</th><th>Name</th><th>In</th><th>Out</th><th>Notes</th></tr>
      <?php
        while($row = mysqli_fetch_assoc($r)) {
          echo '<tr><td>'.$row['type_name'].'</td><td>'.$row['op_first'].'</td><td>'.date('n/j/y g:ia',strtotime($row['lsched_timein'])).'</td><td>'.date('n/j/y g:ia',strtotime($row['lsched_timeout'])).'</td><td>'.$row['lsched_description'].'</td></tr>';
        }
      ?>
        </table>
      <?php
      }

    ?>

    </div>

</div> <!-- row -->




<?php
/*
    $q = "SELECT * FROM operators LEFT OUTER JOIN extrusionlines ON line_op_id = op_id AND line_id = {$_GET['line']} ORDER BY op_first";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      echo $_GET['line']==11?'QC Inspector: ':'Operator: ';
      echo '<select class="form-control d-inline-block line_operator" name="operator" data-lineid="'.$_GET['line'].'">';
      while($row = mysqli_fetch_assoc($r)) {
        $sel = $row['line_op_id']!=''?'selected':'';
        echo '<option value="'.$row['op_id'].'" '.$sel.'>'.$row['op_first'].' '.$row['op_last'].'</option>';
      }
      echo '</select>';
    }
*/
  } else {
    echo '<a href="'.$GLOBALS['base_url'].'status/?line='.$_GET['line'].'">&larr; Back to Line '.@$_GET['line'].'</a>';


    $q = "SELECT DISTINCT schedule.*, order_hours, order_boxes, order_boxescomplete, quote_setup, order_id, die_image, 
      (SELECT qc_a_id FROM qc_appearance WHERE qc_a_part_id = part_id OR qc_a_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_a_id, 
      (SELECT qc_a_obs_stampdate FROM qc_appearance_observations WHERE qc_a_obs_order_id = order_id ORDER BY qc_a_obs_stampdate DESC LIMIT 1) AS qc_a_obs_stampdate, 
      (SELECT qc_b_id FROM qc_bow WHERE qc_b_part_id = part_id OR qc_b_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_b_id, 
      (SELECT qc_b_obs_stampdate FROM qc_bow_observations WHERE qc_b_obs_order_id = order_id ORDER BY qc_b_obs_stampdate DESC LIMIT 1) AS qc_b_obs_stampdate, 
      (SELECT qc_ff_id FROM qc_fitfunction WHERE qc_ff_part_id = part_id OR qc_ff_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_ff_id, 
      (SELECT qc_ff_obs_stampdate FROM qc_fitfunction_observations WHERE qc_ff_obs_order_id = order_id ORDER BY qc_ff_obs_stampdate DESC LIMIT 1) AS qc_ff_obs_stampdate, 
      (SELECT qc_l_id FROM qc_length WHERE qc_l_part_id = part_id OR qc_l_die_id = die_id LIMIT 1) AS qc_l_id, 
      (SELECT qc_l_obs_stampdate FROM qc_length_observations WHERE qc_l_obs_order_id = order_id ORDER BY qc_l_obs_stampdate DESC LIMIT 1) AS qc_l_obs_stampdate, 
      (SELECT qc_p_id FROM qc_profile WHERE qc_p_part_id = part_id OR qc_p_die_id = die_id OR TOOL_NO LIKE CONCAT('%',die_number,'%') LIMIT 1) AS qc_p_id, 
      (SELECT qc_p_obs_stampdate FROM qc_profile_observations WHERE qc_p_obs_order_id = order_id ORDER BY qc_p_obs_stampdate DESC LIMIT 1) AS qc_p_obs_stampdate, 
      (SELECT qc_dim_id FROM qc_dimensions WHERE qc_dim_part_id = part_id OR qc_dim_die_id = die_id LIMIT 1) AS qc_dim_id,
      (SELECT qc_dim_obs_stampdate FROM qc_dimensions_observations WHERE qc_dim_obs_order_id = order_id ORDER BY qc_dim_obs_stampdate DESC LIMIT 1) AS qc_dim_obs_stampdate,
      (SELECT qc_c_id FROM qc_color WHERE qc_c_part_id = part_id LIMIT 1) AS qc_c_id,
      (SELECT qc_c_obs_stampdate FROM qc_color_observations WHERE qc_c_obs_order_id = order_id ORDER BY qc_c_obs_stampdate DESC LIMIT 1) AS qc_c_obs_stampdate
    FROM schedule 
    JOIN orders ON order_id = sched_order_id 
    JOIN parts ON part_id = order_part_id 
    JOIN quotes ON quote_id = part_quote_id 
    JOIN dies ON die_id = quote_die_id
    WHERE sched_id = {$_GET['job']}";
//echo $q;
    $r = mysqli_query($conn,$q);
    $job = array();
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $job[] = $row;
      }
    }
      $progress = 0;
      $remaining = '';
      if(!empty($job) && $job[0]['sched_id']>0) {
        $denom = (($job[0]['order_hours'])*3600);
        if ($denom != 0)
          $progress = 100 - (strtotime($job[0]['sched_endtime']) - time()) / $denom *100;
        else
          $progress = 0;

        if($job[0]['order_boxes']> 0) {
          $progress = $job[0]['order_boxescomplete'] / $job[0]['order_boxes'] * 100;
        } else {
          $progress = 0;
        }
        $remainingtime = strtotime($job[0]['sched_endtime']) - time();
        $remainingtime = $remainingtime/3600; // get hours
        if($remainingtime>24) {
          $days = floor($remainingtime/24);
          $hours = ceil($remainingtime - $days*24);
          $remaining = 'Time Remaining: '.$days.' days, '.$hours.' hours';
        } else {
          $remaining = 'Time Remaining: '.ceil($remainingtime).' hours';
        }
      }

      if($progress > 100) {
        $progress = 100;
        $remaining = "Complete";
      } elseif($progress < 0) {
        $progress = 0;
      }

  ?>

      <div class="modal fade" id="percentModal" tabindex="-1" role="dialog" aria-labelledby="percentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Update Boxes Complete</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="POST" action="<?php $GLOBALS['base_url'];?>status/?line=<?php echo $_GET['line'];?>&job=<?php echo $_GET['job'];?>">
              <input type="hidden" name="sched_id" value="<?php echo @$job[0]['sched_id'];?>">
              <input type="hidden" name="totalboxes" value="<?php echo @$job[0]['order_boxes'];?>">
              <div class="modal-body row">
                <div class="col-12">
                  <input type="number" name="percent" placeholder="<?php echo $job[0]['order_boxescomplete'];?>" class="form-control mb-4" autofocus>
                </div>
                <div class="col-12">
                  <textarea class="form-control w-100" name="notes" placeholder="Notes"></textarea>
                </div>
                <div class="col-12">
                  <p>Changing this number will adjust the end time of this order and will move all other orders behind it accordingly</p>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>



    <div class="row">
      <div class="col-12">

        <div class="progress mt-4">
          <div class="progress-bar bg-info" style="width: <?php echo $progress;?>%" role="progressbar" aria-valuenow="<?php echo $progress;?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="<?php echo number_format($progress,2);?>%"></div>
        </div>
        <div class="text-right small">
          <?php echo $remaining;?>
        </div>
        <span class="float-left" id="qctimeout" data-schedid="<?php echo $job[0]['sched_id'];?>"><?php echo displayQCInterval($job[0]['sched_id'], $conn);?></span>
        <a href="#" class="btn btn-sm btn-primary float-right mt-3" data-toggle="modal" data-target="#percentModal">Update Box Completion</a>
        
        <?php
          if(@$_GET['packers']!='true') {
        ?>
        <a href="#" class="btn btn-sm btn-primary float-right mt-3 mr-3" data-toggle="modal" data-target="#waiverModal">Add Waiver</a>

        <a href="#" class="btn btn-sm btn-outline-primary float-right mt-3 mr-3 completejob" data-id="<?= $_GET['job'];?>" data-table="schedule">Mark Complete</a>
        <?php
          }
        ?>
      </div>


  <?php
    if(@$_GET['packers']=='true' && !empty($job)) {
      ?>
        <div class="row mt-5">
          <div class="col-12">
            <h2>Line <?php echo $_GET['line'];?> Packers Screen</h2>
          </div>
          <div class="col-12">
            <a href="#" class="btn btn-lg btn-primary completebox" data-id="<?php echo @$_GET['job'];?>" data-total="<?php echo @$job[0]['order_boxes'];?>">Complete Box</a>
          </div>
          <div class="col-12 mt-4">
            Completed <span class="completedboxes"><?php echo @$job[0]['order_boxescomplete'];?></span> of <?php echo @$job[0]['order_boxes'];?> Total (<span class="completedboxpercentage"><?php echo number_format(@$job[0]['order_boxescomplete'] / (@$job[0]['order_boxes']+.01)*100,0);?></span>%)
          </div>
        </div>
      <?php
    } else {
    ?>


      <div class="col-12 col-md-5">
        <div class="boxheader">
          Quality Control
        </div>
        <table class="table table-striped tableborder table-condensed">
          <?php
            if($job[0]['qc_l_id']!='') {
              if ($job[0]['qc_l_obs_stampdate'] && $job[0]['sched_qctimeout']) {
              $qc_check = strtotime($job[0]['qc_l_obs_stampdate']) < 
                      strtotime($job[0]['sched_qctimeout']) &&
                      
                      strtotime($job[0]['sched_qctimeout']) < time()?'check_needed':'';
              } else {
                $qc_check = '';
              }
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_length_observations"><td>Length Pre-Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-length/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_l_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_a_id']!='') {
              if ($job[0]['qc_a_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_a_obs_stampdate']) < 
                    strtotime($job[0]['sched_qctimeout']) && 
                    strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
                else
                  $qc_check = '';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_appearance_observations"><td>Appearance Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-appearance/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_a_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_b_id']!='') {
              $qc_check = '';
              if ($job[0]['qc_b_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_b_obs_stampdate']) < strtotime($job[0]['sched_qctimeout'])&&strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_bow_observations"><td>Bow Pre-Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-bow/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_b_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_ff_id']!='') {
              $qc_check = '';
              if ($job[0]['qc_ff_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_ff_obs_stampdate']) < strtotime($job[0]['sched_qctimeout'])&&strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_fitfunction_observations"><td>Fit & Function Control Chart</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-fit-function/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_ff_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_p_id']!='') {
              $qc_check = '';
              if ($job[0]['qc_p_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_p_obs_stampdate']) < strtotime($job[0]['sched_qctimeout'])&&strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_profile_observations"><td>Profile Inspection Form</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-profile/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_p_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_dim_id']!='') {
              $qc_check = '';
              if ($job[0]['qc_dim_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_dim_obs_stampdate']) < strtotime($job[0]['sched_qctimeout'])&&strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_dimensions_observations"><td>Dimension Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-dimension/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_dim_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
          <?php
            if($job[0]['qc_c_id']!='') {
              $qc_check = '';
              if ($job[0]['qc_c_obs_stampdate'] && $job[0]['sched_qctimeout'])
              $qc_check = strtotime($job[0]['qc_c_obs_stampdate']) < strtotime($job[0]['sched_qctimeout'])&&strtotime($job[0]['sched_qctimeout'])<time()?'check_needed':'';
          ?>
              <tr class="qc-row <?php echo $qc_check;?>" data-table="qc_color_observations"><td>Color Control</td><td><a href="<?php echo $GLOBALS['base_url'];?>qc-color/?order_id=<?php echo $job[0]['order_id'];?>" target="_blank">View</a></td><td>Last Check: <?php echo nullDate($job[0]['qc_c_obs_stampdate'],"n/j/Y g:ia",'Never');?></td></tr>
          <?php
            }
          ?>
        </table>
        <?php
          if($job[0]['die_image']!='') {
            //echo '<img src="'.$GLOBALS['base_url'].'uploads/quality_control/'.$job[0]['die_image'].'" style="width:100%;">';
            echo '<img src="' .$GLOBALS['base_url'] . 'docs/dies/' . $job[0]['die_image'] . '" class="" style="width:100%;">';
          }
        ?>
      </div>
      <div class="col-12 col-md-7">
        <div class="boxheader">Control Plan</div>
        <?php
          $dim = array();
          $q = "SELECT * 
            FROM schedule
            JOIN orders ON order_id = sched_order_id
            JOIN parts ON part_id = order_part_id
            JOIN quotes ON quote_id = part_quote_id 
            JOIN qc_dimensions ON qc_dim_die_id = quote_die_id
            LEFT OUTER JOIN qc_waiver ON qc_waiver_qc_dim_id = qc_dim_id
              AND qc_waiver_enddate > NOW()
            WHERE sched_id = {$_GET['job']} 
            ORDER BY if(qc_dim_tab = '' or qc_dim_tab is null,1,0),qc_dim_tab";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            echo '<table class="table table-striped table-bordered table-condensed">
              <tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th><th>Source</th><th>Critical</th><th>Sample Size</th><th>Sample Freq</th><th>Meter</th><th>Fixture</th><th>Technique</th><th>Control</th><th></th></tr>';
            while($rrow = mysqli_fetch_assoc($r)) {
              $dim[] = $rrow;
            }
            $waiver = false;
            foreach ($dim as $k => $v) {
              if($v['qc_waiver_id']!='') {
                $waiver=true;
                $waiver_end = $v['qc_waiver_enddate'];
                $waiver_stamp = $v['qc_waiver_stampby'];
              }
              echo '<tr data-id="'.$v['qc_waiver_id'].'" data-table="qc_waiver" data-field="qc_waiver_id" data-name="this waiver">
                <td>'.$v['qc_dim_tab'].'</td>
                <td>'.$v['qc_dim_characteristic'].'</td>
                <td>';
              if($v['qc_waiver_nom']!='') {
                echo '<strike>'.$v['qc_dim_nom'].'</strike> <span class="text-danger font-weight-bold" data-toggle="tooltip" data-placement="bottom" title="Until '.date("n/j/y g:ia",strtotime($v['qc_waiver_enddate'])).'">'.$v['qc_waiver_nom'].'</span>';
              } else {
                echo $v['qc_dim_nom'];
              }
              echo '</td>
                <td>';
              if($v['qc_waiver_tol']!='') {
                echo '<strike>&plusmn;'.$v['qc_dim_tol'].'</strike> <span class="text-danger font-weight-bold">&plusmn;'.$v['qc_waiver_tol'].'</span>';
              } else {
                echo '&plusmn;'.$v['qc_dim_tol'];
              }
              echo '</td>
                <td>'.$v['qc_dim_specfrom'].'</td>
                <td>'.$v['qc_dim_critical'].'</td>
                <td>'.$v['qc_dim_samplesize'].'</td>
                <td>'.$v['qc_dim_samplefreq'].'</td>
                <td>'.$v['qc_dim_meter'].'</td>
                <td>'.$v['qc_dim_fixture'].'</td>
                <td>'.$v['qc_dim_technique'].'</td>
                <td>'.$v['qc_dim_control'].'</td>
                <td>';
              if($v['qc_waiver_nom']!='') {
                echo '<!--<i class="fal fa-edit mx-1"></i>--><a href="#" class="delete" data-toggle="tooltip" data-placement="left" title="Delete"><i class="fal fa-times mx-1 text-danger"></i></a>';
              }
              echo '</td>
              </tr>';
            }
            echo '</table>';
          }
          if($waiver) {
            echo '<span class="text-danger font-weight-bold">There is an active waiver in place until '.date('n/j/Y g:ia',strtotime($waiver_end)).' by '.$waiver_stamp.'</span>';
          }

        ?>

      </div>

    <div class="modal fade" id="waiverModal" tabindex="-1" role="dialog" aria-labelledby="waiverModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
          <form method="post" action="">
            <input type="hidden" name="qc_dim" value="1">
            <input type="hidden" name="die_id" value="<?php 
              if (isset($job[0]) && isset($job[0]['die_id']))
                echo $job[0]['die_id'];
            ?>">
            <div class="modal-header">
              <h5 class="modal-title" id="waiverModalLabel">Waiver</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <table class="table table-striped table-bordered table-condensed">
                <tr><th>Tab</th><th>Char</th><th>Nom</th><th>Tol</th><th>Notes</th></tr>
              <?php
                $times = array("00:00" => "12:00am","00:30" => "12:30am",
                  "01:00" => "1:00am", "01:30" => "1:30am",
                  "02:00" => "2:00am", "02:30" => "2:30am",
                  "03:00" => "3:00am", "03:30" => "3:30am",
                  "04:00" => "4:00am", "04:30" => "4:30am",
                  "05:00" => "5:00am", "05:30" => "5:30am",
                  "06:00" => "6:00am", "06:30" => "6:30am",
                  "07:00" => "7:00am", "07:30" => "7:30am",
                  "08:00" => "8:00am", "08:30" => "8:30am",
                  "09:00" => "9:00am", "09:30" => "9:30am",
                  "10:00" => "10:00am", "10:30" => "10:30am",
                  "11:00" => "11:00am", "11:30" => "11:30am",
                  "12:00" => "12:00pm", "12:30" => "12:30pm",
                  "13:00" => "1:00pm", "13:30" => "1:30pm",
                  "14:00" => "2:00pm", "14:30" => "2:30pm",
                  "15:00" => "3:00pm", "15:30" => "3:30pm",
                  "16:00" => "4:00pm", "16:30" => "4:30pm",
                  "17:00" => "5:00pm", "17:30" => "5:30pm",
                  "18:00" => "6:00pm", "18:30" => "6:30pm",
                  "19:00" => "7:00pm", "19:30" => "7:30pm",
                  "20:00" => "8:00pm", "20:30" => "8:30pm",
                  "21:00" => "9:00pm", "21:30" => "9:30pm",
                  "22:00" => "10:00pm", "22:30" => "10:30pm",
                  "23:00" => "11:00pm", "23:30" => "11:30pm"
                );

                foreach ($dim as $k => $v) {
                  $disabled = $v['qc_waiver_id']!=''?'Waiver in place until '.date("n/j/y g:ia",strtotime($v['qc_waiver_enddate'])):'';
                  echo '<tr class="dim-row" data-id="'.$v['qc_dim_id'].'" data-table="qc_dimensions">';
                  if($disabled=='') {
                    echo '<input type="hidden" name="qc_dim_id[]" value="'.$v['qc_dim_id'].'">';
                  }
                  echo '<td>'.$v['qc_dim_tab'].'</td>
                    <td>'.$v['qc_dim_characteristic'].'</td>';
                  if($disabled!='') {
                    echo '<td>'.$disabled.'</td><td>'.$disabled.'</td><td>'.$disabled.'</td>';
                  } else {
                    echo '<td><input type="number" name="qc_dim_nom[]" class="form-control w-100" value="" step="0.001" autocomplete="off" placeholder="'.$v['qc_dim_nom'].'"></td>
                      <td><input type="number" name="qc_dim_tol[]" class="form-control w-100" value="" step="0.001" autocomplete="off" placeholder="'.$v['qc_dim_tol'].'"></td>';
                    echo '<td><input type="text" name="notes[]" class="form-control w-100" value="" autocomplete="off" placeholder="Notes"></td>';
                  }
                  echo '</tr>';
                }
              ?>
              <tr><td colspan="4">Expires: <input type="text" name="date" class="form-control datepicker" placeholder="Date" required="true" autocomplete="off"> 
                <select class="form-control" name="time" required="true">
                <?php
                  $found = false;
                  foreach ($times as $k => $v) {
                    $sel = ''; 
                    if(!$found && date("H",time()) == (float)$k) {
                      $sel = 'selected';
                      $found = true;
                    }
                    echo '<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
                  }
                ?>
                </select>
              </td></tr>
              <tr><td colspan="4">Initials: <input type="text" name="initials" class="form-control" placeholder="Initials" required="true" autocomplete="off"></td></tr>
            </table>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>



  <?php
    $start = $stop = $resume = $complete = '';
    $q = "SELECT * FROM linelog WHERE ll_sched_id = {$_GET['job']} AND ll_type <> 'note' AND ll_type <> 'progress' ORDER BY ll_id DESC";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $last = mysqli_fetch_assoc($r);
      if($last['ll_type']=='Complete') {
        $start = $stop = $resume = $complete = 'disabled="disabled"';
      } elseif($last['ll_type']=='Resume') {
        $start = $resume = 'disabled="disabled"';
      } elseif($last['ll_type']=='Stop') {
        $start = $stop = 'disabled="disabled"';
      } elseif($last['ll_type']=='Start') {
        $start = 'disabled="disabled"';
      }
    } else {
      $stop = $resume = $complete = 'disabled="disabled"';
    }

    echo '<div class="row my-5">';
    ?>
<!--      <button type="button" class="btn btn-primary py-3 px-5 m-4" data-toggle="modal" data-target="#lineModal" data-action="Start" <?php echo $start; ?>>
        Start
      </button>
      <button type="button" class="btn btn-danger py-3 px-5 m-4" data-toggle="modal" data-target="#lineModal" data-action="Stop" <?php echo $stop; ?>>
        Stop
      </button>
      <button type="button" class="btn btn-primary py-3 px-5 m-4" data-toggle="modal" data-target="#lineModal" data-action="Resume" <?php echo $resume; ?>>
        Resume
      </button> -->
<!--      
      <button type="button" class="btn btn-primary py-3 px-5 m-4" data-toggle="modal" data-target="#lineModal" data-action="Complete" <?php echo $complete; ?>>
        Complete
      </button>
 -->
    <?php

    echo '</div>';

    $q = "SELECT * FROM linelog WHERE ll_sched_id = {$_GET['job']} ORDER BY ll_id DESC";
    $r = mysqli_query($conn,$q);
    $log = '';
    if(mysqli_num_rows($r)>0) {
      $log .= '<div class="row">
        <div class="col-12 text-center mb-4"><h5>Previous Log Entries</h5></div></div>
        <div class="row col-12"><div class="col-4 font-weight-bold bb-light bt-light">Type</div><div class="col-6 font-weight-bold bb-light bt-light">Notes</div><div class="col-2 font-weight-bold bb-light bt-light">Date</div></div>';
      while($ll = mysqli_fetch_assoc($r)) {
        $color = '';
        if($ll['ll_type']=="Stop") {
          $color = 'text-danger';
        } elseif($ll['ll_type']=="Complete") {
          $color = 'font-weight-bold';
        }
        $log .= '<div class="row col-12 '.@$color.'">
            <div class="col-4 bb-light py-1">'.$ll['ll_type'].'</div>
            <div class="col-6 bb-light py-1">'.$ll['ll_description'].'</div>
            <div class="col-2 bb-light py-1">'.nullDate($ll['ll_stampdate'],'n/j/Y g:ia').'</div>
          </div>';
      }
      $log .= '';
    } else {
      $log = '<div class="row">
        <div class="col-12 mt-5 text-center"><h5>No previous line log entries</h5></div>
        </div>';

    }
    echo $log;
?>
    <div class="modal fade" id="lineModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><span class="title"></span> Job</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form method="POST" action="">
            <div class="modal-body">
                <input type="hidden" name="sched_id" value="<?php echo $_GET['job'];?>">
                <input type="hidden" name="type" value="">
                <textarea placeholder="Optional Notes" class="form-control w-100" name="notes"></textarea>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>






<?php   
  }
  }
?>

<?php
  if(@$_GET['line']!='' || @$_GET['job']!='') {
    $cur_line_id = $_GET['line'];
    if ($cur_line_id != 11) {
?>

<div class="line-status">
  <?php


// if ($cur_line_id == 11) {
//   $cur_line_id = 14;
// } 
  if ($cur_line_id == 14) {
     $cur_line_id = 11;
   }


    $q = "SELECT * FROM linestatus WHERE ls_line_id = $cur_line_id ORDER BY ls_id DESC LIMIT 1";
    $r = mysqli_query($conn,$q);
    $status = array();
    if(mysqli_num_rows($r)>0) {
      while($ls = mysqli_fetch_assoc($r)) {
        $status = $ls;
      }
    }

    $q = "SELECT *, (SELECT qc_waiver_enddate FROM qc_waiver WHERE qc_waiver_die_id = die_id AND qc_waiver_enddate > NOW() LIMIT 1) AS waiver
    FROM schedule 
    JOIN orders ON order_id = sched_order_id
    JOIN parts ON part_id = order_part_id
    JOIN quotes ON quote_id = part_quote_id
    JOIN dies ON die_id = quote_die_id
    JOIN clients ON client_id = quote_client_id
    JOIN extrusionlines ON line_id = sched_line_id
    LEFT OUTER JOIN operators ON op_id = line_op_id
    WHERE sched_line_id = {$_GET['line']} 
    AND sched_status = '1'
    LIMIT 1";
//echo $q;
  $rr = mysqli_query($conn,$q);
  $current_ary = array();
  if(mysqli_num_rows($rr)>0) {
    while($row = mysqli_fetch_assoc($rr)) {
      $current_ary[] = $row;
    }
  }

    $q = "SELECT * FROM extrusionlines WHERE line_id = {$_GET['line']}";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($ls = mysqli_fetch_assoc($r)) {
        $line = $ls;
      }
    }

    if ($line['line_id'] == 14) {
      $line['line_hue'] = 9;
    }
  ?>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Set Up'?'active':'';?>" data-hue="0.3227,0.3290,250" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Set Up" data-color="White">Set Up</a>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Start Up/Restart'?'active':'';?>" data-hue="0.6162,0.3708,247" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Start Up/Restart" data-color="Orange">Start Up/Restart</a>
    
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Sampling Start'?'active':'';?>" data-hue="0.2042,0.0714,200" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Sampling Start" data-color="Purple">Sampling Start</a>
    <?php 
      //if(@$_GET['job']!='') {
    ?>
      <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Saving'?'active':'';?>" data-hue="0.1724,0.7467,170" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Saving" data-color="Green">Saving</a>
      <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Saving-Yellow'?'active':'';?>" data-hue="0.4748,0.4906,207" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Saving-Yellow" data-color="Yellow">Saving/Yellow</a>

    <?php
      //}
    ?>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Not Saving'?'active':'';?>" data-hue="0.6920,0.3066,175" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Not Saving" data-color="Red">Not Saving</a>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Shutdown'?'active':'';?>" data-hue="0.6162,0.3708,247" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Shutdown" data-color="Orange">Shutdown</a>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Tear Down'?'active':'';?>" data-hue="0.3227,0.3290,250" data-state="true" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Tear Down" data-color="White">Tear Down</a>
    <a href="#" class="btn btn-primary btn-sm line-status-btn <?= @$status['ls_status']=='Off'?'active':'';?>" data-hue="0,0,0" data-state="false" data-hueid="<?php echo $line['line_hue'];?>" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-status="Off" data-color="lightgray">Off</a>
    <br><a href="#" class="small py-2 line-status-btn" data-lineid="<?=@$cur_line_id;?>" data-schedid="<?=@$current_ary[0]['sched_id'];?>" data-hue="0,0,0" data-state="false" data-hueid="<?php echo $line['line_hue'];?>" data-status="Clear" data-color="lightgray">Clear Lights</a>

    <?php
      $bg_top = '#ddd';
      $bg_mid = '#ddd';
      $bg_bottom = '#ddd';
      if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Not Saving' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Shutdown') {
        $bg_top = 'red';
      }
      if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Shutdown' || @$status['ls_status']=='Saving-Yellow') {
        $bg_mid = 'yellow';
      }
      if(@$status['ls_status']=='Set Up' || @$status['ls_status']=='Start Up/Restart' || @$status['ls_status']=='Tear Down' || @$status['ls_status']=='Saving' || @$status['ls_status']=='Shutdown') {
        $bg_bottom = 'green';
      }

    ?>
    <div class="status-light">
      <div class="status-part status-top" style="background:<?=$bg_top;?>"></div>
      <div class="status-part status-mid" style="background:<?=$bg_mid;?>"></div>
      <div class="status-part status-bottom" style="background:<?=$bg_bottom;?>"></div>
    </div>
</div>
<?php
    }
  ?>

<?php
  }
?>

<?php
  include_once('./includes/footer.php');
?>