<?php
  $page='Project Types';
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['projecttype_name']) && !isset($_POST['projecttype_id'])) {
    $q = "INSERT INTO wp_projecttypes (projecttype_name) SELECT '" . mysqli_escape_string($conn,$_POST['projecttype_name']) . "'";
    $r = mysqli_query($conn,$q);
  }
  if(isset($_POST['projecttype_name']) && isset($_POST['projecttype_id'])) {
    $q = "UPDATE wp_projecttypes SET projecttype_name = '" . mysqli_escape_string($conn,$_POST['projecttype_name']) . "' WHERE projecttype_id = {$_POST['projecttype_id']}";

    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}project-types/';</script>";
    }
  }

?>

    <div class="row">
      <div class="col-md-7">
        <div class="boxheader">Project Types</div>
        <table class="table table-striped tableborder table-condensed">
          <tr><th>Type</th><th>Actions</th></tr>

        <?php
          $q = "SELECT * FROM wp_projecttypes WHERE projecttype_deletedate IS NULL ORDER BY projecttype_name";
          $r = mysqli_query($conn,$q);

          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="exclude" data-id="' . $row['projecttype_id'] . '" data-name="' . $row['projecttype_name'] . '" data-table="wp_projecttypes">
                <td>' . $row['projecttype_name'] . '</td>
                <td><a href="' . $GLOBALS['base_url'] . 'project-types/edit/' . $row['projecttype_id'] . '">
                  <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit" title="Edit"></a>
                  <img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
            }
          }
        ?>
          <form name="projtypeform" action="" method="POST">
            <tr>
              <td><input type="text" class="form-control" name="projecttype_name" placeholder="Type"></td>
              <td><input type="submit" value="Save" class="form-control btn btn-primary btn-sm"></td></tr>
          </form>
        </table>
      </div>

<?php
  if($id) {
    $q = "SELECT * FROM wp_projecttypes WHERE projecttype_id = $id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $row = mysqli_fetch_assoc($r);
    }
  }

?>

      <div class="col-md-5">
        <form name="projtypeform" action="" method="POST">
          <input type="hidden" name="projecttype_id" value="<?=$id;?>">
          <table class="table table-striped tableborder table-condensed">
            <tr><th>Type</th></tr>
              <tr><td><input type="text" class="form-control" name="projecttype_name" placeholder="Type" value="<?php
              if (isset($row['projecttype_name']))
                echo $row['projecttype_name'];
              ?>"></td></tr>
              <tr><td colspan="2"><input type="submit" value="Save" class="form-control btn btn-primary btn-sm"> <a href="<?=$GLOBALS['base_url'];?>project-types/" class="link btn btn-primary">Cancel</a></td></tr>
          </table>
        </form>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
