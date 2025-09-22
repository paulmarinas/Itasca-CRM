<?php
  include_once('./includes/header.php');

  if(isset($_POST['sr_name'])) {
    if(isset($_POST['sr_states']) && $_POST['sr_states']) {
      $states = implode(",", $_POST['sr_states']);
    } else {
      $states = '';
    }
    if($_POST['sr_id']==0) {
      $q = "INSERT INTO salesregions (sr_name, sr_user_id, sr_states) 
        SELECT '" . mysqli_escape_string($conn,$_POST['sr_name']) . "','" . $_POST['sr_user_id'] . "', '$states'";
      $r = mysqli_query($conn,$q);
    } else {
      $q = "UPDATE salesregions 
        SET sr_name = '" . mysqli_escape_string($conn,$_POST['sr_name']) . "',
          sr_user_id = '" . $_POST['sr_user_id'] . "',
          sr_states = '$states'
        WHERE sr_id = {$_POST['sr_id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}sales-regions/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
      $fullstates = array();
      $q = "SELECT * 
        FROM salesregions
        LEFT OUTER JOIN users ON user_id = sr_user_id
        ORDER BY sr_name";
      $r = mysqli_query($conn,$q);
//echo $q;
?>
      <div class="row">
        <div class="col-md-8">
          <div class="boxheader">Sales Regions<input class="btn btn-primary btn-sm headerbtn" type="button" value="Add" onclick="location.href='<?=$GLOBALS['base_url'];?>sales-regions/add/'"></div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Name</th><th>States</th><th nowrap>Sales Agent</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    $states = explode(",", @$row['sr_states']);
                    $states_text = '';
                    foreach ($states as $v) {
                      if (isset($state_list[$v]))
                        $states_text .= $state_list[$v].', ';
                      $fullstates[] = $v;
                    }
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] .'sales-regions/edit/' . $row['sr_id'] . '\'"><td>' . $row['sr_name'] . '</td><td>'.$states_text.'</td><td nowrap>' . $row['user_first'] . ' '.$row['user_last'].'</td>
                      <td>';
                    echo '</td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
          <?php
            $dups = [];
            $cnt_array = array_count_values($fullstates);
            foreach ($cnt_array as $k => $v) {
              if($v > 1) {
                $dups[] = $state_list[$k];
              }
            }
            if(sizeof($dups)>0) {
              echo "<span class='font-weight-bold'>Please note that the following states are included in more than one region: <br>";
              foreach ($dups as $k => $v) {
                echo '- '.$v .'<br>';
              }
              echo "</span>";
            }
          ?>
        </div>
<?php
      if($GLOBALS['action']!='') {

      $q = "SELECT * FROM salesregions WHERE sr_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
      
      if ($row && isset($row['sr_states']))
      $region_states = explode(",", @$row['sr_states']);
    else
        $region_states =[];
?>

        <div class="col-md-4">
          <div class="boxheader"><?= ucfirst($GLOBALS['action']);?> Region</div>
          <form method="POST">
            <input type="hidden" name="sr_id" value="<?=@$GLOBALS['id'];?>">
            <table class="table table-striped tableborder table-condensed">
              <tbody>
                <tr><td>Name</td><td><input type="text" name="sr_name" placeholder="Name" class="form-control input-sm" size=40 value="<?=@$row['sr_name'];?>"></td></tr>
                <tr><td>Sales Agent</td><td><?= data_val('sr_user_id',@$row,listUsers(@$row['user_id'],$conn),true,'',20,$class='form-control input-sm req',$cssid='',$placeholder='',$extras='','');?></td></tr>
                <tr><td colspan="2">
                  <div class="row px-4">
                  <?php
                    $state_list = array_filter($state_list);
                    foreach ($state_list as $k => $v) {
                      $checked = '';
                      if(@in_array($k, @$region_states)) {
                        $checked = 'checked';
                      }
                      echo '<div class="form-check col-6">
                        <input class="form-check-input" name="sr_states[]" type="checkbox" value="'.$k.'" id="'.$k.'" '.$checked.'>
                        <label class="form-check-label" for="'.$k.'">
                          '.$v.'
                        </label>
                      </div>';
                    }
                  ?>
                  </div>
                </td></tr>
                <tr>
                  <td colspan="2">
                    <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>sales-regions/'">
                  </td>
                </tr>
              </tbody>
            </table>
          </form>
        </div>
      </div>

<?php
      }
  include_once('./includes/footer.php');
?>



