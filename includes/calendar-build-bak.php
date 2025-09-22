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
      $last_date->setISODate($year, $week,6);
      $calendar = '<div class="prev" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week-1) . '" data-caltype="' . @$type . '" data-order="' . @$order_id . '">&larr;</div><h3>Week of ' . $first_date->format("n/j/Y") . '</h3><div class="next" data-month="'. $month. '" data-year="'. $year. '" data-type="week" data-week="' . ($week+1) . '" data-caltype="' . @$type . '" data-order="' . @$order_id . '">&rarr;</div>';
      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar" style="overflow:hidden;">';
      $calendar.= '<tr class="calendar-row">';

      if($type=="schedule") {
        $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL ORDER BY line_name ";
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

      while ($i < 7) {
        $d = new DateTime();
        $d->setISODate($year, $week,$i);

        $today ='';
        if($d->format("Y") == $curr_yr && $d->format("n") == $curr_mo && $d->format("j") == $curr_day) {
          $today = 'today';
        }
        if($i==0) {
          $s = 'calendar-sunday';
        } else {
          $s = '';
        }
        $calendar.= '<td class="calendar-day calendar-week ' . @$today . ' ' . @$extratd . ' ' . $s . '">';
        /* add in the day number */

        $calendar.= '<div class="day-number">'.$d->format("j").'</div>';

//echo $first_date->format("Y")."-".$first_date->format("n")."-" . $d->format("j") . '<br>';

        if($type=="schedule" && $i > 0) {
          foreach ($lines as $k => $v) {
            $today = 0;

            $curr = $d->format("Y-m-d");
            $tomorr = date('Y-m-d H:i:s', strtotime($curr . ' +1 day'));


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
echo 'here';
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
      $calendar = '<div class="prev" data-month="'. $prev_mo. '" data-year="'. $targprev_year. '" data-type="month" data-week="0" data-caltype="' . @$type . '" data-order="' . @$order_id . '">&larr;</div><h3>' . $months[($title_mo-1)] . ' ' . $targ_year . '</h3><div class="next" data-month="'. $next_mo. '" data-year="'. $targnext_year. '" data-type="month" data-week="0" data-caltype="' . @$type . '" data-order="' . @$order_id . '">&rarr;</div>';
      $calendar .= '<table cellpadding="0" cellspacing="0" class="calendar calendar-month" style="overflow:hidden;">';

      /* table headings */
      $calendar.= '<tr class="calendar-row">';
      if($type=="schedule") {
        $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL ORDER BY line_name ";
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
          $calendar .= '<div class="sched-line-title" style="border-left:1px #ccc solid;height:' . (100/sizeof($lines)-1) . '%;background:' . $GLOBALS['linecolors'][$k] . ';">' . $v['line_name'] . '</div>';
        }
        $calendar .= '</td>';
      }

      /* print "blank" days until the first of the current week */
      for($x = 0; $x < $running_day; $x++):
        $calendar.= '<td class="calendar-day-np"> </td>';
        $days_in_this_week++;
      endfor;

      /* keep going with days.... */
      for($list_day = 1; $list_day <= $days_in_month; $list_day++):
        $today ='';
        $d = new DateTime();
//        $d2 = new DateTime();
//        $d->setISODate($year, $week, $running_day);
        $d2 = date('Y-m-d',mktime(0,0,0,$month,$list_day,$year));

        $d->setISODate($year, date("W",strtotime($d2)), $list_day);

        if($year == $curr_yr && $month == $curr_mo && $list_day == $curr_day) {
          $today = 'today';
        }


        if($running_day==0) {
          $s = 'calendar-sunday';
        } else {
          $s = '';
        }
        $calendar.= '<td class="calendar-day calendar-month ' . @$today . ' ' . @$extratd . ' ' . $s . '">';

        /* add in the day number */
        $calendar.= '<div class="day-number">'.$list_day.'</div>';




        if($type=="schedule" && $running_day > 0) {
          foreach ($lines as $k => $v) {
            $today = 0;

            $curr = $d2;
            $tomorr = date('Y-m-d H:i:s', strtotime($curr . ' +1 day'));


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
                $conflict = checkEquipOverlap(json_decode($profile),$row, $conn);
                if($conflict!='') {
                  $title = 'Part ' . $row['part_number'] .' - '.$conflict;
                }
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
                $disp_date = date("Y-m-d H:i:00", mktime($j, 0, 0, $month, date("j",strtotime($d2)), $year));
                $hr = date("g:00a", mktime($j, 0, 0, $month, date("j",strtotime($d2)), $year));
                $hourcheck = mktime($emptyhrs, 0, 0, $month, $d->format("j"), $year);
                $orders = '';
                $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $orders .= $row['sa_order_id'].',';
                  }
                  $orders = substr($orders, 0, strlen($orders)-1);
                }

                if($row['sched_id']!='') {
                  $q = "SELECT * FROM schedule WHERE sched_starttime < '$disp_date' AND sched_endtime >= '$disp_date' AND sched_id <> {$row['sched_id']}";
                  $rrr = mysqli_query($conn,$q);
                  $num = mysqli_num_rows($rrr);
                } else {
                  $num = 0;
                }
//echo $q.'<br>';
                if($num==0) {
                  if(strtotime($disp_date) >= strtotime(date('Y-m-d H:i'))) {
                    if(@$order_id==$orders) {
                      $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                    } else {                  
                      $calendar .= '<div class="sched-line" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                    }
                  } else {
                    $calendar .= '<div class="sched-line" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                  }
                }

                $j++;
              }

              $calendar .= '<div class="sched-line" style="float:right;height:' . (100/(sizeof($lines)+1)) . '%;' . @$border . 'background:' . $GLOBALS['linecolors'][$k] . ';width:' . (100 - $hrs / 24 * 100) . '%;" data-toggle="tooltip" data-placement="bottom" title="' . $title . '">
                <div style="position:absolute;white-space: nowrap;z-index: 10;padding-left:10px;line-height:200%;"><a href="' . $GLOBALS['base_url'] . 'schedule/view/' . $row['sched_id'] . '" >' . $title . '</a></div></div>';

            }

            // started before today, ends after today
            // color full box
            $q = "SELECT * FROM schedule JOIN orders ON order_id = sched_order_id JOIN parts ON part_id = order_part_id JOIN quotes ON quote_id = part_quote_id JOIN dies ON die_id = quote_die_id WHERE sched_line_id = {$v['line_id']} AND sched_starttime < '$curr' AND sched_endtime > '$tomorr'";
            $r = mysqli_query($conn,$q);
// if this is the beginning of the week, show order details
            if(mysqli_num_rows($r)>0) {
              $row = mysqli_fetch_assoc($r);

              $today = 1;
              $details = '';
              if($running_day==1) {

                $title = 'Part ' . $row['part_number'] . ' / Die ' . $row['die_number'] . ' - Ends ' .date("n/j/Y g:ia",strtotime($row['sched_endtime']));

                if($order_id) {
                  $conflict = checkEquipOverlap(json_decode($profile),$row, $conn);
                  if($conflict!='') {
                    $title = 'Part ' . $row['part_number'] .' - '.$conflict;
                  }
                }

                $details = '<div style="position:absolute;white-space: nowrap;z-index: 10;padding-left:10px;line-height:200%;"><a href="' . $GLOBALS['base_url'] . 'schedule/view/' . $row['sched_id'] . '">' . $title . '</a></div>';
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
              $width = 100 / (24 - $emptyhrs);
              $calendar .= '<div class="emptyholder" style="width:' . (100 - ($hrs / 24 * 100)) . '%;height:' . (100/(sizeof($lines)+1)) . '%">';
              while ($emptyhrs < 24) {
                if($week) {
                  if($week < 10) {
                    $w = '0'.$week;
                  } else {
                    $w = $week;
                  }
                  $month = date("m",strtotime("2011-W$w-1"));
                }
                $disp_date = date("Y-m-d H:i:00", mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year));
                $hr = date("g:00a", mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year));

                $hourcheck = mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year);
                $orders = '';
                $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $orders .= $row['sa_order_id'].',';
                  }
                }


                if($row['sched_id']!='') {
                  $q = "SELECT * FROM schedule WHERE sched_starttime <= '$disp_date' AND sched_endtime > '$disp_date' AND sched_id <> {$row['sched_id']}";
                  $rrr = mysqli_query($conn,$q);
                  $num = mysqli_num_rows($rrr);
                } else {
                  $num = 0;
                }
//echo $q.'<br>';
                if($num==0) {
                  if(strtotime($disp_date) >= strtotime(date('Y-m-d H:i'))) {
//echo $order_id.','.$orders.'<br>';
                    if($order_id == $orders) {
                      $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . $width . '%;"><span class="details">' . $hr. '</span></div>';
                    } else {
                      $calendar .= '<div class="sched-line" data-hour = "' . $hourcheck . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . $width . '%;"><span class="details">' . $hr. '</span></div>';
                    }

                  } else {
                    $calendar .= '<div class="sched-line" data-hour = "' . $hourcheck . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . $width . '%;"><span class="details">' . $hr. '</span></div>';
                  }
                }

                $emptyhrs++;
              }
              $calendar .= '</div>';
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
                $hr = date("g:00a", mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year));
                $disp_date = date("Y-m-d H:i:00", mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year));

                $hourcheck = mktime($emptyhrs, 0, 0, $month, date("j",strtotime($d2)), $year);
                $orders = '';
                $q = "SELECT * FROM scheduleavailable WHERE sa_hours LIKE '%$hourcheck%' AND sa_lines LIKE '%{$v['line_id']}%'";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $orders .= $row['sa_order_id'].',';
                  }
                  $orders = substr($orders, 0, strlen($orders)-1);
                }

                if(strtotime($disp_date) >= strtotime(date('Y-m-d H:i'))) {
//echo $order_id.','.$orders.'<br>';
                  if($order_id == $orders) {
                    $calendar .= '<div class="sched-line sched-line-empty" data-hour = "' . $hourcheck . '" data-available="' . $orders . '" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                  } else {
                    $calendar .= '<div class="sched-line" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                  }
                } else {
                  $calendar .= '<div class="sched-line" data-date="' . $disp_date . '" data-line="' . $v['line_id'] . '" style="height:100%;width:' . (100/24) . '%;"><span class="details">' . $hr. '</span></div>';
                }
                $emptyhrs++;
              }
              $calendar .= '</div>';
            }


          }
        } else {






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
                $calendar .= '<div class="sched-line-title" style="border-left:1px #ccc solid;height:' . (100/(sizeof($lines)+1)) . '%;background:' . $GLOBALS['linecolors'][$k] . ';">' . $v['line_name'] . '</div>';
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

    }

    /* all done, return result */
    return $calendar;
  }

?>