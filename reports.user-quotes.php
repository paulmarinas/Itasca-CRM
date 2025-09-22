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
        <form action="<?=$GLOBALS['base_url'];?>reports/user-quotes/" method="GET">
        <div class="boxheader">Generate User Quote Report <input type="submit" class="btn btn-primary" name="" value="Generate" style="float:right;margin-right:10px;"></div>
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

              if((is_array(@$_GET['user_id']) && mysqli_num_rows($r) == sizeof(@$_GET['user_id'])) || $_SESSION['user']['user_ut_id']>1) {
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
            echo '<div class="row">
              <div class="boxheader">Results <a href="' . $GLOBALS['base_url'] . 'reports/user-quotes/"><input type="button" class="btn btn-default btn-sm floatright" value="Reset"></a></div>';
            $head = '<tr>
              <th>Customer</th>
              <th>Title</th>
              <th>User</th>
              <th>Value</th>
              <th>Date</th>
              <th class="sorter-false"></th>
            </tr>';
            echo '<table class="table table-condensed table-striped sort-table match-table"><thead>'.$head.'</thead><tbody>';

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
            if(isset($_GET['user_id'])) {
              $user = '';
              foreach (@$_GET['user_id'] as $k => $v) {
                $user .= $v . ',';
              }
              $user = substr($user, 0, strlen($user)-1);
            }
            if($_SESSION['user']['user_ut_id']>1) {
              $user = $_SESSION['user']['user_id'];
            }


            $q = "SELECT DISTINCT wpq_id, wpq_value, wpq_name, wpq_createdate, wpq_freight, wpq_additionalshipping, wpq_createdate AS updatedate, client_customername, client_id, user_first, user_last, wpq_excluded, wpq_chargeminimum
              FROM wp_quotes
              JOIN clients ON client_id = wpq_client_id
              -- JOIN users ON user_id = wpq_createdby
              JOIN users ON user_id = wpq_user_id
              WHERE wpq_createdate BETWEEN '$from' AND '$to'";
            if(@$user!='') {
              $q .= " AND wpq_user_id IN ($user)";
            }
            $q .= " AND (wpq_deletedate IS NULL
              OR wpq_deletedate < '1980-01-01')
              GROUP BY wpq_value";
            $r = mysqli_query($conn,$q);
//echo $q;
            if(mysqli_num_rows($r)>0) {
              $total = 0;
              while($row = mysqli_fetch_assoc($r)) {
                $picklist = @getQuoteArray($row['wpq_id'],$conn)['picklist'];
                $pl = @getQuoteDistinctItems($picklist);

                $quotevalue = $row['wpq_value']+$row['wpq_additionalshipping']+$row['wpq_freight'];
                $bg = '';
                $val = 1;
                $incexc = 'excl';

                if($row['wpq_excluded']>0) {
                  $bg = 'disabled';
                  $incexc = 'incl';
                  $val = 0;
                } else {
                  $total = $total + $row['wpq_value']+$row['wpq_additionalshipping']+$row['wpq_freight'];
                }


                if(@$row['wpq_chargeminimum']>0) {
                  $minimum = array();
                  foreach (@$pl as $k => $v) {
                    if($v['wppl_minimum']!='' && $v['wppl_minimum'] > 0 && $v['wpc_palette'] != 'Economy' && $v['wppl_minimum'] > $v['minimumcompare']) {
                      $minimum[] = array(
                        "wppl_id"=>$v['wppl_id'], 
                        "wppl_minimum" => $v['wppl_minimum'], 
                        'minimumcompare'=>$v['minimumcompare'],
                        'charge'=>($v['wppl_minimum'] - $v['minimumcompare'])*get_cost($v['wppl_cost'], $v['wpcat2_code'], $v['wppl_weight'], $conn)*1.2);
                    }
                  }

                  $min = 0;
                  foreach (@$minimum as $kk => $vv) {
                    $min = $min + $vv['charge'];
                  }
                  $quotevalue = $quotevalue + $min;
                  $total = $total + $min;
                }
                $quotevalue = number_format($quotevalue,2);

                echo '<tr class="'.$bg.'">
                  <td><a href="'.$GLOBALS['base_url'].'customers/view/'.$row['client_id'].'/" target="_blank">'.$row['client_customername'].'</a></td>
                  <td><a href="'.$GLOBALS['base_url'].'wallprotex/quotes/view/'.$row['wpq_id'].'/" target="_blank">'.$row['wpq_name'].'</a></td>
                  <td>'.$row['user_first'].' '.$row['user_last'].'</td>
                  <td>$'.$quotevalue.'</td>
                  <td>'.date("n/j/Y g:ia",strtotime($row['wpq_createdate'])).'</td>
                  <td><a href="#" class="quote_exclude" data-id="'.$row['wpq_id'].'" data-value="'.$val.'" data-quoteval="'.$quotevalue.'">('.$incexc.')</a></td>
                  </tr>';

              }
            }
            echo '</tbody><tbody class="avoid-sort"><tr><td colspan="6">Total: $<span class="repttotal">'.number_format(@$total,2).'</span></td></tr>';
            echo '</tbody></table>
              </div>';
          }
          echo '<p class="mb-5"><a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'" target="_blank" class="btn btn-sm btn-primary">PDF</a> (<a href="'.$GLOBALS['base_url'].'/reports/user-quotes-pdf/?'.$_SERVER['QUERY_STRING'].'&preview=true" target="_blank" class="">preview</a>)</p>';
//echo $total;
//echo json_encode($ary);
        ?>
      </div>


    </div>

<?php
  include_once('./includes/footer.php');
?>
