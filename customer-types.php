<?php
  $page='Customer Types';
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['ct_name']) && (!isset($_POST['ct_id']) || $_POST['ct_id']==0)) {
    $q = "INSERT INTO customer_types (ct_name, ct_discount,ct_createdate,ct_createdby) SELECT '" . mysqli_escape_string($conn,$_POST['ct_name']) . "', {$_POST['ct_discount']}, NOW(), {$_SESSION['user']['user_id']}";
    $r = mysqli_query($conn,$q);
  }
  if(isset($_POST['ct_name']) && isset($_POST['ct_id'])) {
    $q = "UPDATE customer_types SET ct_name = '" . mysqli_escape_string($conn,$_POST['ct_name']) . "', ct_discount = {$_POST['ct_discount']} WHERE ct_id = {$_POST['ct_id']}";

//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customer-types/';</script>";
    }
  }
  if(isset($_POST['ctsd_discount'])) {
    $q = "SELECT * FROM customer_type_series_discount WHERE ctsd_ct_id = {$_POST['ct_id']} AND ctsd_wp_id = {$_POST['wp_id']}";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      echo 'This Customer Type already has a discount record for this Series.';
    } else {
      $q = "INSERT INTO customer_type_series_discount (ctsd_ct_id, ctsd_wp_id, ctsd_discount) SELECT {$_POST['ct_id']}, {$_POST['wp_id']}, {$_POST['ctsd_discount']}";
      $r = mysqli_query($conn,$q);
    }
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}customer-types/edit/{$_POST['ct_id']}';</script>";
    }
  }

?>

    <div class="row">
      <div class="col-md-7">
        <div class="boxheader">Customer Types</div>
        <table class="table table-striped tableborder table-condensed">
          <tr><th>Type</th><th>Discount</th><th>Actions</th></tr>

        <?php
          $q = "SELECT * FROM customer_types WHERE ct_deletedate IS NULL ORDER BY ct_name";
          $r = mysqli_query($conn,$q);

          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="exclude" data-id="' . $row['ct_id'] . '" data-name="' . $row['ct_name'] . '" data-table="customer_types">
                <td>' . $row['ct_name'] . '</td><td>' . (float)$row['ct_discount'] . '%</td><td><a href="' . $GLOBALS['base_url'] . 'customer-types/edit/' . $row['ct_id'] . '"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit" title="Edit"><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
              $q = "SELECT * FROM customer_type_series_discount JOIN wp_series ON wp_id = ctsd_wp_id WHERE ctsd_ct_id = {$row['ct_id']} ORDER BY wp_sort";
              $rr = mysqli_query($conn,$q);
              if(mysqli_num_rows($rr)>0) {
                echo '<tr><td colspan="3"><table class="table table-condensed">';
                while($rrow = mysqli_fetch_assoc($rr)) {
                  echo '<tr><td width="35%" style="padding:0 20px;"> &bull; ' . $rrow['wp_name'] . '</td><td>' . (float)$rrow['ctsd_discount'] . '%</td></tr>';
                }
                echo '</table></td></tr>';
              }

            }
          }
        ?>
          <form name="custtypeform" action="" method="POST">
            <tr>
              <td><input type="text" class="form-control" name="ct_name" placeholder="Type"></td><td><input type="text" class="form-control" placeholder="Discount" name="ct_discount"></td>
              <td><input type="submit" value="Save" class="form-control btn btn-primary btn-sm"></td></tr>
          </form>
        </table>
      </div>

<?php
  if($id) {
    $q = "SELECT * FROM customer_types WHERE ct_id = $id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }
  }

?>

      <div class="col-md-5">
          <form name="custtypeform" action="" method="POST">
            <input type="hidden" name="ct_id" value="<?=$id;?>">
            <table class="table table-striped tableborder table-condensed">
              <tr><th>Type</th><th>Discount</th></tr>
                <tr><td><input type="text" class="form-control" name="ct_name" placeholder="Type" value="<?php
                  if (isset($row['ct_name']))
                echo $row['ct_name'];
                ?>"></td>
                <td><input type="text" class="form-control" placeholder="Discount" name="ct_discount" value="<?php
                if (isset($row['ct_discount']))
                echo $row['ct_discount'];
                ?>"></td></tr>
                <tr><td colspan="2"><input type="submit" value="Save" class="form-control btn btn-primary btn-sm"></td></tr>
            </table>
          </form>
          <form name="custtypediscform" action="" method="POST">
            <input type="hidden" name="ct_id" value="<?=$id;?>">
            <table class="table table-striped table-condensed">
              <tr><th>Series</th><th>Discount</th><th></th></tr>
              <?php
                if($id>0) {
                  $q = "SELECT * FROM customer_type_series_discount JOIN wp_series ON wp_id = ctsd_wp_id WHERE ctsd_ct_id = $id ORDER BY wp_sort";
                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      echo '<tr data-id="' . $row['ctsd_id'] . '" data-table="customer_type_series_discount"><td>' . $row['wp_name'] . '</td><td>' . (float)$row['ctsd_discount'] . '%</td><td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                    }
                  }
              ?>
                  <tr><td><?php echo listSeries(0,$conn); ?></td><td><input type="text" class="form-control" name="ctsd_discount" placeholder="Discount"></td><td><input type="submit" value="Save" class="btn-primary btn"></td></tr>
              <?php  
                }
              ?>
            </table>
          </form>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
