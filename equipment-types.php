<?php
  include_once('./includes/header.php');

  if(isset($_POST['eqtype_name'])) {
    if($_POST['eqtype_id']==0) {
      $q = "INSERT INTO equipmenttypes (eqtype_name) 
        SELECT '" . mysqli_escape_string($conn,$_POST['eqtype_name']) . "'";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE equipmenttypes 
        SET eqtype_name = '" . mysqli_escape_string($conn,$_POST['eqtype_name']) . "'
        WHERE eqtype_id = {$_POST['eqtype_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}equipment-types/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
      $q = "SELECT * FROM equipmenttypes WHERE eqtype_deletedate IS NULL ORDER BY eqtype_name";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-8">
          <div class="boxheader">Equipment Types</div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Types</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'equipment-types/edit/' . $row['eqtype_id'] . '\'"><td>' . $row['eqtype_name'] . '</td><td></td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
<?php

//    if($GLOBALS['id']>0) {
      $q = "SELECT * FROM equipmenttypes WHERE eqtype_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
//    }
?>

        <div class="col-md-4">
          <div class="boxheader"><?= ucfirst($GLOBALS['action']);?> Equipment Type<span class="icon-grp"><img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="equiptype" data-name="<?=$row['eqtype_name'];?>" data-table="equipmenttypes" data-id="<?=@$id;?>"></span></div>
          <form method="POST">
            <input type="hidden" name="eqtype_id" value="<?=@$GLOBALS['id'];?>">
            <table class="table table-striped tableborder table-condensed">
              <tbody>
                <tr><td>Name</td><td><input type="text" name="eqtype_name" placeholder="Name" class="form-control input-sm" size=40 value="<?=@$row['eqtype_name'];?>"></td></tr>
                <tr>
                  <td colspan="2">
                    <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>equipment-types/'">
                  </td><td></td>
                </tr>
              </tbody>
            </table>
          </form>
        </div>
      </div>

<?php
  include_once('./includes/footer.php');
?>



