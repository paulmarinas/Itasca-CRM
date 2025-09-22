<?php
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['mc_id'])) {
    if($_POST['mc_id']==0) {
      $_POST['mc_sort'] = (int)$_POST['mc_sort'];
      $q = "INSERT INTO materialcategories (mc_title, mc_sort) SELECT '".mysqli_escape_string($conn,$_POST['mc_title'])."', {$_POST['mc_sort']}";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE materialcategories SET ";
      foreach ($_POST as $k => $v) {
        if($k!='mc_id') {
          $q .= "$k = '$v', ";
        }
      }
      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE mc_id = {$_POST['mc_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
    }
    if($r==true) {
//      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}material-categories/view/" . $GLOBALS['id'] . "';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
  if($GLOBALS['action']!='') {
/*
  if($GLOBALS['action']=='add') {
?>
    <div class="row">
      <div class="col-md-6">
        <div class="boxheader">Add Material</div>
        <form method="POST">
          <input type="hidden" name="material_id" value="0">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>Customer No</td><td><input class="form-control" type="text" name="client_custno" autofocus required></td></tr>
              <tr><td>Client Name</td><td><input class="form-control" type="text" name="client_name" required></td></tr>
              <tr><td>Contact</td><td><input class="form-control" type="text" name="client_contact"></td></tr>
              <tr><td>Address 1</td><td><input class="form-control" type="text" name="client_address1"></td></tr>
              <tr><td>Address 2</td><td><input class="form-control" type="text" name="client_address2"></td></tr>
              <tr><td>City</td><td><input class="form-control" type="text" name="client_city"></td></tr>
              <tr>
              <tr><td>Zip Code</td><td><input class="form-control" type="text" name="client_zipcode"></td></tr>
                <td>
                  <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>clients/'">
                </td><td></td>
              </tr>
            </tbody>
          </table>
        </form>
      </div>
    </div>
<?php
  } else {
*/
//    if($GLOBALS['id']>0) {
      $q = "SELECT * FROM materialcategories WHERE mc_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
?>
    <div class="row">
      <div class="col-md-3">
        <div class="boxheader">Category</div>
        <form method="POST">
          <input type="hidden" name="mc_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>Title</td><td><?= data_val('mc_title',@$row,'',true,'',10,$class='form-control input-sm',$cssid='',$placeholder='Item Code',$extras='required','');?></td></tr>
              <tr><td>Sort</td><td><?= data_val('mc_sort',@$row,'',true,'',10,$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='required','');?></td></tr>
<?php
  if($GLOBALS['action']=='edit' || $GLOBALS['action']=='add') {
?>
              <tr>
                <td>
                  <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>material-categories/view/<?=$GLOBALS['id'];?>'">
                </td><td></td>
              </tr>

<?php

  } else {
?>
              <tr>
                <td>
                  <input type="button" value="Edit" class="btn btn-primary btn-xs" onclick="location.href='<?=$GLOBALS['base_url'];?>material-categories/edit/<?=$GLOBALS['id'];?>'">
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
      if(@$GLOBALS['id']>0) {
      $q = "SELECT *, (SELECT mp_price FROM materialprices WHERE mp_material_id = material_id ORDER BY mp_updatedate DESC LIMIT 1) AS mp_price FROM materials WHERE material_mc_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
?>
      <div class="col-md-6">
        <div class="boxheader">Associated Materials</div>
          <table class="table table-striped tableborder table-condensed table-hover">
            <tr><th>Item Code</th><th>Description</th><th>Price</th></tr>
            <tbody>
<?php
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'materials/view/' . $row['material_id'] . '\'"><td>' . $row['ItemCode'] . '</td><td>' . $row['ItemCodeDesc'] . '</td><td>$' . $row['mp_price'] . '</td></tr>';
              }
            } else {
              echo '<tr><td colspan=3>No Associated Materials</td></tr>';
            }
?>
            </tbody>
          </table>
      </div>
    </div>
<?php
      }
?>

    </div>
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

      $q = "SELECT * FROM materialcategories ORDER BY mc_sort";
      $r = mysqli_query($conn,$q);
//echo $q;
      $pages = ceil($ct/1000);

?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Material Categories<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>material-categories/add/"><img src="<?=$GLOBALS['base_url'];?>images/plus.png"></a></span></div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Title</th><th>Sort</th></tr>
            </thead>
            <tbody>
              <?= table_data($r,array('mc_title','mc_sort'),$page,'mc',array('')); ?>
            </tbody>
          </table>
        </div>
      </div>
<?php
    }
//  }
?>


<?php
  include_once('./includes/footer.php');
?>



