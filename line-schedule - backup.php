<?php
  include_once('./includes/header.php');

  if(isset($_GET['type']) && $_GET['type']=='delete') {
    $q = "DELETE FROM lineschedule WHERE lsched_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}line-schedule/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['lsched_line_id'])) {
//print_r($_POST);
    foreach ($_POST['lsched_timein_date'] as $k => $v) {
      $in = date('Y-m-d H:i:00', strtotime($_POST['lsched_timein_date'][$k].' '.$_POST['lsched_timein_time'][$k]));
      $out = date('Y-m-d H:i:00', strtotime($_POST['lsched_timeout_date'][$k].' '.$_POST['lsched_timeout_time'][$k]));

      if($_POST['lsched_id']==0) {
        $q = "INSERT INTO lineschedule (lsched_line_id, lsched_type_id, lsched_name, lsched_timein, lsched_timeout, lsched_description, lsched_stampdate) 
          SELECT {$_POST['lsched_line_id']}, {$_POST['lsched_type_id']}, '" . mysqli_escape_string($conn,$_POST['lsched_name']) . "', '$in', '$out', '" . mysqli_escape_string($conn,$_POST['lsched_description'][$k]) . "', NOW()";
        $r = mysqli_query($conn,$q);
      } else {
        $q = "UPDATE lineschedule 
          SET 
            lsched_line_id = {$_POST['lsched_line_id']}, 
            lsched_type_id = {$_POST['lsched_type_id']}, 
            lsched_name = '" . mysqli_escape_string($conn,$_POST['lsched_name']) . "', 
            lsched_timein = '$in', 
            lsched_timeout = '$out', 
            lsched_description = '" . mysqli_escape_string($conn,$_POST['lsched_description'][$k]) . "', 
            lsched_stampdate = NOW()
          WHERE lsched_id = {$_POST['lsched_id']}";
        $r = mysqli_query($conn,$q);
      }

//echo $q;
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}line-schedule/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
  $q = "SELECT * FROM extrusionlines ORDER BY line_name";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $lines[] = $row;  
    }
  }

  $q = "SELECT * FROM linescheduletypes ORDER BY type_name";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $types[] = $row;  
    }
  }


  $q = "SELECT * 
    FROM lineschedule 
    JOIN extrusionlines ON line_id = lsched_line_id
    JOIN linescheduletypes ON type_id = lsched_type_id
    WHERE (lsched_timein > '".date('Y-m-d',time())."'
      OR lsched_timeout > '".date('Y-m-d',time())."')
    ORDER BY lsched_timein";
  $r = mysqli_query($conn,$q);
//echo $q;
?>
      <div class="row">
        <div class="col-md-8">
          <div class="boxheader">Schedule</div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Line</th><th>Role</th><th>Name</th><th>Sched In</th><th>Sched Out</th><th>Checked In</th><th>Checked Out</th><th>Description</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'line-schedule/edit/' . $row['lsched_id'] . '\'"><td>' . $row['line_name'] . '</td><td>' . $row['type_name'] . '</td><td>' . $row['lsched_name'] . '</td>
                      <td>'.date('n/j/y g:ia', strtotime($row['lsched_timein'])).'</td><td>'.date('n/j/y g:ia', strtotime($row['lsched_timeout'])).'</td>
                      <td>'.nullDate($row['lsched_checkin'], 'n/j/y g:ia', '').'</td><td>'.nullDate($row['lsched_checkout'], 'n/j/y g:ia', '').'</td>
                      <td>' . $row['lsched_description'] . '</td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
<?php
      $q = "SELECT * 
        FROM lineschedule 
        JOIN extrusionlines ON line_id = lsched_line_id
        JOIN linescheduletypes ON type_id = lsched_type_id 
        WHERE lsched_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
?>

        <div class="col-md-4">
          <div class="boxheader">Schedule</div>
          <form method="POST">
            <input type="hidden" name="lsched_id" value="<?= $GLOBALS['id'];?>">
            <table class="table table-striped tableborder table-condensed">
              <tbody>
                <tr><td>Line</td><td>
                  <select class="form-control" name="lsched_line_id" required>
                    <option value="">Select Line</option>
                    <?php
                      foreach ($lines as $k => $v) {
                      ?>
                        <option value="<?php echo $v['line_id'];?>" <?= @$row['lsched_line_id']==$v['line_id']?'selected':''?>><?php echo $v['line_name'];?></option>
                      <?php
                      }
                    ?>
                  </select>
                </td></tr>
                <tr><td>Type</td><td>
                  <select class="form-control" name="lsched_type_id" required>
                    <option value="">Select Type</option>
                    <?php
                      foreach ($types as $k => $v) {
                      ?>
                        <option value="<?php echo $v['type_id'];?>" <?= @$row['lsched_type_id']==$v['type_id']?'selected':''?>><?php echo $v['type_name'];?></option>
                      <?php
                      }
                    ?>
                  </select>
                </td></tr>
                <tr><td>Name</td><td><input type="text" name="lsched_name" class="form-control input-sm" placeholder="Worker Name" value="<?=@$row['lsched_name'];?>"></td></tr>
                <tr><td colspan="2">
                  <table class="table table-condensed time-table">
                    <tr><td>
                      Time In</td><td><input type="text" name="lsched_timein_date[]" class="form-control input-sm datepicker today" placeholder="In" value="<?=@$row['lsched_timein'];?>">
                        <select name="lsched_timein_time[]" class="form-control">
                          <?php
                            $in_time = @$row['lsched_timein']!=''?date('g:00a',strtotime(@$row['lsched_timein'])):'12:00pm';
                            foreach ($times as $k => $v) {
                            ?>
                              <option value="<?php echo $v;?>" <?= @$in_time==$v?'selected':''?>><?php echo $v;?></option>
                            <?php
                            }
                          ?>
                        </select>
                      </td></tr>
                      <tr><td>Time Out</td><td><input type="text" name="lsched_timeout_date[]" class="form-control input-sm datepicker today" placeholder="Out" value="<?=@$row['lsched_timeout'];?>">
                        <select name="lsched_timeout_time[]" class="form-control">
                          <?php
                            $out_time = @$row['lsched_timeout']!=''?date('g:00a',strtotime(@$row['lsched_timeout'])):'12:00pm';
                            foreach ($times as $k => $v) {
                            ?>
                              <option value="<?php echo $v;?>" <?= @$out_time==$v?'selected':''?>><?php echo $v;?></option>
                            <?php
                            }
                          ?>
                        </select>
                      </td></tr>
                      <tr><td>Description</td><td><textarea name="lsched_description[]" class="form-control input-sm" style="width:100%;height:40px;" placeholder="Description (optional)"><?=@$row['lsched_description'];?></textarea></td></tr>
                    </table>
                  </td>
                </tr>
                <tr><td colspan="2" align="right"><a href="#" class="addtime">Add Time Block</a></td></tr>
                <tr>
                  <td colspan="2">
                    <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>line-schedule/'">
                    <?php
                      if(@$row['lsched_id']!='') { ?>
                      <input class="btn btn-danger btn-sm float-right" type="button" value="Delete" onclick="location.href='<?=$GLOBALS['base_url'];?>line-schedule/?type=delete&id=<?=$row['lsched_id'];?>'">
                  <?php   } ?>
                  </td>
                </tr>
              </tbody>
            </table>
          </form>
        </div>
      </div>

<?php
  include_once('./includes/footer.php');
?>



