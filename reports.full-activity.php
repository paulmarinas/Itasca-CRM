<?php
  $page='Customer Types';
  include_once('./includes/header.php');

  $closed = @$_GET['term']!='' || (is_array(@$_GET['user_id']) && sizeof(@$_GET['user_id'])>0)?'report-criteria-closed':'';



  if(@$_SESSION['preview']) {
    echo 'prev';
  }
?>

    <div class="row">
      <div class="col-12">
        <div class="report-criteria <?= $closed; ?>">
        <form action="<?=$GLOBALS['base_url'];?>reports/full-activity/" method="GET">
        <div class="boxheader">Generate Full Activity Reports <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
        <?php

          $userstr = '';
          if($_SESSION['user']['user_ut_id']>1) {
            $userstr = " AND user_id = {$_SESSION['user']['user_id']}";
          }
          $q = "SELECT * FROM users WHERE user_deletedate IS NULL $userstr ORDER BY user_first, user_last";
          $r = mysqli_query($conn,$q);

          echo '<div class="rpt-options"><h4><u>Users</u></h4>';
          if(mysqli_num_rows($r)>0) {
            if(mysqli_num_rows($r)>3) {
              $checked = '';

              if(is_array(@$_GET['user_id']) && mysqli_num_rows($r) == sizeof(@$_GET['user_id']) || $_SESSION['user']['user_ut_id']>1) {
                $checked = 'checked';
              }
              echo '<div class="checkbox selectall"><label><input type="checkbox" class="" ' . $checked . '>Select All</label></div>';
            }
            while($row = mysqli_fetch_assoc($r)) {
              $checked = '';
              if(isset($_GET['user_id'])) {
                $checked = in_array($row['user_id'], $_GET['user_id'])?'checked':'';
              }
              if($_SESSION['user']['user_ut_id']>1) {
                $checked = 'checked';
              }

              echo '<div class="checkbox"><label><input type="checkbox" class="" ' . $checked . ' name="user_id[]" value="' . $row['user_id'] . '"> ' . $row['user_first'] . ' ' . $row['user_last'] . '</label></div>';
            }
          }
          echo '</div>';


          echo '<div class="rpt-options"><h4><u>Dates</u></h4>';
            echo '<input type="text" class="form-control input-sm datepicker" name="from" placeholder="From" size=12 value="' . @$_GET['from'] . '" autocomplete="off"> <input type="text" class="form-control input-sm datepicker" name="to" placeholder="To" size=12 value="' . @$_GET['to'] . '" autocomplete="off">';
          echo '</div>';


          echo '<div class="rpt-options"><h4><u>Search</u></h4>';
            echo '<input type="text" class="form-control input-sm" name="term" placeholder="Search" value="' . @$_GET['term'] . '" autocomplete="off">';
          echo '</div>';


/*
          $complete = '';
          if(@$_GET['complete']!='') {
            $complete = 'checked';
          }
          echo '<div class="rpt-options"><h4><u>Completed Only</u></h4>';
            echo '<label><input type="checkbox" class="form-control input-sm" name="complete" value="yes" '.$complete.'> Show only completed actions</label>';
          echo '</div>';
*/

        ?>

        </form>
        </div>
        <?php
          if(@$_GET['term']!='' || (is_array(@$_GET['user_id']) && sizeof(@$_GET['user_id'])>0)) {
            echo '<div class="show-report-criteria">Show Report Criteria &#9660;</div>';
          }
        ?>

        <?php

          if(@$_GET['term']!='' || (is_array(@$_GET['user_id']) && sizeof(@$_GET['user_id'])>0)) {
            $rept = '';

            $head = '<tr>
              <th>Type</th>
              <th>Title</th>
              <th style=\'width:60%;\'>Note</th>
              <th>Completed</th>
              <th>User</th>
              <th>Date</th>
            </tr>';
            $rept .= '<table class="table table-condensed table-striped sort-table match-table"><thead>'.$head.'</thead><tbody>';

            $fromname = $toname = $usernames = $textname = '';
            if(isset($_GET['from']) && $_GET['from']!='') {
              $from = date("Y-m-d",strtotime($_GET['from']));
              $fromname = 'from '.date("Y-m-d",strtotime($_GET['from']));
            } else {
              $fromname = '';
              $from = '1980-01-01';
            }
            if(isset($_GET['to']) && $_GET['to']!='') {
              $to = date("Y-m-d 23:59:59",strtotime($_GET['to']));
              $toname = 'to '.date("Y-m-d",strtotime($_GET['to']));
            } else {
              $toname = 'to today';
              $to = '2050-01-01';
            }
            if(isset($_GET['user_id'])) {
              $user = '';
              foreach (@$_GET['user_id'] as $k => $v) {
                $user .= $v . ',';
                $q = "SELECT * FROM users WHERE user_id = $v";
                $r = mysqli_query($conn,$q);
                $u = mysqli_fetch_assoc($r);
                $usernames .= substr($u['user_first'],0,1).''.$u['user_last'];
              }
              $user = substr($user, 0, strlen($user)-1);
            }
            if($_GET['term']) {
              $textname = ' search '.$_GET['term'];
            }
            if($_SESSION['user']['user_ut_id']>1) {
              $user = $_SESSION['user']['user_id'];
            }


            $q = "SELECT 'wp_leads_notes' AS tbl, ln_id AS id, ln_updatedate AS updatedate
              FROM wp_leads_notes
              WHERE ln_note LIKE '%{$_GET['term']}%'
              AND ln_updatedate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND ln_updatedby IN ($user)";
            }
            $q .= " AND ln_deletedate IS NULL

              UNION ALL

              SELECT 'wp_leads_actions' AS tbl, la_id AS id, la_updatedate AS updatedate
              FROM wp_leads_actions
              WHERE (la_note LIKE '%{$_GET['term']}%'
              OR la_response LIKE '%{$_GET['term']}%')
              AND la_updatedate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND la_updatedby IN ($user)";
            }
            if(@$_GET['complete']=='yes') {
              $q .= " AND la_completedate IS NOT NULL";
            }
            $q .= " AND la_deletedate IS NULL

              UNION ALL

              SELECT 'wp_quotes' AS tbl, wpq_id AS id, wpq_createdate AS updatedate
              FROM wp_quotes
              WHERE wpq_notes LIKE '%{$_GET['term']}%'
              AND wpq_createdate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND wpq_createdby IN ($user)";
            }
            $q .= " AND wpq_deletedate IS NULL

              UNION ALL

              SELECT 'notes' AS tbl, note_id AS id, note_createdate AS updatedate
              FROM notes
              WHERE note_content LIKE '%{$_GET['term']}%'
              AND note_createdate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND note_createdby IN ($user)";
            }
            $q .= " AND note_deletedate IS NULL

              UNION ALL

              SELECT 'clientcontacts' AS tbl, cc_id AS id, cc_updatedate AS updatedate
              FROM clientcontacts
              WHERE (cc_contactname LIKE '%{$_GET['term']}%'
                OR cc_contactemail LIKE '%{$_GET['term']}%'
                OR cc_contactnotes LIKE '%{$_GET['term']}%')
              AND cc_updatedate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND cc_updatedby IN ($user)";
            }
            $q .= " AND cc_deletedate IS NULL
              ORDER BY updatedate DESC";
            $r = mysqli_query($conn,$q);
//echo $q;
            $counts = array();
            $filters = array();
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                if($row['tbl'] == 'wp_leads_notes') {
                  $q = "SELECT * 
                    FROM {$row['tbl']} 
                    JOIN wp_leads ON leads_id = ln_leads_id
                    JOIN users ON user_id = ln_updatedby
                    WHERE ln_note LIKE '%{$_GET['term']}%'
                    AND ln_updatedate BETWEEN '$from' AND '$to'
                    AND ln_id = {$row['id']}";
                  if(@$user!='') {
                    $q .= " AND ln_updatedby IN ($user)";
                  }
                  $q .= " AND ln_deletedate IS NULL";
                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)>0) {
                    while($rrow = mysqli_fetch_assoc($r2)) {
                      if(@$counts['Lead Note'] == '') {
                        $counts['Lead Note'] = 1;
                      } else {
                        $counts['Lead Note'] = $counts['Lead Note']+1;
                      }
                      if(!in_array('Lead Note', $filters)) {
                        $filters[] = 'Lead Note';
                      }
                      $ary[] = array('type'=>'Lead Note', 'title'=> $rrow['leads_title'], 'text' => $rrow['ln_note'], 'user' =>  $rrow['user_first'].' '.$rrow['user_last'], 'date' => date("n/j/Y g:ia",strtotime($rrow['ln_updatedate'])));
                      $text = $rrow['ln_note'];
                      if(@$_GET['term']!='') {
                        $text = str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['ln_note']);
                      }
                      $rept .= '<tr data-type="Lead_Note" class="filter-row"><td>Lead Note</td><td><a href="'.$GLOBALS['base_url'].'wallprotex/leads/view/'.$rrow['ln_leads_id'].'/" target="_blank">'.$rrow['leads_title'].'</a></td><td>'.$text.'</td><td></td><td>'.$rrow['user_first'].' '.$rrow['user_last'].'</td><td>'.date("n/j/Y g:ia",strtotime($rrow['ln_updatedate'])).'</td></tr>';
                    }
                  }
                } elseif ($row['tbl'] == 'wp_leads_actions') {
                  $q = "SELECT * 
                    FROM {$row['tbl']} 
                    LEFT OUTER JOIN wp_leads ON leads_id = la_leads_id
                    LEFT OUTER JOIN clients ON client_id = la_client_id
                    LEFT OUTER JOIN wp_projects ON wpp_id = la_wpp_id
                    LEFT OUTER JOIN wp_quotes ON wpq_id = wpp_wpq_id
                    LEFT OUTER JOIN wp_leads_action_types ON action_id = la_action_id
                    JOIN users ON user_id = la_updatedby
                    WHERE (la_note LIKE '%{$_GET['term']}%'
                    OR la_response LIKE '%{$_GET['term']}%')
                    AND la_updatedate BETWEEN '$from' AND '$to'
                    AND la_id = {$row['id']}";
                  if(@$user!='') {
                    $q .= " AND la_updatedby IN ($user)";
                  }
                  if(@$_GET['complete']=='yes') {
                    $q .= " AND la_completedate IS NOT NULL";
                  }
                  $q .= " AND la_deletedate IS NULL";

                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)>0) {
                    while($rrow = mysqli_fetch_assoc($r2)) {
                      $text = $rrow['la_note'];

                      if(@$_GET['term']!='' && strpos($rrow['la_response'], @$_GET['term'])>-1) {
                        $text .= ' ---- '.$rrow['la_response'];
                      }
                      if(@$_GET['term']!='') {
                        $text = str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['la_note']);
                        if(strpos($rrow['la_response'], @$_GET['term'])>-1) {
                          $text .= ' ---- '.str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['la_response']);
                        }
                      }

                      if($rrow['leads_id']!='') {
                        $url = $GLOBALS['base_url'].'wallprotex/leads/view/'.$rrow['leads_id'];
                        $title = 'Lead: '.$rrow['leads_title'];
                      } elseif($rrow['client_id']!='') {
                        $url = $GLOBALS['base_url'].'customers/view/'.$rrow['client_id'];
                        $title = 'Customer: '.$rrow['client_customername'];
                      } elseif($rrow['wpp_id']!='') {
                        $url = $GLOBALS['base_url'].'wallprotex/projects/view/'.$rrow['wpp_id'];
                        $title = 'Quote: '.$rrow['wpq_name'];
                      }

                      if(@$counts[$rrow['action_title']] == '') {
                        $counts[$rrow['action_title']] = 1;
                      } else {
                        $counts[$rrow['action_title']] = $counts[$rrow['action_title']]+1;
                      }
                      if(!in_array($rrow['action_title'], $filters)) {
                        $filters[] = $rrow['action_title'];
                      }
                      $ary[] = array('type'=>$rrow['action_title'], 'title'=> $title, 'text' => $rrow['la_note'], 'user' =>  $rrow['user_first'].' '.$rrow['user_last'], 'date' => date("n/j/Y g:ia",strtotime($rrow['la_updatedate'])));

                      $rept .= '<tr data-type="'.str_replace(" ", "_", $rrow['action_title']).'" class="filter-row"><td>'.$rrow['action_title'].'</td><td><a href="'.$url.'/" target="_blank">'.$title.'</a></td><td>'.$text.'</td><td>'.nullDate($rrow['la_completedate'],'n/j/Y', 'Not Complete').'</td><td>'.$rrow['user_first'].' '.$rrow['user_last'].'</td><td>'.date("n/j/Y g:ia",strtotime($rrow['la_updatedate'])).'</td></tr>';
                    }
                  }
                } elseif($row['tbl'] == 'wp_quotes') {
                  $q = "SELECT * 
                    FROM {$row['tbl']} 
                    JOIN users ON user_id = wpq_createdby
                    WHERE wpq_notes LIKE '%{$_GET['term']}%'
                    AND wpq_createdate BETWEEN '$from' AND '$to'
                    AND wpq_id = {$row['id']}";
                  if(@$user!='') {
                    $q .= " AND wpq_createdby IN ($user)";
                  }
                  $q .= " AND wpq_deletedate IS NULL";
                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)>0) {
                    while($rrow = mysqli_fetch_assoc($r2)) {
                      if(@$counts['Quotes'] == '') {
                        $counts['Quotes'] = 1;
                      } else {
                        $counts['Quotes'] = $counts['Quotes']+1;
                      }
                      if(!in_array('Lead Note', $filters)) {
                        $filters[] = 'Quotes';
                      }
                      $ary[] = array('type'=>'Quotes', 'title'=> $rrow['wpq_name'], 'text' => $rrow['wpq_notes'], 'user' =>  $rrow['user_first'].' '.$rrow['user_last'], 'date' => date("n/j/Y g:ia",strtotime($rrow['wpq_createdate'])));                      

                      $text = $rrow['wpq_notes'];
                      if(@$_GET['term']!='') {
                        $text = str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['wpq_notes']);
                      }
                      $rept .= '<tr data-type="Quotes" class="filter-row"><td>Quotes</td><td><a href="'.$GLOBALS['base_url'].'wallprotex/quotes/view/'.$rrow['wpq_id'].'/" target="_blank">'.$rrow['wpq_name'].'</a></td><td>'.$text.'</td><td></td><td>'.$rrow['user_first'].' '.$rrow['user_last'].'</td><td>'.date("n/j/Y g:ia",strtotime($rrow['wpq_createdate'])).'</td></tr>';
                    }
                  }
                } elseif($row['tbl'] == 'notes') {
                  $q = "SELECT * 
                    FROM {$row['tbl']} 
                    JOIN users ON user_id = note_createdby
                    JOIN clients ON client_id = note_ref_id
                    WHERE note_content LIKE '%{$_GET['term']}%'
                    AND note_createdate BETWEEN '$from' AND '$to'
                    AND note_id = {$row['id']}";
                  if(@$user!='') {
                    $q .= " AND note_createdby IN ($user)";
                  }
                  $q .= " AND note_deletedate IS NULL";
//echo $q;
                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)>0) {
                    while($rrow = mysqli_fetch_assoc($r2)) {
                      if(@$counts['Notes'] == '') {
                        $counts['Notes'] = 1;
                      } else {
                        $counts['Notes'] = $counts['Notes']+1;
                      }
                      if(!in_array('Notes', $filters)) {
                        $filters[] = 'Notes';
                      }
                      $ary[] = array('type'=>'Notes', 'title'=> $rrow['client_customername'], 'text' => $rrow['note_content'], 'user' =>  $rrow['user_first'].' '.$rrow['user_last'], 'date' => date("n/j/Y g:ia",strtotime($rrow['note_createdate']))); 

                      $text = $rrow['note_content'];
                      if(@$_GET['term']!='') {
                        $text = str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['note_content']);
                      }
                      $rept .= '<tr data-type="Notes" class="filter-row"><td>Notes</td><td><a href="'.$GLOBALS['base_url'].'customers/view/'.$rrow['client_id'].'/" target="_blank">'.$rrow['client_customername'].'</a></td><td>'.$text.'</td><td></td><td>'.$rrow['user_first'].' '.$rrow['user_last'].'</td><td>'.date("n/j/Y g:ia",strtotime($rrow['note_createdate'])).'</td></tr>';
                    }
                  }
                } elseif($row['tbl'] == 'clientcontacts') {
                  $q = "SELECT * 
                    FROM {$row['tbl']} 
                    JOIN users ON user_id = cc_updatedby
                    JOIN clients ON client_id = cc_client_id
                    WHERE (cc_contactname LIKE '%{$_GET['term']}%'
                      OR cc_contactemail LIKE '%{$_GET['term']}%'
                      OR cc_contactnotes LIKE '%{$_GET['term']}%')
                    AND cc_updatedate BETWEEN '$from' AND '$to'
                    AND cc_id = {$row['id']}";
                  if(@$user!='') {
                    $q .= " AND cc_updatedby IN ($user)";
                  }
                  $q .= " AND cc_deletedate IS NULL";
                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)>0) {
                    while($rrow = mysqli_fetch_assoc($r2)) {
                      if(@$counts['Customer Contact'] == '') {
                        $counts['Customer Contact'] = 1;
                      } else {
                        $counts['Customer Contact'] = $counts['Customer Contact']+1;
                      }
                      if(!in_array('Customer Contact', $filters)) {
                        $filters[] = 'Customer Contact';
                      }
                      $ary[] = array('type'=>'Customer Contact', 'title'=> $rrow['client_customername'], 'text' => $rrow['cc_contactname'].'<br>'.$rrow['cc_contactemail'].'<br>'.$rrow['cc_contactnotes'], 'user' =>  $rrow['user_first'].' '.$rrow['user_last'], 'date' => date("n/j/Y g:ia",strtotime($rrow['cc_updatedate']))); 
                      $text = $rrow['cc_contactname'].'<br>'.$rrow['cc_contactemail'].'<br>'.$rrow['cc_contactnotes'];
                      if(@$_GET['term']!='') {
                        $text = str_replace($_GET['term'], '<span>'.$_GET['term'].'</span>', $rrow['cc_contactname'].'<br>'.$rrow['cc_contactemail'].'<br>'.$rrow['cc_contactnotes']);
                      }
                      $rept .= '<tr data-type="Customer_Contact" class="filter-row"><td>Customer Contact</td><td><a href="'.$GLOBALS['base_url'].'customers/view/'.$rrow['client_id'].'/" target="_blank">'.$rrow['client_customername'].'</a></td><td>'.$text.'</td><td></td><td>'.$rrow['user_first'].' '.$rrow['user_last'].'</td><td>'.date("n/j/Y g:ia",strtotime($rrow['cc_updatedate'])).'</td></tr>';
                    }
                  }
                }
              }
            }

            $rept .= '</tbody></table>
              </div>';

          }

          echo '<div class="row">
            <div class="boxheader">Results';


//print_r($filters);
          echo '<div class="floatright small">Filter: <select class="form-control" name="fa-filter-type"><option value="">Select One</option>';
          foreach ($filters as $k => $v) {
            echo '<option value="'.str_replace(" ", "_", $v).'">'.$v.'</option>';
          }
          echo '</select> <!--<a href="' . $GLOBALS['base_url'] . 'reports/full-activity/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a>--></div></div>';




          echo @$rept;
//echo json_encode($ary);
          $filename = @$usernames.' '.@$fromname.' '.@$toname.' '.@$textname;
          if(is_array(@$counts)) {
            echo '<form action="'.$GLOBALS['base_url'].'includes/export.php" method="POST">
                    <input type="hidden" name="results" value=\'' . json_encode(@$ary, JSON_HEX_APOS) . '\'>
                    <input type="hidden" name="header" value="' . @$head . '">
                    <input type="hidden" name="rpttype" value="full-activity">
                    <input type="hidden" name="filename" value="Full Activity - '.$filename.' rptdate ' . date('Y-m-d') . '">
                    <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
                  </form>';

            echo '<hr><div class="mb-5 col-4 p-0"><table class="table table-striped table-condensed border"><tr><th>Type</th><th>Count</th></tr>';
            foreach ($counts as $k => $v) {
              echo '<tr><td>'.$k.'</td><td>'.$v.'</td></tr>';
            }
            echo '</table></div>';
          }
        ?>
      </div>


    </div>

<?php
  include_once('./includes/footer.php');
?>
