<?php
  $page_set='wallprotex.kits';
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>=2 && $_SESSION['user']['user_ut_id']<=7 && $GLOBALS['action']!='') {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['newkit'])) {
    $q = "INSERT INTO wp_kits (wpk_wp_id, wpk_name, wpk_sort, wpk_createdate, wpk_createdby) 
      SELECT {$_POST['wp_id']}, 
        '".mysqli_real_escape_string($conn,$_POST['wpk_name'])."', 
        (SELECT wpk_sort+1 FROM wp_kits ORDER BY wpk_sort DESC LIMIT 1), 
      NOW(), {$_SESSION['user']['user_id']}";
    $r = mysqli_query($conn, $q);
    echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . mysqli_insert_id($conn) . '";</script>';
  }

  if(isset($_POST['wppl_id'])) {
    $qty = $_POST['wpka_quantity-prod'];
    if($_POST['wpka_quantity-prod']=='' || $_POST['wpka_quantity-prod']<=0) {
      $qty = 1;
    }
    $length = @$_POST['wpl_id']==''?0:$_POST['wpl_id'];

    $q = "INSERT INTO wp_kit_assign (wpka_wpk_id, wpka_wppl_id, wpka_quantity, wpka_wpl_id) SELECT $id, {$_POST['wppl_id']}, {$qty}, $length
      FROM DUAL
        WHERE NOT EXISTS 
          (SELECT * FROM wp_kit_assign 
            WHERE wpka_wpk_id = $id
            AND wpka_wppl_id = {$_POST['wppl_id']})";
    $r = mysqli_query($conn,$q);
  }

  if(isset($_POST['wpk_id-sel'])) {
    $qty = $_POST['wpka_quantity-kit'];
    if($_POST['wpka_quantity-kit']=='' || $_POST['wpka_quantity-kit']<=0) {
      $qty = 1;
    }
    $q = "INSERT INTO wp_kit_assign (wpka_wpk_id, wpka_wpk_id2, wpka_quantity) SELECT $id, {$_POST['wpk_id-sel']}, {$qty}
      FROM DUAL
        WHERE NOT EXISTS 
          (SELECT * FROM wp_kit_assign 
            WHERE wpka_wpk_id = $id
            AND wpka_wpk_id2 = {$_POST['wpk_id-sel']})";
    $r = mysqli_query($conn,$q);
  }

//echo $q;
  if(isset($_POST['wpk_id-sel']) || isset($_POST['wppl_id'])) {
    echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/kits/edit/' . $id . '";</script>';
  }

  if(isset($_POST['wpk_id'])) {
    if(isset($_FILES['wpk_image'])) {
      $target_path = $_SERVER['DOCUMENT_ROOT'] . $rootplus . "/uploads/kits/";
      $target_path = $target_path . basename( $_FILES['wpk_image']['name']); 

      if(move_uploaded_file($_FILES['wpk_image']['tmp_name'], $target_path)) {
          $img = $_FILES['wpk_image']['name'];
      } else {
          $img = $_POST['old_image'];
      }
    }

    $q = "UPDATE wp_kits
      SET wpk_name = '" . mysqli_escape_string($conn,$_POST['wpk_name']) . "',
        wpk_number = '" . mysqli_escape_string($conn,$_POST['wpk_number']) . "',
        wpk_wp_id = '{$_POST['wpk_wp_id']}',
        wpk_markup = {$_POST['wpk_markup']}, 
        wpk_maxdiscount = {$_POST['wpk_maxdiscount']},
        wpk_qtytype = {$_POST['wpk_qtytype']},
        wpk_weight = {$_POST['wpk_weight']},
        wpk_image = '$img'
      WHERE wpk_id = $id";
//echo $q;
    $r = mysqli_query($conn,$q);
    echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $id . '";</script>';
  }


?>


    <div class="row">
      <div class="col-md-12">
        <div class="boxheader">Kits<input type="button" value="Add" class="btn btn-primary btn-xs floatright" data-toggle="modal" data-target="#addkit"></div>

          <?php
            if(isset($id) && $id>0) {
              if(isset($id)) {

                echo '<form action="" method="post" id="wpform" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="0">
                  <table class="table table-striped tableborder table-condensed">';
                $q = "SELECT * 
                  FROM wp_kits
                  WHERE wpk_id = $id";
                $r = mysqli_query($conn,$q);

                $roww = mysqli_fetch_assoc($r);

                $img = $roww['wpk_image']!=''?$GLOBALS['base_url'] . 'uploads/kits/' . $roww['wpk_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
                $kitcost = getKitCost($id,$conn);
//print_r($kitcost);

                $kitcost = number_format($kitcost['kitcost']['base'],3);

                $markup = $roww['wpk_markup']>0 && $kitcost>0?number_format((1+$roww['wpk_markup']/100) * $kitcost,3):'';
                $discount = $roww['wpk_maxdiscount']>0 && $markup>0?number_format((1+$roww['wpk_markup']/100) * $kitcost - (1+$roww['wpk_markup']/100) * $kitcost*$roww['wpk_maxdiscount']/100,3):'';

                $byft = $roww['wpk_qtytype']==1?'selected':'';
                $bytype = $roww['wpk_qtytype']==2?'selected':'';

                echo '<input type="hidden" name="old_image" value="' . $roww['wpk_image'] . '"><form action="" method="POST"><input type="hidden" name="wpk_id" value="' . $id . '"><tbody>
                  <tr><td>Image:</td><td><img src="' . $img . '" class="prod_image"><br>' . data_val('wpk_image',@$roww,'file',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Series:</td><td>' . data_val('wpk_wp_id',@$roww,seriesArray($conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Kit Number:</td><td>' . data_val('wpk_number',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Name:</td><td>' . data_val('wpk_name',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Cost:</td><td>$<span class="kitcost">' . $kitcost . '</span></td></tr>
                  <tr><td>Markup:</td><td>' . data_val('wpk_markup',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . ' ($<span class="markup-disp">' . $markup . '</span>)</td></tr>
                  <tr><td>Max Discount:</td><td>' . data_val('wpk_maxdiscount',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . ' ($<span class="discount-disp">' . $discount . '</span>)</td></tr>
                  <tr><td>Sold By:</td><td>' . data_val('wpk_qtytype',@$roww,array(1=>"Foot",2=>"Piece"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Weight (lbs):</td><td>' . data_val('wpk_weight',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Weight (lbs)',$extras='','') . '</td></tr>';
                if($GLOBALS['action']=='edit' || $GLOBALS['action']=='add') {
                  echo '<tr><td></td><td><input type="submit" class="btn btn-primary btn-sm" value="Save"> <input type="button" class="btn btn-primary btn-sm" value="Cancel" onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $id . '\'"></td></tr>';
                } else {
                  echo '<tr><td></td><td><input type="button" class="btn btn-primary btn-sm" value="Edit" onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/kits/edit/' . $id . '\'"></td></tr>';
                }

                echo '</tbody></form></table>';
                $colspan=12;
                echo '<form action="" method="POST"><table class="table table-striped tableborder table-condensed sortable">
                  <tr class="exclude"><td colspan=' . $colspan . '><h5><b>Current Items:</b></h5></td></tr>
                  <tr class="exclude"><th>Series</th><th>Code</th><th>Name</th><th>Cost</th><th>Measurement</th><th>Quantity</th><th>Length</th><th>Total Cost</th><th>Markup</th><th>Max Discount</th><th>Display On Quote?</th><th>Actions</th></tr>';
                $q = "SELECT * 
                  FROM wp_kits 
                  JOIN wp_kit_assign ON wpka_wpk_id = wpk_id
                  JOIN wp_productlines ON wppl_id = wpka_wppl_id
                  LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
                  LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
                  LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
                  LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
                  LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
                  LEFT OUTER JOIN wp_lengths ON wpl_id = wpka_wpl_id
                  WHERE wpk_id = $id";
                $r = mysqli_query($conn,$q);

                if(mysqli_num_rows($r)>0) {
                  $cost = $gtcost = 0;
                  while($roww = mysqli_fetch_assoc($r)) {
                    $type = $roww['wppl_lengthtype']==1?'Foot':'Piece';

                    $cost = $cost + get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn);
                    $tcost = get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn) * $roww['wpka_quantity'];
                    $disp = $roww['wpka_display']==1?"Yes":"No";
                    $len='';                    
                    $mult = 1;
                    $in = 0;
                    if(@$roww['wpl_feet']>0) {
                      $in = $roww['wpl_feet']*12;
                      $len .= (float)$roww['wpl_feet'].' ft';
                    }
                    if(@$roww['wpl_inches']>0) {
                      $in = $in + $roww['wpl_inches'];
                      $len .= ' '.(float)$roww['wpl_inches'].' in';
                    }
                    if($len!='') {
                      $tcost = $tcost * $in/12;
                    }

                    $gtcost = $gtcost + $tcost;

                    echo '<tr class="exclude" id="kitassign_' . $roww['wpka_id'] . '" data-id="' . $roww['wpka_id'] . '" data-name="' . $roww['wppl_name'] . '" data-table="wp_kit_assign">
                      <td>' . $roww['wp_name'] . '</td>
                      <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $roww['wppl_id'] . '">' . $roww['wpcat_code'] . '-' . $roww['wpcat2_code'] . '-' . $roww['wpcat3_code'] . '-' . $roww['wpw_code'] . '</a></td>
                      <td>' . $roww['wppl_name'] . '</td>
                      <td>$' . get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn) . '</td>
                      <td>' . $type . '</td>
                      <td>' . data_val('wpka_quantity',@$roww,'',true,'',8,$class='form-control input-sm kit-assign',$cssid='',$placeholder='',$extras='','') . '</td>
                      <td>' . data_val('wpl_id',@$roww,getLengthsbyProduct($roww['wppl_id'],$conn),true,'',8,$class='form-control input-sm kit-assign',$cssid='',$placeholder='',$extras='','') . '</td>
                      <td>$' . number_format($tcost,3) . '</td>
                      <td>' . (float)$roww['wppl_markup'] . '%</td>
                      <td>' . (float)$roww['wppl_maxdiscount'] . '%</td>
                      <td>' . data_val('wpka_display',@$roww,'checkbox',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td>
                      <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                  echo '<tr class="exclude bordertop"><td colspan=3></td><th>$' . number_format($cost,3) . '</th><td colspan=3></td><th>$' . number_format($gtcost,3) . '</th><td colspan=4></td></tr>';
                } else {
                  echo '<tr class="exclude"><td colspan=' . $colspan . '>No Products Currently Assigned to This Kit</td></tr>';
                }
                echo '<tr class="exclude"><td colspan=' . $colspan . '></td></tr>';

                $q = "SELECT * 
                  FROM wp_kits 
                  JOIN wp_kit_assign ON wpka_wpk_id2 = wpk_id
                  JOIN wp_series ON wp_id = wpk_wp_id
                  WHERE wpka_wpk_id = $id";
                $r = mysqli_query($conn,$q);

                if(mysqli_num_rows($r)>0) {
//                  $cost = $gtcost = 0;
                  while($roww = mysqli_fetch_assoc($r)) {
                    $kitcost = getKitCost($roww['wpk_id'],$conn);
                    $kitcost = $kitcost['kitcost']['base'];
                    $cost = @$cost + $kitcost;
                    $tcost = $kitcost * $roww['wpka_quantity'];
                    $gtcost = @$gtcost + $tcost;
                    $kitnumber = $roww['wpk_number']==''?$roww['wp_name']:$roww['wpk_number'];
                    echo '<tr class="exclude" id="kitassign_' . $roww['wpka_id'] . '" data-id="' . $roww['wpka_id'] . '" data-name="' . $roww['wpk_name'] . '" data-table="wp_kit_assign">
                      <td>Kit</td><td><a href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $roww['wpk_id'] . '">' . $kitnumber . '</a></td>
                      <td><a href="' . $GLOBALS['base_url'] . 'wallprotex/kits/view/' . $roww['wpk_id'] . '">' . $roww['wpk_name'] . '</a></td>
                      <td>$' . number_format($kitcost,3) . '</td>
                      <td></td>
                      <td>' . data_val('wpka_quantity',@$roww,'',true,'',8,$class='form-control input-sm kit-assign',$cssid='',$placeholder='',$extras='','') . '</td>
                      <td></td>
                      <td>$' . number_format($tcost,3) . '</td>
                      <td></td>
                      <td></td>
                      <td>' . data_val('wpka_display',@$roww,'checkbox',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td>
                      <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                  echo '<tr class="exclude bordertop"><td colspan=3></td><th>$' . number_format($cost,3) . '</th><td colspan="3  "></td><th>$' . number_format($gtcost,3) . '</th><td colspan=4></td></tr>';
                } else {
                  echo '<tr class="exclude"><td colspan=' . $colspan . '>No Kits Currently Assigned to This Kit</td></tr>';
                }

                if($GLOBALS['action']!='view') {
                  echo '<tr class="exclude"><td colspan=' . $colspan . '></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '><h5><b>Add New Product to Kit:</b></h5></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '>' . listProductLines($id,$conn) . ' <input type="text" class="form-control" name="wpka_quantity-prod" placeholder="Quantity" size="6"> 
                    <select name="wpl_id" class="form-control wpka_length" style="display:none;"></select></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '><h5><b>Add New Kit to Kit:</b></h5></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '>' . listKits($id,$conn) . ' <input type="text" class="form-control" name="wpka_quantity-kit" placeholder="Quantity" size="10"></td></tr>';
                  echo '<tr class="exclude"><td colspan=' . $colspan . '><input type="submit" value="Add" class="add-kit-pl btn btn-primary btn-sm"></td></tr>';
                }
                echo '</table></form>';
                ?>

                <div class="row no-gutters my-5">
                  <div class="col-12 m-auto">
                    <?php do_documentcenter('kits',$GLOBALS['id'],9,$conn);?>
                  </div>
                </div>



                <?php
                $q = "SELECT DISTINCT wpq_id, wpq_name, client_id, client_customername, wpp_id, SUM(wpqi_quantity) AS qty, wpq_quotedate
                  FROM wp_quotes 
                  JOIN wp_quote_items ON wpqi_wpq_id = wpq_id 
                  JOIN clients ON client_id = wpq_client_id 
                  LEFT OUTER JOIN wp_projects 
                  ON wpp_wpq_id = wpq_id 
                  WHERE wpqi_wpk_id = $id 
                  AND wpqi_wppl_id = 0
                  AND wpq_deletedate IS NULL 
                  GROUP BY wpq_id
                  ORDER BY wpq_id DESC";
                $r = mysqli_query($conn,$q);
                if(mysqli_num_rows($r)>0) {
                  $qq = array();
                  while($rr = mysqli_fetch_assoc($r)) {
                    $qq[] = $rr;
                  }
                ?>
                <div class="row no-gutters">
                  <div class="col-12 text-center h5 b-light py-2">Kit Usage <span class="">(<?= mysqli_num_rows($r)?> quotes - last quoted <?=nullDate($qq[0]['wpq_quotedate'],'n/j/Y','Not Set');?>)</span> <a class="" data-toggle="collapse" href="#kitusage" role="button" aria-expanded="false" aria-controls="kitusage">View</a></div>
                </div>
                <div class="collapse row no-gutters" id="kitusage">
                  <div class="col-1 h6 bb-light py-1">Quote</div>
                  <div class="col-4 h6 bb-light py-1">Quote Title</div>
                  <div class="col-3 h6 bb-light py-1">Customer</div>
                  <div class="col-2 h6 bb-light py-1">Project</div>
                  <div class="col-1 h6 bb-light py-1">Quantity</div>
                  <div class="col-1 h6 bb-light py-1">Date</div>

                <?php
                  $i = 0;
                  foreach ($qq as $k => $v) {
//print_r($v);
                    $bg = '';
                    if($i%2==0) {
                      $bg = 'bg-light';
                    }
                  ?>
                    <div class="col-1 <?=$bg;?> py-1 small"><?= $v['wpq_id'];?></div>
                    <div class="col-4 <?=$bg;?> py-1 small"><a href="<?=$GLOBALS['base_url'];?>wallprotex/quotes/view/<?= $v['wpq_id'];?>" target="_blank"><?= $v['wpq_name'];?></a></div>
                    <div class="col-3 <?=$bg;?> py-1 small"><a href="<?=$GLOBALS['base_url'];?>customers/view/<?= $v['client_id'];?>" target="_blank"><?= $v['client_customername'];?></a></div>
                    <div class="col-2 <?=$bg;?> py-1 small"><a href="<?=$GLOBALS['base_url'];?>wallprotex/projects/view/<?= $v['wpp_id'];?>" target="_blank"><?= $v['wpp_id'];?></a></div>
                    <div class="col-1 <?=$bg;?> py-1 small"><?= number_format($v['qty'],0);?></div>
                    <div class="col-1 <?=$bg;?> py-1 small"><?= nullDate($v['wpq_quotedate'],'n/j/Y','Not Set');?></div>
                  <?php
                    $i++;
                  }
                ?>
                </div>
                <?php
                }
              } 
            } else {
              $q = "SELECT * 
                FROM wp_kits
                JOIN wp_series ON wp_id = wpk_wp_id
                WHERE wpk_deletedate IS NULL 
                ORDER BY wp_sort, wpk_sort";
              $r = mysqli_query($conn,$q);
              echo '<br><div class="filter floatright">Filter by: ' . listSeries("",$conn,$type="product",$expanded=true) . '</div><br><br>
              <form action="" method="post" id="wpform" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="0">
                <input type="hidden" name="wptable" value="wp_kits">
                <table class="table table-striped tableborder table-condensed prodkitlist sortable sort-table">
                <thead>
                  <tr class="exclude"><th></th><th>Series</th><th>Name</th><th>Retail Price</th><th>Sort</th><th>Actions</th></tr>
                </thead>
                <tbody>';

              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  $kitcost = getKitCost($row['wpk_id'],$conn);
                  $kitcost = number_format($kitcost['kitcost']['base'],2);
                  $markup = (float)$row['wpk_markup']>0 && (float)$kitcost>0?number_format((1+(float)$row['wpk_markup']/100) * (float)$kitcost,3):'';

                  $img = $row['wpk_image']!=''?$GLOBALS['base_url'] . 'uploads/kits/' . $row['wpk_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
                  $hidden='';
                  if(@$_GET['series']!=$row['wp_id'] && @$_GET['series']>0) {
                    $hidden = 'hidden';
                  }

                  echo '<tr id="kits_' . $row['wpk_id'] . '" data-id="' . $row['wpk_id'] . '" data-name="' . $row['wpk_name'] . '" data-table="wp_kits" series-id="' . $row['wp_id'] . '" class="itemlist ' . $hidden . '">
                    <td><a href="' . $img . '" class="fb"><img src="' . $img . '" class="prod_image_list"></a></td>
                    <td class="inp-switch" data-orig="' . $row['wp_name'] . '" data-field="wp_name">' . $row['wp_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpk_name'] . '" data-field="wpk_name">' . $row['wpk_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpk_cost'] . '" data-field="wpk_cost">$' . $markup . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><a class="btn btn-danger btn-sm delete" href="#">Delete</a> <a href="'.$GLOBALS['base_url'].'wallprotex/kits/view/'.$row['wpk_id'].'/" class="btn btn-primary btn-sm limitedaccess edit">View</button>
                     <input type="button" class="wp-save btn btn-xs btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-xs btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
/*
              echo '<tr class="exclude addrow wpk-addrow">
                <td></td>
                <td>' . listSeries(0,$conn,"product",$expanded = true) . '</td>
                <td><input type="text" name="wpk_name" class="form-control wpfield req" placeholder="Name"></td>
                <td colspan=2></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
*/
            }
            
          ?>


        </tbody></table>
<?php
        echo '<div id="addkit" class="modal " role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">New Kit</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
                <form method="POST" action="">
                <input type="hidden" name="newkit" value="1">
              <div class="modal-body">
                <table class="table tableborder table-striped table-condensed">
                  <tr><td>Series:</td><td>' . listSeries(0,$conn,"product",$expanded=true) . '</td></tr>
                  <tr><td>Name:</td><td><input type="text" name="wpk_name" class="form-control wpfield req" placeholder="Name"></td></tr>
                </table>
              </div>
              <div class="modal-footer">
                <input type="submit" value="Save" class="btn btn-primary">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
                </form>                            
            </div>
          </div>
        </div>';

?>


        </form>
      </div>
    </div>
    <div class="show"></div>
<?php
  include_once('./includes/footer.php');
?>
