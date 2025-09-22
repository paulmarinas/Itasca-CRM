<?php
  include_once('./includes/header.php');


  if(isset($_POST['mqc_material_id'])) {
//print_r($_POST);
    $stamp = @$_SESSION['user']['user_id']!=''?$_SESSION['user']['user_id']:0;
    $id = $_POST['mqc_material_id'];
    $stampdate = date('Y-m-d H:i:00');
    $de = calcDe($_POST['mqc_nom_l'], $_POST['mqc_nom_a'], $_POST['mqc_nom_b'], $_POST['mqc_l'], $_POST['mqc_a'], $_POST['mqc_b']);
    $decmc = calcdeCMC($_POST['mqc_nom_l'], $_POST['mqc_nom_a'], $_POST['mqc_nom_b'], $_POST['mqc_l'], $_POST['mqc_a'], $_POST['mqc_b']);
    $q = "INSERT INTO materials_qc_obs (mqc_material_id, mqc_nom_l, mqc_nom_a, mqc_nom_b, mqc_l, mqc_a, mqc_b, mqc_de, mqc_decmc, mqc_base_material, mqc_spectro, mqc_stampby, mqc_stampdate)
      SELECT $id, {$_POST['mqc_nom_l']}, {$_POST['mqc_nom_a']}, {$_POST['mqc_nom_b']}, {$_POST['mqc_l']}, {$_POST['mqc_a']}, {$_POST['mqc_b']}, $de, $decmc, '{$_POST['base_material']}', {$_POST['spectrophotometer']}, $stamp, '$stampdate'";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}materials/view/".$id."';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if(isset($_POST['ItemCode'])) {
    if($_POST['material_id']==0) {
      $q = "INSERT INTO materials (ItemCode, ItemCodeDesc, material_mc_id, material_status, color_l, color_a, color_b, base_material, spectrophotometer, base_material_date) 
        SELECT '".mysqli_escape_string($conn,$_POST['ItemCode'])."', '".mysqli_escape_string($conn,$_POST['ItemCodeDesc'])."', {$_POST['material_mc_id']}, {$_POST['material_status']},
        '{$_POST['color_l']}', '{$_POST['color_a']}', '{$_POST['color_b']}', '{$_POST['box_l']}', '{$_POST['box_w']}', '{$_POST['box_h']}', '{$_POST['base_material']}', '{$_POST['spectrophotometer']}', '".date('Y-m-d', strtotime($_POST['base_material_date']))."'";
//echo $q;
      $r = mysqli_query($conn,$q);
      $id = mysqli_insert_id($conn);

      if(@$_POST['mp_price']) {
        $q = "INSERT INTO materialprices (mp_material_id, mp_price, mp_updatedate, mp_updatedby) SELECT $id, {$_POST['mp_price']}, NOW(), {$_SESSION['user']['user_id']}";
        $r = mysqli_query($conn,$q);
      }

    } else {
      $q = "UPDATE materials SET ";
      foreach ($_POST as $k => $v) {
        if($k!='material_id' && $k!='mp_price' && $k !='base_material_date' && $k !='base_material_name') {
          $q .= "$k = '$v', ";
        } elseif($k == 'base_material_date') {
          $q .= "$k = '".date("Y-m-d",strtotime($v))."', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE material_id = {$_POST['material_id']}";
//echo $q;
      $r = mysqli_query($conn,$q);
      $q = "SELECT * FROM materialprices WHERE mp_material_id = {$_POST['material_id']} ORDER BY mp_updatedate DESC LIMIT 1";
      $r = mysqli_query($conn,$q);
//print_r($r);
      $rr = mysqli_fetch_assoc($r);
      if(@$rr['mp_price']!=$_POST['mp_price']) {
        $q = "INSERT INTO materialprices (mp_material_id, mp_price, mp_updatedate, mp_updatedby) SELECT {$_POST['material_id']}, {$_POST['mp_price']}, NOW(), {$_SESSION['user']['user_id']}";
        $r = mysqli_query($conn,$q);
      }
    }
    if($r==true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}materials/view/" . $GLOBALS['id'] . "';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>

<?php
    if($GLOBALS['id']>0 || $GLOBALS['action']=='add') {
      //also when editing
      $q = "SELECT *, 
          (SELECT mp_price FROM materialprices WHERE mp_material_id = material_id ORDER BY mp_updatedate DESC LIMIT 1) AS mp_price, 
          (SELECT m2.ItemCodeDesc FROM materials m2 WHERE m2.material_id = materials.base_material) AS base_material_name 
        FROM materials 
        LEFT OUTER JOIN materialcategories ON mc_id = material_mc_id 
        WHERE material_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
//echo $q;
      $q = "SELECT equipment.* 
        FROM equipment
        JOIN equipmenttypes ON eqtype_id = eq_eqtype_id
        WHERE eqtype_name = 'Spectrophotometer'";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r) > 0) {
        $spec = array();
        while($row2 = mysqli_fetch_assoc($r)) {
          $spec[] = $row2;
        }
      }
      $spectro = array();

      foreach ($spec as $k => $v) {
        $spectro[$v['eq_id']] = $v['eq_name'];
      }

?>
    <div class="row">
      <div class="col-md-6">
        <div class="boxheader"><?= ucfirst($GLOBALS['action']) ;?> Material</div>
        <form method="POST">
          <input type="hidden" name="material_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed color-material">
            <tbody>
              <tr><td>ItemCode</td><td><?= data_val('ItemCode',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Item Code',$extras='required autocomplete="off"','');?></td></tr>
              <tr><td>Description</td><td><?= data_val('ItemCodeDesc',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='required autocomplete="off"','');?></td></tr>
              <tr><td>Category</td><td><?= data_val('material_mc_id',@$row,material_cats($conn),true,'',50,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required autocomplete="off"','');?></td></tr>
              <tr><td>Status</td><td><?= data_val('material_status',@$row,array("Inactive","Active"),true,'',50,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required autocomplete="off"','');?></td></tr>
              <tr><td>Price</td><td><?= data_val('mp_price',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Price',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Color L</td><td><?= data_val('color_l',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='L',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Color a</td><td><?= data_val('color_a',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='a',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Color b</td><td><?= data_val('color_b',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='b',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Base Material</td>
                <td><?= data_val('base_material_name',@$row,'',true,'',50,$class='form-control input-sm material_auto',$cssid='',$placeholder='Base Material',$extras='required autocomplete="off"','');?>
                  <div class="srch_results material_results"></div><input type="hidden" name="base_material" value="<?=$row['base_material'];?>"></td>
              </tr>
              <tr><td>Spectrophotometer</td><td><?= data_val('spectrophotometer',@$row,$spectro,true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Spectrophotometer',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Base Material Date</td><td><?= data_val('base_material_date',@$row,'date',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Base Material Date',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Box Length</td><td><?= data_val('box_l',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Box Length',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Box Width</td><td><?= data_val('box_w',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Box Width',$extras=' autocomplete="off"','');?></td></tr>
              <tr><td>Box Height</td><td><?= data_val('box_h',@$row,'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Box Height',$extras=' autocomplete="off"','');?></td></tr>
              <?php
                if($GLOBALS['action']=='edit') {
              ?>
                  <tr>
                    <td>
                      <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>materials/view/<?=$GLOBALS['id'];?>'">
                    </td><td></td>
                  </tr>

              <?php
                } elseif($GLOBALS['action']=='view') {
              ?>
                  <tr>
                    <td>
                      <input type="button" value="Edit" class="btn btn-primary btn-xs" onclick="location.href='<?=$GLOBALS['base_url'];?>materials/edit/<?=$GLOBALS['id'];?>'">
                    </td><td></td>
                  </tr>

              <?php
                } else {
              ?>
                  <tr>
                    <td>
                      <input type="submit" value="Save" class="btn btn-primary btn-xs" onclick="location.href='<?=$GLOBALS['base_url'];?>materials/'">
                    </td><td></td>
                  </tr>


              <?php                  
                }
                ?>
            </tbody>
          </table>
        </form>
      </div>
      <?php
        $q = "SELECT * FROM materialprices LEFT OUTER JOIN users ON user_id = mp_updatedby WHERE mp_material_id = {$GLOBALS['id']} ORDER BY mp_updatedate DESC";
        $r = mysqli_query($conn,$q);
      ?>
      <div class="col-md-6">
        <div class="boxheader">Price History</div>
          <table class="table table-striped tableborder table-condensed">
            <tr><th>Price</th><th>Date Updated</th><th>Updated By</th></tr>
            <tbody>
            <?php
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr><td>$' . $row['mp_price'] . '</td><td>' . date("n/j/Y", strtotime($row['mp_updatedate'])) . '</td><td>' . $row['user_first'] . '</td></tr>';
              }
            } else {
              echo '<tr><td colspan=3>No Price History</td></tr>';
            }
            ?>
            </tbody>
          </table>


    <?php do_documentcenter('materials',$GLOBALS['id'],10,$conn);?>
      </div>
    </div>

<?php
  if(($row['spectrophotometer'] ?? '') != '') {
    $obs = array();
    $q = "SELECT DISTINCT *
      FROM materials_qc_obs
      JOIN equipment on eq_id = mqc_spectro
      JOIN materials ON material_id = mqc_base_material
      WHERE mqc_material_id = $id
      AND mqc_deletedate IS NULL
      ORDER BY mqc_stampdate DESC";
//echo $q;
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      while($roww = mysqli_fetch_assoc($r)) {
        $obs[] = $roww;
      }
    }
?>

  <div class="row">
    <div class="col-12">
      <h4>Color QC Readings</h4>
    </div>
    <div class="col-12">
      <table class="table table-striped table-bordered table-condensed qc-table">
        <thead><tr><th>Type</th><th>Value</th></tr></thead>
      <?php
        $fields = array(
          "l",
          "a",
          "b",
          "de",
          "deCMC",
          'spectro',
          'base_material'
        );
//print_r($obs);

        foreach ($fields as $k => $v) {
          $nom = '';
          if($v != 'de' && $v!= 'deCMC' && $v!= 'spectro' && $v!= 'base_material') {
            $nom = $row['color_'.strtolower($v)];
          }
          echo '<tr><td>'.$v.'</td><td>'.$nom.'</td>';
          foreach ($obs as $kk => $vv) {
            (float)$val = $vv['mqc_'.strtolower($v)];
            if($v == 'spectro') {
              $val = $vv['eq_name'];
            } elseif($v == 'base_material') {
              $val = $vv['ItemCodeDesc'];
            }
            echo '<td class="text-center">'.$val.'</td>';
          }
          echo '</tr>';

        }

        echo '<tr><td></td><td></td>';
        foreach ($obs as $kk => $vv) {
          echo '<td class="text-center small font-weight-bold">'.date('g:ia', strtotime($vv['mqc_stampdate'])).'<br>'.date('n/j/Y', strtotime($vv['mqc_stampdate'])).'</td>';
        }
        echo '</tr>';
        
        if($_SESSION['user']['user_ut_id']==1) {
          echo '<tr><td></td><td></td>';
          foreach ($obs as $kk => $vv) {
            echo '<td class="text-center" data-id=""><a href="#" class="delete h4" data-type="qc_reading" data-name="this reading" data-id="'.$vv['mqc_id'].'" data-table="qc_color_observations" data-target="qc_color_observations" >&times;</a></td>';
          }
          echo '</tr>';
        }

        
      ?>
      </table>      
    </div>

  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#qc_record">
    Add Reading
  </button>

  </div>


<div class="modal fade" id="qc_record" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="" method="post">
      <input type="hidden" name="mqc_material_id" value="<?= $row['material_id'];?>">
      <input type="hidden" name="mqc_nom_l" value="<?= $row['color_l'];?>">
      <input type="hidden" name="mqc_nom_a" value="<?= $row['color_a'];?>">
      <input type="hidden" name="mqc_nom_b" value="<?= $row['color_b'];?>">
      <input type="hidden" name="base_material" value="<?= $row['base_material'];?>">
      <input type="hidden" name="spectrophotometer" value="<?= $row['spectrophotometer'];?>">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Reading</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-12">
              <table class="table table-striped table-bordered table-condensed">
                <thead><tr><th>Type</th><th>Value</th></tr></thead>
              <?php
                foreach ($fields as $k => $v) {
                  if($v != 'de' && $v != 'deCMC' && $v != 'spectro' && $v != 'base_material') {
                    echo '<tr><td>'.$v.'</td>';
                    echo '<td>'.$row['color_'.strtolower($v)].'</td>';
                    echo '<td><input type="text" name="mqc_'.strtolower($v).'" placeholder="Value" class="form-control" id="" autocomplete="off"></td>';
                    echo '</tr>';
                  }
                }
              ?>
              </table>
              <div class="row">
                <div class="col-12 py-2">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php
  }  // if($row['spectrophotometer'] != '') {

?>



<?php
    } else {
      $p = 0;
      $curpage = 1;
      if(isset($_GET['page'])) {
        $p = ($_GET['page']-1)*1000;
        $curpage=$_GET['page'];
      }
      $q = "SELECT COUNT(*) AS ct FROM materials";
      $r = mysqli_query($conn,$q);
      $ct = mysqli_fetch_assoc($r);

      $ct = $ct['ct'];

      $q = "SELECT *, CASE WHEN material_status=1 THEN 'Active' ELSE 'Inactive' END AS status, (SELECT mp_price FROM materialprices WHERE mp_material_id = material_id ORDER BY mp_updatedate DESC LIMIT 1) AS mp_price
        FROM materials LEFT OUTER JOIN materialcategories ON mc_id = material_mc_id 
        ORDER BY ItemCodeDesc LIMIT $p,1000";
      $r = mysqli_query($conn,$q);
//echo $q;
      $pages = ceil($ct/1000);

?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Materials<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>materials/add/"><i class="fal fa-plus"></i></a></span></div>
          <ul class="pagenav">
            <li class="pagenavtext">Page</li>
            <?php
              $i=1;
              while($i<=$pages) {
                $cur = '';
                if($curpage==$i) {
                  $cur = ' currentitem';
                }
                echo '<a href="' . $GLOBALS['base_url'] . 'materials/?page=' . $i . '"><li class="pagenavitem' . $cur . '">' . $i . '</li></a>';
                $i++;
              }
            ?>
            <li class="pagenavtext">&nbsp; &nbsp; &nbsp; &nbsp;</li>
          </ul>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>ItemCode</th><th>Description</th><th>Status</th><th>Category</th><th>Price</th><th></th></tr>
            </thead>
            <tbody>
              <?= table_data($r,array('ItemCode','ItemCodeDesc','status','mc_title','mp_price'),$page,'material',array('')); ?>
            </tbody>
          </table>
        </div>
      </div>
<?php
    }
?>


<?php
  include_once('./includes/footer.php');
?>



