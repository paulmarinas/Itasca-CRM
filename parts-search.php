<?php
  include_once('./includes/header.php');

?>


  <div class="row">
    <div class="col-md-12">
      <form method="get"><input type="search" name="search" placeholder="Part Number" class="form-control" autocomplete="off" value="<?php echo @$_GET['search'];?>"><input type="submit" value="Search" class="btn btn-default"></form>


<?php
  if(isset($_GET['search'])) {

  $q = "SELECT *
    FROM parts_inventory
    LIMIT 1";
  $rr = mysqli_query($conn,$q);

  $q = "SELECT *
    FROM parts_inventory
    WHERE PartNumber LIKE '%{$_GET['search']}%'
    ORDER BY PartNumber";
  $r = mysqli_query($conn,$q);

?>
      <div class="boxheader">Inventory Results<span class="icon-grp small font-weight-normal h6" style="letter-spacing: 0px; font-size:12px;">
      <?php
      if(mysqli_num_rows($rr)>0) {
        while($rrow = mysqli_fetch_assoc($rr)) {
          echo 'Updated: '.date("n/j/Y g:ia",strtotime($rrow['UpdateDate']));
          break;
        }
      }

      ?>
      </span></div>
      <table class="table table-striped tableborder table-condensed">
        <thead>
          <tr><th>Part Number</th><th>Description</th><th>Inventory</th><th>Unit of Measure</th></tr>
        </thead>
        <tbody>
          <?php
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr><td>'.$row['PartNumber'].'</td><td>'.$row['ItemDescription'].'</td><td>'.$row['SumOfWeight'].'</td><td>'.$row['UnitOfMeasure'].'</td></tr>';
              }
            }

           ?>
        </tbody>
      </table>
<?php
  }
?>

    </div>
  </div>
<?php
  include_once('./includes/footer.php');
?>



