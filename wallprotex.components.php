<?php
  $page_set='wallprotex.components';
  include_once('./includes/header.php');

  if(isset($_POST['wp_wpcat_id'])) {
    $q = "UPDATE wp_series SET wp_wpcat_id = {$_POST['wp_wpcat_id']}, wp_name = '" . mysqli_escape_string($conn,$_POST['wp_name']) . "', wp_description = '" . mysqli_escape_string($conn,$_POST['wp_description']) . "',
      wp_variant = '" . mysqli_escape_string($conn,$_POST['wp_variant']) . "' WHERE wp_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);
  }

?>

    <div class="row">
      <div class="col-md-2">
        
      <br><br><ul class="wp-admin">
        <li onclick="location.href='?t=product'" class="<?=@$_GET['t']=='product'?'active':'';?>">Product</li>
        <li onclick="location.href='?t=type'" class="<?=@$_GET['t']=='type'?'active':'';?>">Type</li>
        <li onclick="location.href='?t=style'" class="<?=@$_GET['t']=='style'?'active':'';?>">Style</li>
        <li onclick="location.href='?t=size'" class="<?=@$_GET['t']=='size'?'active':'';?>">Size</li>
        <li onclick="location.href='?t=series'" class="<?=@$_GET['t']=='series'?'active':'';?>">Series</li>
        <!-- <li onclick="location.href='?t=sub-series'" class="<?=@$_GET['t']=='sub-series'?'active':'';?>">Sub-Series</li> -->
        <li onclick="location.href='?t=lengths'" class="<?=@$_GET['t']=='lengths'?'active':'';?>">Lengths</li>
        <li onclick="location.href='?t=colors'" class="<?=@$_GET['t']=='colors'?'active':'';?>">Colors</li>
        <li onclick="location.href='?t=hardware'" class="<?=@$_GET['t']=='hardware'?'active':'';?>">Hardware</li>
      </ul>
      </div>

      <div class="col-md-10">
        <div class="boxheader"><?=@ucfirst($_GET['t']);?></div>
        <form action="" method="post" id="wpform" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo @$_GET['id']!=''?$_GET['id']:0;?>">
        <table class="table table-striped tableborder table-condensed sortable sort-table">

          <?php
            if(isset($_GET['t']) && $_GET['t']=='product') {
              $q = "SELECT * FROM wp_category WHERE wpcat_deletedate IS NULL ORDER BY wpcat_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Category</th><th>Code</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_category">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="category_' . $row['wpcat_id'] . '" data-id="' . $row['wpcat_id'] . '" data-name="' . $row['wpcat_name'] . '" data-table="wp_category">
                    <td class="inp-switch" data-orig="' . $row['wpcat_name'] . '" data-field="wpcat_name">' . $row['wpcat_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpcat_code'] . '" data-field="wpcat_code" size=8>' . $row['wpcat_code'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow"><td><input type="text" name="wpcat_name" class="form-control wpfield req" placeholder="Category Name"></td>
                <td><input type="text" name="wpcat_code" class="form-control wpfield req" placeholder="Code" size=8></td><td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
            } elseif(isset($_GET['t']) && $_GET['t']=='type') {
              $q = "SELECT * FROM wp_cat2 WHERE wpcat2_deletedate IS NULL ORDER BY wpcat2_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Category</th><th>Code</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_cat2">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="cat2_' . $row['wpcat2_id'] . '" data-id="' . $row['wpcat2_id'] . '" data-name="' . $row['wpcat2_name'] . '" data-table="wp_cat2">
                    <td class="inp-switch" data-orig="' . $row['wpcat2_name'] . '" data-field="wpcat2_name">' . $row['wpcat2_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpcat2_code'] . '" data-field="wpcat2_code" size=8>' . $row['wpcat2_code'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '<tr class="exclude addrow"><td><input type="text" name="wpcat2_name" class="form-control wpfield req" placeholder="Category Name"></td>
                <td><input type="text" name="wpcat2_code" class="form-control wpfield req" placeholder="Code" size=8></td><td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
            } elseif(isset($_GET['t']) && $_GET['t']=='style') {
              $q = "SELECT * FROM wp_cat3 WHERE wpcat3_deletedate IS NULL ORDER BY wpcat3_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Category</th><th>Code</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_cat3">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="cat3_' . $row['wpcat3_id'] . '" data-id="' . $row['wpcat3_id'] . '" data-name="' . $row['wpcat3_name'] . '" data-table="wp_cat3">
                    <td class="inp-switch" data-orig="' . $row['wpcat3_name'] . '" data-field="wpcat3_name">' . $row['wpcat3_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpcat3_code'] . '" data-field="wpcat3_code" size=8>' . $row['wpcat3_code'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow"><td><input type="text" name="wpcat3_name" class="form-control wpfield req" placeholder="Category Name"></td>
                <td><input type="text" name="wpcat3_code" class="form-control wpfield req" placeholder="Code" size=8></td><td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';

            } elseif(isset($_GET['t']) && $_GET['t']=='series') {
              if(isset($_GET['id']) && $_GET['id']!='') {
                $q = "SELECT * FROM wp_series LEFT OUTER JOIN wp_category ON wpcat_id = wp_wpcat_id WHERE wp_id = {$_GET['id']}";
                $r = mysqli_query($conn,$q);

                $roww = mysqli_fetch_assoc($r);
                echo '<form action=""><tbody><tr><td>Name:</td><td><input type="text" name="wp_name" value="' . $roww['wp_name'] . '" class="form-control"></td></tr>
                  <tr><td>Category:</td><td>' . listCategories($_GET['id'],$conn) . '</td></tr>
                  <tr><td>Description:</td><td><input type="text" name="wp_description" value="' . $roww['wp_description'] . '" class="form-control" size=50></td></tr>
                  <tr><td>Variant:</td><td><input type="text" name="wp_variant" value="' . $roww['wp_variant'] . '" class="form-control" size=50></td></tr>
                  <tr><td></td><td><input type="submit" class="btn-primary btn-sm" value="Save"></td></tr></tbody></form></table>';

                echo '<table><tr><td colspan=2><div class="boxheader">Colors</div>';
                listColors($_GET['id'],$conn);
                echo '</td></tr>
                  <tr><td colspan=2><div class="boxheader">Width</div>';
                listWidths($_GET['id'],$conn);
                echo '</td></tr>
                  <tr><td colspan=2><div class="boxheader">Lengths</div>';
                listLengths($_GET['id'],$conn);
                echo '</td></tr>
                  <tr><td colspan=2><div class="boxheader">Hardware</div>';
                listHardware($_GET['id'],$conn);
                echo '</td></tr>';
              } else {
                $q = "SELECT * FROM wp_series LEFT OUTER JOIN wp_category ON wpcat_id = wp_wpcat_id WHERE wp_deletedate IS NULL ORDER BY wp_sort";
                $r = mysqli_query($conn,$q);
                echo '<thead><tr class="exclude"><th>Series Name</th><th>Category</th><th>Description</th><th>Variant</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                  <input type="hidden" name="wptable" value="wp_series">
                  <tbody>';
                if(mysqli_num_rows($r)>0) {
                  while($row = mysqli_fetch_assoc($r)) {
                    echo '<tr id="series_' . $row['wp_id'] . '" data-id="' . $row['wp_id'] . '" data-name="' . $row['wp_name'] . '" data-table="wp_series">
                      <td class="inp-switch" data-orig="' . $row['wp_name'] . '" data-field="wp_name">' . $row['wp_name'] . '</td>
                      <td>' . $row['wpcat_name'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wp_description'] . '" data-field="wp_description">' . $row['wp_description'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wp_variant'] . '" data-field="wp_variant">' . $row['wp_variant'] . '</td>
                      <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                      <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                       <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                  }
                }
                echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow">
                  <td><input type="text" name="wp_name" class="form-control wpfield req" placeholder="Series Name" size="10"></td>
                  <td></td>
                  <td><input type="text" name="wp_description" class="form-control wpfield req" placeholder="Description"></td>
                  <td><input type="text" name="wp_variant" class="form-control wpfield" placeholder="Variant"></td>
                  <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
                
              }
            } elseif(isset($_GET['t']) && $_GET['t']=='size') {
              $q = "SELECT * FROM wp_widths WHERE wpw_deletedate IS NULL ORDER BY wpw_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Code</th><th>Name</th><th>Alternate Name</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_widths">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="width_' . $row['wpw_id'] . '" data-id="' . $row['wpw_id'] . '" data-name="' . $row['wpw_name'] . '" data-table="wp_widths">
                    <td class="inp-switch" data-orig="' . $row['wpw_code'] . '" data-field="wpw_code">' . $row['wpw_code'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpw_name'] . '" data-field="wpw_name">' . $row['wpw_name'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpw_altname'] . '" data-field="wpw_altname">' . $row['wpw_altname'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow">
                <td><input type="text" name="wpw_code" class="form-control wpfield req" placeholder="Code"></td>
                <td><input type="text" name="wpw_name" class="form-control wpfield req" placeholder="Name"></td>
                <td><input type="text" name="wpw_altname" class="form-control wpfield req" placeholder="Alternate Name"></td>
                <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';

            } elseif(isset($_GET['t']) && $_GET['t']=='lengths') {
              $q = "SELECT * FROM wp_lengths WHERE wpl_deletedate IS NULL ORDER BY wpl_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Code</th><th>Feet</th><th>Inches</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_lengths">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="length_' . $row['wpl_id'] . '" data-id="' . $row['wpl_id'] . '" data-name="' . $row['wpl_name'] . '" data-table="wp_lengths">
                    <td class="inp-switch" data-orig="' . $row['wpl_code'] . '" data-field="wpl_code">' . $row['wpl_code'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpl_feet'] . '" data-field="wpl_feet">' . $row['wpl_feet'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wpl_inches'] . '" data-field="wpl_inches">' . $row['wpl_inches'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow">
                <td><input type="text" name="wpl_code" class="form-control wpfield req" placeholder="Code"></td>
                <td><input type="text" name="wpl_feet" class="form-control wpfield req" placeholder="Feet"></td>
                <td><input type="text" name="wpl_inches" class="form-control wpfield req" placeholder="Inches"></td>
                <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';

            } elseif(isset($_GET['t']) && $_GET['t']=='colors') {
              $q = "SELECT * FROM wp_options WHERE option_name = 'premium color upcharge'";
              $r = mysqli_query($conn,$q);

              $rowv = mysqli_fetch_assoc($r);

              echo '<tbody class="avoid-sort"><tr><td><b>Premium Charge</b></td><td colspan="7"><input type="text" class="form-control input-sm premiumcharge" name="wp_option_color" value="' . $rowv['option_valuedec'] . '" placeholder="Premium Charge" size=10>%</td></tr></tbody>';

              $q = "SELECT * FROM wp_colors WHERE wpc_deletedate IS NULL ORDER BY wpc_palette, wpc_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Code</th><th>Swatch</th><th>Name</th><th width="80">Premium</th><th>Palette</th><th class="sorter-false">Notes</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_colors">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  if($row['wpc_premium']==1) {
                    $prem = "Yes";
                    $premchecked = 'checked';
                  } else {
                    $prem = "No";
                    $premchecked = '';
                  }
                  $swatch = $picker = '';
                  if($row['wpc_hex']!='') {
                    $swatch = 'background:'.$row['wpc_hex'];
                    $picker = '<div class="colorpicker" color="'.$row['wpc_hex'].'"></div><input type="hidden" name="wpc_hex" value="'.$row['wpc_hex'].'">';
                  }

                  if($row['wpc_swatch']!='') {
                    $swatch = 'background:url(\''.$GLOBALS['base_url'].'uploads/swatches/'.$row['wpc_swatch'].'\') center center / cover';
                  }
                  if(@$_GET['action']=='edit' && @$_GET['id']==$row['wpc_id']) {
                    $default = $row['wpc_hex']==''?'#ccc':$row['wpc_hex'];
                    $picker = '<div class="colorpicker" color="'.$default.'"></div><input type="hidden" name="wpc_hex" value="">';
                    $swatch = '<input type="file" name="wpc_swatch" class="form-control">';
                  }
                  if(@$_GET['action'] == 'edit' && @$_GET['id'] == $row['wpc_id']) {
                    echo '<tr id="color_' . $row['wpc_id'] . '" data-id="' . $row['wpc_id'] . '" data-name="' . $row['wpc_name'] . '" data-table="wp_colors">
                      <td><input type="text" name="wpc_code" value="' . $row['wpc_code'] . '" class="form-control" placeholder="Code"></td>
                      <td>' . $picker . $swatch. '</td>
                      <td><input type="text" name="wpc_name" value="' . $row['wpc_name'] . '" class="form-control" placeholder="Name"></td>
                      <td><input type="checkbox" '.$premchecked.' name="wpc_premium" class="form-control"></td>
                      <td><input type="text" name="wpc_palette" value="' . $row['wpc_palette'] . '" class="form-control" placeholder="Palette"></td>
                      <td><input type="text" name="wpc_notes" value="' . $row['wpc_notes'] . '" class="form-control" placeholder="Notes"></td>
                      <td></td>
                      <td>';
                  } else {
                    echo '<tr id="color_' . $row['wpc_id'] . '" data-id="' . $row['wpc_id'] . '" data-name="' . $row['wpc_name'] . '" data-table="wp_colors">
                      <td class="inp-switch" data-orig="' . $row['wpc_code'] . '" data-field="wpc_code">' . $row['wpc_code'] . '</td>
                      <td style="'.$swatch.'"></td>
                      <td class="inp-switch" data-orig="' . $row['wpc_name'] . '" data-field="wpc_name">' . $row['wpc_name'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpc_premium'] . '" data-field="wpc_premium" data-type="checkbox">' . $prem . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpc_palette'] . '" data-field="wpc_palette">' . $row['wpc_palette'] . '</td>
                      <td class="inp-switch" data-orig="' . $row['wpc_notes'] . '" data-field="wpc_notes">' . $row['wpc_notes'] . '</td>
                      <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                      <td nowrap>';
                  }

                  if(@$_GET['action']=='edit') {
                    if(@$_GET['id'] == $row['wpc_id']) {
                      echo '<input type="button" class="wp-save btn btn-sm btn-primary" value="Save"> <a href="' . $GLOBALS['base_url'] . 'wallprotex/components/?t=colors"><input type="button" class="wp-cancel btn btn-sm btn-primary" value="Cancel"></a>';
                    }
                  } else {
                    echo '<img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> 
                      <a href="' . $GLOBALS['base_url'] . 'wallprotex/components/?t=colors&action=edit&id='.$row['wpc_id'].'"><img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit" title="Edit"></a>';
                  }
                  
                  echo '</td></tr>';
                }
              }
              echo '</tbody>';
              if(@$_GET['action']!='edit') {
                echo  '<tbody class="avoid-sort"><tr class="exclude addrow">
                  <td><input type="text" name="wpc_code" class="form-control wpfield req" placeholder="Code" size=8></td>
                  <td><div class="colorpicker" color="#999999"></div><input type="hidden" name="wpc_hex" class="form-control wpfield"><input type="file" name="wpc_swatch"></td>
                  <td><input type="text" name="wpc_name" class="form-control wpfield req" placeholder="Name"></td>
                  <td><input type="checkbox" name="wpc_premium" class="form-control wpfield req" placeholder="Premium"></td>
                  <td><input type="text" name="wpc_palette" class="form-control wpfield req" placeholder="Palette"></td>
                  <td><input type="text" name="wpc_notes" class="form-control wpfield" placeholder="Notes"></td>
                  <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr></tbody>';
              }

            } elseif(isset($_GET['t']) && $_GET['t']=='hardware') {
              $q = "SELECT * FROM wp_hardware WHERE wph_deletedate IS NULL ORDER BY wph_sort";
              $r = mysqli_query($conn,$q);
              echo '<thead><tr class="exclude"><th>Code</th><th>Name</th><th class="sorter-false">Sort</th><th class="sorter-false">Actions</th></tr></thead>
                <input type="hidden" name="wptable" value="wp_hardware">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="hardware_' . $row['wph_id'] . '" data-id="' . $row['wph_id'] . '" data-name="' . $row['wph_name'] . '" data-table="wp_hardware">
                    <td class="inp-switch" data-orig="' . $row['wph_code'] . '" data-field="wph_code">' . $row['wph_code'] . '</td>
                    <td class="inp-switch" data-orig="' . $row['wph_name'] . '" data-field="wph_name">' . $row['wph_name'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }

              echo '</tbody><tbody class="avoid-sort"><tr class="exclude addrow">
                <td><input type="text" name="wph_code" class="form-control wpfield req" placeholder="Code"></td>
                <td><input type="text" name="wph_name" class="form-control wpfield req" placeholder="Name"></td>
                <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';

            } elseif(isset($_GET['t']) && $_GET['t']=='sub-series') {
              $q = "SELECT * FROM wp_subseries WHERE wpss_deletedate IS NULL ORDER BY wpss_sort";
              $r = mysqli_query($conn,$q);
              echo '<tr class="exclude"><th>Name</th><th>Sort</th><th>Actions</th></tr>
                <input type="hidden" name="wptable" value="wp_subseries">
                <tbody>';
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  echo '<tr id="hardware_' . $row['wpss_id'] . '" data-id="' . $row['wpss_id'] . '" data-name="' . $row['wpss_name'] . '" data-table="wp_subseries">
                    <td class="inp-switch" data-orig="' . $row['wpss_name'] . '" data-field="wpss_name">' . $row['wpss_name'] . '</td>
                    <td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td>
                    <td><img src="' . $GLOBALS['base_url'] . 'images/minus.png" class="delete" title="Delete"> <img src="' . $GLOBALS['base_url'] . 'images/edit.png" class="edit rowedit" title="Edit">
                     <input type="button" class="wp-save btn btn-sm btn-primary noshow" value="Save"> <input type="button" class="wp-cancel btn btn-sm btn-primary noshow" value="Cancel"></td></tr>';
                }
              }
              echo '<tr class="exclude addrow">
                <td><input type="text" name="wpss_name" class="form-control wpfield req" placeholder="Name"></td>
                <td></td><td><input type="button" class="wp-insert btn btn-primary" value="Save"></td></tr>';
            }
          ?>

        </tbody></table>
        </form>
      </div>
    </div>
<div class="show"></div>
<?php
  include_once('./includes/footer.php');
?>
