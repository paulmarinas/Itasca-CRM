<?php
  include_once('./includes/header.php');

  if(isset($_POST['line_name'])) {
    if($_POST['line_id']==0) {
      $q = "INSERT INTO extrusionlines (line_name, line_notes) 
        SELECT '" . mysqli_escape_string($conn,$_POST['line_name']) . "','" . mysqli_escape_string($conn,$_POST['line_notes']) . "'";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE extrusionlines 
        SET line_name = '" . mysqli_escape_string($conn,$_POST['line_name']) . "',
          line_notes = '" . mysqli_escape_string($conn,$_POST['line_notes']) . "'
        WHERE line_id = {$_POST['line_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}lines/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
      $q = "SELECT * 
        FROM extrusionlines 
        LEFT OUTER JOIN schedule ON sched_line_id = line_id
          AND sched_starttime <= NOW() AND sched_endtime > NOW()
        LEFT OUTER JOIN orders ON order_id = sched_order_id
        LEFT OUTER JOIN parts ON part_id = order_part_id
        LEFT OUTER JOIN quotes ON quote_id = part_quote_id
        LEFT OUTER JOIN clients ON client_id = quote_client_id
        WHERE line_deletedate IS NULL 
        ORDER BY line_name";
      $r = mysqli_query($conn,$q);
//echo $q;
?>
      <div class="row">
        <div class="col-md-8">
          <div class="boxheader">Lines</div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Line</th><th>Notes</th><th>Currently</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'lines/edit/' . $row['line_id'] . '\'"><td>' . $row['line_name'] . '</td><td>' . $row['line_notes'] . '</td>
                      <td>';
                    if($row['sched_id']!='') {
                      echo '<a href="' . $GLOBALS['base_url'] .'orders/view/'.$row['order_id'].'">Part '.$row['part_number'].'<br>'.$row['client_customername'].'</a>';
                    }
                    echo '</td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
<?php
      $q = "SELECT * FROM extrusionlines WHERE line_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
?>

        <div class="col-md-4">
          <div class="boxheader"><?= ucfirst($GLOBALS['action']);?> Line</div>
          <form method="POST">
            <input type="hidden" name="line_id" value="<?=@$GLOBALS['id'];?>">
            <table class="table table-striped tableborder table-condensed">
              <tbody>
                <tr><td>Name</td><td><input type="text" name="line_name" placeholder="Name" class="form-control input-sm" size=40 value="<?=@$row['line_name'];?>"></td></tr>
                <tr><td>Notes</td><td><textarea name="line_notes" placeholder="Notes" class="form-control input-sm" style="width:100%;"><?=@$row['line_notes'];?></textarea></td></tr>
                <tr>
                  <td colspan="2">
                    <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>lines/'">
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



