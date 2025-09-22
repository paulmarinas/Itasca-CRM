<?php

include_once('./includes/simple-header.php');

require_once __DIR__ . '/includes/mpdf/vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();


  $font = 12;
  $tblfont = 13;

  if(@$_GET['preview']) {
    $font = 16;
    $tblfont = 14;
  }

  if(isset($_GET['user_id'])) {
    $user = '';
    foreach (@$_GET['user_id'] as $k => $v) {
      $user .= $v . ',';
    }
    $user = substr($user, 0, strlen($user)-1);

    $q = "SELECT * FROM users WHERE user_id IN ($user)";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      if(mysqli_num_rows($r)>1) {
        $userstr = 'Users: ';
      } else {
        $userstr = 'User: ';
      }
      while($u = mysqli_fetch_assoc($r)) {
        $userstr .= $u['user_first'].' '.$u['user_last'].', ';
      }
      $userstr = substr($userstr, 0, strlen($userstr)-2);
    }
  }

  if(isset($_GET['from']) && $_GET['from']!='') {
    $from = date("Y-m-d",strtotime($_GET['from']));
    $fromstr = ' from '.date("n/j/Y",strtotime($_GET['from']));
  } else {
    $from = '1980-01-01';

  }
  if(isset($_GET['to']) && $_GET['to']!='') {
    $to = date("Y-m-d",strtotime($_GET['to']));
    $tostr = ' to .'.date("n/j/Y",strtotime($_GET['to']));
  } else {
    $to = '2050-01-01';
    $tostr = ' to '.date("n/j/Y",time());
  }



  $pdfhtml .= '<div class="row">
    <div class="col-12">';

      if(@$_GET['term']!='' || sizeof(@$_GET['user_id'])>0) {
        $pdfhtml .= '<div class="row">
          <div class="boxheader">User Quotes Report - '.@$userstr.$fromstr.$tostr.'</div>';
        $head = '<tr align="left">
          <th>Customer</th>
          <th>Title</th>
          <th>User</th>
          <th>Value</th>
          <th>Date</th>
        </tr>';
        $pdfhtml .= '<table class="table table-condensed table-striped sort-table match-table"><thead>'.$head.'</thead><tbody>';


        $q = "SELECT DISTINCT wpq_id, wpq_value, wpq_name, wpq_createdate, wpq_freight, wpq_additionalshipping, wpq_createdate AS updatedate, client_customername, client_id, user_first, user_last
          FROM wp_quotes
          JOIN clients ON client_id = wpq_client_id
          JOIN users ON user_id = wpq_createdby
          WHERE wpq_createdate BETWEEN '$from' AND '$to'";
        if(@$user!='') {
          $q .= " AND wpq_createdby IN ($user)";
        }
        $q .= " AND (wpq_deletedate IS NULL
          OR wpq_deletedate < '1980-01-01')
          GROUP BY wpq_value";

        $r = mysqli_query($conn,$q);
//echo $q;
        if(mysqli_num_rows($r)>0) {
          $total = 0;
          while($row = mysqli_fetch_assoc($r)) {
            $quotevalue = number_format($row['wpq_value']+$row['wpq_additionalshipping']+$row['wpq_freight'],0);

            $pdfhtml .= '<tr><td><a href="'.$GLOBALS['base_url'].'customers/view/'.$row['client_id'].'/" target="_blank">'.$row['client_customername'].'</a></td><td><a href="'.$GLOBALS['base_url'].'wallprotex/quotes/view/'.$row['wpq_id'].'/" target="_blank">'.$row['wpq_name'].'</a></td><td>'.$row['user_first'].' '.$row['user_last'].'</td><td>$'.$quotevalue.'</td><td>'.date("n/j/Y g:ia",strtotime($row['wpq_createdate'])).'</td></tr>';

            $total = $total + $row['wpq_value']+$row['wpq_additionalshipping']+$row['wpq_freight'];
          }
        }
        $pdfhtml .= '<tr><td colspan="6">Total: $'.number_format($total,2).'</td></tr>';
        $pdfhtml .= '</tbody></table>
          </div>';
      }

      $pdfhtml .= '</div>


    </div>
    </body>
</html>';

  $filename = 'User Quotes - '.@$userstr.@$fromstr.@$tostr.'.pdf';


  if(@$_GET['preview']) {
    echo $pdfhtml;
    exit;
  }



  $mpdf->WriteHTML($pdfhtml);
  $mpdf->Output($filename,'D');
  exit;