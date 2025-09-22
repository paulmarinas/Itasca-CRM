<?php
  function draw_calendar($week,$year,$conn,$weeks=2,$view="week",$type="",$order_id=false,$month="") {
    $today = new DateTime();

    $curr_mo = date("n");
    $curr_yr = date("Y");
    $curr_day = date("j");

    $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
    $headings = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
    $days = array(array('Mon',.1416),array('Tues',.20),array('Wed',.20),array('Thurs',.20),array('Fri',.20),array('Sat',.0583));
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


    if($view=='week' && $type == 'schedule') {
      /*
        X get total # of weeks
        X foreach week, get start date (Mon 7a) and end (Sat 12a?)
          X query db for jobs ending and starting during that period
          X foreach line, print out width of time
            X consult db items to see which go on current line
            X get number of operating hours and build item width
            X add in spacers between each job (use 2px width for no time between)
            X get offsets/spacer width for gaps in line
            X display start/end times?
              X each spacer can be stretch or shrunk to spread out jobs
        X on re-size, run all subsequent items through a processor to adjust times
        X on sort, run all subsequent items through a processor to adjust times
        - fix Now?
        X fix calc end time over weekend
        X add times?
        - navigate weeks/months
        X clean up errors/old code
        X when job goes beyond end time cut hours length
        X when resizing, extend jobs over the weekend visually
        X when pulling forward, maintain the gaps between jobs
        X drag second before first is deleting one??

      */

      $total_hours = 24*4 + 17 + 7;   // 4 full days + 17 hours Monday + 7 hours Saturday
      $i = 0;

      while($i < $weeks) {
        $first_date = new DateTime();
        $last_date = new DateTime();
        $first_date->setISODate($year, $week+$i, 1);
        $last_date->setISODate($year, $week+$i,7);

        $first_hour = new DateTime();
        $last_hour = new DateTime();
        $first_hour->setISODate($year, $week+$i, 1);
        $last_hour->setISODate($year, $week+$i,6);

        $q = "SELECT * 
          FROM schedule
          JOIN orders ON order_id = sched_order_id
          JOIN parts ON part_id = order_part_id
          JOIN quotes ON quote_id = part_quote_id
          JOIN dies ON die_id = quote_die_id
          JOIN clients ON client_id = quote_client_id

          WHERE (sched_starttime BETWEEN '".$first_date->format("Y-m-d 07:00:00")."' AND '".$last_date->format("Y-m-d 07:00:00")."' 
            OR sched_endtime BETWEEN '".$first_date->format("Y-m-d 07:00:00")."' AND '".$last_date->format("Y-m-d 07:00:00")."'
            OR sched_starttime <= '".$first_date->format("Y-m-d 07:00:00")."' AND sched_endtime > '".$last_date->format("Y-m-d 07:00:00")."')
            ORDER BY sched_line_id, sched_starttime";
        $r = mysqli_query($conn,$q);
//echo $q;
        $jobs = array();
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
            $jobs[] = $row;
          }
        }
/*echo '<pre>';
print_r($jobs);
echo '</pre>';
*/
        // build vertical list of lines
        $q = "SELECT * FROM extrusionlines WHERE line_deletedate IS NULL AND line_display > 0 ORDER BY line_name ";
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          $lines = array();
          while($row = mysqli_fetch_assoc($r)) {
            $lines[] = $row;
          }
        }
        ?>
        <div class="row" style="background: #f9f9f9;">
          <div class="col b-light flex-grow-0 text-nowrap text-center  px-1" style="min-width: 130px;">Lines</div>
        <?php
        $this_day = $first_date;
        foreach ($days as $k => $day) { 
        ?>
          <div class="col b-light px-1 text-nowrap" style="width:calc((100% - 130px) * <?=$day[1];?>);max-width:calc((100% - 130px) * <?=$day[1];?>);"><?=$day[0];?> <div class="ml-auto float-right d-inline-block"><?=$this_day->format("n/j");?></div></div>
        <?php
          $this_day->modify("+1 day");
        }
        ?>
        </div>

        <div class="row" style="background: #f9f9f9;">
          <div class="col b-light flex-grow-0 text-nowrap text-center  px-1" style="min-width: 130px;"></div>
        <?php
        // build out each day of the week - top row
        $this_day = $first_date;
        foreach ($days as $k => $day) { 
        ?>
          <div class="col b-light px-1 text-nowrap p-relative" style="width:calc((100% - 130px) * <?=$day[1];?>);max-width:calc((100% - 130px) * <?=$day[1];?>);">
            <?php
              if($k == 0) {
            ?>
                <div class="p-relative small" style="height: 18px;">
                  <div class="small" style="left:0%;position: absolute;">7a</div>
                  <div class="small" style="left:44%;position: absolute;">3p</div>
                  <div class="small" style="right:0%;position: absolute;">11p</div>
                </div>

            <?php
              } elseif($k < 5) {
            ?>
                <div class="p-relative small" style="height: 18px;">
                  <div class="small" style="left:26%;position: absolute;">7a</div>
                  <div class="small" style="left:61%;position: absolute;">3p</div>
                  <div class="small" style="right:0%;position: absolute;">11p</div>
                </div>

            <?php
              } else {
            ?>
                <div class="p-relative small" style="height: 18px;">
                  <div class="small" style="right:0%;position: absolute;">7a</div>
                </div>

            <?php
              }
            ?>
          </div>
        <?php
          $this_day->modify("+1 day");
        }
        ?>
        </div>

        <?php

        foreach ($lines as $k => $line) {
          $bg = $GLOBALS['linecolors'][$k];
          $text = $k > -1?'#fff':'#000';
          $now = $first_hour->format("n/j/y 07:00:00");
          $week_end = $last_hour->format("Y-m-d 07:00:00");
          $week_start = $now;

        ?>
          <div class="row flex-nowrap" data-line="<?=$line['line_id'];?>" style="<?= $k == (sizeof($lines)-1) ? 'border-bottom: 1px solid #eee;':'';?>">
            <div class="col px-0 flex-nowrap row no-gutters p-relative">
              <div class="col flex-grow-0 text-nowrap no-drag text-center px-1 small" style="min-width: 130px;background-color: <?=$bg;?>;color:<?php echo $text;?>"><?=$line['line_name'];?></div>
              <div class="schedule-row flex-grow-1 flex-nowrap schedule-row_<?= $line['line_id'];?> row no-gutters p-relative" data-line="<?= $line['line_id'];?>">
              <!-- <div class="now"></div> -->
              <?php

                $jobs_ct = 0;
                $running_hours = 0;
                foreach ($jobs as $kk => $job) {
                  if($job['sched_line_id'] == $line['line_id']) {
                    $title = 'Part: '.
                      ((isset($job['part_number']) && !is_null($job['part_number']) && !empty($job['part_number'])) ? 
                        htmlspecialchars($job['part_number'], ENT_QUOTES, 'UTF-8') : 
                        ""). 
                      ' / Die '.
                      $job['die_number'].'<br>'.
                      $job['client_customername'].
                      '<br><small>'.
                      date("n/j/y g:ia", strtotime($job['sched_starttime'])).' - '.
                      date("n/j/y g:ia", strtotime($job['sched_endtime'])).'</small>';
//echo $now;
                    $hrs = (strtotime($job['sched_starttime']) - strtotime($now))/60/60;

                    $width = $hrs/120*100;
                    //$job_hours = $job['sched_setup']>0?$job['order_hours']+$job['quote_setup']:$job['order_hours'];
                    $job_hours = (strtotime($job['sched_endtime']) - strtotime($job['sched_starttime']))/60/60;
                    if($jobs_ct == 0) { // this first logic only applies to the first job of the week
                      if(strtotime($job['sched_starttime']) >= strtotime($week_start)) { // if starts sometime at or after 7a : add length of spacer
                        echo '<div class="spacer no-drag" style="width:'.$width.'%;" data-hours="'.$hrs.'" data-start="'.date("n/j/y g:ia", strtotime($now)).'" data-end="'.date("n/j/y g:ia", strtotime($now)).'" data-end_string="'.strtotime($now).'"></div>';
                      } else {  // this job began before 7a Monday
                        $hrs = (strtotime($job['sched_endtime']) - strtotime($now))/60 / 60;
                        $width = $hrs/120*100;
                        $job_hours = $job['sched_setup']>0?ceil($job['order_hours']+$job['quote_setup']-($job['order_hours']+$job['quote_setup']-$hrs)):ceil($job['order_hours']-($job['order_hours']-$hrs));
                        $running_hours = $running_hours + $job_hours;
                        //echo $job_hours;
                      }

                    } else { // if it's the second job+.... just increment hours and gaps?
                      $running_hours = $running_hours + $hrs;
                      echo '<div class="spacer no-drag" 
                          style="width:'.$width.'%;" 
                          data-hours="'.$hrs.'" 
                          data-start="'.$job['sched_starttime'].'" 
                          data-end="'.$job['sched_starttime'].'" 
                          data-end_string="'.strtotime($job['sched_starttime']).'" 
                          title="Line Idle <br><small>'.date("n/j/y g:ia", strtotime($now)).' - '.date("n/j/y g:ia", strtotime($job['sched_starttime'])).'</small>" 
                          data-html="true" 
                          data-toggle="tooltip" 
                          data-placement="bottom" >
                        </div>';
                    }
                    $running_hours = $running_hours + $job_hours;
//echo $running_hours;
/*
                    if($running_hours > $total_hours && strtotime($job['sched_starttime']) > strtotime($week_start)) {  
                      $job_hours = $total_hours - ($running_hours - $job_hours);
                    } else
*/

/*
  - if starts before week_start
    - if ends after week_end
      - full width
    - else
      - end - week_start
  - else if ends after week_end
    - week_end - start

*/
                    if(strtotime($job['sched_starttime']) < strtotime($week_start)) {
                      if(strtotime($job['sched_endtime']) > strtotime($week_end)) {
                        $job_hours = $total_hours;
                      } else {
                        $job_hours = (strtotime($job['sched_endtime']) - strtotime($week_start))/60/60;
                      }
                    } elseif(strtotime($job['sched_endtime']) > strtotime($week_end)) {
                      $job_hours = (strtotime($week_end) - strtotime($job['sched_starttime']))/60/60;
//$title = $job_hours.'--'.$title;
                    }
/*
                    if(strtotime($job['sched_starttime']) < strtotime($week_start) && strtotime($job['sched_endtime']) < strtotime($week_end)) {
                      $job_hours = (strtotime($job['sched_endtime']) - strtotime($week_start))/60/60;
                    } elseif(strtotime($job['sched_endtime']) > strtotime($week_end) && strtotime($job['sched_starttime']) < strtotime($week_start)) {
                      $job_hours = $total_hours;
                    }
*/
                    $font = ceil($job_hours) < 2 ? '7px' : '1rem';
                    $b_right = '1px solid #ddd';
                    if(array_key_exists($kk+1,$jobs) && $job['die_number'] != $jobs[$kk+1]['die_number'] && $job['sched_line_id'] == $jobs[$kk+1]['sched_line_id']) {
                      $b_right = '2px solid red';
                    }
                    $gray = '';
                    if($job['sched_complete'] > 0) {
                      $gray = 'filter: grayscale(0.70);';
                    }
                    echo '<div class="text-nowrap order-line small" 
                        style="overflow:hidden;background-color:'.$bg.';color:'.$text.';width:calc(100% * '.(ceil($job_hours)/120).');border-right:'.$b_right.';font-size:'.$font.';'.$gray.'" 
                        title="'.$title.'" 
                        data-html="true" 
                        data-toggle="tooltip" 
                        data-placement="bottom" 
                        data-customer="'.$job['client_customername'].'" 
                        data-part="'.$job['part_number'].'" 
                        data-schedid="'.$job['sched_id'].'" 
                        data-orderid="'.$job['sched_order_id'].'" 
                        data-hours="'.ceil($job_hours).'" 
                        data-start="'.$job['sched_starttime'].'" 
                        data-end="'.$job['sched_endtime'].'"
                        data-start_string="'.strtotime($job['sched_starttime']).'" 
                        data-end_string="'.strtotime($job['sched_endtime']).'" 
                        >'.$job['client_customername'].'
                      </div>';
                    $now = $job['sched_endtime'];
                  } else {
                    if($jobs_ct == 0) {  // add a spacer if no jobs found
                     echo '<div class="spacer no-drag" style="width:0px;" data-start="'.date("n/j/y g:ia", strtotime($now)).'" data-end="'.date("n/j/y g:ia", strtotime($now)).'" data-end_string="'.strtotime($now).'"></div>';
                    }
                  }
                  $jobs_ct++;

                }
                if(sizeof($jobs)==0) {
                  echo '<div class="spacer no-drag" style="width:0px;" data-start="'.date("n/j/y g:ia", strtotime($now)).'" data-end="'.date("n/j/y g:ia", strtotime($now)).'" data-end_string="'.strtotime($now).'"></div>';
                }
              ?>
            </div>
            </div>
          </div>

        <?php
        }


        $i++;
      }

    }



    if($type=="action") {

      $first_date = new DateTime();
      $last_date = new DateTime();

      $days = ($weeks * 7);

      $first_date->setISODate($year, $week,0);
      $last_date->setISODate($year, $week, $days);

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

      $calendar .= '<td class="calendar-day-head" style="width:4%;">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';
      $calendar.= '<tr class="calendar-row">';
      $i = 0;





      while ($i < $days) {

        if($i%7 == 0) {
          $calendar.= '</tr j>';
        }
        if($i%7==0) {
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
        if($i==0 || $i%7==0) {
          $s = 'calendar-sunday';
        } else {
          $s = '';
        }
        $calendar.= '<td class="calendar-day calendar-week ' . @$today . ' ' . @$extratd . ' ' . $s . '">';
        /* add in the day number */

        $calendar.= '<div class="day-number">'.$d->format("j").'</div>';

//echo $first_date->format("Y")."-".$first_date->format("n")."-" . $d->format("j") . '<br>';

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

    if($type != 'schedule') {      
      /* all done, return result */
      return $calendar;
    }
  }

?>