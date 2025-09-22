<?php
  include_once('./includes/header.php');
  
  if($_SESSION['user']['user_ut_id']>1) {
    echo 'You do not have access to this page.';
    exit;
  }

  if(isset($_POST['action_type'])) {
    foreach ($_POST['action_type'] as $key => $value) {
      # code...
    }
  }
  
/*  echo '<pre>';
print_r($_POST);
  echo '</pre>';
*/  
  if(isset($_POST['cost_item'])) {
    foreach ($_POST['cost_id'] as $k => $v) {
      $q = "UPDATE costs SET cost_cost = {$_POST['cost_cost'][$k]} WHERE cost_id = {$v}";
      $r = mysqli_query($conn,$q);
    }
    if($r === true) {
      //echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}admin-settings/?t=costs';</script>";
    } else {
      echo $q;
    }
  }

  if(isset($_POST['doc_categories'])) {
    foreach ($_POST['dc_cat_name'] as $k => $v) {
      if($_POST['dc_cat_id'][$k] != 0) {
        $q = "UPDATE doc_center_categories SET dc_cat_name = '{$v}', dc_cat_abbrev = '{$_POST['dc_cat_abbrev'][$k]}' WHERE dc_cat_id = {$_POST['dc_cat_id'][$k]}";
      } else {
        $q = "INSERT INTO doc_center_categories (dc_cat_name, dc_cat_abbrev) SELECT '{$_POST['dc_cat_name'][$k]}', '{$_POST['dc_cat_abbrev'][$k]}'";
      }
      $r = mysqli_query($conn,$q);
      if($r === true) {
        echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}admin-settings/?t=document-categories';</script>";
      } else {
        echo $q;
      }
    }
  }

  if(isset($_POST['specdproject_name'])) {
    $spec_id = explode(",",$_POST['spec_ids']);
    foreach ($_POST['specdproject_name'] as $k => $v) {
      if(in_array($k, $spec_id)) {
        $del = isset($_POST['specdproject_deletedate'][$k]) ? 'NOW()' : 'NULL';
        $q = "UPDATE wp_leads_specdprojects SET specdproject_name = '$v', specdproject_deletedate = $del WHERE specdproject_id = $k";
      } else {
        $q = "INSERT INTO wp_leads_specdprojects (specdproject_name)
          SELECT '$v'";
      }
      $r = mysqli_query($conn,$q);
      if($r === true) {
        echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}admin-settings/?t=specd-projects';</script>";
      } else {
        echo $q;
      }
    }
  }

  if(isset($_POST['doctype_doc_parenttype'])) {
    if(isset($_POST['doctype_id'])) {
      $max = $_REQUEST['doctype_max_edit'] == ''?'NULL':$_REQUEST['doctype_max_edit'];
      $q = "UPDATE document_types 
          SET doctype_name = '{$_REQUEST['doctype_name_edit']}', doctype_max = $max 
          WHERE doctype_id = {$_POST['doctype_id']}";
      $r = mysqli_query($conn,$q);
      if($r === true) {
        echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}admin-settings/?t=document-types';</script>";
      }
    } else {
      $max = $_REQUEST['doctype_max'] == ''?'NULL':$_REQUEST['doctype_max'];
      $q = "INSERT INTO document_types 
          (doctype_doc_parenttype, doctype_name, doctype_max) 
        SELECT '{$_REQUEST['doctype_doc_parenttype']}', '{$_REQUEST['doctype_name']}', $max
        WHERE NOT EXISTS (SELECT * FROM document_types WHERE doctype_doc_parenttype = '{$_REQUEST['doctype_doc_parenttype']}' AND doctype_name = '{$_REQUEST['doctype_name']}')";
      $r = mysqli_query($conn,$q);
    }
  }

?>
<?php
  $q = "SELECT * FROM admin_settings";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    $admin = mysqli_fetch_assoc($r);
  }
?>

    <div class="row">
      <div class="col-md-12">
      <div class="boxheader">Admin Settings</div>
      <div class="row">
        <div class="col-md-2">
          <br><br><ul class="wp-admin">
            <li onclick="location.href='?t=contact-fields'" class="<?=@$_GET['t']=='contact-fields'?'active':'';?>">Contact Fields</li>
            <li onclick="location.href='?t=action-types'" class="<?=@$_GET['t']=='action-types'?'active':'';?>">Action Types</li>
            <li onclick="location.href='?t=note-types'" class="<?=@$_GET['t']=='note-types'?'active':'';?>">Note Types</li>
            <li onclick="location.href='?t=specd-projects'" class="<?=@$_GET['t']=='specd-projects'?'active':'';?>">Spec'd Project</li>
            <li onclick="location.href='?t=document-types'" class="<?=@$_GET['t']=='document-types'?'active':'';?>">Document Types</li>
            <li onclick="location.href='?t=document-categories'" class="<?=@$_GET['t']=='document-categories'?'active':'';?>">Doc Center Categories</li>
            <li onclick="location.href='?t=document-tags'" class="<?=@$_GET['t']=='document-tags'?'active':'';?>">Doc Center Tags</li>
            <li onclick="location.href='?t=costs'" class="<?=@$_GET['t']=='costs'?'active':'';?>">Set Costs</li>
          </ul>
        </div>
      
        <div class="col-md-10">
        <?php 
          if(@$_GET['t']=='contact-fields' || @$_GET['t']=='') { 
        ?>
          <form action="" type="POST" id="contact_field_form">
          <input type="hidden" name="contact_fields" value="0">
          <div class="h4 textcenter">Customer Contact Fields
            <?php
              if($GLOBALS['action']=='edit' && $_GET['t']=='contact-fields') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=contact-fields" class="btn btn-primary btn-xs floatright">Cancel</a><input type="button" value="Save" class="btn btn-primary btn-xs floatright savecontactfields" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=contact-fields"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped sortable-contact">
            <thead>
              <tr><th>Field Name</th><th>Field Type</th><th></th></tr>
            </thead>
            <tbody>
          <?php

            $exc = 'exclude';
            if($GLOBALS['action']=='edit' && $_GET['t']=='contact-fields') {
              $exc = '';
            }
            foreach (json_decode($admin['contact_fields']) as $k => $v) {
              echo '<tr class="' . $exc . '">
                  <td>' . data_val('name',@$v,"text",true,'',50,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required','',true) . '</td>
                  <td>' . data_val('type',@$v,array("text","textarea","date","file"),true,'',50,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required','',true) . '</td><td>';
              if($GLOBALS['action']=='edit') {
                echo '<span class="ui-icon ui-icon-arrowthick-2-n-s"></span>';
              }
              echo '</td>
                </tr>';
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='contact-fields') {
          ?>
          <tr class="exclude"><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs addcontactfield" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>



          <?php
            } elseif(@$_GET['t']=='note-types') {
          ?>

          <form action="" type="POST" id="action_type_form">
          <input type="hidden" name="note_type" value="0">
          <div class="h4 textcenter">Note Types
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=note-types" class="btn btn-primary btn-xs floatright">Cancel</a><input type="button" value="Save" class="btn btn-primary btn-xs floatright savenotetypes" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=note-types"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped sortable">
            <thead>
              <tr><th>Action Types</th><th></th></tr>
            </thead>
            <tbody>
          <?php

            $exc = '';
            if($GLOBALS['action']=='edit' && $_GET['t']=='note-types') {
              $exc = 'exclude';
            }

            $q = "SELECT * FROM wp_leads_note_types ORDER BY lnt_sort, lnt_title";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                echo '<tr class="' . $exc . '" id="notetypes_' . $row['lnt_id'] . '" data-id="' . $row['lnt_id'] . '" data-name="' . $row['lnt_title'] . '" data-table="wp_leads_action_types">
                  <td>' . data_val('lnt_title',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['lnt_id'].'"','',true) . '</td><td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td></tr>';
              }
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='note-types') {
          ?>
          <tr class="exclude"><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs addactiontype" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>

          <?php
            } elseif(@$_GET['t']=='action-types') {
          ?>

          <form action="" type="POST" id="action_type_form">
          <input type="hidden" name="action_type" value="0">
          <div class="h4 textcenter">Action Types
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=action-types" class="btn btn-primary btn-xs floatright">Cancel</a><input type="button" value="Save" class="btn btn-primary btn-xs floatright saveactiontypes" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=action-types"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped sortable">
            <thead>
              <tr><th>Action Types</th><th></th></tr>
            </thead>
            <tbody>
          <?php

            $exc = '';
            if($GLOBALS['action']=='edit' && $_GET['t']=='action-types') {
              $exc = 'exclude';
            }

            $q = "SELECT * FROM wp_leads_action_types ORDER BY action_sort, action_title";
            $r = mysqli_query($conn,$q);

            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="' . $exc . '" id="actiontypes_' . $row['action_id'] . '" data-id="' . $row['action_id'] . '" data-name="' . $row['action_title'] . '" data-table="wp_leads_action_types">
                <td>' . data_val('action_title',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['action_id'].'"','',true) . '</td><td><span class="ui-icon ui-icon-arrowthick-2-n-s"></span></td></tr>';
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='action-types') {
          ?>
          <tr class="exclude"><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs addactiontype" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>

          <?php
            } elseif(@$_GET['t']=='document-types') {

              echo '
                <table class="table table-striped tableborder">
                <tr><th>Parent Type</th><th>Name</th><th>Limit</th><th></th></tr>';

              $doc = array("","Dies","Parts","Quotes", "Customers", "Projects","WP Quotes","Leads","Products", "Kits");

              $q = "SELECT * FROM document_types ORDER BY doctype_doc_parenttype, doctype_name";
              $r = mysqli_query($conn,$q);
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  if(@$_GET['id'] == $row['doctype_id']) {
                    echo '<tr><form action="" method="POST"><input type="hidden" name="doctype_id" value="'.$row['doctype_id'].'">
                      <td>'.$doc[$row['doctype_doc_parenttype']].'</td>
                      <td><input type="text" class="form-control" name="doctype_name_edit" value="'.$row['doctype_name'].'"></td>
                      <td><input type="text" class="form-control" name="doctype_max_edit" value="'.$row['doctype_max'].'"></td>
                      <td><input type="submit" class="btn btn-primary btn-sm" value="Save"></td></form></tr>';

                  } else {                  
                    echo '<tr>
                      <td>'.$doc[$row['doctype_doc_parenttype']].'</td>
                      <td>'.$row['doctype_name'].'</td>
                      <td>'.$row['doctype_max'].'</td>
                      <td><a href="?t='.$_GET['t'].'&id='.$row['doctype_id'].'" class="btn btn-secondary btn-sm">Edit</a></td></tr>';
                  }
                }
              }

              echo '<tr><form action="" method="POST"><td><select class="form-control" name="doctype_doc_parenttype">';
              foreach ($doc as $k => $v) {
                if($k > 0) {
                  echo '<option value="'.$k.'">'.$v.'</option>';
                }
              }
              echo '</select></td><td><input type="text" name="doctype_name" class="form-control" placeholder="Document Type"></td><td><input type="number" name="doctype_max" class="form-control" placeholder="Limit"></td><td><input type="submit" value="Save" class="btn btn-primary"></td></form></tr>';
              echo '</table>';

            } elseif(@$_GET['t']=='specd-projects') {
          ?>







          <form action="" method="POST" id="specd_projects_form">
          <div class="h4 textcenter">Spec'd Project
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=specd-projects" class="btn btn-primary btn-xs floatright">Cancel</a><input type="submit" value="Save" class="btn btn-primary btn-xs floatright savespecproj" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=specd-projects"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped">
            <thead>
              <tr><th>Spec'd Projects</th><th>Deleted</th></tr>
            </thead>
            <tbody>
          <?php
            $q = "SELECT * FROM wp_leads_specdprojects ORDER BY specdproject_name";
            $r = mysqli_query($conn,$q);

            while($row = mysqli_fetch_assoc($r)) {
              if($GLOBALS['action']=='edit') {
                $spec_id[] = $row['specdproject_id'];
                $del = is_null($row['specdproject_deletedate']) ? '' : 'checked';
                echo '<tr class="spec-row">
                  <td>
                    <input type="text" name="specdproject_name['.$row['specdproject_id'].']" value="'.$row['specdproject_name'].'" class="form-control spec-name">' . 
                  '</td>
                  <td><input type="checkbox" name="specdproject_deletedate['.$row['specdproject_id'].']" '.$del.' class="form-control spec-del"></td>
                </tr>';
              } else {
                $del = is_null($row['specdproject_deletedate']) ? '' : 'Deleted';
                echo '<tr>
                  <td>' . $row['specdproject_name'] .'</td>
                  <td>' . $del . '</td>
                </tr>';

              }
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='specd-projects') {
          ?>

          <tr class="exclude"><td colspan=2 align="right"><input type="hidden" name="spec_ids" value="<?php echo implode(",",$spec_id);?>"><input type="button" class="btn btn-primary btn-xs addspecdproject" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>








          <?php
            } elseif(@$_GET['t']=='document-categories') {
          ?>

          <form action="" method="POST" id="doc_cats_form">
          <input type="hidden" name="doc_categories" value="0">
          <div class="h4 textcenter">Doc Center Categories
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=document-categories" class="btn btn-primary btn-xs floatright">Cancel</a><input type="submit" value="Save" class="btn btn-primary btn-xs floatright savedoccats" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=document-categories"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped">
            <thead>
              <tr><th>Category</th><th>Abbreviation</th></tr>
            </thead>
            <tbody>
          <?php
            $exc = 'exclude';
            if($GLOBALS['action']=='edit' && $_GET['t']=='document-categories') {
              $exc = '';
            }

            $q = "SELECT * FROM doc_center_categories ORDER BY dc_cat_name";
            $r = mysqli_query($conn,$q);

            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="' . $exc . '">
                <td><input type="hidden" name="dc_cat_id[]" value="'.$row['dc_cat_id'].'">' . data_val('dc_cat_name',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['dc_cat_name'].'"','',true) . '</td>
                <td>' . data_val('dc_cat_abbrev',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['dc_cat_abbrev'].'"','',true) . '</td>
                </tr>';
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='document-categories') {
          ?>
          <tr class="exclude"><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs adddoccat" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>

          <?php
            } elseif(@$_GET['t']=='document-tags') {
          ?>

          <form action="" method="POST" id="doc_tags_form">
          <input type="hidden" name="doc_tags" value="0">
          <div class="h4 textcenter">Doc Center Tags
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=document-tags" class="btn btn-primary btn-xs floatright">Cancel</a><input type="submit" value="Save" class="btn btn-primary btn-xs floatright savedoctags" style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=document-tags"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped">
            <thead>
              <tr><th>Tags</th></tr>
            </thead>
            <tbody>
          <?php
            $exc = 'exclude';
            if($GLOBALS['action']=='edit' && $_GET['t']=='document-tags') {
              $exc = '';
            }

            $q = "SELECT * FROM doc_center_tags ORDER BY dc_tag_name";
            $r = mysqli_query($conn,$q);

            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr class="' . $exc . '"><td>' . data_val('dc_tag_name',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['dc_tag_name'].'"','',true) . '</td></tr>';
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='document-tags') {
          ?>
          <tr class="exclude"><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs addactiontype" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>

          <?php
            } elseif(@$_GET['t']=='costs') {
          ?>

          <form action="" method="POST" id="costs_form">
          <div class="h4 textcenter">Costs
            <?php
              if($GLOBALS['action']=='edit') {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/?t=costs" class="btn btn-primary btn-xs floatright">Cancel</a><input type="submit" value="Save" class="btn btn-primary btn-xs floatright " style="margin-right:5px;">';
              } else {
                echo '<a href="' . $GLOBALS['base_url'] . 'admin-settings/edit/?t=costs"><input type="button" value="Edit" class="btn btn-primary btn-xs floatright"></a>';
              }
            ?>
          </div>
          <table class="table tableborder table-striped">
            <thead>
              <tr><th>Material</th><th>Cost</th></tr>
            </thead>
            <tbody>
          <?php

            $q = "SELECT * FROM costs ORDER BY cost_item";
            $r = mysqli_query($conn,$q);

            while($row = mysqli_fetch_assoc($r)) {
              echo '<tr><input type="hidden" name="cost_id[]" value="'.$row['cost_id'].'">
                  <td>' . data_val('cost_item',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['cost_id'].'"','',true) . '</td>
                  <td>' . data_val('cost_cost',@$row,"text",true,'',30,$class='form-control input-sm',$cssid='',$placeholder='',$extras='required data-id="'.$row['cost_id'].'"','',true) . '</td>
                </tr>';
            }

            if($GLOBALS['action']=='edit' && $_GET['t']=='costs') {
          ?>
          <tr><td colspan=2 align="right"><input type="button" class="btn btn-primary btn-xs addcost d-none" value="Add"></td></tr>
          <?php
            }
          ?>
          </tbody></table>
          </form>
          <?php
          }
          ?>
        </div>


      </div>
      </div>
    </div>

<?php
  include_once('./includes/footer.php');
?>
