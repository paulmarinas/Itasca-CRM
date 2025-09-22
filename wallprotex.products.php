<?php
  $page_set='wallprotex.products';
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>=2 && $_SESSION['user']['user_ut_id']<=5 && $GLOBALS['action']!='') {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['newprod'])) {
    if(!isset($_POST['wppl_cost']) || $_POST['wppl_cost'] == '') {
      $_POST['wppl_cost'] = 0;
    }
    if(!isset($_POST['wppl_minimum']) || $_POST['wppl_minimum'] == '') {
      $_POST['wppl_minimum'] = 0;
    }

    $q = "INSERT INTO wp_productlines (wppl_wp_id, wppl_wpcat_id, wppl_wpcat2_id, wppl_wpcat3_id,wppl_wpw_id, wppl_name, wppl_description, wppl_cost, wppl_minimum, wppl_sort, wppl_createdate,wppl_createdby) 
      SELECT '{$_POST['wp_id']}', '{$_POST['wpcat_id']}', '{$_POST['wpcat2_id']}', '{$_POST['wpcat3_id']}', '{$_POST['wpw_id']}', 
        '".mysqli_real_escape_string($conn,$_POST['wppl_name'])."', 
        '".mysqli_real_escape_string($conn,$_POST['wppl_description'])."', 
        '".mysqli_real_escape_string($conn,$_POST['wppl_cost'])."', 
        '".mysqli_real_escape_string($conn,$_POST['wppl_minimum'])."', 
        (SELECT wppl_sort+1 FROM wp_productlines ORDER BY wppl_sort DESC LIMIT 1), 
      NOW(), {$_SESSION['user']['user_id']}";
    $r = mysqli_query($conn, $q);
//echo $q;
    echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . mysqli_insert_id($conn) . '";</script>';
  }


  if(isset($_POST['wppl_id'])) {
    if(isset($_FILES['wppl_image'])) {
      $target_path = $_SERVER['DOCUMENT_ROOT'] . $rootplus . "/uploads/products/";
      $target_path = $target_path . basename( $_FILES['wppl_image']['name']); 

      if(move_uploaded_file($_FILES['wppl_image']['tmp_name'], $target_path)) {
          $img = $_FILES['wppl_image']['name'];
      } else {
          $img = $_POST['old_image'];
      }
    }
    if($_POST['wppl_minimum']=='') {
      $_POST['wppl_minimum']=0;
    }
    $cost_str = '';
    if(array_key_exists("wppl_cost", $_POST)) {
      $cost_str = "wppl_cost = {$_POST['wppl_cost']}, ";
    }
    $q = "UPDATE wp_productlines 
      SET wppl_wp_id = {$_POST['wppl_wp_id']}, 
        wppl_wpcat_id = {$_POST['wppl_wpcat_id']}, 
        wppl_wpcat2_id = {$_POST['wppl_wpcat2_id']}, 
        wppl_wpcat3_id = {$_POST['wppl_wpcat3_id']}, 
        wppl_wpw_id = {$_POST['wppl_wpw_id']}, 
        wppl_name = '" . mysqli_escape_string($conn,$_POST['wppl_name']) . "', 
        wppl_description = '" . mysqli_escape_string($conn,$_POST['wppl_description']) . "',
        wppl_markup = {$_POST['wppl_markup']}, 
        wppl_maxdiscount = {$_POST['wppl_maxdiscount']},
        $cost_str
        wppl_lengthtype = {$_POST['wppl_lengthtype']},
        wppl_kitonly = {$_POST['wppl_kitonly']},
        wppl_weight = {$_POST['wppl_weight']},
        wppl_minimum = {$_POST['wppl_minimum']},
        wppl_source = '{$_POST['wppl_source']}',
        wppl_image = '$img'
      WHERE wppl_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);

    if($r === true) {
      echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $id . '";</script>';
    } else {
      echo $q;
    }
  }


?>
    

    <div class="row">
      <div class="col-md-12">
        <div class="boxheader">Products<input type="button" value="Add" class="btn btn-primary btn-xs floatright" data-toggle="modal" data-target="#addproduct"></div>
        <form action="" method="post" id="wpform" enctype="multipart/form-data">
        <input type="hidden" name="id" value="0">
        <table class="table table-striped tableborder table-condensed">

          <?php
            if(isset($id) && $id>0) {
              if(isset($id)) {
                $q = "SELECT * 
                  FROM wp_productlines 
                  LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
                  LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
                  LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
                  LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
                  LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
                  WHERE wppl_id = $id";
                $r = mysqli_query($conn,$q);

                $roww = mysqli_fetch_assoc($r);
                $markup = $roww['wppl_markup']>0 && get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn)>0?number_format((1+$roww['wppl_markup']/100) * get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn),2):'';
                $discount = $roww['wppl_maxdiscount']>0 && $markup>0?number_format((1+$roww['wppl_markup']/100) * get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn) - (1+$roww['wppl_markup']/100) * get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn)*$roww['wppl_maxdiscount']/100,2):'';
                $kitno = $roww['wppl_kitonly']==0?'selected':'';
                $kityes = $roww['wppl_kitonly']==1?'selected':'';
                $lenfoot = $roww['wppl_lengthtype']==1?'selected':'';
                $lenpiece = $roww['wppl_lengthtype']==2?'selected':'';
                $img = $roww['wppl_image']!=''?$GLOBALS['base_url'] . 'uploads/products/' . $roww['wppl_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
                echo '<tr><td colspan=1 style="font-size:1.4em;">Product Line:</td><td style="font-size:1.4em;">' . $roww['wpcat_code'] . '-' . $roww['wpcat2_code'] . '-' . $roww['wpcat3_code'] . '-' . $roww['wpw_code'] . '</td></tr>';
                echo '<input type="hidden" name="old_image" value="' . $roww['wppl_image'] . '"><form action="" method="POST"><input type="hidden" name="wppl_id" value="' . $id . '"><tbody>
                  <tr><td>Image:</td><td><img src="' . $img . '" class="prod_image"><br>' . data_val('wppl_image',@$roww,'file',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Series:</td><td>' . data_val('wppl_wp_id',@$roww,seriesArray($conn),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Product:</td><td>' . data_val('wppl_wpcat_id',@$roww,listCategories($id,$conn,"array"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Type:</td><td>' . data_val('wppl_wpcat2_id',@$roww,listCat2($id,$conn,"array"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Style:</td><td>' . data_val('wppl_wpcat3_id',@$roww,listCat3($id,$conn,"array"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Width:</td><td>' . data_val('wppl_wpw_id',@$roww,listWidths($id,$conn,"array"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Name:</td><td>' . data_val('wppl_name',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Description:</td><td>' . data_val('wppl_description',@$roww,'',true,'',50,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>';
                if($roww['wpcat2_code'] == 'AR') {
                  echo '<tr><td>Cost:</td><td>$' . get_cost($roww['wppl_cost'], $roww['wpcat2_code'], $roww['wppl_weight'], $conn) . '</td></tr>';
                } else {
                  echo '<tr><td>Cost:</td><td>' . data_val('wppl_cost',@$roww,'',true,'',8,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>';
                }
                echo '<tr><td>Markup Percentage:</td><td>' . data_val('wppl_markup',@$roww,'',true,'',8,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . ' ($<span class="markup-disp">' . $markup . '</span>)</td></tr>
                  <tr><td>Max Discount Percentage:</td><td>' . data_val('wppl_maxdiscount',@$roww,'',true,'',8,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . ' ($<span class="discount-disp">' . $discount . '</span>)</td></tr>
                  <tr><td>Available In Kit Only:</td><td>' . data_val('wppl_kitonly',@$roww,array(0=>'No',1=>"Yes"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Length Type:</td><td>' . data_val('wppl_lengthtype',@$roww,array(0=>'',1=>"By Foot",2=>"By Piece"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Weight (lbs):</td><td>' . data_val('wppl_weight',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='Weight (lbs)',$extras='','') . '</td></tr>
                  <tr><td>Source:</td><td>' . data_val('wppl_source',@$roww,array(''=>'','Make'=>'Make','Buy'=>"Buy"),true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>
                  <tr><td>Minumum Order:</td><td>' . data_val('wppl_minimum',@$roww,'',true,'',20,$class='form-control input-sm ',$cssid='',$placeholder='',$extras='','') . '</td></tr>';
                if($GLOBALS['action']=='edit' || $GLOBALS['action']=='add') {
                  $colorchecked = $roww['wppl_coloronquote']==1?'checked':'';
                  $lenchecked = $roww['wppl_lengthonquote']==1?'checked':'';
                  $hwchecked = $roww['wppl_hardwareonquote']==1?'checked':'';
                  $colordisplay = '<label class="prodcheck"><input type="checkbox" class="form-control coloronquote" ' . $colorchecked . ' data-id="' . $id . '" name="wppl_coloronquote"> Display on Quote?</label>';
                  $lendisplay = '<label class="prodcheck"><input type="checkbox" class="form-control lengthonquote" ' . $lenchecked . ' data-id="' . $id . '" name="wppl_lengthonquote"> Display on Quote?</label>';
                  $hwdisplay = '<label class="prodcheck"><input type="checkbox" class="form-control hwonquote" ' . $hwchecked . ' data-id="' . $id . '" name="wppl_hardwareonquote"> Display on Quote?</label>';
                  echo '<tr><td></td><td><input type="submit" class="btn btn-primary btn-sm" value="Save"> <input type="button" class="btn btn-primary btn-sm" value="Cancel" onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/products/view/' . $id . '\'"></td></tr>';
                } else {
                  $colordisplay = $roww['wppl_coloronquote']==1?'<span class="prodcheck">(Displayed on Quote)</span>':'<span class="prodcheck">(Hidden on Quote)</span>';
                  $lendisplay = $roww['wppl_lengthonquote']==1?'<span class="prodcheck">(Displayed on Quote)</span>':'<span class="prodcheck">(Hidden on Quote)</span>';
                  $hwdisplay = $roww['wppl_hardwareonquote']==1?'<span class="prodcheck">(Displayed on Quote)</span>':'<span class="prodcheck">(Hidden on Quote)</span>';
                  echo '<tr><td></td><td><input type="button" class="btn btn-primary btn-sm" value="Edit" onClick="location.href=\'' . $GLOBALS['base_url'] . 'wallprotex/products/edit/' . $id . '\'"></td></tr>';
                }

                echo '</tbody></form></table>';

                echo '<table class="table"><tr><td colspan=2><div class="boxheader">Colors <span style="font-size:.7em;font-weight:400;letter-spacing:0;">(bold denotes specialty color)</span> ' . $colordisplay . '</div>';
                listColors($id,$conn);
                echo '</td></tr>
                  <tr><td colspan=2><div class="boxheader">Lengths ' . $lendisplay . '</div>';
                listLengths($id,$conn);
                echo '</td></tr>
                  <tr><td colspan=2><div class="boxheader">Hardware ' . $hwdisplay . '</div>';
                listHardware($id,$conn);
                echo '</td></tr>';
              }
              echo '</tbody></table>';
            ?>


            <div class="row no-gutters my-5">
              <div class="col-12 m-auto">
                <?php do_documentcenter('products',$GLOBALS['id'],8,$conn);?>
              </div>
            </div>


            <?php
              $q = "SELECT DISTINCT wpq_id, wpq_name, client_id, client_customername, wpp_id, SUM(wpqi_quantity) AS qty, wpq_quotedate
                FROM wp_quotes 
                JOIN wp_quote_items ON wpqi_wpq_id = wpq_id 
                JOIN clients ON client_id = wpq_client_id 
                LEFT OUTER JOIN wp_projects 
                ON wpp_wpq_id = wpq_id 
                WHERE wpqi_wppl_id = $id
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
              <div class="row no-gutters pb-5">
                <div class="col-12 text-center h5 b-light py-2">Product Usage <span class="">(<?= mysqli_num_rows($r)?> quotes - last quoted <?=nullDate($qq[0]['wpq_quotedate'],'n/j/Y','Not Set');?>)</span> <a class="" data-toggle="collapse" href="#kitusage" role="button" aria-expanded="false" aria-controls="kitusage">View</a></div>
              </div>
              <div class="collapse row no-gutters pb-5" id="kitusage">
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


            } else {
              $q = "SELECT * 
                FROM wp_productlines 
                LEFT OUTER JOIN wp_category ON wpcat_id = wppl_wpcat_id
                LEFT OUTER JOIN wp_cat2 ON wpcat2_id = wppl_wpcat2_id
                LEFT OUTER JOIN wp_cat3 ON wpcat3_id = wppl_wpcat3_id
                LEFT OUTER JOIN wp_widths ON wpw_id = wppl_wpw_id
                LEFT OUTER JOIN wp_series ON wp_id = wppl_wp_id
                WHERE wppl_deletedate IS NULL 
                ORDER BY wp_sort, wp_name, wppl_sort";
              $r = mysqli_query($conn,$q);
              echo '<br><div class="filter floatright">Filter by: ' . listSeries("",$conn,$type="product",$expanded=true) . '</div><br><br>
                <input type="hidden" name="wptable" value="wp_productlines">
                <table class="table table-striped tableborder table-condensed prodkitlist sort-table sortable">
                <thead>
                <tr class="exclude"><th></th><th>Series</th><th>Product Code</th><th>Name</th><th>Description</th><th>Cost</th><th>Retail Price</th><th>Sort</th><th width=80>Actions</th></tr>
                </thead>
                <tbody>';

              if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $img = $row['wppl_image']!=''?$GLOBALS['base_url'] . 'uploads/products/' . $row['wppl_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
                    $markup = $row['wppl_markup']>0 && get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn)>0?number_format((1+$row['wppl_markup']/100) * get_cost($row['wppl_cost'], $row['wpcat2_code'], $row['wppl_weight'], $conn),2):'';
                    $hidden='';
                    if(@$_GET['series']!=$row['wp_id'] && @$_GET['series']>0) {
                      $hidden = 'hidden';
                    }
                    echo '<tr id="productlines_' . $row['wppl_id'] . '" data-id="' . $row['wppl_id'] . '" data-name="' . $row['wppl_name'] . '" data-table="wp_productlines" 
                        series-id="' . $row['wp_id'] . '" class="itemlist ' . $hidden . '">
                      <td><a href="' . $img . '" class="fb"><img src="' . $img . '" class="prod_image_list"></a></td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_name'] . '" data-field="wpcat_name">' . $row['wp_name'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wpcat_code" size=8>' . $row['wpcat_code'] . '-' . $row['wpcat2_code'] . '-' . $row['wpcat3_code'] . '-' . $row['wpw_code'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wpcat_code" size=8>' . $row['wppl_name'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wpcat_code" size=8>' . $row['wppl_description'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wppl_cost" size=8>' . $row['wppl_cost'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wppl_cost" size=8>' . $markup . '</td>
                      <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>

                    <td style="white-space:nowrap;"><a class="btn btn-danger btn-sm delete" href="#">Delete</a> <a href="'.$GLOBALS['base_url'].'wallprotex/products/view/'.$row['wppl_id'].'/" class="btn btn-primary btn-sm limitedaccess edit">View</button>
                     <input type="button" class="wp-save btn btn-xs btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-xs btn-primary noshow" value="Cancel"></td></tr>';
                  }
                }
/*
                echo '<tr class="exclude addrow wppl-addrow">
                  
                  <td colspan=2>' . listSeries(0,$conn,"product",$expanded=true) . '</td>
                   <td>' . listCategories(0,$conn) . '-<br>' . listCat2(0,$conn) . '-<br>' . listCat3(0,$conn) . '-<br>' . listWidths(0,$conn) . '</td>
                  <td><input type="text" name="wppl_name" class="form-control wpfield req" placeholder="Name"></td>
                  <td><input type="text" name="wppl_description" class="form-control wpfield req" placeholder="Description" size=30></td>
                  <td><input type="text" name="wppl_cost" class="form-control wpfield req" placeholder="Cost" size=8></td>
                  <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
*/            
            }
            
          ?>


        </tbody></table>
        </form>
<?php
        echo '<div id="addproduct" class="modal " role="dialog">
          <div class="modal-dialog modal-lg">

            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">New Product</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <form method="POST" action="" id="addproductfrm">
                <input type="hidden" name="newprod" value="1">
                <table class="table tableborder table-striped table-condensed">
                  <tr><td>Series:</td><td>' . listSeries(0,$conn,"product",$expanded=true) . '</td></tr>
                  <tr><td>Product Code:</td><td>' . listCategories(0,$conn) . '-<br>' . listCat2(0,$conn) . '-<br>' . listCat3(0,$conn) . '-<br>' . listWidths(0,$conn) . '</td></tr>
                  <tr><td>Weight:</td><td><input type="text" name="wppl_weight" class="form-control wpfield req" placeholder="Weight" size=8></td></tr>
                  <tr><td>Name:</td><td><input type="text" name="wppl_name" class="form-control wpfield req" placeholder="Name"></td></tr>
                  <tr><td>Description:</td><td><input type="text" name="wppl_description" class="form-control wpfield req" placeholder="Description" size=30></td></tr>
                  <tr><td>Cost:</td><td><input type="text" name="wppl_cost" class="form-control wpfield req" placeholder="Cost" size=8></td></tr>
                </table>
                </form>                            
              </div>
              <div class="modal-footer">
                <input type="button" value="Save" class="btn btn-primary addproduct">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>';

?>

      </div>
    </div>
    <div class="show"></div>
<?php
  include_once('./includes/footer.php');
?>
