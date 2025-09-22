<?php
  function draw_calendar($month,$year,$conn,$view="month",$week=false, $type=false, $order_id=false) {
    $curr_mo = date("n");
    $curr_yr = date("Y");
    $curr_day = date("j");

    $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
    $headings = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
    $calendar='';

    if($order_id && $order_id!='undefined') {
      $q = "SELECT * FROM orders JOIN parts ON part_id = order_part_id JOIN quotes ON quote_id = part_quote_id JOIN dies ON die_id = quote_die_id WHERE order_id = $order_id";
      $r = mysqli_query($conn,$q);

      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $profile = $row['die_profile'];
        }
      }
//print_r($profile);
    }


    if($view=='week') {
      $first_date = new DateTime();
      $last_date = new DateTime();


      $first_date->setISODate($year, $week,0);
      $last_date->setISODate($year, $week,13);

      $curr = $first_date->format("Y-m-d");
      $tomorr = $last_date->format("Y-m-d");


      $calendar = '<div class="row no-gutters col-12 my-3">
          <a class="prev col-4" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week-1) . '" data-caltype="' . @$type . '" data-order="' . @$order_id . '" href="'.$GLOBALS['base_url'].'schedule/?type=week&year='.$year.'&week='.($week-1).'">&larr;</a>
          <div class="col-4 text-center">
            <h3 class="mb-0">Week of ' . $first_date->format("n/j/Y") . '</h3>
            <a class="d-block small" href="'.$GLOBALS['base_url'].'schedule/?type=week&year='.date("Y").'&week='.date("W").'">Go To Current Week</a>
          </div>
          <a class="next col-4" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week+1) . '" data-caltype="' . @$type . '" data-order="' . @$order_id . '" href="'.$GLOBALS['base_url'].'schedule/?type=week&year='.$year.'&week='.($week+1).'">&rarr;</a>
        </div>';


      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar" style="overflow:hidden;">';
      $calendar.= '<tr class="calendar-row">';

      if($type=="schedule") {
        $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL AND line_display > 0 ORDER BY line_name ";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $lines = array();
          while($row = mysqli_fetch_assoc($r)) {
            $lines[] = $row;
          }
        }



        $orders = array();
        $q = "SELECT * 
          FROM schedule 
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN clients ON client_id = quote_client_id
          JOIN dies ON die_id = quote_die_id
          WHERE (sched_starttime BETWEEN '$curr' AND '$tomorr 23:59:59' 
            OR sched_endtime BETWEEN '$curr' AND '$tomorr 23:59:59'
            OR sched_starttime <= '$curr' AND sched_endtime > '$tomorr 23:59:59')";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($rrow = mysqli_fetch_assoc($r)) {
            $orders[] = $rrow; 
          }
        }
//echo $q;
//print_r($orders);


        $calendar .= '<td class="calendar-day-head" style="width:4%;">Lines</td>';
      }

      $calendar .= '<td class="calendar-day-head" style="width:4%;">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';
      $calendar.= '<tr class="calendar-row">';
      $i = 0;









      if($type=="schedule") {
        $extratd = 'calendar-day-sched';
        $calendar .= '<td class="calendar-day calendar-week calendar-day-sched">';
        foreach ($lines as $k => $v) {
          $calendar .= '<div class="sched-line-title" style="border-left:1px #ccc solid;height:' . (100/(sizeof($lines)+1)) . '%;background:' . $GLOBALS['linecolors'][$k] . ';">' . $v['line_name'] . '</div>';
        }
        $calendar .= '</td>';
      }

      while ($i < 14) {

        if($i == 7 || $i == 14) {
          $calendar.= '</tr j>';
        }
        if($i == 7) {
          $calendar.= '<tr class="calendar-row">';
          if($type=="schedule") {
            $extratd = 'calendar-day-sched';
            $calendar .= '<td class="calendar-day calendar-week calendar-day-sched">';
            foreach ($lines as $k => $v) {
              $calendar .= '<div class="sched-line-title line-'.$k.'" style="border-left:1px #ccc solid;height:' . (100/(sizeof($lines)+1)) . '%;background:' . $GLOBALS['linecolors'][$k] . ';">' . $v['line_name'] . '</div>';
            }
            $calendar .= '</td>';
          }
        }



        $d = new DateTime();
        $d->setISODate($year, $week,$i);

        $today ='';
        if($d->format("Y") == $curr_yr && $d->format("n") == $curr_mo && $d->format("j") == $curr_day) {
          $today = 'today';
        }
        if($i==0 || $i ==7) {
          $s = 'calendar-sunday';
        } else {
          $s = '';
        }
        $calendar.= '<td class="calendar-day calendar-week ' . @$today . ' ' . @$extratd . ' ' . $s . '">';
        /* add in the day number */

        $calendar.= '<div class="day-number">'.$d->format("j").'</div>';

//echo $first_date->format("Y")."-".$first_date->format("n")."-" . $d->format("j") . '<br>';

        if($type=="schedule" && $i > 0 && $i!=7) {

          $today = 0;

          $curr = $d->format("Y-m-d");
          $tomorr = date('Y-m-d H:i:s', strtotime($curr . ' +1 day'));

          $past = false;
          if(strtotime($curr) < time()) {
            $past = true;
            $past = 'no-drop';
          }



          foreach ($lines as $k => $v) {


            $calendar .= '<div class="emptyholder '.$past.'" style="width:100%;height:' . (100/(sizeof($lines)+1)) . '%" data-line="'.$v['line_id'].'" data-date="'.$curr.'">';


            // see if there are any scheduled order that begins, end or span today
            $activity = false;
//print_r($orders);
            foreach ($orders as $key => $value) {
              $title = 'Part: '.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'];
              //$disp_title = '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" target="_blank">'.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].'</a>';
              $disp_title = ''.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].'';
              $disp_title = ''.htmlspecialchars($value['die_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].' - '.$value['part_number'];
              $hours = $value['sched_setup']>0?$value['order_hours']+$value['quote_setup']:$value['order_hours'];

              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_starttime']) >= strtotime($curr) && strtotime($value['sched_starttime']) < strtotime($tomorr) && strtotime($value['sched_endtime']) > strtotime($tomorr)) { // starts today, ends in future
                $activity = true;
                $hr = date('H',strtotime($value['sched_starttime']));
                $w = (24-$hr)/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" class="d-block order-line order-sched line-'.$k.'" style="width:'.$w.'%;position:absolute;right:0;z-index:10;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-schedid="'.$value['sched_id'].'" data-hours="'.$hours.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$hr.'" data-type="start today">'.$disp_title.'</a>';
              }
              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_endtime']) >= strtotime($curr) && strtotime($value['sched_endtime']) <= strtotime($tomorr) && strtotime($value['sched_starttime']) < strtotime($curr)) { // ends today, started in past
                $activity = true;
                $hr = date('H',strtotime($value['sched_endtime'])); 
                $w = $hr/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" class="d-block order-line line-'.$k.'" style="width:'.$w.'%;position:absolute;left:0;border-right: 1px solid #fff;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-schedid="'.$value['sched_id'].'" data-hours="'.$hours.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$hr.'" data-type="ends today"></a>';
              }
              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_endtime']) >= strtotime($curr) && strtotime($value['sched_endtime']) <= strtotime($tomorr) && 
                  strtotime($value['sched_starttime']) >= strtotime($curr) && strtotime($value['sched_starttime']) < strtotime($tomorr)) { // starts AND ends today
                $activity = true;
                $end = date('H',strtotime($value['sched_endtime'])); 
                $start = date('H',strtotime($value['sched_starttime']));
                if($end < 1) {
                  $end = 24;
                }
                $w = ($end-$start)/24*100;
                $l = 100-(24 - $start)/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" class="d-block order-line line-'.$k.'" style="width:'.$w.'%;position:absolute;left:'.$l.'%;border-right: 1px solid #fff;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-schedid="'.$value['sched_id'].'" data-hours="'.$hours.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$start.'" data-end="'.$end.'" data-type="start/end">'.$disp_title.'</a>';

              }
              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_starttime']) <= strtotime($curr) && strtotime($value['sched_endtime']) >= strtotime($tomorr)) { // spans today
                $activity = true;
                if($i>1) {
                  $disp_title = '';
                }
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" class="d-block order-line line-'.$k.'" style="width:100%;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-schedid="'.$value['sched_id'].'" data-hours="'.$hours.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-type="spans">'.$disp_title.'</a>';
              }
            }


/*
            // starts sometime today
            // color starting at beginning time
            $q = "SELECT * FROM schedule JOIN orders ON order_id = sched_order_id JOIN parts ON part_id = order_part_id JOIN quotes ON quote_id = part_quote_id JOIN dies ON die_id = quote_die_id WHERE sched_line_id = {$v['line_id']} AND sched_starttime BETWEEN '$curr' AND '$tomorr'";
            $r = mysqli_query($conn,$q);

            if(mysqli_num_rows($r)>0) {
              $today = 1;
              $row = mysqli_fetch_assoc($r);
              $datetime1 = date_create($row['sched_starttime']);
              $datetime2 = date_create($curr);
              
              $interval = date_diff($datetime2, $datetime1);
              
              $hrs = $interval->format("%h");
              $title = 'Part ' . $row['part_number'] . ' / Die ' . $row['die_number'] . ' - Ends ' .date("n/j/Y g:ia",strtotime($row['sched_endtime']));

              if($order_id) {

                //checkEquipOverlap(json_decode($profile),$row);

              }

              $j = 0;
              while ($j < $hrs) {
                if($week) {
                  if($week < 10) {
                    $w = '0'.$week;
                  } else {
                    $w = $week;
                  }
                  $month = date("m",strtotime("2011-W$w-1"));
                }
                $disp_date = date("Y-m-d H:i:00", mktime($j, 0, 0, $month, $d->format("j"), $year));
                $hr = date("g:00a", mktime($j, 0, 0, $month, $d->format("j"), $year));

                $hourcheck = mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year);
                $orders = '';
                $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $orders .= $row['sa_order_id'].',';
                  }
                }

                $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:' . (100/(sizeof($lines)+1)) . '%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                $j++;
              }
              $calendar .= '<div class="sched-line" style="float:right;height:' . (100/(sizeof($lines)+1)) . '%;' . @$border . 'background:' . $GLOBALS['linecolors'][$k] . ';width:' . (100 - $hrs / 24 * 100) . '%;" data-toggle="tooltip" data-placement="bottom" title="' . $title . '">
                <div style="position:absolute;white-space: nowrap;z-index: 10;padding-left:10px;line-height:200%;"><a href="' . $GLOBALS['base_url'] . 'schedule/view/' . $row['sched_id'] . '" >' . $title . '</a></div></div>';

            }

            // started before today, ends after today
            // color full box
            $q = "SELECT * FROM schedule JOIN orders ON order_id = sched_order_id JOIN parts ON part_id = order_part_id JOIN quotes ON quote_id = part_quote_id JOIN dies ON die_id = quote_die_id WHERE sched_line_id = {$v['line_id']} AND sched_starttime < '$curr' AND sched_endtime >= '$tomorr'";
            $r = mysqli_query($conn,$q);
// if this is the beginning of the week, show order details
            if(mysqli_num_rows($r)>0) {
              $row = mysqli_fetch_assoc($r);

              $today = 1;
              $details = '';
              if($i==1) {
                $details = '<div style="position:absolute;white-space: nowrap;z-index: 10;padding-left:10px;line-height:200%;"><a href="' . $GLOBALS['base_url'] . 'schedule/view/' . $row['sched_id'] . '">Part ' . $row['part_number'] . ' / Die ' . $row['die_number'] . ' - Ends ' .date("n/j/Y g:ia",strtotime($row['sched_endtime'])) . '</a></div>';
              }
              $calendar .= '<div class="sched-line" style="height:' . (100/(sizeof($lines)+1)) . '%;' . @$border . 'background:' . $GLOBALS['linecolors'][$k] . ';">' . @$details . '&nbsp;</div>';
            }


            // started before today, ends today
            // color up to end time
            $q = "SELECT * FROM schedule JOIN orders ON order_id = sched_order_id WHERE sched_line_id = {$v['line_id']} AND sched_starttime < '$curr' AND sched_endtime BETWEEN '$curr' AND '$tomorr'";
            $r = mysqli_query($conn,$q);

            if(mysqli_num_rows($r)>0) {
              $today = 1;
              // get percentage of time from 00:00 to end time for width
              $row = mysqli_fetch_assoc($r);
              $datetime1 = date_create($row['sched_endtime']);
              $datetime2 = date_create($curr);
              
              $interval = date_diff($datetime2, $datetime1);
              
              $hrs = $interval->format("%h");

              $emptyhrs = $hrs;
              $calendar .= '<div class="sched-line" style="height:' . (100/(sizeof($lines)+1)) . '%;' . @$border . 'background:' . $GLOBALS['linecolors'][$k] . ';width:' . ($hrs / 24 * 100) . '%;">&nbsp;</div>';
              while ($emptyhrs < 24) {
                if($week) {
                  if($week < 10) {
                    $w = '0'.$week;
                  } else {
                    $w = $week;
                  }
                  $month = date("m",strtotime("2011-W$w-1"));
                }
                $disp_date = date("Y-m-d H:i:00", mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year));
                $hr = date("g:00a", mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year));
                $hourcheck = mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year);
                $orders = '';
                $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $orders .= $row['sa_order_id'].',';
                  }
                }

                $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:' . (100/(sizeof($lines)+1)) . '%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';

                $emptyhrs++;
              }
            }

// only add empty slots if it's later than right now.

            if(@$today < 1) {
              $emptyhrs = 0;
              $calendar .= '<div class="emptyholder" style="width:100%;height:' . (100/(sizeof($lines)+1)) . '%">';
              while ($emptyhrs < 24) {
                if($week) {
                  if($week < 10) {
                    $w = '0'.$week;
                  } else {
                    $w = $week;
                  }
                  $month = date("m",strtotime("2011-W$w-1"));
                }
                $hr = date("g:00a", mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year));
                $disp_date = date("Y-m-d H:i:00", mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year));
                $hourcheck = mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year);
                if(strtotime($disp_date) >= strtotime(date('Y-m-d H:i'))) {
                  $orders = '';
                  $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      $orders .= $row['sa_order_id'].',';
                    }
                  }
                  $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                } else {
                  $calendar .= '<div class="sched-line" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                }
                $emptyhrs++;
              }
              $calendar .= '</div>';
            }
*/
            $calendar .= '</div>';

          }
        } else {
          /* display projects due this day */
          $q = "SELECT *
            FROM wp_quotes
            JOIN wp_projects ON wpp_wpq_id = wpq_id
            WHERE wpq_deliverydate = '".$d->format("Y")."-".$d->format("n")."-" . $d->format("j") . "'";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $title = $row['wpq_name'];
              $calendar .= '<span data-toggle="tooltip" title="' . $title . '" class="cal-projectdue"><a href="' . $GLOBALS['base_url'] . 'wall-protex/projects/view/' . $row['wpp_id'] .'" target="_blank">Proj ' . $row['wpp_id'] . ' - ' . $title.'</a></span>';
            }
          }


          /* display user actions due this day */
          $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
            FROM wp_leads_actions 
            JOIN wp_leads_action_types ON action_id = la_action_id
            LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
            JOIN users ON user_id = la_updatedby
            WHERE la_user_id = {$_SESSION['user']['user_id']}
            AND la_actiondate = '".$d->format("Y")."-".$d->format("n")."-" . $d->format("j") . "'
            AND la_deletedate IS NULL
            ORDER BY la_completedate, la_actiondate";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $title = $row['action_title'] . ' - ';
              if($row['leads_title']!='') {
                $title .= $row['leads_title'];
              } else {
                $title .= $row['la_note'];
              }
              $markcompletecal = 'markcompletecal';
              if(nullDate($row['la_completedate'],'n/j/y','')!='') {
                $markcompletecal = 'completedcal';
              } 
              $calendar .= '<span data=\'' . json_encode($row) . '\' data-toggle="tooltip" title="' . $title . '" data-target="#actions" class="' . $markcompletecal . '">&bull; ' . $row['action_title'].'</span><br>';
            }
          }
          
        }

        $calendar .= '</td>';
        $i++;
      }

      $calendar.= '</tr>';
      $calendar.= '</table>';










    } elseif($view=="month") {
      $targ_year=$targprev_year=$targnext_year=$year;
      $title_mo=$month;
      if($month==1) {
        $prev_mo = 12;
        $targprev_year = ($year-1);
        $title_mo = 1;
      } else {
        $prev_mo = ($month-1);
      }
      if($month+1>12) {
        $next_mo = 1;
        $targnext_year = ($year+1);
      } else {
        $next_mo = ($month+1);
      }

      /* draw table */
      $calendar = '<div class="row no-gutters col-12 my-3">
        <a class="prev col-4" data-month="'. $prev_mo. '" data-year="'. $targprev_year. '" data-type="month" data-week="0" data-caltype="' . @$type . '" data-order="' . @$order_id . '" href="'.$GLOBALS['base_url'].'schedule/?type=month&year='.$targprev_year.'&month='.$prev_mo.'">&larr;</a>
        <div class="col-4 text-center">
          <h3 class="mb-0">' . $months[($title_mo-1)] . ' ' . $targ_year . '</h3>
          <a class="d-block small" href="'.$GLOBALS['base_url'].'schedule/?type=year&year='.date("Y").'&month='.date("n").'">Go To Current Month</a>
        </div>
        <a class="next col-4" data-month="'. $next_mo. '" data-year="'. $targnext_year. '" data-type="month" data-week="0" data-caltype="' . @$type . '" data-order="' . @$order_id . '" href="'.$GLOBALS['base_url'].'schedule/?type=month&year='.$targnext_year.'&month='.$next_mo.'">&rarr;</a>
        </div>';
      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar calendar-month" style="overflow:hidden;">';

      /* table headings */
      $calendar.= '<tr class="calendar-row">';
      if($type=="schedule") {
        $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL AND line_display > 0 ORDER BY line_name ";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $lines = array();
          while($row = mysqli_fetch_assoc($r)) {
            $lines[] = $row;
          }
        }
        $calendar .= '<td class="calendar-day-head" style="width:4%;">Lines</td>';
      }



      $calendar .= '<td class="calendar-day-head" style="width:4%;">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';




      /* days and weeks vars now ... */
      $running_day = date('w',mktime(0,0,0,$month,1,$year));
      $days_in_month = date('t',mktime(0,0,0,$month,1,$year));
      $days_in_this_week = 1;
      $day_counter = 0;
      $dates_array = array();

      /* row for week one */
      $calendar.= '<tr class="calendar-row">';


      if($type=="schedule") {
        $extratd = 'calendar-day-sched';
        $calendar .= '<td class="calendar-day calendar-week calendar-day-sched">';
        foreach ($lines as $k => $v) {
          $calendar .= '<div class="sched-line-title line-'.$k.'" style="border-left:1px #ccc solid;height:' . (100/sizeof($lines)-1) . '%;">' . $v['line_name'] . '</div>';
        }
        $calendar .= '</td>';
      }

      /* print "blank" days until the first of the current week */
      for($x = 0; $x < $running_day; $x++):
        $calendar.= '<td class="calendar-day-np"> </td>';
        $days_in_this_week++;
      endfor;

      $orders = array();
      $q = "SELECT * 
        FROM schedule 
        JOIN orders ON order_id = sched_order_id
        JOIN parts ON part_id = order_part_id
        JOIN quotes ON quote_id = part_quote_id
        JOIN clients ON client_id = quote_client_id
        JOIN dies ON die_id = quote_die_id
        WHERE sched_starttime BETWEEN '$year-$month-01' AND '$year-$month-$days_in_month 23:59:59' 
          OR sched_endtime BETWEEN '$year-$month-01' AND '$year-$month-$days_in_month 23:59:59'";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rrow = mysqli_fetch_assoc($r)) {
          $orders[] = $rrow; 
        }
      }
//echo $q;
      /* keep going with days.... */
      for($list_day = 1; $list_day <= $days_in_month; $list_day++):
        $today = $yesterday = '';
        $d = new DateTime();
        $d2 = date('Y-m-d',mktime(0,0,0,$month,$list_day,$year));

        $d->setISODate($year, date("W",strtotime($d2)), $list_day);



        if($year == $curr_yr && $month == $curr_mo && $list_day < $curr_day) {
          $yesterday = 'yesterday';
        }
        if($year == $curr_yr && $month == $curr_mo && $list_day == $curr_day) {
          $today = 'today';
        }


        if($running_day==0) {
          $s = 'calendar-sunday';
        } else {
          $s = '';
        }
        $calendar.= '<td class="calendar-day calendar-month ' . @$yesterday . ' ' . @$today . ' ' . @$extratd . ' ' . $s . '">';

        /* add in the day number */
        $calendar.= '<div class="day-number">'.$list_day.'</div>';



        if($type=="schedule" && $running_day > 0) {
          foreach ($lines as $k => $v) {
            $today = 0;

            $curr = $d2;
            $tomorr = date('Y-m-d H:i:s', strtotime($curr . ' +1 day'));

            $past = '';

            if(strtotime($tomorr) < time()) {
              $past = 'no-drop';
            }

            $calendar .= '<div class="emptyholder '.$past.'" style="width:100%;height:' . (100/(sizeof($lines))) . '%" data-line="'.$v['line_id'].'" data-date="'.$d2.'">';

            // see if there are any scheduled order that begins, end or span today
            $activity = false;
//print_r($orders);
            foreach ($orders as $key => $value) {
              $title = 'Part: '.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'];
              //$disp_title = '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" target="_blank">'.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].'</a>';
              $disp_title = ''.htmlspecialchars($value['part_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].'';
              $disp_title = ''.htmlspecialchars($value['die_number'], ENT_QUOTES, 'UTF-8') . ' - '.$value['client_customername'].' - '.$value['part_number'];

              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_endtime']) >= strtotime($curr) && strtotime($value['sched_endtime']) <= strtotime($tomorr) && 
                  strtotime($value['sched_starttime']) >= strtotime($curr) && strtotime($value['sched_starttime']) < strtotime($tomorr)) { // starts AND ends today
                $activity = true;
                $end = date('H',strtotime($value['sched_endtime'])); 
                $start = date('H',strtotime($value['sched_starttime']));
                if($end < 1) {
                  $end = 24;
                }
                $w = ($end-$start)/24*100;
                $l = 100-(24 - $start)/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" data-toggle="modal" data-target="#scheduleModal" class="d-block order-line line-'.$k.'" style="width:'.$w.'%;position:absolute;left:'.$l.'%;border-right: 1px solid #fff;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$start.'" data-end="'.$end.'" data-start-full="'.$value['sched_starttime'].'" data-end-full="'.$value['sched_endtime'].'" data-type="start/end">'.$disp_title.'</a>';
              }

              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_starttime']) >= strtotime($curr) && strtotime($value['sched_starttime']) < strtotime($tomorr) && strtotime($value['sched_endtime']) > strtotime($tomorr)) { // starts today, ends in future
                $activity = true;
                $hr = date('H',strtotime($value['sched_starttime']));
                $w = (24-$hr)/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" data-toggle="modal" data-target="#scheduleModal" class="d-block order-line order-sched line-'.$k.'" style="width:'.$w.'%;position:absolute;right:0;z-index:10;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$hr.'" data-start-full="'.$value['sched_starttime'].'" data-end-full="'.$value['sched_endtime'].'" data-type="start today">'.$disp_title.'</a>';
              }

              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_endtime']) >= strtotime($curr) && strtotime($value['sched_endtime']) <= strtotime($tomorr) && strtotime($value['sched_starttime']) < strtotime($curr)) { // ends today, started in past
                $activity = true;
                $hr = date('H',strtotime($value['sched_endtime'])); 
                $w = $hr/24*100;
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" data-toggle="modal" data-target="#scheduleModal" class="d-block order-line line-'.$k.'" style="width:'.$w.'%;position:absolute;left:0;border-right: 1px solid #fff;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start="'.$hr.'" data-start-full="'.$value['sched_starttime'].'" data-end-full="'.$value['sched_endtime'].'" data-type="ends today"></a>';
              }
              if($value['sched_line_id'] == $v['line_id'] && strtotime($value['sched_starttime']) <= strtotime($curr) && strtotime($value['sched_endtime']) >= strtotime($tomorr)) { // spans today
                $activity = true;
                if($list_day>1) {
                  $disp_title = '';
                }
                $calendar .= '<a href="'.$GLOBALS['base_url'].'orders/view/'.$value['order_id'].'" data-toggle="modal" data-target="#scheduleModal" class="d-block order-line line-'.$k.'" style="width:100%;" data-toggle="tooltip" data-placement="top" title="'.$title.'" data-orderid="'.$value['order_id'].'" data-start="'.$value['sched_starttime'].'" data-start-full="'.$value['sched_starttime'].'" data-end-full="'.$value['sched_endtime'].'" data-type="spans">'.$disp_title.'</a>';
              }
            }



            if(@$today < 1 && !$activity) {
              $emptyhrs = 0;
              $calendar .= '';
            }
            

            $calendar .= '</div>';


          }
        } else { // SCHEDULE STUFF






          /* display projects due this day */
          $q = "SELECT *
            FROM wp_quotes
            JOIN wp_projects ON wpp_wpq_id = wpq_id
            WHERE wpq_deliverydate = '$year-$month-$list_day'";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $title = $row['wpq_name'];
              $calendar .= '<span data-toggle="tooltip" title="' . $title . '" class="cal-projectdue"><a href="' . $GLOBALS['base_url'] . 'wall-protex/projects/view/' . $row['wpp_id'] .'" target="_blank">Proj ' . $row['wpp_id'] . ' - ' . $title.'</a></span>';
            }
          }

          /* display user actions this day */
          $q = "SELECT *, CONCAT(user_first,' ', user_last) AS assigned_by
            FROM wp_leads_actions 
            JOIN wp_leads_action_types ON action_id = la_action_id
            LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
            JOIN users ON user_id = la_updatedby
            WHERE la_user_id = {$_SESSION['user']['user_id']}
            AND la_actiondate = '$year-$month-$list_day'
            AND la_deletedate IS NULL
            ORDER BY la_completedate, la_actiondate";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              $title = $row['action_title'] . ' - ';
              if($row['leads_title']!='') {
                $title .= $row['leads_title'];
              } else {
                $title .= $row['la_note'];
              }
              $markcompletecal = 'markcompletecal';
              if(nullDate($row['la_completedate'],'n/j/y','')!='') {
                $markcompletecal = 'completedcal';
              } 
              $calendar .= '<span data=\'' . json_encode($row) . '\' data-toggle="tooltip" title="' . $title . '" data-target="#actions" class="' . $markcompletecal . '">' . $row['action_title'].'</span><br>';
            }
          }

          $calendar.= str_repeat('<p> </p>',2);
            
          $calendar.= '</td>';
        }
        if($running_day == 6):
          $calendar.= '</tr>';
          if(($day_counter+1) != $days_in_month):
            $calendar.= '<tr class="calendar-row">';

            if($type=="schedule") {
              $extratd = 'calendar-day-sched';
              $calendar .= '<td class="calendar-day calendar-week calendar-day-sched">';
              foreach ($lines as $k => $v) {
                $calendar .= '<div class="sched-line-title line-'.$k.'" style="border-left:1px #ccc solid;height:' . (100/(sizeof($lines)+1)) . '%;">' . $v['line_name'] . '</div>';
              }
              $calendar .= '</td>';
            }

          endif;
          $running_day = -1;
          $days_in_this_week = 0;
        endif;
        $days_in_this_week++; $running_day++; $day_counter++;
      endfor;

      /* finish the rest of the days in the week */
      if($days_in_this_week < 8):
        for($x = 1; $x <= (8 - $days_in_this_week); $x++):
          $calendar.= '<td class="calendar-day-np"> </td>';
        endfor;
      endif;

      /* final row */
      $calendar.= '</tr>';

      /* end the table */
      $calendar.= '</table>';

    } elseif($view=="day") {

      echo '<form method="post" action="./?type=today">
      <input type="hidden" name="edit_daily" value="1">
      <div class="calholder row align-items-start">
      
        <div class="col-12 text-right py-2">';
      if(@$_GET['action']=='edit') {
      ?>
        <a class="btn btn-secondary btn-sm" href="./?type=today">Cancel</a>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      <?php
      } else {
      ?>
        <a class="btn btn-primary btn-sm" href="./?type=today&action=edit">Edit</a>
      <?php
      }
      echo '</div>';
      $q = "SELECT * FROM extrusionlines WHERE line_display > 0 ORDER BY line_name";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        $i = 0;
        while($lines = mysqli_fetch_assoc($r)) {
          $bg = $i%2==0?'bg-light':'';
          $q = "SELECT *, (SELECT ls_status FROM linestatus WHERE ls_line_id = sched_line_id ORDER BY ls_id DESC LIMIT 1) AS status, 
              (SELECT group_concat(lsched_name separator ', ') FROM lineschedule WHERE lsched_type_id = 2 AND lsched_line_id = line_id AND NOW() BETWEEN lsched_timein AND lsched_timeout ) AS operators
            FROM extrusionlines 
            LEFT OUTER JOIN schedule ON sched_line_id = line_id AND sched_line_id = {$lines['line_id']} AND sched_endtime > NOW() 
            LEFT OUTER JOIN orders ON order_id = sched_order_id
            LEFT OUTER JOIN parts ON part_id = order_part_id
            LEFT OUTER JOIN quotes ON quote_id = part_quote_id
            LEFT OUTER JOIN dies ON die_id = quote_die_id
            WHERE line_id = {$lines['line_id']}
            ORDER BY sched_starttime";
          $rr = mysqli_query($conn,$q);

          $sched = array();
          if(mysqli_num_rows($rr)>0) {
            $die = '';
            while($row = mysqli_fetch_assoc($rr)) {
              $sched[] = $row;
            }
          }



//print_r($sched);
        ?>
          <div class="col-12 col-md-4 col-lg-3 align-top py-4 px-3 column b-light mb-3 <?php echo $bg;?>">
            <input type="hidden" name="line_id[]" value="<?php echo @$lines['line_id'];?>">
            <h5 class="text-center"><u>Line <?php echo $lines['line_name'];?></u></h5>
            <strong>Status: </strong><?php echo @$sched[0]['status'];?>
            <br><strong>Operator: </strong><?php echo @$sched[0]['operators'];?>
            <br><strong>Priority: </strong><?php if(@$_GET['action']=='edit') { ?><input type="number" name="line_priority[]" class="form-control" placeholder="Priority" style="max-width: 150px;" value="<?= @$sched[0]['line_priority'];?>" min="0" max="15"> <?php } else { echo @$sched[0]['line_priority']; } ?>
            <hr>
            <strong>Die #: <?php echo @$sched[0]['die_number']; ?></strong>
            <div class="small">
              <ul class="pl-3">
                <?php
                  $next = array();
                  foreach ($sched as $k => $v) {
                    if($v['die_number'] == $sched[0]['die_number'] && $v['die_number']!='') {
                      echo '<li>Part # '.$v['part_number'].' | '.$v['order_hours'].' hrs</li>';
                    } else {
                      $next = array($v['die_number'], $v['sched_starttime']);
                      break;
                    }
                  }
                ?>
              </ul>
            </div>
            <hr>
            <strong>Workers:</strong>
            <?php
              $q = "SELECT MAX(lsched_position) AS positions
                FROM lineschedule
                WHERE lsched_line_id = {$lines['line_id']}
                AND (lsched_timein >= '".date("Y-m-d", time())."'
                OR lsched_timeout >= '".date("Y-m-d", time())."')";
//echo $q;
              $rr = mysqli_query($conn,$q);
              $pos = 0;
              if(mysqli_num_rows($rr)>0) {
                while($roww = mysqli_fetch_assoc($rr)) {
                  $pos = $roww['positions'];
                }
              }

              $j = 1;
              while($j <= $pos) {
                $q = "SELECT * 
                  FROM lineschedule
                  LEFT OUTER JOIN linescheduletypes ON type_id = lsched_type_id
                  JOIN operators ON op_id = lsched_op_id
                  WHERE lsched_line_id = {$lines['line_id']}
                  AND (lsched_timein >= '".date("Y-m-d", time())."'
                  OR lsched_timeout >= '".date("Y-m-d", time())."')
                  AND lsched_checkout IS NULL
                  AND lsched_position = '$j'
                  ORDER BY type_name, lsched_timein";
          //echo $q;
                $rsched = mysqli_query($conn,$q);
                if(mysqli_num_rows($rsched)>0) {
              ?>
                <h6>Position <?=$j;?></h6>
                <table class="table table-striped table-bordered table-condensed">
                  <tr><th>Name</th><th>Sched In</th><th>Sched Out</th></tr>
                    <?php
                      while($l_sched = mysqli_fetch_assoc($rsched)) {
                        echo '<tr><td>'.$l_sched['op_first'].' '.$l_sched['op_last'].'</td><td>'.date('g:ia',strtotime($l_sched['lsched_timein'])).'</td><td>'.date('g:ia',strtotime($l_sched['lsched_timeout'])).'</td></tr>';
                      }
                    ?>
                  </table>
                <?php
                }
                $j++;
              
              }
            ?>
            <hr>
            <strong>Notes: </strong><?php if(@$_GET['action']=='edit') { ?><textarea name="line_schedule_notes[]" class="form-control" placeholder="Line <?php echo @$sched[0]['line_name'];?> Notes" style="vertical-align: inherit;display: block;width: 100%;height: 100px;"><?= @$sched[0]['line_schedule_notes'];?></textarea> <?php } else { echo @$sched[0]['line_schedule_notes']; } ?>
            <hr>
            <strong>Next Die Up:</strong><br><?php if(sizeof($next)>0) { ?> #<?php echo @$next[0];?> (<?php echo nullDate(@$next[1], 'n/j/y g:ia');?>) <?php } else { echo 'None Scheduled'; } ?>
          </div>
        <?php
        $i++;
        }
      }
      echo '</div></form>';

    }


    // add job modal?


    /* all done, return result */
    return $calendar;
  }

?>