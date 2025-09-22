<?php
  $page='Picklist Report';
  include_once('./includes/header.php');
?>

    <div class="row">
      <div class="col-md-12">
          <table class="table table-condensed table-striped tableborder" data-id="<?=$id;?>">
        <?php
          $head = '<tr><th>Project ID</th><th>Name</th><th>Ship Date</th><th>Series</th><th>Code</th><th>Name</th><th>Color</th><th>Source</th><th>Unit of <br>Measure</th><th>Quantity</th></tr>';
          echo $head;
        
          $q = "SELECT * 
            FROM wp_projects  
            JOIN wp_quotes on wpq_id = wpp_wpq_id
            JOIN clients ON client_id = wpq_client_id
            WHERE wpp_deletedate IS NULL
            AND (wpp_completedate IS NULL
              OR wpp_completedate < '1970-12-01')
            AND wpp_wpq_id > 0";
          $r = mysqli_query($conn,$q);

          $plfull = array();
          if(mysqli_num_rows($r)>0) {
            while($proj = mysqli_fetch_assoc($r)) {
              $quote = getQuoteArray($proj['wpp_wpq_id'],$conn);

              $pl = getQuoteDistinctItems($quote['picklist']);

              $wp_name=$wppl_source=$wp_sort=$wppl_id=[];
              foreach ($pl as $key => $row) {
                @$wppl_source[$key]  = @$row['wppl_source'];
                @$wp_name[$key] = @$row['wp_name'];
                @$wp_sort[$key] = @$row['wp_sort'];
                @$wppl_id[$key] = @$row['wppl_id'];
                $pl[$key]['wpp_id'] = $proj['wpp_id'];
                $pl[$key]['wpq_name'] = $proj['wpq_name'];
                $pl[$key]['wpq_deliverydate'] = $proj['wpq_deliverydate'];
              }
              $plfull = array_merge($plfull,$pl);

              if(is_array($wp_sort)) {
                array_multisort($wp_sort, SORT_ASC, $wppl_source, SORT_ASC, $pl);
              }

              foreach ($pl as $k => $v) {
                $dispqty = $v['quote_quantity'];

                echo '<tr data-table="wp_quote_items-prod">
                  <td>' . $proj['wpp_id'] . '</td>
                  <td>' . $proj['wpq_name'] . '</td>
                  <td>' . nullDate($proj['wpq_deliverydate'],"n/j/Y") . '</td>
                  <td>' . $v['wp_name'] . '</td>
                  <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $v['wppl_id'] . '" target="_blank">' . $v['wpcat_code'] . '-' . $v['wpcat2_code'] . '-' . $v['wpcat3_code'] . '-' . $v['wpw_code'] . '</a>-'
                  . @$v['length_code'] . '-' . @$v['wpc_code'] . '-' . strtoupper(@$v['wph_code']) . '</td>
                  <td>' . $v['wppl_name'] . '</td>
                  <td>' . $v['wpc_name'] . '</td>
                  <td>' . $v['wppl_source'] . '</td>
                  <td>' . $v['unit'] . '</td>
                  <td><span class="qty">' . ceil($dispqty) . '</span></td>
                  </tr>';
              }
            }
          }
          $filename = 'PicklistReport';
          echo '<form action="../../includes/export.php" method="POST">
            <input type="hidden" name="results" value=\'' . json_encode($plfull, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
            <input type="hidden" name="header" value="' . $head . '">
            <input type="hidden" name="rpttype" value="picklist">
            <input type="hidden" name="filename" value="Leads Report'.$filename.' ' . date('Y-m-d') . '">
            <input type="submit" class="btn btn-primary btn-sm rep-gencsv" value="Create CSV">
          </form>';
        ?>
        </table>
      </div>

<?php
  include_once('./includes/footer.php');
?>
