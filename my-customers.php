<?php
  include_once('./includes/header.php');

?>

<?php
  /* my customers */
  $custsort = @$_COOKIE['customers-view']=='Customer Type'?'client_ct_id, IFNULL(client_tier,100), client_customername':'IFNULL(client_tier,100), client_ct_id, client_customername';

  $q = "SELECT * FROM clients LEFT OUTER JOIN users ON user_id = client_user_id LEFT OUTER JOIN customer_types ON ct_id = client_ct_id WHERE client_customername <> '' AND client_deletedate IS NULL AND IFNULL(client_salescategory, 0) = 0 AND client_user_id = {$_SESSION['user']['user_id']} ORDER BY $custsort";
  $r = mysqli_query($conn,$q);

?>
      <div class="row">
        <div class="col-md-6">
          <div class="boxheader">My Customers<div class="floatright sortfields">Sort by: <form method="get"><input type="hidden" name="type" value="customers"><select name="sort" class="form-control customersort"><option>Tier</option><option <?= @$_COOKIE['customers-view']=='Customer Type'?'selected':'';?>>Customer Type</option></select></form></div></div>

          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Customer Name</th><th>Customer Type</th><th>Sales Tier</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '\'" data-id="' .$row['client_id'].'" data-name="'.$row['client_customername'].'" data-table="customers"><td>' . $row['client_customername'] . '</td><td>' . $row['ct_name'] . '</td><td>' . $row['client_tier'] . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>


<?php
  /* my prospects */
  $custsort = @$_COOKIE['prospects-view']=='Customer Type'?'client_ct_id, client_tier, client_customername':'client_tier, client_ct_id, client_customername';

  $q = "SELECT * FROM clients LEFT OUTER JOIN users ON user_id = client_user_id LEFT OUTER JOIN customer_types ON ct_id = client_ct_id WHERE client_customername <> '' AND client_deletedate IS NULL AND client_salescategory = 1 AND client_user_id = {$_SESSION['user']['user_id']} ORDER BY $custsort";
  $r = mysqli_query($conn,$q);

?>
        <div class="col-md-6">
          <div class="boxheader">My Prospects<div class="floatright sortfields">Sort by: <form method="get"><input type="hidden" name="type" value="prospects"><select name="sort" class="form-control customersort"><option>Tier</option><option <?= @$_COOKIE['prospects-view']=='Customer Type'?'selected':'';?>>Customer Type</option></select></form></div></div>

          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Prospect Name</th><th>Customer Type</th><th>Sales Tier</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '\'" data-id="' .$row['client_id'].'" data-name="'.$row['client_customername'].'" data-table="customers"><td>' . $row['client_customername'] . '</td><td>' . $row['ct_name'] . '</td><td>' . $row['client_tier'] . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>

<?php
  
  /* my clients */
  $custsort = @$_COOKIE['clients-view']=='Customer Type'?'client_ct_id, client_tier, client_customername':'client_tier, client_ct_id, client_customername';

  $q = "SELECT * FROM clients LEFT OUTER JOIN users ON user_id = client_user_id LEFT OUTER JOIN customer_types ON ct_id = client_ct_id WHERE client_customername <> '' AND client_deletedate IS NULL AND client_salescategory = 2 AND client_user_id = {$_SESSION['user']['user_id']} ORDER BY $custsort";
  $r = mysqli_query($conn,$q);

?>
        <div class="col-md-6">
          <div class="boxheader">My Clients<div class="floatright sortfields">Sort by: <form method="get"><input type="hidden" name="type" value="clients"><select name="sort" class="form-control customersort"><option>Tier</option><option <?= @$_COOKIE['clients-view']=='Customer Type'?'selected':'';?>>Customer Type</option></select></form></div></div>

          <table class="table table-striped table-hover tableborder table-condensed">
            <thead>
              <tr><th>Prospect Name</th><th>Customer Type</th><th>Sales Tier</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr onclick="location.href=\'' . $GLOBALS['base_url'] . 'customers/view/' . $row['client_id'] . '\'" data-id="' .$row['client_id'].'" data-name="'.$row['client_customername'].'" data-table="customers"><td>' . $row['client_customername'] . '</td><td>' . $row['ct_name'] . '</td><td>' . $row['client_tier'] . '</td><td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"></td></tr>';
                  }
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>


<?php
  include_once('./includes/footer.php');
?>



