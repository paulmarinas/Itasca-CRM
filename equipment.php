<?php
  include_once('./includes/header.php');

  if(isset($_POST['eq_name'])) {
    if(isset($_FILES['eq_image'])) {
      $target_path = $_SERVER['DOCUMENT_ROOT'] . $rootplus . "/uploads/equipment/";
      $target_path = $target_path . basename( $_FILES['eq_image']['name']); 

      if(move_uploaded_file($_FILES['eq_image']['tmp_name'], $target_path)) {
          $img = $_FILES['eq_image']['name'];
      } else {
          $img = $_POST['old_image'];
      }
    }


    if($_POST['eq_id']==0) {
      $q = "INSERT INTO equipment (eq_name, eq_eqtype_id, eq_image, eq_createdby, eq_createdate) 
        SELECT '" . mysqli_escape_string($conn,$_POST['eq_name']) . "', {$_POST['eq_eqtype_id']}, '{$img}', {$_SESSION['user']['user_id']}, NOW()";
      $r = mysqli_query($conn,$q);
  //echo $q;
    } else {
      $q = "UPDATE equipment 
        SET eq_name = '" . mysqli_escape_string($conn,$_POST['eq_name']) . "',
          eq_eqtype_id = {$_POST['eq_eqtype_id']},
          eq_image = '{$img}'
        WHERE eq_id = {$_POST['eq_id']}";
      $r = mysqli_query($conn,$q);
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}equipment/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
      $q = "SELECT * 
        FROM schedule 
        JOIN extrusionlines ON line_id = sched_line_id
        JOIN orders ON order_id = sched_order_id
        JOIN parts ON part_id = order_part_id
        WHERE sched_starttime <= NOW() AND
         sched_endtime > NOW()";
      $r = mysqli_query($conn,$q);
      $eq = array();
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $eq[] = $row;
        }
      }


      $q = "SELECT * FROM equipment 
        LEFT OUTER JOIN equipmenttypes ON eqtype_id = eq_eqtype_id 
        WHERE eq_deletedate IS NULL 
        ORDER BY eq_eqtype_id, eq_name";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-8">
          <div class="boxheader">Equipment</div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th></th><th>Equipment</th><th>Type</th><th>Currently</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $img = $row['eq_image']!=''?$GLOBALS['base_url'] . 'uploads/equipment/' . $row['eq_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'equipment/edit/' . $row['eq_id'] . '\'"><td><img src="' . $img . '" class="prod_image_list"></td><td>' . $row['eq_name'] . '</td><td>' . $row['eqtype_name'] . '</td>
                      <td>';
                    foreach ($eq as $k => $v) {
                      if ($v['sched_equip'])
                        $eqlist = json_decode($v['sched_equip']);
                      else 
                        $eqlist = '';

                      if(is_array($eqlist)) {
                        foreach ($eqlist as $kk => $vv) {
                          if($vv->value == $row['eq_id']) {
                            echo 'Line '.$v['line_name'] .' (<a href="'.$GLOBALS['base_url'].'orders/view/'.$v['order_id'].'">Part '.$v['part_number'].'</a>)<br>Until '.date('n/j/Y g:ia',strtotime($v['sched_endtime']));
                          }
                        }
                      }
//print_r($eqlist);
                    }
                    echo '</td>
                      </tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
<?php

    if($GLOBALS['id']>0) {
      $q = "SELECT * FROM equipment JOIN equipmenttypes ON eqtype_id = eq_eqtype_id WHERE eq_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
      $img = $row['eq_image']!=''?$GLOBALS['base_url'] . 'uploads/equipment/' . $row['eq_image']:$GLOBALS['base_url'] . 'images/noimage.jpg';
    }
?>

        <div class="col-md-4">
          <div class="boxheader"><?= ucfirst($GLOBALS['action']);?> Equipment
          <?php if($GLOBALS['action']=="edit") { ?>
              <span class="icon-grp"><img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="equip" data-name="<?=$row['eq_name'];?>" data-table="equipment" data-id="<?=@$id;?>"></span>
          <?php } ?>
          </div>
          <input type="hidden" name="old_image" value="<?=$row['eq_image'];?>">
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="eq_id" value="<?=@$GLOBALS['id'];?>">
            <img src="<?=$img;?>" style="max-width: 100%;height: auto;display: block;margin:0 auto;">
            <table class="table table-striped tableborder table-condensed">
              <tbody>
                <tr><td>Name</td><td><input type="text" name="eq_name" placeholder="Name" class="form-control input-sm" size=40 value="<?=@$row['eq_name'];?>"></td></tr>
                <tr><td>Type</td>
                  <td><select class="form-control" name="eq_eqtype_id">
                    <?php
                      $q = "SELECT * FROM equipmenttypes ORDER BY eqtype_name";
                      $rr = mysqli_query($conn,$q);
                      if(mysqli_num_rows($rr)>0) {
                        while($rrow = mysqli_fetch_assoc($rr)) {
                          $sel = '';
                          if((isset($row['eq_eqtype_id']) && isset($rrow['eqtype_id'])) && $row['eq_eqtype_id']==$rrow['eqtype_id']) {
                            $sel = "selected";
                          }
                          echo "<option ' . $sel . ' value='{$rrow['eqtype_id']}'>{$rrow['eqtype_name']}</option>";
                        }
                      }
                    ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td>Image</td><td><input type="file" name="eq_image" class="form-control input-sm"></td>
                </tr>

                <tr>
                  <td colspan="2">
                    <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>equipment/'">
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



