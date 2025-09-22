<?php
  include_once('./includes/header.php');

  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['user_first'])) {
    if($_POST['user_id']==0) {
      $q = "INSERT INTO users (user_first, user_last, user_email, user_status, user_type, user_lists) SELECT ";
      foreach ($_POST as $k => $v) {
        if($k!='user_id' && $k!='user_lists' && $k != 'new_password') {
          $q .= "'$v', ";
        }
      }

      $l = 0;
      if(isset($_POST['user_lists'])) {
        $l = 1;
      }
      
      $q .= "$l, ";

      $q = substr($q, 0, strlen($q)-2);
      $r = mysqli_query($conn,$q);
    } else {

      $l = 0;
      if(isset($_POST['user_lists'])) {
        $l = 1;
      }

      $q = "UPDATE users SET user_lists = $l, ";

      foreach ($_POST as $k => $v) {
        if($k!='user_id' && $k!='user_lists' && $k!='password-reset' && $k != 'new_password') {
          $q .= "$k = '$v', ";
        } elseif($k == 'password-reset') {
          $q .= "user_password = '', ";
        }
      }

      if (isset($_POST['new_password'])) {
        $new_password = $_POST['new_password'];
        if (!empty($new_password)) {
          $q .= "user_password = '" . md5($new_password) . "', ";
        }
      }

      $q = substr($q, 0, strlen($q)-2);
      $q .= " WHERE user_id = {$_POST['user_id']}";
      $r = mysqli_query($conn,$q);
    }
//echo $q;
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}users/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
  if($GLOBALS['action']=='add') {
?>
    <div class="row">
      <div class="col-md-6">
        <div class="boxheader">Add User</div>
        <form method="POST">
          <input type="hidden" name="user_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>First Name</td><td><input class="form-control" type="text" name="user_first" autofocus required></td></tr>
              <tr><td>Last Name</td><td><input class="form-control" type="text" name="user_last" required></td></tr>
              <tr><td>Email Address</td><td><input class="form-control" type="text" name="user_email" required></td></tr>
              <tr><td>Status</td>
                <td><select class="form-control" name="user_status">
                  <?php
                    foreach(user_statuses() as $v) {
                      echo "<option value='{$v}'>{$v}</option>";
                    }
                  ?>
                  </select>
                </td>
              </tr>

              <tr><td>User Type</td>
                <td><select class="form-control" name="user_ut_id">
                  <?php
                    foreach(user_types($conn) as $k=>$v) {
                      echo "<option value='{$k}'>{$v}</option>";
                    }
                  ?>
                  </select>
                </td>
              </tr>
              <tr><td>Display in Dropdowns</td><td><input class="form-control" type="checkbox" name="user_lists" value="1" checked></td></tr>
              <tr>
                <td>
                  <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>users/'">
                </td><td></td>
              </tr>
            </tbody>
          </table>
        </form>
      </div>
    </div>
<?php
  } else {
    if($GLOBALS['id']>0) {
      $q = "SELECT * FROM users WHERE user_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
      $row = mysqli_fetch_assoc($r);
      $lists = '';
      if($row['user_lists'] > 0) {
        $lists = 'checked';
      }
?>
    <div class="row">
      <div class="col-md-6">
        <div class="boxheader">Edit User</div>
        <form method="POST">
          <input type="hidden" name="user_id" value="<?=$GLOBALS['id'];?>">
          <table class="table table-striped tableborder table-condensed">
            <tbody>
              <tr><td>First Name</td><td><input class="form-control" type="text" name="user_first" value="<?=$row['user_first'];?>" required></td></tr>
              <tr><td>Last Name</td><td><input class="form-control" type="text" name="user_last" value="<?=$row['user_last'];?>" required></td></tr>
              <tr><td>Email Address</td><td><input class="form-control" type="text" name="user_email" value="<?=$row['user_email'];?>" required></td></tr>
              <?php
                if($_SESSION['user']['user_ut_id']==1 && ($_SESSION['user']['user_type'] == 1 || $_SESSION['user']['user_type'] == 'Admin')) {
              ?>
                  <tr><td>Password</td><td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="" id="password" name="password-reset">
                      <label class="form-check-label" for="password">
                        Clear Password
                      </label>
                    </div>
                  </td></tr>
                  <tr>
                    <td>Set New Password<br>(Leave blank otherwise)</td>
                    <td><input type="text" name="new_password" value=""></td>
                  </tr>
              <?php
                }
              ?>
              <tr><td>Status</td>
                <td><select class="form-control" name="user_status">
                  <?php
                    foreach(user_statuses() as $v) {
                      $sel = $v==$row['user_status']?'selected':'';
                      echo "<option value='{$v}' {$sel}>{$v}</option>";
                    }
                  ?>
                  </select>
                </td>
              </tr>

              <tr><td>User Type</td>
                <td><select class="form-control" name="user_ut_id">
                  <?php
                    foreach(user_types($conn) as $k => $v) {
                      $sel = $k==$row['user_ut_id']?'selected':'';
                      echo "<option value='{$k}' {$sel}>{$v}</option>";
                    }
                  ?>
                  </select>
                </td>
              </tr>
              <tr><td>Display in Dropdowns</td><td><input class="form-control" type="checkbox" name="user_lists" value="<?=$row['user_lists'];?>" <?php echo $lists;?>></td></tr>
              <tr>
                <td>
                  <input class="btn btn-primary btn-sm" type="submit" value="Save"> <input class="btn btn-primary btn-sm" type="button" value="Cancel" onclick="location.href='<?=$GLOBALS['base_url'];?>users/'">
                </td><td></td>
              </tr>
            </tbody>
          </table>


          <div class="modal fade" id="passwordModal" tabindex="-1" role="dialog" aria-labelledby="passwordModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="approvalModalTitle">Clear Password</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <span class="">Are you sure you want to clear <?=$row['user_first'];?>'s password?</span>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary password-btn" data-dismiss="modal" data-action="undo">Undo</button>
                  <button type="button" class="btn btn-primary password-btn" data-action="do">Proceed</button>
                </div>
              </div>
            </div>
          </div>


        </form>
      </div>
    </div>

<?php      
    } else {
      $q = "SELECT * FROM users WHERE user_deletedate IS NULL ORDER BY user_status DESC, user_first";
      $r = mysqli_query($conn,$q);
?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Users<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>users/add/"><img src="<?=$GLOBALS['base_url'];?>images/plus.png" title="Add User"></a></span></div>
          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>First Name</th><th>Last Name</th><th>Email Address</th><th>Status</th><th>User Type</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?= table_data($r,array('user_first','user_last','user_email', 'user_status','user_type'),$page,'user',array('d','p'),$conn); ?>
            </tbody>
          </table>
        </div>
      </div>
<?php
    }
  }
?>


<?php
  include_once('./includes/footer.php');
?>



