<?php
  $page='Customer Types';
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['ut_name']) && !isset($_POST['id'])) {
    $q = "INSERT INTO user_types (ut_name, ut_discount) SELECT '" . mysqli_escape_string($conn,$_POST['ut_name']) . "', '{$_POST['ut_discount']}'";
    $r = mysqli_query($conn,$q);
  }
  if(isset($_POST['id'])) {
    $q = "UPDATE user_types SET ut_name = '" . mysqli_escape_string($conn,$_POST['ut_name']) . "', ut_discount = '{$_POST['ut_discount']}' WHERE ut_id = {$_POST['id']}";
    $r = mysqli_query($conn,$q);
  }
  if(isset($_POST['ut_name'])) {
    echo '<script>window.location.href="' . $GLOBALS['base_url'] . 'user-types/";</script>';
  }
?>

    <div class="row">
      <div class="col-md-7">
        <div class="boxheader">User Types</div>
        <form action="" method="POST">
        <input type="hidden" name="id" value="">
        <table class="table table-striped tableborder table-condensed">
          <tr><th>Type</th><th>Discount</th><th>Actions</th></tr>

        <?php
          $q = "SELECT * FROM user_types WHERE ut_deletedate IS NULL ORDER BY ut_name";
          $r = mysqli_query($conn,$q);

          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="exclude" data-id="' . $row['ut_id'] . '" data-name="' . $row['ut_name'] . '" data-table="user_types">
                <td class="inp-switch" data-orig="' . $row['ut_name'] . '" data-field="ut_name">' . $row['ut_name'] . '</td>
                <td class="inp-switch" data-orig="' . $row['ut_discount'] . '" data-field="ut_discount">' . $row['ut_discount'] . '%</td>
                <td><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">';
              $q = "SELECT * FROM users WHERE user_ut_id = {$row['ut_id']}";
              $r2 = mysqli_query($conn,$q);
              if(mysqli_num_rows($r2)>0) {
                echo '';
              } else {
                echo '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete">';
              }
              echo '<input type="submit" class="wp-save btn btn-xs btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-xs btn-primary noshow" value="Cancel"></td></tr>';
            }
          }
        ?>
        </form>
          <form name="usertypeform" action="" method="POST">
            <tr>
              <td><input type="text" class="form-control" name="ut_name" placeholder="Type"></td><td><input type="text" class="form-control" placeholder="Discount" name="ut_discount"></td>
              <td><input type="submit" value="Save" class="form-control btn btn-primary btn-sm"></td></tr>
          </form>
        </table>
      </div>

      <div class="col-md-5">
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
