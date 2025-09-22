<?php
  $page='Reports';
  include_once('./includes/header.php');

?>

    <div class="row">
      <div class="col-md-7">
        <div class="boxheader">Reports</div>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/sales-reports/" class="">Sales Reports</a>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/activity-reports/" class="">Activity Reports</a>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/leads-reports/" class="">Leads Reports</a>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/picklist-report/" class="">Picklist Report</a>
          <br><a href="<?=$GLOBALS['base_url'];?>parts-search/" class="">Parts Search</a>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/full-activity/" class="">Full Activity Report</a>
          <br><a href="<?=$GLOBALS['base_url'];?>reports/user-quotes/" class="">User Quotes Report</a>        
          <br><a href="<?=$GLOBALS['base_url'];?>reports/die-run/" class="">Die Run Report</a>        
      </div>

    </div>

<?php
  include_once('./includes/footer.php');
?>
